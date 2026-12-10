<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StudentModuleContent;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\View\View;

class StudentModuleContentController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return ['role:Super Admin'];
    }

    public function edit(string $key): View
    {
        abort_unless(config("student-modules.{$key}") !== null, 404);

        $fields = config("student-module-fields.{$key}", []);
        $module = StudentModuleContent::for($key);
        $payload = $module?->data() ?? config("student-modules.{$key}.payload", []);
        $label = config("student-modules.{$key}.label", $key);

        return view('admin.student-modules.edit', compact('key', 'fields', 'payload', 'label', 'module'));
    }

    public function update(Request $request, string $key): RedirectResponse
    {
        abort_unless(config("student-modules.{$key}") !== null, 404);

        $fields = config("student-module-fields.{$key}", []);
        $payload = [];

        foreach ($fields as $field) {
            $name = $field['name'];
            $type = $field['type'];

            if ($type === 'repeater') {
                $items = $request->input("payload.{$name}", []);
                $payload[$name] = collect($items)
                    ->map(fn ($item) => collect($field['fields'])
                        ->mapWithKeys(fn ($sub) => [$sub['name'] => trim((string) ($item[$sub['name']] ?? ''))])
                        ->all())
                    ->filter(fn ($item) => collect($item)->contains(fn ($v) => $v !== ''))
                    ->values()
                    ->all();
            } elseif ($type === 'lines') {
                $payload[$name] = collect(preg_split('/\r\n|\r|\n/', (string) $request->input("payload.{$name}", '')))
                    ->map(fn ($line) => trim($line))
                    ->filter()
                    ->values()
                    ->all();
            } else {
                $payload[$name] = trim((string) $request->input("payload.{$name}", ''));
            }
        }

        StudentModuleContent::updateOrCreate(
            ['key' => $key],
            [
                'payload' => $payload,
                'is_active' => $request->boolean('is_active', true),
                'updated_by' => $request->user()->id,
            ]
        );

        return redirect()
            ->route('admin.student-modules.edit', $key)
            ->with('success', 'Module content updated successfully.');
    }
}
