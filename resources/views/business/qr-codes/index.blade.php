@extends('layouts.business')
@section('title', 'QR Codes')
@section('page-title', 'QR Codes')
@section('page-subtitle', 'Generate and manage QR codes for your business')

@section('content')

<style>
    .dark{
        backgroun-color:Darkred;
    }
</style>

<div class="w-full space-y-6">

    {{-- ── Primary QR Feature Card ── --}}
    @php $primaryQr = $qrCodes->firstWhere('name', 'Primary QR') ?? $qrCodes->first(); @endphp
    @if($primaryQr)
    <div class="bg-gradient-to-br from-indigo-600 to-purple-700 rounded-2xl p-6 text-white">
        <div class="flex flex-col lg:flex-row items-start lg:items-center gap-6">
            <div class="flex-1">
                <h2 class="text-xl font-bold mb-1">Your Primary QR Code</h2>
                <p class="text-indigo-100 text-sm mb-4">Place this anywhere - tables, receipts, entrance. Customers scan to join your loyalty program.</p>
                <div class="flex items-center gap-2 bg-white/10 rounded-xl px-4 py-2 text-sm font-mono break-all">
                    {{ $primaryQr->scan_url }}
                </div>
                <div class="flex flex-wrap gap-2 mt-4">
                    <a href="{{ route('business.qr-codes.download', [$primaryQr->id, 'format' => 'png']) }}"
                        class="inline-flex items-center gap-2 bg-white text-indigo-600 text-xs font-semibold px-4 py-2 rounded-lg hover:bg-indigo-50 transition-colors">
                        <i class="fa-solid fa-download" style="width: 1rem; text-align: center;"></i>
                        <span>Download PNG</span>
                    </a>
                    <a href="{{ route('business.qr-codes.download', [$primaryQr->id, 'format' => 'svg']) }}"
                        class="inline-flex items-center gap-2 bg-white/20 text-white text-xs font-semibold px-4 py-2 rounded-lg hover:bg-white/30 transition-colors">
                        <i class="fa-solid fa-download" style="width: 1rem; text-align: center;"></i>
                        <span>Download SVG</span>
                    </a>
                    <button onclick="showQrPreview({{ $primaryQr->id }})"
                        class="inline-flex items-center gap-2 bg-white/20 text-white text-xs font-semibold px-4 py-2 rounded-lg hover:bg-white/30 transition-colors">
                        <i class="fa-solid fa-eye" style="width: 1rem; text-align: center;"></i>
                        <span>Preview</span>
                    </button>
                </div>
            </div>
            {{-- QR Preview box --}}
            <div class="bg-white p-3 rounded-2xl shadow-lg flex-shrink-0" id="primary-qr-container">
                <div class="w-32 h-32 bg-gray-100 rounded-xl flex items-center justify-center animate-pulse overflow-hidden" id="primary-qr-loading">
                    <i class="fa-solid fa-qrcode text-gray-300 text-3xl"></i>
                </div>
                <div id="primary-qr-svg" class="hidden w-32 h-32 overflow-hidden"></div>
            </div>
        </div>
    </div>
    @endif

    {{-- ── Create New QR ── --}}
    <div class="bg-white rounded-2xl border border-gray-100 p-6">
        <h3 class="font-semibold text-gray-900 mb-4">Create New QR Code</h3>
        <form action="{{ route('business.qr-codes.store') }}" method="POST" class="flex flex-wrap gap-3 items-end">
            @csrf
            <div class="flex-1 min-w-40">
                <label class="block text-xs font-medium text-gray-600 mb-1.5">Location Name</label>
                <input type="text" name="name" placeholder="e.g. Table 3, Reception, Billing Counter" required
                    class="w-full border border-gray-300 rounded-xl px-3 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none">
            </div>
            <div class="w-40">
                <label class="block text-xs font-medium text-gray-600 mb-1.5">Type</label>
                <select name="type" class="w-full border border-gray-300 rounded-xl px-3 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                    <option value="check_in">Check-in</option>
                    <option value="reward_redeem">Reward Redeem</option>
                    <option value="profile">Profile</option>
                </select>
            </div>
            @if($business->branches->count() > 1)
            <div class="w-40">
                <label class="block text-xs font-medium text-gray-600 mb-1.5">Branch</label>
                <select name="branch_id" class="w-full border border-gray-300 rounded-xl px-3 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                    <option value="">All Branches</option>
                    @foreach($business->branches as $branch)
                    <option value="{{ $branch->id }}">{{ $branch->name }}</option>
                    @endforeach
                </select>
            </div>
            @endif
            <button type="submit"
                class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold px-5 py-2.5 rounded-xl transition-colors">
                <i class="fa-solid fa-plus" style="width: 1rem; text-align: center;"></i>
                <span>Create</span>
            </button>
        </form>
        @if($errors->has('limit'))
        <p class="mt-2 text-sm text-red-600">{{ $errors->first('limit') }}</p>
        @endif
    </div>

    {{-- ── QR Code List ── --}}
    <div class="bg-white rounded-2xl border border-gray-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
            <h3 class="font-semibold text-gray-900">All QR Codes <span class="text-gray-400 font-normal text-sm ml-1">({{ $qrCodes->count() }})</span></h3>
            @if($business->plan)
            <span class="text-xs text-gray-400">{{ $qrCodes->count() }} / {{ $business->plan->max_qr_codes }} used</span>
            @endif
        </div>

        @if($qrCodes->isEmpty())
        <div class="text-center py-12">
            <i class="fa-solid fa-qrcode text-4xl text-gray-200 mb-3" style="display: block; margin-bottom: 1rem;"></i>
            <p class="font-medium text-gray-700">No QR codes yet</p>
            <p class="text-sm text-gray-400 mt-1">Create your first QR code above.</p>
        </div>
        @else
        <div class="divide-y divide-gray-50">
            @foreach($qrCodes as $qr)
            <div class="px-6 py-4 flex items-center gap-4 hover:bg-gray-50 transition-colors">
                <div class="w-10 h-10 rounded-xl bg-indigo-50 flex items-center justify-center flex-shrink-0">
                    <i class="fa-solid fa-qrcode w-5 h-5 text-indigo-500"></i>
                </div>
                <div class="flex-1 min-w-0">
                    <div class="flex items-center gap-2">
                        <p class="font-medium text-gray-900 text-sm">{{ $qr->name }}</p>
                        <span class="text-xs px-2 py-0.5 rounded-full {{ $qr->type === 'check_in' ? 'bg-green-50 text-green-600' : 'bg-blue-50 text-blue-600' }}">
                            {{ str_replace('_', ' ', $qr->type) }}
                        </span>
                    </div>
                    <p class="text-xs text-gray-400 mt-0.5 truncate font-mono">{{ $qr->code }}</p>
                </div>
                <div class="text-right flex-shrink-0">
                    <p class="text-sm font-bold text-gray-700">{{ number_format($qr->total_scans) }}</p>
                    <p class="text-xs text-gray-400">scans</p>
                </div>
                <div class="flex items-center gap-1 flex-shrink-0">
                    <button onclick="showQrPreview({{ $qr->id }})"
                        class="p-2 hover:bg-gray-100 rounded-lg text-gray-400 hover:text-gray-600 transition-colors inline-flex items-center justify-center" title="Preview">
                        <i class="fa-solid fa-eye" style="width: 1rem; height: 1rem; text-align: center;"></i>
                    </button>
                    <a href="{{ route('business.qr-codes.download', [$qr->id, 'format' => 'png']) }}"
                        class="p-2 hover:bg-gray-100 rounded-lg text-gray-400 hover:text-gray-600 transition-colors inline-flex items-center justify-center" title="Download PNG">
                        <i class="fa-solid fa-download" style="width: 1rem; height: 1rem; text-align: center;"></i>
                    </a>
                    <form id="delete-qr-{{ $qr->id }}" action="{{ route('business.qr-codes.destroy', $qr->id) }}" method="POST">
                        @csrf @method('DELETE')
                        <button type="button" onclick="showConfirmModal('Delete this QR code? This cannot be undone.', () => document.getElementById('delete-qr-{{ $qr->id }}').submit())" class="p-2 hover:bg-red-600 rounded-lg text-gray-400 hover:text-red-600 transition-colors inline-flex items-center justify-center" title="Delete">
                            <i class="fa-solid fa-trash" style="width: 1rem; height: 1rem; text-align: center;"></i>
                        </button>
                    </form>
                </div>
            </div>
            @endforeach
        </div>
        @endif
    </div>
