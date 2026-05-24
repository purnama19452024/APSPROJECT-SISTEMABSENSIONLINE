<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        $query = Attendance::with('employee');

        if (auth()->user()->role === 'user') {
            $employee = Employee::where('user_id', auth()->id())->first();
            if ($employee) {
                $query->where('employee_id', $employee->id);
            } else {
                $query->where('user_id', auth()->id());
            }
        }

        if ($request->filled('tanggal')) {
            $query->where('tanggal', $request->tanggal);
        }

        if ($request->filled('status') && auth()->user()->role !== 'user') {
            $query->where('status', $request->status);
        }

        $attendances = $query->orderBy('tanggal', 'desc')->orderBy('waktu_masuk')->paginate(10);
        return view('admin.attendances.index', compact('attendances'));
    }

    public function create()
    {
        if (auth()->user()->role === 'user') {
            $employee = Employee::where('user_id', auth()->id())->first();
            if (!$employee) {
                return redirect()->route(route_prefix() . '.attendances.index')
                    ->with('error', 'Anda belum terdaftar sebagai karyawan.');
            }
            return view('admin.attendances.create', compact('employee'));
        }

        $employees = Employee::where('status', 'aktif')->orderBy('nama_lengkap')->get();
        return view('admin.attendances.create', compact('employees'));
    }

    public function store(Request $request)
    {
        $rules = [
            'tanggal' => 'required|date',
            'waktu_masuk' => 'nullable|date_format:H:i',
            'waktu_keluar' => 'nullable|date_format:H:i',
            'status' => 'required|in:hadir,izin,sakit,cuti,alpha',
            'keterangan' => 'nullable|string',
            'foto_data' => 'nullable|string',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
        ];

        if (auth()->user()->role === 'user') {
            $employee = Employee::where('user_id', auth()->id())->first();
            if (!$employee) {
                return back()->with('error', 'Anda belum terdaftar sebagai karyawan.');
            }
            $validated = $request->validate($rules);
            $validated['employee_id'] = $employee->id;
        } else {
            $rules['employee_id'] = 'required|exists:employees,id';
            $validated = $request->validate($rules);
        }

        $validated['user_id'] = auth()->id();

        $exists = Attendance::where('employee_id', $validated['employee_id'])
            ->where('tanggal', $validated['tanggal'])->exists();

        if ($exists) {
            return back()->withInput()->with('error', 'Absensi untuk karyawan ini pada tanggal tersebut sudah ada.');
        }

        if ($request->filled('foto_data')) {
            $fotoPath = $this->saveFoto($request->foto_data);
            if (!$fotoPath) {
                return back()->withInput()->with('error', 'Gagal memproses foto.');
            }
            $validated['foto'] = $fotoPath;
        }
        unset($validated['foto_data']);

        Attendance::create($validated);

        return redirect()->route(route_prefix() . '.attendances.index')
            ->with('success', 'Absensi berhasil dicatat.');
    }

    public function edit(Attendance $attendance)
    {
        if (auth()->user()->role === 'user') {
            $employee = Employee::where('user_id', auth()->id())->first();
            if (!$employee || $attendance->employee_id !== $employee->id) {
                return redirect()->route(route_prefix() . '.attendances.index')
                    ->with('error', 'Anda tidak memiliki akses ke data ini.');
            }
            return view('admin.attendances.edit', compact('attendance'))->with('employee', $employee);
        }

        $employees = Employee::where('status', 'aktif')->orderBy('nama_lengkap')->get();
        return view('admin.attendances.edit', compact('attendance', 'employees'));
    }

    public function update(Request $request, Attendance $attendance)
    {
        $rules = [
            'tanggal' => 'required|date',
            'waktu_masuk' => 'nullable|date_format:H:i',
            'waktu_keluar' => 'nullable|date_format:H:i',
            'status' => 'required|in:hadir,izin,sakit,cuti,alpha',
            'keterangan' => 'nullable|string',
            'foto_data' => 'nullable|string',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
        ];

        if (auth()->user()->role === 'user') {
            $employee = Employee::where('user_id', auth()->id())->first();
            if (!$employee || $attendance->employee_id !== $employee->id) {
                return back()->with('error', 'Anda tidak memiliki akses ke data ini.');
            }
            $validated = $request->validate($rules);
            $validated['employee_id'] = $employee->id;
        } else {
            $rules['employee_id'] = 'required|exists:employees,id';
            $validated = $request->validate($rules);
        }

        if ($request->filled('foto_data')) {
            if ($attendance->foto) {
                Storage::disk('public')->delete($attendance->foto);
            }
            $fotoPath = $this->saveFoto($request->foto_data);
            if (!$fotoPath) {
                return back()->withInput()->with('error', 'Gagal memproses foto.');
            }
            $validated['foto'] = $fotoPath;
        }
        unset($validated['foto_data']);

        $attendance->update($validated);

        return redirect()->route(route_prefix() . '.attendances.index')
            ->with('success', 'Absensi berhasil diperbarui.');
    }

    public function destroy(Attendance $attendance)
    {
        if (auth()->user()->role === 'user') {
            return back()->with('error', 'Anda tidak memiliki akses.');
        }

        if ($attendance->foto) {
            Storage::disk('public')->delete($attendance->foto);
        }

        $attendance->delete();
        return redirect()->route(route_prefix() . '.attendances.index')
            ->with('success', 'Absensi berhasil dihapus.');
    }

    public function quickForm()
    {
        $employee = Employee::where('user_id', auth()->id())->first();
        if (!$employee) {
            return redirect()->route(route_prefix() . '.dashboard')
                ->with('error', 'Anda belum terdaftar sebagai karyawan.');
        }

        $today = now()->toDateString();
        $alreadyAbsent = Attendance::where('employee_id', $employee->id)
            ->where('tanggal', $today)->exists();

        return view('admin.attendances.quick', compact('employee', 'alreadyAbsent'));
    }

    public function quickStore(Request $request)
    {
        $employee = Employee::where('user_id', auth()->id())->first();
        if (!$employee) {
            return back()->with('error', 'Anda belum terdaftar sebagai karyawan.');
        }

        $today = now()->toDateString();
        $now = now()->format('H:i');

        $exists = Attendance::where('employee_id', $employee->id)
            ->where('tanggal', $today)->exists();

        if ($exists) {
            return back()->with('error', 'Anda sudah melakukan absen hari ini.');
        }

        $validated = $request->validate([
            'foto_data' => 'required|string',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
        ]);

        $fotoPath = $this->saveFoto($validated['foto_data']);
        if (!$fotoPath) {
            return back()->with('error', 'Gagal memproses foto.');
        }

        Attendance::create([
            'user_id' => auth()->id(),
            'employee_id' => $employee->id,
            'tanggal' => $today,
            'waktu_masuk' => $now,
            'status' => 'hadir',
            'foto' => $fotoPath,
            'latitude' => $validated['latitude'] ?? null,
            'longitude' => $validated['longitude'] ?? null,
        ]);

        return redirect()->route(route_prefix() . '.dashboard')
            ->with('success', 'Absen cepat berhasil! Selamat bekerja.');
    }

    private function saveFoto($fotoData)
    {
        $imageData = preg_replace('#^data:image/\w+;base64,#i', '', $fotoData);
        $image = base64_decode($imageData);

        if ($image === false) {
            return null;
        }

        $filename = 'attendances/' . uniqid() . '.jpg';
        Storage::disk('public')->put($filename, $image);
        return $filename;
    }
}
