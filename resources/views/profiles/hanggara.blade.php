@extends('layouts.profile')

@section('title', 'Biodata Hanggara')

@section('content')
    <main class="profile-card">
        <div class="profile-hero">
            <div class="avatar" aria-hidden="true">{{ $profile['initial'] }}</div>
            <div class="profile-copy">
                <p class="eyebrow">PROFIL PERSONAL</p>
                <h1>{{ $profile['name'] }}</h1>
                <p class="description">{{ $profile['description'] }}</p>
            </div>
        </div>
        @if (session('success'))
            <div class="alert" role="status">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-error" role="alert">
                <strong>Periksa kembali data yang dimasukkan.</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <section class="details" aria-label="Informasi biodata">
            <div class="details-heading">
                <h2>Informasi pribadi</h2>
                <p>Ringkasan biodata</p>
            </div>
            <div class="details-grid">
            @foreach ($profile['details'] as $label => $value)
                <div class="detail">
                    <span>{{ $label }}</span>
                    <strong>{{ $value }}</strong>
                </div>
            @endforeach
            </div>
        </section>

        <section class="crud-panel" aria-labelledby="hanggara-form-title">
            <div class="details-heading">
                <h2 id="hanggara-form-title">{{ $profile['record'] ? 'Ubah biodata' : 'Simpan biodata' }}</h2>
                <p>{{ $profile['record'] ? 'Perbarui informasi profil' : 'Simpan data agar dapat diubah atau dihapus' }}</p>
            </div>

            <form
                method="POST"
                action="{{ $profile['record'] ? route('profiles.hanggara.update', $profile['record']) : route('profiles.hanggara.store') }}"
            >
                @csrf
                @if ($profile['record'])
                    @method('PUT')
                @endif

                <div class="form-grid">
                    <label>
                        Tempat lahir
                        <input type="text" name="birth_place" value="{{ old('birth_place', $profile['form']['birth_place']) }}" maxlength="100" placeholder="Contoh: Bandung">
                        @error('birth_place') <small class="field-error">{{ $message }}</small> @enderror
                    </label>
                    <label>
                        Tanggal lahir
                        <input type="date" name="birth_date" value="{{ old('birth_date', $profile['form']['birth_date']) }}">
                        @error('birth_date') <small class="field-error">{{ $message }}</small> @enderror
                    </label>
                    <label>
                        Jenis kelamin
                        <input type="text" name="gender" value="{{ old('gender', $profile['form']['gender']) }}" maxlength="20">
                        @error('gender') <small class="field-error">{{ $message }}</small> @enderror
                    </label>
                    <label>
                        Pendidikan
                        <input type="text" name="education" value="{{ old('education', $profile['form']['education']) }}" maxlength="150">
                        @error('education') <small class="field-error">{{ $message }}</small> @enderror
                    </label>
                    <label class="full-width">
                        Alamat
                        <textarea name="address" rows="3" maxlength="500">{{ old('address', $profile['form']['address']) }}</textarea>
                        @error('address') <small class="field-error">{{ $message }}</small> @enderror
                    </label>
                    <label class="full-width">
                        Hobi
                        <input type="text" name="hobby" value="{{ old('hobby', $profile['form']['hobby']) }}" maxlength="150">
                        @error('hobby') <small class="field-error">{{ $message }}</small> @enderror
                    </label>
                </div>

                <div class="actions">
                    <button type="submit" class="button primary">
                        {{ $profile['record'] ? 'Simpan Perubahan' : 'Simpan Biodata' }}
                    </button>
                    <button type="reset" class="button">Reset</button>
                </div>
            </form>

            @if ($profile['record'])
                <form
                    class="delete-form"
                    method="POST"
                    action="{{ route('profiles.hanggara.destroy', $profile['record']) }}"
                    onsubmit="return confirm('Yakin ingin menghapus biodata Hanggara? Data yang dihapus tidak dapat dikembalikan.')"
                >
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="button danger">Hapus biodata</button>
                </form>
            @endif
        </section>
    </main>
@endsection
