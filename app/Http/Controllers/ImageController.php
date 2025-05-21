<?php

namespace App\Http\Controllers;

use App\Models\Picture;
use App\Models\User;
use Illuminate\Http\Request;

class ImageController extends Controller{
    // Function to create an image
    public function createImage(Request $request) {
        try {
            $image = new Picture();
            $image->bild_value = $request->input('bild_value');
            $image->save();

            return response()->json([
                'message' => 'Image created successfully',
                'image' => $image
            ], 201); // 201 = Created
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error creating image',
                'error' => $e->getMessage()
            ], 500); // 500 = Internal Server Error
        }
    }
    // Function to read an image
    public function readImage($id) {
        try {
            $image = Picture::find($id);

            if ($image) {
                return response()->json($image, 200);
            } else {
                return response()->json(['message' => 'Image not found'], 404);
            }
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error retrieving image',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    // Function to update an image
    public function updateImage(Request $request, $id){
        try {
            $image = Picture::find($id);

            if ($image) {
                $image->bild_value = $request->input('bild_value');
                $image->save();

                return response()->json([
                    'message' => 'Image updated successfully',
                    'image' => $image
                ]);
            } else {
                return response()->json(['message' => 'Image not found'], 404);
            }
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'An error occurred while updating the image',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    // Function to delete an image
    public function deleteImage($id){
        try {
            $image = Picture::find($id);
        
            if ($image) {
                $image->delete();
                return response()->json(['message' => 'Image deleted successfully']);
            } else {
                return response()->json(['message' => 'Image not found'], 404);
            }
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'An error occurred while deleting the image',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
