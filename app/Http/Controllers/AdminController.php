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

    public function indexAlumni()
    {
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

    public function createAlumni()
    {
        return view('admin.create-alumni');
    }

    public function storeAlumni()
    {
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

    public function editAlumni(Alumni $alumni)
    {
        $editing = true;

        return view('admin.create-alumni', compact('alumni', 'editing'));
    }

    public function updateAlumni(Alumni $alumni)
    {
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

    public function destroyAlumni(Alumni $alumni)
    {
        $alumni->delete();

        return redirect()->route('alumnis.index')->with('success', 'Data alumni berhasil dihapus!!');
    }

    public function showAlumni()
    {
        $alumnis = Alumni::latest()->get();

        return view('print-out.alumni', [
            'alumnis' => $alumnis,
        ]);
    }

    // End Alumni Function

    // Event Function

    public function indexEvent()
    {
        if (!auth()->user()->is_admin) {
            abort(403);
        }

        $events = Event::orderBy('created_at', 'asc');

        if (request()->has('search')) {
            $events = $events->where('event_name', 'like', '%' . request()->get('search', '') . '%');
        }

        // dump($jobfairs);

        return view('admin.master-event', [
            'events' => $events->get(),
        ]);
    }

    public function createEvent()
    {
        return view('admin.create-event');
    }

    public function storeEvent()
    {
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

    public function editEvent(Event $event)
    {
        $editing = true;

        return view('admin.create-event', compact('event', 'editing'));
    }

    public function updateEvent(Event $event)
    {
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

    public function destroyEvent(Event $event)
    {
        $event->delete();

        return redirect()->route('events.index')->with('success', 'Data event berhasil dihapus!!');
    }

    public function showEvent()
    {
        $events = Event::latest()->get();

        return view('print-out.event', [
            'events' => $events,
        ]);
    }

    // End Event Function

    // Jobfair Function
    public function indexJobfair()
    {
        if (!auth()->user()->is_admin) {
            abort(403);
        }

        $jobfairs = Jobfair::orderBy('created_at', 'asc');

        if (request()->has('search')) {
            $jobfairs = $jobfairs->where('nama_jobfair', 'like', '%' . request()->get('search', '') . '%');
        }

        // dump($jobfairs);

        return view('admin.master-jobfair', [
            'jobs' => $jobfairs->get(),
        ]);
    }
    public function createJobfair()
    {
        return view('admin.create-jobfair');
    }

    public function storeJobfair()
    {
        /* START POST REQUEST DATA */

        $validated = request()->validate([
            'nama_jobfair' => 'required|min:3|max:40',
            'ket_jobfair' => 'required|max:120',
            'url_jobfair' => 'required|url',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date',
        ]);

        $jobfair = Jobfair::create([
            'nama_jobfair' => request()->get('nama_jobfair', null),
            'ket_jobfair' => request()->get('ket_jobfair', null),
            'url_jobfair' => request()->get('url_jobfair', null),
            'tanggal_mulai' => request()->get('tanggal_mulai', null),
            'tanggal_selesai' => request()->get('tanggal_selesai', null),
        ]);
        $jobfair->save();

        /* END POST REQEST DATA */

        return redirect()->route('jobfair.index');
    }

    public function editJobfair(Jobfair $jobfair)
    {
        $editing = true;

        return view('admin.create-jobfair', compact('jobfair', 'editing'));
    }

    public function updateJobfair(Jobfair $jobfair)
    {
        $validated = request()->validate([
            'nama_jobfair' => 'required|min:3|max:40',
            'ket_jobfair' => 'required|max:120',
            'url_jobfair' => 'required|url',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date',
        ]);

        $jobfair->update($validated);

        return redirect()->route('jobfair.index')->with('success', 'Data jobfair berhasil diubah!!');
    }

    public function destroyJobfair(Jobfair $jobfair)
    {
        $jobfair->delete();

        return redirect()->route('jobfair.index')->with('success', 'Data jobfair berhasil dihapus!!');
    }

    public function showJobfair() {
        $jobfairs = Jobfair::latest()->get();

        return view('print-out.jobfair', [
            'jobfairs' => $jobfairs,
        ]);
    }

    // end Jobfair Function

    // Beasiswa Function
    public function indexBeasiswa()
    {
        if (!auth()->user()->is_admin) {
            abort(403);
        }

        $schollarships = Beasiswa::orderBy('created_at', 'asc');

        if (request()->has('search')) {
            $schollarships = $schollarships->where('nama_beasiswa', 'like', '%' . request()->get('search', '') . '%');
        }

        // dump($jobfairs);

        return view('admin.master-beasiswa', [
            'beasiswa' => $schollarships->get(),
        ]);
    }

    public function createBeasiswa()
    {
        return view('admin.create-beasiswa');
    }

    public function storeBeasiswa()
    {
        /* START POST REQUEST DATA */

        $validated = request()->validate([
            'nama_beasiswa' => 'required|min:3|max:40',
            'ket_beasiswa' => 'required|max:120',
            'url_beasiswa' => 'required|url',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date',
        ]);

        $beasiswa = beasiswa::create([
            'nama_beasiswa' => request()->get('nama_beasiswa', null),
            'ket_beasiswa' => request()->get('ket_beasiswa', null),
            'url_beasiswa' => request()->get('url_beasiswa', null),
            'tanggal_mulai' => request()->get('tanggal_mulai', null),
            'tanggal_selesai' => request()->get('tanggal_selesai', null),
        ]);
        $beasiswa->save();

        /* END POST REQEST DATA */

        return redirect()->route('beasiswa.index');
    }

    public function editBeasiswa(Beasiswa $beasiswa)
    {
        $editing = true;

        return view('admin.create-beasiswa', compact('beasiswa', 'editing'));
    }

    public function updateBeasiswa(Beasiswa $beasiswa)
    {
        $validated = request()->validate([
            'nama_beasiswa' => 'required|min:3|max:40',
            'ket_beasiswa' => 'required|max:120',
            'url_beasiswa' => 'required|url',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date',
        ]);

        $beasiswa->update($validated);

        return redirect()->route('beasiswa.index')->with('success', 'Data beasiswa berhasil diubah!!');
    }

    public function destroyBeasiswa(Beasiswa $beasiswa)
    {
        $beasiswa->delete();

        return redirect()->route('beasiswa.index')->with('success', 'Data beasiswa berhasil dihapus!!');
    }

    public function showBeasiswa() {
        $schollarships = Beasiswa::latest()->get();

        return view('print-out.beasiswa', [
            'beasiswa' => $schollarships,
        ]);
    }

    // end Beasiswa Function

    // University Function

    public function indexUniversity()
    {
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

    public function showUniversity()
    {
        $alumnis = Alumni::latest()->get();

        return view('print-out.university', [
            'alumnis' => $alumnis,
        ]);
    }

    // End University Function

    // Job Function
    public function indexJob()
    {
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

    public function showJob()
    {
        $alumnis = Alumni::latest()->get();

        return view('print-out.job', [
            'alumnis' => $alumnis,
        ]);
    }

    // End Job Function

    // Data Tambahan Function

    public function indexInformation()
    {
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

    public function showInformation()
    {
        $alumnis = Alumni::latest()->get();

        return view('print-out.information', [
            'alumnis' => $alumnis,
        ]);
    }

    // End Data Tambahan Function
}
