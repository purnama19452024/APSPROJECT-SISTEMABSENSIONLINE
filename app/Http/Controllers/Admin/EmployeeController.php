<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    public function index(Request $request)
    {
        $query = Employee::with('user');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama_lengkap', 'like', "%{$search}%")
                  ->orWhere('nip', 'like', "%{$search}%");
            });
        }

        $employees = $query->latest()->paginate(10);
        return view('admin.employees.index', compact('employees'));
    }

    public function create()
    {
        if (auth()->user()->role !== 'admin') {
            return redirect()->route(route_prefix() . '.employees.index')
                ->with('error', 'Hanya admin yang dapat menambah karyawan.');
        }

        $users = User::orderBy('name')->get();
        return view('admin.employees.create', compact('users'));
    }

    public function store(Request $request)
    {
        if (auth()->user()->role !== 'admin') {
            return redirect()->route(route_prefix() . '.employees.index')
                ->with('error', 'Hanya admin yang dapat menambah karyawan.');
        }

        $validated = $request->validate([
            'nip' => 'required|string|max:50|unique:employees',
            'nama_lengkap' => 'required|string|max:255',
            'jenis_kelamin' => 'required|in:L,P',
            'tanggal_lahir' => 'required|date',
            'tempat_lahir' => 'required|string|max:255',
            'alamat' => 'nullable|string',
            'no_telepon' => 'nullable|string|max:20',
            'tanggal_masuk' => 'required|date',
            'status' => 'required|in:aktif,nonaktif',
            'user_id' => 'nullable|exists:users,id',
        ]);

        Employee::create($validated);

        return redirect()->route(route_prefix() . '.employees.index')
            ->with('success', 'Karyawan berhasil ditambahkan.');
    }

    public function edit(Employee $employee)
    {
        if (auth()->user()->role !== 'admin') {
            return redirect()->route(route_prefix() . '.employees.index')
                ->with('error', 'Hanya admin yang dapat mengedit karyawan.');
        }

        $users = User::orderBy('name')->get();
        return view('admin.employees.edit', compact('employee', 'users'));
    }

    public function update(Request $request, Employee $employee)
    {
        if (auth()->user()->role !== 'admin') {
            return redirect()->route(route_prefix() . '.employees.index')
                ->with('error', 'Hanya admin yang dapat mengedit karyawan.');
        }

        $validated = $request->validate([
            'nip' => 'required|string|max:50|unique:employees,nip,' . $employee->id,
            'nama_lengkap' => 'required|string|max:255',
            'jenis_kelamin' => 'required|in:L,P',
            'tanggal_lahir' => 'required|date',
            'tempat_lahir' => 'required|string|max:255',
            'alamat' => 'nullable|string',
            'no_telepon' => 'nullable|string|max:20',
            'tanggal_masuk' => 'required|date',
            'status' => 'required|in:aktif,nonaktif',
            'user_id' => 'nullable|exists:users,id',
        ]);

        $employee->update($validated);

        return redirect()->route(route_prefix() . '.employees.index')
            ->with('success', 'Karyawan berhasil diperbarui.');
    }

    public function destroy(Employee $employee)
    {
        if (auth()->user()->role !== 'admin') {
            return back()->with('error', 'Hanya admin yang dapat menghapus karyawan.');
        }

        $employee->delete();

        return redirect()->route(route_prefix() . '.employees.index')
            ->with('success', 'Karyawan berhasil dihapus.');
    }
}
