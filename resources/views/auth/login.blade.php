<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — Light Cooling</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@600;700;800&display=swap" rel="stylesheet">
    <style>
        * { box-sizing:border-box; }
        body { margin:0; min-height:100vh; min-height:100dvh; display:grid; place-items:center; padding:24px; color:#123653; font-family:'DM Sans',sans-serif; background:radial-gradient(ellipse at 12% 10%,#d6efff 0,transparent 35%),radial-gradient(ellipse at 90% 90%,#dceeff 0,transparent 38%),#f4f8fc; }
        .login-shell { width:min(920px,100%); height:530px; overflow:hidden; display:grid; grid-template-columns:minmax(0,1.05fr) minmax(0,.95fr); border:1px solid #dce9f4; border-radius:28px; background:white; box-shadow:0 24px 70px #1643661c; }
        .visual { position:relative; display:flex; flex-direction:column; justify-content:flex-start; gap:72px; overflow:hidden; padding:42px; color:white; background:linear-gradient(145deg,#10385d,#176da4 67%,#50b5df); }
        .visual:before,.visual:after { content:""; position:absolute; border:1px solid #ffffff35; border-radius:50%; width:390px; height:390px; right:-130px; top:-140px; }
        .visual:after { width:280px;height:280px;right:-75px;top:-85px; }
        .logo { position:relative; z-index:1; font-family:'Manrope',sans-serif; font-weight:800; letter-spacing:.08em; }
        .visual h1 { position:relative; z-index:1; font-family:'Manrope',sans-serif; font-size:clamp(30px,4vw,44px); line-height:1.15; letter-spacing:-.04em; max-width:370px; margin:0 0 12px; }
        .visual p { position:relative; z-index:1; max-width:350px; color:#d5efff; line-height:1.7; margin:0; }
        .air-art { position:absolute; width:78%; max-width:400px; height:auto; bottom:28px; right:7%; filter:drop-shadow(0 25px 20px #08264240); opacity:.92; }
        .login-side { display:flex; min-width:0; flex-direction:column; justify-content:center; padding:52px; background:white; }
        .login-side h2 { font-family:'Manrope',sans-serif; font-size:28px; margin:0 0 7px; letter-spacing:-.035em; }
        .subtitle { color:#71869a; margin:0 0 28px; font-size:14px; }
        .field { margin-bottom:17px; }
        .field label { display:block; font-size:13px; font-weight:700; color:#405c73; margin-bottom:7px; }
        .field input { width:100%; padding:12px 13px; border:1px solid #d6e3ec; border-radius:10px; outline:none; color:#123653; font:inherit; }
        .field input:focus { border-color:#4ca6d9; box-shadow:0 0 0 3px #dff3ff; }
        .submit { width:100%; padding:12px; border:0; border-radius:10px; color:white; background:#1769aa; font:700 14px 'DM Sans',sans-serif; cursor:pointer; transition:.2s; }
        .submit:hover { background:#125487; transform:translateY(-1px); }
        .error { padding:11px 13px; margin-bottom:16px; border:1px solid #ffd0d0; border-radius:10px; background:#fff3f3; color:#a53845; font-size:13px; }
        @media(max-width:680px) {
            body { place-items:start center; padding:16px; overflow-y:auto; }
            .login-shell { height:auto; min-height:0; grid-template-columns:1fr; border-radius:22px; }
            .visual { min-height:210px; gap:24px; padding:26px; }
            .visual h1 { font-size:30px; max-width:230px; }
            .visual p { max-width:220px; font-size:13px; }
            .air-art { width:48%; max-width:210px; right:-5px; bottom:16px; }
            .login-side { padding:30px 24px 34px; }
        }
        @media(max-width:380px) {
            .visual { min-height:230px; }
            .visual h1 { max-width:190px; }
            .visual p { max-width:180px; }
            .air-art { width:46%; bottom:12px; }
        }
    </style>
</head>
<body>
    <main class="login-shell">
        <section class="visual">
            <div class="logo">❄ &nbsp;LIGHT COOLING</div>
            <div>
                <h1>Ruang nyaman, dimulai dari sini.</h1>
                <p>Kelola katalog dan transaksi AC dalam satu tempat.</p>
            </div>
            <svg class="air-art" viewBox="0 0 360 150" role="img" aria-label="Ilustrasi unit AC split">
                <ellipse cx="180" cy="130" rx="132" ry="10" fill="#081d2b35"/>
                <rect x="38" y="34" width="284" height="82" rx="17" fill="#f8fcff" stroke="#bfd3df" stroke-width="2"/>
                <path d="M56 93h248M68 100h216M71 105h210" stroke="#bdcfdb" stroke-width="2" stroke-linecap="round"/>
                <circle cx="286" cy="56" r="4" fill="#65b7e5"/>
                <path d="M180 48v17m-8-13 16 9m0-9-16 9m8 7v17m-8-13 16 9m0-9-16 9" stroke="#78bde4" stroke-width="2" stroke-linecap="round"/>
            </svg>
        </section>
        <section class="login-side">
            <h2>Selamat datang</h2>
            <p class="subtitle">Masuk untuk mengelola toko AC Anda.</p>

            @if ($errors->any())
                <div class="error">{{ $errors->first() }}</div>
            @endif

            <form action="{{ route('login.process') }}" method="POST">
                @csrf
                <div class="field">
                    <label for="email">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username">
                </div>
                <div class="field">
                    <label for="password">Password</label>
                    <input id="password" type="password" name="password" required autocomplete="current-password">
                </div>
                <button type="submit" class="submit">Masuk ke Light Cooling</button>
            </form>
        </section>
    </main>
</body>
</html>
