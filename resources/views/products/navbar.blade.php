
<nav style="background:#fff;border:1px solid #dce9f4;border-radius:16px;margin-bottom:20px;box-shadow:0 6px 20px #163a5608">
    <div class="w-full px-5 py-3 flex justify-between items-center gap-4">

        <div class="flex items-center gap-8">
            <a href="{{ route('products.index') }}" class="font-bold text-lg tracking-wide no-underline" style="color:#145b91">
                <span style="display:inline-grid;place-items:center;width:30px;height:30px;margin-right:5px;border-radius:10px;background:#e6f5ff;color:#1683c3">❄</span>LIGHT COOLING
            </a>

            <div class="flex gap-5 text-sm font-medium">

                {{-- Menu Item --}}
                <a href="{{ route('products.index') }}"
                   class="{{ request()->routeIs('products.*') ? 'text-blue-700 border-b-2 border-blue-700 pb-1' : 'text-gray-500 hover:text-blue-700' }} flex items-center gap-1 transition">

                    <span class="material-icons text-base">inventory_2</span>
                    Katalog
                </a>

                {{-- Menu Transaksi --}}
                <a href="{{ route('transactions.create') }}"
                   class="{{ request()->routeIs('transactions.create') ? 'text-blue-700 border-b-2 border-blue-700 pb-1' : 'text-gray-500 hover:text-blue-700' }} flex items-center gap-1 transition">

                    <span class="material-icons text-base">receipt_long</span>
                    Transaksi
                </a>

                {{-- Menu Riwayat Transaksi --}}
                <a href="{{ route('transactions.index') }}"
                   class="{{ request()->routeIs('transactions.index') ? 'text-blue-700 border-b-2 border-blue-700 pb-1' : 'text-gray-500 hover:text-blue-700' }} flex items-center gap-1 transition">

                    <span class="material-icons text-base">history</span>
                    Riwayat
                </a>

            </div>
        </div>

        {{-- Logout --}}
        <form action="{{ route('logout') }}" method="POST" class="m-0">
            @csrf

            <button type="submit"
                    class="text-gray-500 hover:text-red-500 font-medium flex items-center gap-1 transition cursor-pointer">

                <span class="material-icons text-base">logout</span>
                Keluar
            </button>
        </form>

    </div>
</nav>
