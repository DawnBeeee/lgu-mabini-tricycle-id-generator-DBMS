<x-app-layout>
<x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        Drivers
    </h2>
</x-slot>

<div class="py-6">
<div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">

    {{-- Masthead --}}
    <div class="rounded-xl px-6 py-4 flex items-center gap-4"
         style="background: linear-gradient(135deg, #1a4a2e, #2d6a4f);">
        <img src="{{ asset('images/mabini-seal.png') }}"
             class="w-12 h-12 object-contain flex-shrink-0"
             onerror="this.style.display='none'">
        <div class="flex-1">
            <div class="text-white font-bold text-lg leading-tight">Driver Registry</div>
            <div class="text-white/60 text-xs">Municipality of Mabini — Tricycle Operators & Drivers Office</div>
        </div>
        <span class="text-xs font-semibold px-3 py-1 rounded-full tracking-widest"
              style="background:#c8a84b; color:#1a4a2e;">TODA SYSTEM</span>
    </div>

    {{-- Batch print form (hidden) --}}
    <form id="batch-print-form" method="GET" action="{{ route('drivers.print.batch') }}" target="_blank">
        <input type="hidden" name="ids" id="batch-ids">
    </form>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">

        {{-- Filters --}}
        <div class="bg-green-50 border-b border-green-100 px-6 py-4">
            <p class="text-xs font-bold uppercase tracking-widest text-green-700 mb-3">Search & Filter</p>
            <form method="GET" class="flex flex-wrap gap-2 items-center">
                <input type="text" name="search"
                       placeholder="Search name, plate..."
                       value="{{ request('search') }}"
                       class="border border-gray-200 rounded-lg px-3 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-green-400 focus:border-transparent w-56">

                <select name="barangay" class="border border-gray-200 rounded-lg px-3 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-green-400">
                    <option value="">All Barangays</option>
                    @foreach($barangays as $barangay)
                        <option value="{{ $barangay }}" {{ request('barangay') == $barangay ? 'selected' : '' }}>{{ $barangay }}</option>
                    @endforeach
                </select>

                <select name="toda" class="border border-gray-200 rounded-lg px-3 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-green-400">
                    <option value="">All TODA</option>
                    @foreach($todas as $toda)
                        <option value="{{ $toda }}" {{ request('toda') == $toda ? 'selected' : '' }}>{{ $toda }}</option>
                    @endforeach
                </select>

                <select name="vehicle_model" class="border border-gray-200 rounded-lg px-3 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-green-400">
                    <option value="">Motor Brand</option>
                    @foreach($models as $model)
                        <option value="{{ $model }}" {{ request('vehicle_model') == $model ? 'selected' : '' }}>{{ $model }}</option>
                    @endforeach
                </select>

                <select name="status" class="border border-gray-200 rounded-lg px-3 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-green-400">
                    <option value="">All Status</option>
                    <option value="active"    {{ request('status') == 'active'    ? 'selected' : '' }}>Active</option>
                    <option value="expired"   {{ request('status') == 'expired'   ? 'selected' : '' }}>Expired</option>
                    <option value="suspended" {{ request('status') == 'suspended' ? 'selected' : '' }}>Suspended</option>
                </select>

                <button type="submit" class="bg-green-700 hover:bg-green-800 text-white text-sm font-medium px-4 py-1.5 rounded-lg transition">
                    Filter
                </button>
                <a href="{{ route('drivers.index') }}" class="border border-gray-300 hover:border-green-400 text-gray-600 hover:text-green-700 text-sm font-medium px-4 py-1.5 rounded-lg transition">
                    Clear
                </a>
            </form>
        </div>

        {{-- Toolbar --}}
        <div class="px-6 py-3 border-b border-gray-100 flex items-center justify-between">
            <p class="text-sm text-gray-500">
                Showing <strong class="text-green-700">{{ $drivers->count() }}</strong>
                of <strong class="text-gray-700">{{ $drivers->total() }}</strong> drivers
            </p>
            <span id="selected-badge" class="text-xs text-blue-600 font-medium"></span>
            <div class="flex items-center gap-2">
                <button onclick="batchPrint()"
                        class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold px-4 py-2 rounded-lg transition shadow-sm">
                    Print Selected IDs
                </button>
                <button onclick="saveIds([]); location.reload()"
        class="text-xs font-medium text-gray-500 hover:text-gray-700 px-3 py-2 rounded-lg hover:bg-gray-100 transition">
    Clear Selection
