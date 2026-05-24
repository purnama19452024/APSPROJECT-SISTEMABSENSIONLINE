<?php

namespace Database\Seeders;

use App\Models\Employee;
use Illuminate\Database\Seeder;

class EmployeeSeeder extends Seeder
{
    public function run(): void
    {
        $employees = [
            ['nip' => 'EMP001', 'nama_lengkap' => 'Ahmad Fauzi', 'jenis_kelamin' => 'L', 'tanggal_lahir' => '1990-05-12', 'tempat_lahir' => 'Jakarta', 'alamat' => 'Jl. Merdeka No. 1, Jakarta', 'no_telepon' => '081234567890', 'tanggal_masuk' => '2020-01-15', 'status' => 'aktif'],
            ['nip' => 'EMP002', 'nama_lengkap' => 'Siti Nurhaliza', 'jenis_kelamin' => 'P', 'tanggal_lahir' => '1992-08-22', 'tempat_lahir' => 'Bandung', 'alamat' => 'Jl. Diponegoro No. 5, Bandung', 'no_telepon' => '081234567891', 'tanggal_masuk' => '2021-03-10', 'status' => 'aktif'],
            ['nip' => 'EMP003', 'nama_lengkap' => 'Budi Santoso', 'jenis_kelamin' => 'L', 'tanggal_lahir' => '1988-11-03', 'tempat_lahir' => 'Surabaya', 'alamat' => 'Jl. Pahlawan No. 10, Surabaya', 'no_telepon' => '081234567892', 'tanggal_masuk' => '2019-06-01', 'status' => 'aktif'],
            ['nip' => 'EMP004', 'nama_lengkap' => 'Dewi Sartika', 'jenis_kelamin' => 'P', 'tanggal_lahir' => '1995-02-17', 'tempat_lahir' => 'Yogyakarta', 'alamat' => 'Jl. Malioboro No. 3, Yogyakarta', 'no_telepon' => '081234567893', 'tanggal_masuk' => '2022-01-20', 'status' => 'aktif'],
            ['nip' => 'EMP005', 'nama_lengkap' => 'Rudi Hermawan', 'jenis_kelamin' => 'L', 'tanggal_lahir' => '1993-07-29', 'tempat_lahir' => 'Semarang', 'alamat' => 'Jl. Pandanaran No. 8, Semarang', 'no_telepon' => '081234567894', 'tanggal_masuk' => '2021-08-15', 'status' => 'aktif'],
            ['nip' => 'EMP006', 'nama_lengkap' => 'Rina Marlina', 'jenis_kelamin' => 'P', 'tanggal_lahir' => '1991-04-14', 'tempat_lahir' => 'Medan', 'alamat' => 'Jl. Sumatra No. 12, Medan', 'no_telepon' => '081234567895', 'tanggal_masuk' => '2020-11-01', 'status' => 'aktif'],
            ['nip' => 'EMP007', 'nama_lengkap' => 'Agus Wijaya', 'jenis_kelamin' => 'L', 'tanggal_lahir' => '1989-09-05', 'tempat_lahir' => 'Makassar', 'alamat' => 'Jl. Hasanuddin No. 7, Makassar', 'no_telepon' => '081234567896', 'tanggal_masuk' => '2018-04-20', 'status' => 'nonaktif'],
            ['nip' => 'EMP008', 'nama_lengkap' => 'Fitri Handayani', 'jenis_kelamin' => 'P', 'tanggal_lahir' => '1994-12-25', 'tempat_lahir' => 'Palembang', 'alamat' => 'Jl. Sriwijaya No. 15, Palembang', 'no_telepon' => '081234567897', 'tanggal_masuk' => '2022-06-10', 'status' => 'aktif'],
        ];

        foreach ($employees as $data) {
            Employee::firstOrCreate(['nip' => $data['nip']], $data);
        }
    }
}
