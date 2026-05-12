<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Worksheet\PageSetup;

/**
 * Excel export untuk Candidates List Progress Report.
 * Layout meniru PDF: header + meta form + signature box + tabel multi-row header.
 *
 * Pakai FromView agar colspan/rowspan dari blade ditangani otomatis oleh PhpSpreadsheet.
 */
class CandidateProgressExport implements FromView, WithTitle, WithColumnWidths, WithEvents
{
    public function __construct(private array $data) {}

    public function view(): View
    {
        return view('exports.candidate-progress', $this->data);
    }

    public function title(): string
    {
        return 'Progress Report';
    }

    public function columnWidths(): array
    {
        // Total 21 kolom (A..U). Atur lebar agar mirip PDF dan tetap muat di A4 landscape.
        return [
            'A' => 5,   // No
            'B' => 22,  // Name
            'C' => 14,  // Birth Place
            'D' => 22,  // Born Date
            'E' => 6,   // Age
            'F' => 8,   // Gender
            'G' => 24,  // Address
            'H' => 26,  // School
            'I' => 22,  // Major
            'J' => 16,  // Phone
            'K' => 22,  // Last Experience
            'L' => 18,  // Skills
            'M' => 14,  // Reference
            'N' => 11,  // Pre-Screening
            'O' => 11,  // Interview HRD
            'P' => 11,  // Interview User
            'Q' => 13,  // Interview Mgmt
            'R' => 10,  // Psikotes
            'S' => 8,   // MCU
            'T' => 11,  // Judgement
            'U' => 32,  // Remarks
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();

                // Page setup: A4 landscape
                $sheet->getPageSetup()->setOrientation(PageSetup::ORIENTATION_LANDSCAPE);
                $sheet->getPageSetup()->setPaperSize(PageSetup::PAPERSIZE_A4);
                $sheet->getPageSetup()->setFitToWidth(1);
                $sheet->getPageSetup()->setFitToHeight(0);
                $sheet->getPageMargins()->setTop(0.3)->setBottom(0.3)->setLeft(0.2)->setRight(0.2);

                // Border tipis untuk seluruh tabel data
                $highest = $sheet->getHighestRow();
                $sheet->getStyle("A1:U{$highest}")->applyFromArray([
                    'alignment' => [
                        'vertical'   => Alignment::VERTICAL_CENTER,
                        'wrapText'   => true,
                    ],
                ]);

                // Freeze header (sampai row 11 yaitu setelah tabel header)
                $sheet->freezePane('A12');

                // Set default font
                $sheet->getParent()->getDefaultStyle()->getFont()->setName('Calibri')->setSize(9);

                // Outline thick border untuk seluruh tabel data (jika ada)
                $rowsCount = count($this->data['rows'] ?? []);
                if ($rowsCount > 0) {
                    $lastRow = 11 + $rowsCount; // header tabel: row 10-11, data: 12+
                    $sheet->getStyle("A10:U{$lastRow}")->getBorders()->getOutline()
                        ->setBorderStyle(Border::BORDER_MEDIUM);
                }
            },
        ];
    }
}
