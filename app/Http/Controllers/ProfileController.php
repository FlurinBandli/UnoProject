<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Inertia\Inertia;
use Inertia\Response;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): Response
    {
        return Inertia::render('Profile/Edit', [
            'mustVerifyEmail' => $request->user() instanceof MustVerifyEmail,
            'status' => session('status'),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.edit');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validate([
            'password' => ['required', 'current-password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }

    /**
     * Show the user's avatar selection.
     */
    public function avatar(Request $request)
    {
        $avatars = [
            ['id' => 'red-panda', 'src' => 'images/avatars/Red-Panda.png', 'label' => 'Roter Panda'],
            ['id' => 'gorilla', 'src' => 'images/avatars/Gorilla.png', 'label' => 'Gorilla'],
            ['id' => 'panda', 'src' => 'images/avatars/Panda.png', 'label' => 'Panda'],
            ['id' => 'lynx', 'src' => 'images/avatars/Lynx.png', 'label' => 'Luchs'],
            ['id' => 'manatee', 'src' => 'images/avatars/manatee.png', 'label' => 'Seekuh'],
            ['id' => 'turtle', 'src' => 'images/avatars/Turtle.png', 'label' => 'Schildkröte'],
            ['id' => 'frog', 'src' => 'images/avatars/Frog.png', 'label' => 'Frosch'],
            ['id' => 'owl', 'src' => 'images/avatars/Owl.png', 'label' => 'Eule'],
        ];

        return Inertia::render('Profile/Avatar', [
            'avatars' => $avatars,
            'selected' => $request->user()->avatar ?? null,
        ]);
    }

    /**
     * Save the user's avatar selection.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'avatar' => ['required','string','in:red-panda,gorilla,panda,lynx,manatee,turtle,frog,owl'],
        ]);

        $user = $request->user();
        $user->avatar = $data['avatar'];
        $user->avatar_selected_at = now();
        $user->save();

        return redirect()->route('welcome');
    }
}
