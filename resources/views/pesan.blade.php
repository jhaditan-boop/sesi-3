@extends('layouts.app')

@section('title', 'Form Pemesanan')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-body p-4">
                    <h2 class="fw-bold mb-4">Form Pemesanan</h2>

                    <form action="/pesan" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="nama" class="form-label">Nama Pelanggan</label>
                            <input type="text" class="form-control" id="nama" name="nama" placeholder="Masukkan nama kamu" required>
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" placeholder="nama@email.com" required>
                        </div>

                        <div class="mb-3">
                            <label for="catatan" class="form-label">Catatan Pesanan</label>
                            <textarea class="form-control" id="catatan" name="catatan" rows="4" placeholder="Tulis menu yang dipesan dan catatan tambahan..." required></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">Kirim Pesanan</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection