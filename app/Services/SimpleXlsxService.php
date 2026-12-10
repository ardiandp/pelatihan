<?php

namespace App\Services;

use Carbon\CarbonImmutable;
use Illuminate\Http\UploadedFile;
use Illuminate\Validation\ValidationException;
use RuntimeException;
use SimpleXMLElement;
use Throwable;

class SimpleXlsxService
{
    /**
     * Build an XLSX binary string from one or more sheets.
     *
     * @param  array<int, array{name: string, rows: array<int, array<int, string|int|float|null>>, widths?: array<int, int>, textColumns?: array<int, int>, preformatRows?: int}>  $sheets
     */
    public function buildXlsx(array $sheets): string
    {
        if ($sheets === []) {
            throw new RuntimeException('At least one worksheet is required.');
        }

        $files = [
            '[Content_Types].xml' => $this->buildContentTypesXml(count($sheets)),
            '_rels/.rels' => $this->buildRootRelsXml(),
            'xl/workbook.xml' => $this->buildWorkbookXml($sheets),
            'xl/_rels/workbook.xml.rels' => $this->buildWorkbookRelsXml(count($sheets)),
            'xl/styles.xml' => $this->buildStylesXml(),
        ];

        foreach ($sheets as $index => $sheet) {
            $sheetNumber = $index + 1;
            $files["xl/worksheets/sheet{$sheetNumber}.xml"] = $this->buildWorksheetXml(
                $sheet['rows'],
                $sheet['widths'] ?? [],
                $sheet['textColumns'] ?? [],
                $sheet['preformatRows'] ?? 0,
            );
        }

        return $this->createZipArchive($files);
    }

    /**
     * Read rows from an XLSX or CSV file.
     *
     * @return array<int, array<int, string>>
     */
    public function readSpreadsheet(string $filePath, ?string $extension = null): array
    {
        if (! is_file($filePath)) {
            throw new RuntimeException('File tidak ditemukan.');
        }

        $content = file_get_contents($filePath);
        if ($content === false || $content === '') {
            return [];
        }

        $ext = strtolower((string) ($extension ?? pathinfo($filePath, PATHINFO_EXTENSION)));
        $isZip = str_starts_with($content, "\x50\x4b\x03\x04");

        if ($ext === 'xlsx' || $isZip) {
            return $this->parseXlsxBinary($content);
        }

        return $this->parseCsvContent($content);
    }

    /**
     * Convert an Excel numeric date serial to Y-m-d.
     */
    public function excelSerialToDate(float $serial): ?string
    {
        if ($serial < 1 || $serial > 2958465) {
            return null;
        }

        $days = (int) floor($serial);
        // Excel 1900 leap-year bug treats 1900-02-29 as serial 60.
        if ($days >= 60) {
            $days--;
        }

        $base = new \DateTimeImmutable('1899-12-31');

        return $base->modify("+{$days} days")->format('Y-m-d');
    }

    /**
     * Read and validate the header row of an uploaded XLSX/CSV file.
     *
     * @param  array<int, string>  $columns
     * @param  array<int, string>  $requiredColumns
     * @param  array<string, string>  $aliases
     * @return array{headerMap: array<string, int>, rows: array<int, array<int, string>>}
     *
     * @throws ValidationException
     */
    public function readUploadedRows(
        UploadedFile $file,
        array $columns,
        array $requiredColumns,
        array $aliases = [],
    ): array {
        $realPath = $file->getRealPath();
        if ($realPath === false) {
            throw ValidationException::withMessages([
                'file' => ['File import tidak dapat dibaca.'],
            ]);
        }

        try {
            $rawRows = $this->readSpreadsheet($realPath, $file->getClientOriginalExtension());
        } catch (Throwable $exception) {
            throw ValidationException::withMessages([
                'file' => ['Gagal membaca file: '.$exception->getMessage()],
            ]);
        }

        if ($rawRows === []) {
            throw ValidationException::withMessages([
                'file' => ['File import kosong. Gunakan template yang tersedia.'],
            ]);
        }

        $headerMap = $this->mapHeaders($rawRows[0], $columns, $aliases);
        $missingColumns = array_values(array_diff($requiredColumns, array_keys($headerMap)));

        if ($missingColumns !== []) {
            throw ValidationException::withMessages([
                'file' => [
                    'Format header kolom tidak sesuai template. Kolom yang belum ada: '.implode(', ', $missingColumns).'.',
                ],
            ]);
        }

        return [
            'headerMap' => $headerMap,
            'rows' => array_slice($rawRows, 1),
        ];
    }

