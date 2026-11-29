<?php

namespace App\Helpers;

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class RegisterExcelGenerator
{
    public static function generate(array $rows, string $title, string $ticketNumber): string
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Register');

        // Title
        $sheet->setCellValue('A1', $title);
        $sheet->mergeCells('A1:C1');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // Ticket Number
        $sheet->setCellValue('A2', 'Ticket No: ' . $ticketNumber);
        $sheet->mergeCells('A2:C2');
        $sheet->getStyle('A2')->getFont()->setItalic(true)->setSize(10);
        $sheet->getStyle('A2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // Header
        $headers = ['NIK', 'NAME', 'DEPT'];
        $sheet->fromArray($headers, null, 'A4');

        $headerStyle = [
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '4472C4'],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical'   => Alignment::VERTICAL_CENTER,
            ],
            'borders' => [
                'allBorders' => ['borderStyle' => Border::BORDER_THIN],
            ],
        ];
        $sheet->getStyle('A4:C4')->applyFromArray($headerStyle);

        // Data
        $rowNum = 5;
        foreach ($rows as $row) {
            if (empty(trim($row['nik'] ?? '')) && empty(trim($row['name'] ?? '')) && empty(trim($row['dept'] ?? ''))) {
                continue;
            }
            $sheet->setCellValue('A' . $rowNum, $row['nik'] ?? '');
            $sheet->setCellValue('B' . $rowNum, $row['name'] ?? '');
            $sheet->setCellValue('C' . $rowNum, $row['dept'] ?? '');
            $rowNum++;
        }

        $lastRow = max($rowNum - 1, 5);
        $sheet->getStyle("A5:C{$lastRow}")->applyFromArray([
            'borders' => [
                'allBorders' => ['borderStyle' => Border::BORDER_THIN],
            ],
        ]);

        foreach (['A', 'B', 'C'] as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        // Save
        $fileName = 'tickets/register_' . $ticketNumber . '_' . time() . '.xlsx';
        $fullPath = storage_path('app/public/' . $fileName);

        if (!is_dir(dirname($fullPath))) {
            mkdir(dirname($fullPath), 0775, true);
        }

        $writer = new Xlsx($spreadsheet);
        $writer->save($fullPath);
        $spreadsheet->disconnectWorksheets();

        return $fileName;
    }
}