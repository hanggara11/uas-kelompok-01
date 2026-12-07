<?php

namespace App\Http\Controllers;

use App\Models\Gekya;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class GekyaController extends Controller
{
    public function index(): View
    {
        $profile = Gekya::first();

        return view('profiles.gekya', [
            'profile' => [
                'name' => 'Gekya',
                'initial' => 'G',
                'description' => 'Halaman biodata Gekya.',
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
        if (Gekya::exists()) {
            return redirect()->route('profiles.gekya')
                ->withErrors(['profile' => 'Biodata Gekya sudah tersedia. Silakan ubah data yang tersimpan.'])
                ->withInput();
        }

        $data = $this->validatedData($request);

        Gekya::create($data);

        return redirect()->route('profiles.gekya')
            ->with('success', 'Biodata Gekya berhasil ditambahkan.');
    }

    public function update(Request $request, Gekya $gekya): RedirectResponse
    {
        $gekya->update($this->validatedData($request));

        return redirect()->route('profiles.gekya')
            ->with('success', 'Biodata Gekya berhasil diperbarui.');
    }

    public function destroy(Gekya $gekya): RedirectResponse
    {
        $gekya->delete();

        return redirect()->route('profiles.gekya')
            ->with('success', 'Biodata Gekya berhasil dihapus.');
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
            'Tempat, tanggal lahir' => 'Belum diisi',
            'Jenis kelamin' => 'Belum diisi',
            'Alamat' => 'Belum diisi',
            'Pendidikan' => 'Belum diisi',
            'Hobi' => 'Belum diisi',
        ];
    }

    private function birthInfo(Gekya $profile): string
    {
        $place = $profile->birth_place;
        $date = $profile->birth_date?->format('d-m-Y');

        return collect([$place, $date])->filter()->implode(', ');
    }
}
