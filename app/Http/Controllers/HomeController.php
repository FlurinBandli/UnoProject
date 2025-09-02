<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth'); // Apply the 'auth' middleware
    }

    public function index()
    {
        // Get the currently logged-in user
        $user = Auth::user();

        // Pass the user data to the view
        return view('welcome', compact('user'));
    }
}