</button>
                <a href="{{ route('drivers.create') }}"
                   class="bg-green-600 hover:bg-green-700 text-white text-sm font-semibold px-4 py-2 rounded-lg transition shadow-sm">
                    + Register Driver
                </a>
            </div>
        </div>

        {{-- Table --}}
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b border-green-100">
    <tr>
        <th class="px-4 py-3 w-8">
            <input type="checkbox" id="select-all"
                   class="rounded border-gray-300 text-green-600 focus:ring-green-400">
        </th>
        <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wider text-green-700 w-14">Photo</th>

        {{-- Sortable: Name --}}
        <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wider text-green-700">
            <a href="{{ request()->fullUrlWithQuery(['sort' => 'last_name', 'dir' => request('sort') === 'last_name' && request('dir') === 'asc' ? 'desc' : 'asc']) }}"
               class="inline-flex items-center gap-1 hover:text-green-900 transition">
                Driver
                @if(request('sort') === 'last_name')
                    <span>{{ request('dir') === 'asc' ? '↑' : '↓' }}</span>
                @else
                    <span class="opacity-30">↕</span>
                @endif
            </a>
        </th>

        <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wider text-green-700">Body #</th>
        <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wider text-green-700">Plate</th>

        {{-- Sortable: Barangay --}}
        <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wider text-green-700">
            <a href="{{ request()->fullUrlWithQuery(['sort' => 'barangay', 'dir' => request('sort') === 'barangay' && request('dir') === 'asc' ? 'desc' : 'asc']) }}"
               class="inline-flex items-center gap-1 hover:text-green-900 transition">
                Barangay
                @if(request('sort') === 'barangay')
                    <span>{{ request('dir') === 'asc' ? '↑' : '↓' }}</span>
                @else
                    <span class="opacity-30">↕</span>
                @endif
            </a>
        </th>

        {{-- Sortable: TODA --}}
        <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wider text-green-700">
            <a href="{{ request()->fullUrlWithQuery(['sort' => 'toda', 'dir' => request('sort') === 'toda' && request('dir') === 'asc' ? 'desc' : 'asc']) }}"
               class="inline-flex items-center gap-1 hover:text-green-900 transition">
                TODA
                @if(request('sort') === 'toda')
                    <span>{{ request('dir') === 'asc' ? '↑' : '↓' }}</span>
                @else
                    <span class="opacity-30">↕</span>
                @endif
            </a>
        </th>

        {{-- Sortable: Motor --}}
        <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wider text-green-700">
            <a href="{{ request()->fullUrlWithQuery(['sort' => 'vehicle_model', 'dir' => request('sort') === 'vehicle_model' && request('dir') === 'asc' ? 'desc' : 'asc']) }}"
               class="inline-flex items-center gap-1 hover:text-green-900 transition">
                Motor
                @if(request('sort') === 'vehicle_model')
                    <span>{{ request('dir') === 'asc' ? '↑' : '↓' }}</span>
                @else
                    <span class="opacity-30">↕</span>
                @endif
            </a>
        </th>

        <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wider text-green-700">Status</th>

        {{-- Sortable: Date Registered --}}
        <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wider text-green-700">
            <a href="{{ request()->fullUrlWithQuery(['sort' => 'created_at', 'dir' => request('sort') === 'created_at' && request('dir') === 'asc' ? 'desc' : 'asc']) }}"
               class="inline-flex items-center gap-1 hover:text-green-900 transition">
                Actions
                @if(request('sort') === 'created_at')
                    <span>{{ request('dir') === 'asc' ? '↑' : '↓' }}</span>
                @else
                    <span class="opacity-30">↕</span>
                @endif
            </a>
        </th>
    </tr>
</thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($drivers as $driver)
                    <tr class="hover:bg-green-50/50 transition-colors">

                        {{-- Checkbox --}}
                        <td class="px-4 py-3">
                            <input type="checkbox" class="driver-checkbox rounded border-gray-300 text-green-600 focus:ring-green-400"
                                   value="{{ $driver->id }}">
                        </td>

                        {{-- Photo --}}
                        <td class="px-4 py-3">
                            @if($driver->photo)
                                <img src="{{ asset('storage/'.$driver->photo) }}"
                                     class="w-10 h-10 rounded-lg object-cover border-2 border-green-100">
                            @else
                                <div class="w-10 h-10 rounded-lg bg-green-100 flex items-center justify-center text-green-700 font-bold text-sm">
                                    {{ strtoupper(substr($driver->first_name,0,1)) }}{{ strtoupper(substr($driver->last_name,0,1)) }}
                                </div>
                            @endif
                        </td>

                        {{-- Name --}}
                        <td class="px-4 py-3">
                            <div class="font-semibold text-gray-800">{{ $driver->last_name }}, {{ $driver->first_name }}</div>
                            <div class="text-xs text-gray-400">{{ $driver->toda }}</div>
                        </td>

                        <td class="px-4 py-3 text-gray-500">{{ $driver->body_number ?? '—' }}</td>

                        {{-- Plate --}}
                        <td class="px-4 py-3">
                            <span class="font-mono text-xs font-bold tracking-widest bg-gray-100 border border-gray-200 text-gray-700 px-2 py-1 rounded">
                                {{ $driver->plate_number }}
                            </span>
                        </td>

                        <td class="px-4 py-3 text-gray-500 text-xs">{{ $driver->barangay }}</td>
                        <td class="px-4 py-3 text-gray-500 text-xs">{{ $driver->toda }}</td>
                        <td class="px-4 py-3 text-gray-500 text-xs">{{ $driver->vehicle_model }}</td>

                        {{-- Status --}}
                        <td class="px-4 py-3">
                            @if($driver->status == 'active')
                                <span class="inline-flex items-center gap-1 bg-green-100 text-green-800 text-xs font-semibold px-2.5 py-1 rounded-full">
                                    <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span> Active
                                </span>
                            @elseif($driver->status == 'expired')
                                <span class="inline-flex items-center gap-1 bg-red-100 text-red-700 text-xs font-semibold px-2.5 py-1 rounded-full">
                                    <span class="w-1.5 h-1.5 rounded-full bg-red-500"></span> Expired
                                </span>
                            @elseif($driver->status == 'suspended')
                                <span class="inline-flex items-center gap-1 bg-yellow-100 text-yellow-800 text-xs font-semibold px-2.5 py-1 rounded-full">
                                    <span class="w-1.5 h-1.5 rounded-full bg-yellow-500"></span> Suspended
                                </span>
                            @endif
                        </td>

                        {{-- Actions --}}
