<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index() {

        // dump(Event::all());

        return view('users.dashboard', [
            'events' => Event::orderBy('created_at', 'desc')->get()
        ]);

    }

    public function profile() {
        return view('users.profile');
    }
}
