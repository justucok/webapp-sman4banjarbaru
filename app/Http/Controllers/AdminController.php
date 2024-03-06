<?php

namespace App\Http\Controllers;

use App\Models\alumni;
use App\Models\Alumni as ModelsAlumni;
use App\Models\Event;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    // Alumni Function

    public function indexAlumni(){

        if (!auth()->user()->is_admin) {
            abort(403);
        }

        $alumnis = Alumni::query();

        if (request()->has('search')) {
            $alumnis->where('name', 'like', '%' . request()->get('search') . '%');
        }

        if (request()->has('filter')) {
            $alumnis->where('graduate', request()->get('filter'));
        }

        // Fetch the results after applying search and filter
        $alumnis = $alumnis->get();

        return view('admin.master-alumni', [
            'alumnis' => $alumnis
        ]);
    }

    public function createAlumni(){
        return view('admin.create-alumni');
    }

    public function storeAlumni(){

        /* START POST REQUEST DATA */

        $validated = request()->validate([
            'name' => 'required|min:3|max:40',
            'birth' => 'required|date',
            'address' => 'required|max:120',
            'phone' => 'required|numeric',
            'graduate' => 'required|numeric',
            'class' => 'required',
            'university' => 'required|min:3',
            'major' => 'required|min:3',
            'job' => 'required|min:3',
            'office_address' => 'required|max:120',
            'achievement' => 'required',
            'instagram_account' => 'required',
            'facebook_account' => 'required',
            'other_account' => 'required',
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

        /* END POST REQEST DATA */

        return redirect()->route('alumnis.index');
    }

    public function editAlumni(Alumni $alumni){

        $editing = true;

        return view('admin.create-alumni', compact('alumni', 'editing'));

    }

    public function updateAlumni(Alumni $alumni){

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

        return redirect()-route('alumnis.edit', compact('alumni', 'editing'));

    }

    public function destroyAlumni(Alumni $alumni){

        $alumni->delete();

        return redirect()->route('alumnis.index');
    }

    // End Alumni Function

    // Event Function

    public function indexEvent(){

        if (!auth()->user()->is_admin) {
            abort(403);
        }

        $events = Event::orderBy('created_at', 'asc');

        if (request()->has('search')) {
            $events = $events->where('event_name', 'like', '%' . request()->get('search', '') . '%');
        }

        return view('admin.master-event', [
            'events' => $events->get()
        ]);

    }

    // End Event Function





    // public function showAlumni(Alumni $alumni){

    //     return view('admin.show-alumni', [
    //         'alumni' => $alumni
    //     ]);
    // }



    public function createEvent(){
        return view('admin.create-event');
    }

    public function storeEvent(){

        /* START POST REQUEST DATA */

        $validated = request()->validate([
            'event_name' => 'required|min:3|max:40',
            'event_date' => 'required|date',
            'location' => 'required|max:120',
            'event_time' => 'required|',
            'note' => 'required|min:3|max:40',
        ]);

        $event = Event::create([
            'event_name' => request()->get('event_name', null),
            'event_date' => request()->get('event_date', null),
            'location' => request()->get('location', null),
            'event_time' => request()->get('event_time', null),
            'note' => request()->get('note', null),
        ]);
        $event->save();

        /* END POST REQEST DATA */

        return redirect()->route('events.index');

    }

}
