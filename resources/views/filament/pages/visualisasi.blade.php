<x-filament-panels::page>
    <style>
        /* Pastikan elemen x-cloak tidak berkedip sebelum Alpine init */
        [x-cloak] {
            display: none !important;
        }

        /* Fix Tombol Close InfoWindow Google Maps yang hilang akibat reset CSS Tailwind */
        .gm-style-iw button[title="Close"] {
            opacity: 1 !important;
            background: none !important;
        }
        .gm-style-iw button[title="Close"] img,
        .gm-style-iw button[title="Close"] svg {
            display: block !important;
            width: 15px !important;
            height: 15px !important;
            fill: #333 !important;
        }
        .gm-ui-hover-effect span {
            background-color: #333 !important;
        }
    </style>

    
<div x-data="{ tab: 'komisariat' }"
    x-init="$watch('tab', value => document.dispatchEvent(new CustomEvent('vis:tab', { detail: value })))"
    class="space-y-6">

    {{-- JUDUL --}}
    <div>
        <h2 class="text-lg font-bold text-gray-900 dark:text-white">
            Visualisasi Data Keanggotaan
        </h2>
    </div>

    {{-- MODE TAMPILAN --}}
    <div>
        <label class="block text-sm font-medium text-gray-500 dark:text-gray-400 mb-3">
            MODE TAMPILAN
        </label>

        <div class="grid grid-cols-2 gap-3">

            {{-- TAB KOMISARIAT --}}
            <button type="button"
                x-on:click="tab = 'komisariat'"
                x-bind:class="tab === 'komisariat'
                    ? 'bg-emerald-600 text-white shadow-sm'
                    : 'bg-white dark:bg-zinc-900 text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-zinc-800'"
                class="min-h-[80px] rounded-xl flex flex-col items-center justify-center gap-2 transition-all duration-200">

                <x-filament::icon
                    icon="heroicon-o-map-pin"
                    class="w-5 h-5" />

                <span class="text-sm font-semibold">
                    Tampilkan Komisariat
                </span>
            </button>

            {{-- TAB ANGGOTA --}}
            <button type="button"
                x-on:click="tab = 'anggota'"
                x-bind:class="tab === 'anggota'
                    ? 'bg-emerald-600 text-white shadow-sm'
                    : 'bg-white dark:bg-zinc-900 text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-zinc-800'"
                class="min-h-[80px] rounded-xl flex flex-col items-center justify-center gap-2 transition-all duration-200">

                <x-filament::icon
                    icon="heroicon-o-users"
                    class="w-5 h-5" />

                <span class="text-sm font-semibold">
                    Tampilkan Anggota
                </span>
            </button>

        </div>
    </div>

    {{-- PANEL PENCARIAN DAN FILTER --}}
    <div x-show="tab === 'anggota'" x-cloak
        class="border-t border-gray-200 dark:border-zinc-700 pt-6">

        <h3 class="text-base font-bold text-gray-900 dark:text-white mb-5">
            PENCARIAN DAN FILTER DATA
        </h3>

        {{-- PENCARIAN NAMA --}}
        <div class="mb-6">
            <label for="filter-nama"
                class="block text-sm font-medium text-gray-600 dark:text-gray-400 mb-2">
                Pencarian Anggota
            </label>

            <div class="relative">
                <x-filament::icon
                    icon="heroicon-o-magnifying-glass"
                    class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400 pointer-events-none" />

                <input type="search"
                    id="filter-nama"
                    placeholder="Masukkan nama anggota..."
                    autocomplete="off"
                    class="block w-full rounded-lg border-0 py-3 pl-10 pr-3 text-sm
                    bg-white dark:bg-zinc-900
                    text-gray-900 dark:text-white
                    ring-1 ring-gray-300 dark:ring-zinc-700
                    focus:ring-2 focus:ring-emerald-600">
            </div>
        </div>

        {{-- GRID FILTER --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-5">

            {{-- KOMISARIAT --}}
            <div>
                <label for="filter-komisariat"
                    class="block text-sm font-medium text-gray-600 dark:text-gray-400 mb-2">
                    Komisariat
                </label>

                <select id="filter-komisariat"
                    class="w-full rounded-lg border-0 py-2.5 px-3 text-sm
                    bg-white dark:bg-zinc-900
                    text-gray-700 dark:text-white
                    ring-1 ring-gray-300 dark:ring-zinc-700
                    focus:ring-2 focus:ring-emerald-600">
                    <option value="">Semua Komisariat</option>

                    @foreach ($this->komisariatOptions as $id => $nama)
                        <option value="{{ $id }}">{{ $nama }}</option>
                    @endforeach
                </select>
            </div>

            {{-- JURUSAN --}}
            <div>
                <label for="filter-jurusan"
                    class="block text-sm font-medium text-gray-600 dark:text-gray-400 mb-2">
                    Jurusan
                </label>

                <select id="filter-jurusan"
                    class="w-full rounded-lg border-0 py-2.5 px-3 text-sm
                    bg-white dark:bg-zinc-900
                    text-gray-700 dark:text-white
                    ring-1 ring-gray-300 dark:ring-zinc-700
                    focus:ring-2 focus:ring-emerald-600">
                    <option value="">Semua Jurusan</option>

                    @foreach ($this->jurusanOptions as $id => $nama)
                        <option value="{{ $id }}">{{ $nama }}</option>
                    @endforeach
                </select>
            </div>

            {{-- TAHUN MASUK HMI --}}
            <div>
                <label for="filter-angkatan"
                    class="block text-sm font-medium text-gray-600 dark:text-gray-400 mb-2">
                    Tahun Masuk HMI
                </label>

                <select id="filter-angkatan"
                    class="w-full rounded-lg border-0 py-2.5 px-3 text-sm
                    bg-white dark:bg-zinc-900
                    text-gray-700 dark:text-white
                    ring-1 ring-gray-300 dark:ring-zinc-700
                    focus:ring-2 focus:ring-emerald-600">
                    <option value="">Semua Angkatan</option>

                    @foreach ($this->angkatanOptions as $tahun)
                        <option value="{{ $tahun }}">{{ $tahun }}</option>
                    @endforeach
                </select>
            </div>

            {{-- JENIS KELAMIN --}}
            <div>
                <label for="filter-kelamin"
                    class="block text-sm font-medium text-gray-600 dark:text-gray-400 mb-2">
                    Jenis Kelamin
                </label>

                <select id="filter-kelamin"
                    class="w-full rounded-lg border-0 py-2.5 px-3 text-sm
                    bg-white dark:bg-zinc-900
                    text-gray-700 dark:text-white
                    ring-1 ring-gray-300 dark:ring-zinc-700
                    focus:ring-2 focus:ring-emerald-600">
                    <option value="">Semua</option>

                    @foreach ($this->kelaminOptions as $kelamin)
                        <option value="{{ $kelamin }}">{{ $kelamin }}</option>
                    @endforeach
                </select>
            </div>

        </div>

        {{-- COUNTER DAN RESET --}}
        <div class="flex items-center justify-between gap-4 mt-7">
            <div class="text-sm text-gray-500 dark:text-gray-400">
                Menampilkan
                <span id="marker-count" class="font-semibold text-gray-800 dark:text-white">0</span>
                data
            </div>

            <button type="button"
                id="btn-reset-filter"
                class="text-sm font-semibold text-emerald-700 dark:text-emerald-400 hover:text-emerald-800 hover:underline">
                Reset Filter
            </button>
        </div>

    </div>

    {{-- COUNTER KOMISARIAT --}}
    <div x-show="tab === 'komisariat'"
        class="text-sm text-gray-500 dark:text-gray-400">
        Menampilkan
        <span id="komisariat-count" class="font-semibold text-gray-800 dark:text-white">0</span>
        data
    </div>

</div>


    {{-- MAP --}}
    <div class="w-full mt-4 bg-white rounded-xl shadow-sm ring-1 ring-gray-950/5 overflow-hidden">
        <div id="map-container" class="w-full h-[500px] z-0"></div>
    </div>

    {{-- CARD KOMISARIAT (muncul saat marker komisariat diklik) --}}
    <div id="komisariat-panel" class="hidden mt-6 transition-all duration-500 ease-in-out">
        <h3 class="text-lg font-bold mb-4 flex items-center gap-2 dark:text-white text-zinc-800">
            <span class="w-1 h-6 bg-emerald-500 rounded-full"></span>
            Informasi Komisariat
        </h3>
        <div class="dark:bg-zinc-900 rounded-xl shadow-sm ring-1 ring-gray-200 dark:ring-zinc-700 p-6 md:p-8">
            <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-6">
                <div class="space-y-2">
                    <h2 id="kom-nama" class="text-2xl font-bold dark:text-white text-gray-900"></h2>
                    <div id="kom-extra" class="space-y-1 text-sm text-gray-500 dark:text-gray-400"></div>
                </div>
            </div>
        </div>
    </div>

    {{-- DETAIL ANGGOTA (muncul saat marker anggota diklik) --}}
    <div id="detail-panel" class="hidden mt-6 transition-all duration-500 ease-in-out">
        <h3 class="text-lg font-bold mb-4 flex items-center gap-2 dark:text-white text-zinc-800">
            <span class="w-1 h-6 bg-emerald-500 rounded-full"></span>
            Detail Informasi Anggota
        </h3>
        <div class="dark:bg-zinc-900 rounded-xl shadow-sm ring-1 ring-gray-200 dark:ring-zinc-700 overflow-hidden">
            <div class="p-6 md:p-8 grid grid-cols-1 md:grid-cols-12 gap-8">

                <div class="md:col-span-4 flex flex-col items-center text-center border-b md:border-b-0 md:border-r border-gray-100 dark:border-zinc-700 pb-6 md:pb-0 md:pr-6">
                    <div class="relative mb-4">
                        <img id="detail-foto" src="" alt="Foto Anggota"
                            class="w-40 h-40 object-cover shadow-lg rounded-xl">
                    </div>
                    <h2 id="detail-nama" class="text-2xl font-bold dark:text-white text-gray-950 tracking-tight"></h2>
                    <span id="detail-jurusan"
                        class="mt-2 inline-flex items-center rounded-md bg-emerald-50 px-2 py-1 text-xs font-medium text-emerald-700 ring-1 ring-inset ring-emerald-600/20"></span>
                    <span id="detail-komisariat"
                        class="mt-1 inline-flex items-center rounded-md bg-gray-50 dark:bg-zinc-800 px-2 py-1 text-xs font-medium text-gray-600 dark:text-gray-300 ring-1 ring-inset ring-gray-500/10"></span>
                </div>

                <div class="md:col-span-8 space-y-6">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-5">
                        <div>
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Kelamin</dt>
                            <dd id="detail-kelamin" class="mt-1 text-sm font-semibold dark:text-white text-gray-950"></dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Angkatan / Masuk Kuliah</dt>
                            <dd id="detail-angkatan" class="mt-1 text-sm font-semibold dark:text-white text-gray-950"></dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Tempat, Tanggal Lahir</dt>
                            <dd id="detail-ttl" class="mt-1 text-sm font-semibold dark:text-white text-gray-950"></dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Tahun LK 1</dt>
                            <dd id="detail-lk1" class="mt-1 text-sm font-semibold dark:text-white text-gray-950"></dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Tahun LK 2</dt>
                            <dd id="tahun_lk2" class="mt-1 text-sm font-semibold dark:text-white text-gray-950"></dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Cabang LK 2</dt>
                            <dd id="cabang_lk2" class="mt-1 text-sm font-semibold dark:text-white text-gray-950"></dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Tahun LK 3</dt>
                            <dd id="tahun_lk3" class="mt-1 text-sm font-semibold dark:text-white text-gray-950"></dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Cabang LK 3</dt>
                            <dd id="badko_lk3" class="mt-1 text-sm font-semibold dark:text-white text-gray-950"></dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Tahun LKK</dt>
                            <dd id="tahun_lkk" class="mt-1 text-sm font-semibold dark:text-white text-gray-950"></dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Cabang LKK</dt>
                            <dd id="cabang_lkk" class="mt-1 text-sm font-semibold dark:text-white text-gray-950"></dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Prestasi</dt>
                            <dd id="prestasi" class="mt-1 text-sm font-semibold dark:text-white text-gray-950"></dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Nomor WhatsApp</dt>
                            <dd id="detail-wa" class="mt-1 text-sm font-semibold dark:text-white text-gray-950 font-mono"></dd>
                        </div>
                        <div class="sm:col-span-2">
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Alamat Domisili</dt>
                            <dd id="detail-alamat" class="mt-1 text-sm font-semibold dark:text-white text-gray-950"></dd>
                        </div>
                        <div class="sm:col-span-2">
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Titik Koordinat</dt>
                            <dd id="detail-latlng"
                                class="mt-1 text-xs font-mono text-gray-500 bg-gray-50 dark:bg-zinc-800 p-2 rounded border border-gray-200 dark:border-zinc-600 inline-block"></dd>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

</x-filament-panels::page>

{{-- Google Maps Script --}}
@once('google-maps-script')
    <script>
        function initAllMaps() {
            window.dispatchEvent(new CustomEvent('google-maps-loaded'));
        }
    </script>
    <script src="https://maps.googleapis.com/maps/api/js?key={{ env('GOOGLE_MAPS_API_KEY') }}&callback=initAllMaps&v=weekly"
        async defer></script>
@endonce

<script>
document.addEventListener('DOMContentLoaded', () => {

    // ── DATA ──────────────────────────────────────────────────────────────────
    const rawDataAnggota    = @json($anggotaJson);
    const rawDataKomisariat = @json($komisariatJson);

    // ── STATE ─────────────────────────────────────────────────────────────────
    let map;
    let activeMarkers = [];
    let currentMode   = 'komisariat'; // 'komisariat' | 'anggota'
    let sharedInfoWindow = null;

    // ── ELEMENTS ──────────────────────────────────────────────────────────────
    const elFilterKomisariat = document.getElementById('filter-komisariat');
    const elSelectJurusan    = document.getElementById('filter-jurusan');
    const elFilterAngkatan   = document.getElementById('filter-angkatan');
    const elFilterKelamin    = document.getElementById('filter-kelamin');
    const elFilterNama       = document.getElementById('filter-nama');
    const elBtnReset         = document.getElementById('btn-reset-filter');
    const elCounter          = document.getElementById('marker-count');
    const elKomisariatPanel  = document.getElementById('komisariat-panel');
    const elDetailPanel      = document.getElementById('detail-panel');

    // ── MAP INIT ──────────────────────────────────────────────────────────────
    function initializeMap() {
        const mapEl = document.getElementById('map-container');
        if (!mapEl) return;

        if (typeof google === 'undefined' || typeof google.maps === 'undefined') {
            window.addEventListener('google-maps-loaded', initializeMap, { once: true });
            return;
        }

        map = new google.maps.Map(mapEl, {
            zoom: 12,
            center: { lat: -0.026330, lng: 109.342503 },
            streetViewControl: false,
            mapTypeControl: false,
            fullscreenControl: true,
            styles: [{ featureType: 'poi', elementType: 'labels', stylers: [{ visibility: 'off' }] }]
        });

        sharedInfoWindow = new google.maps.InfoWindow();

        renderKomisariatMarkers();
    }

    // ── UTILS ─────────────────────────────────────────────────────────────────
    function clearMap() {
        activeMarkers.forEach(m => m.setMap(null));
        activeMarkers = [];
    }

    function infoWindowContent(nama, lat = null, lng = null, alamat = null) {
        let html = `<div style="padding:4px 6px;font-family:sans-serif;color:#111;font-size:13px;max-width:250px;">`;
        html += `<div style="font-weight:600;margin-bottom:2px;">${nama}</div>`;
        if (alamat) {
            html += `<div style="font-size:11px;color:#555;margin-bottom:4px;line-height:1.3;">📍 ${alamat}</div>`;
        }
        if (lat !== null && lng !== null) {
            html += `<div style="font-size:10px;color:#888;font-family:monospace;margin-top:2px;">Lat: ${lat}<br>Lng: ${lng}</div>`;
        }
        html += `</div>`;
        return html;
    }

    function scrollTo(el) {
        setTimeout(() => el.scrollIntoView({ behavior: 'smooth', block: 'start' }), 120);
    }

    // ── RENDER: KOMISARIAT ────────────────────────────────────────────────────
    function renderKomisariatMarkers() {
        clearMap();

        rawDataKomisariat.forEach(item => {
            const lat = parseFloat(item.latitude);
            const lng = parseFloat(item.longitude);
            if (isNaN(lat) || isNaN(lng)) return;

            const marker = new google.maps.Marker({
                position: { lat, lng },
                map,
                title: item.nama,
                icon: 'http://maps.google.com/mapfiles/ms/icons/red-dot.png'
            });

            marker.addListener('click', () => {
                sharedInfoWindow.setContent(infoWindowContent(item.nama, item.latitude, item.longitude, item.alamat));
                sharedInfoWindow.open(map, marker);
                showKomisariatPanel(item);
            });

            activeMarkers.push(marker);
        });

        document.getElementById('komisariat-count').innerText = activeMarkers.length;
    }

    // ── FILTER ANGGOTA (nama + 4 select) ──────────────────────────────────────
    function applyFilters() {
        const q      = elFilterNama.value.trim().toLowerCase();
        const komId  = elFilterKomisariat.value;
        const jurId  = elSelectJurusan.value;
        const thnId  = elFilterAngkatan.value;
        const kelId  = elFilterKelamin.value;

        return rawDataAnggota.filter(a =>
            (q === '' || (a.nama || '').toLowerCase().includes(q)) &&
            (komId === '' || a.komisariat_id == komId) &&
            (jurId === '' || a.jurusan_id == jurId) &&
            (thnId === '' || String(a.tahun_masuk_kuliah ?? '') === thnId) &&
            (kelId === '' || (a.kelamin || '').toLowerCase().trim() === kelId.toLowerCase().trim())
        );
    }

    // ── RENDER: ANGGOTA ───────────────────────────────────────────────────────
    function renderAnggotaMarkers() {
        clearMap();

        const filtered = applyFilters();

        filtered.forEach(item => {
            const lat = parseFloat(item.latitude);
            const lng = parseFloat(item.longitude);
            if (isNaN(lat) || isNaN(lng)) return;

            // Warna marker berdasarkan gender
            const isLakiLaki = ['laki-laki', 'l', 'male', 'pria']
                .includes((item.kelamin || '').toLowerCase().trim());
            const iconUrl = isLakiLaki
                ? 'http://maps.google.com/mapfiles/ms/icons/blue-dot.png'  // Biru  = laki-laki
                : 'http://maps.google.com/mapfiles/ms/icons/pink-dot.png'; // Pink  = perempuan

            const marker = new google.maps.Marker({
                position: { lat, lng },
                map,
                title: item.nama,
                icon: iconUrl
            });

            marker.addListener('click', () => {
                sharedInfoWindow.setContent(infoWindowContent(item.nama, item.latitude, item.longitude, item.alamat));
                sharedInfoWindow.open(map, marker);
                showDetailPanel(item);
            });

            activeMarkers.push(marker);
        });

        elCounter.innerText = activeMarkers.length;
    }

    // ── PANEL: KOMISARIAT ─────────────────────────────────────────────────────
    function showKomisariatPanel(data) {
        document.getElementById('kom-nama').textContent = data.nama;

        const extras = [];
        if (data.alamat)  extras.push(`<div>📍 ${data.alamat}</div>`);
        if (data.ketua)   extras.push(`<div>👤 Ketua: ${data.ketua}</div>`);
        if (data.no_telp) extras.push(`<div>📞 ${data.no_telp}</div>`);
        document.getElementById('kom-extra').innerHTML = extras.join('');

        elDetailPanel.classList.add('hidden');
        elKomisariatPanel.classList.remove('hidden');
        scrollTo(elKomisariatPanel);
    }

    // ── PANEL: DETAIL ANGGOTA ─────────────────────────────────────────────────
    function showDetailPanel(data) {
        document.getElementById('detail-foto').src              = data.foto_url || '';
        document.getElementById('detail-nama').textContent      = data.nama;
        document.getElementById('detail-kelamin').textContent   = data.kelamin;
        document.getElementById('detail-jurusan').textContent   = data.jurusan_nama;
        document.getElementById('detail-komisariat').textContent= data.komisariat_nama;
        document.getElementById('detail-angkatan').textContent  = data.tahun_masuk_kuliah || '-';
        document.getElementById('detail-ttl').textContent       = `${data.tempat_lahir || ''}, ${data.tanggal_lahir || '-'}`;
        document.getElementById('detail-alamat').textContent    = data.alamat || '-';
        document.getElementById('detail-lk1').textContent       = data.tahun_lk1 || '-';
        document.getElementById('detail-wa').textContent        = data.no_wa || '-';
        document.getElementById('tahun_lk2').textContent        = data.tahun_lk2 || '-';
        document.getElementById('cabang_lk2').textContent       = data.cabang_lk2 || '-';
        document.getElementById('tahun_lk3').textContent        = data.tahun_lk3 || '-';
        document.getElementById('badko_lk3').textContent        = data.badko_lk3 || '-';
        document.getElementById('tahun_lkk').textContent        = data.tahun_lkk || '-';
        document.getElementById('cabang_lkk').textContent       = data.cabang_lkk || '-';
        document.getElementById('prestasi').textContent         = data.prestasi || '-';
        document.getElementById('detail-latlng').textContent    = `${data.latitude}, ${data.longitude}`;

        elDetailPanel.classList.remove('hidden');
        scrollTo(elDetailPanel);
    }

    // ── TAB SWITCH (dipanggil dari event Alpine 'vis:tab') ────────────────────
    function setTab(tab) {
        currentMode = (tab === 'anggota') ? 'anggota' : 'komisariat';

        elKomisariatPanel.classList.add('hidden');
        elDetailPanel.classList.add('hidden');
        if (sharedInfoWindow) sharedInfoWindow.close();

        if (currentMode === 'anggota') {
            renderAnggotaMarkers();
        } else {
            renderKomisariatMarkers();
        }

        document.getElementById('map-container').scrollIntoView({ behavior: 'smooth', block: 'start' });
    }

    // ── EVENT LISTENERS ───────────────────────────────────────────────────────
    document.addEventListener('vis:tab', e => setTab(e.detail));

    function onFilterChanged() {
        if (currentMode !== 'anggota') return;
        elDetailPanel.classList.add('hidden');
        renderAnggotaMarkers();
    }

    [elFilterKomisariat, elSelectJurusan, elFilterAngkatan, elFilterKelamin].forEach(sel => {
        sel.addEventListener('change', onFilterChanged);
    });

    // Pencarian nama: real-time saat mengetik
    elFilterNama.addEventListener('input', onFilterChanged);

    // Reset: kembalikan semua filter (search + 4 select) ke default
    elBtnReset.addEventListener('click', () => {
        elFilterNama.value = '';
        elFilterKomisariat.value = '';
        elSelectJurusan.value = '';
        elFilterAngkatan.value = '';
        elFilterKelamin.value = '';
        onFilterChanged();
    });

    // ── BOOT ──────────────────────────────────────────────────────────────────
    initializeMap();
});
</script>