<td class="px-4 py-3">
    <div class="flex items-center gap-1 flex-wrap">
        <a href="{{ route('drivers.show', $driver->id) }}"
           class="text-xs font-medium text-green-700 hover:bg-green-100 px-2 py-1 rounded transition">View</a>

        @if(auth()->user()->hasPermission('edit_drivers'))
        <a href="{{ route('drivers.edit', $driver->id) }}"
           class="text-xs font-medium text-yellow-700 hover:bg-yellow-100 px-2 py-1 rounded transition">Edit</a>
        @endif

        @if(auth()->user()->hasPermission('print_ids'))
        <a href="{{ route('drivers.print', $driver->id) }}"
           class="text-xs font-medium text-blue-600 hover:bg-blue-100 px-2 py-1 rounded transition">Print ID</a>
        @endif

        @if(auth()->user()->hasPermission('change_status'))
            @if($driver->status !== 'active')
                <form method="POST" action="{{ route('drivers.activate', $driver->id) }}" class="inline m-0">
                    @csrf @method('PATCH')
                    <button class="text-xs font-medium text-green-600 hover:bg-green-100 px-2 py-1 rounded transition">Activate</button>
                </form>
            @endif
            @if($driver->status !== 'suspended')
                <form method="POST" action="{{ route('drivers.suspend', $driver->id) }}" class="inline m-0">
                    @csrf @method('PATCH')
                    <button class="text-xs font-medium text-yellow-600 hover:bg-yellow-100 px-2 py-1 rounded transition">Suspend</button>
                </form>
            @endif
            @if($driver->status !== 'expired')
                <form method="POST" action="{{ route('drivers.expire', $driver->id) }}" class="inline m-0">
                    @csrf @method('PATCH')
                    <button class="text-xs font-medium text-orange-600 hover:bg-orange-100 px-2 py-1 rounded transition">Expire</button>
                </form>
            @endif
        @endif

        @if(auth()->user()->hasPermission('delete_drivers'))
            <form method="POST" action="{{ route('drivers.destroy', $driver->id) }}"
                  onsubmit="return confirm('Delete this driver?')" class="inline m-0">
                @csrf @method('DELETE')
                <button class="text-xs font-medium text-red-600 hover:bg-red-100 px-2 py-1 rounded transition">Delete</button>
            </form>
        @else
            <button onclick="openPinModal({{ $driver->id }})"
                    class="text-xs font-medium text-red-400 hover:bg-red-50 px-2 py-1 rounded transition">
                Delete
            </button>
        @endif
    </div>
</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="10" class="text-center py-16 text-gray-400">
                            <svg class="mx-auto mb-3 opacity-30" width="40" height="40" viewBox="0 0 32 32" fill="none">
                                <circle cx="9" cy="24" r="4" stroke="#2d6a4f" stroke-width="1.8"/>
                                <circle cx="25" cy="24" r="4" stroke="#2d6a4f" stroke-width="1.8"/>
                                <path d="M5 20 L9 10 L20 10 L26 20" stroke="#2d6a4f" stroke-width="1.8" stroke-linejoin="round"/>
                                <rect x="14" y="8" width="8" height="8" rx="1" stroke="#2d6a4f" stroke-width="1.4"/>
                            </svg>
                            No drivers found.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
@if($drivers->hasPages())
<div class="px-6 py-4 border-t border-gray-100 bg-gray-50">
    <div class="flex items-center justify-between">
        <p class="text-sm text-gray-500">
            Page {{ $drivers->currentPage() }} of {{ $drivers->lastPage() }}
        </p>
        <div class="flex items-center gap-1">
            {{-- Previous --}}
            @if($drivers->onFirstPage())
                <span class="px-3 py-1.5 text-sm text-gray-300 border border-gray-200 rounded-lg cursor-not-allowed">← Prev</span>
            @else
                <a href="{{ $drivers->previousPageUrl() }}&{{ http_build_query(request()->except('page')) }}"
                   class="px-3 py-1.5 text-sm text-gray-600 border border-gray-200 rounded-lg hover:bg-gray-100 transition">← Prev</a>
            @endif

            {{-- Page numbers --}}
            @foreach($drivers->getUrlRange(max(1, $drivers->currentPage()-2), min($drivers->lastPage(), $drivers->currentPage()+2)) as $page => $url)
                @if($page == $drivers->currentPage())
                    <span class="px-3 py-1.5 text-sm font-semibold text-white rounded-lg"
                          style="background:#1a4a2e;">{{ $page }}</span>
                @else
                    <a href="{{ $url }}&{{ http_build_query(request()->except('page')) }}"
                       class="px-3 py-1.5 text-sm text-gray-600 border border-gray-200 rounded-lg hover:bg-gray-100 transition">{{ $page }}</a>
                @endif
            @endforeach

            {{-- Next --}}
            @if($drivers->hasMorePages())
                <a href="{{ $drivers->nextPageUrl() }}&{{ http_build_query(request()->except('page')) }}"
                   class="px-3 py-1.5 text-sm text-gray-600 border border-gray-200 rounded-lg hover:bg-gray-100 transition">Next →</a>
            @else
                <span class="px-3 py-1.5 text-sm text-gray-300 border border-gray-200 rounded-lg cursor-not-allowed">Next →</span>
            @endif
        </div>
    </div>
