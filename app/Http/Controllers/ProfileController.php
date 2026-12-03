<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class ProfileController extends Controller
{
    public function hanggara(): View
    {
        return view('profiles.hanggara', [
            'profile' => [
                'name' => 'Hanggara',
                'initial' => 'H',
                'description' => 'Mahasiswa UHN yang menyukai olahraga bulu tangkis.',
                'details' => [
                    'Tanggal lahir' => '29 September 2006',
                    'Jenis kelamin' => 'Laki-laki',
                    'Alamat' => 'Tidak dicantumkan',
                    'Pendidikan' => 'Mahasiswa UHN',
                    'Hobi' => 'Bulu tangkis',
                ],
            ],
        ]);
    }

    public function gekya(): View
    {
        return view('profiles.gekya', [
            'profile' => [
                'name' => 'Gekya',
                'initial' => 'G',
                'description' => 'Halaman biodata Gekya.',
                'details' => $this->emptyDetails(),
            ],
        ]);
    }

    public function anonim(): View
    {
        return view('profiles.anonim', [
            'profile' => [
                'name' => 'Anonim',
                'initial' => '?',
                'description' => 'Halaman biodata tanpa identitas pribadi.',
                'details' => $this->emptyDetails(),
            ],
        ]);
    }

    private function emptyDetails(): array
    {
        return [
            'Tempat, tanggal lahir' => 'Belum diisi',
            'Jenis kelamin' => 'Belum diisi',
            'Alamat' => 'Belum diisi',
            'Pendidikan' => 'Belum diisi',
            'Hobi' => 'Belum diisi',
        ];
    }
}
