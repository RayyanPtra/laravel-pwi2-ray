@extends('layouts.master')

@section('content')
    <div class="beranda">
        <h1>Selamat Datang!!</h1>
        <p>
            Perkenalkan saya {{ $nama }}
            dari kelas {{ $kelas }}
            dengan NIM {{ $nim }}
        </p>
    </div>

    @endsection 