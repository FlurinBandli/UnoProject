<?php

namespace App\Http\Controllers\Profile;

use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\Image;
use App\Http\Controllers\Controller;

class AvatarController extends Controller
{
    public function index()
    {
        $avatars = Image::where('type','avatar')
            ->orderBy('sort_order')
            ->get()
            ->map(fn($img) => [
                'id' => $img->id,
                'src' => asset($img->path),
                'label' => $img->name,
            ]);

        return Inertia::render('Profile/Avatar', [
            'avatars' => $avatars,
            'current' => auth()->user()->avatar_id,
        ]);
    }

    public function choose(Request $request)
    {
        $data = $request->validate([
            'avatar_id' => ['required','exists:images,id'],
        ]);
        
        $user = $request->user();
        $user->avatar_id = $data['avatar_id'];
        $user->save();


        return redirect('/welcome')->with('success', 'Lobby closed.');
        }
}
