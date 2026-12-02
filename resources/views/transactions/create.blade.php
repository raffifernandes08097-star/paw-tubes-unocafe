@extends('layouts.app')

@section('title', 'Kasir (POS)')

@section('content')
<div class="mx-auto max-w-7xl px-4 py-6">
    <div class="mb-4 flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-800">Kasir (POS)</h1>
        <a href="{{ route('transactions.index') }}"
           class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
            Riwayat Transaksi
        </a>
    </div>

    @if ($errors->any())
        <div class="mb-4 rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            <p class="mb-1 font-semibold">Transaksi belum bisa disimpan:</p>
            <ul class="list-inside list-disc space-y-0.5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid gap-6 lg:grid-cols-3">
        {{-- ===================== GRID MENU ===================== --}}
        <section class="lg:col-span-2">
            <div class="mb-4 flex flex-col gap-3 sm:flex-row">
                <input id="menu-search" type="search" placeholder="Cari nama menu..."
                       class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-amber-500 focus:outline-none focus:ring-1 focus:ring-amber-500">
            </div>

            <div class="mb-4 flex flex-wrap gap-2" id="category-chips">
                <button type="button" data-category="all"
                        class="chip rounded-full border px-3 py-1 text-sm font-medium">Semua</button>
                @foreach ($categories as $category)
                    <button type="button" data-category="{{ $category->id }}"
                            class="chip rounded-full border px-3 py-1 text-sm font-medium">{{ $category->name }}</button>
                @endforeach
            </div>

            <div id="menu-grid" class="grid grid-cols-2 gap-3 sm:grid-cols-3 xl:grid-cols-4">
                @forelse ($menus as $menu)
                    @php
                        $stock = $menu->is_available ? max(0, (int) $menu->daily_quota) : 0;
                    @endphp
                    <button type="button"
                            data-menu-id="{{ $menu->id }}"
                            data-name="{{ \Illuminate\Support\Str::lower($menu->name) }}"
                            data-category="{{ $menu->category_id }}"
                            @disabled($stock <= 0)
                            class="menu-card group flex flex-col overflow-hidden rounded-xl border border-gray-200 bg-white text-left shadow-sm transition hover:border-amber-400 hover:shadow disabled:cursor-not-allowed disabled:opacity-50">
                        @if ($menu->image)
                            <img src="{{ asset('storage/' . $menu->image) }}" alt="{{ $menu->name }}"
                                 class="h-28 w-full object-cover">
                        @else
                            <div class="flex h-28 w-full items-center justify-center bg-amber-50 text-4xl">🍨</div>
                        @endif
                        <div class="flex flex-1 flex-col p-3">
                            <p class="line-clamp-2 text-sm font-semibold text-gray-800">{{ $menu->name }}</p>
                            <p class="mt-1 text-sm font-bold text-amber-700">Rp {{ number_format((float) $menu->price, 0, ',', '.') }}</p>
                            <div class="mt-2">
                                @if ($stock > 0)
                                    <span class="rounded-full bg-green-100 px-2 py-0.5 text-xs font-medium text-green-700">Sisa {{ $stock }}</span>
                                @else
                                    <span class="rounded-full bg-red-100 px-2 py-0.5 text-xs font-medium text-red-700">Habis</span>
                                @endif
                            </div>
                        </div>
                    </button>
                @empty
                    <p class="col-span-full rounded-lg border border-dashed border-gray-300 p-6 text-center text-sm text-gray-500">
                        Belum ada menu. Minta owner menambahkan menu terlebih dahulu.
                    </p>
                @endforelse
            </div>

            <p id="menu-empty" class="mt-4 hidden rounded-lg border border-dashed border-gray-300 p-6 text-center text-sm text-gray-500">
                Tidak ada menu yang cocok dengan pencarian.
            </p>
        </section>

        {{-- ===================== KERANJANG ===================== --}}
        <aside class="lg:col-span-1">
            <form id="pos-form" method="POST" action="{{ route('transactions.store') }}"
                  class="sticky top-4 rounded-xl border border-gray-200 bg-white p-4 shadow-sm">
                @csrf

                <h2 class="mb-3 text-lg font-semibold text-gray-800">Keranjang</h2>

                <div id="cart-empty" class="rounded-lg border border-dashed border-gray-300 p-4 text-center text-sm text-gray-500">
                    Keranjang kosong. Klik menu untuk menambahkan.
                </div>
                <ul id="cart-list" class="mb-3 max-h-72 divide-y divide-gray-100 overflow-y-auto"></ul>

                {{-- input hidden items[i][menu_id] & items[i][quantity] dibuat oleh script --}}
                <div id="cart-inputs"></div>

                <div class="mb-3 flex items-center justify-between border-t border-gray-200 pt-3">
                    <span class="text-sm text-gray-600">Total Tagihan</span>
                    <span id="cart-total" class="text-xl font-bold text-gray-900">Rp 0</span>
                </div>

                <div class="mb-3">
                    <label for="customer_name" class="mb-1 block text-sm font-medium text-gray-700">Nama Pelanggan (opsional)</label>
                    <input id="customer_name" name="customer_name" type="text" maxlength="100"
                           value="{{ old('customer_name') }}"
                           class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-amber-500 focus:outline-none focus:ring-1 focus:ring-amber-500">
                </div>

                <div class="mb-3">
                    <span class="mb-1 block text-sm font-medium text-gray-700">Metode Pembayaran</span>
                    <div class="grid grid-cols-2 gap-2">
                        @php $method = old('payment_method', 'cash'); @endphp
                        <label class="flex cursor-pointer items-center gap-2 rounded-lg border border-gray-300 px-3 py-2 text-sm has-[:checked]:border-amber-500 has-[:checked]:bg-amber-50">
                            <input type="radio" name="payment_method" value="cash" @checked($method === 'cash')> Cash
                        </label>
                        <label class="flex cursor-pointer items-center gap-2 rounded-lg border border-gray-300 px-3 py-2 text-sm has-[:checked]:border-amber-500 has-[:checked]:bg-amber-50">
                            <input type="radio" name="payment_method" value="transfer" @checked($method === 'transfer')> Transfer
                        </label>
                    </div>
                </div>

                {{-- Bagian tunai --}}
                <div id="cash-section" class="mb-3">
                    <label for="paid_amount" class="mb-1 block text-sm font-medium text-gray-700">Uang Diterima (Rp)</label>
                    <input id="paid_amount" name="paid_amount" type="number" min="0" inputmode="numeric"
                           value="{{ old('paid_amount') }}"
                           class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-amber-500 focus:outline-none focus:ring-1 focus:ring-amber-500">
                    <div class="mt-2 flex flex-wrap gap-2">
                        <button type="button" id="btn-exact" class="rounded-md border border-gray-300 px-2 py-1 text-xs hover:bg-gray-50">Uang pas</button>
                        @foreach ([20000, 50000, 100000] as $nominal)
                            <button type="button" data-quick="{{ $nominal }}"
                                    class="quick-cash rounded-md border border-gray-300 px-2 py-1 text-xs hover:bg-gray-50">
                                {{ number_format($nominal, 0, ',', '.') }}
                            </button>
                        @endforeach
                    </div>
                    <p id="change-text" class="mt-2 text-sm font-semibold text-gray-700">Kembalian: Rp 0</p>
                </div>

                {{-- Info transfer --}}
                <p id="transfer-info" class="mb-3 hidden rounded-lg bg-blue-50 p-3 text-xs text-blue-700">
                    Pesanan transfer berstatus <strong>Menunggu Pembayaran</strong> sampai dikonfirmasi di halaman riwayat.
                </p>

                <button id="btn-submit" type="submit"
                        class="w-full rounded-lg bg-amber-600 px-4 py-3 text-sm font-semibold text-white transition hover:bg-amber-700 disabled:cursor-not-allowed disabled:bg-gray-300">
                    Simpan Transaksi
                </button>
                <button id="btn-clear" type="button"
                        class="mt-2 w-full rounded-lg border border-gray-300 px-4 py-2 text-sm text-gray-600 hover:bg-gray-50">
                    Kosongkan Keranjang
                </button>
            </form>
        </aside>
    </div>
