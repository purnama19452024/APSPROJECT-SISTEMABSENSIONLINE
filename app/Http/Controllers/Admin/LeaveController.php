<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\Leave;
use Illuminate\Http\Request;

class LeaveController extends Controller
{
    public function index(Request $request)
    {
        $query = Leave::with('employee', 'user');

        if (auth()->user()->role === 'user') {
            $employee = Employee::where('user_id', auth()->id())->first();
            if ($employee) {
                $query->where('employee_id', $employee->id);
            } else {
                $query->where('user_id', auth()->id());
            }
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $leaves = $query->latest()->paginate(10);
        return view('admin.leaves.index', compact('leaves'));
    }

    public function create()
    {
        if (auth()->user()->role === 'user') {
            $employee = Employee::where('user_id', auth()->id())->first();
            if (!$employee) {
                return redirect()->route(route_prefix() . '.leaves.index')
                    ->with('error', 'Anda belum terdaftar sebagai karyawan.');
            }
            return view('admin.leaves.create', compact('employee'));
        }

        $employees = Employee::where('status', 'aktif')->orderBy('nama_lengkap')->get();
        return view('admin.leaves.create', compact('employees'));
    }

    public function store(Request $request)
    {
        $rules = [
            'jenis' => 'required|in:izin,sakit,cuti',
            'tanggal_mulai' => 'required|date|after_or_equal:today',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'alasan' => 'required|string',
        ];

        if (auth()->user()->role === 'user') {
            $employee = Employee::where('user_id', auth()->id())->first();
            if (!$employee) {
                return back()->with('error', 'Anda belum terdaftar sebagai karyawan.');
            }
            $rules['employee_id'] = 'prohibited';
            $validated = $request->validate($rules);
            $validated['employee_id'] = $employee->id;
        } else {
            $rules['employee_id'] = 'required|exists:employees,id';
            $validated = $request->validate($rules);
        }

        $validated['user_id'] = auth()->id();
        $validated['status'] = 'menunggu';

        Leave::create($validated);

        return redirect()->route(route_prefix() . '.leaves.index')
            ->with('success', 'Pengajuan izin berhasil dikirim.');
    }

    public function edit(Leave $leave)
    {
        $employees = Employee::where('status', 'aktif')->orderBy('nama_lengkap')->get();
        return view('admin.leaves.edit', compact('leave', 'employees'));
    }

    public function update(Request $request, Leave $leave)
    {
        $validated = $request->validate([
            'status' => 'required|in:menunggu,disetujui,ditolak',
            'keterangan' => 'nullable|string',
        ]);

        $leave->update($validated);

        return redirect()->route(route_prefix() . '.leaves.index')
            ->with('success', 'Status izin berhasil diperbarui.');
    }

    public function destroy(Leave $leave)
    {
        $leave->delete();
        return redirect()->route(route_prefix() . '.leaves.index')
            ->with('success', 'Data izin berhasil dihapus.');
    }
}
