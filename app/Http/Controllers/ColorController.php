<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\User;
use App\Models\Color;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ColorController extends Controller {
    public function index()
    {
        $colors = Color::all();
        return response()->json($colors);
    }

    public function show(Color $color)
    {
        return response()->json($color);
    }

    public function store(Request $request)
    {
        $color = new Color;
        $color->color = $request->color;
        $color->save();
        return response()->json($color, 201);
    }

    public function update(Request $request, Color $color)
    {
        $color->color = $request->color;
        $color->save();
        return response()->json($color, 200);
    }

    public function destroy(Color $color)
    {
        $color->delete();
        return response()->json(null, 204);
    }
}
