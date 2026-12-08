<div class="mb-3">
    <label for="nama_menu" class="form-label">Nama Menu</label>
    <input type="text" id="nama_menu" name="nama_menu" value="{{ old('nama_menu', $menu->nama_menu ?? '') }}" maxlength="100" @class(['form-control', 'is-invalid' => $errors->has('nama_menu')]) autofocus>
    @error('nama_menu')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="id_kategori" class="form-label">Kategori</label>
    <select id="id_kategori" name="id_kategori" @class(['form-select', 'is-invalid' => $errors->has('id_kategori')])>
        <option value="">Pilih kategori</option>
        @foreach ($kategori as $item)
            <option value="{{ $item->id_kategori }}" @selected(old('id_kategori', $menu->id_kategori ?? '') == $item->id_kategori)>{{ $item->nama_kategori }}</option>
        @endforeach
    </select>
    @error('id_kategori')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-4">
    <label for="harga" class="form-label">Harga</label>
    <div class="input-group has-validation">
        <span class="input-group-text">Rp</span>
        <input type="number" id="harga" name="harga" inputmode="numeric" value="{{ old('harga', $menu->harga ?? '') }}" @class(['form-control', 'is-invalid' => $errors->has('harga')])>
        @error('harga')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="d-flex justify-content-end gap-2">
    <a href="{{ route('menu.index') }}" class="btn btn-outline-secondary">Batal</a>
    <button type="submit" class="btn btn-primary">Simpan</button>
</div>
