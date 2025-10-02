<?php

namespace App\Http\Controllers\Profile;

use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\Image;
use App\Http\Controllers\Controller;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Schema;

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
            'selected' => request()->user()->avatar_id,
        ]);
    }

    public function choose(Request $request)
    {
        $validated = $request->validate([
            'avatar_id' => [
                'required',
                'integer',
                Rule::exists('images', 'id')->where(function ($q) {
                    $q->where('type', 'avatar')
                    ->orWhere('bild_value', 'avatar');
                }),
            ],
        ]);

        $user = $request->user();

        $data = ['avatar_id' => $validated['avatar_id']];

        if (Schema::hasColumn('users', 'avatar_selected_at')) {
            $data['avatar_selected_at'] = now();
        }

        $user->forceFill($data)->save();

        return redirect()->intended(route('welcome'));
    }
}