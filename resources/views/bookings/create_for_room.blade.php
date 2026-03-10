@extends('layouts.app')

@section('title', 'Booking Baru - Kos Gaul')
@section('page-title', 'Booking Baru')
@section('page-subtitle', 'Atur periode sewa, data pelanggan, dan pembayaran')

@push('head')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
@endpush

@section('content')
    @php
        $today = now()->format('Y-m-d');
        $disabledDates = [];
        foreach ($bookedRanges as $b) {
            $start = $b->tanggal_mulai->format('Y-m-d');
            $end = $b->tanggal_selesai->format('Y-m-d');
            $current = \Carbon\Carbon::parse($start);
            while ($current->lte(\Carbon\Carbon::parse($end))) {
                $disabledDates[] = $current->format('Y-m-d');
                $current->addDay();
            }
        }
        $disabledDatesJson = json_encode($disabledDates);
        $prices = $room->roomType?->prices->keyBy(fn($p) => is_object($p->tipe_sewa) ? $p->tipe_sewa->value : $p->tipe_sewa);
        $pricesJson = json_encode($prices ? $prices->map(fn($p) => [
            'harga_dasar' => (float) $p->harga_dasar,
            'harga_tambahan_penghuni' => (float) $p->harga_tambahan_penghuni,
        ])->toArray() : []);
    @endphp
    <div class="max-w-5xl space-y-6 text-base">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <!-- Room Information Sidebar -->
            <div class="md:col-span-1 bg-white border border-slate-200 rounded-lg p-4 shadow-sm">
                <h2 class="text-lg font-semibold text-slate-900 mb-3">Informasi Kamar</h2>
                <div class="space-y-2">
                    <div>
                        <p class="text-sm text-slate-600">Nomor Kamar</p>
                        <p class="text-base font-medium text-slate-900">Kamar {{ $room->nomor_kamar }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-slate-600">Tipe Kamar</p>
                        <p class="text-base text-slate-900">{{ $room->roomType?->nama_tipe }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-slate-600">Maksimal Penghuni</p>
                        <p class="text-base text-slate-900">{{ $room->maksimal_penghuni }} orang</p>
                    </div>
                </div>

                <!-- Pricing Table -->
                <div class="mt-4 pt-4 border-t border-slate-200">
                    <h3 class="text-base font-semibold text-slate-900 mb-2">Daftar Harga</h3>
                    <div class="space-y-2 text-sm">
                        @if($prices && $prices->get('HARIAN'))
                            <div class="flex justify-between">
                                <span class="text-slate-600">Harian:</span>
                                <span class="font-medium">Rp {{ number_format($prices->get('HARIAN')->harga_dasar, 0, ',', '.') }}</span>
                            </div>
                        @endif
                        @if($prices && $prices->get('MINGGUAN'))
                            <div class="flex justify-between">
                                <span class="text-slate-600">Mingguan:</span>
                                <span class="font-medium">Rp {{ number_format($prices->get('MINGGUAN')->harga_dasar, 0, ',', '.') }}</span>
                            </div>
                        @endif
                        @if($prices && $prices->get('BULANAN'))
                            <div class="flex justify-between">
                                <span class="text-slate-600">Bulanan:</span>
                                <span class="font-medium">Rp {{ number_format($prices->get('BULANAN')->harga_dasar, 0, ',', '.') }}</span>
                            </div>
                        @endif
                        @if($prices && $prices->get('TAHUNAN'))
                            <div class="flex justify-between">
                                <span class="text-slate-600">Tahunan:</span>
                                <span class="font-medium">Rp {{ number_format($prices->get('TAHUNAN')->harga_dasar, 0, ',', '.') }}</span>
                            </div>
                        @endif
                        @if($prices && $prices->first())
                            <div class="flex justify-between text-xs text-slate-500 pt-1 border-t">
                                <span>Tambahan/penghuni:</span>
                                <span>Rp {{ number_format($prices->first()->harga_tambahan_penghuni, 0, ',', '.') }}</span>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Booking Form -->
            <div class="md:col-span-2 bg-white border border-slate-200 rounded-lg p-4 shadow-sm">
                <h2 class="text-lg font-semibold text-slate-900 mb-3">Form Booking & Pembayaran</h2>

                <form action="{{ route('bookings.store') }}" method="POST" class="space-y-4" id="booking-form">
                    @csrf
                    <input type="hidden" name="id_rooms" value="{{ $room->id }}">

                    <!-- Booking Period -->
                    <div class="pb-3 border-b border-slate-200">
                        <h3 class="text-base font-semibold text-slate-800 mb-3">Periode Booking</h3>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-slate-800 mb-1">Tanggal Check-in</label>
                                <input type="date" name="check_in" id="check_in"
                                       value="{{ old('check_in', $today) }}"
                                       min="{{ $today }}"
                                       class="block w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                                @error('check_in')
                                <div class="mt-1 text-sm text-red-600">{{ $message }}</div>
                                @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-800 mb-1">Durasi</label>
                                <input type="number" min="1" name="durasi" id="durasi"
                                       value="{{ old('durasi', 1) }}"
                                       class="block w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                                @error('durasi')
                                <div class="mt-1 text-sm text-red-600">{{ $message }}</div>
                                @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-800 mb-1">Tipe Sewa</label>
                                <select name="tipe_sewa" id="tipe_sewa"
                                        class="block w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                                    <option value="">Pilih tipe sewa</option>
                                    @foreach($rentalTypes as $type)
                                        @if($prices && $prices->get($type->value))
                                            <option value="{{ $type->value }}" @selected(old('tipe_sewa') === $type->value)>
                                                {{ $type->value }}
                                            </option>
                                        @endif
                                    @endforeach
                                </select>
                                @error('tipe_sewa')
                                <div class="mt-1 text-sm text-red-600">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="mt-2">
                            <p class="text-sm text-slate-600">Tanggal Check-out (otomatis): <span id="checkout-display" class="font-medium text-slate-900">-</span></p>
                        </div>
                    </div>

                    <!-- Customer Information -->
                    <div class="pb-3 border-b border-slate-200">
                        <h3 class="text-base font-semibold text-slate-800 mb-3">Data Pelanggan</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-slate-800 mb-1">Nama Pelanggan</label>
                                <input type="text" name="nama_pelanggan" id="nama_pelanggan"
                                       value="{{ old('nama_pelanggan') }}"
                                       placeholder="Masukkan nama lengkap"
                                       class="block w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                                @error('nama_pelanggan')
                                <div class="mt-1 text-sm text-red-600">{{ $message }}</div>
                                @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-800 mb-1">Nomor HP</label>
                                <input type="text" name="no_hp" id="no_hp"
                                       value="{{ old('no_hp') }}"
                                       placeholder="Contoh: 081234567890"
                                       class="block w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                                @error('no_hp')
                                <div class="mt-1 text-sm text-red-600">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="mt-4">
                            <label class="block text-sm font-medium text-slate-800 mb-1">Jumlah Penghuni</label>
                            <input type="number" min="1" max="{{ $room->maksimal_penghuni }}" name="jumlah_penghuni" id="jumlah_penghuni"
                                   value="{{ old('jumlah_penghuni', 1) }}"
                                   class="block w-32 rounded-md border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                            <p class="mt-1 text-xs text-slate-500">Maksimal {{ $room->maksimal_penghuni }} orang</p>
                            @error('jumlah_penghuni')
                            <div class="mt-1 text-sm text-red-600">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Price Calculation -->
                    <div class="pb-3 border-b border-slate-200">
                        <h3 class="text-base font-semibold text-slate-800 mb-3">Rincian Harga</h3>
                        <div id="price-breakdown" class="space-y-2 text-sm">
                            <div class="flex justify-between text-slate-600">
                                <span>Harga dasar:</span>
                                <span id="base-price">-</span>
                            </div>
                            <div class="flex justify-between text-slate-600">
                                <span>Durasi:</span>
                                <span id="duration-display">-</span>
                            </div>
                            <div class="flex justify-between text-slate-600">
                                <span>Subtotal:</span>
                                <span id="subtotal">-</span>
                            </div>
                            <div class="flex justify-between text-slate-600" id="extra-cost-row" style="display: none;">
                                <span>Tambahan penghuni:</span>
                                <span id="extra-cost">-</span>
                            </div>
                            <div class="flex justify-between text-base font-semibold text-slate-900 pt-2 border-t">
                                <span>Total Harga:</span>
                                <span id="total-price">Rp 0</span>
                            </div>
                        </div>
                    </div>

                    <!-- Payment -->
                    <div>
                        <h3 class="text-base font-semibold text-slate-800 mb-3">Pembayaran</h3>
                        <div class="bg-amber-50 border border-amber-200 rounded-md px-3 py-2 mb-3">
                            <p class="text-sm text-amber-800">
                                <strong>Penting:</strong> Pembayaran harus lunas. Booking hanya akan dibuat jika pembayaran mencukupi total harga.
                            </p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-800 mb-1">Jumlah Bayar (Tunai)</label>
                            <input type="number" name="jumlah_bayar" id="jumlah_bayar" step="1000" min="0"
                                   value="{{ old('jumlah_bayar') }}"
                                   placeholder="Masukkan jumlah pembayaran"
                                   class="block w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                            @error('jumlah_bayar')
                            <div class="mt-1 text-sm text-red-600">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mt-2">
                            <p class="text-sm text-slate-600">Kembalian: <span id="change-display" class="font-medium text-slate-900">Rp 0</span></p>
                        </div>
                    </div>

                    <!-- Submit -->
                    <div class="pt-2">
                        <button type="submit"
                                class="rounded-md bg-emerald-600 px-4 py-2 text-base font-semibold text-white hover:bg-emerald-700">
                            Simpan Booking & Pembayaran
                        </button>
                        <a href="{{ route('bookings.create') }}" class="ml-3 text-base text-slate-600 hover:underline">
                            Kembali ke pilihan kamar
                        </a>
                    </div>
                </form>
            </div>
        </div>

        <!-- Booked Periods -->
        <div class="bg-white border border-slate-200 rounded-lg p-4 shadow-sm">
            <h2 class="text-lg font-semibold text-slate-900 mb-2">Periode yang Sudah Dibooking</h2>
            @if($bookedRanges->isEmpty())
                <p class="text-base text-slate-600">Belum ada booking untuk kamar ini.</p>
            @else
                <ul class="text-base text-slate-700 space-y-1">
                    @foreach($bookedRanges as $b)
                        <li>
                            {{ $b->tanggal_mulai->format('d/m/Y') }} - {{ $b->tanggal_selesai->format('d/m/Y') }}
                            ({{ $b->status->value ?? $b->status }})
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/id.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const checkInInput = document.getElementById('check_in');
            const durasiInput = document.getElementById('durasi');
            const tipeSewaSelect = document.getElementById('tipe_sewa');
            const jumlahPenghuniInput = document.getElementById('jumlah_penghuni');
            const jumlahBayarInput = document.getElementById('jumlah_bayar');
            const checkoutDisplay = document.getElementById('checkout-display');
            
            const prices = @json($prices ? $prices->map(fn($p) => [
                'harga_dasar' => (float) $p->harga_dasar,
                'harga_tambahan_penghuni' => (float) $p->harga_tambahan_penghuni,
            ])->toArray() : []);

            function formatDate(d) {
                const day = String(d.getDate()).padStart(2, '0');
                const month = String(d.getMonth() + 1).padStart(2, '0');
                const year = d.getFullYear();
                return `${day}/${month}/${year}`;
            }

            function formatRupiah(amount) {
                return 'Rp ' + Math.round(amount).toLocaleString('id-ID');
            }

            function computeCheckout() {
                const checkInVal = checkInInput.value;
                const durasiVal = parseInt(durasiInput.value, 10);
                const tipe = tipeSewaSelect.value;

                if (!checkInVal || !durasiVal || durasiVal < 1 || !tipe) {
                    checkoutDisplay.textContent = '-';
                    return null;
                }

                const d = new Date(checkInVal + 'T00:00:00');
                if (Number.isNaN(d.getTime())) {
                    checkoutDisplay.textContent = '-';
                    return null;
                }

                let checkout = new Date(d.getTime());

                if (tipe === 'HARIAN') {
                    checkout.setDate(checkout.getDate() + (durasiVal - 1));
                } else if (tipe === 'MINGGUAN') {
                    checkout.setDate(checkout.getDate() + durasiVal * 7 - 1);
                } else if (tipe === 'BULANAN') {
                    checkout.setMonth(checkout.getMonth() + durasiVal);
                    checkout.setDate(checkout.getDate() - 1);
                } else if (tipe === 'TAHUNAN') {
                    checkout.setFullYear(checkout.getFullYear() + durasiVal);
                    checkout.setDate(checkout.getDate() - 1);
                }

                checkoutDisplay.textContent = formatDate(checkout);
                return checkout;
            }

            function calculatePrice() {
                const tipe = tipeSewaSelect.value;
                const durasi = parseInt(durasiInput.value, 10);
                const jumlahPenghuni = parseInt(jumlahPenghuniInput.value, 10);

                if (!tipe || !durasi || durasi < 1 || !jumlahPenghuni || jumlahPenghuni < 1) {
                    document.getElementById('base-price').textContent = '-';
                    document.getElementById('duration-display').textContent = '-';
                    document.getElementById('subtotal').textContent = '-';
                    document.getElementById('extra-cost-row').style.display = 'none';
                    document.getElementById('total-price').textContent = 'Rp 0';
                    return 0;
                }

                const priceData = prices[tipe];
                if (!priceData) {
                    document.getElementById('total-price').textContent = 'Rp 0';
                    return 0;
                }

                const hargaDasar = priceData.harga_dasar;
                const tambahanPerPenghuni = priceData.harga_tambahan_penghuni;

                const baseCost = hargaDasar * durasi;
                const extraCost = jumlahPenghuni > 1 ? (jumlahPenghuni - 1) * tambahanPerPenghuni * durasi : 0;
                const total = baseCost + extraCost;

                const durasiLabel = tipe === 'HARIAN' ? durasi + ' Hari' :
                                   tipe === 'MINGGUAN' ? durasi + ' Minggu' :
                                   tipe === 'BULANAN' ? durasi + ' Bulan' :
                                   durasi + ' Tahun';

                document.getElementById('base-price').textContent = formatRupiah(hargaDasar);
                document.getElementById('duration-display').textContent = durasiLabel;
                document.getElementById('subtotal').textContent = formatRupiah(baseCost);
                
                if (extraCost > 0) {
                    document.getElementById('extra-cost-row').style.display = 'flex';
                    document.getElementById('extra-cost').textContent = formatRupiah(extraCost);
                } else {
                    document.getElementById('extra-cost-row').style.display = 'none';
                }

                document.getElementById('total-price').textContent = formatRupiah(total);
                
                return total;
            }

            function calculateChange() {
                const total = calculatePrice();
                const bayar = parseFloat(jumlahBayarInput.value) || 0;
                const kembalian = bayar - total;
                
                if (kembalian >= 0) {
                    document.getElementById('change-display').textContent = formatRupiah(kembalian);
                    document.getElementById('change-display').classList.remove('text-red-600');
                    document.getElementById('change-display').classList.add('text-slate-900');
                } else {
                    document.getElementById('change-display').textContent = formatRupiah(kembalian) + ' (Kurang)';
                    document.getElementById('change-display').classList.remove('text-slate-900');
                    document.getElementById('change-display').classList.add('text-red-600');
                }
            }

            ['change', 'input'].forEach(evt => {
                checkInInput.addEventListener(evt, () => {
                    computeCheckout();
                    calculatePrice();
                    calculateChange();
                });
                durasiInput.addEventListener(evt, () => {
                    computeCheckout();
                    calculatePrice();
                    calculateChange();
                });
                jumlahPenghuniInput.addEventListener(evt, () => {
                    calculatePrice();
                    calculateChange();
                });
                jumlahBayarInput.addEventListener(evt, calculateChange);
            });
            
            tipeSewaSelect.addEventListener('change', () => {
                computeCheckout();
                calculatePrice();
                calculateChange();
            });

            computeCheckout();
            calculatePrice();
            calculateChange();

            // Flatpickr for date blocking
            const disabledDates = @json($disabledDates);
            flatpickr('#check_in', {
                dateFormat: 'Y-m-d',
                minDate: '{{ $today }}',
                disable: disabledDates,
                locale: 'id',
                onChange: function() {
                    computeCheckout();
                    calculatePrice();
                    calculateChange();
                }
            });
        });
    </script>
@endpush
@endsection
