
@extends('layouts.profile')

@section('title', 'Biodata Trisna')
@section('body-class', 'trisna-body')

@section('content')
    <main class="profile-card trisna-page">
        <header class="trisna-hero">
            <div class="avatar" aria-hidden="true">{{ $profile['initial'] }}</div>
            <div class="hero-copy">
                <p class="eyebrow">RUANG PERSONAL</p>
                <h1>{{ $profile['name'] }}</h1>
                <p class="description">{{ $profile['description'] }}</p>
            </div>
            <span class="record-status {{ $profile['record'] ? 'is-complete' : '' }}">
                <span aria-hidden="true"></span>
                {{ $profile['record'] ? 'Biodata tersimpan' : 'Biodata belum diisi' }}
            </span>
        </header>

        @if (session('success'))
            <div class="alert alert-success" role="status">{{ session('success') }}</div>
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

        <div class="trisna-content">
            <section class="details-panel" aria-labelledby="details-title">
                <div class="section-heading">
                    <div>
                        <p class="eyebrow">PROFIL</p>
                        <h2 id="details-title">Informasi Biodata</h2>
                    </div>
                    <span class="detail-count">05 informasi</span>
                </div>

                <div class="details">
                    @foreach ($profile['details'] as $label => $value)
                        <article class="detail">
                            <span>{{ $label }}</span>
                            <strong>{{ $value ?: 'Belum diisi' }}</strong>
                        </article>
                    @endforeach
                </div>

                <p class="privacy-note">
                    <span aria-hidden="true">i</span>
                    Informasi ini ditampilkan pada halaman profil Trisna.
                </p>
            </section>

            <section class="crud-panel" aria-labelledby="editor-title">
                <details class="editor" @if (!$profile['record'] || $errors->any()) open @endif>
                    <summary>
                        <span class="editor-icon" aria-hidden="true">
                            {{ $profile['record'] ? 'E' : '+' }}
                        </span>
                        <span>
                            <strong>{{ $profile['record'] ? 'Kelola biodata' : 'Mulai isi biodata' }}</strong>
                            <small>{{ $profile['record'] ? 'Perbarui atau hapus informasi profil' : 'Lengkapi informasi profil Trisna' }}</small>
                        </span>
                        <span class="summary-action">
                            {{ $profile['record'] ? 'Edit' : 'Isi sekarang' }}
                        </span>
                    </summary>

                    <div class="editor-body">
                        <div class="section-heading form-heading">
                            <div>
                                <p class="eyebrow">
                                    {{ $profile['record'] ? 'PERBARUI PROFIL' : 'PROFIL BARU' }}
                                </p>
                                <h2 id="editor-title">
                                    {{ $profile['record'] ? 'Edit Biodata' : 'Tambah Biodata' }}
                                </h2>
                            </div>
                        </div>

                        <form
                            method="POST"
                            action="{{ $profile['record'] ? route('profiles.trisna.update', $profile['record']) : route('profiles.trisna.store') }}"
                        >
                            @csrf

                            @if ($profile['record'])
                                @method('PUT')
                            @endif

                            <div class="form-grid">
                                <label>
                                    Tempat lahir
                                    <input
                                        type="text"
                                        name="birth_place"
                                        value="{{ old('birth_place', $profile['record']->birth_place ?? '') }}"
                                        maxlength="100"
                                        placeholder="Contoh: Denpasar"
                                    >
                                    @error('birth_place')
                                        <small class="field-error">{{ $message }}</small>
                                    @enderror
                                </label>

                                <label>
                                    Tanggal lahir
                                    <input
                                        type="date"
                                        name="birth_date"
                                        value="{{ old('birth_date', optional($profile['record'])->birth_date?->format('Y-m-d')) }}"
                                    >
                                    @error('birth_date')
                                        <small class="field-error">{{ $message }}</small>
                                    @enderror
                                </label>

                                <label>
                                    Jenis kelamin
                                    <input
                                        type="text"
                                        name="gender"
                                        value="{{ old('gender', $profile['record']->gender ?? '') }}"
                                        maxlength="20"
                                        placeholder="Contoh: Perempuan"
                                    >
                                    @error('gender')
                                        <small class="field-error">{{ $message }}</small>
                                    @enderror
                                </label>

                                <label>
                                    Pendidikan
                                    <input
                                        type="text"
                                        name="education"
                                        value="{{ old('education', $profile['record']->education ?? '') }}"
                                        maxlength="150"
                                        placeholder="Pendidikan terakhir"
                                    >
                                    @error('education')
                                        <small class="field-error">{{ $message }}</small>
                                    @enderror
                                </label>

                                <label class="full-width">
                                    Alamat
                                    <textarea
                                        name="address"
                                        rows="3"
                                        maxlength="500"
                                        placeholder="Masukkan alamat"
                                    >{{ old('address', $profile['record']->address ?? '') }}</textarea>
                                    @error('address')
                                        <small class="field-error">{{ $message }}</small>
                                    @enderror
                                </label>

                                <label class="full-width">
                                    Hobi
                                    <input
                                        type="text"
                                        name="hobby"
                                        value="{{ old('hobby', $profile['record']->hobby ?? '') }}"
                                        maxlength="150"
                                        placeholder="Contoh: Membaca, musik"
                                    >
                                    @error('hobby')
                                        <small class="field-error">{{ $message }}</small>
                                    @enderror
                                </label>
                            </div>

                            <div class="actions">
                                <button type="submit" class="button primary">
                                    {{ $profile['record'] ? 'Simpan Perubahan' : 'Simpan Biodata' }}
                                </button>
                                <button type="reset" class="button secondary">Reset</button>
                            </div>
                        </form>

                        @if ($profile['record'])
                            <form
                                class="delete-form"
                                method="POST"
                                action="{{ route('profiles.trisna.destroy', $profile['record']) }}"
                                onsubmit="return confirm('Yakin ingin menghapus biodata Trisna? Data yang dihapus tidak dapat dikembalikan.')"
                            >
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="delete-button">
                                    Hapus biodata ini
                                </button>
                            </form>
                        @endif
                    </div>
                </details>
            </section>
        </div>
    </main>
