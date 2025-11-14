@extends('layouts.app')

@section('title', 'Halaman Mahasiswa')

@section('content')

    <h2 class="text-center text-danger mb-4 fw-bold">
        Daftar Mahasiswa
    </h2>

    <div class="table-responsive">
        <table class="table table-bordered table-striped">

            <thead class="table-danger text-center">
                <tr>
                    <th>NIM</th>
                    <th>Nama</th>
                    <th>Prodi</th>
                    <th>SKS</th>
                    <th>IPK</th>
                    <th>Status</th>
                    <th>Kategori</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($mahasiswa as $mhs)
                    <tr>
                        <td>{{ $mhs['nim'] }}</td>

                        <td>
                            {{ $mhs['nama'] }}

                            @if ($mhs['bintang'])
                                <span class="text-warning fw-bold">⭐</span>
                            @endif
                        </td>

                        <td>{{ $mhs['prodi'] }}</td>
                        <td>{{ $mhs['sks'] }}</td>
                        <td>{{ $mhs['ipk'] }}</td>

                        <td>
                            @if ($mhs['status'] == 'Lulus')
                                <span class="badge bg-success">Lulus</span>
                            @else
                                <span class="badge bg-secondary">Belum Lulus</span>
                            @endif
                        </td>

                        <td>{{ $mhs['kategori'] }}</td>
                    </tr>
                @endforeach
            </tbody>

        </table>
    </div>
 @else
        <h2 class="mb-4">Daftar Mahasiswa</h2>
        <p>
            Silakan <a href="{{ route('login') }}" class="alert-link">login</a> untuk melihat data.
        </p>
    @endauth

@endsection