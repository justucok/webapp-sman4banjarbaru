<?php

namespace App\Http\Controllers;

use App\Models\alumni;
use App\Models\Alumni as ModelsAlumni;
use App\Models\Event;
use Illuminate\Http\Request;

class AdminController extends Controller
{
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

    public function createAlumni(){
        return view('admin.create-alumni');
    }

    public function storeAlumni(){

        /* START TEST REQUEST DATA */

        // dump(request()->get('name', null));

        /* END TEST REQUEST DATA */

        /* START POST REQUEST DATA */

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

        /* END POST REQEST DATA */

        return redirect()->route('alumnis.index');
    }

    public function createEvent(){
        return view('admin.create-event');
    }

    public function storeEvent(){

        /* START POST REQUEST DATA */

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
