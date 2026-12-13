<?php

namespace App\Http\Controllers;

use App\Models\Trisna;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class TrisnaController extends Controller
{
    public function index(): View
    {
        $profile = Trisna::first();

        return view('profiles.trisna', [
            'profile' => [
                'name' => 'Ni Nyoman Trisnayanti',
                'initial' => 'T',
                'description' => 'Halaman biodata Trisna.',
                'record' => $profile,
                'details' => $profile
                    ? [
                        'Tempat, tanggal lahir' => $this->birthInfo($profile),
                        'Jenis kelamin' => $profile->gender,
                        'Alamat' => $profile->address,
                        'Pendidikan' => $profile->education,
                        'Hobi' => $profile->hobby,
                    ]
                    : $this->emptyDetails(),
            ],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        if (Trisna::exists()) {
            return redirect()->route('profiles.trisna')
                ->withErrors([
                    'profile' => 'Biodata Trisna sudah tersedia. Silakan ubah data yang tersimpan.'
                ])
                ->withInput();
        }

        Trisna::create($this->validatedData($request));

        return redirect()->route('profiles.trisna')
            ->with('success', 'Biodata Trisna berhasil ditambahkan.');
    }

    public function update(Request $request, Trisna $trisna): RedirectResponse
    {
        $trisna->update($this->validatedData($request));

        return redirect()->route('profiles.trisna')
            ->with('success', 'Biodata Trisna berhasil diperbarui.');
    }

    public function destroy(Trisna $trisna): RedirectResponse
    {
        $trisna->delete();

        return redirect()->route('profiles.trisna')
            ->with('success', 'Biodata Trisna berhasil dihapus.');
    }

    private function validatedData(Request $request): array
    {
        return $request->validate([
            'birth_place' => ['nullable', 'string', 'max:100'],
            'birth_date' => ['nullable', 'date'],
            'gender' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:500'],
            'education' => ['nullable', 'string', 'max:150'],
            'hobby' => ['nullable', 'string', 'max:150'],
        ]);
    }

    private function emptyDetails(): array
    {
        return [
            'Tempat, tanggal lahir' => '01 Oktober 2004',
            'Jenis kelamin' => 'Perempuan',
            'Alamat' => 'Belum diisi',
            'Pendidikan' => 'Mahasiswa UHN I Gusti Bagus Sugriwa Denpasar',
            'Hobi' => 'Belum diisi',
        ];
    }

    private function birthInfo(Trisna $profile): string
    {
        $place = $profile->birth_place;
        $date = $profile->birth_date?->format('d-m-Y');

        return collect([$place, $date])->filter()->implode(', ');
    }
}