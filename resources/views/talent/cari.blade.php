@extends('talent.layout')

@section('title', 'Cari Proyek')
@section('surface_class', 'app-surface--bare')

@section('content')
@php
    $total = $projects->count() + $featuredProjects->count();
    $activeCategory = $filters['category'] ?? 'Semua';
    $activeWorkType = $filters['work_type'] ?? 'Semua';
    $hasFilter = collect($filters)->filter(fn ($v) => filled($v) && $v !== 'Semua')->isNotEmpty() || $salary['active'];

    // Format ringkas rupiah: 500000 → "Rp500rb", 1500000 → "Rp1,5jt"
    $rp = function (int $v): string {
        if ($v >= 1_000_000) {
            return 'Rp' . rtrim(rtrim(number_format($v / 1_000_000, 1, ',', ''), '0'), ',') . 'jt';
        }
        return $v >= 1_000 ? 'Rp' . number_format($v / 1_000, 0, ',', '') . 'rb' : 'Rp' . $v;
    };
    $salaryPresets = collect([
        [0, 500_000, 'Di bawah ' . $rp(500_000)],
        [500_000, 1_000_000, $rp(500_000) . ' – ' . $rp(1_000_000)],
        [1_000_000, 2_000_000, $rp(1_000_000) . ' – ' . $rp(2_000_000)],
        [2_000_000, $salary['bound'], 'Di atas ' . $rp(2_000_000)],
    ])->filter(fn ($p) => $p[0] < $salary['bound'])->values();
@endphp

<form method="GET" action="{{ route('talent.cari') }}" class="finder" id="finderForm">
    <!-- Sidebar Filter -->
    <aside class="finder-filter" aria-label="Filter proyek">
        <div class="finder-filter__head">
            <h2>Filter</h2>
            @if($hasFilter)
                <a href="{{ route('talent.cari') }}" class="finder-reset">Reset</a>
            @endif
        </div>

        <div class="finder-group">
            <label class="finder-label" for="fCategory">Kategori</label>
            <div class="finder-select">
                <select name="category" id="fCategory" onchange="this.form.submit()">
                    <option value="Semua">Semua Kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat }}" {{ $activeCategory === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                    @endforeach
                </select>
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
            </div>
        </div>

        <div class="finder-group">
            <span class="finder-label">Tipe Kerja</span>
            <div class="finder-box finder-checks">
                @foreach(['Semua' => 'Semua', 'Remote' => 'Remote', 'Onsite' => 'Onsite', 'Hybrid' => 'Hybrid'] as $val => $label)
                    <label class="finder-check">
                        <input type="radio" name="work_type" value="{{ $val }}" {{ $activeWorkType === $val ? 'checked' : '' }} onchange="this.form.submit()">
                        <span class="finder-check__box" aria-hidden="true"></span>
                        {{ $label }}
                    </label>
                @endforeach
            </div>
        </div>

        <div class="finder-group">
            <label class="finder-label" for="fLocation">Lokasi</label>
            <div class="finder-input">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
                <input type="text" name="location" id="fLocation" value="{{ $filters['location'] ?? '' }}" placeholder="Contoh: Bandung">
            </div>
        </div>

        <div class="finder-group">
            <span class="finder-label">Kompensasi</span>
            <div class="finder-box salary" data-salary data-bound="{{ $salary['bound'] }}">
                <div class="finder-checks salary-presets">
                    @foreach($salaryPresets as [$pMin, $pMax, $pLabel])
                        <label class="finder-check">
                            <input type="checkbox" class="js-salary-preset" data-min="{{ $pMin }}" data-max="{{ min($pMax, $salary['bound']) }}"
                                {{ $salary['active'] && $salary['min'] === $pMin && $salary['max'] === min($pMax, $salary['bound']) ? 'checked' : '' }}>
                            <span class="finder-check__box" aria-hidden="true"></span>
                            {{ $pLabel }}
                        </label>
                    @endforeach
                </div>

                <div class="salary-range" style="--lo: {{ $salary['min'] / $salary['bound'] * 100 }}%; --hi: {{ $salary['max'] / $salary['bound'] * 100 }}%;">
                    <div class="salary-track" aria-hidden="true"><span class="salary-fill"></span></div>
                    <input type="range" name="salary_min" class="salary-thumb js-salary-min" min="0" max="{{ $salary['bound'] }}" step="{{ $salary['step'] }}" value="{{ $salary['min'] }}" aria-label="Kompensasi minimum">
                    <input type="range" name="salary_max" class="salary-thumb js-salary-max" min="0" max="{{ $salary['bound'] }}" step="{{ $salary['step'] }}" value="{{ $salary['max'] }}" aria-label="Kompensasi maksimum">
                    <output class="salary-bubble js-salary-bubble-min" style="left: var(--lo)">{{ $rp($salary['min']) }}</output>
                    <output class="salary-bubble js-salary-bubble-max" style="left: var(--hi)">{{ $rp($salary['max']) }}</output>
                </div>

                <div class="salary-scale">
                    <span>Rp0</span>
                    <span>{{ $rp($salary['bound']) }}</span>
                </div>
            </div>
            <p class="salary-note">Proyek dengan kompensasi "sesuai kesepakatan" tidak ikut saat rentang dipersempit.</p>
        </div>

        <button type="submit" class="btn btn-primary finder-apply">Terapkan Filter</button>

        <div class="finder-stat">
            <strong>{{ $total }}</strong>
            <span>proyek aktif ditemukan</span>
        </div>
    </aside>

    <!-- Main Column -->
    <section class="finder-main">
        <div class="finder-hero">
            <div class="finder-hero__text">
                <h1>Temukan proyek impianmu di sini</h1>
                <p>Bergabung di TANDANG: tempat talenta muda menemukan proyek nyata dari UMKM dan mitra terverifikasi, sekaligus membangun portofolio dan reputasi.</p>
            </div>
            <div class="finder-hero__sparkles" aria-hidden="true">
                <span style="--x:18%;--y:22%;--s:14px"></span>
                <span style="--x:42%;--y:12%;--s:10px"></span>
                <span style="--x:60%;--y:30%;--s:12px"></span>
                <span style="--x:34%;--y:48%;--s:16px"></span>
                <span style="--x:56%;--y:62%;--s:12px"></span>
                <span style="--x:20%;--y:76%;--s:18px"></span>
                <span style="--x:76%;--y:78%;--s:10px"></span>
                <span style="--x:84%;--y:18%;--s:8px"></span>
            </div>
        </div>

        <div class="finder-search">
            <div class="finder-search__field">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                <input type="text" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Cari judul proyek, penyedia, atau kata kunci..." aria-label="Cari proyek">
                <button type="submit" class="btn btn-primary">Cari</button>
            </div>
            <a href="{{ route('talent.cari') }}" class="finder-search__reset" title="Reset pencarian" aria-label="Reset pencarian">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 12a9 9 0 1 0 3-6.7L3 8"/><path d="M3 3v5h5"/><path d="M12 7v5l3 2"/></svg>
            </a>
        </div>

        {{-- Featured Sponsored Project: carousel lebar penuh (maks. 5) di atas hasil, hanya proyek yang relevan dengan filter. --}}
        @include('partials.sponsored-carousel', ['projects' => $featuredProjects, 'applyStatuses' => $applyStatuses])

        @if($projects->count() > 0)
            <div class="project-grid finder-grid">
                @foreach($projects as $p)
                    @include('talent.partials.project-card', ['applyStatus' => $applyStatuses[$p->id] ?? null])
                @endforeach
            </div>
        @elseif($featuredProjects->isEmpty())
            <div class="empty-state">
                <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/><path d="M8 11h6"/></svg>
                <h3>Belum ada proyek yang cocok</h3>
                <p>Coba ubah kata kunci atau longgarkan filter pencarianmu.</p>
            </div>
        @endif
    </section>
