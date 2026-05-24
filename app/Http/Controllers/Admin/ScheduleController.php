<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Schedule;
use App\Models\User;
use App\Notifications\ScheduleAttended;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    public function index(Request $request)
    {
        $query = Schedule::with('creator');

        if ($request->filled('tipe')) {
            $query->where('tipe', $request->tipe);
        }

        if ($request->filled('tanggal')) {
            $query->where('tanggal', $request->tanggal);
        }

        $schedules = $query->with('attendees')->latest('tanggal')->latest('waktu_mulai')->paginate(15);
        return view('admin.schedules.index', compact('schedules'));
    }

    public function create()
    {
        return view('admin.schedules.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'tanggal' => 'required|date',
            'waktu_mulai' => 'nullable|date_format:H:i',
            'waktu_selesai' => 'nullable|date_format:H:i|after:waktu_mulai',
            'tipe' => 'required|in:shift,meeting,training,event,libur,other',
            'warna' => 'nullable|string|max:7',
        ]);

        $validated['created_by'] = auth()->id();

        Schedule::create($validated);

        return redirect()->route(route_prefix() . '.schedules.index')
            ->with('success', 'Jadwal berhasil ditambahkan.');
    }

    public function edit(Schedule $schedule)
    {
        return view('admin.schedules.edit', compact('schedule'));
    }

    public function update(Request $request, Schedule $schedule)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'tanggal' => 'required|date',
            'waktu_mulai' => 'nullable|date_format:H:i',
            'waktu_selesai' => 'nullable|date_format:H:i|after:waktu_mulai',
            'tipe' => 'required|in:shift,meeting,training,event,libur,other',
            'warna' => 'nullable|string|max:7',
        ]);

        $schedule->update($validated);

        return redirect()->route(route_prefix() . '.schedules.index')
            ->with('success', 'Jadwal berhasil diperbarui.');
    }

    public function destroy(Schedule $schedule)
    {
        $schedule->delete();

        return redirect()->route(route_prefix() . '.schedules.index')
            ->with('success', 'Jadwal berhasil dihapus.');
    }

    public function attend(Schedule $schedule)
    {
        $user = auth()->user();

        if ($schedule->attendees()->where('user_id', $user->id)->exists()) {
            return back()->with('info', 'Anda sudah mengikuti kegiatan ini.');
        }

        $schedule->attendees()->attach($user->id);

        $admins = User::where('role', 'admin')->get();
        foreach ($admins as $admin) {
            $admin->notify(new ScheduleAttended($schedule, $user->name));
        }

        return redirect()->route(route_prefix() . '.schedules.index')
            ->with('success', 'Berhasil mengikuti kegiatan "' . $schedule->judul . '".');
    }
}
