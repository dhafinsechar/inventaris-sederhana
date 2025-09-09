<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Spatie\Permission\Models\Role;
use Illuminate\Validation\Rule;


class UsersController extends Controller
{
    public function index(Request $request)
    {
        if ($request->get('search')) {
            $users = User::where('name', 'like', "%" . $request->search . "%")
                ->latest()->paginate(10)->withQueryString();
        } else {
            $users = User::latest()->paginate(10)->withQueryString();
        }

        return view('pages.users.index', compact('users'));
    }

    public function create()
    {
        $roles = Role::all(); // Ambil semua nama role
        return view('pages.users.create', compact('roles'));
    }

   public function store(Request $request)
{
    $validator = Validator::make($request->all(), [
        "name" => "required|min:3",
        "email" => "required|email|unique:users,email",
        'password' => 'required|min:6|confirmed',
        "role" => [
            'required',
            Rule::in(Role::pluck('name')->toArray())
        ],
    ]);

    if ($validator->fails()) {
        return redirect()->back()->withInput()->withErrors($validator);
    }

    $validated = $validator->validated();
    $validated['password'] = Hash::make($validated['password']);

    $user = User::create($validated);
    $user->assignRole($validated['role']);

    return redirect()->route('users.index')->with('success', 'User berhasil dibuat');
}


    public function edit($id)
    {
        $user = User::findOrFail($id);
        $roles = Role::all();

        return view('pages.users.edit', compact('user', 'roles'));
    }

    public function update(Request $request, $id)
{
    $user = User::findOrFail($id);

    $validator = Validator::make($request->all(), [
        "name" => "required|min:3",
        "email" => "required|email|unique:users,email," . $user->id,
        "password" => "nullable|min:6|confirmed",
        "role" => [
            'required',
            Rule::in(Role::pluck('name')->toArray())
        ],
    ]);

    if ($validator->fails()) {
        return redirect()->back()->withInput()->withErrors($validator);
    }

    $validated = $validator->validated();

    if ($request->filled('password')) {
        $validated['password'] = Hash::make($request->password);
    } else {
        unset($validated['password']);
    }

    $user->update($validated);
    $user->syncRoles([$validated['role']]);

    return redirect()->route('users.index')->with('success', 'User berhasil diperbarui');
}


    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->route('users.index')->with('success', 'User berhasil dihapus');
    }
}
