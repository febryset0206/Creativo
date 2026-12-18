@extends('layouts.app')

@section('title', 'Ajukan Komisi')
@section('page-title', 'Ajukan Komisi')

@push('styles')
<style>
    .hire-wrap{width:100%;max-width:1040px;margin:0 auto;padding-bottom:32px}
    .hire-top{display:flex;align-items:center;gap:13px;margin-bottom:20px}
    .hire-avatar{width:48px;height:48px;flex:none;display:grid;place-items:center;overflow:hidden;border:1px solid var(--border);border-radius:50%;background:var(--bg-raised);font-size:18px;font-weight:850}
    .hire-avatar img{width:100%;height:100%;object-fit:cover}
    .hire-heading{min-width:0;flex:1}
    .hire-heading h1{margin:0;font-size:21px;font-weight:850;letter-spacing:-.4px}
    .hire-heading p{margin:4px 0 0;color:var(--text-secondary);font-size:11px}
    .hire-back{display:inline-flex;align-items:center;gap:7px;min-height:36px;padding:0 11px;border:1px solid var(--border);border-radius:10px;background:var(--bg-surface);color:var(--text-secondary);font-size:11px;font-weight:750}
    .hire-grid{display:grid;grid-template-columns:minmax(0,1fr) 310px;gap:18px;align-items:start}
    .hire-card{min-width:0;padding:20px;border:1px solid var(--border);border-radius:16px;background:var(--bg-surface)}
    .hire-section-title{margin:0 0 5px;font-size:14px;font-weight:850}
    .hire-section-copy{margin:0 0 16px;color:var(--text-muted);font-size:11px;line-height:1.7}
    .hire-package-list{display:grid;gap:10px}
    .hire-package{padding:14px;border:1px solid var(--border);border-radius:13px;background:var(--bg-canvas);transition:border-color .15s,background .15s}
    .hire-package:has(.hire-package-radio:checked){border-color:var(--primary);background:rgba(88,101,242,.07)}
    .hire-package-select{display:flex;align-items:flex-start;gap:11px;cursor:pointer}
    .hire-package-radio{width:16px;height:16px;flex:none;margin:2px 0 0;accent-color:var(--primary)}
    .hire-package-main{min-width:0;flex:1}
    .hire-package-head{display:flex;justify-content:space-between;align-items:flex-start;gap:12px}
    .hire-package-name{margin:0;font-size:13px;font-weight:850}
    .hire-package-price{white-space:nowrap;color:var(--text-primary);font-size:12px;font-weight:850;font-variant-numeric:tabular-nums}
    .hire-package-category{margin:4px 0 0;color:var(--text-muted);font-size:10px}
    .hire-package-description{margin:10px 0 0;color:var(--text-secondary);font-size:11px;line-height:1.65;white-space:pre-line}
    .hire-package-meta{display:flex;flex-wrap:wrap;gap:12px;margin-top:10px;color:var(--text-muted);font-size:10px}
    .hire-addons{display:none;margin:12px 0 0 27px;padding-top:11px;border-top:1px solid var(--border)}
    .hire-package:has(.hire-package-radio:checked) .hire-addons{display:grid;gap:8px}
    .hire-addon{display:flex;align-items:center;justify-content:space-between;gap:12px;color:var(--text-secondary);font-size:10px;cursor:pointer}
    .hire-addon span{display:flex;align-items:center;gap:8px}
    .hire-addon input{accent-color:var(--primary)}
    .hire-addon strong{color:var(--text-primary);font-variant-numeric:tabular-nums}
    .hire-field{display:grid;gap:7px;margin-top:17px}
    .hire-field label,.hire-label{font-size:11px;font-weight:800}
    .hire-field textarea{width:100%;min-height:150px;resize:vertical;padding:12px;border:1px solid var(--border);border-radius:11px;outline:none;background:var(--bg-canvas);color:var(--text-primary);font:inherit;font-size:12px;line-height:1.65}
    .hire-field textarea:focus{border-color:var(--primary)}
    .hire-field small{color:var(--text-muted);font-size:10px;line-height:1.6}
    .hire-side{position:sticky;top:20px}
    .hire-summary-line{display:flex;justify-content:space-between;gap:14px;margin-top:11px;color:var(--text-secondary);font-size:11px}
    .hire-summary-line strong{color:var(--text-primary);font-variant-numeric:tabular-nums}
    .hire-summary-total{padding-top:13px;margin-top:13px;border-top:1px solid var(--border);font-size:13px;font-weight:850}
    .hire-summary-total strong{font-size:17px}
    .hire-terms{display:flex;align-items:flex-start;gap:9px;margin-top:18px;color:var(--text-secondary);font-size:10px;line-height:1.6}
    .hire-terms input{flex:none;margin:2px 0 0;accent-color:var(--primary)}
    .hire-submit{width:100%;min-height:44px;margin-top:15px;border:0;border-radius:11px;background:#26965b;color:#fff;font-size:12px;font-weight:850;cursor:pointer}
    .hire-submit:disabled{opacity:.45;cursor:not-allowed}
    .hire-alert{padding:12px 14px;margin-bottom:15px;border:1px solid var(--border);border-radius:11px;background:var(--bg-raised);color:var(--text-secondary);font-size:11px;line-height:1.7}
    .hire-alert.warning{border-color:rgba(240,178,50,.35);background:rgba(240,178,50,.08);color:#e9bd59}
    .hire-alert.success{border-color:rgba(38,150,91,.35);background:rgba(38,150,91,.09);color:#65d99a}
    .hire-error{margin:0 0 13px;color:#ff8588;font-size:11px}
    .hire-empty{text-align:center;padding:25px 12px;color:var(--text-secondary);font-size:12px;line-height:1.7}
    @media(max-width:850px){.hire-grid{grid-template-columns:1fr}.hire-side{position:static;order:-1}.hire-side .hire-card{padding:15px}.hire-summary{display:grid;grid-template-columns:1fr 1fr;gap:0 14px}.hire-summary-total{grid-column:1/-1}.hire-submit{margin-top:12px}}
    @media(max-width:560px){.hire-wrap{padding-bottom:20px}.hire-top{flex-wrap:wrap}.hire-back{margin-left:auto}.hire-card{padding:15px}.hire-heading h1{font-size:18px}.hire-package-head{display:block}.hire-package-price{display:block;margin-top:5px}.hire-summary{grid-template-columns:1fr 1fr}}
</style>
@endpush

@section('content')
@php
    $avatarUrl = $freelancer->avatar_url;
    $activeCount = max(0, (int) ($settings?->max_slots ?? 5) - $slotsAvailable);
@endphp
<div class="hire-wrap">
    <header class="hire-top">
        <div class="hire-avatar">
            @if($avatarUrl)
                <img src="{{ str_starts_with($avatarUrl, 'http') ? $avatarUrl : request()->getSchemeAndHttpHost().'/storage/'.ltrim($avatarUrl, '/') }}" alt="{{ $freelancer->name }}">
            @else
                {{ mb_strtoupper(mb_substr($freelancer->name, 0, 1)) }}
            @endif
        </div>
        <div class="hire-heading">
            <h1>Ajukan komisi ke {{ $freelancer->name }}</h1>
            <p>{{ '@'.$freelancer->handle }} · Pembayaran simulasi dilakukan di awal sebelum permintaan diproses.</p>
        </div>
        <a class="hire-back" href="{{ route('freelancer.public-profile', ['handle' => $freelancer->handle]) }}">← Profil</a>
    </header>

    @if(session('success'))<div class="hire-alert success">{{ session('success') }}</div>@endif
    @if($errors->any())
        <div class="hire-alert warning">
            <strong>Periksa kembali permintaanmu.</strong>
            @foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach
        </div>
    @endif

    @if(!$isOpen)
        <div class="hire-alert warning"><strong>Komisi sedang ditutup.</strong> {{ $settings?->closed_reason ?: 'Freelancer belum menerima permintaan baru.' }}</div>
    @elseif($slotsAvailable < 1)
        <div class="hire-alert warning"><strong>Antrean pengerjaan sedang penuh.</strong> Kamu tetap dapat mengirim permintaan. Jika diterima freelancer, pesanan akan menunggu slot melalui antrean FIFO sesuai waktu penerimaan.</div>
    @endif

    @if(!$showPricing)
        <div class="hire-alert">Paket harga freelancer sedang disembunyikan. Hubungi freelancer untuk membahas kebutuhan khusus.
            <div style="margin-top:10px"><a class="hire-back" href="{{ route('chat.open-freelancer', ['freelancer' => $profile->id]) }}">Message Freelancer</a></div>
        </div>
    @elseif($packages->isEmpty())
        <div class="hire-alert">Freelancer belum menambahkan paket harga. Kamu dapat menghubunginya untuk berdiskusi.
            <div style="margin-top:10px"><a class="hire-back" href="{{ route('chat.open-freelancer', ['freelancer' => $profile->id]) }}">Message Freelancer</a></div>
        </div>
    @else
        <form method="POST" action="{{ route('freelancer.hire.store', ['handle' => $freelancer->handle]) }}" id="commissionRequestForm">
            @csrf
            <div class="hire-grid">
                <div class="hire-card">
                    <h2 class="hire-section-title">1. Pilih paket</h2>
                    <p class="hire-section-copy">Pilih paket yang paling sesuai. Add-on bersifat opsional dan ditambahkan ke total.</p>
                    <div class="hire-package-list">
                        @foreach($packages as $index => $package)
                            <article class="hire-package" data-package-card="{{ $package->id }}">
                                <label class="hire-package-select">
                                    <input class="hire-package-radio" type="radio" name="pricing_package_id" value="{{ $package->id }}" data-price="{{ $package->base_price_idr }}" @checked((string) old('pricing_package_id') === (string) $package->id || (old('pricing_package_id') === null && $index === 0)) required>
                                    <span class="hire-package-main">
                                        <span class="hire-package-head">
                                            <span class="hire-package-name">{{ $package->title }}</span>
                                            <span class="hire-package-price">Rp{{ number_format($package->base_price_idr, 0, ',', '.') }}</span>
                                        </span>
                                        <span class="hire-package-category">{{ $package->mainCategory?->name }} · {{ $package->subCategory?->name }}</span>
                                        @if($package->description)<span class="hire-package-description">{{ $package->description }}</span>@endif
                                        <span class="hire-package-meta"><span>◷ {{ $package->estimated_days }} hari</span><span>↻ {{ $package->max_revisions }} revisi</span></span>
                                    </span>
                                </label>
                                @if($package->addons->isNotEmpty())
                                    <div class="hire-addons">
                                        <span class="hire-label">Add-on opsional</span>
                                        @foreach($package->addons as $addon)
                                            <label class="hire-addon">
                                                <span><input type="checkbox" name="addon_ids[]" value="{{ $addon->id }}" data-package-id="{{ $package->id }}" data-price="{{ $addon->price_idr }}" @checked(in_array((string) $addon->id, array_map('strval', old('addon_ids', [])), true))> {{ $addon->name }}</span>
                                                <strong>+ Rp{{ number_format($addon->price_idr, 0, ',', '.') }}</strong>
                                            </label>
                                        @endforeach
                                    </div>
                                @endif
                            </article>
                        @endforeach
                    </div>

                    <div class="hire-field">
                        <label for="commissionBrief">2. Jelaskan kebutuhanmu</label>
                        <textarea id="commissionBrief" name="brief" maxlength="10000" required placeholder="Jelaskan ide, tujuan, referensi, ukuran/format, deadline yang diharapkan, dan detail penting lainnya...">{{ old('brief', $settings?->brief_template) }}</textarea>
                        <small>Minimal 10 karakter. Kamu bisa memasukkan detail tambahan setelah freelancer merespons.</small>
                    </div>

                    @if($settings?->tos_text)
                        <div class="hire-field">
                            <label>3. Ketentuan komisi</label>
                            <div class="hire-alert" style="white-space:pre-line;margin:0">{{ $settings->tos_text }}</div>
                        </div>
                    @endif
                </div>

                <aside class="hire-side">
                    <div class="hire-card">
                        <h2 class="hire-section-title">Ringkasan permintaan</h2>
                        <p class="hire-section-copy">Harga dihitung dari paket dan add-on yang kamu pilih.</p>
                        <div class="hire-summary">
                            <div class="hire-summary-line"><span>Paket</span><strong id="hireSummaryPackage">—</strong></div>
                            <div class="hire-summary-line"><span>Harga paket</span><strong id="hireSummaryBase">Rp0</strong></div>
                            <div class="hire-summary-line"><span>Add-on</span><strong id="hireSummaryAddon">Rp0</strong></div>
                            <div class="hire-summary-line"><span>Lisensi publikasi</span><strong id="hireSummaryLicense">Rp0</strong></div>
                            <div class="hire-summary-line hire-summary-total"><span>Total pesanan</span><strong id="hireSummaryTotal">Rp0</strong></div>
                        </div>
                        <div class="hire-field">
                            <label>4. Hak penggunaan aset dan publikasi</label>
                            <label class="hire-terms">
                                <input type="checkbox" id="clientAssetsDeclared" name="client_assets_declared" value="1" @checked(old('client_assets_declared'))>
                                <span>Komisi ini akan menggunakan aset yang disediakan atau dimiliki oleh saya sebagai klien.</span>
                            </label>
                            @if((int) ($settings?->portfolio_license_price_idr ?? 0) > 0)
                                <label class="hire-terms">
                                    <input type="checkbox" id="licensePurchased" name="license_purchased" value="1" data-price="{{ (int) $settings->portfolio_license_price_idr }}" @checked(old('license_purchased'))>
                                    <span>Beli lisensi penggunaan/eksklusivitas yang ditawarkan freelancer seharga <strong>Rp{{ number_format($settings->portfolio_license_price_idr, 0, ',', '.') }}</strong>.</span>
                                </label>
                            @else
                                <small>Freelancer belum menyediakan lisensi tambahan.</small>
                            @endif
                            <label class="hire-terms">
                                <input type="checkbox" id="portfolioBlocked" name="portfolio_blocked" value="1" @checked(old('portfolio_blocked'))>
                                <span>Saya meminta hasil komisi ini tidak dipublikasikan sebagai portofolio freelancer. Pilihan ini hanya berlaku jika saya menyatakan menggunakan aset milik saya atau membeli lisensi di atas.</span>
                            </label>
                            <small>Kesepakatan hak publikasi akan disimpan bersama pesanan. Ini merupakan pencatatan persetujuan dalam demo, bukan dokumen pengalihan hak cipta.</small>
                        </div>

                        <div class="hire-field">
                            <label>5. Kebijakan pembatalan</label>
                            @php
                                $cancellationLabels = [
                                    'before_accepted' => 'Pembatalan hanya sebelum diterima freelancer.',
                                    'after_accepted' => 'Pembatalan dapat diminta sampai sebelum pekerjaan dimulai.',
                                    'work_in_progress' => 'Pembatalan dapat diminta termasuk saat pekerjaan sedang berlangsung.',
                                ];
                                $policy = $settings?->cancellation_policy ?? 'before_accepted';
                            @endphp
                            <div class="hire-alert" style="margin:0">{{ $cancellationLabels[$policy] ?? $cancellationLabels['before_accepted'] }} Jika pesanan sudah diterima atau dikerjakan, pembatalan memerlukan persetujuan freelancer. Status refund hanya disimulasikan di database.</div>
                        </div>

                        <label class="hire-terms">
                            <input type="checkbox" name="terms_accepted" value="1" @checked(old('terms_accepted')) required>
                            <span>Saya menyetujui ketentuan komisi. Setelah mengonfirmasi pesanan, saya akan memilih metode pembayaran pada halaman berikutnya. Pembayaran hanya simulasi dan dana dicatat di database sampai hasil final diterima.</span>
                        </label>
                        <button class="hire-submit" type="submit" @disabled(!$canSubmit)>Konfirmasi Pesanan</button>
                        <p style="margin:10px 0 0;color:var(--text-muted);font-size:9px;line-height:1.6">Setelah konfirmasi, kamu akan diarahkan ke halaman pembayaran untuk memilih GoPay, DANA, QRIS, Virtual Account, atau metode simulasi lainnya.</p>
                    </div>
                </aside>
            </div>
        </form>
    @endif
</div>
@endsection

@push('scripts')
<script>
(() => {
    const form = document.getElementById('commissionRequestForm');
    if (!form) return;
    const radios = [...form.querySelectorAll('.hire-package-radio')];
    const addonInputs = [...form.querySelectorAll('.hire-addon input')];
    const licenseInput = form.querySelector('#licensePurchased');
    const format = value => 'Rp' + Math.max(0, value).toLocaleString('id-ID');
    const selected = () => radios.find(input => input.checked);
    const update = () => {
        const active = selected();
        addonInputs.forEach(input => {
            const enabled = !!active && input.dataset.packageId === active.value;
            input.disabled = !enabled;
            if (!enabled) input.checked = false;
        });
        const addons = addonInputs.filter(input => !input.disabled && input.checked);
        const base = Number(active?.dataset.price || 0);
        const addonTotal = addons.reduce((sum, input) => sum + Number(input.dataset.price || 0), 0);
        const licensePrice = licenseInput?.checked ? Number(licenseInput.dataset.price || 0) : 0;
        const packageName = active?.closest('.hire-package')?.querySelector('.hire-package-name')?.textContent?.trim() || '—';
        document.getElementById('hireSummaryPackage').textContent = packageName;
        document.getElementById('hireSummaryBase').textContent = format(base);
        document.getElementById('hireSummaryAddon').textContent = format(addonTotal);
        document.getElementById('hireSummaryLicense').textContent = format(licensePrice);
        document.getElementById('hireSummaryTotal').textContent = format(base + addonTotal + licensePrice);
    };
    radios.forEach(input => input.addEventListener('change', update));
    addonInputs.forEach(input => input.addEventListener('change', update));
    licenseInput?.addEventListener('change', update);
    update();
})();
</script>
@endpush
