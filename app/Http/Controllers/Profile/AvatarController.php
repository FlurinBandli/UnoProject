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
        $data = $request->validate([
            'avatar_id' => ['required', 'integer'],
        ]);

        $avatarQuery = Image::query()
            ->where('id', $data['avatar_id'])
            ->where(function ($q) {
                $q->where('type', 'avatar');
                if (Schema::hasColumn('images', 'bild_value')) {
                    $q->orWhere('bild_value', 'avatar');
                }
            });

        $avatar = $avatarQuery->firstOrFail();

        $user = $request->user();

        $user->forceFill([
            'avatar_id' => $avatar->id,
        ])->save();

        return back(303)->with('status','avatar-updated');
    }
}