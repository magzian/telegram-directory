<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\AdminUserAccessRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class UserAccessController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Admin/Users/Index', [
            'users' => User::query()->orderBy('email')->get(['id', 'name', 'email', 'role', 'google_id']),
            'roles' => ['viewer', 'socials', 'moderator', 'admin'],
        ]);
    }

    public function store(AdminUserAccessRequest $request): RedirectResponse
    {
        $attributes = $request->validated();

        User::create([
            ...$attributes,
            'password' => Hash::make(Str::random(64)),
        ]);

        return to_route('admin.users.index')->with('success', 'User access added. They can now sign in with their invited Google account.');
    }

    public function update(AdminUserAccessRequest $request, User $user): RedirectResponse
    {
        $user->update($request->validated());

        return to_route('admin.users.index')->with('success', 'User role updated.');
    }
}
