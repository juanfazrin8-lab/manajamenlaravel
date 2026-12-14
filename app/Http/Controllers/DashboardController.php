<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $data = array(
            'title' => 'Dashboard',
            'menuDashboard' => 'active',
            'jumlahuser' => User::count(),
            'jumlahadmin' => User::where('jabatan', 'admin')->count(),
            'jumlahkaryawan' => User::where('jabatan', 'karyawan')->count(),
            'jumlahditugaskan' => User::where('jabatan', 'karyawan')->where('is_tugas', true)->count(),
            'jumlahbelumditugaskan' => User::where('jabatan', 'karyawan')->where('is_tugas', false)->count(),

        );
        return view('dashboard', $data);
    }
}