    /**
     * @param  array<int, string>  $headers
     * @param  array<int, string>  $columns
     * @param  array<string, string>  $aliases
     * @return array<string, int>
     */
    public function mapHeaders(array $headers, array $columns, array $aliases = []): array
    {
        $map = [];

        foreach ($headers as $index => $header) {
            $normalized = strtolower(trim($header));
            $normalized = preg_replace('/[^a-z0-9]+/', '_', $normalized) ?? '';
            $normalized = trim($normalized, '_');
            $normalized = $aliases[$normalized] ?? $normalized;

            if (in_array($normalized, $columns, true) && ! isset($map[$normalized])) {
                $map[$normalized] = $index;
            }
        }

        return $map;
    }

    /**
     * @param  array<int, string>  $rawRow
     * @param  array<string, int>  $headerMap
     * @param  array<int, string>  $columns
     * @param  array<int, string>  $stripQuoteColumns
     * @return array<string, string>
     */
    public function extractRowData(
        array $rawRow,
        array $headerMap,
        array $columns,
        array $stripQuoteColumns = [],
    ): array {
        $data = [];

        foreach ($columns as $column) {
            $value = isset($headerMap[$column]) ? trim((string) ($rawRow[$headerMap[$column]] ?? '')) : '';

            if (in_array($column, $stripQuoteColumns, true)) {
                $value = ltrim($value, "'");
            }

            $data[$column] = $value;
        }

        return $data;
    }

    /**
     * @param  array<string, string>  $row
     */
    public function isRowEmpty(array $row): bool
    {
        foreach ($row as $value) {
            if ($value !== '') {
                return false;
            }
        }

        return true;
    }

    public function normalizeDate(string $value): string
    {
        if ($value === '') {
            return '';
        }

        if (is_numeric($value)) {
            $converted = $this->excelSerialToDate((float) $value);
            if ($converted !== null) {
                return $converted;
            }
        }

        foreach (['Y-m-d', 'd/m/Y', 'd-m-Y', 'Y/m/d'] as $format) {
            try {
                $parsed = CarbonImmutable::createFromFormat("!{$format}", $value);
                if ($parsed !== false) {
                    return $parsed->format('Y-m-d');
                }
            } catch (Throwable) {
                // Try next supported date format.
            }
        }

        return $value;
    }

    /**
     * @return array<int, array<int, string>>
     */
    private function parseXlsxBinary(string $binary): array
    {
        $entries = $this->readZipEntries($binary);
        if ($entries === []) {
            throw new RuntimeException('File XLSX tidak valid atau kosong.');
        }

        $sharedStrings = isset($entries['xl/sharedStrings.xml'])
            ? $this->parseSharedStrings($entries['xl/sharedStrings.xml'])
            : [];

        $sheetPath = $this->resolveFirstWorksheetPath($entries);
        if ($sheetPath === null || ! isset($entries[$sheetPath])) {
            throw new RuntimeException('Worksheet tidak ditemukan di dalam file XLSX.');
        }

        return $this->parseWorksheetXml($entries[$sheetPath], $sharedStrings);
    }

