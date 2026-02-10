<?php

namespace App\Imports;

use App\Models\Guru;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Concerns\ToCollection;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use Spatie\Permission\Models\Role;

class GuruImport implements ToCollection
{
    public function collection(Collection $rows)
    {
        // Abaikan baris pertama jika berisi heading
        $rows->shift();

        foreach ($rows as $row) {
            // Validasi minimal data yang dibutuhkan
            if (count($row) < 6 || empty($row[1])) {
                continue; // Lewati jika data tidak lengkap
            }

            // Tanggal lahir bisa dalam format excel date number atau string
            $tanggalLahir = null;
            if (is_numeric($row[2])) {
                $tanggalLahir = Date::excelToDateTimeObject($row[2])->format('Y-m-d');
            } elseif (strtotime($row[2])) {
                $tanggalLahir = date('Y-m-d', strtotime($row[2]));
            }

            // Cek apakah NIP sudah ada
            $nip = is_numeric($row[0]) ? (string) $row[0] : $row[0];
            if (Guru::where('nip', $nip)->exists()) {
                continue; // Skip jika NIP sudah ada
            }

            // Buat user untuk guru
            $username = $nip;
            $password = Hash::make($username);

            $user = User::create([
                'name' => $row[1],
                'username' => $username,
                'password' => $password,
            ]);

            // Berikan role 'guru'
            $role = Role::findByName('guru');
            $user->assignRole($role);

            // Buat data guru
            Guru::create([
                'nip' => $nip,
                'nama_guru' => $row[1],
                'tgl_lahir' => $tanggalLahir,
                'jenkel' => $row[3],
                'alamat' => $row[4],
                'no_hp' => $row[5],
                'user_id' => $user->id, // Simpan relasi ke user
            ]);
        }
    }
}
