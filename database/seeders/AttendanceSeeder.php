<?php

namespace Database\Seeders;

use App\Models\Attendance;
use App\Models\Employee;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class AttendanceSeeder extends Seeder
{
    public function run(): void
    {
        $employees = Employee::all();
        $today = Carbon::today();

        if ($employees->isEmpty()) {
            return;
        }

        $data = [
            ['employee_id' => 1, 'status' => 'hadir', 'waktu_masuk' => '07:45', 'waktu_keluar' => null],
            ['employee_id' => 2, 'status' => 'hadir', 'waktu_masuk' => '08:00', 'waktu_keluar' => null],
            ['employee_id' => 3, 'status' => 'hadir', 'waktu_masuk' => '08:15', 'waktu_keluar' => null],
            ['employee_id' => 4, 'status' => 'alpha', 'waktu_masuk' => null, 'waktu_keluar' => null],
            ['employee_id' => 5, 'status' => 'izin', 'waktu_masuk' => null, 'waktu_keluar' => null, 'keterangan' => 'Acara keluarga'],
            ['employee_id' => 6, 'status' => 'hadir', 'waktu_masuk' => '07:50', 'waktu_keluar' => null],
        ];

        foreach ($data as $item) {
            $item['user_id'] = 1;
            $item['tanggal'] = $today;
            Attendance::firstOrCreate(
                ['employee_id' => $item['employee_id'], 'tanggal' => $item['tanggal']],
                $item
            );
        }

        $tanggalLalu = $today->copy()->subDays(1);
        $dataLalu = [
            ['employee_id' => 1, 'status' => 'hadir', 'waktu_masuk' => '07:50', 'waktu_keluar' => '17:00'],
            ['employee_id' => 2, 'status' => 'hadir', 'waktu_masuk' => '08:05', 'waktu_keluar' => '17:15'],
            ['employee_id' => 3, 'status' => 'sakit', 'waktu_masuk' => null, 'waktu_keluar' => null, 'keterangan' => 'Demam'],
            ['employee_id' => 4, 'status' => 'hadir', 'waktu_masuk' => '07:55', 'waktu_keluar' => '16:45'],
            ['employee_id' => 5, 'status' => 'hadir', 'waktu_masuk' => '07:40', 'waktu_keluar' => '17:00'],
            ['employee_id' => 6, 'status' => 'cuti', 'waktu_masuk' => null, 'waktu_keluar' => null, 'keterangan' => 'Cuti tahunan'],
        ];

        foreach ($dataLalu as $item) {
            $item['user_id'] = 1;
            $item['tanggal'] = $tanggalLalu;
            Attendance::firstOrCreate(
                ['employee_id' => $item['employee_id'], 'tanggal' => $item['tanggal']],
                $item
            );
        }
    }
}