</div>

<style>
    .chip { border-color: #d1d5db; color: #374151; background: #fff; }
    .chip.active { background: #d97706; border-color: #d97706; color: #fff; }
</style>

<script>
(function () {
    // ---------- Data dari server ----------
    const MENU_LIST = @json($menuData);
    const OLD_ITEMS = @json(old('items', []));
    const MENUS = Object.fromEntries(MENU_LIST.map(m => [String(m.id), m]));

    const cart = {};   // { menuId: quantity }

    // ---------- Elemen ----------
    const $ = (id) => document.getElementById(id);
    const cartList = $('cart-list'), cartEmpty = $('cart-empty'), cartInputs = $('cart-inputs');
    const totalEl = $('cart-total'), paidInput = $('paid_amount'), changeText = $('change-text');
    const cashSection = $('cash-section'), transferInfo = $('transfer-info');
    const btnSubmit = $('btn-submit'), form = $('pos-form');

    const rupiah = (n) => 'Rp ' + new Intl.NumberFormat('id-ID').format(Math.round(n));
    const esc = (s) => String(s).replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
    const method = () => document.querySelector('input[name="payment_method"]:checked')?.value || 'cash';

    function total() {
        return Object.entries(cart).reduce((sum, [id, qty]) => sum + MENUS[id].price * qty, 0);
    }

    // ---------- Aksi keranjang ----------
    function addItem(id) {
        const m = MENUS[id];
        if (!m || m.stock <= 0) return;
        const current = cart[id] || 0;
        if (current + 1 > m.stock) {
            alert('Stok ' + m.name + ' hanya tersisa ' + m.stock + ' porsi.');
            return;
        }
        cart[id] = current + 1;
        render();
    }

    function changeQty(id, delta) {
        const m = MENUS[id];
        const next = (cart[id] || 0) + delta;
        if (next <= 0) { delete cart[id]; }
        else if (next > m.stock) { alert('Stok ' + m.name + ' hanya tersisa ' + m.stock + ' porsi.'); return; }
        else { cart[id] = next; }
        render();
    }

    function removeItem(id) { delete cart[id]; render(); }

    // ---------- Render ----------
    function render() {
        const ids = Object.keys(cart);

        cartEmpty.classList.toggle('hidden', ids.length > 0);
        cartList.innerHTML = ids.map(id => {
            const m = MENUS[id], qty = cart[id];
            return `
            <li class="flex items-center justify-between gap-2 py-2">
                <div class="min-w-0 flex-1">
                    <p class="truncate text-sm font-medium text-gray-800">${esc(m.name)}</p>
                    <p class="text-xs text-gray-500">${rupiah(m.price)} × ${qty} = <span class="font-semibold">${rupiah(m.price * qty)}</span></p>
                </div>
                <div class="flex items-center gap-1">
                    <button type="button" data-act="dec" data-id="${id}" class="h-7 w-7 rounded border border-gray-300 text-gray-700 hover:bg-gray-50">−</button>
                    <span class="w-6 text-center text-sm">${qty}</span>
                    <button type="button" data-act="inc" data-id="${id}" class="h-7 w-7 rounded border border-gray-300 text-gray-700 hover:bg-gray-50">+</button>
                    <button type="button" data-act="del" data-id="${id}" class="ml-1 text-xs text-red-600 hover:underline">Hapus</button>
                </div>
            </li>`;
        }).join('');

        // input hidden untuk dikirim ke server
        cartInputs.innerHTML = ids.map((id, i) => `
            <input type="hidden" name="items[${i}][menu_id]" value="${id}">
            <input type="hidden" name="items[${i}][quantity]" value="${cart[id]}">`).join('');

        totalEl.textContent = rupiah(total());
        updatePayment();
    }

    function updatePayment() {
        const isCash = method() === 'cash';
        cashSection.classList.toggle('hidden', !isCash);
        transferInfo.classList.toggle('hidden', isCash);

        const t = total();
        const paid = parseFloat(paidInput.value) || 0;
        let canSubmit = t > 0;

        if (isCash) {
            const diff = paid - t;
            if (t === 0)       { changeText.textContent = 'Kembalian: Rp 0'; changeText.className = 'mt-2 text-sm font-semibold text-gray-700'; }
            else if (diff >= 0) { changeText.textContent = 'Kembalian: ' + rupiah(diff); changeText.className = 'mt-2 text-sm font-semibold text-green-700'; }
            else                { changeText.textContent = 'Uang kurang: ' + rupiah(-diff); changeText.className = 'mt-2 text-sm font-semibold text-red-600'; }
            canSubmit = canSubmit && diff >= 0;
        }
        btnSubmit.disabled = !canSubmit;
    }

    // ---------- Event ----------
    $('menu-grid').addEventListener('click', (e) => {
        const card = e.target.closest('.menu-card');
        if (card && !card.disabled) addItem(card.dataset.menuId);
    });

    cartList.addEventListener('click', (e) => {
        const btn = e.target.closest('button[data-act]');
        if (!btn) return;
        const id = btn.dataset.id;
        if (btn.dataset.act === 'inc') changeQty(id, 1);
        if (btn.dataset.act === 'dec') changeQty(id, -1);
        if (btn.dataset.act === 'del') removeItem(id);
    });

    $('btn-clear').addEventListener('click', () => {
        Object.keys(cart).forEach(k => delete cart[k]);
        paidInput.value = '';
        render();
    });

    document.querySelectorAll('input[name="payment_method"]').forEach(r => r.addEventListener('change', updatePayment));
    paidInput.addEventListener('input', updatePayment);
    $('btn-exact').addEventListener('click', () => { paidInput.value = Math.round(total()); updatePayment(); });
    document.querySelectorAll('.quick-cash').forEach(b => b.addEventListener('click', () => {
        paidInput.value = b.dataset.quick; updatePayment();
    }));

    form.addEventListener('submit', () => { btnSubmit.disabled = true; btnSubmit.textContent = 'Menyimpan...'; });

    // ---------- Cari & filter kategori (client-side) ----------
    let activeCategory = 'all';
    const searchInput = $('menu-search');

    function filterMenus() {
        const keyword = searchInput.value.trim().toLowerCase();
        let visible = 0;
        document.querySelectorAll('.menu-card').forEach(card => {
            const okName = card.dataset.name.includes(keyword);
            const okCat = activeCategory === 'all' || card.dataset.category === activeCategory;
            const show = okName && okCat;
            card.classList.toggle('hidden', !show);
            if (show) visible++;
        });
        $('menu-empty').classList.toggle('hidden', visible > 0 || MENU_LIST.length === 0);
    }

    searchInput.addEventListener('input', filterMenus);
    document.querySelectorAll('#category-chips .chip').forEach(chip => {
        chip.addEventListener('click', () => {
            activeCategory = chip.dataset.category;
            document.querySelectorAll('#category-chips .chip').forEach(c => c.classList.toggle('active', c === chip));
            filterMenus();
        });
    });
    document.querySelector('#category-chips .chip[data-category="all"]').classList.add('active');

    // ---------- Pulihkan keranjang jika validasi server gagal ----------
    (Array.isArray(OLD_ITEMS) ? OLD_ITEMS : Object.values(OLD_ITEMS)).forEach(it => {
        const m = MENUS[String(it.menu_id)];
        const qty = Math.min(parseInt(it.quantity, 10) || 0, m ? m.stock : 0);
        if (m && qty > 0) cart[String(it.menu_id)] = qty;
    });

    render();
})();
</script>
@endsection
