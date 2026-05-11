<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    private const MANAGEABLE_ROLES = ['admin', 'operations', 'viewer'];

    public function index(Request $req)
    {
        $users = User::with('roles')
            ->when($req->search, fn($q, $v) => $q->where(fn($q) => $q
                ->where('name', 'like', "%$v%")
                ->orWhere('email', 'like', "%$v%")))
            ->when($req->role, fn($q, $v) => $q->whereHas('roles', fn($q) => $q->where('name', $v)))
            ->latest()->paginate(25)->withQueryString();

        return view('admin.users.index', [
            'users' => $users,
            'roles' => self::MANAGEABLE_ROLES,
        ]);
    }

    public function create()
    {
        return view('admin.users.form', [
            'user'  => null,
            'roles' => self::MANAGEABLE_ROLES,
        ]);
    }

    public function store(Request $req)
    {
        $data = $req->validate([
            'name'                  => ['required', 'string', 'max:255'],
            'email'                 => ['required', 'email', 'unique:users,email'],
            'password'              => ['required', 'string', 'min:8', 'confirmed'],
            'role'                  => ['required', 'in:' . implode(',', self::MANAGEABLE_ROLES)],
            'is_active'             => ['boolean'],
        ]);

        $user = User::create([
            'name'      => $data['name'],
            'email'     => $data['email'],
            'password'  => Hash::make($data['password']),
            'is_active' => $req->boolean('is_active', true),
        ]);

        $user->assignRole($data['role']);

        return redirect()->route('admin.users.index')->with('success', 'User created.');
    }

    public function edit(User $user)
    {
        return view('admin.users.form', [
            'user'  => $user->load('roles'),
            'roles' => self::MANAGEABLE_ROLES,
        ]);
    }

    public function update(Request $req, User $user)
    {
        $data = $req->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'email', 'unique:users,email,' . $user->id],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'role'     => ['required', 'in:' . implode(',', self::MANAGEABLE_ROLES)],
            'is_active'=> ['boolean'],
        ]);

        $user->update([
            'name'      => $data['name'],
            'email'     => $data['email'],
            'is_active' => $req->boolean('is_active', true),
            ...($data['password'] ? ['password' => Hash::make($data['password'])] : []),
        ]);

        $user->syncRoles([$data['role']]);

        return redirect()->route('admin.users.index')->with('success', 'User updated.');
    }

    public function toggleActive(User $user)
    {
        abort_if($user->id === auth()->id(), 403, 'You cannot disable your own account.');
        $user->update(['is_active' => !$user->is_active]);
        return redirect()->route('admin.users.index')
            ->with('success', 'User ' . ($user->is_active ? 'enabled' : 'disabled') . '.');
    }

    public function destroy(User $user)
    {
        abort_if($user->id === auth()->id(), 403, 'You cannot delete your own account.');
        $user->delete();
        return redirect()->route('admin.users.index')->with('success', 'User deleted.');
    }
}
