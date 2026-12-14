<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Exports\UserExport;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Routing\Controller;
use Maatwebsite\Excel\Facades\Excel;

class UserController extends Controller
{
    public function index()
    {
        $data = array(
            'title' => 'Data User',
            'menuAdmin' => 'active',
            'user' => User::orderBy('jabatan', 'asc')->get(),
        );
        return view('admin/user/index', $data);
    }

    public function create()
    {
        $data = array(
            'title' => 'Tambah data User',
            'menuAdmin' => 'active',
        );
        return view('admin/user/create', $data);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|max:255',
            'email' => 'required|string|email|unique:users',
            'jabatan' => 'required|string|max:255',
            'password' => 'required|string|min:8|confirmed',
        ], [
            'nama.required' => 'Nama wajib diisi',
            'email.required' => 'Email wajib diisi',
            'email.email' => 'Format email tidak valid',
            'email.unique' => 'Email sudah terdaftar',
            'jabatan.required' => 'Jabatan wajib diisi',
            'password.required' => 'Password wajib diisi',
            'password.min' => 'Password minimal 8 karakter',
            'password.confirmed' => 'Konfirmasi password tidak sesuai',
        ]);

        User::create([
            'nama' => $request->nama,
            'email' => $request->email,
            'jabatan' => $request->jabatan,
            'password' => bcrypt($request->password),
            'is_tugas' => $request->is_tugas ?? false,
        ]);

        return redirect()->route('user')->with('success', 'User berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);

        $data = array(
            'title' => 'Edit data User',
            'menuAdmin' => 'active',
            'user' => $user,
        );
        return view('admin/user/edit', $data);
    }



    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required|max:255',
            'email' => 'required|unique:users,email,' . $id,
            'jabatan' => 'required|string|max:255',
            'password' => 'nullable|string|min:8|confirmed',
        ], [
            'nama.required' => 'Nama wajib diisi',
            'email.required' => 'Email wajib diisi',
            'email.unique' => 'Email sudah terdaftar',
            'jabatan.required' => 'Jabatan wajib diisi',
            'password.required' => 'Password wajib diisi',
            'password.min' => 'Password minimal 8 karakter',
            'password.confirmed' => 'Konfirmasi password tidak sesuai',
        ]);

        $user = User::with('tugas')->findOrFail($id);
        $user->nama = $request->nama;
        $user->email = $request->email;
        $user->jabatan = $request->jabatan;
        if ($request->filled('password')) {
            $user->password = bcrypt($request->password);
        }
        if ($request->jabatan == 'admin') {
            $user->is_tugas = false;
            $user->tugas()->delete();
        }
        $user->save();


        return redirect()->route('user')->with('success', 'User berhasil di Edit.');
    }

    public function destroy($id)
    {
        User::findOrFail($id)->delete();
        return redirect()->route('user')->with('success', 'User berhasil dihapus.');
    }

    public function excel()
    {
        $filename = now()->format('d-m-y_H.i.s') . '_users.xlsx';
        return Excel::download(new UserExport, 'Datauser_' . $filename . '.xlsx');
    }

    public function pdf()
    {
        $filename = now()->format('d-m-y_H.i.s') . '_users.pdf';
        $data = array(
            'user' => User::get(),
            'tanggal' => now()->format('d-m-Y'),
            'jam' => now()->format('H:i:s'),


        );
        $pdf = Pdf::loadView('admin/user/pdf', $data);
        return $pdf->setPaper('a4', 'landscape')->download('Data_User_' . $filename . '.pdf');
    }
}
