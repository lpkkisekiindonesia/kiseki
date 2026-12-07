<?php

namespace App\Services;

use Illuminate\Support\Collection;

class ExcelExportService
{
    /**
     * Buat file native Microsoft Excel (.xlsx) murni dengan styling tabel, border, warna header, dan lebar kolom otomatis.
     */
    public static function generateRegistrationsXlsx(Collection $registrations): string
    {
        $printedAt = now()->format('d M Y H:i');
        $total = $registrations->count();

        $contentTypesXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            . '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            . '<Default Extension="xml" ContentType="application/xml"/>'
            . '<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
            . '<Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
            . '<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>'
            . '</Types>';

        $relsXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
            . '</Relationships>';

        $workbookXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            . '<sheets>'
            . '<sheet name="Data Pendaftar" sheetId="1" r:id="rId1"/>'
            . '</sheets>'
            . '</workbook>';

        $workbookRelsXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>'
            . '<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>'
            . '</Relationships>';

        // Styles:
        // s=0: Default
        // s=1: Title Banner (Navy #1E293B bg, White Bold 13pt, Centered)
        // s=2: Subtitle Banner (Light Slate #F1F5F9 bg, Gray #475569 Italic 10pt, Centered)
        // s=3: Table Header (Blue #1D4ED8 bg, White Bold 11pt, Centered, Bordered)
        // s=4: Data Cell Left - Even Row (White bg, Bordered, Vertical Center)
        // s=5: Data Cell Center - Even Row (White bg, Bordered, Centered)
        // s=6: Data Cell Left - Odd Row (Zebra #F8FAFC bg, Bordered, Vertical Center)
        // s=7: Data Cell Center - Odd Row (Zebra #F8FAFC bg, Bordered, Centered)
        $stylesXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<fonts count="5">'
            . '<font><sz val="11"/><color rgb="FF0F172A"/><name val="Calibri"/></font>'
            . '<font><b/><sz val="13"/><color rgb="FFFFFFFF"/><name val="Calibri"/></font>'
            . '<font><i/><sz val="10"/><color rgb="FF475569"/><name val="Calibri"/></font>'
            . '<font><b/><sz val="11"/><color rgb="FFFFFFFF"/><name val="Calibri"/></font>'
            . '<font><b/><sz val="11"/><color rgb="FF1E293B"/><name val="Calibri"/></font>'
            . '</fonts>'
            . '<fills count="6">'
            . '<fill><patternFill patternType="none"/></fill>'
            . '<fill><patternFill patternType="gray125"/></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FF1E293B"/><bgColor indexed="64"/></patternFill></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FFF1F5F9"/><bgColor indexed="64"/></patternFill></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FF1D4ED8"/><bgColor indexed="64"/></patternFill></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FFF8FAFC"/><bgColor indexed="64"/></patternFill></fill>'
            . '</fills>'
            . '<borders count="2">'
            . '<border><left/><right/><top/><bottom/><diagonal/></border>'
            . '<border>'
            . '<left style="thin"><color rgb="FFCBD5E1"/></left>'
            . '<right style="thin"><color rgb="FFCBD5E1"/></right>'
            . '<top style="thin"><color rgb="FFCBD5E1"/></top>'
            . '<bottom style="thin"><color rgb="FFCBD5E1"/></bottom>'
            . '<diagonal/>'
            . '</border>'
            . '</borders>'
            . '<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
            . '<cellXfs count="8">'
            // 0: Default
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>'
            // 1: Title Banner
            . '<xf numFmtId="0" fontId="1" fillId="2" borderId="0" xfId="0" applyFont="1" applyFill="1" applyAlignment="1">'
            . '<alignment horizontal="center" vertical="center"/>'
            . '</xf>'
            // 2: Subtitle Banner
            . '<xf numFmtId="0" fontId="2" fillId="3" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1">'
            . '<alignment horizontal="center" vertical="center"/>'
            . '</xf>'
            // 3: Table Header
            . '<xf numFmtId="0" fontId="3" fillId="4" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1">'
            . '<alignment horizontal="center" vertical="center" wrapText="1"/>'
            . '</xf>'
            // 4: Data Left (White)
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="1" xfId="0" applyFont="1" applyBorder="1" applyAlignment="1">'
            . '<alignment horizontal="left" vertical="center" wrapText="1"/>'
            . '</xf>'
            // 5: Data Center (White)
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="1" xfId="0" applyFont="1" applyBorder="1" applyAlignment="1">'
            . '<alignment horizontal="center" vertical="center"/>'
            . '</xf>'
            // 6: Data Left (Zebra #F8FAFC)
            . '<xf numFmtId="0" fontId="0" fillId="5" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1">'
            . '<alignment horizontal="left" vertical="center" wrapText="1"/>'
            . '</xf>'
            // 7: Data Center (Zebra #F8FAFC)
            . '<xf numFmtId="0" fontId="0" fillId="5" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1">'
            . '<alignment horizontal="center" vertical="center"/>'
            . '</xf>'
            . '</cellXfs>'
            . '</styleSheet>';

        // Build Sheet 1 XML
        $rowsXml = '';

        // Row 1: Title Banner (Merged A1:G1)
        $rowsXml .= '<row r="1" ht="30" customHeight="1">'
            . self::inlineStrCell('A1', 'LAPORAN DATA PENDAFTAR CALON SISWA - LPK KISEKI INDONESIA', 1)
            . self::inlineStrCell('B1', '', 1)
            . self::inlineStrCell('C1', '', 1)
            . self::inlineStrCell('D1', '', 1)
            . self::inlineStrCell('E1', '', 1)
            . self::inlineStrCell('F1', '', 1)
            . self::inlineStrCell('G1', '', 1)
            . '</row>';

        // Row 2: Subtitle Banner (Merged A2:G2)
        $rowsXml .= '<row r="2" ht="20" customHeight="1">'
            . self::inlineStrCell('A2', "Dicetak pada: {$printedAt} WIB  |  Total Pendaftar: {$total} Calon Siswa", 2)
            . self::inlineStrCell('B2', '', 2)
            . self::inlineStrCell('C2', '', 2)
            . self::inlineStrCell('D2', '', 2)
            . self::inlineStrCell('E2', '', 2)
            . self::inlineStrCell('F2', '', 2)
            . self::inlineStrCell('G2', '', 2)
            . '</row>';

        // Row 3: Blank spacer row
        $rowsXml .= '<row r="3" ht="10" customHeight="1"/>';

        // Row 4: Table Headers
        $headers = [
            'A' => 'No',
            'B' => 'Waktu Daftar',
            'C' => 'Nama Lengkap',
            'D' => 'Email',
            'E' => 'No. Telepon / WhatsApp',
            'F' => 'Program Diminati',
            'G' => 'Pesan / Catatan',
        ];
        $rowsXml .= '<row r="4" ht="26" customHeight="1">';
        foreach ($headers as $col => $label) {
            $rowsXml .= self::inlineStrCell("{$col}4", $label, 3);
        }
        $rowsXml .= '</row>';

        // Data Rows starting at Row 5
        $rowNum = 5;
        foreach ($registrations as $index => $reg) {
            $isOdd = ($index % 2 === 1);
            $styleLeft = $isOdd ? 6 : 4;
            $styleCenter = $isOdd ? 7 : 5;

            $waktu = $reg->created_at ? $reg->created_at->format('d-m-Y H:i') : '-';
            $nama = (string) ($reg->name ?? '-');
            $email = (string) ($reg->email ?? '-');
            $phone = (string) ($reg->phone ?? '-');
            $program = (string) ($reg->program ?? '-');
            $pesan = (string) ($reg->message ?: '-');

            $rowsXml .= '<row r="' . $rowNum . '" ht="22" customHeight="1">'
                . self::numCell("A{$rowNum}", $index + 1, $styleCenter)
                . self::inlineStrCell("B{$rowNum}", $waktu, $styleCenter)
                . self::inlineStrCell("C{$rowNum}", $nama, $styleLeft)
                . self::inlineStrCell("D{$rowNum}", $email, $styleLeft)
                . self::inlineStrCell("E{$rowNum}", $phone, $styleCenter)
                . self::inlineStrCell("F{$rowNum}", $program, $styleCenter)
                . self::inlineStrCell("G{$rowNum}", $pesan, $styleLeft)
                . '</row>';

            $rowNum++;
        }

        $sheetXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<cols>'
            . '<col min="1" max="1" width="7" customWidth="1"/>'
            . '<col min="2" max="2" width="20" customWidth="1"/>'
            . '<col min="3" max="3" width="28" customWidth="1"/>'
            . '<col min="4" max="4" width="32" customWidth="1"/>'
            . '<col min="5" max="5" width="24" customWidth="1"/>'
            . '<col min="6" max="6" width="26" customWidth="1"/>'
            . '<col min="7" max="7" width="42" customWidth="1"/>'
            . '</cols>'
            . '<sheetData>' . $rowsXml . '</sheetData>'
            . '<mergeCells count="2">'
            . '<mergeCell ref="A1:G1"/>'
            . '<mergeCell ref="A2:G2"/>'
            . '</mergeCells>'
            . '</worksheet>';

        return self::buildZip([
            '[Content_Types].xml' => $contentTypesXml,
            '_rels/.rels' => $relsXml,
            'xl/workbook.xml' => $workbookXml,
            'xl/_rels/workbook.xml.rels' => $workbookRelsXml,
            'xl/styles.xml' => $stylesXml,
            'xl/worksheets/sheet1.xml' => $sheetXml,
        ]);
    }

