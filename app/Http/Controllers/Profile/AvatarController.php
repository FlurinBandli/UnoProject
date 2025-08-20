<?php

namespace App\Http\Controllers\Profile;

use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Http\Controllers\Controller;

class AvatarController extends Controller
{
    public function show(Request $request)
    {
        // Static list
        $avatars = [
            ['id' => 'red-panda', 'src' => '/images/avatar_icons/Red-Panda.svg', 'label' => 'Roter Panda'],
            ['id' => 'gorilla', 'src' => '/images/avatar_icons/Gorilla.svg', 'label' => 'Gorilla'],
            ['id' => 'panda', 'src' => '/images/avatar_icons/Panda.svg', 'label' => 'Panda'],
            ['id' => 'lynx', 'src' => '/images/avatar_icons/Lynx.svg', 'label' => 'Luchs'],
            ['id' => 'manatee', 'src' => '/images/avatar_icons/Manatee.svg', 'label' => 'Seekuh'],
            ['id' => 'turtle', 'src' => '/images/avatar_icons/Turtle.svg', 'label' => 'Schildkröte'],
            ['id' => 'frog', 'src' => '/images/avatar_icons/Frog.svg', 'label' => 'Frosch'],
            ['id' => 'owl', 'src' => '/images/avatar_icons/Owl.svg', 'label' => 'Eule'],
        ];

        return Inertia::render('Profile/Avatar', [
            'avatars' => $avatars,
            'selected' => $request->user()->avatar ?? null,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'avatar' => ['required', 'string', 'in:red-panda,gorilla,panda,lynx,manatee,turtle,frog,owl'],
        ]);

        $user = $request->user();
        $user->avatar = $data['avatar'];
        $user->avatar_selected_at = now();
        $user->save();

        return redirect()->intended('/welcome');
    }
}
