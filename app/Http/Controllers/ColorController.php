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
        try {
            return response()->json($color);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Failed to show color: ' . $e->getMessage()], 500);
        }
    }

    public function store(Request $request)
    {
        try {
            $color = new Color;
            $color->color = $request->color;
            $color->save();
            return response()->json($color, 201);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Failed to store color: ' . $e->getMessage()], 500);
        }
    }

    public function update(Request $request, Color $color)
    {
        try {
            $color->color = $request->color;
            $color->save();
            return response()->json($color, 200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Failed to update color: ' . $e->getMessage()], 500);
        }
    }

    public function destroy(Color $color)
    {
        try {
            $color->delete();
            return response()->json(null, 204);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Failed to delete color: ' . $e->getMessage()], 500);
        }
    }
}
