<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Registering dashboard admins. Only a signed-in admin can reach this, so
 * strangers cannot sign themselves up to read the contact messages.
 */
class AdminUserController extends Controller
{
    public function index(): View
    {
        return view('admin.admins.index', [
            'admins' => User::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        User::create($data); // password is hashed by the model cast

        return redirect()
            ->route('dashboard.admins.index')
            ->with('success', $data['name'].' can now sign in to the dashboard.');
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($user->is($request->user())) {
            return back()->with('error', 'You cannot remove your own account while signed in.');
        }

        $user->delete();

        return redirect()
            ->route('dashboard.admins.index')
            ->with('success', $user->name.' was removed.');
    }
}
