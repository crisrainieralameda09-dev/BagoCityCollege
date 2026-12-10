<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MissionContent;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class MissionContentController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return ['role:Super Admin|Admin|Faculty|Student'];
    }

    public function edit(): View
    {
        $mission = MissionContent::where('department', 'Bago City College')->first();

        if (!$mission) {
            $mission = MissionContent::create([
                'department' => 'Bago City College',
                'theme' => 'blue-white',
                'content' => "Mission Statement\n\nBago City College commits to:\n- Provide accessible, affordable, and quality education;\n- Develop service-oriented, ethical, adaptive, and globally competitive individuals;\n- Promote research, extension, innovation, and internationalization; and\n- Empower graduates to apply their knowledge and skills toward holistic growth, professional competence, community development, and the improvement of quality of life for all.\n\nVision Statement\n\nBago City College is a premier local higher education institution and dynamic center of quality, accessible, and innovative tertiary education that nurtures competent, self-reliant, values-oriented, and globally competitive graduates who contribute to community transformation and improved quality of life.",
                'is_active' => true,
                'updated_by' => auth()->id(),
            ]);
        }

        $missionContent = $this->parseMissionContent($mission->content);

        return view('admin.mission.edit', compact('mission', 'missionContent'));
    }

    private function parseMissionContent(string $content): array
    {
        $paragraphs = array_values(array_filter(array_map('trim', preg_split('/\n\s*\n/', $content))));

        $mission = [];
        $vision = [];
        $inVision = false;

        foreach ($paragraphs as $para) {
            $lower = strtolower(trim($para));
            if (in_array($lower, ['vision statement', 'vision', 'our vision'], true)) {
                $inVision = true;
                continue;
            }
            if (in_array($lower, ['mission statement', 'mission', 'our mission'], true)) {
                continue;
            }

            if ($inVision) {
                $vision[] = $para;
            } else {
                $mission[] = $para;
            }
        }

        return [
            'mission' => implode("\n\n", $mission),
            'vision' => implode("\n\n", $vision),
        ];
    }

    public function update(Request $request, MissionContent $mission): RedirectResponse
    {
        $validated = $request->validate([
            'mission_content' => 'required|string',
            'vision_content' => 'required|string',
            'theme' => 'nullable|string|in:'.implode(',', array_keys(MissionContent::THEMES)),
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:10240',
            'is_active' => 'boolean',
        ]);

        $content = "Mission Statement\n\n" . $validated['mission_content'] . "\n\nVision Statement\n\n" . $validated['vision_content'];

        $data = [
            'content' => $content,
            'theme' => $validated['theme'] ?? 'blue-white',
            'is_active' => $request->boolean('is_active'),
            'updated_by' => $request->user()->id,
        ];

        if ($request->hasFile('image')) {
            if ($mission->image_path && ! str_starts_with($mission->image_path, 'http')) {
                Storage::disk('public')->delete($mission->image_path);
            }
            $data['image_path'] = $request->file('image')->store('mission', 'public');
        }

        $mission->update($data);

        return redirect()->route('admin.mission.edit')->with('success', 'Mission & Vision updated successfully.');
    }
}
