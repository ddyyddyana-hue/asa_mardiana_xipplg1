@extends('layouts.pplg')

@section('title', 'Dashboard')

@section('content')

<h2 class="page-title">Dashboard</h2>

<div class="welcome-card">

    <div class="welcome-text">
        <h3>
            Selamat Datang<br>
            di Jurusan PPLG
        </h3>

        <p>
            Pengembangan Perangkat Lunak dan Gim
        </p>
    </div>

    <div class="computer">
        🖥️
    </div>

</div>

<div class="stats">

    <div class="stat-card">
        <div class="stat-icon">⚙️</div>
        <p>Siswa</p>
    </div>

    <div class="stat-card">
        <div class="stat-icon">👤</div>
        <p>Guru</p>
    </div>

    <div class="stat-card">
        <div class="stat-icon">🏆</div>
        <p>Berprestasi</p>
    </div>

</div>

@endsection