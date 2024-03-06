<?php

namespace App\Http\Controllers;

use App\Models\Alumni;
use App\Models\Event;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index() {

        // dump(Event::all());
        $events = Event::orderBy('created_at', 'desc');

        if (request()->has('search')) {
            $events = $events->where('event_name', 'like', '%' . request()->get('search', '') . '%');
        }

        return view('users.dashboard', [
            'events' => $events->get()
        ]);

    }

    public function profile() {
        return view('users.profile');
    }

    public function store() {

        // dump(request()->get(Alumni::all()));

        $alumni = Alumni::create([
            'name' => request()->get('name', null),
            'birth' => request()->get('birth', null),
            'address' => request()->get('address', null),
            'phone' => request()->get('phone', null),
            'graduate' => request()->get('graduate', null),
            'class' => request()->get('class', null),
            'university' => request()->get('university', ''),
            'major' => request()->get('major', ''),
            'job' => request()->get('job', ''),
            'office_address' => request()->get('office_address', ''),
            'achievement' => request()->get('achievement', ''),
            'instagram_account' => request()->get('instagram_account', ''),
            'facebook_account' => request()->get('facebook_account', ''),
            'other_account' => request()->get('other_account', ''),
            'image_url' => request()->get('image_url', ''),
        ]);
        $alumni->save();

        return redirect()->route('profile');
    }
}
