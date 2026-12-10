<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ResearchJournal;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ResearchJournalController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return ['role:Super Admin|Admin|Faculty|Student'];
    }

    public function index(): View
    {
        return view('admin.research-journals.index', [
            'journals' => ResearchJournal::orderBy('sort_order')->orderByDesc('published_date')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.research-journals.form', ['journal' => new ResearchJournal]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['file_path'] = $request->file('file')->store('research-journals', 'public');
        $data['is_active'] = $request->boolean('is_active');

        ResearchJournal::create($data);

        return redirect()->route('admin.research-journals.index')->with('success', 'Journal added.');
    }

    public function edit(ResearchJournal $researchJournal): View
    {
        return view('admin.research-journals.form', ['journal' => $researchJournal]);
    }

    public function update(Request $request, ResearchJournal $researchJournal): RedirectResponse
    {
        $data = $this->validated($request, false);

        if ($request->hasFile('file')) {
            Storage::disk('public')->delete($researchJournal->file_path);
            $data['file_path'] = $request->file('file')->store('research-journals', 'public');
        }
        $data['is_active'] = $request->boolean('is_active');

        $researchJournal->update($data);

        return redirect()->route('admin.research-journals.index')->with('success', 'Journal updated.');
    }

    public function destroy(ResearchJournal $researchJournal): RedirectResponse
    {
        Storage::disk('public')->delete($researchJournal->file_path);
        $researchJournal->delete();

        return back()->with('success', 'Journal deleted.');
    }

    private function validated(Request $request, bool $fileRequired = true): array
    {
        return $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:5000',
            'file' => ($fileRequired ? 'required' : 'nullable') . '|file|mimes:doc,docx,pdf|max:20480',
            'file_name' => 'nullable|string|max:255',
            'volume' => 'nullable|string|max:50',
            'issue' => 'nullable|string|max:50',
            'published_date' => 'nullable|date',
            'sort_order' => 'nullable|integer',
        ]);
    }
}
