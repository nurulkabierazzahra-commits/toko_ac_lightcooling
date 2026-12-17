<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog AC — Light Cooling</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <style>
        :root { --ink:#102a43; --blue:#1769aa; --sky:#eaf5ff; --line:#dce9f4; }
        * { box-sizing:border-box; }
        body { margin:0; color:var(--ink); background:#f4f8fc; font-family:'DM Sans',sans-serif; }
        h1,h2,h3,.brand { font-family:'Manrope',sans-serif; }
        .page { width:min(1200px, calc(100% - 40px)); margin:0 auto; padding:24px 0 64px; }
        .hero { position:relative; overflow:hidden; border-radius:28px; padding:48px; color:white; background:linear-gradient(112deg,#0d3155 0%,#145b91 55%,#42a5d8 100%); box-shadow:0 20px 50px #123b5b24; }
        .hero:after { content:""; position:absolute; width:380px; height:380px; right:-70px; top:-155px; border:1px solid #ffffff25; border-radius:50%; box-shadow:0 0 0 42px #ffffff0b,0 0 0 88px #ffffff08; }
        .eyebrow { letter-spacing:.18em; text-transform:uppercase; font-size:11px; font-weight:700; color:#bfe7ff; }
        .hero h1 { max-width:650px; font-size:clamp(34px,5vw,58px); line-height:1.08; letter-spacing:-.045em; margin:14px 0; }
        .hero p { max-width:550px; color:#d5ecfa; line-height:1.7; }
        .hero-actions { display:flex; flex-wrap:wrap; gap:12px; margin-top:26px; }
        .hero-btn { border-radius:12px; padding:12px 17px; font-weight:700; text-decoration:none; transition:.2s; }
        .hero-primary { background:white; color:#124d79; }
        .hero-primary:hover { background:#e9f6ff; transform:translateY(-1px); }
        .hero-secondary { border:1px solid #ffffff55; color:white; }
        .hero-secondary:hover { background:#ffffff18; }
        .catalog-head { display:flex; justify-content:space-between; align-items:end; gap:20px; margin:36px 0 18px; }
        .catalog-head h2 { font-size:25px; margin:0 0 5px; letter-spacing:-.03em; }
        .catalog-head p { color:#71869a; margin:0; font-size:14px; }
        .filters { display:flex; gap:10px; flex-wrap:wrap; }
        .filter { border:1px solid var(--line); background:white; border-radius:11px; padding:11px 13px; color:#52697d; outline:none; }
        .filter:focus { border-color:#51a5db; box-shadow:0 0 0 3px #d8efff; }
        .search { min-width:220px; }
        .product-grid { display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:18px; }
        .product-card { border:1px solid #e1ebf3; background:white; border-radius:20px; overflow:hidden; box-shadow:0 7px 22px #143b5b08; transition:transform .2s,box-shadow .2s; }
        .product-card:hover { transform:translateY(-3px); box-shadow:0 14px 32px #143b5b12; }
        .product-art { position:relative; height:190px; display:flex; justify-content:center; align-items:center; overflow:hidden; background:radial-gradient(ellipse at 50% 82%,#c7e9fa 0%,#e9f6ff 49%,#f5faff 100%); }
        .product-art:before,.product-art:after { content:""; position:absolute; border:1px solid #ffffffb8; border-radius:50%; width:235px; height:235px; }
        .product-art:after { width:175px; height:175px; }
        .ac-unit { width:min(78%,330px); position:relative; z-index:1; filter:drop-shadow(0 13px 10px #345d761b); }
        .card-badge { position:absolute; z-index:2; left:15px; top:14px; border:1px solid #d5eafa; border-radius:99px; padding:6px 10px; background:#ffffffdf; color:#1769aa; font-size:11px; font-weight:700; }
        .card-body { padding:18px; }
        .card-top { display:flex; justify-content:space-between; gap:12px; align-items:start; }
        .card-top h3 { font-size:17px; line-height:1.35; margin:8px 0 4px; letter-spacing:-.025em; }
        .brand-tag { color:#1769aa; font-size:11px; font-weight:800; letter-spacing:.1em; text-transform:uppercase; }
        .capacity { white-space:nowrap; border-radius:9px; background:#edf7ff; color:#1769aa; padding:7px 9px; font-size:12px; font-weight:800; }
        .type-line { color:#71869a; font-size:13px; margin:0 0 12px; }
        .description { color:#788b9d; font-size:13px; line-height:1.55; min-height:40px; margin:0 0 15px; }
        .card-bottom { display:flex; align-items:end; justify-content:space-between; gap:10px; border-top:1px solid #edf2f7; padding-top:14px; }
        .price-label { display:block; font-size:11px; color:#8495a5; margin-bottom:2px; }
        .price { font-weight:800; font-size:17px; color:#123e64; }
        .stock { color:#75899a; font-size:12px; text-align:right; }
        .card-actions { display:flex; gap:8px; margin-top:14px; }
        .small-btn { border:1px solid var(--line); background:white; color:#3e607b; border-radius:9px; padding:7px 10px; font-size:12px; font-weight:700; cursor:pointer; }
        .small-btn:hover { border-color:#75b5df; background:#f2faff; }
        .small-btn.danger { color:#ad4453; }
        .icon-btn { width:36px; height:36px; display:inline-flex; align-items:center; justify-content:center; padding:0; }
        .icon-btn .material-icons { font-size:18px; line-height:1; }
        .action-form { display:inline-flex; margin:0; }
        .empty { grid-column:1/-1; background:white; border:1px dashed #cbdce9; text-align:center; border-radius:18px; color:#72869a; padding:42px 20px; }
        .modal-backdrop { position:fixed; inset:0; z-index:50; display:none; align-items:center; justify-content:center; padding:18px; background:#0b2238a8; backdrop-filter:blur(4px); }
        .modal-backdrop.open { display:flex; }
        .modal { width:min(580px,100%); max-height:92vh; overflow:auto; background:white; border-radius:20px; padding:25px; box-shadow:0 25px 80px #06192d55; }
        .modal h2 { margin:0 0 5px; font-size:22px; }
        .modal-subtitle { margin:0 0 20px; color:#71869a; font-size:13px; }
        .form-grid { display:grid; grid-template-columns:1fr 1fr; gap:13px; }
        .field { display:flex; flex-direction:column; gap:6px; }
        .field.wide { grid-column:1/-1; }
        .field label { color:#425e76; font-size:12px; font-weight:700; }
        .field input,.field select,.field textarea { width:100%; border:1px solid #dce7ef; border-radius:9px; padding:10px 11px; color:#183b58; outline:none; font:inherit; }
        .field input:focus,.field select:focus,.field textarea:focus { border-color:#5ca7d6; box-shadow:0 0 0 3px #e2f3ff; }
        .modal-actions { display:flex; justify-content:end; gap:9px; margin-top:20px; }
        .form-error { background:#fff0f1; border:1px solid #ffcdd2; color:#a53845; border-radius:11px; padding:12px 15px; margin:18px 0; font-size:13px; }
        .notice { border-radius:11px; padding:12px 15px; margin:18px 0; background:#edf9f2; color:#24754a; border:1px solid #ccebd8; }
        @media(max-width:850px) { .product-grid{grid-template-columns:repeat(2,minmax(0,1fr));}.hero{padding:38px 30px;} }
        @media(max-width:600px) { .page{width:min(100% - 24px,1200px);padding-top:12px}.hero{padding:30px 22px;border-radius:20px}.catalog-head{align-items:start;flex-direction:column}.filters{width:100%}.search{flex:1;min-width:0}.product-grid{grid-template-columns:1fr}.form-grid{grid-template-columns:1fr}.field.wide{grid-column:auto}.product-art{height:205px} }
    </style>
</head>
<body>
<main class="page">
    @include('products.navbar')

    <section class="hero">
        <div class="eyebrow">LIGHT COOLING · Air comfort, thoughtfully chosen</div>
        <h1>Temukan udara nyaman untuk setiap ruang.</h1>
        <p>Pilihan AC dari berbagai merek, tipe, dan kapasitas PK. Harga di katalog ini adalah contoh dan bisa disesuaikan dengan harga toko.</p>
        <div class="hero-actions">
            <button type="button" class="hero-btn hero-primary" onclick="openModal('modal-tambah')">+ Tambah produk</button>
            <a href="{{ route('transactions.create') }}" class="hero-btn hero-secondary">Buat transaksi &rarr;</a>
        </div>
    </section>

    @if(session('success'))
        <div class="notice">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="form-error"><strong>Periksa kembali data produk:</strong><ul class="list-disc list-inside mt-1">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
    @endif

    <section class="catalog-head">
        <div>
            <h2>Katalog pilihan</h2>
            <p>{{ $products->count() }} produk tersedia · pilih sesuai kebutuhan ruangan</p>
        </div>
        <div class="filters">
            <input id="search-products" class="filter search" type="search" placeholder="Cari merek atau produk..." aria-label="Cari produk">
            <select id="filter-brand" class="filter" aria-label="Filter merek">
                <option value="">Semua merek</option>
                @foreach($products->pluck('brand')->filter()->unique()->sort() as $brand)
                    <option value="{{ strtolower($brand) }}">{{ $brand }}</option>
                @endforeach
            </select>
        </div>
    </section>

    <section class="product-grid" id="product-grid">
        @forelse($products as $product)
            <article class="product-card" data-brand="{{ strtolower($product->brand ?? '') }}" data-search="{{ strtolower(($product->brand ?? '') . ' ' . $product->nama_barang . ' ' . ($product->kapasitas ?? '') . ' ' . ($product->tipe_ac ?? '')) }}">
                <div class="product-art">
                    <span class="card-badge">{{ $product->tipe_ac ?: 'AC Split' }}</span>
                    <svg class="ac-unit" viewBox="0 0 360 150" role="img" aria-label="Ilustrasi unit AC split">
                        <defs>
                            <linearGradient id="unit-{{ $product->id }}" x1="0" x2="0" y1="0" y2="1">
                                <stop offset="0" stop-color="#fff"/><stop offset="1" stop-color="#dce8f0"/>
                            </linearGradient>
                        </defs>
                        <ellipse cx="180" cy="130" rx="132" ry="10" fill="#6ba6c733"/>
                        <rect x="38" y="34" width="284" height="82" rx="17" fill="url(#unit-{{ $product->id }})" stroke="#bfd3df" stroke-width="2"/>
                        <path d="M56 93h248" stroke="#bdcfdb" stroke-width="2"/>
                        <path d="M68 100h216" stroke="#aec4d2" stroke-width="2" stroke-linecap="round"/>
                        <path d="M71 105h210" stroke="#d4e2eb" stroke-width="2" stroke-linecap="round"/>
                        <circle cx="286" cy="56" r="4" fill="#65b7e5"/>
                        <path d="M180 48v17m-8-13 16 9m0-9-16 9m8 7v17m-8-13 16 9m0-9-16 9" stroke="#78bde4" stroke-width="2" stroke-linecap="round"/>
                        <path d="M125 117c-7 8-7 13 0 17m55-17c-7 8-7 13 0 17m55-17c-7 8-7 13 0 17" fill="none" stroke="#83c7e9" stroke-width="2" stroke-linecap="round"/>
                    </svg>
                </div>
                <div class="card-body">
                    <div class="card-top">
                        <div>
                            <div class="brand-tag">{{ $product->brand ?: 'Merek AC' }}</div>
                            <h3>{{ $product->nama_barang }}</h3>
                        </div>
                        <span class="capacity">{{ $product->kapasitas ?: '— PK' }}</span>
                    </div>
                    <p class="type-line">{{ $product->tipe_ac ?: 'Tipe belum diatur' }}</p>
                    <p class="description">{{ $product->deskripsi ?: 'AC nyaman untuk kebutuhan rumah dan ruang kerja.' }}</p>
                    <div class="card-bottom">
                        <div><span class="price-label">Harga</span><span class="price">Rp {{ number_format($product->harga, 0, ',', '.') }}</span></div>
                        <div class="stock">{{ $product->stok }} unit<br>tersedia</div>
                    </div>
                    <div class="card-actions">
                        <button type="button" class="small-btn icon-btn" title="Edit produk" aria-label="Edit produk" onclick="openEdit(this)"
                            data-url="{{ route('products.update', $product->id) }}"
                            data-nama="{{ $product->nama_barang }}"
                            data-brand="{{ $product->brand }}"
                            data-tipe="{{ $product->tipe_ac }}"
                            data-kapasitas="{{ $product->kapasitas }}"
                            data-stok="{{ $product->stok }}"
                            data-harga="{{ $product->harga }}"
                            data-deskripsi="{{ $product->deskripsi }}"><span class="material-icons">edit</span></button>
                        <form class="action-form" action="{{ route('products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Hapus produk AC ini dari katalog?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="small-btn icon-btn danger" title="Hapus produk" aria-label="Hapus produk">
                                <span class="material-icons">delete</span>
                            </button>
                        </form>
                    </div>
                </div>
            </article>
        @empty
            <div class="empty">
                <div class="text-3xl mb-2">❄</div>
                <strong>Katalog masih kosong</strong>
                <p class="text-sm mt-1">Tambahkan produk AC atau jalankan <code>php artisan db:seed</code> untuk mengisi katalog contoh.</p>
            </div>
        @endforelse
        <div class="empty" id="no-results" style="display:none">Produk tidak ditemukan. Coba kata kunci atau merek lain.</div>
    </section>
</main>

<div id="modal-tambah" class="modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="modal-tambah-title">
    <div class="modal">
        <h2 id="modal-tambah-title">Tambah produk AC</h2>
        <p class="modal-subtitle">Lengkapi spesifikasi produk untuk katalog.</p>
        <form action="{{ route('products.store') }}" method="POST">
            @csrf
            @include('products.product-fields', ['prefix' => 'tambah'])
            <div class="modal-actions">
                <button type="button" class="small-btn" onclick="closeModal('modal-tambah')">Batal</button>
                <button type="submit" class="hero-btn hero-primary border-0 cursor-pointer">Simpan produk</button>
            </div>
        </form>
    </div>
</div>

<div id="modal-edit" class="modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="modal-edit-title">
    <div class="modal">
        <h2 id="modal-edit-title">Edit produk AC</h2>
        <p class="modal-subtitle">Perbarui spesifikasi dan stok produk.</p>
        <form id="form-edit" action="{{ old('_edit_action') }}" method="POST">
            @csrf @method('PUT')
            <input type="hidden" name="_edit_action" value="{{ old('_edit_action') }}">
            @include('products.product-fields', ['prefix' => 'edit'])
            <div class="modal-actions">
                <button type="button" class="small-btn" onclick="closeModal('modal-edit')">Batal</button>
                <button type="submit" class="hero-btn hero-primary border-0 cursor-pointer">Simpan perubahan</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openModal(id) { document.getElementById(id).classList.add('open'); }
    function closeModal(id) { document.getElementById(id).classList.remove('open'); }

    function openEdit(button) {
        const form = document.getElementById('form-edit');
        form.action = button.dataset.url;
        ['nama', 'brand', 'tipe', 'kapasitas', 'stok', 'harga', 'deskripsi'].forEach(function (field) {
            document.getElementById('edit_' + field).value = button.dataset[field] || '';
        });
        openModal('modal-edit');
    }

    document.querySelectorAll('.modal-backdrop').forEach(function (modal) {
        modal.addEventListener('click', function (event) {
            if (event.target === modal) modal.classList.remove('open');
        });
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') document.querySelectorAll('.modal-backdrop').forEach(function (modal) { modal.classList.remove('open'); });
    });

    const search = document.getElementById('search-products');
    const brandFilter = document.getElementById('filter-brand');
    function filterProducts() {
        const query = search.value.toLowerCase().trim();
        const brand = brandFilter.value;
        let visible = 0;
        document.querySelectorAll('.product-card').forEach(function (card) {
            const matches = card.dataset.search.includes(query) && (!brand || card.dataset.brand === brand);
            card.style.display = matches ? '' : 'none';
            if (matches) visible++;
        });
        const noProducts = document.querySelector('.product-card') === null;
        document.getElementById('no-results').style.display = !noProducts && visible === 0 ? 'block' : 'none';
    }
    search.addEventListener('input', filterProducts);
    brandFilter.addEventListener('change', filterProducts);

    @if(old('_edit_action'))
        openModal('modal-edit');
    @elseif($errors->any())
        openModal('modal-tambah');
    @endif
</script>
</body>
</html>
