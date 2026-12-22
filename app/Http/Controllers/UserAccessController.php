<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** Manages user accounts and their module-level permissions. */
class UserAccessController extends Controller
{
    public function index()
    {
        $users = User::query()
            ->withCount(['item', 'voucherEntry'])
            ->orderBy('name')
            ->get();

        return view('users.index', compact('users'));
    }

    public function options()
    {
        return User::query()
            ->orderBy('name')
            ->get(['id', 'name']);
    }

    public function create()
    {
        $user = new User;

        return view('users.form', [
            'user' => $user,
            'modules' => config('access.modules'),
            'permissions' => [],
            'isCreating' => true,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->rules(true));

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'is_admin' => $request->boolean('is_admin'),
            'is_active' => $request->boolean('is_active'),
            'permissions' => $this->normalizePermissions($validated['permissions'] ?? []),
        ]);

        return redirect()->route('users.index')->with('success', "{$user->name} was added.");
    }

    public function edit(User $user)
    {
        $user->load([
            'item.category',
            'item.uom',
            'voucherEntry.voucher',
            'voucherEntry.party',
            'voucherEntry.project',
        ]);

        return view('users.form', [
            'user' => $user,
            'modules' => config('access.modules'),
            'permissions' => $user->permissions ?? [],
            'isCreating' => false,
        ]);
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate($this->rules(false, $user));
        $isAdmin = $request->boolean('is_admin');
        $isActive = $request->boolean('is_active');

        if ($user->is($request->user()) && (! $isAdmin || ! $isActive)) {
            return back()->withErrors(['is_admin' => 'You cannot remove your own administrator access or deactivate your account.'])->withInput();
        }

        $losesLastAdministrator = $user->is_admin
            && $user->is_active
            && (! $isAdmin || ! $isActive)
            && ! User::query()->where('is_admin', true)->where('is_active', true)->whereKeyNot($user->id)->exists();

        if ($losesLastAdministrator) {
            return back()->withErrors(['is_admin' => 'At least one active administrator must remain.'])->withInput();
        }

        $user->fill([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'is_admin' => $isAdmin,
            'is_active' => $isActive,
            'permissions' => $this->normalizePermissions($validated['permissions'] ?? []),
        ]);

        if (! empty($validated['password'])) {
            $user->password = $validated['password'];
        }

        $user->save();

        return redirect()->route('users.index')->with('success', "{$user->name} was updated.");
    }

    private function rules(bool $creating, ?User $user = null): array
    {
        $permissions = collect(config('access.modules'))
            ->flatMap(fn (array $module, string $key) => array_map(
                fn (string $action) => "{$key}.{$action}",
                array_keys($module['actions'])
            ))
            ->all();

        return [
            'name' => ['required', 'string', 'max:20'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user?->id)],
            'password' => [$creating ? 'required' : 'nullable', 'confirmed', 'min:8'],
            'is_admin' => [$creating ? 'sometimes' : 'required', 'boolean'],
            'is_active' => ['required', 'boolean'],
            'permissions' => ['sometimes', 'array'],
            'permissions.*' => ['string', Rule::in($permissions)],
        ];
    }

    private function normalizePermissions(array $permissions): array
    {
        foreach (config('access.modules') as $module => $definition) {
            $requiresView = array_intersect(
                array_map(fn (string $action) => "{$module}.{$action}", ['create', 'edit', 'delete', 'export']),
                $permissions
            );

            if ($requiresView && isset($definition['actions']['view'])) {
                $permissions[] = "{$module}.view";
            }
        }

        foreach (config('access.permission_dependencies') as $permission => $dependencies) {
            if (in_array($permission, $permissions, true)) {
                $permissions = array_merge($permissions, $dependencies);
            }
        }

        return array_values(array_unique($permissions));
    }
}
