<?php

namespace App\Http\Middleware;

use App\Models\ModuleAccess;
use Closure;
use Illuminate\Http\Request;

class CheckModuleAccess
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();
        $routeName = $request->route()?->getName() ?? '';

        // Guests and Super Admins are unrestricted.
        if (! $user || $user->hasRole('Super Admin')) {
            return $next($request);
        }

        // Admins may browse the public site freely (they edit its content);
        // module grants still gate admin.* routes and non-admin roles.
        if ($user->hasRole('Admin') && ! str_starts_with($routeName, 'admin.')) {
            return $next($request);
        }

        $moduleKey = $this->moduleKeyFor($request);
        if ($moduleKey === null) {
            return $next($request);
        }

        if (! ModuleAccess::userCan($user, $moduleKey)) {
            // Academics admin is also allowed via any department-level grant.
            $allowed = $moduleKey === 'academics'
                && count(array_filter(ModuleAccess::keysForUser($user), fn ($k) => str_starts_with($k, 'dept.'))) > 0;

            if (! $allowed) {
                abort(403, 'You do not have access to this module.');
            }
        }

        return $next($request);
    }

    private function moduleKeyFor(Request $request): ?string
    {
        $routeName = $request->route()?->getName();
        if (! $routeName) {
            return null;
        }

        // Granular per-department / per-program checks
        if ($routeName === 'department') {
            $dept = $request->route('department');
            return 'dept.' . ($dept instanceof \App\Models\Department ? $dept->slug : $dept);
        }
        if ($routeName === 'academic-program') {
            $prog = $request->route('program');
            $slug = $prog instanceof \App\Models\AcademicProgram ? $prog->slug : $prog;

            // Programs inherit their parent department's access (mapped via nav structure)
            $navItem = \App\Models\NavigationItem::where('url', '/academics/' . $slug)->first();
            if ($navItem && $navItem->parent) {
                $dept = \App\Models\Department::where('name', $navItem->parent->label)->first();
                if ($dept) {
                    return 'dept.' . $dept->slug;
                }
            }

            return 'academic-program';
        }

        // Admin panel routes map to the same module keys as the public pages.
        if (str_starts_with($routeName, 'admin.')) {
            $adminMap = [
                'admin.announcements.' => 'announcements',
                'admin.hero-slides.' => 'home',
                'admin.research-journals.' => 'research-journal',
                'admin.courier-posts.' => 'courier',
                'admin.departments.' => 'academics',
                'admin.academic-programs.' => 'academics',
                'admin.administration.' => 'office-of-administration',
                'admin.scholarships.' => 'scholarship-programs',
                'admin.about.' => 'about',
                'admin.history.' => 'history-mandate',
                'admin.mission.' => 'mission-vision',
                'admin.president.' => 'president',
                'admin.officers.' => 'institutional-officers',
                'admin.services.' => 'support-services',
                'admin.qa.' => 'quality-assurance',
                'admin.emergency.' => 'emergency-response',
                'admin.career-services.' => 'career-development',
                'admin.guidance-services.' => 'guidance-counseling',
                'admin.work-at-bcc.' => 'work-at-bcc',
                'admin.directory.' => 'directory',
                'admin.downloads.' => 'downloads',
            ];
            foreach ($adminMap as $prefix => $key) {
                if (str_starts_with($routeName, $prefix)) {
                    return $key;
                }
            }

            return null;
        }

        foreach (config('site-modules', []) as $key => $module) {
            if (($module['route'] ?? null) === $routeName) {
                return $key;
            }
        }

        return null;
    }
}
