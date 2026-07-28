<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use Illuminate\Support\Collection;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

/**
 * Requirement #7: every module's list screen needs "export to Excel".
 * Rather than a bespoke Export class per module, controllers do:
 *
 *   return Excel::download(
 *       new GenericCollectionExport($rows, $headings, 'Members'),
 *       'members-export.xlsx'
 *   );
 *
 * where $rows is a Collection of associative arrays already shaped for
 * display (labels resolved, not raw foreign keys).
 */
class GenericCollectionExport implements FromCollection, WithHeadings, WithStyles, WithTitle
{
    public function __construct(
        private readonly Collection $rows,
        private readonly array $headings,
        private readonly string $title = 'Export'
    ) {
    }

    public function collection(): Collection
    {
        return $this->rows;
    }

    public function headings(): array
    {
        return $this->headings;
    }

    public function title(): string
    {
        return $this->title;
    }

    public function styles(Worksheet $sheet): array
    {
        $lastColumn = $sheet->getHighestColumn();

        // Brand header row: Kiyovu green fill, white bold text
        $sheet->getStyle("A1:{$lastColumn}1")->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => [
                'fillType' => 'solid',
                'startColor' => ['rgb' => '006400'],
            ],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
        ]);

        foreach (range('A', $lastColumn) as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }

        return [];
    }
}
