<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Download;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class DownloadController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return ['role:Super Admin|Admin|Faculty|Student'];
    }

    public function index(): View
    {
        $downloads = Download::orderBy('sort_order')->orderBy('title')->get();

        return view('admin.downloads.index', compact('downloads'));
    }

    public function create(): View
    {
        return view('admin.downloads.form', ['download' => new Download()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);

        if ($request->hasFile('file')) {
            $data['file_path'] = $request->file('file')->store('downloads', 'public');
            $data['file_name'] = $request->file('file')->getClientOriginalName();
        }

        Download::create($data);

        return redirect()->route('admin.downloads.index')->with('success', 'Download added successfully.');
    }

    public function edit(Download $download): View
    {
        return view('admin.downloads.form', compact('download'));
    }

    public function update(Request $request, Download $download): RedirectResponse
    {
        $data = $this->validated($request);

        if ($request->hasFile('file')) {
            if ($download->file_path && !str_starts_with($download->file_path, 'http')) {
                Storage::disk('public')->delete($download->file_path);
            }
            $data['file_path'] = $request->file('file')->store('downloads', 'public');
            $data['file_name'] = $request->file('file')->getClientOriginalName();
        }

        $download->update($data);

        return redirect()->route('admin.downloads.index')->with('success', 'Download updated successfully.');
    }

    public function destroy(Download $download): RedirectResponse
    {
        if ($download->file_path && !str_starts_with($download->file_path, 'http')) {
            Storage::disk('public')->delete($download->file_path);
        }

        $download->delete();

        return redirect()->route('admin.downloads.index')->with('success', 'Download deleted successfully.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'nullable|string|max:100',
            'description' => 'nullable|string',
            'file' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,zip,rar|max:10240',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
        ]) + [
            'is_active' => $request->boolean('is_active'),
            'sort_order' => $request->integer('sort_order') ?: 0,
        ];
    }
}
