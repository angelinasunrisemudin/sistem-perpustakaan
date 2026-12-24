<x-app>
    <x-slot:title>{{ $title }}</x-slot>

    <div class="dash-card fw-bold">
        {{ $title }}
    </div>

    <div class="dash-card">
        <form id="bookForm" class="form dash-form" action="{{ route('books.update', $book->id) }}" method="post"
            enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row g-3">
                <div class="col-md-8">
                    <label for="inputTitle" class="form-label">Judul Buku <span class="text-danger">*</span></label>
                    <input value="{{ old('title', $book->title) }}" type="text"
                        class="form-control @error('title') is-invalid @enderror" id="inputTitle" name="title"
                        maxlength="255" placeholder="Masukkan judul buku" required
                        data-parsley-required-message="Judul buku wajib diisi." data-parsley-maxlength="255"
                        data-parsley-maxlength-message="Judul buku maksimal 255 karakter." />
                    @error('title')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label for="inputIsbn" class="form-label">ISBN</label>
                    <input value="{{ old('isbn', $book->isbn) }}" type="text"
                        class="form-control @error('isbn') is-invalid @enderror" id="inputIsbn" name="isbn"
                        maxlength="20" placeholder="Contoh: 978-602-03-1234-5" data-parsley-maxlength="20"
                        data-parsley-maxlength-message="ISBN maksimal 20 karakter." />
                    @error('isbn')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label for="inputCategory" class="form-label">Kategori <span class="text-danger">*</span></label>
                    <select class="form-select select2-default @error('category_id') is-invalid @enderror"
                        id="inputCategory" name="category_id" required
                        data-parsley-required-message="Kategori wajib dipilih."
                        data-parsley-errors-container="#categoryError">
                        <option value="">-- Pilih Kategori --</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected(old('category_id', $book->category_id) == $category->id)>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    <div id="categoryError"></div>
                    @error('category_id')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label for="inputAuthor" class="form-label">Penulis <span class="text-danger">*</span></label>
                    <select class="form-select select2-default @error('author_id') is-invalid @enderror"
                        id="inputAuthor" name="author_id" required
                        data-parsley-required-message="Penulis wajib dipilih."
                        data-parsley-errors-container="#authorError">
                        <option value="">-- Pilih Penulis --</option>
                        @foreach ($authors as $author)
                            <option value="{{ $author->id }}" @selected(old('author_id', $book->author_id) == $author->id)>
                                {{ $author->name }}
                            </option>
                        @endforeach
                    </select>
                    <div id="authorError"></div>
                    @error('author_id')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label for="inputPublisher" class="form-label">Penerbit <span class="text-danger">*</span></label>
                    <select class="form-select select2-default @error('publisher_id') is-invalid @enderror"
                        id="inputPublisher" name="publisher_id" required
                        data-parsley-required-message="Penerbit wajib dipilih."
                        data-parsley-errors-container="#publisherError">
                        <option value="">-- Pilih Penerbit --</option>
                        @foreach ($publishers as $publisher)
                            <option value="{{ $publisher->id }}" @selected(old('publisher_id', $book->publisher_id) == $publisher->id)>
                                {{ $publisher->name }}
                            </option>
                        @endforeach
                    </select>
                    <div id="publisherError"></div>
                    @error('publisher_id')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-3">
                    <label for="inputPublicationYear" class="form-label">Tahun Terbit</label>
                    <input value="{{ old('publication_year', $book->publication_year) }}" type="number"
                        class="form-control @error('publication_year') is-invalid @enderror" id="inputPublicationYear"
                        name="publication_year" min="1000" max="{{ date('Y') + 1 }}"
                        placeholder="Contoh: {{ date('Y') }}" data-parsley-type="digits"
                        data-parsley-type-message="Tahun terbit harus berupa angka." />
                    @error('publication_year')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-3">
                    <label for="inputPages" class="form-label">Jumlah Halaman</label>
                    <input value="{{ old('pages', $book->pages) }}" type="number"
                        class="form-control @error('pages') is-invalid @enderror" id="inputPages" name="pages"
                        min="1" max="50000" placeholder="Contoh: 320" data-parsley-type="digits"
                        data-parsley-type-message="Jumlah halaman harus berupa angka." />
                    @error('pages')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-3">
                    <label for="inputLanguage" class="form-label">Bahasa <span class="text-danger">*</span></label>
                    <input value="{{ old('language', $book->language) }}" type="text"
                        class="form-control @error('language') is-invalid @enderror" id="inputLanguage" name="language"
                        maxlength="50" placeholder="Contoh: Indonesia" required
                        data-parsley-required-message="Bahasa wajib diisi." />
                    @error('language')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-3">
                    <label for="inputShelfLocation" class="form-label">Lokasi Rak</label>
                    <input value="{{ old('shelf_location', $book->shelf_location) }}" type="text"
                        class="form-control @error('shelf_location') is-invalid @enderror" id="inputShelfLocation"
                        name="shelf_location" maxlength="50" placeholder="Contoh: RAK-A1" />
                    @error('shelf_location')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-8">
                    <label for="inputSynopsis" class="form-label">Sinopsis</label>
                    <textarea class="form-control @error('synopsis') is-invalid @enderror" id="inputSynopsis"
                        name="synopsis" rows="6" placeholder="Masukkan ringkasan isi buku">{{ old('synopsis', $book->synopsis) }}</textarea>
                    @error('synopsis')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label for="upload" class="form-label">Sampul Buku</label>
                    <input type="file" class="form-control @error('cover_image') is-invalid @enderror"
                        id="upload" name="cover_image" accept="image/*" />
                    <div class="form-text">Format: JPG, JPEG, PNG, WEBP. Maksimal 1MB.</div>
                    @error('cover_image')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                    <img id="preview"
                        src="{{ $book->cover_image ? asset('storage/' . $book->cover_image) : asset('img/noimage-potrait.jpg') }}"
                        alt="Preview Sampul Buku" class="rounded border mt-2"
                        style="width: 140px; height: 190px; object-fit: cover;" />
                </div>
            </div>

            <div class="dash-form-actions">
                <a href="{{ route('books.index') }}" class="btn btn-cancel">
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
