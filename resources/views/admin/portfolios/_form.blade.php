{{--
    Formulir yang dipakai bersama oleh halaman tambah dan ubah.
    old('field', nilai_lama) mengembalikan isian terakhir saat validasi gagal, dan
    jika tidak ada isian lama, memakai nilai dari database (halaman ubah).
    enctype multipart/form-data wajib agar berkas gambar ikut terkirim.
--}}
@php
    $selected = collect(old('technologies', $portfolio->exists ? $portfolio->technologies->pluck('id')->all() : []))
        ->map(fn ($id) => (int) $id)->all();
    $dateValue = old('project_date', optional($portfolio->project_date)->toDateString());
@endphp

@if ($errors->any())
    <div class="flash flash--error" role="alert">
        <strong>Data belum bisa disimpan.</strong> Periksa {{ $errors->count() }} isian yang ditandai di bawah.
    </div>
@endif

<form class="form" method="POST" action="{{ $action }}" enctype="multipart/form-data" novalidate>
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <x-form-field name="title" label="Judul" :required="true">
        <input type="text" id="title" name="title" value="{{ old('title', $portfolio->title) }}" maxlength="150" required @if ($errors->has('title')) aria-invalid="true" aria-describedby="title-error" @endif>
    </x-form-field>

    <x-form-field name="subtitle" label="Subjudul" hint="Satu kalimat ringkas di bawah judul (opsional).">
        <input type="text" id="subtitle" name="subtitle" value="{{ old('subtitle', $portfolio->subtitle) }}" maxlength="200" aria-describedby="subtitle-hint">
    </x-form-field>

    <x-form-field name="description" label="Deskripsi" hint="Minimal 20 karakter." :required="true">
        <textarea id="description" name="description" rows="5" maxlength="2000" required aria-describedby="description-hint @if ($errors->has('description')) description-error @endif" @if ($errors->has('description')) aria-invalid="true" @endif>{{ old('description', $portfolio->description) }}</textarea>
    </x-form-field>

    <div class="form__row">
        <x-form-field name="type" label="Jenis" :required="true">
            <select id="type" name="type" required>
                @foreach (\App\Models\Portfolio::TYPES as $value => $label)
                    <option value="{{ $value }}" @selected(old('type', $portfolio->type) === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </x-form-field>

        <x-form-field name="status" label="Status" :required="true">
            <select id="status" name="status" required>
                @foreach (\App\Models\Portfolio::STATUSES as $status)
                    <option value="{{ $status }}" @selected(old('status', $portfolio->status) === $status)>{{ $status }}</option>
                @endforeach
            </select>
        </x-form-field>

        <x-form-field name="project_date" label="Tanggal" :required="true">
            <input type="date" id="project_date" name="project_date" value="{{ $dateValue }}" required @if ($errors->has('project_date')) aria-invalid="true" aria-describedby="project_date-error" @endif>
        </x-form-field>
    </div>

    <div class="form__row">
        <x-form-field name="role" label="Peran Anda">
            <input type="text" id="role" name="role" value="{{ old('role', $portfolio->role) }}" maxlength="100">
        </x-form-field>

        <x-form-field name="project_url" label="Alamat situs" hint="Diawali https://. Kosongkan bila belum online.">
            <input type="url" id="project_url" name="project_url" value="{{ old('project_url', $portfolio->project_url) }}" maxlength="255" placeholder="https://" aria-describedby="project_url-hint @if ($errors->has('project_url')) project_url-error @endif" @if ($errors->has('project_url')) aria-invalid="true" @endif>
        </x-form-field>
    </div>

    <fieldset class="field {{ $errors->has('technologies') ? 'has-error' : '' }}">
        <legend>Teknologi <span class="field__required" title="wajib diisi">*</span></legend>
        <div class="check-grid">
            @foreach ($technologies as $technology)
                <label class="check">
                    <input type="checkbox" name="technologies[]" value="{{ $technology->id }}" @checked(in_array($technology->id, $selected, true))>
                    <span>{{ $technology->name }}</span>
                </label>
            @endforeach
        </div>
        @error('technologies')<p class="field__error">{{ $message }}</p>@enderror
        @error('technologies.*')<p class="field__error">{{ $message }}</p>@enderror
    </fieldset>

    <x-form-field name="new_technologies" label="Teknologi baru" hint="Belum ada di daftar? Tulis di sini, pisahkan dengan koma.">
        <input type="text" id="new_technologies" name="new_technologies" value="{{ old('new_technologies') }}" maxlength="200" placeholder="Contoh: Tailwind CSS, Redis" aria-describedby="new_technologies-hint">
    </x-form-field>

    <x-form-field name="image" label="Gambar" hint="JPG, PNG, atau WEBP, maksimal 5 MB. Kosongkan bila tidak ingin mengganti gambar.">
        @if ($portfolio->image)
            <div class="current-image">
                <img src="{{ $portfolio->image_url }}" alt="Gambar saat ini: {{ $portfolio->title }}" width="160" height="120">
                <p>Gambar saat ini. Unggah berkas baru untuk menggantinya.</p>
            </div>
        @endif
        <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp" aria-describedby="image-hint @if ($errors->has('image')) image-error @endif" @if ($errors->has('image')) aria-invalid="true" @endif>
    </x-form-field>

    <div class="form__actions">
        <button type="submit" class="btn btn--primary">{{ $submitLabel }}</button>
        <a class="btn btn--ghost" href="{{ route('admin.portfolios.index') }}">Batal</a>
    </div>
</form>
