<x-app>
    <x-slot:title>{{ $title }}</x-slot>

    <div class="dash-card fw-bold">
        {{ $title }}
    </div>

    <div class="dash-card">
        <form class="form dash-form" action="{{ route('reservations.update', $reservation->id) }}" method="post">
            @csrf
            @method('PUT')

            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Kode Reservasi</label>
                    <input type="text" class="form-control" value="{{ $reservation->reservation_code }}" readonly />
                </div>

                <div class="col-md-4">
                    <label class="form-label">Anggota</label>
                    <input type="text" class="form-control"
                        value="{{ $reservation->member?->member_code }} — {{ $reservation->member?->user?->name }}"
                        readonly />
                </div>

                <div class="col-md-4">
                    <label class="form-label">Judul Buku</label>
                    <input type="text" class="form-control" value="{{ $reservation->book?->title ?? '-' }}" readonly />
                </div>

                <div class="col-md-12">
                    <label for="inputNotes" class="form-label">Catatan</label>
                    <textarea class="form-control @error('notes') is-invalid @enderror" id="inputNotes" name="notes"
                        rows="3" placeholder="Catatan reservasi">{{ old('notes', $reservation->notes) }}</textarea>
                    @error('notes')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="dash-form-actions">
                <a href="{{ route('reservations.index') }}" class="btn btn-cancel">
                    <i class="fa-solid fa-xmark"></i>
                    <span>Batal</span>
                </a>
                <button type="submit" class="btn btn-brand">
                    <i class="fa-solid fa-floppy-disk"></i>
                    <span>Simpan</span>
                </button>
            </div>
        </form>
    </div>
</x-app>
