@extends('app')

@section('title', 'Tambah Mahasiswa')

@section('content')
    <h1>Tambah Mahasiswa</h1>

    @if ($errors->any())
        <div style="color: red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('mahasiswa.store') }}" method="POST">
        @csrf
        <label>Nama:</label><br>
        <input type="text" name="nama" required><br><br>

        <label>NPM:</label><br>
        <input type="text" name="npm" required><br><br>

        <label>Prodi:</label><br>
        <input type="text" name="prodi" required><br><br>

        <label>Fakultas:</label><br>
        <input type="text" name="fakultas" required><br><br>

        <label>Semester:</label><br>
        <input type="number" name="semester" required><br><br>

        <button type="submit">Simpan</button>
    </form>
@endsection
