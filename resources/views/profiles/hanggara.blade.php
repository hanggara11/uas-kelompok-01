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
    </main>
@endsection
