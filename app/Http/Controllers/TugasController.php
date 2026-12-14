<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Tugas;
use App\Exports\Tugasexport;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;

class TugasController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->jabatan == 'admin') {
            $data = array(
                'title' => 'Data Tugas',
                'menuAdminTugas' => 'active',
                'tugas' => Tugas::with('user')->get(),
            );

            return view('admin/tugas/index', $data);
        } else {
            $data = array(
                'title' => 'Data Tugas',
                'menuKaryawanTugas' => 'active',
                'tugas' => Tugas::with('user')->where('user_id', $user->id)->first(),
            );
        }
        return view('karyawan/tugas/index', $data);
    }

    public function create()
    {
        $data = array(
            'title' => 'Tambah Tugas',
            'menuATugas' => 'active',
            'user'     => User::where('jabatan', 'karyawan')->where('is_tugas', false)->get(),
        );
        return view('admin/tugas/create', $data);
    }


    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required',
            'tugas' => 'required',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
        ], [
            'user_id.required' => 'Nama wajib diisi',
            'tugas.required' => 'tugas wajib diisi',
            'tanggal_mulai.required' => 'Tanggal mulai wajib diisi',
            'tanggal_selesai.required' => 'Tanggal selesai wajib diisi',

        ]);

        $user = User::findOrfail($request->user_id);
        $tugas = new Tugas();
        $tugas->user_id = $request->user_id;
        $tugas->tugas = $request->tugas;
        $tugas->tanggal_mulai = $request->tanggal_mulai;
        $tugas->tanggal_selesai = $request->tanggal_selesai;
        $tugas->save();

        $user->is_tugas = true;
        $user->save();

        return redirect()->route('tugas')->with('success', 'User berhasil ditambahkan.');
    }


    public function edit($id)
    {
        $data = array(
            'title' => 'Edit Data Tugas',
            'menuATugas' => 'active',
            'tugas'         => Tugas::with('user')->findOrfail($id),
        );
        return view('admin/tugas/edit', $data);
    }



    public function update(Request $request, $id)
    {
        $request->validate([
            'tugas' => 'required',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
        ], [
            'tugas.required' => 'tugas wajib diisi',
            'tanggal_mulai.required' => 'Tanggal mulai wajib diisi',
            'tanggal_selesai.required' => 'Tanggal selesai wajib diisi',

        ]);

        $tugas = Tugas::findOrfail($id);
        $tugas->tugas = $request->tugas;
        $tugas->tanggal_mulai = $request->tanggal_mulai;
        $tugas->tanggal_selesai = $request->tanggal_selesai;
        $tugas->save();


        return redirect()->route('tugas')->with('success', 'data berhasil Edit.');
    }

    public function destroy($id)
    {
        $tugas = Tugas::findOrFail($id);
        $user = User::where('id', $tugas->user_id)->first();
        $user->is_tugas = false;
        $user->save();
        Tugas::findOrFail($id)->delete();
        return redirect()->route('tugas')->with('success', 'Tugas berhasil dihapus.');
    }


    public function excel()
    {
        $filename = now()->format('d-m-y_H.i.s') . '_tugas.xlsx';
        return Excel::download(new Tugasexport, 'Datatugas_' . $filename . '.xlsx');
    }

    public function pdf()
    {
        $user = Auth::user();
        $filename = now()->format('d-m-y_H.i.s') . '_tugas.pdf';

        if ($user->jabatan == 'admin') {
            $data = array(
                'tugas' => Tugas::with('user')->get(),
                'tanggal' => now()->format('d-m-Y'),
                'jam' => now()->format('H:i:s'),
            );


            $pdf = Pdf::loadView('admin/tugas/pdf', $data);
            return $pdf->setPaper('a4', 'landscape')->download('Data_Tugas_' . $filename . '.pdf');
        } else {
            $data = array(
                'tanggal' => now()->format('d-m-Y'),
                'jam' => now()->format('H:i:s'),
                'tugas' => Tugas::with('user')->where('user_id', $user->id)->first(),
            );


            $pdf = Pdf::loadView('karyawan/tugas/pdf', $data);
            return $pdf->setPaper('a4', 'portrait')->download('Data_Tugas_' . $filename . '.pdf');
        }
    }
}