    /**
     * @param  array<string, string>  $entries
     */
    private function resolveFirstWorksheetPath(array $entries): ?string
    {
        if (isset($entries['xl/workbook.xml'], $entries['xl/_rels/workbook.xml.rels'])) {
            $workbook = $this->loadXml($entries['xl/workbook.xml']);
            $rels = $this->loadXml($entries['xl/_rels/workbook.xml.rels']);

            if ($workbook !== null && $rels !== null) {
                $relTargets = [];
                foreach ($rels->Relationship as $rel) {
                    $relTargets[(string) $rel['Id']] = (string) $rel['Target'];
                }

                $workbook->registerXPathNamespace('main', 'http://schemas.openxmlformats.org/spreadsheetml/2006/main');
                $workbook->registerXPathNamespace('r', 'http://schemas.openxmlformats.org/officeDocument/2006/relationships');
                $sheetNodes = $workbook->xpath('//main:sheets/main:sheet');

                if (is_array($sheetNodes) && isset($sheetNodes[0])) {
                    $rAttrs = $sheetNodes[0]->attributes('http://schemas.openxmlformats.org/officeDocument/2006/relationships');
                    $rId = isset($rAttrs['id']) ? (string) $rAttrs['id'] : '';

                    if ($rId !== '' && isset($relTargets[$rId])) {
                        $target = ltrim($relTargets[$rId], '/');
                        if (! str_starts_with($target, 'xl/')) {
                            $target = 'xl/'.$target;
                        }

                        if (isset($entries[$target])) {
                            return $target;
                        }
                    }
                }
            }
        }

        return isset($entries['xl/worksheets/sheet1.xml']) ? 'xl/worksheets/sheet1.xml' : null;
    }

    /**
     * @return array<int, string>
     */
    private function parseSharedStrings(string $xmlString): array
    {
        $xml = $this->loadXml($xmlString);
        if ($xml === null) {
            return [];
        }

        $strings = [];
        foreach ($xml->si as $si) {
            $strings[] = $this->extractTextFromElement($si);
        }

        return $strings;
    }

    /**
     * @param  array<int, string>  $sharedStrings
     * @return array<int, array<int, string>>
     */
    private function parseWorksheetXml(string $xmlString, array $sharedStrings): array
    {
        $xml = $this->loadXml($xmlString);
        if ($xml === null) {
            throw new RuntimeException('Isi worksheet XLSX tidak dapat dibaca.');
        }

        $rows = [];
        if (! isset($xml->sheetData->row)) {
            return [];
        }

        foreach ($xml->sheetData->row as $rowNode) {
            $rowValues = [];
            $fallbackIndex = 0;

            foreach ($rowNode->c as $cell) {
                $ref = (string) $cell['r'];
                $colIndex = $ref !== '' ? $this->columnReferenceToIndex($ref) : $fallbackIndex;
                $fallbackIndex = $colIndex + 1;

                $type = (string) $cell['t'];
                $value = match ($type) {
                    's' => $sharedStrings[(int) ($cell->v ?? -1)] ?? '',
                    'inlineStr' => isset($cell->is) ? $this->extractTextFromElement($cell->is) : '',
                    'b' => ((string) ($cell->v ?? '0')) === '1' ? '1' : '0',
                    default => (string) ($cell->v ?? ''),
                };

                $rowValues[$colIndex] = trim($value);
            }

            if ($rowValues !== []) {
                $maxIndex = max(array_keys($rowValues));
                $normalized = [];
                for ($i = 0; $i <= $maxIndex; $i++) {
                    $normalized[] = $rowValues[$i] ?? '';
                }
                $rows[] = $normalized;
            }
        }

        return $rows;
    }

    private function extractTextFromElement(SimpleXMLElement $element): string
    {
        if (isset($element->t)) {
            return (string) $element->t;
        }

        $parts = [];
        if (isset($element->r)) {
            foreach ($element->r as $run) {
                if (isset($run->t)) {
                    $parts[] = (string) $run->t;
                }
            }
        }

        return implode('', $parts);
    }

    /**
     * @return array<int, array<int, string>>
     */
    private function parseCsvContent(string $content): array
    {
        // Strip UTF-8 BOM if present.
        if (str_starts_with($content, "\xEF\xBB\xBF")) {
            $content = substr($content, 3);
        }

        $lines = preg_split("/\r\n|\n|\r/", $content) ?: [];
        $firstLine = '';
        foreach ($lines as $line) {
            if (trim($line) !== '') {
                $firstLine = $line;
                break;
            }
        }

        if ($firstLine === '') {
            return [];
        }

        $delimiter = substr_count($firstLine, ';') > substr_count($firstLine, ',') ? ';' : ',';

        $stream = fopen('php://temp', 'r+b');
        if ($stream === false) {
            throw new RuntimeException('Gagal memproses file CSV.');
        }

        fwrite($stream, $content);
        rewind($stream);

        $rows = [];
        while (($row = fgetcsv($stream, 0, $delimiter)) !== false) {
            if ($row === [null]) {
                continue;
            }

            $rows[] = array_map(static fn (?string $cell): string => trim((string) $cell), $row);
        }

        fclose($stream);

        return $rows;
    }