</form>

<!-- Project Detail & Apply Modal -->
@include('talent.partials.project-modal')

@include('talent.partials.promo-tracking')
@endsection

@push('scripts')
<script>
// Kunci posisi filter: titik sticky = posisi awal filter, jadi filter tidak bergeser saat daftar proyek di-scroll.
(function () {
    const form = document.getElementById('finderForm');
    if (!form) return;
    const setTop = () => {
        const top = Math.round(form.getBoundingClientRect().top + window.scrollY);
        form.style.setProperty('--finder-top', top + 'px');
    };
    setTop();
    window.addEventListener('resize', setTop);
    window.addEventListener('load', setTop);
})();
(function () {
    const box = document.querySelector('[data-salary]');
    if (!box) return;
    const form = document.getElementById('finderForm');
    const range = box.querySelector('.salary-range');
    const lo = box.querySelector('.js-salary-min');
    const hi = box.querySelector('.js-salary-max');
    const bubbleLo = box.querySelector('.js-salary-bubble-min');
    const bubbleHi = box.querySelector('.js-salary-bubble-max');
    const presets = [...box.querySelectorAll('.js-salary-preset')];
    const bound = Number(box.dataset.bound);

    const rp = v => v >= 1e6
        ? 'Rp' + String(+(v / 1e6).toFixed(1)).replace('.', ',') + 'jt'
        : (v >= 1e3 ? 'Rp' + Math.round(v / 1e3) + 'rb' : 'Rp' + v);

    function paint() {
        const a = Number(lo.value), b = Number(hi.value);
        range.style.setProperty('--lo', (a / bound * 100) + '%');
        range.style.setProperty('--hi', (b / bound * 100) + '%');
        bubbleLo.textContent = rp(a);
        bubbleHi.textContent = rp(b);
        // Label digabung bila kedua titik berdekatan agar tidak bertumpuk.
        const close = (b - a) / bound < 0.22;
        range.classList.toggle('is-close', close);
        bubbleHi.textContent = close ? (a === b ? rp(a) : rp(a) + ' – ' + rp(b)) : rp(b);
        // Thumb yang di ujung kanan harus bisa diraih: naikkan z-index min saat keduanya mepet ke kanan.
        lo.style.zIndex = a > bound * 0.9 ? 5 : 3;
        presets.forEach(p => { p.checked = Number(p.dataset.min) === a && Number(p.dataset.max) === b && !(a === 0 && b === bound); });
    }

    lo.addEventListener('input', () => { if (+lo.value > +hi.value) lo.value = hi.value; paint(); });
    hi.addEventListener('input', () => { if (+hi.value < +lo.value) hi.value = lo.value; paint(); });

    presets.forEach(p => p.addEventListener('change', () => {
        if (p.checked) {
            lo.value = p.dataset.min;
            hi.value = p.dataset.max;
        } else {
            lo.value = 0;
            hi.value = bound;
        }
        paint();
        form.requestSubmit();
    }));

    // URL tetap bersih: rentang penuh tidak perlu dikirim.
    form.addEventListener('submit', () => {
        lo.disabled = Number(lo.value) === 0;
        hi.disabled = Number(hi.value) === bound;
    });

    paint();
})();
</script>
@endpush
