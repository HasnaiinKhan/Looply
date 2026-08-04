@extends('layouts.business')
@section('title', 'Upgrade Plan')
@section('page-title', 'Upgrade Plan')
@section('page-subtitle', 'Scale your loyalty program with the perfect plan')

@push('styles')
<style>
/* ── Reset transition on * to avoid breaking sidebar ── */
.upgrade-page * { transition: color 0.2s, background-color 0.2s, border-color 0.2s, box-shadow 0.2s, transform 0.2s, opacity 0.2s; }

/* ── Hero banner ── */
.up-hero {
    background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 50%, #a855f7 100%);
    border-radius: 1.5rem;
    padding: 3rem 2.5rem;
    color: white;
    position: relative;
    overflow: hidden;
    margin-bottom: 2.5rem;
}
.up-hero::before {
    content: '';
    position: absolute; top: -60px; right: -60px;
    width: 240px; height: 240px;
    background: rgba(255,255,255,0.07);
    border-radius: 50%;
}
.up-hero::after {
    content: '';
    position: absolute; bottom: -80px; left: 40px;
    width: 180px; height: 180px;
    background: rgba(255,255,255,0.05);
    border-radius: 50%;
}
.up-hero-inner { position: relative; z-index: 1; }
.up-hero-title  { font-size: 2.25rem; font-weight: 800; line-height: 1.2; margin-bottom: .5rem; }
.up-hero-sub    { font-size: 1.05rem; opacity: .85; max-width: 520px; }

