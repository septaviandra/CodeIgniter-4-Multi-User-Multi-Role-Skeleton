<?php
namespace App\Helpers;

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class ExportHelper
{
    // Export array data to Excel file
    public static function exportToExcel(string $filename, array $headers, array $data): void
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Add headers
        foreach ($headers as $col => $header) {
            $sheet->setCellValue($col, $header);
        }

        // Add data
        $row = 2;
        foreach ($data as $record) {
            $col = 'A';
            foreach ($headers as $headerCol => $headerName) {
                $key = str_replace(['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H', 'I', 'J'], 
                                   ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'], $headerCol);
                $cell = chr(65 + (int)$key) . $row;
                $value = $record[$key] ?? $record[array_key_first($record)] ?? '';
                $sheet->setCellValue($cell, $value);
                $col++;
            }
            $row++;
        }

        // Auto-size columns
        foreach ($headers as $col => $header) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        // Download
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Cache-Control: max-age=0');

        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }
}