    protected static function inlineStrCell(string $ref, string $value, int $styleIndex): string
    {
        // Bersihkan karakter kontrol XML yang tidak valid
        $clean = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F]/', '', $value);
        $escaped = htmlspecialchars($clean ?? '', ENT_XML1 | ENT_QUOTES, 'UTF-8');
        return '<c r="' . $ref . '" s="' . $styleIndex . '" t="inlineStr"><is><t xml:space="preserve">' . $escaped . '</t></is></c>';
    }

    protected static function numCell(string $ref, int|float $value, int $styleIndex): string
    {
        return '<c r="' . $ref . '" s="' . $styleIndex . '" t="n"><v>' . $value . '</v></c>';
    }

    /**
     * Pure-PHP in-memory ZIP builder (tidak membutuhkan ekstensi ZipArchive).
     */
    protected static function buildZip(array $files): string
    {
        $localData = '';
        $centralDir = '';
        $offset = 0;
        $count = 0;

        $now = getdate();
        $dosTime = (($now['hours'] << 11) | ($now['minutes'] << 5) | ($now['seconds'] >> 1)) & 0xFFFF;
        $dosDate = ((($now['year'] - 1980) << 9) | ($now['mon'] << 5) | $now['mday']) & 0xFFFF;

        foreach ($files as $filename => $content) {
            $uncompressedSize = strlen($content);
            $crc = crc32($content);
            $compressedData = gzdeflate($content, 6);
            $compressedSize = strlen($compressedData);
            $nameLen = strlen($filename);

            // Local file header
            $localHeader = pack(
                'VvvvvvVVVvv',
                0x04034b50,
                20,
                0,
                8,
                $dosTime,
                $dosDate,
                $crc,
                $compressedSize,
                $uncompressedSize,
                $nameLen,
                0
            ) . $filename . $compressedData;

            // Central directory file header
            $centralDir .= pack(
                'VvvvvvvVVVvvvvvVV',
                0x02014b50,
                20,
                20,
                0,
                8,
                $dosTime,
                $dosDate,
                $crc,
                $compressedSize,
                $uncompressedSize,
                $nameLen,
                0,
                0,
                0,
                0,
                32,
                $offset
            ) . $filename;

            $localData .= $localHeader;
            $offset += strlen($localHeader);
            $count++;
        }

        $eocd = pack(
            'VvvvvVVv',
            0x06054b50,
            0,
            0,
            $count,
            $count,
            strlen($centralDir),
            $offset,
            0
        );

        return $localData . $centralDir . $eocd;
    }
}

