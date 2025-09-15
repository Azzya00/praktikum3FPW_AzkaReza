@extends('app')

@section('title', 'Home')

@section('content')
    <h1>Welcome to homepage</h1>
    <p>{{ $data }}</p>
    <p>NPM: {{ $angka }}</p>

    @if(session('success'))
        <div style="color: green;">{{ session('success') }}</div>
    @endif

    <h2>Daftar Mahasiswa</h2>
    <a href="{{ route('mahasiswa.create') }}" style="padding: 5px 12px; background-color:grey; color: white; text-decoration: none; border-radius: 7px;">Tambah Mahasiswa</a>
    <br><br>
    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>Nama</th>
                <th>NPM</th>
                <th>Prodi</th>
                <th>Fakultas</th>
                <th>Semester</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($mahasiswa as $mhs)
                <tr>
                    <td>{{ $mhs->nama }}</td>
                    <td>{{ $mhs->npm }}</td>
                    <td>{{ $mhs->prodi }}</td>
                    <td>{{ $mhs->fakultas }}</td>
                    <td>{{ $mhs->semester }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <br>
    
@endsection
