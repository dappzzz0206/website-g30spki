<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Timeline;
use App\Models\Pahlawan;

class SejarahSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Kronologi Malam Hari
        Timeline::create([
            'waktu' => '30 September 1965 (22.00 WIB)',
            'judul' => 'Konsentrasi Pasukan',
            'deskripsi' => 'Komponen Pasukan Pasopati, Bima Sakti, dan Gatotkaca di bawah komando taktis Letkol Untung berkumpul di Lubang Buaya untuk persiapan operasi penculikan.',
            'posisi' => 'left'
        ]);

        // 2. Kronologi Dini Hari
        Timeline::create([
            'waktu' => '1 Oktober 1965 (04.00 WIB)',
            'judul' => 'Gerakan Penculikan Serentak',
            'deskripsi' => 'Pasukan Cakrabirawa bersama simpatisan menjemput paksa para perwira tinggi TNI AD di kediaman masing-masing. Enam jenderal dan satu perwira gugur dalam operasi ini.',
            'posisi' => 'right'
        ]);

        // 3. Kronologi Pagi Hari (Tambahan Baru)
        Timeline::create([
            'waktu' => '1 Oktober 1965 (07.00 WIB)',
            'judul' => 'Penguasaan Objek Vital & RRI',
            'deskripsi' => 'Kelompok G30S berhasil merebut studio RRI Pusat dan gedung Telekomunikasi di Medan Merdeka, lalu menyiarkan Deklarasi Dewan Revolusi.',
            'posisi' => 'left'
        ]);

        // 4. Kronologi Sore Hari (Tambahan Baru)
        Timeline::create([
            'waktu' => '1 Oktober 1965 (19.00 WIB)',
            'judul' => 'Operasi Penumpasan Dimulai',
            'deskripsi' => 'Mayor Jenderal Soeharto selaku Panglima Kostrad mengambil alih pimpinan Angkatan Darat dan memerintahkan RPKAD di bawah Kolonel Sarwo Edhie Wibowo untuk merebut kembali RRI.',
            'posisi' => 'right'
        ]);

        // Data Pahlawan Revolusi (Tetap di bawah)
        Pahlawan::create(['nama' => 'Jend. Ahmad Yani', 'jabatan' => 'Menteri / Panglima Angkatan Darat', 'inisial' => 'AY']);
        Pahlawan::create(['nama' => 'Letjen. M.T. Haryono', 'jabatan' => 'Deputi III Menteri/Pangad', 'inisial' => 'MS']);
        Pahlawan::create(['nama' => 'Kapt. Czi. Pierre Tendean', 'jabatan' => 'Ajudan Jenderal A.H. Nasution', 'inisial' => 'PT']);
    }
}
