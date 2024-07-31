<?php

namespace App\Http\Controllers;

use App\Models\Alumni;
use App\Models\Beasiswa;
use App\Models\Event;
use App\Models\Jobfair;
use App\Models\Survey;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {

        // dump(Event::all());
        $events = Event::orderBy('created_at', 'desc');
        $jobfairs = Jobfair::orderBy('created_at', 'desc');
        $scholarships = Beasiswa::orderBy('created_at', 'desc');

        if (request()->has('search')) {
            $events = $events->where('event_name', 'like', '%' . request()->get('search', '') . '%');
            $jobfairs = $jobfairs->where('nama_jobfair', 'like', '%' . request()->get('search', '') . '%');
            $scholarships = $scholarships->where('nama_jobfair', 'like', '%' . request()->get('search', '') . '%');
        }

        return view('users.dashboard', [
            'events' => $events->get(),
            'jobfairs' => $jobfairs->get(),
            'scholarships' => $scholarships->get()
        ]);
    }

    // public function profile()
    // {
    //     return view('users.profile');
    // }

    public function store()
    {

        $validated = request()->validate([
            'nama' => 'required|min:3|max:40',
            'angkatan' => 'required|max:120',
            'kelas' => 'required|max:120',
            'phone' => 'required|numeric',
            'pengalaman_keseluruhan'=>'required|exists:values,id',
            'kegiatan_ekstrakulikuler'=>'required|exists:values,id',
            'prestasi_akademik'=>'required|exists:values,id',
            'kesejahteraan_siswa'=>'required|exists:values,id',
            'keterlibatan_orangtua'=>'required|exists:values,id',
            'komunikasi'=>'required|exists:values,id',
            'dukungan_administrasi'=>'required|exists:values,id',
            'lingkungan_sekolah'=>'required|exists:values,id',
            'fasilitas_sekolah'=>'required|exists:values,id',
            'kualitas_pengajaran'=>'required|exists:values,id',
        ]);

        // dump(request()->get(Alumni::all()));

        $survey = Survey::create([
            'nama' => $validated['nama'],
            'angkatan' => $validated['angkatan'],
            'kelas' => $validated['kelas'],
            'phone' => $validated['phone'],
            'id_pengalaman_keseluruhan' => $validated['pengalaman_keseluruhan'],
            'id_kegiatan_ekstrakulikuler' => $validated['kegiatan_ekstrakulikuler'],
            'id_prestasi_akademik' => $validated['prestasi_akademik'],
            'id_kesejahteraan_siswa' => $validated['kesejahteraan_siswa'],
            'id_keterlibatan_orangtua' => $validated['keterlibatan_orangtua'],
            'id_komunikasi' => $validated['komunikasi'],
            'id_dukungan_administrasi' => $validated['dukungan_administrasi'],
            'id_lingkungan_sekolah' => $validated['lingkungan_sekolah'],
            'id_fasilitas_sekolah' => $validated['fasilitas_sekolah'],
            'id_kualitas_pengajaran' => $validated['kualitas_pengajaran'],
        ]);
        // $survey->save();
        dd($validated);

        return redirect()->route('dashboard')->with('success', 'Data survey berhasil ditambahkan!!');
    }

    public function survey()
    {
        return view('users.survey');
    }
}
