<x-app-layout>
<x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">Driver Information</h2>
</x-slot>

<div class="py-6">
<div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-4">

    <a href="{{ route('drivers.index') }}"
       class="inline-flex items-center gap-1 text-sm text-gray-500 hover:text-green-700 transition">
        <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
        </svg>
        Back to Drivers
    </a>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">

        <div class="h-2" style="background: linear-gradient(90deg, #1a4a2e, #40916c);"></div>

        <div class="p-6 sm:p-8">
            <div class="flex flex-col sm:flex-row gap-6">

                <div class="flex flex-col items-center gap-4 sm:w-40 flex-shrink-0">
                    @if($driver->photo)
                        <img src="{{ asset('storage/'.$driver->photo) }}"
                             onclick="openLightbox(this.src)"
                             class="w-32 h-32 rounded-xl object-cover border-4 border-green-100 shadow-sm cursor-zoom-in hover:opacity-90 transition">
                    @else
                        <div class="w-32 h-32 rounded-xl bg-green-100 flex items-center justify-center text-green-700 font-bold text-4xl shadow-sm">
                            {{ strtoupper(substr($driver->first_name,0,1)) }}{{ strtoupper(substr($driver->last_name,0,1)) }}
                        </div>
                    @endif

                    @if($driver->qr_code)
                        <div class="text-center">
                            <img src="{{ asset('storage/'.$driver->qr_code) }}"
                                 onclick="openLightbox(this.src)"
                                 class="w-28 h-28 rounded-lg border border-gray-200 cursor-zoom-in hover:opacity-90 transition">
                            <p class="text-xs text-gray-400 mt-1">QR Code</p>
                        </div>
                    @endif
                </div>

                <div class="flex-1">
                    <div class="flex items-start justify-between gap-4 mb-4">
                        <div>
                            <h2 class="text-2xl font-bold text-gray-800">
                                {{ $driver->first_name }} {{ $driver->last_name }}
                            </h2>
                            <p class="text-sm text-gray-400">{{ $driver->toda }}</p>
                        </div>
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
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-8 gap-y-3 text-sm">
                        <div class="border-b border-gray-100 pb-2">
                            <p class="text-xs font-semibold uppercase tracking-wider text-green-700 mb-0.5">ID Number</p>
                            <p class="text-gray-800 font-medium">{{ $driver->id_number ?? '—' }}</p>
                        </div>
                        <div class="border-b border-gray-100 pb-2">
                            <p class="text-xs font-semibold uppercase tracking-wider text-green-700 mb-0.5">Body Number</p>
                            <p class="text-gray-800 font-medium">{{ $driver->body_number ?? '—' }}</p>
                        </div>
                        <div class="border-b border-gray-100 pb-2">
                            <p class="text-xs font-semibold uppercase tracking-wider text-green-700 mb-0.5">Plate Number</p>
                            <p class="font-mono font-bold text-gray-800 tracking-widest">{{ $driver->plate_number ?? '—' }}</p>
                        </div>
                        <div class="border-b border-gray-100 pb-2">
                            <p class="text-xs font-semibold uppercase tracking-wider text-green-700 mb-0.5">Barangay</p>
                            <p class="text-gray-800 font-medium">{{ $driver->barangay ?? '—' }}</p>
                        </div>
                        <div class="border-b border-gray-100 pb-2">
                            <p class="text-xs font-semibold uppercase tracking-wider text-green-700 mb-0.5">TODA / Association</p>
                            <p class="text-gray-800 font-medium">{{ $driver->toda ?? '—' }}</p>
                        </div>
                        <div class="border-b border-gray-100 pb-2">
                            <p class="text-xs font-semibold uppercase tracking-wider text-green-700 mb-0.5">Motor Brand / Model</p>
                            <p class="text-gray-800 font-medium">{{ $driver->vehicle_model ?? '—' }}</p>
                        </div>
                        <div class="border-b border-gray-100 pb-2 sm:col-span-2">
                            <p class="text-xs font-semibold uppercase tracking-wider text-green-700 mb-0.5">ID Expiration Date</p>
                            <p class="text-gray-800 font-medium">{{ $driver->id_expiration_date ?? '—' }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="px-6 sm:px-8 py-4 bg-gray-50 border-t border-gray-100 flex items-center gap-3">
            <a href="{{ route('drivers.edit', $driver->id) }}"
               class="bg-yellow-500 hover:bg-yellow-600 text-white text-sm font-semibold px-4 py-2 rounded-lg transition">
                Edit
            </a>
            <a href="{{ route('drivers.print', $driver->id) }}"
               class="bg-green-600 hover:bg-green-700 text-white text-sm font-semibold px-4 py-2 rounded-lg transition">
                Print ID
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
    <button onclick="closeLightbox()"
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