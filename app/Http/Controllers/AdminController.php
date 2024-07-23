<?php

namespace App\Http\Controllers;

use App\Models\alumni;
use App\Models\Alumni as ModelsAlumni;
use App\Models\Beasiswa;
use App\Models\Event;
use App\Models\Jobfair;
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

        if (request()->has('filter-button')) {
            $filter = request()->get('filter-button');
            if ($filter === 'minggu_ini') {
                $alumnis->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()]);
            } elseif ($filter === 'bulan_ini') {
                $alumnis->whereMonth('created_at', [now()->startOfMonth(), now()->endOfMonth()]);
            } elseif ($filter === 'tahun_ini') {
                $alumnis->whereMonth('created_at', [now()->startOfYear(), now()->endOfYear()]);
            }
        }

        // Fetch the results after applying search and filter
        $alumnis = $alumnis->get();

        return view('admin.master-alumni', [
            'alumnis' => $alumnis,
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

        return redirect()->route('alumnis.index')->with('success', 'Data alumni berhasil ditambahkan!!');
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

        $alumni->update($validated);

        return redirect()->route('alumnis.index')->with('success', 'Data alumni berhasil diubah!!');
    }

    public function destroyAlumni(Alumni $alumni){
        $alumni->delete();

        return redirect()->route('alumnis.index')->with('success', 'Data alumni berhasil dihapus!!');
    }

    public function showAlumni(){
        $alumnis = Alumni::latest()->get();

        return view('print-out.alumni', [
            'alumnis' => $alumnis,
        ]);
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
            'events' => $events->get(),
        ]);
    }

    public function createEvent(){
        return view('admin.create-event');
    }

    public function storeEvent(){
        /* START POST REQUEST DATA */

        $validated = request()->validate([
            'event_name' => 'required|min:3|max:40',
            'event_date' => 'required|date',
            'location' => 'required|max:120',
            'event_time' => 'required',
            'note' => 'required|max:120',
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

    public function editEvent(Event $event){
        $editing = true;

        return view('admin.create-event', compact('event', 'editing'));
    }

    public function updateEvent(Event $event){
        $validated = request()->validate([
            'event_name' => 'required|min:3|max:40',
            'event_date' => 'required|date',
            'location' => 'required|max:120',
            'event_time' => 'required',
            'note' => 'required|max:120',
        ]);

        $event->update($validated);

        return redirect()->route('events.index')->with('success', 'Data event berhasil diubah!!');
    }

    public function destroyEvent(Event $event){
        $event->delete();

        return redirect()->route('events.index')->with('success', 'Data event berhasil dihapus!!');
    }

    public function showEvent(){
        $events = Event::latest()->get();

        return view('print-out.event', [
            'events' => $events,
        ]);
    }

    // End Event Function

    // Jobfair Function

    public function indexJobfair(){
        $jobfairs = Jobfair::all();
        return view('admin.master-jobfair', ['jobfairs' => $jobfairs]);
    }

    public function createJobfair(){
        return view('admin.create-jobfair');
    }



    // end Jobfair Function

    // Beasiswa Function

    public function indexBeasiswa(){
        $beasiswas = Beasiswa::all();
        return view('admin.master-beasiswa', ['beasiswas' => $beasiswas]);
    }

    public function createBeasiswa(){
        return view('admin.create-beasiswa');
    }

    // end Beasiswa Function

    // University Function

    public function indexUniversity(){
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

        if (request()->has('filter-button')) {
            $filter = request()->get('filter-button');
            if ($filter === 'minggu_ini') {
                $alumnis->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()]);
            } elseif ($filter === 'bulan_ini') {
                $alumnis->whereMonth('created_at', [now()->startOfMonth(), now()->endOfMonth()]);
            } elseif ($filter === 'tahun_ini') {
                $alumnis->whereMonth('created_at', [now()->startOfYear(), now()->endOfYear()]);
            }
        }

        // Fetch the results after applying search and filter
        $alumnis = $alumnis->get();

        return view('admin.master-university', [
            'alumnis' => $alumnis,
        ]);
    }

    public function showUniversity(){
        $alumnis = Alumni::latest()->get();

        return view('print-out.university', [
            'alumnis' => $alumnis,
        ]);
    }

    // End University Function

    // Job Function
    public function indexJob(){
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

        if (request()->has('filter-button')) {
            $filter = request()->get('filter-button');
            if ($filter === 'minggu_ini') {
                $alumnis->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()]);
            } elseif ($filter === 'bulan_ini') {
                $alumnis->whereMonth('created_at', [now()->startOfMonth(), now()->endOfMonth()]);
            } elseif ($filter === 'tahun_ini') {
                $alumnis->whereMonth('created_at', [now()->startOfYear(), now()->endOfYear()]);
            }
        }

        // Fetch the results after applying search and filter
        $alumnis = $alumnis->get();

        return view('admin.master-Job', [
            'alumnis' => $alumnis,
        ]);
    }

    public function showJob(){
        $alumnis = Alumni::latest()->get();

        return view('print-out.job', [
            'alumnis' => $alumnis,
        ]);
    }

    // End Job Function

    // Data Tambahan Function

    public function indexInformation(){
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

        if (request()->has('filter-button')) {
            $filter = request()->get('filter-button');
            if ($filter === 'minggu_ini') {
                $alumnis->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()]);
            } elseif ($filter === 'bulan_ini') {
                $alumnis->whereMonth('created_at', [now()->startOfMonth(), now()->endOfMonth()]);
            } elseif ($filter === 'tahun_ini') {
                $alumnis->whereMonth('created_at', [now()->startOfYear(), now()->endOfYear()]);
            }
        }

        // Fetch the results after applying search and filter
        $alumnis = $alumnis->get();

        return view('admin.master-information', [
            'alumnis' => $alumnis,
        ]);
    }

    public function showInformation(){
        $alumnis = Alumni::latest()->get();

        return view('print-out.information', [
            'alumnis' => $alumnis,
        ]);
    }

    // End Data Tambahan Function
}