    private function loadXml(string $xmlString): ?SimpleXMLElement
    {
        $previous = libxml_use_internal_errors(true);
        $xml = simplexml_load_string($xmlString, SimpleXMLElement::class, LIBXML_NONET | LIBXML_COMPACT);
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        return $xml instanceof SimpleXMLElement ? $xml : null;
    }

    private function columnReferenceToIndex(string $ref): int
    {
        $letters = preg_replace('/[^A-Z]/', '', strtoupper($ref)) ?? '';
        $index = 0;

        for ($i = 0, $len = strlen($letters); $i < $len; $i++) {
            $index = $index * 26 + (ord($letters[$i]) - ord('A') + 1);
        }

        return max(0, $index - 1);
    }

    private function indexToColumnLetters(int $index): string
    {
        $letters = '';
        $num = $index + 1;

        while ($num > 0) {
            $remainder = ($num - 1) % 26;
            $letters = chr(65 + $remainder).$letters;
            $num = intdiv($num - 1, 26);
        }

        return $letters;
    }

    private function buildContentTypesXml(int $sheetCount): string
    {
        $overrides = '';
        for ($i = 1; $i <= $sheetCount; $i++) {
            $overrides .= "<Override PartName=\"/xl/worksheets/sheet{$i}.xml\" ContentType=\"application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml\"/>";
        }

        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            .'<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            .'<Default Extension="xml" ContentType="application/xml"/>'
            .'<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
            .'<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>'
            .$overrides
            .'</Types>';
    }