</div>
@endif

    </div>
</div>
</div>

<script>
const STORAGE_KEY = 'selected_driver_ids';

// Load previously selected IDs from localStorage
function getStoredIds() {
    return JSON.parse(localStorage.getItem(STORAGE_KEY) || '[]');
}

function saveIds(ids) {
    localStorage.setItem(STORAGE_KEY, JSON.stringify(ids));
}

function addId(id) {
    const ids = getStoredIds();
    if (!ids.includes(id)) ids.push(id);
    saveIds(ids);
}

function removeId(id) {
    saveIds(getStoredIds().filter(i => i !== id));
}

function updateBadge() {
    const count = getStoredIds().length;
    const badge = document.getElementById('selected-badge');
    if (badge) badge.textContent = count > 0 ? count + ' selected across all pages' : '';
}

// On page load, restore checkboxes for IDs visible on this page
document.addEventListener('DOMContentLoaded', function () {
    const stored = getStoredIds();
    document.querySelectorAll('.driver-checkbox').forEach(cb => {
        if (stored.includes(cb.value)) cb.checked = true;
    });
    updateBadge();
});

// Track checkbox changes
document.querySelectorAll('.driver-checkbox').forEach(cb => {
    cb.addEventListener('change', function () {
        if (this.checked) addId(this.value);
        else removeId(this.value);
        updateBadge();

        // Update select-all state
        const all = document.querySelectorAll('.driver-checkbox');
        const checked = document.querySelectorAll('.driver-checkbox:checked');
        document.getElementById('select-all').checked = all.length === checked.length;
    });
});

// Select all on current page
document.getElementById('select-all').addEventListener('change', function () {
    document.querySelectorAll('.driver-checkbox').forEach(cb => {
        cb.checked = this.checked;
        if (this.checked) addId(cb.value);
        else removeId(cb.value);
    });
    updateBadge();
});

// Batch print — uses stored IDs across all pages
function batchPrint() {
    const ids = getStoredIds();
    if (ids.length === 0) {
        alert('Please select at least one driver to print.');
        return;
    }
    if (!confirm('Print IDs for ' + ids.length + ' selected driver(s)?')) return;
    document.getElementById('batch-ids').value = ids.join(',');
    document.getElementById('batch-print-form').submit();
    // Clear after printing
    saveIds([]);
}

// Batch delete
function batchDelete() {
    const ids = getStoredIds();
    if (ids.length === 0) return;
    if (!confirm('Permanently delete ' + ids.length + ' driver(s)? This cannot be undone.')) return;
    document.getElementById('batch-delete-ids').value = ids.join(',');
    document.getElementById('batch-delete-form').submit();
    saveIds([]);
}

function batchDeletePin() {
    const ids = getStoredIds();
    if (ids.length === 0) return;
    document.getElementById('batch-pin-ids').value = ids.join(',');
    document.getElementById('batch-pin-modal').classList.remove('hidden');
    setTimeout(() => document.querySelector('#batch-pin-modal input[name="pin"]').focus(), 100);
}

function closeBatchPinModal() {
    document.getElementById('batch-pin-modal').classList.add('hidden');
    document.querySelector('#batch-pin-modal input[name="pin"]').value = '';
}
</script>

</x-app-layout>