<?php

namespace App\Http\Controllers;

use App\Models\alumni;
use App\Models\Alumni as ModelsAlumni;
use App\Models\Event;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function indexAlumni(){
        /* START TEST POST DATA */

        // $alumni = new Alumni([
        //     'name' => 'Dewi',
        //     'birth' => '2002-02-20',
        //     'address' => 'banjarbaru',
        //     'phone' => '081544632325',
        //     'graduate' => 2020,
        //     'class' => '12 tkj b',
        //     'university' => 'tidak',
        //     'major' => '',
        //     'job' => 'pengangguran',
        //     'office_address' => 'banjarbaru',
        //     'achievement' => '',
        //     'instagram_account' => '@gatau',
        //     'facebook_account' => 'tidak ada',
        //     'other_account' => 'tidak ada',
        //     'image_url' => '',
        // ]);
        // $alumni->save();

        /* END TEST POST DATA */

        /* START TEST GET ALL DATA */

        // dump(Alumni::all());

        /* END TEST GEST ALL DATA */

        /* START SEND ALL DATA */

        return view('admin.master-alumni', [
            'alumnis' => Alumni::all()
        ]);

        /* END SEND ALL DATA */
    }

    public function indexEvent(){

        /* START TEST POST DATA */

        // $event = new Event([
        //     'event_name' => 'lulusan',
        //     'event_date' => '2004-02-27',
        //     'location' => 'lapangan',
        //     'event_time' => '08:00',
        //     'note' => 'gada',
        // ]);
        // $event->save();

        /* END TEST POST DATA */

        /* START TEST GET ALL DATA */

        // dump(Event::all());

        /* END TEST GET ALL DATA */

        /* START SEND ALL DATA */

        return view('admin.master-event', [
            'events' => Event::orderBy('created_at', 'desc')->get()
        ]);

        /* END SEND ALL DATA */
    }

    public function createAlumni(){
        return view('admin.create-alumni');
    }

    public function storeAlumni(){

        /* START TEST REQUEST DATA */

        dump(request()->get('name', null));

        /* END TEST REQUEST DATA */

        /* START POST REQUEST DATA */

        $alumni = Alumni::create([
            'name' => request()->get('name', null),
            'birth' => request()->get('birth', null),
            'address' => request()->get('address', null),
            'phone' => request()->get('phone', null),
            'graduate' => request()->get('graduate', null),
            'class' => request()->get('class', null),
            'university' => request()->get('university', null),
            'major' => request()->get('major', null),
            'job' => request()->get('job', null),
            'office_address' => request()->get('office_address', null),
            'achievement' => request()->get('achievement', null),
            'instagram_account' => request()->get('instagram_account', null),
            'facebook_account' => request()->get('facebook_account', null),
            'other_account' => request()->get('other_account', null),
        ]);
        $alumni->save();

        /* END POST REQEST DATA */

        return redirect()->route('alumni-store');
    }

    public function createEvent(){
        return view('admin.create-event');
    }
    
    public function storeEvent(){

        /* START TEST REQUEST DATA */

        dump(request()->get('event_name', null));

        /* END TEST REQUEST DATA */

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

        return redirect()->route('event-store');

    }

}