</div>

{{-- QR Preview Modal --}}
<div id="qr-preview-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-4">
    <div class="bg-white rounded-3xl shadow-2xl w-full max-w-xs p-6 text-center">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-bold text-gray-900" id="qr-modal-title">QR Code</h3>
            <button onclick="document.getElementById('qr-preview-modal').classList.add('hidden')" class="text-gray-400 hover:text-gray-600 inline-flex items-center justify-center">
                <i class="fa-solid fa-xmark" style="width: 1.25rem; height: 1.25rem; text-align: center;"></i>
            </button>
        </div>
        <div id="qr-modal-content" class="flex items-center justify-center min-h-48">
            <div class="w-10 h-10 border-4 border-indigo-500 border-t-transparent rounded-full animate-spin"></div>
        </div>
        <p id="qr-modal-url" class="text-xs text-gray-400 mt-3 break-all font-mono"></p>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Load primary QR on page load
document.addEventListener('DOMContentLoaded', () => {
    @if($primaryQr)
    loadQrSvg({{ $primaryQr->id }}, 'primary-qr-svg', 'primary-qr-loading');
    @endif
});

async function loadQrSvg(id, targetId, loadingId) {
    try {
        const resp = await fetch(`{{ url('/dashboard/qr-codes') }}/${id}/svg`);
        const data = await resp.json();
        const el   = document.getElementById(targetId);
        const load = document.getElementById(loadingId);
        if (el) {
            el.innerHTML = data.svg;
            el.classList.remove('hidden');
            load?.classList.add('hidden');
        }
    } catch(e) {}
}

async function showQrPreview(id) {
    document.getElementById('qr-preview-modal').classList.remove('hidden');
    document.getElementById('qr-modal-content').innerHTML = '<div class="w-10 h-10 border-4 border-indigo-500 border-t-transparent rounded-full animate-spin"></div>';

    try {
        const resp = await fetch(`{{ url('/dashboard/qr-codes') }}/${id}/svg`);
        const data = await resp.json();
        document.getElementById('qr-modal-content').innerHTML = data.svg;
    } catch(e) {
        document.getElementById('qr-modal-content').innerHTML = '<p class="text-red-500 text-sm">Failed to load QR</p>';
    }
}
</script>
@endpush
