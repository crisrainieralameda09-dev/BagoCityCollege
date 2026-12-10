<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Scholarship;
use App\Models\ScholarshipGrantee;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ScholarshipGranteeController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return ['role:Super Admin|Admin|Faculty|Student'];
    }

    public function index(Scholarship $scholarship): View
    {
        $scholarship->load('grantees');
        $columns = $this->extraColumns($scholarship);

        return view('admin.scholarships.grantees', compact('scholarship', 'columns'));
    }

    public function store(Request $request, Scholarship $scholarship): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'details' => 'nullable|string|max:2000',
        ]);

        $scholarship->grantees()->create([
            'name' => trim($validated['name']),
            'details' => trim((string) ($validated['details'] ?? '')) ?: null,
        ]);

        return redirect()->route('admin.scholarships.grantees', $scholarship)
            ->with('success', 'Scholar added successfully.');
    }

    public function destroy(Scholarship $scholarship, ScholarshipGrantee $grantee): RedirectResponse
    {
        abort_unless($grantee->scholarship_id === $scholarship->id, 404);
        $grantee->delete();

        return redirect()->route('admin.scholarships.grantees', $scholarship)
            ->with('success', 'Scholar removed.');
    }

    public function import(Request $request, Scholarship $scholarship): RedirectResponse
    {
        $request->validate([
            'file' => 'required|file|mimes:csv,txt|max:5120',
        ]);

        $handle = fopen($request->file('file')->getRealPath(), 'r');
        if (! $handle) {
            return back()->with('error', 'Could not read the file.');
        }

        // Detect delimiter and read header row
        $firstLine = fgets($handle);
        $delimiter = substr_count($firstLine, ';') > substr_count($firstLine, ',') ? ';' : ',';
        rewind($handle);

        $headers = fgetcsv($handle, 0, $delimiter);
        if (! $headers) {
            fclose($handle);
            return back()->with('error', 'The file appears to be empty.');
        }
        $headers = array_map(fn ($h) => trim((string) $h), $headers);

        // Find the name column
        $nameIndex = null;
        $detailsIndex = null;
        foreach ($headers as $i => $header) {
            $h = strtolower($header);
            if ($nameIndex === null && preg_match('/name|scholar|student|grantee|recipient|beneficiary/i', $h)) {
                $nameIndex = $i;
            }
            if ($detailsIndex === null && preg_match('/detail|note|remark|course|program|year/i', $h)) {
                $detailsIndex = $i;
            }
        }
        $nameIndex ??= 0;

        $rows = [];
        while (($row = fgetcsv($handle, 0, $delimiter)) !== false) {
            $rows[] = $row;
        }
        fclose($handle);

        $imported = 0;
        DB::transaction(function () use ($scholarship, $headers, $rows, $nameIndex, $detailsIndex, &$imported) {
            foreach ($rows as $row) {
                $name = trim((string) ($row[$nameIndex] ?? ''));
                if ($name === '') {
                    continue;
                }

                $data = [];
                foreach ($headers as $i => $header) {
                    if ($i === $nameIndex || $i === $detailsIndex || $header === '') {
                        continue;
                    }
                    $value = trim((string) ($row[$i] ?? ''));
                    if ($value !== '') {
                        $data[$header] = $value;
                    }
                }

                $scholarship->grantees()->create([
                    'name' => $name,
                    'details' => $detailsIndex !== null ? (trim((string) ($row[$detailsIndex] ?? '')) ?: null) : null,
                    'data' => $data ?: null,
                ]);
                $imported++;
            }
        });

        return redirect()->route('admin.scholarships.grantees', $scholarship)
            ->with('success', "Imported {$imported} scholar".($imported === 1 ? '' : 's')." from the file.");
    }

    /**
     * Union of extra column keys found in imported grantee data.
     */
    private function extraColumns(Scholarship $scholarship): array
    {
        return $scholarship->grantees
            ->flatMap(fn ($g) => array_keys($g->data ?? []))
            ->unique()
            ->sort()
            ->values()
            ->all();
    }
}
