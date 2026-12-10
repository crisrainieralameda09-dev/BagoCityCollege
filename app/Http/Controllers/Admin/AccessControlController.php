<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ModuleAccess;
use App\Models\TpUser;
use App\Models\User;
use App\Services\TechnopalService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\View\View;

class AccessControlController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return ['role:Super Admin'];
    }

    public function index(): View
    {
        $modules = config('site-modules');

        // Granular per-department modules (Academics dropdown groups)
        foreach (\App\Models\Department::where('is_active', true)->orderBy('name')->get() as $dept) {
            $modules['dept.' . $dept->slug] = ['label' => 'Department: ' . $dept->name, 'route' => null];
        }
        $users = User::orderBy('name')->get();
        $tpUsers = TpUser::orderBy('name')->get();
        $grants = ModuleAccess::all()->groupBy(fn ($g) => $g->user_id ? 'u' . $g->user_id : 't' . $g->tp_user_id);

        return view('admin.access-control.index', compact('modules', 'users', 'tpUsers', 'grants'));
    }

    public function storeTpUser(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'api_id' => 'required|string|max:50|unique:tp_users,api_id',
            'name' => 'nullable|string|max:255',
            'role' => 'nullable|string|in:Super Admin,Admin,Faculty,Student',
        ]);

        TpUser::create($validated);

        return back()->with('success', 'TP user ' . $validated['api_id'] . ' added.');
    }

    public function destroyTpUser(TpUser $tpUser): RedirectResponse
    {
        ModuleAccess::whereNull('user_id')->where('tp_user_id', $tpUser->api_id)->delete();
        $tpUser->delete();

        return back()->with('success', 'TP user ' . $tpUser->api_id . ' deleted.');
    }

    public function sync(TechnopalService $service): RedirectResponse
    {
        $result = $service->syncUsers();

        if (! ($result['success'] ?? false)) {
            return back()->with('error', 'Technopal API sync failed (HTTP ' . ($result['status'] ?? '?') . '). Check the API URL/config.');
        }

        return back()->with('success', 'Synced ' . ($result['count'] ?? 0) . ' users from Technopal.');
    }

    public function preview(TechnopalService $service): View
    {
        $result = $service->fetchUsers();

        return view('admin.access-control.preview', ['result' => $result]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'subject_type' => 'required|in:user,tp',
            'subject_id' => 'required|string',
            'modules' => 'nullable|array',
            'modules.*' => 'string',
            'role' => 'nullable|string|in:Super Admin,Admin,Faculty,Student',
        ]);

        $userId = $validated['subject_type'] === 'user' ? (int) $validated['subject_id'] : null;
        $tpId = $validated['subject_type'] === 'tp' ? $validated['subject_id'] : null;

        // Persist the assigned role on the TP user record / website user.
        if (array_key_exists('role', $validated)) {
            if ($tpId) {
                TpUser::where('api_id', $tpId)->update(['role' => $validated['role'] ?: null]);
            } elseif ($userId && ($u = User::find($userId))) {
                $u->syncRoles($validated['role'] ? [$validated['role']] : []);
            }
        }

        ModuleAccess::where('user_id', $userId)->where('tp_user_id', $tpId)->delete();

        foreach ($validated['modules'] ?? [] as $key) {
            if (config('site-modules.' . $key) !== null || preg_match('/^(dept|prog)\./', $key)) {
                ModuleAccess::create(['user_id' => $userId, 'tp_user_id' => $tpId, 'module_key' => $key]);
            }
        }

        return back()->with('success', 'Access updated.');
    }
}
