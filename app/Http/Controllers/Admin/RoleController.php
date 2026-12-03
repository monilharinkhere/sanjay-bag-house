<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminActivityLog;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use App\Services\AuditLogService;
use App\Services\RbacService;
use App\Services\TotpService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class RoleController extends Controller
{
    public function index(): View
    {
        $roles = Role::withCount(['users', 'permissions'])->orderByDesc('is_system')->orderBy('name')->get();
        $permissionsByModule = Permission::orderBy('module')->orderBy('action')->get()->groupBy('module');
        $staffUsers = User::where('is_admin', true)->with('roles')->orderBy('name')->get();
        $modulesMeta = RbacService::modules();

        return view('admin.roles.index', compact('roles', 'permissionsByModule', 'staffUsers', 'modulesMeta'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'description' => ['nullable', 'string', 'max:255'],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['integer', 'exists:permissions,id'],
        ]);

        $slug = Str::slug($data['name']);
        if (Role::where('slug', $slug)->exists()) {
            $slug .= '-'.Str::lower(Str::random(4));
        }

        $role = Role::create([
            'name' => $data['name'],
            'slug' => $slug,
            'description' => $data['description'] ?? null,
            'is_system' => false,
        ]);

        $role->permissions()->sync($data['permissions'] ?? []);
        AuditLogService::log('role.created', 'roles', "Created custom role {$role->name}", $role);

        return back()->with('success', "Role '{$role->name}' created successfully.");
    }

    public function update(Request $request, Role $role): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'description' => ['nullable', 'string', 'max:255'],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['integer', 'exists:permissions,id'],
        ]);

        if ($role->slug === 'super-admin') {
            return back()->with('error', 'Super Administrator permissions cannot be restricted.');
        }

        $role->update([
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
        ]);

        $role->permissions()->sync($data['permissions'] ?? []);
        AuditLogService::log('role.updated', 'roles', "Updated permissions for role {$role->name}", $role);

        return back()->with('success', "Permissions updated for '{$role->name}'.");
    }

    public function destroy(Role $role): RedirectResponse
    {
        if ($role->is_system) {
            return back()->with('error', 'System default roles cannot be deleted.');
        }

        $name = $role->name;
        AuditLogService::log('role.deleted', 'roles', "Deleted custom role {$name}", $role);
        $role->delete();

        return back()->with('success', "Role '{$name}' deleted.");
    }

    public function storeStaff(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:180', 'unique:users,email'],
            'password' => ['required', Password::min(8)],
            'role_ids' => ['required', 'array', 'min:1'],
            'role_ids.*' => ['integer', 'exists:roles,id'],
        ]);

        $staff = User::create([
            'name' => $data['name'],
            'email' => Str::lower($data['email']),
            'password' => $data['password'],
            'is_admin' => true,
            'status' => 'active',
        ]);

        $staff->roles()->sync($data['role_ids']);
        AuditLogService::log('staff.created', 'roles', "Created administrator account {$staff->email}", $staff);

        return back()->with('success', "Administrator '{$staff->name}' added.");
    }

    public function updateStaff(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:active,suspended'],
            'role_ids' => ['required', 'array', 'min:1'],
            'role_ids.*' => ['integer', 'exists:roles,id'],
        ]);

        if ($user->id === Auth::id() && $data['status'] !== 'active') {
            return back()->with('error', 'You cannot suspend your own active session.');
        }

        $user->update(['status' => $data['status'], 'is_admin' => true]);
        $user->roles()->sync($data['role_ids']);
        AuditLogService::log('staff.updated', 'roles', "Updated staff roles/status for {$user->email}", $user);

        return back()->with('success', "Updated administrator '{$user->name}'.");
    }

    public function activityLogs(Request $request): View
    {
        $query = AdminActivityLog::with('user')->latest('created_at');

        if ($request->filled('module')) {
            $query->where('module', $request->string('module'));
        }
        if ($request->filled('q')) {
            $q = '%'.$request->string('q').'%';
            $query->where(fn ($sub) => $sub->where('description', 'like', $q)->orWhere('action', 'like', $q));
        }

        $logs = $query->paginate(30)->withQueryString();
        $modules = AdminActivityLog::select('module')->distinct()->pluck('module');

        return view('admin.roles.activity-logs', compact('logs', 'modules'));
    }

    public function securitySettings(TotpService $totp): View
    {
        /** @var User $user */
        $user = Auth::user();
        $pendingSecret = session('pending_2fa_secret');
        if (! $user->two_factor_enabled && ! $pendingSecret) {
            $pendingSecret = $totp->generateSecret();
            session(['pending_2fa_secret' => $pendingSecret]);
        }

        $otpAuthUrl = $pendingSecret
            ? $totp->otpAuthUrl(app(\App\Services\SettingsService::class)->get('store_name', 'Admin'), $user->email, $pendingSecret)
            : null;

        return view('admin.roles.security', [
            'user' => $user,
            'pendingSecret' => $pendingSecret,
            'otpAuthUrl' => $otpAuthUrl,
        ]);
    }

    public function enableTwoFactor(Request $request, TotpService $totp): RedirectResponse
    {
        $data = $request->validate([
            'code' => ['required', 'string'],
        ]);

        $secret = session('pending_2fa_secret');
        if (! $secret || ! $totp->verify($secret, $data['code'])) {
            return back()->withErrors(['code' => 'Invalid 6-digit authenticator code. Please verify your app clock and retry.']);
        }

        /** @var User $user */
        $user = Auth::user();
        $recoveryCodes = $totp->generateRecoveryCodes();

        $user->update([
            'two_factor_enabled' => true,
            'two_factor_secret' => $secret,
            'two_factor_recovery_codes' => $recoveryCodes,
        ]);

        session()->forget('pending_2fa_secret');
        session(['admin_2fa_verified' => true]);
        AuditLogService::log('security.2fa_enabled', 'roles', 'Enabled two-factor authentication', $user);

        return back()->with('success', 'Two-factor authentication is now enabled. Save your recovery codes securely.');
    }

    public function disableTwoFactor(Request $request): RedirectResponse
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
        ]);

        /** @var User $user */
        $user = Auth::user();
        $user->update([
            'two_factor_enabled' => false,
            'two_factor_secret' => null,
            'two_factor_recovery_codes' => null,
        ]);

        AuditLogService::log('security.2fa_disabled', 'roles', 'Disabled two-factor authentication', $user);

        return back()->with('success', 'Two-factor authentication has been disabled.');
    }
}
