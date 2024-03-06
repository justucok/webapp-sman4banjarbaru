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

        $validated = request()->validate([
            'name' => 'required|min:3|max:40',
            'birth' => 'required|date',
            'address' => 'required|max:120',
            'phone' => 'required|numeric|min:12|max:13',
            'graduate' => 'required|numeric|min:2|max:4',
            'class' => 'required|regex:/^[A-Z]+$/|max:8',
            'university' => 'required|min:3',
            'major' => 'required|min:3',
            'job' => 'required|min:3',
            'office_address' => 'required|max:120',
            'achievement' => 'required|',
            'instagram_account' => 'required|',
            'facebook_account' => 'required|',
            'other_account' => 'required|',
        ]);

        // dump(request()->get(Alumni::all()));

        $alumni = Alumni::create([
            'name' => $validated['name'],
            'birth' => $validated['birth'],
            'address' => $validated['address'],
            'phone' => $validated['phone'],
            'graduate' => $validated['graduate'],
            'class' => $validated['class'],
            'university' => $validated['university'],
            'major' => $validated['major'],
            'job' => $validated['job'],
            'office_address' => $validated['office_address'],
            'achievement' => $validated['achievement'],
            'instagram_account' => $validated['instagram_account'],
            'facebook_account' => $validated['facebook_account'],
            'other_account' => $validated['other_account'],
            'image_url' => request()->get('image_url', ''),
        ]);
        $alumni->save();

        return redirect()->route('dashboard')->with('success', 'Data Diri Berhasil Ditambahkan!');
    }
}