    private function buildRootRelsXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            .'<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
            .'</Relationships>';
    }

    /**
     * @param  array<int, array{name: string}>  $sheets
     */
    private function buildWorkbookXml(array $sheets): string
    {
        $sheetXml = '';
        foreach ($sheets as $index => $sheet) {
            $sheetNumber = $index + 1;
            $name = $this->escapeXml(mb_substr($sheet['name'], 0, 31));
            $sheetXml .= "<sheet name=\"{$name}\" sheetId=\"{$sheetNumber}\" r:id=\"rId{$sheetNumber}\"/>";
        }

        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            ."<sheets>{$sheetXml}</sheets>"
            .'</workbook>';
    }

    private function buildWorkbookRelsXml(int $sheetCount): string
    {
        $rels = '';
        for ($i = 1; $i <= $sheetCount; $i++) {
            $rels .= "<Relationship Id=\"rId{$i}\" Type=\"http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet\" Target=\"worksheets/sheet{$i}.xml\"/>";
        }

        $stylesId = $sheetCount + 1;
        $rels .= "<Relationship Id=\"rId{$stylesId}\" Type=\"http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles\" Target=\"styles.xml\"/>";

        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            .$rels
            .'</Relationships>';
    }

    private function buildStylesXml(): string
    {
        // xf 0: General, xf 1: Bold Header, xf 2: Text (@), xf 3: Bold Header + Text (@)
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            .'<fonts count="2">'
            .'<font><sz val="11"/><name val="Calibri"/></font>'
            .'<font><b/><sz val="11"/><name val="Calibri"/></font>'
            .'</fonts>'
            .'<fills count="3">'
            .'<fill><patternFill patternType="none"/></fill>'
            .'<fill><patternFill patternType="gray125"/></fill>'
            .'<fill><patternFill patternType="solid"><fgColor rgb="FFE9ECEF"/><bgColor indexed="64"/></patternFill></fill>'
            .'</fills>'
            .'<borders count="2">'
            .'<border><left/><right/><top/><bottom/><diagonal/></border>'
            .'<border><left style="thin"><color rgb="FFADB5BD"/></left><right style="thin"><color rgb="FFADB5BD"/></right><top style="thin"><color rgb="FFADB5BD"/></top><bottom style="thin"><color rgb="FFADB5BD"/></bottom><diagonal/></border>'
            .'</borders>'
            .'<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
            .'<cellXfs count="4">'
            .'<xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>'
            .'<xf numFmtId="0" fontId="1" fillId="2" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1"/>'
            .'<xf numFmtId="49" fontId="0" fillId="0" borderId="0" xfId="0" applyNumberFormat="1"/>'
            .'<xf numFmtId="49" fontId="1" fillId="2" borderId="1" xfId="0" applyNumberFormat="1" applyFont="1" applyFill="1" applyBorder="1"/>'
            .'</cellXfs>'
            .'</styleSheet>';
    }

    /**
     * @param  array<int, array<int, string|int|float|null>>  $rows
     * @param  array<int, int>  $widths
     * @param  array<int, int>  $textColumns
     */
    private function buildWorksheetXml(
        array $rows,
        array $widths,
        array $textColumns,
        int $preformatRows,
    ): string {
        $textColLookup = array_flip($textColumns);

        $colsXml = '';
        if ($widths !== [] || $textColumns !== []) {
            $maxCol = max(
                $widths !== [] ? max(array_keys($widths)) : 0,
                $textColumns !== [] ? max($textColumns) : 0,
            );
            $colsXml .= '<cols>';
            for ($i = 0; $i <= $maxCol; $i++) {
                $colNum = $i + 1;
                $width = $widths[$i] ?? 20;
                $styleAttr = isset($textColLookup[$i]) ? ' style="2"' : '';
                $colsXml .= "<col min=\"{$colNum}\" max=\"{$colNum}\" width=\"{$width}\" customWidth=\"1\"{$styleAttr}/>";
            }
            $colsXml .= '</cols>';
        }

        $sheetData = '<sheetData>';
        $totalRows = max(count($rows), $preformatRows);
        $colCount = $rows !== [] ? count($rows[0]) : 0;

        for ($rowIdx = 0; $rowIdx < $totalRows; $rowIdx++) {
            $rowNum = $rowIdx + 1;
            $row = $rows[$rowIdx] ?? null;

            if ($row !== null) {
                $cellsXml = '';
                foreach ($row as $colIdx => $rawValue) {
                    $cellRef = $this->indexToColumnLetters($colIdx).$rowNum;
                    $isHeader = $rowIdx === 0;
                    $isText = isset($textColLookup[$colIdx]);

                    $styleId = match (true) {
                        $isHeader && $isText => 3,
                        $isHeader => 1,
                        $isText => 2,
                        default => 0,
                    };

                    $value = $this->escapeXml((string) ($rawValue ?? ''));
                    $cellsXml .= "<c r=\"{$cellRef}\" s=\"{$styleId}\" t=\"inlineStr\"><is><t xml:space=\"preserve\">{$value}</t></is></c>";
                }

                $sheetData .= "<row r=\"{$rowNum}\">{$cellsXml}</row>";
            } elseif ($colCount > 0 && $textColumns !== []) {
                // Pre-format empty template cells in text columns so Excel keeps leading zeros.
                $cellsXml = '';
                foreach ($textColumns as $colIdx) {
                    $cellRef = $this->indexToColumnLetters($colIdx).$rowNum;
                    $cellsXml .= "<c r=\"{$cellRef}\" s=\"2\"/>";
                }
                $sheetData .= "<row r=\"{$rowNum}\">{$cellsXml}</row>";
            }
        }

        $sheetData .= '</sheetData>';

        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            .$colsXml
            .$sheetData
            .'</worksheet>';
    }

    private function escapeXml(string $value): string
    {
        $sanitized = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F]/', '', $value) ?? '';

        return htmlspecialchars($sanitized, ENT_XML1 | ENT_QUOTES, 'UTF-8');
    }

    /**
     * @param  array<string, string>  $files
     */
    private function createZipArchive(array $files): string
    {
        $data = '';
        $centralDir = '';
        $offset = 0;

        $dosTime = $this->currentDosTime();
        $dosDate = $this->currentDosDate();

        foreach ($files as $name => $content) {
            $crc = crc32($content);
            $uncompressedSize = strlen($content);
            $compressed = gzdeflate($content, 6);

            if ($compressed !== false && strlen($compressed) < $uncompressedSize) {
                $method = 8;
                $payload = $compressed;
            } else {
                $method = 0;
                $payload = $content;
            }

            $compressedSize = strlen($payload);
            $nameLength = strlen($name);

            $localHeader = pack(
                'VvvvvvVVVvv',
                0x04034B50,
                20,
                0x0800,
                $method,
                $dosTime,
                $dosDate,
                $crc,
                $compressedSize,
                $uncompressedSize,
                $nameLength,
                0,
            );

            $data .= $localHeader.$name.$payload;

            $centralDir .= pack(
                'VvvvvvvVVVvvvvvVV',
                0x02014B50,
                20,
                20,
                0x0800,
                $method,
                $dosTime,
                $dosDate,
                $crc,
                $compressedSize,
                $uncompressedSize,
                $nameLength,
                0,
                0,
                0,
                0,
                0,
                $offset,
            ).$name;

            $offset += strlen($localHeader) + $nameLength + $compressedSize;
        }

        $entryCount = count($files);
        $endOfCentralDir = pack(
            'VvvvvVVv',
            0x06054B50,
            0,
            0,
            $entryCount,
            $entryCount,
            strlen($centralDir),
            $offset,
            0,
        );

        return $data.$centralDir.$endOfCentralDir;
    }

    /**
     * @return array<string, string>
     */
    private function readZipEntries(string $binary): array
    {
        $eocdOffset = strrpos($binary, "\x50\x4b\x05\x06");
        if ($eocdOffset === false || $eocdOffset + 22 > strlen($binary)) {
            return [];
        }

        $eocd = unpack('vtotalEntries/VcdSize/VcdOffset', substr($binary, $eocdOffset + 10, 10));
        if ($eocd === false) {
            return [];
        }

        $entries = [];
        $pos = $eocd['cdOffset'];
        $end = $pos + $eocd['cdSize'];

        for ($i = 0; $i < $eocd['totalEntries'] && $pos + 46 <= $end; $i++) {
            if (substr($binary, $pos, 4) !== "\x50\x4b\x01\x02") {
                break;
            }

            $cd = unpack(
                'vmethod/vtime/vdate/Vcrc/VcompSize/VuncompSize/vfnLen/vextraLen/vcommentLen/vdisk/vintAttr/VextAttr/VlocalOffset',
                substr($binary, $pos + 10, 36),
            );
            if ($cd === false) {
                break;
            }

            $name = substr($binary, $pos + 46, $cd['fnLen']);
            $pos += 46 + $cd['fnLen'] + $cd['extraLen'] + $cd['commentLen'];

            $localOffset = $cd['localOffset'];
            if (substr($binary, $localOffset, 4) !== "\x50\x4b\x03\x04") {
                continue;
            }

            $localLengths = unpack('vfnLen/vextraLen', substr($binary, $localOffset + 26, 4));
            if ($localLengths === false) {
                continue;
            }

            $payloadStart = $localOffset + 30 + $localLengths['fnLen'] + $localLengths['extraLen'];
            $payload = substr($binary, $payloadStart, $cd['compSize']);

            if ($cd['method'] === 0) {
                $entries[$name] = $payload;
            } elseif ($cd['method'] === 8) {
                $inflated = @gzinflate($payload);
                if ($inflated !== false) {
                    $entries[$name] = $inflated;
                }
            }
        }

        return $entries;
    }

    private function currentDosTime(): int
    {
        return ((int) date('G') << 11) | ((int) date('i') << 5) | ((int) date('s') >> 1);
    }

    private function currentDosDate(): int
    {
        $year = max(1980, (int) date('Y'));

        return (($year - 1980) << 9) | ((int) date('n') << 5) | (int) date('j');
    }
}
