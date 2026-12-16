@extends('layouts.public')

@section('title', 'Profil ' . $profile->name)

@section('content')
    <section class="bg-white">
        @php
            $breadcrumbs = [
                ['label' => 'Beranda', 'url' => route('home')],
                ['label' => 'Profil'],
            ];
        @endphp
        <x-public.page-heading
            title="Profil Desa"
            :breadcrumbs="$breadcrumbs"
            :subtitle="'Mengenal lebih dekat ' . $profile->name . '.'"
        />
    </section>
@endsection
