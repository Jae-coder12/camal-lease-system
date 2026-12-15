<?php

namespace App\Http\Controllers;

use App\Services\MarketImportService;
use Illuminate\Http\Request;

class MarketImportController extends Controller
{
    public function buildingForm(MarketImportService $imports)
    {
        return view('imports.form', ['type' => 'buildings', 'headings' => $imports->headings('buildings')]);
    }

    public function stallForm(MarketImportService $imports)
    {
        return view('imports.form', ['type' => 'stalls', 'headings' => $imports->headings('stalls')]);
    }

    public function buildingTemplate(Request $request, MarketImportService $imports)
    {
        return $imports->template('buildings', $request->query('format', 'xlsx'));
    }

    public function stallTemplate(Request $request, MarketImportService $imports)
    {
        return $imports->template('stalls', $request->query('format', 'xlsx'));
    }

    public function previewBuildings(Request $request, MarketImportService $imports)
    {
        return $this->preview($request, 'buildings', $imports);
    }

    public function previewStalls(Request $request, MarketImportService $imports)
    {
        return $this->preview($request, 'stalls', $imports);
    }

    public function commitBuildings(Request $request, MarketImportService $imports)
    {
        return $this->commit($request, 'buildings', $imports);
    }

    public function commitStalls(Request $request, MarketImportService $imports)
    {
        return $this->commit($request, 'stalls', $imports);
    }

    public function buildingErrors(string $token, MarketImportService $imports)
    {
        return $imports->errorReport('buildings', $token, (int) auth()->id());
    }

    public function stallErrors(string $token, MarketImportService $imports)
    {
        return $imports->errorReport('stalls', $token, (int) auth()->id());
    }

    private function preview(Request $request, string $type, MarketImportService $imports)
    {
        $request->validate([
            'file' => ['required', 'file', 'max:'.MarketImportService::MAX_FILE_KILOBYTES, 'extensions:csv,xls,xlsx'],
        ]);

        $preview = $imports->preview($request->file('file'), $type, (int) auth()->id());

        return view('imports.preview', $preview);
    }

    private function commit(Request $request, string $type, MarketImportService $imports)
    {
        $data = $request->validate(['token' => ['required', 'string', 'size:48']]);
        $result = $imports->commit($type, $data['token'], (int) auth()->id());

        if ($result['expired'] ?? false) {
            return redirect()->route($type.'.import')
                ->with('error', 'The import preview expired. Upload the file again to continue.');
        }

        if ($result['conflict'] ?? false) {
            return response()->view('imports.preview', $result['preview'] + [
                'staleConflict' => true,
            ]);
        }

        return redirect()->route($type.'.index')->with(
            'success',
            $result['imported'].' '.($type === 'buildings' ? 'buildings' : 'stalls')
                .' imported. '.$result['blank_rows'].' blank rows ignored.',
        );
    }
}
