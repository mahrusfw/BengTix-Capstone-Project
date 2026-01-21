<x-layouts.app>
    <section class="max-w-7xl mx-auto py-12 px-6">
        <nav class="mb-6">
            <div class="breadcrumbs">
                <ul>
                    <li><a href="{{ route('home') }}" class="link link-neutral">Beranda</a></li>
                    <li>Event</li>
                    <li>{{ $event->judul }}</li>
                </ul>
            </div>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2">
                <div class="card bg-base-100 shadow border border-gray-100">
                    <figure>
                        <img src="{{ $event->gambar ? asset('images/events/' . $event->gambar) : 'https://img.daisyui.com/images/stock/photo-1606107557195-0e29a4b5b4aa.webp' }}"
                            alt="{{ $event->judul }}" class="w-full h-96 object-cover" />
                    </figure>
                    <div class="card-body">
                        <div>
                            <h1 class="text-3xl font-extrabold">{{ $event->judul }}</h1>
                            <p class="text-sm text-gray-500 mt-1">
                                {{ \Carbon\Carbon::parse($event->tanggal_waktu)->locale('id')->translatedFormat('d F Y, H:i') }}
                                • 📍 {{ $event->lokasi }}
                            </p>

                            <div class="mt-3 flex gap-2 items-center">
                                <span class="badge badge-primary">{{ $event->kategori?->nama ?? 'Tanpa Kategori' }}</span>
                                <span class="badge badge-outline">{{ $event->user?->name ?? 'Penyelenggara' }}</span>
                            </div>
                        </div>

                        <p class="mt-4 text-gray-700 leading-relaxed">{{ $event->deskripsi }}</p>

                        <div class="divider"></div>

                        <h3 class="text-xl font-bold">Pilih Tiket</h3>

                        <div class="mt-4 space-y-4">
                            @forelse($event->tikets as $tiket)
                                <div class="card card-side bg-gray-50 p-4 items-center border border-gray-100">
                                    <div class="flex-1">
                                        <h4 class="font-bold text-lg capitalize">{{ $tiket->ticketType->name ?? $tiket->tipe }}</h4>
                                        <p class="text-sm text-gray-500">Stok: <span
                                                id="stock-{{ $tiket->id }}">{{ $tiket->stok }}</span></p>
                                    </div>

                                    <div class="w-44 text-right">
                                        <div class="text-lg font-bold text-blue-900">
                                            {{ $tiket->harga ? 'Rp ' . number_format($tiket->harga, 0, ',', '.') : 'Gratis' }}
                                        </div>

                                        <div class="mt-3 flex items-center justify-end gap-2">
                                            <button type="button" class="btn btn-sm btn-outline btn-circle"
                                                data-action="dec" data-id="{{ $tiket->id }}">−</button>
                                            <input id="qty-{{ $tiket->id }}" type="number" min="0"
                                                max="{{ $tiket->stok }}" value="0"
                                                class="input input-bordered input-sm w-16 text-center"
                                                data-id="{{ $tiket->id }}" readonly />
                                            <button type="button" class="btn btn-sm btn-outline btn-circle"
                                                data-action="inc" data-id="{{ $tiket->id }}">+</button>
                                        </div>

                                        <div class="text-xs text-gray-500 mt-2 italic">Subtotal: <span
                                                id="subtotal-{{ $tiket->id }}">Rp 0</span></div>
                                    </div>
                                </div>
                            @empty
                                <div class="alert alert-info">Tiket belum tersedia untuk acara ini.</div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>

            <aside class="lg:col-span-1">
                <div class="card sticky top-24 p-6 bg-base-100 shadow-md border border-gray-100">
                    <h4 class="font-bold text-lg border-b pb-2">Ringkasan Pembelian</h4>

                    <div class="mt-4 space-y-2">
                        <div class="flex justify-between text-sm text-gray-500">
                            <span>Item</span>
                            <span id="summaryItems">0</span>
                        </div>
                        <div id="selectedList" class="py-2 space-y-1 text-sm border-t border-b border-dashed my-2">
                            <p class="text-gray-400 italic">Belum ada tiket dipilih</p>
                        </div>
                        <div class="flex justify-between text-xl font-black text-blue-900">
                            <span>Total</span>
                            <span id="summaryTotal">Rp 0</span>
                        </div>
                    </div>

                    @auth
                        <button id="checkoutButton" class="btn btn-primary !bg-blue-900 text-white btn-block mt-6"
                            onclick="openCheckout()" disabled>Checkout</button>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-primary btn-block mt-6 !bg-blue-900 text-white">Login
                            untuk Checkout</a>
                    @endauth
                </div>
            </aside>
        </div>

        <dialog id="checkout_modal" class="modal">
            <div class="modal-box">
                <h3 class="font-bold text-lg">Konfirmasi Pembelian</h3>
                <div class="mt-4 space-y-3 text-sm">
                    <div id="modalItems" class="space-y-2"></div>
                    <div class="divider"></div>
                    <div class="flex justify-between items-center">
                        <span class="font-bold">Total Pembayaran</span>
                        <span class="font-extrabold text-xl text-blue-900" id="modalTotal">Rp 0</span>
                    </div>
                </div>

                <div class="modal-action">
                    <form method="dialog">
                        <button class="btn btn-ghost">Tutup</button>
                    </form>
                    <button type="button" class="btn btn-primary px-4 !bg-blue-900 text-white"
                        id="confirmCheckout">Konfirmasi</button>
                </div>
            </div>
        </dialog>
    </section>

    <script>
        (function() {
            const formatRupiah = (value) => 'Rp ' + Number(value).toLocaleString('id-ID');

            const tickets = {
                @foreach ($event->tikets as $tiket)
                    {{ $tiket->id }}: {
                        id: {{ $tiket->id }},
                        price: {{ $tiket->harga ?? 0 }},
                        stock: {{ $tiket->stok }},
                        tipe: "{{ e($tiket->ticketType->name ?? $tiket->tipe) }}"
                    },
                @endforeach
            };

            const summaryItemsEl = document.getElementById('summaryItems');
            const summaryTotalEl = document.getElementById('summaryTotal');
            const selectedListEl = document.getElementById('selectedList');
            const checkoutButton = document.getElementById('checkoutButton');

            function updateSummary() {
                let totalQty = 0;
                let totalPrice = 0;
                let selectedHtml = '';

                Object.values(tickets).forEach(t => {
                    const qtyInput = document.getElementById('qty-' + t.id);
                    if (!qtyInput) return;
                    const qty = Number(qtyInput.value || 0);
                    if (qty > 0) {
                        totalQty += qty;
                        totalPrice += qty * t.price;
                        selectedHtml +=
                            `<div class="flex justify-between"><span>${t.tipe} x ${qty}</span><span>${formatRupiah(qty * t.price)}</span></div>`;
                    }
                });

                summaryItemsEl.textContent = totalQty;
                summaryTotalEl.textContent = formatRupiah(totalPrice);
                selectedListEl.innerHTML = selectedHtml || '<p class="text-gray-400 italic">Belum ada tiket dipilih</p>';
                if (checkoutButton) checkoutButton.disabled = totalQty === 0;
            }

            document.querySelectorAll('[data-action="inc"]').forEach(btn => {
                btn.addEventListener('click', (e) => {
                    const id = e.currentTarget.dataset.id;
                    const input = document.getElementById('qty-' + id)
                    const info = tickets[id];
                    let val = Number(input.value);
                    if (val < info.stock) val++;
                    input.value = val;
                    updateTicketSubtotal(id);
                    updateSummary();
                });
            });

            document.querySelectorAll('[data-action="dec"]').forEach(btn => {
                btn.addEventListener('click', (e) => {
                    const id = e.currentTarget.dataset.id;
                    const input = document.getElementById('qty-' + id);
                    let val = Number(input.value);
                    if (val > 0) val--;
                    input.value = val;
                    updateTicketSubtotal(id);
                    updateSummary();
                });
            });

            function updateTicketSubtotal(id) {
                const subtotalEl = document.getElementById('subtotal-' + id);
                if (subtotalEl) subtotalEl.textContent = formatRupiah(Number(document.getElementById('qty-' + id).value) *
                    tickets[id].price);
            }

            window.openCheckout = function() {
                const modalItems = document.getElementById('modalItems');
                const modalTotal = document.getElementById('modalTotal');
                let itemsHtml = '';
                let total = 0;

                Object.values(tickets).forEach(t => {
                    const qty = Number(document.getElementById('qty-' + t.id).value || 0);
                    if (qty > 0) {
                        itemsHtml +=
                            `<div class="flex justify-between"><span>${t.tipe} x ${qty}</span><span class="font-medium">${formatRupiah(qty * t.price)}</span></div>`;
                        total += qty * t.price;
                    }
                });

                modalItems.innerHTML = itemsHtml;
                modalTotal.textContent = formatRupiah(total);
                document.getElementById('checkout_modal').showModal();
            }

            // Logic POST AJAX Modul 14
            document.getElementById('confirmCheckout').addEventListener('click', async () => {
                const btn = document.getElementById('confirmCheckout');
                btn.setAttribute('disabled', 'disabled');
                btn.textContent = 'Memproses...';

                const items = [];
                Object.values(tickets).forEach(t => {
                    const qty = Number(document.getElementById('qty-' + t.id).value || 0);
                    if (qty > 0) items.push({
                        tiket_id: t.id,
                        jumlah: qty
                    });
                });

                try {
                    const res = await fetch("{{ route('orders.store') }}", {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')
                                .getAttribute('content')
                        },
                        body: JSON.stringify({
                            event_id: {{ $event->id }},
                            items
                        })
                    });

                    const data = await res.json();
                    if (!res.ok) throw new Error(data.message || 'Gagal membuat pesanan');

                    window.location.href = data.redirect;
                } catch (err) {
                    alert('Kesalahan: ' + err.message);
                    btn.removeAttribute('disabled');
                    btn.textContent = 'Konfirmasi';
                }
            });

            updateSummary();
        })();
    </script>
</x-layouts.app>