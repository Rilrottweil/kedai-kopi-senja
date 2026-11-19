<?php

namespace App\Http\Controllers;

use App\Services\CsvImportService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use RuntimeException;

class DataAwalImportController extends Controller
{
    public function index(Request $request): View
    {
        abort_unless($request->user()?->isManajer(), 403);

        return view('manajer.data_awal');
    }

    public function store(Request $request, CsvImportService $csvImportService): RedirectResponse
    {
        abort_unless($request->user()?->isManajer(), 403);

        $validated = $request->validate([
            'dataset' => ['required', 'in:menu,bahan,resep'],
            'csv_file' => ['required', 'file', 'mimes:csv,txt', 'max:10240'],
        ]);

        $path = $request->file('csv_file')->getRealPath();

        if (! is_string($path)) {
            throw new RuntimeException('File unggahan tidak dapat dibaca.');
        }

        $report = $csvImportService->import($validated['dataset'], $path);
        $message = "Impor selesai: {$report['imported']} berhasil, {$report['skipped']} dilewati.";

        return back()
            ->with('success', $message)
            ->with('import_report', $report);
    }
}
