<?php

namespace App\Http\Controllers;

use App\Models\HanggaraProfile;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class HanggaraController extends Controller
{
    public function index(): View
    {
        $profile = HanggaraProfile::first();

        return view('profiles.hanggara', [
            'profile' => [
                'name' => 'Hanggara',
                'initial' => 'H',
                'description' => 'Mahasiswa UHN yang menyukai olahraga bulu tangkis.',
                'record' => $profile,
                'form' => $this->formData($profile),
                'details' => $profile
                    ? $this->profileDetails($profile)
                    : $this->initialDetails(),
            ],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        if (HanggaraProfile::exists()) {
            return redirect()->route('profiles.hanggara')
                ->withErrors(['profile' => 'Biodata Hanggara sudah tersedia. Silakan ubah data yang tersimpan.'])
                ->withInput();
        }

        HanggaraProfile::create($this->validatedData($request));

        return redirect()->route('profiles.hanggara')
            ->with('success', 'Biodata Hanggara berhasil ditambahkan.');
    }

    public function update(Request $request, HanggaraProfile $hanggaraProfile): RedirectResponse
    {
        $hanggaraProfile->update($this->validatedData($request));

        return redirect()->route('profiles.hanggara')
            ->with('success', 'Biodata Hanggara berhasil diperbarui.');
    }

    public function destroy(HanggaraProfile $hanggaraProfile): RedirectResponse
    {
        $hanggaraProfile->delete();

        return redirect()->route('profiles.hanggara')
            ->with('success', 'Biodata Hanggara berhasil dihapus.');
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

    private function profileDetails(HanggaraProfile $profile): array
    {
        $birthInfo = collect([
            $profile->birth_place,
            $profile->birth_date?->format('d-m-Y'),
        ])->filter()->implode(', ');

        return [
            'Tempat, tanggal lahir' => $birthInfo ?: 'Belum diisi',
            'Jenis kelamin' => $profile->gender ?: 'Belum diisi',
            'Alamat' => $profile->address ?: 'Belum diisi',
            'Pendidikan' => $profile->education ?: 'Belum diisi',
            'Hobi' => $profile->hobby ?: 'Belum diisi',
        ];
    }

    private function formData(?HanggaraProfile $profile): array
    {
        if ($profile) {
            $data = $profile->only([
                'birth_place',
                'birth_date',
                'gender',
                'address',
                'education',
                'hobby',
            ]);

            $data['birth_date'] = $profile->birth_date?->format('Y-m-d');

            return $data;
        }

        return [
            'birth_place' => '',
            'birth_date' => '2006-09-29',
            'gender' => 'Laki-laki',
            'address' => 'Tidak dicantumkan',
            'education' => 'Mahasiswa UHN',
            'hobby' => 'Bulu tangkis',
        ];
    }

    private function initialDetails(): array
    {
        return [
            'Tanggal lahir' => '29 September 2006',
            'Jenis kelamin' => 'Laki-laki',
            'Alamat' => 'Tidak dicantumkan',
            'Pendidikan' => 'Mahasiswa UHN',
            'Hobi' => 'Bulu tangkis',
        ];
    }
}
