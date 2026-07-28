<?php

namespace App\Services;

use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Collection;

/**
 * Requirement #7: "print to PDF" for every module's list/report screen,
 * plus daily/weekly/monthly/quarterly/annual/custom period reports.
 * Implemented once; every module controller calls:
 *
 *   return app(PdfReportService::class)->render(
 *       title: 'Effective Members Register',
 *       periodLabel: $periodLabel, // from PeriodResolver, or null for a plain list
 *       headings: ['Name', 'Phone', 'Category', 'Joined'],
 *       rows: $rows, // Collection of associative arrays, same shape as Excel export
 *       generatedBy: $request->user()->full_name,
 *   );
 */
class PdfReportService
{
    public function render(
        string $title,
        ?string $periodLabel,
        array $headings,
        Collection $rows,
        string $generatedBy,
        string $orientation = 'portrait'
    ) {
        $pdf = Pdf::loadView('reports.generic-table', [
            'title' => $title,
            'periodLabel' => $periodLabel,
            'headings' => $headings,
            'rows' => $rows,
            'generatedBy' => $generatedBy,
            'generatedAt' => now()->format('Y-m-d H:i'),
        ])->setPaper('a4', $orientation);

        return $pdf;
    }
}
