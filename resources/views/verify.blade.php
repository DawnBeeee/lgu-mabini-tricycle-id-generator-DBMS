<x-app-layout>
<x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">QR Verification</h2>
</x-slot>

<div class="py-6">
<div class="max-w-2xl mx-auto sm:px-6 lg:px-8 space-y-4">

    {{-- Verification banner --}}
    @if($driver->status == 'active')
        <div class="flex items-center gap-3 rounded-xl px-5 py-4 bg-green-50 border border-green-200">
            <div class="w-9 h-9 rounded-full bg-green-100 flex items-center justify-center flex-shrink-0">
                <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="#16a34a" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                </svg>
            </div>
            <div>
                <p class="text-sm font-bold text-green-800">Verified — Active Driver</p>
                <p class="text-xs text-green-600">This ID is valid and currently active.</p>
            </div>
        </div>
    @elseif($driver->status == 'expired')
        <div class="flex items-center gap-3 rounded-xl px-5 py-4 bg-red-50 border border-red-200">
            <div class="w-9 h-9 rounded-full bg-red-100 flex items-center justify-center flex-shrink-0">
                <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="#dc2626" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </div>
            <div>
                <p class="text-sm font-bold text-red-800">Expired ID</p>
                <p class="text-xs text-red-600">This driver's ID has expired and is no longer valid.</p>
            </div>
        </div>
    @elseif($driver->status == 'suspended')
        <div class="flex items-center gap-3 rounded-xl px-5 py-4 bg-yellow-50 border border-yellow-200">
            <div class="w-9 h-9 rounded-full bg-yellow-100 flex items-center justify-center flex-shrink-0">
                <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="#d97706" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M12 3a9 9 0 110 18A9 9 0 0112 3z"/>
                </svg>
            </div>
            <div>
                <p class="text-sm font-bold text-yellow-800">Suspended Driver</p>
                <p class="text-xs text-yellow-700">This driver has been suspended by the LGU.</p>
            </div>
        </div>
    @endif

    {{-- Main card --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">

        <div class="h-1.5" style="background: linear-gradient(90deg, #1a4a2e, #40916c);"></div>

        <div class="p-6">
            <div class="flex gap-5 items-start">

                {{-- Photo --}}
                <div class="flex-shrink-0">
                    @if($driver->photo)
                        <img src="{{ asset('storage/'.$driver->photo) }}"
                             onclick="openLightbox(this.src)"
                             class="w-24 h-28 rounded-xl object-cover border-2 border-green-100 shadow-sm cursor-zoom-in hover:opacity-90 transition">
                    @else
                        <div class="w-24 h-28 rounded-xl bg-green-100 flex items-center justify-center text-green-700 font-bold text-2xl shadow-sm">
                            {{ strtoupper(substr($driver->first_name,0,1)) }}{{ strtoupper(substr($driver->last_name,0,1)) }}
                        </div>
                    @endif
                </div>

                {{-- Name + ID --}}
                <div class="flex-1">
                    <h3 class="text-xl font-bold text-gray-800 leading-tight mb-1">
                        {{ $driver->last_name }}, {{ $driver->first_name }}
                        @if($driver->middle_name) {{ $driver->middle_name }} @endif
                    </h3>
                    <p class="text-xs text-gray-400 mb-3">{{ $driver->toda }} &nbsp;·&nbsp; {{ $driver->barangay }}</p>

                    <div class="flex flex-wrap gap-2">
                        @if($driver->status == 'active')
                            <span class="inline-flex items-center gap-1 bg-green-100 text-green-800 text-xs font-semibold px-3 py-1 rounded-full">
                                <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span> Active
                            </span>
                        @elseif($driver->status == 'expired')
                            <span class="inline-flex items-center gap-1 bg-red-100 text-red-700 text-xs font-semibold px-3 py-1 rounded-full">
                                <span class="w-1.5 h-1.5 rounded-full bg-red-500"></span> Expired
                            </span>
                        @elseif($driver->status == 'suspended')
                            <span class="inline-flex items-center gap-1 bg-yellow-100 text-yellow-800 text-xs font-semibold px-3 py-1 rounded-full">
                                <span class="w-1.5 h-1.5 rounded-full bg-yellow-500"></span> Suspended
                            </span>
                        @endif
                        <span class="bg-gray-100 text-gray-600 text-xs font-semibold px-3 py-1 rounded-full">
                            {{ $driver->id_number }}
                        </span>
                    </div>
                </div>

                {{-- QR --}}
                @if($driver->qr_code)
                <div class="flex-shrink-0">
                    <img src="{{ asset('storage/'.$driver->qr_code) }}"
                         onclick="openLightbox(this.src)"
                         class="w-20 h-20 rounded-lg border border-gray-200 cursor-zoom-in hover:opacity-90 transition">
                    <p class="text-center text-xs text-gray-400 mt-1">QR Code</p>
                </div>
                @endif

            </div>
        </div>

        {{-- Info grid --}}
        <div class="border-t border-gray-100 px-6 py-4 grid grid-cols-2 gap-x-8 gap-y-4 text-sm">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-green-700 mb-0.5">Body Number</p>
                <p class="font-semibold text-gray-800">{{ $driver->body_number ?? '—' }}</p>
            </div>
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-green-700 mb-0.5">Plate Number</p>
                <p class="font-mono font-bold text-gray-800 tracking-widest">{{ $driver->plate_number }}</p>
            </div>
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-green-700 mb-0.5">License Number</p>
                <p class="font-semibold text-gray-800">{{ $driver->license_number ?? '—' }}</p>
            </div>
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-green-700 mb-0.5">License Expiration</p>
                <p class="font-semibold text-gray-800">
                    {{ $driver->license_expiration ? \Carbon\Carbon::parse($driver->license_expiration)->format('F d, Y') : '—' }}
                </p>
            </div>
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-green-700 mb-0.5">ID Issue Date</p>
                <p class="font-semibold text-gray-800">
                    {{ $driver->id_issue_date ? \Carbon\Carbon::parse($driver->id_issue_date)->format('F d, Y') : '—' }}
                </p>
            </div>
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-green-700 mb-0.5">ID Expiration</p>
                <p class="font-semibold text-gray-800">
                    {{ $driver->id_expiration_date ? \Carbon\Carbon::parse($driver->id_expiration_date)->format('F d, Y') : '—' }}
                </p>
            </div>
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-green-700 mb-0.5">Vehicle</p>
                <p class="font-semibold text-gray-800">{{ $driver->vehicle_model ?? '—' }}</p>
            </div>
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-green-700 mb-0.5">Franchise Number</p>
                <p class="font-semibold text-gray-800">{{ $driver->franchise_number ?? '—' }}</p>
            </div>
        </div>

        {{-- Footer --}}
        <div class="border-t border-gray-100 bg-gray-50 px-6 py-3 flex items-center justify-between">
            <p class="text-xs text-gray-400">
                Municipality of Mabini — Tricycle Operators &amp; Drivers Office
            </p>
            <a href="{{ route('drivers.index') }}"
               class="text-xs font-semibold text-green-700 hover:text-green-900 transition">
                ← Back to Drivers
            </a>
        </div>

    </div>

</div>
</div>

{{-- Lightbox --}}
<div id="lightbox"
     onclick="closeLightbox()"
     class="hidden fixed inset-0 z-50 flex items-center justify-center"
     style="background:rgba(0,0,0,0.85);">
    <button onclick="closeLightbox(); event.stopPropagation()"
            class="absolute top-4 right-5 text-white text-3xl font-light leading-none hover:opacity-70 transition">✕</button>
    <img id="lightbox-img"
         src=""
         class="max-w-[90vw] max-h-[90vh] rounded-xl shadow-2xl object-contain">
</div>

<script>
function openLightbox(src) {
    document.getElementById('lightbox-img').src = src;
    document.getElementById('lightbox').classList.remove('hidden');
    document.body.style.overflow = 'hidden';
}
function closeLightbox() {
    document.getElementById('lightbox').classList.add('hidden');
    document.body.style.overflow = '';
}
document.addEventListener('keydown', e => { if (e.key === 'Escape') closeLightbox(); });
</script>

</x-app-layout>