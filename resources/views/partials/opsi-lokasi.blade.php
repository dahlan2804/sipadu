<option value="">— Pilih lokasi (opsional) —</option>
@foreach (\App\Support\LokasiKampus::opsi() as $grup => $daftarLokasi)
    <optgroup label="{{ $grup }}">
        @foreach ($daftarLokasi as $namaLokasi)
            <option value="{{ $namaLokasi }}" @selected(($selected ?? null) === $namaLokasi)>{{ $namaLokasi }}</option>
        @endforeach
    </optgroup>
@endforeach
