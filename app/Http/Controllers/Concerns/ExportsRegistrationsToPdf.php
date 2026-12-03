<?php

namespace App\Http\Controllers\Concerns;

use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;

trait ExportsRegistrationsToPdf
{
    /**
     * @param  array<int, string>  $headers
     * @param  array<int, array<int, string|null>>  $rows
     */
    protected function downloadRegistrationsPdf(
        string $title,
        array $headers,
        array $rows,
        string $filename,
    ): Response {
        return Pdf::loadView('admin.registrations.pdf', [
            'title' => $title,
            'headers' => $headers,
            'rows' => $rows,
            'generatedAt' => now()->format('d/m/Y à H:i'),
        ])->setPaper('a4', 'landscape')->download($filename);
    }
}