@endsection

@push('styles')
    <style>
        body.trisna-body { background: #f4f6fb; }

        .trisna-page {
            overflow: hidden;
            padding: 0;
            border: 0;
            border-radius: 26px;
        }

        .trisna-hero {
            position: relative;
            display: flex;
            align-items: center;
            gap: 22px;
            padding: clamp(26px, 5vw, 48px);
            background: linear-gradient(120deg, #24275a 0%, #4749a0 58%, #8274d8 100%);
            color: #fff;
        }

        .trisna-hero::after {
            position: absolute;
            right: 8%;
            bottom: -62px;
            width: 190px;
            height: 190px;
            border: 1px solid rgba(255,255,255,.16);
            border-radius: 50%;
            content: "";
            box-shadow: 0 0 0 28px rgba(255,255,255,.04),
                        0 0 0 58px rgba(255,255,255,.03);
        }

        .trisna-hero .avatar {
            flex: 0 0 82px;
            width: 82px;
            height: 82px;
            margin: 0;
            border: 1px solid rgba(255,255,255,.3);
            border-radius: 25px;
            background: rgba(255,255,255,.15);
            font-size: 34px;
        }

        .hero-copy { position: relative; z-index: 1; }
        .hero-copy .eyebrow { color: #d7d6ff; }
        .hero-copy h1 { color: #fff; }
        .hero-copy .description { margin: 8px 0 0; color: #e2e4ff; }

        .record-status {
            position: relative;
            z-index: 1;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-left: auto;
            padding: 9px 13px;
            border: 1px solid rgba(255,255,255,.22);
            border-radius: 999px;
            background: rgba(25,27,76,.22);
            color: #f1f0ff;
            font-size: 12px;
            font-weight: 750;
            white-space: nowrap;
        }

        .record-status > span {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #ffd273;
        }

        .record-status.is-complete > span { background: #83e2b0; }

        .trisna-page > .alert { margin: 22px 30px 0; }

        .trisna-content {
            display: grid;
            grid-template-columns: minmax(0, 1fr) minmax(320px, .92fr);
            gap: 24px;
            padding: clamp(22px, 4vw, 36px);
        }

        .details-panel, .crud-panel { min-width: 0; }

        .section-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            margin-bottom: 20px;
        }

        .section-heading .eyebrow { margin-bottom: 6px; }

        .section-heading h2, .editor-body h2 {
            margin: 0;
            color: #202942;
            font-size: 20px;
            letter-spacing: -.025em;
        }

        .detail-count {
            padding: 6px 9px;
            border-radius: 999px;
            background: #f0efff;
            color: #5b57a8;
            font-size: 11px;
            font-weight: 800;
            white-space: nowrap;
        }

        .trisna-page .details {
            grid-template-columns: 1fr;
            gap: 10px;
        }

        .trisna-page .detail {
            min-height: 0;
            padding: 14px 16px;
            border-color: #edf0f6;
            background: #fff;
        }

        .trisna-page .detail strong {
            display: block;
            overflow-wrap: anywhere;
            line-height: 1.5;
        }

        .privacy-note {
            display: flex;
            align-items: center;
            gap: 9px;
            margin: 16px 0 0;
            color: #7a8497;
            font-size: 12px;
            line-height: 1.5;
        }

        .privacy-note span {
            display: grid;
            flex: 0 0 18px;
            width: 18px;
            height: 18px;
            place-items: center;
            border-radius: 50%;
            background: #f0efff;
            color: #615db7;
            font-size: 11px;
            font-weight: 800;
        }

        .crud-panel {
            align-self: start;
            padding: 0;
            border: 0;
        }

        .editor {
            overflow: hidden;
            border: 1px solid #e8ebf3;
            border-radius: 17px;
            background: #fff;
        }

        .editor > summary {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 16px;
            cursor: pointer;
            list-style: none;
        }

        .editor > summary::-webkit-details-marker { display: none; }
        .editor > summary:hover { background: #fafaff; }

        .editor-icon {
            display: grid;
            flex: 0 0 38px;
            width: 38px;
            height: 38px;
            place-items: center;
            border-radius: 12px;
            background: #f0efff;
            color: #5c58b1;
            font-size: 21px;
            font-weight: 700;
        }

        .editor > summary strong,
        .editor > summary small { display: block; }

        .editor > summary strong {
            color: #26314a;
            font-size: 14px;
        }

        .editor > summary small {
            margin-top: 4px;
            color: #828ba0;
            font-size: 11px;
        }

        .summary-action {
            margin-left: auto;
            color: #5b58bd;
            font-size: 12px;
            font-weight: 800;
            white-space: nowrap;
        }

        .editor-body { padding: 2px 18px 18px; }
        .form-heading { margin: 4px 0 18px; }

        .trisna-page .form-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px 12px;
        }

        .trisna-page .form-grid label {
            display: block;
            min-width: 0;
            color: #58647c;
            font-size: 12px;
            font-weight: 750;
        }

        .trisna-page .form-grid input,
        .trisna-page .form-grid textarea {
            margin-top: 7px;
            padding: 11px;
            border-color: #e0e4ee;
            border-radius: 10px;
            font-size: 13px;
        }

        .trisna-page .form-grid input::placeholder,
        .trisna-page .form-grid textarea::placeholder {
            color: #a4abba;
        }

        .trisna-page .form-grid input:focus,
        .trisna-page .form-grid textarea:focus {
            border-color: #7975d7;
            outline: 3px solid #f0efff;
        }

        .field-error {
            display: block;
            margin-top: 5px;
            color: #b43e4b;
            font-size: 11px;
            font-weight: 600;
        }

        .trisna-page .actions { margin-top: 18px; }
        .trisna-page .button { min-height: 42px; }
        .trisna-page .button.primary { flex: 1; background: #5a59b8; }
        .trisna-page .button.primary:hover { background: #48479f; }

        .trisna-page .button.secondary {
            border: 1px solid #e4e7ef;
            background: #fff;
            color: #606b81;
        }

        .delete-form {
            margin-top: 16px;
            padding-top: 14px;
            border-top: 1px solid #edf0f5;
            text-align: right;
        }

        .delete-button {
            padding: 5px 0;
            border: 0;
            background: transparent;
            color: #b54450;
            cursor: pointer;
            font: inherit;
            font-size: 12px;
            font-weight: 750;
        }

        .trisna-page .alert-success { background: #edf8f2; color: #247246; }
        .trisna-page .alert-error { background: #fff1f1; color: #a83b3b; }

        @media (max-width: 760px) {
            body.trisna-body { padding: 20px 14px; }
            .trisna-content { grid-template-columns: 1fr; }
            .trisna-hero { flex-wrap: wrap; }
            .record-status { margin-left: 104px; }
        }

        @media (max-width: 520px) {
            .trisna-hero { gap: 14px; }

            .trisna-hero .avatar {
                flex-basis: 64px;
                width: 64px;
                height: 64px;
                border-radius: 20px;
            }

            .record-status { margin-left: 78px; }
            .trisna-page .form-grid { grid-template-columns: 1fr; }
            .trisna-page .full-width { grid-column: 1; }
            .trisna-page .actions { flex-direction: row; }
            .summary-action { font-size: 0; }
            .summary-action::after { content: "Buka"; font-size: 12px; }
        }
    </style>
@endpush