/* ── Current plan strip ── */
.up-cur {
    display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 1rem;
    background: white;
    border: 2px solid #e0e7ff;
    border-radius: 1.25rem;
    padding: 1.5rem 2rem;
    margin-bottom: 2.5rem;
    box-shadow: 0 4px 20px rgba(79,70,229,0.06);
}
.up-cur-left  { display: flex; align-items: center; gap: 1rem; }
.up-cur-icon  {
    width: 48px; height: 48px; border-radius: .875rem;
    background: linear-gradient(135deg, #4f46e5, #7c3aed);
    display: flex; align-items: center; justify-content: center; flex-shrink: 0;
}
.up-cur-label { font-size: .75rem; color: #6b7280; font-weight: 500; margin-bottom: .1rem; }
.up-cur-name  { font-size: 1.25rem; font-weight: 700; color: #111827; }
.up-cur-pill  {
    display: inline-flex; align-items: center; gap: .4rem;
    padding: .5rem 1.1rem; border-radius: 9999px; font-size: .8rem; font-weight: 700;
}
.up-cur-pill.ok  { background: #ecfdf5; color: #059669; border: 1.5px solid #a7f3d0; }
.up-cur-pill.exp { background: #fef2f2; color: #dc2626; border: 1.5px solid #fecaca; }

/* ── Billing toggle ── */
.up-toggle-wrap { display: flex; justify-content: center; margin-bottom: 2.5rem; }
.up-toggle {
    display: inline-flex; align-items: stretch;
    background: #f1f5f9; border-radius: 1rem; padding: .35rem;
    box-shadow: inset 0 1px 3px rgba(0,0,0,0.06);
}
.up-toggle label {
    cursor: pointer; padding: .65rem 1.6rem; border-radius: .75rem;
    font-size: .9rem; font-weight: 600; color: #6b7280;
    display: flex; align-items: center; gap: .5rem; white-space: nowrap;
}
.up-toggle input { display: none; }
.up-toggle input:checked + label {
    background: white; color: #4f46e5;
    box-shadow: 0 2px 8px rgba(79,70,229,0.15);
}
.up-save-pill {
    display: inline-flex; align-items: center; gap: .3rem;
    background: linear-gradient(135deg, #059669, #10b981);
    color: white; font-size: .7rem; font-weight: 700;
    padding: .2rem .6rem; border-radius: 9999px; margin-left: .4rem;
}

/* ── Plan cards ── */
.up-cards { display: grid; gap: 1.5rem; margin-bottom: 3rem; }
@media (min-width: 768px)  { .up-cards { grid-template-columns: repeat(2, 1fr); } }
@media (min-width: 1024px) { .up-cards { grid-template-columns: repeat(3, 1fr); } }

.up-card {
    background: white;
    border: 2px solid #e5e7eb;
    border-radius: 1.5rem;
    padding: 2rem;
    position: relative;
    overflow: visible;
    display: flex; flex-direction: column;
    box-shadow: 0 4px 16px rgba(0,0,0,0.05);
}
.up-card:hover {
    border-color: #c7d2fe;
    box-shadow: 0 16px 40px rgba(79,70,229,0.12);
    transform: translateY(-4px);
}
.up-card.is-popular {
    border-color: #4f46e5;
    box-shadow: 0 12px 40px rgba(79,70,229,0.18);
}
@media (min-width: 1024px) {
    .up-card.is-popular { transform: scale(1.03); }
    .up-card.is-popular:hover { transform: scale(1.03) translateY(-4px); }
}
.up-card.is-current {
    border-color: #4f46e5;
    background: linear-gradient(160deg, #eef2ff 0%, #faf5ff 100%);
}

/* top accent bar */
.up-card::before {
    content: '';
    position: absolute; top: 0; left: 1.5rem; right: 1.5rem;
    height: 3px; border-radius: 0 0 4px 4px;
    background: linear-gradient(90deg, #4f46e5, #a855f7);
}

/* popular badge */
.up-badge-pop {
    position: absolute; top: -14px; left: 50%; transform: translateX(-50%);
    background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
    color: white; padding: .35rem 1.1rem; border-radius: 9999px;
    font-size: .72rem; font-weight: 800; letter-spacing: .04em;
    box-shadow: 0 4px 12px rgba(79,70,229,0.35);
    display: flex; align-items: center; gap: .35rem; white-space: nowrap; z-index: 10;
}

/* current badge */
.up-badge-cur {
    display: inline-flex; align-items: center; gap: .4rem;
    background: #eef2ff; color: #4f46e5;
    border: 1.5px solid #c7d2fe;
    padding: .3rem .9rem; border-radius: 9999px;
    font-size: .72rem; font-weight: 700; margin-bottom: 1rem;
}

.up-plan-name { font-size: 1.5rem; font-weight: 800; color: #111827; margin-bottom: .3rem; }
.up-plan-desc { font-size: .875rem; color: #6b7280; min-height: 2.5rem; margin-bottom: 1.5rem; }

/* price */
.up-price-row { display: flex; align-items: baseline; gap: .35rem; margin-bottom: .35rem; }
.up-price-num {
    font-size: 2.75rem; font-weight: 900;
    background: linear-gradient(135deg, #4f46e5, #7c3aed);
    -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;
    line-height: 1;
}
.up-price-per { font-size: .95rem; color: #6b7280; font-weight: 600; }
.up-price-alt { font-size: .8rem; color: #9ca3af; margin-bottom: 1.5rem; }
.up-price-hr  { border: none; border-top: 2px solid #f3f4f6; margin-bottom: 1.5rem; }

/* features */
.up-feat { list-style: none; padding: 0; margin: 0 0 1.75rem; flex: 1; }
.up-feat li {
    display: flex; align-items: center; gap: .75rem;
    padding: .55rem 0; font-size: .9rem; color: #374151;
    border-bottom: 1px solid #f9fafb;
}
.up-feat li:last-child { border-bottom: none; }
.up-feat-icon {
    width: 28px; height: 28px; border-radius: .5rem; flex-shrink: 0;
    display: flex; align-items: center; justify-content: center; font-size: .8rem;
}
.up-feat-icon.inc { background: #ecfdf5; color: #059669; }
.up-feat-icon.val { background: #eef2ff; color: #4f46e5; }
.up-feat-icon.exc { background: #f9fafb; color: #d1d5db; }
.up-feat li.dim  { opacity: .45; }

/* buttons */
.up-btn {
    width: 100%; padding: .85rem; border-radius: .875rem;
    font-size: .95rem; font-weight: 700;
    display: flex; align-items: center; justify-content: center; gap: .5rem;
    cursor: pointer; border: none;
}
.up-btn.upgrade {
    background: linear-gradient(135deg, #4f46e5, #7c3aed);
    color: white;
    box-shadow: 0 8px 20px rgba(79,70,229,0.25);
}
.up-btn.upgrade:hover {
    box-shadow: 0 12px 28px rgba(79,70,229,0.35);
    transform: translateY(-1px);
}
.up-btn.owned  { background: #f3f4f6; color: #9ca3af; cursor: default; }

/* ── Comparison table ── */
.up-table-wrap {
    background: white; border-radius: 1.5rem;
    box-shadow: 0 4px 20px rgba(0,0,0,0.06);
    overflow: hidden; margin-bottom: 2.5rem;
}
.up-table-head { padding: 2rem 2rem 0; }
.up-table-title { font-size: 1.5rem; font-weight: 800; color: #111827; margin-bottom: .25rem; }
.up-table-sub   { font-size: .875rem; color: #6b7280; margin-bottom: 1.5rem; }

.up-table { width: 100%; border-collapse: collapse; }
.up-table thead tr { background: #f8fafc; }
.up-table th {
    padding: 1rem 1.25rem; font-size: .82rem; font-weight: 700;
    color: #374151; text-align: center; border-bottom: 2px solid #e5e7eb;
    text-transform: uppercase; letter-spacing: .04em;
}
.up-table th:first-child { text-align: left; }
.up-table td {
    padding: 1rem 1.25rem; font-size: .875rem;
    color: #6b7280; text-align: center;
    border-bottom: 1px solid #f3f4f6;
}
.up-table td:first-child { text-align: left; color: #374151; font-weight: 600; }
.up-table td .row-icon { margin-right: .5rem; font-size: .8rem; color: #9ca3af; }
.up-table tbody tr:hover { background: #fafafa; }
.up-table tbody tr:last-child td { border-bottom: none; }
.up-tcheck { color: #059669; font-size: 1.1rem; }
.up-tcross { color: #d1d5db; font-size: 1.1rem; }

/* ── Trust badges ── */
.up-trust {
    display: grid; gap: 1rem; margin-bottom: 2.5rem;
    grid-template-columns: repeat(2, 1fr);
}
@media (min-width: 768px) { .up-trust { grid-template-columns: repeat(4, 1fr); } }
.up-trust-item {
    background: white; border-radius: 1rem; padding: 1.25rem;
    border: 1.5px solid #e5e7eb;
    display: flex; align-items: center; gap: .875rem;
    box-shadow: 0 2px 8px rgba(0,0,0,0.04);
}
.up-trust-ico {
    width: 40px; height: 40px; border-radius: .75rem; flex-shrink: 0;
    display: flex; align-items: center; justify-content: center; font-size: 1rem;
}
.up-trust-ico.purple { background: #ede9fe; color: #7c3aed; }
.up-trust-ico.green  { background: #d1fae5; color: #059669; }
.up-trust-ico.blue   { background: #dbeafe; color: #2563eb; }
.up-trust-ico.orange { background: #ffedd5; color: #ea580c; }
.up-trust-label { font-size: .75rem; color: #9ca3af; font-weight: 500; }
.up-trust-value { font-size: .95rem; font-weight: 700; color: #111827; }

/* ── FAQ ── */
.up-faq-wrap {
    background: white; border-radius: 1.5rem;
    box-shadow: 0 4px 20px rgba(0,0,0,0.06);
    padding: 2rem; margin-bottom: 2.5rem;
}
.up-faq-title { font-size: 1.5rem; font-weight: 800; color: #111827; margin-bottom: .25rem; }
.up-faq-sub   { font-size: .875rem; color: #6b7280; margin-bottom: 1.5rem; }
.up-faq details {
    border: 1.5px solid #e5e7eb; border-radius: 1rem;
    margin-bottom: .75rem; overflow: hidden;
}
.up-faq details summary {
    list-style: none; cursor: pointer;
    padding: 1.1rem 1.25rem;
    font-size: .9rem; font-weight: 600; color: #374151;
    display: flex; align-items: center; gap: .75rem;
    background: #f9fafb;
}
.up-faq details summary:hover { background: #f3f4f6; }
.up-faq details[open] summary {
    background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
    color: white;
}
.up-faq details[open] summary .faq-q-icon { color: white; }
.up-faq details[open] summary .faq-chevron { color: white; transform: rotate(180deg); }
.faq-q-icon  { color: #7c3aed; width: 1.1rem; text-align: center; flex-shrink: 0; }
.faq-chevron { margin-left: auto; color: #9ca3af; flex-shrink: 0; font-size: .75rem; transition: transform .2s; }
.up-faq details .faq-body { padding: 1.1rem 1.25rem 1.25rem; font-size: .875rem; color: #6b7280; line-height: 1.7; }

/* ── Bottom CTA ── */
.up-cta {
    background: linear-gradient(135deg, #1e1b4b 0%, #312e81 50%, #4c1d95 100%);
    border-radius: 1.5rem; padding: 3rem 2rem; text-align: center; color: white;
    position: relative; overflow: hidden;
}
.up-cta::before {
    content: ''; position: absolute; top: -80px; right: -80px;
    width: 250px; height: 250px;
    background: rgba(167,139,250,0.12); border-radius: 50%;
}
.up-cta::after {
    content: ''; position: absolute; bottom: -80px; left: -40px;
    width: 200px; height: 200px;
    background: rgba(99,102,241,0.1); border-radius: 50%;
}
.up-cta-inner { position: relative; z-index: 1; }
.up-cta-title { font-size: 1.875rem; font-weight: 800; margin-bottom: .5rem; }
.up-cta-desc  { font-size: 1rem; opacity: .8; margin-bottom: 2rem; }
.up-cta-btns  { display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap; }
.up-cta-btn {
    display: inline-flex; align-items: center; gap: .5rem;
    padding: .75rem 1.75rem; border-radius: .875rem;
    font-size: .9rem; font-weight: 700; cursor: pointer; border: none;
}
.up-cta-btn.solid { background: white; color: #4f46e5; box-shadow: 0 4px 14px rgba(0,0,0,0.15); }
.up-cta-btn.solid:hover { background: #f0f0ff; }
.up-cta-btn.ghost { background: transparent; color: white; border: 2px solid rgba(255,255,255,0.35); }
.up-cta-btn.ghost:hover { background: rgba(255,255,255,0.08); }
</style>
@endpush

@section('content')
<div class="upgrade-page" x-data="{ billing: 'monthly' }">

    {{-- ── Hero Banner ── --}}
    <div class="up-hero">
        <div class="up-hero-inner">
            <div style="display:inline-flex;align-items:center;gap:.6rem;background:rgba(255,255,255,0.15);padding:.4rem 1rem;border-radius:9999px;font-size:.8rem;font-weight:700;margin-bottom:1rem;">
                <i class="fa-solid fa-crown"></i> Looply Premium Plans
            </div>
            <h1 class="up-hero-title">
                Choose the Plan<br>That Fits Your Business
            </h1>
            <p class="up-hero-sub">
                Start with a 14-day free trial. Upgrade anytime, cancel anytime. No hidden fees.
            </p>
        </div>
    </div>

    {{-- ── Current Plan Strip ── --}}
    @if($business->plan)
    @php
        $now = \Carbon\Carbon::now('Asia/Kolkata');
        $showExpiry = false; $expiryText = ''; $expiryLabel = ''; $isExpired = false;
        if ($business->trial_ends_at) {
            $trialEnd = $business->trial_ends_at->setTimezone('Asia/Kolkata');
            $diff = $trialEnd->diffInDays($now, false);
            $showExpiry = true;
            $isExpired = $diff <= 0;
            $expiryText = $isExpired ? 'Expired' : abs($diff) . ' days left';
            $expiryLabel = 'Trial';
        } elseif ($business->getActiveSubscription()) {
            $subEnd = $business->getActiveSubscription()->ends_at->setTimezone('Asia/Kolkata');
            $diff = $subEnd->diffInDays($now, false);
            $showExpiry = true;
            $isExpired = $diff <= 0;
            $expiryText = $isExpired ? 'Expired' : abs($diff) . ' days left';
            $expiryLabel = 'Subscription';
        }
    @endphp
    <div class="up-cur">
        <div class="up-cur-left">
            <div class="up-cur-icon">
                <i class="fa-solid fa-crown text-white" style="font-size:1.2rem;"></i>
            </div>
            <div>
                <div class="up-cur-label">Active Plan</div>
                <div class="up-cur-name">{{ $business->plan->name }}</div>
            </div>
        </div>
        @if($showExpiry)
        <div class="up-cur-pill {{ $isExpired ? 'exp' : 'ok' }}">
            <i class="fa-solid fa-{{ $isExpired ? 'circle-exclamation' : 'calendar-check' }}"></i>
            {{ $expiryLabel }}: {{ $expiryText }}
        </div>
        @endif
    </div>
    @endif

    {{-- ── Billing Toggle ── --}}
    <div class="up-toggle-wrap">
        <div class="up-toggle">
            <input type="radio" id="bill-monthly" name="billing" value="monthly" x-model="billing" checked>
            <label for="bill-monthly">
                <i class="fa-solid fa-calendar-day"></i> Monthly
            </label>
            <input type="radio" id="bill-yearly" name="billing" value="yearly" x-model="billing">
            <label for="bill-yearly">
                <i class="fa-solid fa-calendar"></i> Yearly
                <span class="up-save-pill">
                    <i class="fa-solid fa-bolt" style="font-size:.65rem;"></i> Save 20%
                </span>
            </label>
        </div>
    </div>

    {{-- ── Plan Cards ── --}}
    @if(!$plans->isEmpty())
    <div class="up-cards">
        @foreach($plans as $idx => $plan)
        @php $isPopular = ($idx === 1 && count($plans) > 1); $isCurrent = $business->plan?->id === $plan->id; @endphp
        <div class="up-card {{ $isPopular ? 'is-popular' : '' }} {{ $isCurrent ? 'is-current' : '' }}">

            {{-- Popular badge --}}
            @if($isPopular)
            <div class="up-badge-pop">
                <i class="fa-solid fa-fire"></i> MOST POPULAR
            </div>
            @endif

            {{-- Current badge --}}
            @if($isCurrent)
            <div class="up-badge-cur">
                <i class="fa-solid fa-circle-check"></i> Your Current Plan
            </div>
            @endif

            <div class="up-plan-name">{{ $plan->name }}</div>
            <div class="up-plan-desc">{{ $plan->description }}</div>

            {{-- Price --}}
            <div class="up-price-row">
                <span class="up-price-num" x-show="billing === 'monthly'">${{ number_format($plan->price_monthly, 0) }}</span>
                <span class="up-price-num" x-show="billing === 'yearly'">${{ number_format($plan->price_yearly, 0) }}</span>
                <span class="up-price-per" x-show="billing === 'monthly'">/month</span>
                <span class="up-price-per" x-show="billing === 'yearly'">/year</span>
            </div>
            <div class="up-price-alt" x-show="billing === 'monthly'">
                or <strong>${{ number_format($plan->price_yearly, 0) }}/year</strong> — save 20%
            </div>
            <div class="up-price-alt" x-show="billing === 'yearly'" style="color:#059669;font-weight:600;">
                <i class="fa-solid fa-circle-check" style="font-size:.75rem;"></i>
                You save ${{ number_format(($plan->price_monthly * 12) - $plan->price_yearly, 0) }} vs monthly
            </div>
            <hr class="up-price-hr">

            {{-- Feature list --}}
            <ul class="up-feat">
                <li>
                    <span class="up-feat-icon val"><i class="fa-solid fa-qrcode"></i></span>
                    <span><strong>{{ $plan->max_qr_codes }}</strong> QR Codes</span>
                </li>
                <li>
                    <span class="up-feat-icon val"><i class="fa-solid fa-users"></i></span>
                    <span>Up to <strong>{{ number_format($plan->max_customers) }}</strong> Customers</span>
                </li>
                <li>
                    <span class="up-feat-icon val"><i class="fa-solid fa-sitemap"></i></span>
                    <span><strong>{{ $plan->max_branches }}</strong> Branches</span>
                </li>
                <li>
                    <span class="up-feat-icon val"><i class="fa-solid fa-users-gear"></i></span>
                    <span><strong>{{ $plan->max_staff }}</strong> Staff Members</span>
                </li>
                <li class="{{ $plan->has_campaigns ? '' : 'dim' }}">
                    <span class="up-feat-icon {{ $plan->has_campaigns ? 'inc' : 'exc' }}">
                        <i class="fa-solid fa-{{ $plan->has_campaigns ? 'check' : 'xmark' }}"></i>
                    </span>
                    <span>Marketing Campaigns</span>
                </li>
                <li class="{{ $plan->has_referrals ? '' : 'dim' }}">
                    <span class="up-feat-icon {{ $plan->has_referrals ? 'inc' : 'exc' }}">
                        <i class="fa-solid fa-{{ $plan->has_referrals ? 'check' : 'xmark' }}"></i>
                    </span>
                    <span>Referral Program</span>
                </li>
                <li class="{{ $plan->has_advanced_analytics ? '' : 'dim' }}">
                    <span class="up-feat-icon {{ $plan->has_advanced_analytics ? 'inc' : 'exc' }}">
                        <i class="fa-solid fa-{{ $plan->has_advanced_analytics ? 'check' : 'xmark' }}"></i>
                    </span>
                    <span>Advanced Analytics</span>
                </li>
                <li class="{{ $plan->has_whatsapp ? '' : 'dim' }}">
                    <span class="up-feat-icon {{ $plan->has_whatsapp ? 'inc' : 'exc' }}">
                        <i class="fa-{{ $plan->has_whatsapp ? 'brands fa-whatsapp' : 'solid fa-xmark' }}"></i>
                    </span>
                    <span>WhatsApp Integration</span>
                </li>
                <li class="{{ $plan->has_api_access ? '' : 'dim' }}">
                    <span class="up-feat-icon {{ $plan->has_api_access ? 'inc' : 'exc' }}">
                        <i class="fa-solid fa-{{ $plan->has_api_access ? 'check' : 'xmark' }}"></i>
                    </span>
                    <span>API Access &amp; Webhooks</span>
                </li>
            </ul>

            {{-- CTA --}}
            @if($isCurrent)
            <button disabled class="up-btn owned">
                <i class="fa-solid fa-circle-check"></i> Your Current Plan
            </button>
            @else
            <form action="{{ route('business.upgrade.select-plan', $plan->id) }}" method="POST">
                @csrf
                <input type="hidden" name="billing_cycle" x-bind:value="billing">
                <button type="submit" class="up-btn upgrade">
                    <i class="fa-solid fa-bolt"></i>
                    Upgrade to {{ $plan->name }}
                </button>
            </form>
            @endif
        </div>
        @endforeach
    </div>
    @endif

    {{-- ── Trust Badges ── --}}
    <div class="up-trust">
        <div class="up-trust-item">
            <div class="up-trust-ico purple"><i class="fa-solid fa-shield-halved"></i></div>
            <div>
                <div class="up-trust-label">Security</div>
                <div class="up-trust-value">SSL Encrypted</div>
            </div>
        </div>
        <div class="up-trust-item">
            <div class="up-trust-ico green"><i class="fa-solid fa-rotate-left"></i></div>
            <div>
                <div class="up-trust-label">Guarantee</div>
                <div class="up-trust-value">14-day Refund</div>
            </div>
        </div>
        <div class="up-trust-item">
            <div class="up-trust-ico blue"><i class="fa-solid fa-headset"></i></div>
            <div>
                <div class="up-trust-label">Support</div>
                <div class="up-trust-value">24 / 7 Available</div>
            </div>
        </div>
        <div class="up-trust-item">
            <div class="up-trust-ico orange"><i class="fa-solid fa-bolt"></i></div>
            <div>
                <div class="up-trust-label">Activation</div>
                <div class="up-trust-value">Instant Access</div>
            </div>
        </div>
    </div>

    {{-- ── Feature Comparison Table ── --}}
    <div class="up-table-wrap">
        <div class="up-table-head">
            <div class="up-table-title">
                <i class="fa-solid fa-table-columns" style="color:#4f46e5;margin-right:.5rem;"></i>
                Full Feature Comparison
            </div>
            <div class="up-table-sub">Everything side-by-side so you can pick with confidence</div>
        </div>
        <div style="overflow-x:auto;">
            <table class="up-table">
                <thead>
                    <tr>
                        <th style="text-align:left;">Feature</th>
                        @foreach($plans as $plan)
                        <th>{{ $plan->name }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><i class="fa-solid fa-qrcode row-icon"></i>QR Codes</td>
                        @foreach($plans as $plan)<td class="font-bold" style="color:#111827;">{{ $plan->max_qr_codes }}</td>@endforeach
                    </tr>
                    <tr>
                        <td><i class="fa-solid fa-users row-icon"></i>Customers</td>
                        @foreach($plans as $plan)<td class="font-bold" style="color:#111827;">{{ number_format($plan->max_customers) }}</td>@endforeach
                    </tr>
                    <tr>
                        <td><i class="fa-solid fa-sitemap row-icon"></i>Branches</td>
                        @foreach($plans as $plan)<td class="font-bold" style="color:#111827;">{{ $plan->max_branches }}</td>@endforeach
                    </tr>
                    <tr>
                        <td><i class="fa-solid fa-users-gear row-icon"></i>Staff Members</td>
                        @foreach($plans as $plan)<td class="font-bold" style="color:#111827;">{{ $plan->max_staff }}</td>@endforeach
                    </tr>
                    <tr>
                        <td><i class="fa-solid fa-megaphone row-icon"></i>Marketing Campaigns</td>
                        @foreach($plans as $plan)
                        <td>
                            @if($plan->has_campaigns)<i class="fa-solid fa-circle-check up-tcheck"></i>
                            @else<i class="fa-solid fa-circle-xmark up-tcross"></i>@endif
                        </td>
                        @endforeach
                    </tr>
                    <tr>
                        <td><i class="fa-solid fa-share-nodes row-icon"></i>Referral Program</td>
                        @foreach($plans as $plan)
                        <td>
                            @if($plan->has_referrals)<i class="fa-solid fa-circle-check up-tcheck"></i>
                            @else<i class="fa-solid fa-circle-xmark up-tcross"></i>@endif
                        </td>
                        @endforeach
                    </tr>
                    <tr>
                        <td><i class="fa-solid fa-chart-line row-icon"></i>Advanced Analytics</td>
                        @foreach($plans as $plan)
                        <td>
                            @if($plan->has_advanced_analytics)<i class="fa-solid fa-circle-check up-tcheck"></i>
                            @else<i class="fa-solid fa-circle-xmark up-tcross"></i>@endif
                        </td>
                        @endforeach
                    </tr>
                    <tr>
                        <td><i class="fa-solid fa-bell row-icon"></i>Auto Re-engagement</td>
                        @foreach($plans as $plan)
                        <td>
                            @if($plan->has_auto_reengagement)<i class="fa-solid fa-circle-check up-tcheck"></i>
                            @else<i class="fa-solid fa-circle-xmark up-tcross"></i>@endif
                        </td>
                        @endforeach
                    </tr>
                    <tr>
                        <td><i class="fa-brands fa-whatsapp row-icon"></i>WhatsApp Integration</td>
                        @foreach($plans as $plan)
                        <td>
                            @if($plan->has_whatsapp)<i class="fa-solid fa-circle-check up-tcheck"></i>
                            @else<i class="fa-solid fa-circle-xmark up-tcross"></i>@endif
                        </td>
                        @endforeach
                    </tr>
                    <tr>
                        <td><i class="fa-solid fa-code row-icon"></i>API Access</td>
                        @foreach($plans as $plan)
                        <td>
                            @if($plan->has_api_access)<i class="fa-solid fa-circle-check up-tcheck"></i>
                            @else<i class="fa-solid fa-circle-xmark up-tcross"></i>@endif
                        </td>
                        @endforeach
                    </tr>
                    <tr>
                        <td><i class="fa-solid fa-headset row-icon"></i>Priority Support</td>
                        <td><i class="fa-solid fa-circle-xmark up-tcross"></i></td>
                        <td><i class="fa-solid fa-circle-check up-tcheck"></i></td>
                        <td><i class="fa-solid fa-circle-check up-tcheck"></i></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    {{-- ── FAQ ── --}}
    <div class="up-faq-wrap">
        <div class="up-faq-title">
            <i class="fa-solid fa-circle-question" style="color:#4f46e5;margin-right:.5rem;"></i>
            Frequently Asked Questions
        </div>
        <div class="up-faq-sub">Quick answers before you upgrade</div>
        <div class="up-faq">
            <details>
                <summary>
                    <i class="fa-solid fa-arrows-rotate faq-q-icon"></i>
                    <span>Can I change my plan anytime?</span>
                    <i class="fa-solid fa-chevron-down faq-chevron"></i>
                </summary>
                <div class="faq-body">Yes — upgrade or downgrade whenever you like. Upgrades take effect immediately (charges prorated). Downgrades kick in on your next billing date.</div>
            </details>
            <details>
                <summary>
                    <i class="fa-solid fa-flask faq-q-icon"></i>
                    <span>What happens when my trial ends?</span>
                    <i class="fa-solid fa-chevron-down faq-chevron"></i>
                </summary>
                <div class="faq-body">Your data is safely preserved. Simply pick a paid plan to continue. No credit card is required during the trial — you only pay when you're ready.</div>
            </details>
            <details>
                <summary>
                    <i class="fa-solid fa-rotate-left faq-q-icon"></i>
                    <span>Is there a money-back guarantee?</span>
                    <i class="fa-solid fa-chevron-down faq-chevron"></i>
                </summary>
                <div class="faq-body">Annual plans come with a 14-day full refund policy. Monthly plans can be cancelled anytime and will run until the end of the billing period.</div>
            </details>
            <details>
                <summary>
                    <i class="fa-solid fa-credit-card faq-q-icon"></i>
                    <span>What payment methods are accepted?</span>
                    <i class="fa-solid fa-chevron-down faq-chevron"></i>
                </summary>
                <div class="faq-body">We accept Visa, Mastercard, American Express, and most digital wallets. All transactions are secured with 256-bit TLS encryption.</div>
            </details>
            <details>
                <summary>
                    <i class="fa-solid fa-building faq-q-icon"></i>
                    <span>Do you offer custom enterprise plans?</span>
                    <i class="fa-solid fa-chevron-down faq-chevron"></i>
                </summary>
                <div class="faq-body">Absolutely. For high-volume businesses or multi-brand networks we offer tailored pricing, dedicated infrastructure, and a personal account manager. Contact our sales team to discuss.</div>
            </details>
        </div>
    </div>

    {{-- ── Bottom CTA ── --}}
    <div class="up-cta">
        <div class="up-cta-inner">
            <div style="font-size:2.5rem;margin-bottom:.75rem;">
                <i class="fa-solid fa-rocket"></i>
            </div>
            <div class="up-cta-title">Ready to grow your loyalty program?</div>
            <div class="up-cta-desc">Pick a plan above, or reach out if you need help choosing.</div>
            <div class="up-cta-btns">
                <a href="mailto:support@looply.com" class="up-cta-btn solid">
                    <i class="fa-solid fa-envelope"></i> Email Support
                </a>
                <a href="https://wa.me/1234567890" target="_blank" class="up-cta-btn ghost">
                    <i class="fa-brands fa-whatsapp"></i> WhatsApp Chat
                </a>
            </div>
        </div>
    </div>

</div>
@endsection
