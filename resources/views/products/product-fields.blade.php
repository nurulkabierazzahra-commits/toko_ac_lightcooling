<div class="form-grid">
    <div class="field">
        <label for="{{ $prefix }}_brand">Merek</label>
        <select id="{{ $prefix }}_brand" name="brand" required>
            <option value="">Pilih merek</option>
            @foreach(['Gree', 'Panasonic', 'Samsung', 'Daikin', 'Sharp', 'LG', 'Midea', 'Lainnya'] as $brand)
                <option value="{{ $brand }}" {{ old('brand') === $brand ? 'selected' : '' }}>{{ $brand }}</option>
            @endforeach
        </select>
    </div>
    <div class="field">
        <label for="{{ $prefix }}_nama">Nama produk</label>
        <input id="{{ $prefix }}_nama" name="nama_barang" value="{{ old('nama_barang') }}" placeholder="Contoh: AC Split Eco" required>
    </div>
    <div class="field">
        <label for="{{ $prefix }}_tipe">Tipe AC</label>
        <select id="{{ $prefix }}_tipe" name="tipe_ac" required>
            <option value="">Pilih tipe AC</option>
            @foreach(['Split • Standard', 'Split • Inverter', 'Window', 'Portable', 'Cassette', 'Floor Standing'] as $tipe)
                <option value="{{ $tipe }}" {{ old('tipe_ac') === $tipe ? 'selected' : '' }}>{{ $tipe }}</option>
            @endforeach
        </select>
    </div>
    <div class="field">
        <label for="{{ $prefix }}_kapasitas">Kapasitas</label>
        <select id="{{ $prefix }}_kapasitas" name="kapasitas" required>
            <option value="">Pilih PK</option>
            @foreach(['1/2 PK', '3/4 PK', '1 PK', '1.5 PK', '2 PK', '2.5 PK', '3 PK'] as $kapasitas)
                <option value="{{ $kapasitas }}" {{ old('kapasitas') === $kapasitas ? 'selected' : '' }}>{{ $kapasitas }}</option>
            @endforeach
        </select>
    </div>
    <div class="field">
        <label for="{{ $prefix }}_harga">Harga (Rp)</label>
        <input id="{{ $prefix }}_harga" type="number" name="harga" min="0" value="{{ old('harga') }}" placeholder="Contoh: 3500000" required>
    </div>
    <div class="field">
        <label for="{{ $prefix }}_stok">Stok (unit)</label>
        <input id="{{ $prefix }}_stok" type="number" name="stok" min="0" value="{{ old('stok') }}" placeholder="Jumlah stok" required>
    </div>
    <div class="field wide">
        <label for="{{ $prefix }}_deskripsi">Deskripsi</label>
        <textarea id="{{ $prefix }}_deskripsi" name="deskripsi" rows="3" placeholder="Ringkasan fitur dan kegunaan AC">{{ old('deskripsi') }}</textarea>
    </div>
</div>
