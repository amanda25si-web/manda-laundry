
@extends('layouts.admin.app')

@section('content')
<div class="container py-4">
    <h2>Tambah Paket Laundry</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('paket-laundry.store') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        <label class="form-label">Nama Paket</label>
        <input type="text" name="nama_paket"
            class="form-control mb-3"
            value="{{ old('nama_paket') }}" required>

        <label class="form-label">Layanan</label>
        <select name="layanan_id" class="form-select mb-3" required>
            <option value="">Pilih Layanan</option>
            @foreach ($layanan as $item)
                <option value="{{ $item->layanan_id }}"
                    @selected(old('layanan_id') == $item->layanan_id)>
                    {{ $item->nama_layanan }}
                </option>
            @endforeach
        </select>

        <label class="form-label">Deskripsi</label>
        <textarea name="deskripsi"
            class="form-control mb-3">{{ old('deskripsi') }}</textarea>

        <label class="form-label">Berat (kg)</label>
        <input type="number" name="berat_kg"
            step="0.1" min="0.1"
            class="form-control mb-3"
            value="{{ old('berat_kg') }}" required>

        <label class="form-label">Harga Paket (Rp)</label>
        <input type="number" name="harga_paket"
            step="1" min="0"
            class="form-control mb-1"
            value="{{ old('harga_paket') }}"
            placeholder="Contoh: 30000" required>

        <small class="text-muted d-block mb-3">
            Masukkan harga dalam nominal penuh. Contoh: Rp30.000 diisi 30000.
        </small>

        <hr>

        <label class="form-label fw-semibold">
            Foto Paket Laundry
        </label>

        <input type="file"
            name="gambar[]"
            class="form-control mb-2"
            accept="image/jpeg,image/png,image/jpg"
            multiple
            required>

        <small class="text-muted">
            Kamu bisa memilih beberapa gambar sekaligus.
            Format JPG, JPEG, atau PNG. Maksimal 2 MB per gambar.
        </small>

        <div class="mt-4">
            <button type="submit" class="btn btn-primary">
                Simpan
            </button>

            <a href="{{ route('paket-laundry.index') }}"
                class="btn btn-secondary">
                Kembali
            </a>
        </div>
    </form>
</div>
@endsection
