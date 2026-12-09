<?php

namespace App\Http\Controllers;

use App\Models\AboutContent;
use App\Models\AcademicProgram;
use App\Models\AdministrationContent;
use App\Models\Announcement;
use App\Models\CareerService;
use App\Models\Department;
use App\Models\DirectoryItem;
use App\Models\Download;
use App\Models\GuidanceCounselingService;
use App\Models\HeroSlide;
use App\Models\HistoryContent;
use App\Models\EmergencyContent;
use App\Models\EmergencyUnit;
use App\Models\Faq;
use App\Models\InstitutionalOfficer;
use App\Models\MissionContent;
use App\Models\NavigationItem;
use App\Models\PresidentContent;
use App\Models\QaService;
use App\Models\Scholarship;
use App\Models\SupportService;
use App\Models\StudentModuleContent;
use App\Models\WorkAtBcc;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(Request $request): View
    {
        $collegeName = config('college.name', 'Bago City College');
        $collegeConfig = config('college');

        $topNavigation = NavigationItem::byLocation('top')->topLevel()->active()->with('children')->get();
        $mainNavigation = NavigationItem::byLocation('main')->topLevel()->active()->with('children')->get();
        $departments = Department::active()->get();

        $heroSlides = HeroSlide::active()->get();
        $announcements = Announcement::active()->take(12)->get();
        $aboutContent = AboutContent::where('is_active', true)->first();

        $searchQuery = trim((string) $request->query('q', ''));
        $searchResults = $searchQuery !== '' ? $this->searchGroups($searchQuery) : null;

        return view('welcome', compact(
            'collegeName',
            'collegeConfig',
            'topNavigation',
            'mainNavigation',
            'departments',
            'heroSlides',
            'announcements',
            'aboutContent',
            'searchQuery',
            'searchResults'
        ));
    }

    public function search(Request $request)
    {
        $query = trim((string) $request->query('q', ''));

        if ($query === '') {
            return response()->json(['query' => '', 'total' => 0, 'groups' => []]);
        }

        $groups = [];
        foreach ($this->searchGroups($query) as $key => $items) {
            $groups[$key] = $items->map(fn ($item) => $item + ['type' => $key])->values();
        }

        return response()->json([
            'query' => $query,
            'total' => collect($groups)->sum(fn ($g) => $g->count()),
            'groups' => $groups,
        ]);
    }

    private function searchGroups(string $query)
    {
        $like = '%'.$query.'%';

        $serviceMap = [
            'career' => [CareerService::class, 'career-development', 'fa-briefcase'],
            'guidance' => [GuidanceCounselingService::class, 'guidance-counseling', 'fa-comments'],
            'quality' => [QaService::class, 'quality-assurance', 'fa-clipboard-check'],
            'support' => [SupportService::class, 'support-services', 'fa-hands-helping'],
            'work' => [WorkAtBcc::class, 'work-at-bcc', 'fa-user-plus'],
        ];

        $services = collect();
        foreach ($serviceMap as [$model, $routeName, $icon]) {
            $services = $services->merge(
                $model::active()
                    ->where(fn ($q) => $q->where('name', 'like', $like)->orWhere('description', 'like', $like))
                    ->get()
                    ->map(fn ($s) => [
                        'title' => $s->name,
                        'snippet' => \Illuminate\Support\Str::limit(strip_tags((string) $s->description), 100),
                        'meta' => 'Service',
                        'icon' => $s->icon ?: $icon,
                        'url' => route($routeName),
                    ])
            );
        }

        return [
            'pages' => NavigationItem::where('is_active', true)
                ->where('label', 'like', $like)
                ->whereNotNull('url')->where('url', '!=', '#')
                ->orderBy('sort_order')->get()
                ->map(fn ($n) => [
                    'title' => $n->label,
                    'snippet' => null,
                    'meta' => 'Page',
                    'icon' => 'fa-link',
                    'url' => $n->url,
                ]),
            'announcements' => Announcement::active()
                ->where(fn ($q) => $q->where('title', 'like', $like)->orWhere('content', 'like', $like))
                ->latest('published_date')->take(8)->get()
                ->map(fn ($a) => [
                    'title' => $a->title,
                    'snippet' => \Illuminate\Support\Str::limit(strip_tags($a->content), 100),
                    'meta' => $a->published_date ? $a->published_date->format('M d, Y') : null,
                    'icon' => 'fa-newspaper',
                    'url' => route('announcements'),
                ]),
            'programs' => AcademicProgram::active()
                ->where(fn ($q) => $q->where('name', 'like', $like)->orWhere('department', 'like', $like)->orWhere('description', 'like', $like))
                ->get()
                ->map(fn ($p) => [
                    'title' => $p->name,
                    'snippet' => \Illuminate\Support\Str::limit(strip_tags((string) $p->description), 100),
                    'meta' => trim(($p->department ?? '').($p->degree_level ? ' · '.$p->degree_level : '')) ?: null,
                    'icon' => 'fa-graduation-cap',
                    'url' => route('academic-program', $p),
                ]),
            'departments' => Department::active()
                ->where(fn ($q) => $q->where('name', 'like', $like)->orWhere('tagline', 'like', $like)->orWhere('description', 'like', $like))
                ->get()
                ->map(fn ($d) => [
                    'title' => $d->name,
                    'snippet' => \Illuminate\Support\Str::limit(strip_tags((string) ($d->tagline ?: $d->description)), 100),
                    'meta' => 'Department',
                    'icon' => 'fa-building',
                    'url' => route('department', $d),
                ]),
            'scholarships' => Scholarship::active()
                ->where(fn ($q) => $q->where('name', 'like', $like)->orWhere('description', 'like', $like)->orWhere('details', 'like', $like))
                ->get()
                ->map(fn ($s) => [
                    'title' => $s->name,
                    'snippet' => \Illuminate\Support\Str::limit(strip_tags((string) $s->description), 100),
                    'meta' => 'Scholarship',
                    'icon' => $s->icon ?: 'fa-award',
                    'url' => route('scholarship-detail', $s),
                ]),
            'services' => $services->take(12)->values(),
            'downloads' => Download::active()
                ->where(fn ($q) => $q->where('title', 'like', $like)->orWhere('category', 'like', $like)->orWhere('description', 'like', $like))
                ->get()
                ->map(fn ($d) => [
                    'title' => $d->title,
                    'snippet' => \Illuminate\Support\Str::limit(strip_tags((string) $d->description), 100),
                    'meta' => $d->category ?: 'Download',
                    'icon' => 'fa-download',
                    'url' => route('downloads'),
                ]),
            'directory' => DirectoryItem::active()
                ->where(fn ($q) => $q->where('head_name', 'like', $like)->orWhere('department', 'like', $like)->orWhere('head_position', 'like', $like))
                ->get()
                ->map(fn ($d) => [
                    'title' => $d->head_name,
                    'snippet' => null,
                    'meta' => trim(($d->department ?? '').($d->head_position ? ' · '.$d->head_position : '')) ?: 'Directory',
                    'icon' => 'fa-id-card',
                    'url' => route('directory'),
                ]),
            'officers' => InstitutionalOfficer::active()
                ->where(fn ($q) => $q->where('name', 'like', $like)->orWhere('position', 'like', $like)->orWhere('department', 'like', $like)->orWhere('bio', 'like', $like))
                ->get()
                ->map(fn ($o) => [
                    'title' => $o->name,
                    'snippet' => \Illuminate\Support\Str::limit(strip_tags((string) $o->bio), 100),
                    'meta' => trim(($o->position ?? '').($o->department ? ' · '.$o->department : '')) ?: 'Official',
                    'icon' => 'fa-user-tie',
                    'url' => route('institutional-officers'),
                ]),
            'emergency' => EmergencyUnit::active()
                ->where(fn ($q) => $q->where('name', 'like', $like)->orWhere('address', 'like', $like))
                ->get()
                ->map(fn ($e) => [
                    'title' => $e->name,
                    'snippet' => $e->address,
                    'meta' => 'Emergency Unit',
                    'icon' => 'fa-ambulance',
                    'url' => route('emergency-response'),
                ]),
        ];
    }

    public function chat(Request $request)
    {
        $query = trim((string) $request->query('q', ''));

        if ($query === '') {
            return response()->json(['answer' => null, 'link' => null, 'suggestions' => $this->chatSuggestions()]);
        }

        $ai = $this->chatWithGemini($query);
        if ($ai) {
            return response()->json($ai + ['suggestions' => $this->chatSuggestions()]);
        }

        $q = strtolower($query);
        $words = array_filter(preg_split('/[^a-z0-9]+/', $q));

        $best = null;
        $bestScore = 0;

        foreach (Faq::active()->orderBy('sort_order')->get() as $faq) {
            $score = 0;
            $haystack = strtolower($faq->question.' '.$faq->keywords.' '.$faq->answer);
            foreach ($words as $word) {
                if (str_contains($haystack, $word)) {
                    $score += str_contains(strtolower($faq->keywords ?? ''), $word) ? 3 : 1;
                }
            }
            // bonus for exact question match
            if (str_contains(strtolower($faq->question), $q) || str_contains($q, strtolower($faq->question))) {
                $score += 5;
            }
            if ($score > $bestScore) {
                $bestScore = $score;
                $best = $faq;
            }
        }

        // Route to a nav module if the query names one
        $navMatch = NavigationItem::where('is_active', true)
            ->whereNotNull('url')->where('url', '!=', '#')
            ->get()
            ->first(function ($item) use ($words, $q) {
                $label = strtolower($item->label);
                foreach ($words as $word) {
                    if (strlen($word) >= 3 && str_contains($label, $word)) {
                        return true;
                    }
                }
                return str_contains($label, $q) || str_contains($q, $label);
            });

        $answer = $bestScore >= 2 ? $best : null;
        $link = $answer?->url ? ['url' => $answer->url, 'label' => $answer->link_label ?: 'Learn more'] : null;

        if (! $answer && $navMatch) {
            return response()->json([
                'answer' => 'You can find "'.$navMatch->label.'" here:',
                'link' => ['url' => $navMatch->url, 'label' => $navMatch->label],
                'suggestions' => $this->chatSuggestions(),
            ]);
        }

        if (! $answer) {
            return response()->json([
                'answer' => 'I\'m not sure about that yet. Try asking about admissions, scholarships, payments, or programs — or browse these pages:',
                'link' => null,
                'suggestions' => $this->chatSuggestions(),
            ]);
        }

        return response()->json([
            'answer' => $answer->answer,
            'link' => $link,
            'suggestions' => $this->chatSuggestions(),
        ]);
    }

    private function isSafeUrl(string $url): bool
    {
        // Only allow site-relative paths or https URLs — blocks javascript:/data: injection.
        return str_starts_with($url, '/') && ! str_starts_with($url, '//')
            || str_starts_with($url, 'https://');
    }

    private function chatSuggestions(): array
    {
        return Faq::active()->orderBy('sort_order')->limit(6)->pluck('question')->all();
    }

    private function chatWithGemini(string $query): ?array
    {
        $apiKey = config('services.gemini.api_key');
        if (! $apiKey) {
            return null;
        }

        $faqs = Faq::active()->orderBy('sort_order')->get()
            ->map(fn ($f) => '- Q: '.$f->question.' | A: '.\Illuminate\Support\Str::limit($f->answer, 300).' | Page: '.($f->url ?: 'none'))->implode("\n");

        $pages = NavigationItem::where('is_active', true)->whereNotNull('url')->where('url', '!=', '#')
            ->get()->map(fn ($n) => '- '.$n->label.' → '.$n->url)->unique()->implode("\n");

        $system = "You are BCC Infobot, the official assistant chatbot of Bago City College (BCC) website. "
            ."Answer visitor questions helpfully and briefly (2-4 sentences max) using the FAQ knowledge and page list below. "
            ."When the question relates to a specific page/module, set link_url and link_label so the visitor can be routed there. "
            ."Only use link URLs from the page list or FAQ pages; use null if none fits. "
            ."If you don't know, say so politely and suggest browsing the site. "
            ."Always respond with ONLY a JSON object in this exact format: "
            .'{"answer":"...","link_url":"/path-or-null","link_label":"Button text or null"}'
            ."\n\nFAQ KNOWLEDGE:\n".$faqs."\n\nWEBSITE PAGES:\n".$pages;

        try {
            $http = \Illuminate\Support\Facades\Http::timeout(20);
            if (app()->environment('local')) {
                $http = $http->withoutVerifying();
            }
            $response = $http->post(
                'https://generativelanguage.googleapis.com/v1beta/models/'.config('services.gemini.model').':generateContent?key='.$apiKey,
                [
                    'system_instruction' => ['parts' => [['text' => $system]]],
                    'contents' => [['parts' => [['text' => $query]]]],
                    'generationConfig' => ['temperature' => 0.4, 'maxOutputTokens' => 500],
                ]
            );

            if (! $response->ok()) {
                \Illuminate\Support\Facades\Log::warning('Gemini chat failed', ['status' => $response->status(), 'body' => substr($response->body(), 0, 500)]);
                return null;
            }

            $text = $response->json('candidates.0.content.parts.0.text', '');
            $text = trim(preg_replace('/^```(?:json)?|```$/m', '', $text));
            $data = json_decode($text, true);

            if (! is_array($data) || empty($data['answer'])) {
                return ['answer' => $text ?: 'Sorry, I could not answer that right now.', 'link' => null];
            }

            $link = null;
            if (! empty($data['link_url']) && $this->isSafeUrl($data['link_url'])) {
                $link = ['url' => $data['link_url'], 'label' => $data['link_label'] ?: 'Open page'];
            }

            return ['answer' => $data['answer'], 'link' => $link];
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning('Gemini chat exception', ['error' => $e->getMessage()]);
            return null;
        }
    }

    public function historyMandate(): View
    {
        $collegeConfig = config('college');

        $topNavigation = NavigationItem::byLocation('top')->topLevel()->active()->with('children')->get();
        $mainNavigation = NavigationItem::byLocation('main')->topLevel()->active()->with('children')->get();

        $aboutContent = AboutContent::where('is_active', true)->first();
        $historyContent = HistoryContent::where('is_active', true)->first();

        return view('history-mandate', compact(
            'collegeConfig',
            'topNavigation',
            'mainNavigation',
            'aboutContent',
            'historyContent'
        ));
    }

    public function missionVision(): View
    {
        $collegeConfig = config('college');

        $topNavigation = NavigationItem::byLocation('top')->topLevel()->active()->with('children')->get();
        $mainNavigation = NavigationItem::byLocation('main')->topLevel()->active()->with('children')->get();

        $aboutContent = AboutContent::where('is_active', true)->first();
        $missionContents = MissionContent::where('is_active', true)
            ->where('department', 'Bago City College')
            ->orderBy('id')
            ->get();

        return view('mission-vision', compact(
            'collegeConfig',
            'topNavigation',
            'mainNavigation',
            'aboutContent',
            'missionContents'
        ));
    }

    public function president(): View
    {
        $collegeConfig = config('college');

        $topNavigation = NavigationItem::byLocation('top')->topLevel()->active()->with('children')->get();
        $mainNavigation = NavigationItem::byLocation('main')->topLevel()->active()->with('children')->get();

        $aboutContent = AboutContent::where('is_active', true)->first();
        $presidentContent = PresidentContent::where('is_active', true)->first();

        return view('president', compact(
            'collegeConfig',
            'topNavigation',
            'mainNavigation',
            'aboutContent',
            'presidentContent'
        ));
    }

    public function about(): View
    {
        $collegeConfig = config('college');

        $topNavigation = NavigationItem::byLocation('top')->topLevel()->active()->with('children')->get();
        $mainNavigation = NavigationItem::byLocation('main')->topLevel()->active()->with('children')->get();

        $aboutContent = AboutContent::where('is_active', true)->first();

        return view('about', compact(
            'collegeConfig',
            'topNavigation',
            'mainNavigation',
            'aboutContent'
        ));
    }

    public function institutionalOfficers(): View
    {
        $collegeConfig = config('college');

        $topNavigation = NavigationItem::byLocation('top')->topLevel()->active()->with('children')->get();
        $mainNavigation = NavigationItem::byLocation('main')->topLevel()->active()->with('children')->get();

        $aboutContent = AboutContent::where('is_active', true)->first();
        $officers = InstitutionalOfficer::active()->where('type', 'official')->orderBy('sort_order')->orderBy('name')->get();
        $departmentHeads = InstitutionalOfficer::active()->where('type', 'department_head')->orderBy('sort_order')->orderBy('name')->get();
        $additionalOfficials = InstitutionalOfficer::active()->where('type', 'additional_official')->orderBy('sort_order')->orderBy('name')->get();

        return view('institutional-officers', compact(
            'collegeConfig',
            'topNavigation',
            'mainNavigation',
            'aboutContent',
            'officers',
            'departmentHeads',
            'additionalOfficials'
        ));
    }

    public function supportServices(): View
    {
        $collegeConfig = config('college');

        $topNavigation = NavigationItem::byLocation('top')->topLevel()->active()->with('children')->get();
        $mainNavigation = NavigationItem::byLocation('main')->topLevel()->active()->with('children')->get();

        $aboutContent = AboutContent::where('is_active', true)->first();
        $services = SupportService::active()->orderBy('sort_order')->orderBy('name')->get();

        return view('support-services', compact(
            'collegeConfig',
            'topNavigation',
            'mainNavigation',
            'aboutContent',
            'services'
        ));
    }

    public function qualityAssurance(): View
    {
        $collegeConfig = config('college');

        $topNavigation = NavigationItem::byLocation('top')->topLevel()->active()->with('children')->get();
        $mainNavigation = NavigationItem::byLocation('main')->topLevel()->active()->with('children')->get();

        $aboutContent = AboutContent::where('is_active', true)->first();
        $services = QaService::active()->orderBy('sort_order')->orderBy('name')->get();

        return view('quality-assurance', compact(
            'collegeConfig',
            'topNavigation',
            'mainNavigation',
            'aboutContent',
            'services'
        ));
    }

    public function announcements()
    {
        $collegeConfig = config('college');

        $topNavigation = NavigationItem::byLocation('top')->topLevel()->active()->with('children')->get();
        $mainNavigation = NavigationItem::byLocation('main')->topLevel()->active()->with('children')->get();

        $aboutContent = AboutContent::where('is_active', true)->first();
        $announcements = Announcement::active()->paginate(9);

        return view('announcements', compact(
            'collegeConfig',
            'topNavigation',
            'mainNavigation',
            'aboutContent',
            'announcements'
        ));
    }

    public function studentPayment(): View
    {
        $collegeConfig = config('college');

        $topNavigation = NavigationItem::byLocation('top')->topLevel()->active()->with('children')->get();
        $mainNavigation = NavigationItem::byLocation('main')->topLevel()->active()->with('children')->get();
        $module = StudentModuleContent::payloadFor('student-payment');

        return view('student-payment', compact(
            'collegeConfig',
            'topNavigation',
            'mainNavigation',
            'module'
        ));
    }

    public function admissionRequirements(): View
    {
        $collegeConfig = config('college');

        $topNavigation = NavigationItem::byLocation('top')->topLevel()->active()->with('children')->get();
        $mainNavigation = NavigationItem::byLocation('main')->topLevel()->active()->with('children')->get();

        return view('admission-requirements', compact(
            'collegeConfig',
            'topNavigation',
            'mainNavigation'
        ));
    }

    public function communityExtensionServices(): View
    {
        $collegeConfig = config('college');

        $topNavigation = NavigationItem::byLocation('top')->topLevel()->active()->with('children')->get();
        $mainNavigation = NavigationItem::byLocation('main')->topLevel()->active()->with('children')->get();
        $module = StudentModuleContent::payloadFor('community-extension-services');

        return view('community-module', compact(
            'collegeConfig',
            'topNavigation',
            'mainNavigation',
            'module'
        ) + ['pageTitle' => 'Community Extension Services']);
    }

    public function localGovernmentLinkages(): View
    {
        $collegeConfig = config('college');

        $topNavigation = NavigationItem::byLocation('top')->topLevel()->active()->with('children')->get();
        $mainNavigation = NavigationItem::byLocation('main')->topLevel()->active()->with('children')->get();
        $module = StudentModuleContent::payloadFor('local-government-linkages');

        return view('community-module', compact(
            'collegeConfig',
            'topNavigation',
            'mainNavigation',
            'module'
        ) + ['pageTitle' => 'Local Government Linkages']);
    }

    public function officeOfStudentAffairs(): View
    {
        $collegeConfig = config('college');

        $topNavigation = NavigationItem::byLocation('top')->topLevel()->active()->with('children')->get();
        $mainNavigation = NavigationItem::byLocation('main')->topLevel()->active()->with('children')->get();
        $module = StudentModuleContent::payloadFor('office-of-student-affairs');

        return view('office-of-student-affairs', compact(
            'collegeConfig',
            'topNavigation',
            'mainNavigation',
            'module'
        ));
    }

    public function studentOrganizations(): View
    {
        $collegeConfig = config('college');

        $topNavigation = NavigationItem::byLocation('top')->topLevel()->active()->with('children')->get();
        $mainNavigation = NavigationItem::byLocation('main')->topLevel()->active()->with('children')->get();
        $module = StudentModuleContent::payloadFor('student-organizations');

        return view('student-organizations', compact(
            'collegeConfig',
            'topNavigation',
            'mainNavigation',
            'module'
        ));
    }

    public function bccChronicle(): View
    {
        $collegeConfig = config('college');

        $topNavigation = NavigationItem::byLocation('top')->topLevel()->active()->with('children')->get();
        $mainNavigation = NavigationItem::byLocation('main')->topLevel()->active()->with('children')->get();
        $module = StudentModuleContent::payloadFor('bcc-chronicle');

        $aboutContent = AboutContent::where('is_active', true)->first();
        $posts = \App\Models\CourierPost::with('photos')->active()->get();

        return view('bcc-chronicle', compact(
            'collegeConfig',
            'topNavigation',
            'mainNavigation',
            'module',
            'aboutContent',
            'posts'
        ));
    }

    public function researchJournal(): View
    {
        $collegeConfig = config('college');
        $topNavigation = NavigationItem::byLocation('top')->topLevel()->active()->with('children')->get();
        $mainNavigation = NavigationItem::byLocation('main')->topLevel()->active()->with('children')->get();
        $journals = \App\Models\ResearchJournal::active()->get();

        return view('research-journal', compact('collegeConfig', 'topNavigation', 'mainNavigation', 'journals'));
    }

    public function researchJournalShow(\App\Models\ResearchJournal $researchJournal): View
    {
        abort_unless($researchJournal->is_active, 404);

        $collegeConfig = config('college');
        $topNavigation = NavigationItem::byLocation('top')->topLevel()->active()->with('children')->get();
        $mainNavigation = NavigationItem::byLocation('main')->topLevel()->active()->with('children')->get();

        return view('research-journal-show', compact('collegeConfig', 'topNavigation', 'mainNavigation', 'researchJournal'));
    }

    public function officeOfAdministration(): View
    {
        $collegeConfig = config('college');

        $topNavigation = NavigationItem::byLocation('top')->topLevel()->active()->with('children')->get();
        $mainNavigation = NavigationItem::byLocation('main')->topLevel()->active()->with('children')->get();
        $office = AdministrationContent::where('is_active', true)->first()
            ?? new AdministrationContent(['title' => 'Office of Administration']);

        return view('office-of-administration', compact(
            'collegeConfig',
            'topNavigation',
            'mainNavigation',
            'office'
        ));
    }

    public function scholarshipPrograms(): View
    {
        $collegeConfig = config('college');

        $topNavigation = NavigationItem::byLocation('top')->topLevel()->active()->with('children')->get();
        $mainNavigation = NavigationItem::byLocation('main')->topLevel()->active()->with('children')->get();
        $scholarships = Scholarship::active()->orderBy('sort_order')->orderBy('name')->get();

        return view('scholarship-programs', compact(
            'collegeConfig',
            'topNavigation',
            'mainNavigation',
            'scholarships'
        ));
    }

    public function scholarshipDetail(Scholarship $scholarship): View
    {
        $collegeConfig = config('college');

        $topNavigation = NavigationItem::byLocation('top')->topLevel()->active()->with('children')->get();
        $mainNavigation = NavigationItem::byLocation('main')->topLevel()->active()->with('children')->get();

        $scholarship->load('grantees');
        $grantees = $scholarship->grantees;
        $columns = $grantees
            ->flatMap(fn ($g) => array_keys($g->data ?? []))
            ->unique()->sort()->values()->all();

        return view('scholarship-detail', compact(
            'collegeConfig',
            'topNavigation',
            'mainNavigation',
            'scholarship',
            'grantees',
            'columns'
        ));
    }

    public function collegeYearbook(): View
    {
        $collegeConfig = config('college');

        $topNavigation = NavigationItem::byLocation('top')->topLevel()->active()->with('children')->get();
        $mainNavigation = NavigationItem::byLocation('main')->topLevel()->active()->with('children')->get();
        $module = StudentModuleContent::payloadFor('college-yearbook');

        return view('college-yearbook', compact(
            'collegeConfig',
            'topNavigation',
            'mainNavigation',
            'module'
        ));
    }

    public function emergencyResponse(): View
    {
        $collegeConfig = config('college');

        $topNavigation = NavigationItem::byLocation('top')->topLevel()->active()->with('children')->get();
        $mainNavigation = NavigationItem::byLocation('main')->topLevel()->active()->with('children')->get();

        $aboutContent = AboutContent::where('is_active', true)->first();
        $advisory = EmergencyContent::where('is_active', true)->first();
        $units = EmergencyUnit::active()->orderBy('sort_order')->orderBy('name')->get();

        return view('emergency-response', compact(
            'collegeConfig',
            'topNavigation',
            'mainNavigation',
            'aboutContent',
            'advisory',
            'units'
        ));
    }

    public function careerDevelopment(): View
    {
        $collegeConfig = config('college');

        $topNavigation = NavigationItem::byLocation('top')->topLevel()->active()->with('children')->get();
        $mainNavigation = NavigationItem::byLocation('main')->topLevel()->active()->with('children')->get();

        $aboutContent = AboutContent::where('is_active', true)->first();
        $services = CareerService::active()->orderBy('sort_order')->orderBy('name')->get();

        return view('career-development', compact(
            'collegeConfig',
            'topNavigation',
            'mainNavigation',
            'aboutContent',
            'services'
        ));
    }

    public function guidanceCounseling(): View
    {
        $collegeConfig = config('college');

        $topNavigation = NavigationItem::byLocation('top')->topLevel()->active()->with('children')->get();
        $mainNavigation = NavigationItem::byLocation('main')->topLevel()->active()->with('children')->get();

        $aboutContent = AboutContent::where('is_active', true)->first();
        $services = GuidanceCounselingService::active()->orderBy('sort_order')->orderBy('name')->get();

        return view('guidance-counseling', compact(
            'collegeConfig',
            'topNavigation',
            'mainNavigation',
            'aboutContent',
            'services'
        ));
    }

    public function workAtBcc(): View
    {
        $collegeConfig = config('college');

        $topNavigation = NavigationItem::byLocation('top')->topLevel()->active()->with('children')->get();
        $mainNavigation = NavigationItem::byLocation('main')->topLevel()->active()->with('children')->get();

        $aboutContent = AboutContent::where('is_active', true)->first();
        $items = WorkAtBcc::active()->orderBy('sort_order')->orderBy('name')->get();

        return view('work-at-bcc', compact(
            'collegeConfig',
            'topNavigation',
            'mainNavigation',
            'aboutContent',
            'items'
        ));
    }

    public function downloads(): View
    {
        $collegeConfig = config('college');

        $topNavigation = NavigationItem::byLocation('top')->topLevel()->active()->with('children')->get();
        $mainNavigation = NavigationItem::byLocation('main')->topLevel()->active()->with('children')->get();

        $aboutContent = AboutContent::where('is_active', true)->first();
        $downloads = Download::active()->orderBy('sort_order')->orderBy('title')->get();

        return view('downloads', compact(
            'collegeConfig',
            'topNavigation',
            'mainNavigation',
            'aboutContent',
            'downloads'
        ));
    }

    public function directory(): View
    {
        $collegeConfig = config('college');

        $topNavigation = NavigationItem::byLocation('top')->topLevel()->active()->with('children')->get();
        $mainNavigation = NavigationItem::byLocation('main')->topLevel()->active()->with('children')->get();

        $aboutContent = AboutContent::where('is_active', true)->first();
        $items = DirectoryItem::active()->get();

        return view('directory', compact(
            'collegeConfig',
            'topNavigation',
            'mainNavigation',
            'aboutContent',
            'items'
        ));
    }

    public function academics(): View
    {
        $collegeConfig = config('college');

        $topNavigation = NavigationItem::byLocation('top')->topLevel()->active()->with('children')->get();
        $mainNavigation = NavigationItem::byLocation('main')->topLevel()->active()->with('children')->get();

        $aboutContent = AboutContent::where('is_active', true)->first();
        $programs = AcademicProgram::active()->get();

        return view('academics', compact(
            'collegeConfig',
            'topNavigation',
            'mainNavigation',
            'aboutContent',
            'programs'
        ));
    }

    public function academicProgram(AcademicProgram $program): View
    {
        $collegeConfig = config('college');

        $topNavigation = NavigationItem::byLocation('top')->topLevel()->active()->with('children')->get();
        $mainNavigation = NavigationItem::byLocation('main')->topLevel()->active()->with('children')->get();

        $aboutContent = AboutContent::where('is_active', true)->first();
        $program->load('activeGalleries');

        return view('academic-program', compact(
            'collegeConfig',
            'topNavigation',
            'mainNavigation',
            'aboutContent',
            'program'
        ));
    }

    public function department(Department $department): View
    {
        $collegeConfig = config('college');

        $topNavigation = NavigationItem::byLocation('top')->topLevel()->active()->with('children')->get();
        $mainNavigation = NavigationItem::byLocation('main')->topLevel()->active()->with('children')->get();

        $aboutContent = AboutContent::where('is_active', true)->first();
        $department->load(['activePosters', 'activeAchievements']);

        return view('department', compact(
            'collegeConfig',
            'topNavigation',
            'mainNavigation',
            'aboutContent',
            'department'
        ));
    }
}
