@extends('layouts.app')

@section('title', 'Daftar Menu')

@section('content')
    <h2>Daftar Menu {{ $namaRestoran }}</h2>

    <table class="table table-hover">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Menu</th>
                <th>Kategori</th>
                <th>Harga</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <!-- Mulai ngulang data dari web.php -->
            @foreach ($menus as $menu)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $menu['nama'] }}</td>
                    <td>{{ $menu['kategori'] }}</td>
                    <td>{{ formatRupiah($menu['harga']) }}</td>
                    <td>
                        <!-- Cek status tersedia atau habis -->
                        @if ($menu['tersedia'])
                            <span class="badge bg-success">Tersedia</span>
                        @else
                            <span class="badge bg-danger">Habis</span>
                        @endif
                    </td>
                </tr>
            @endforeach
            <!-- Selesai ngulang -->
        </tbody>
    </table>
@endsection