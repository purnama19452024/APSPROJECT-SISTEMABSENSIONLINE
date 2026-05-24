<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Employee;
use App\Models\Leave;

class DashboardController extends Controller
{
    public function index()
    {
        $role = auth()->user()->role;

        if ($role === 'admin') {
            return $this->adminDashboard();
        } elseif ($role === 'supervisor') {
            return $this->supervisorDashboard();
        } else {
            return $this->userDashboard();
        }
    }

    private function adminDashboard()
    {
        $today = now()->toDateString();

        $totalKaryawan = Employee::count();
        $karyawanBaru = Employee::whereMonth('created_at', now()->month)->count();

        $hadirHariIni = Attendance::where('tanggal', $today)->where('status', 'hadir')->count();
        $izinHariIni = Attendance::where('tanggal', $today)->whereIn('status', ['izin', 'sakit'])->count();
        $alphaHariIni = Attendance::where('tanggal', $today)->where('status', 'alpha')->count();

        $persenHadir = $totalKaryawan > 0 ? round(($hadirHariIni / $totalKaryawan) * 100) : 0;

        $attendances = Attendance::with('employee')
            ->where('tanggal', $today)
            ->latest('waktu_masuk')
            ->take(10)
            ->get();

        $ringkasan = [
            'tepat_waktu' => Attendance::where('tanggal', $today)->where('status', 'hadir')->where('waktu_masuk', '<=', '08:00:00')->count(),
            'terlambat' => Attendance::where('tanggal', $today)->where('status', 'hadir')->where('waktu_masuk', '>', '08:00:00')->count(),
            'izin' => Attendance::where('tanggal', $today)->where('status', 'izin')->count(),
            'sakit' => Attendance::where('tanggal', $today)->where('status', 'sakit')->count(),
            'alpha' => $alphaHariIni,
            'cuti' => Attendance::where('tanggal', $today)->where('status', 'cuti')->count(),
        ];

        return view('admin.dashboards.admin', compact(
            'totalKaryawan', 'karyawanBaru',
            'hadirHariIni', 'izinHariIni', 'alphaHariIni',
            'persenHadir', 'attendances', 'ringkasan'
        ));
    }

    private function supervisorDashboard()
    {
        $today = now()->toDateString();

        $totalKaryawan = Employee::where('status', 'aktif')->count();
        $hadirHariIni = Attendance::where('tanggal', $today)->where('status', 'hadir')->count();
        $izinHariIni = Attendance::where('tanggal', $today)->whereIn('status', ['izin', 'sakit'])->count();
        $alphaHariIni = Attendance::where('tanggal', $today)->where('status', 'alpha')->count();
        $pendingIzin = Leave::where('status', 'menunggu')->count();

        $persenHadir = $totalKaryawan > 0 ? round(($hadirHariIni / $totalKaryawan) * 100) : 0;

        $attendances = Attendance::with('employee')
            ->where('tanggal', $today)
            ->latest('waktu_masuk')
            ->take(10)
            ->get();

        $recentLeaves = Leave::with('employee')
            ->where('status', 'menunggu')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboards.supervisor', compact(
            'totalKaryawan', 'hadirHariIni', 'izinHariIni',
            'alphaHariIni', 'pendingIzin', 'persenHadir',
            'attendances', 'recentLeaves'
        ));
    }

    private function userDashboard()
    {
        $today = now()->toDateString();
        $user = auth()->user();
        $employee = Employee::where('user_id', $user->id)->first();

        $attendanceToday = null;
        $recentAttendances = collect();
        $pendingLeaves = collect();

        if ($employee) {
            $attendanceToday = Attendance::where('employee_id', $employee->id)
                ->where('tanggal', $today)
                ->first();

            $recentAttendances = Attendance::with('employee')
                ->where('employee_id', $employee->id)
                ->latest('tanggal')
                ->take(5)
                ->get();

            $pendingLeaves = Leave::where('employee_id', $employee->id)
                ->latest()
                ->take(5)
                ->get();
        }

        return view('admin.dashboards.user', compact(
            'employee', 'attendanceToday', 'recentAttendances', 'pendingLeaves', 'today'
        ));
    }
}
