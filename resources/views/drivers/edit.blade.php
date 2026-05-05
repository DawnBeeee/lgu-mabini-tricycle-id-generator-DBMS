<x-app-layout>
<x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Driver</h2>
</x-slot>

<div class="py-6">
<div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-4">

    <a href="{{ route('drivers.show', $driver->id) }}"
       class="inline-flex items-center gap-1 text-sm text-gray-500 hover:text-green-700 transition">
        <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
        </svg>
        Back to Driver
    </a>

    <form method="POST" action="{{ route('drivers.update', $driver->id) }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    {{-- Validation errors --}}
    @if($errors->any())
    <div class="bg-red-50 border border-red-200 text-red-700 rounded-xl px-5 py-4 text-sm space-y-1">
        @foreach($errors->all() as $error)
            <p>• {{ $error }}</p>
        @endforeach
    </div>
    @endif

    {{-- Success message --}}
    @if(session('success'))
    <div class="bg-green-50 border border-green-200 text-green-700 rounded-xl px-5 py-4 text-sm">
        {{ session('success') }}
    </div>
    @endif

    {{-- Personal Information --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-3 border-b border-gray-100" style="background:#f0faf3;">
            <p class="text-xs font-bold uppercase tracking-widest text-green-700">Personal Information</p>
        </div>
        <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-4">

            <div>
                <label class="block text-xs font-semibold text-gray-500 mb-1">First Name <span class="text-red-400">*</span></label>
                <input type="text" name="first_name"
                       value="{{ old('first_name', $driver->first_name) }}"
                       class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-400" required>
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-500 mb-1">Middle Name</label>
                <input type="text" name="middle_name"
                       value="{{ old('middle_name', $driver->middle_name) }}"
                       class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-400">
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-500 mb-1">Last Name <span class="text-red-400">*</span></label>
                <input type="text" name="last_name"
                       value="{{ old('last_name', $driver->last_name) }}"
                       class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-400" required>
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-500 mb-1">Date of Birth</label>
                <input type="date" name="birth_date"
                       value="{{ old('birth_date', $driver->birth_date) }}"
                       class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-400">
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-500 mb-1">Sex</label>
                <select name="sex" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-400">
                    <option value="">— Select —</option>
                    <option value="Male"   {{ old('sex', $driver->sex) == 'Male'   ? 'selected' : '' }}>Male</option>
                    <option value="Female" {{ old('sex', $driver->sex) == 'Female' ? 'selected' : '' }}>Female</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-500 mb-1">Civil Status</label>
                <select name="civil_status" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-400">
                    <option value="">— Select —</option>
                    <option value="Single"  {{ old('civil_status', $driver->civil_status) == 'Single'  ? 'selected' : '' }}>Single</option>
                    <option value="Married" {{ old('civil_status', $driver->civil_status) == 'Married' ? 'selected' : '' }}>Married</option>
                    <option value="Widowed" {{ old('civil_status', $driver->civil_status) == 'Widowed' ? 'selected' : '' }}>Widowed</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-500 mb-1">Contact Number</label>
                <input type="text" name="contact_number"
                       value="{{ old('contact_number', $driver->contact_number) }}"
                       class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-400">
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-500 mb-1">Barangay</label>
                <input type="text" name="barangay"
                       value="{{ old('barangay', $driver->barangay) }}"
                       class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-400">
            </div>

            <div class="md:col-span-2">
                <label class="block text-xs font-semibold text-gray-500 mb-1">Address</label>
                <input type="text" name="address"
                       value="{{ old('address', $driver->address) }}"
                       class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-400">
            </div>

            {{-- Photo --}}
            <div class="md:col-span-2">
                <label class="block text-xs font-semibold text-gray-500 mb-2">Photo</label>
                <div class="flex items-center gap-4">
                    @if($driver->photo)
                        <img src="{{ asset('storage/' . $driver->photo) }}"
                             class="w-16 h-16 rounded-lg object-cover border-2 border-green-100">
                    @else
                        <div class="w-16 h-16 rounded-lg bg-green-100 flex items-center justify-center text-green-700 font-bold text-lg">
                            {{ strtoupper(substr($driver->first_name,0,1)) }}{{ strtoupper(substr($driver->last_name,0,1)) }}
                        </div>
                    @endif
                    <div class="flex-1">
                        <input type="file" name="photo" accept="image/*"
                               class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-400">
                        <p class="text-xs text-gray-400 mt-1">Leave empty to keep current photo.</p>
                    </div>
                </div>
            </div>

        </div>
    </div>

    {{-- Emergency Contact --}}
    <div class="bg-white rounded-xl shadow-sm border border-red-100 overflow-hidden">
        <div class="px-6 py-3 border-b border-red-100 bg-red-50">
            <p class="text-xs font-bold uppercase tracking-widest text-red-500">Emergency Contact</p>
        </div>
        <div class="p-6 grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block text-xs font-semibold text-gray-500 mb-1">Full Name</label>
                <input type="text" name="emergency_contact_name"
                       value="{{ old('emergency_contact_name', $driver->emergency_contact_name) }}"
                       class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-red-300">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-500 mb-1">Contact Number</label>
                <input type="text" name="emergency_contact_number"
                       value="{{ old('emergency_contact_number', $driver->emergency_contact_number) }}"
                       class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-red-300">
            </div>
        </div>
    </div>

    {{-- Driver & License Information --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-3 border-b border-gray-100" style="background:#f0faf3;">
            <p class="text-xs font-bold uppercase tracking-widest text-green-700">Driver & License Information</p>
        </div>
        <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-4">

            <div>
                <label class="block text-xs font-semibold text-gray-500 mb-1">Driver's License Number</label>
                <input type="text" name="license_number"
                       value="{{ old('license_number', $driver->license_number) }}"
                       class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-400">
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-500 mb-1">License Expiration</label>
                <input type="date" name="license_expiration"
                       value="{{ old('license_expiration', $driver->license_expiration) }}"
                       class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-400">
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-500 mb-1">TODA / Association</label>
                <input type="text" name="toda"
                       value="{{ old('toda', $driver->toda) }}"
                       class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-400">
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-500 mb-1">Body Number <span class="text-red-400">*</span></label>
                <input type="text" name="body_number"
                       value="{{ old('body_number', $driver->body_number) }}"
                       class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-400" required>
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-500 mb-1">Plate Number <span class="text-red-400">*</span></label>
                <input type="text" name="plate_number"
                       value="{{ old('plate_number', $driver->plate_number) }}"
                       class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-400" required>
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-500 mb-1">Franchise Number</label>
                <input type="text" name="franchise_number"
                       value="{{ old('franchise_number', $driver->franchise_number) }}"
                       class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-400">
            </div>

            <div class="md:col-span-2">
                <label class="block text-xs font-semibold text-gray-500 mb-1">Motorcycle Brand / Model</label>
                <input type="text" name="vehicle_model"
                       value="{{ old('vehicle_model', $driver->vehicle_model) }}"
                       class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-400">
            </div>

        </div>
    </div>

    {{-- ID Information --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-3 border-b border-gray-100" style="background:#f0faf3;">
            <p class="text-xs font-bold uppercase tracking-widest text-green-700">ID Information</p>
        </div>
        <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-4">

            <div>
                <label class="block text-xs font-semibold text-gray-500 mb-1">ID Issue Date</label>
                <input type="date" name="id_issue_date"
                       value="{{ old('id_issue_date', $driver->id_issue_date) }}"
                       class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-400">
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-500 mb-1">ID Expiration Date</label>
                <input type="date" name="id_expiration_date"
                       value="{{ old('id_expiration_date', $driver->id_expiration_date) }}"
                       class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-400">
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-500 mb-1">Status</label>
                <select name="status" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-400">
                    <option value="active"    {{ old('status', $driver->status) == 'active'    ? 'selected' : '' }}>Active</option>
                    <option value="expired"   {{ old('status', $driver->status) == 'expired'   ? 'selected' : '' }}>Expired</option>
                    <option value="suspended" {{ old('status', $driver->status) == 'suspended' ? 'selected' : '' }}>Suspended</option>
                </select>
            </div>

        </div>
    </div>

    {{-- Submit --}}
    <div class="flex items-center gap-3 pb-4">
        <button type="submit"
                class="bg-yellow-500 hover:bg-yellow-600 text-white text-sm font-semibold px-6 py-2.5 rounded-lg transition shadow-sm">
            Update Driver
        </button>
        <a href="{{ route('drivers.show', $driver->id) }}"
           class="text-sm text-gray-500 hover:text-gray-700 transition">
            Cancel
        </a>
    </div>

    </form>
</div>
</div>
</x-app-layout>