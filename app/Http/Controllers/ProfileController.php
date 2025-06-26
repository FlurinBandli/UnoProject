<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Models\User;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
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
    public function createImage(Request $request): RedirectResponse
    {
        if ($request->hasFile('image')) {
            $image = $request->file('image'); // UploadedFile Objekt

            // 1. Dateiname
            $name = $image->getClientOriginalName();

            // 2. Binärinhalt
            $content = file_get_contents($image->getRealPath());

            // 3. MIME-Typ
            $mime = $image->getMimeType();

            $id = $request->user()->id;

            try{
                User::where('id', $id)
                ->update([
                    'path' => $name,
                    'filetype' => $mime,
                    'size' =>  strlen($content) . ' bytes',
                    'profile_image' => $content,
                ]);
            }catch (\Exception $e) {
                Log::error('Fehler beim Hochladen des Bildes', [
                    'Fehlermeldung' => $e->getMessage(),
                ]);
            }
        } else {
            Log::warning('Kein Bild erhalten');
        }

        return Redirect::route('profile.edit')->with('status', 'Profile image updated successfully.');
    }
    public function deleteImage(Request $request): RedirectResponse
    {
        $id = $request->user()->id;
        if (!$id) {
            Log::error('User ID not found');
            return Redirect::route('profile.edit')->withErrors(['error' => 'User not found']);
        }

        try{
            User::where('id', $id)
            ->update([
                'path' => NULL,
                'filetype' => NULL,
                'size' =>  NULL,
                'profile_image' => NULL,
            ]);
        }catch (\Exception $e) {
            Log::error('Fehler beim Hochladen des Bildes', [
                'Fehlermeldung' => $e->getMessage(),
            ]);
        }

        return Redirect::route('profile.edit')->with('status', 'image deleted successfully.');
    }
}
