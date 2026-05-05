<x-app-layout>
<x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">Register Driver</h2>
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

    <form method="POST" action="{{ route('drivers.store') }}" enctype="multipart/form-data">
    @csrf

    @if($errors->any())
    <div class="bg-red-50 border border-red-200 text-red-700 rounded-xl px-5 py-4 text-sm space-y-1">
        @foreach($errors->all() as $error)
            <p>• {{ $error }}</p>
        @endforeach
    </div>
    @endif

    {{-- Personal Information --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-3 border-b border-gray-100" style="background:#f0faf3;">
            <p class="text-xs font-bold uppercase tracking-widest text-green-700">Personal Information</p>
        </div>
        <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-4">

            <div>
                <label class="block text-xs font-semibold text-gray-500 mb-1">
                    First Name <span class="text-red-400">*</span>
                </label>
                <input type="text" name="first_name" value="{{ old('first_name') }}"
                       class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-400"
                       required>
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-500 mb-1">Middle Name</label>
                <input type="text" name="middle_name" value="{{ old('middle_name') }}"
                       class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-400">
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-500 mb-1">
                    Last Name <span class="text-red-400">*</span>
                </label>
                <input type="text" name="last_name" value="{{ old('last_name') }}"
                       class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-400"
                       required>
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-500 mb-1">
                    Date of Birth <span class="text-red-400">*</span>
                </label>
                <input type="date" name="birth_date" value="{{ old('birth_date') }}"
                       class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-400"
                       required>
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-500 mb-1">
                    Sex <span class="text-red-400">*</span>
                </label>
                <select name="sex"
                        class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-400"
                        required>
                    <option value="">— Select —</option>
                    <option value="Male"   {{ old('sex') == 'Male'   ? 'selected' : '' }}>Male</option>
                    <option value="Female" {{ old('sex') == 'Female' ? 'selected' : '' }}>Female</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-500 mb-1">
                    Civil Status <span class="text-red-400">*</span>
                </label>
                <select name="civil_status"
                        class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-400"
                        required>
                    <option value="">— Select —</option>
                    <option value="Single"  {{ old('civil_status') == 'Single'  ? 'selected' : '' }}>Single</option>
                    <option value="Married" {{ old('civil_status') == 'Married' ? 'selected' : '' }}>Married</option>
                    <option value="Widowed" {{ old('civil_status') == 'Widowed' ? 'selected' : '' }}>Widowed</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-500 mb-1">
                    Contact Number <span class="text-red-400">*</span>
                </label>
                <input type="text" name="contact_number" value="{{ old('contact_number') }}"
                       class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-400"
                       required>
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-500 mb-1">
                    Barangay <span class="text-red-400">*</span>
                </label>
                <input type="text" name="barangay" value="{{ old('barangay') }}"
                       class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-400"
                       required>
            </div>

            <div class="md:col-span-2">
                <label class="block text-xs font-semibold text-gray-500 mb-1">
                    Address <span class="text-red-400">*</span>
                </label>
                <input type="text" name="address" value="{{ old('address') }}"
                       class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-400"
                       required>
            </div>

            <div class="md:col-span-2">
                <label class="block text-xs font-semibold text-gray-500 mb-1">Photo</label>
                <input type="file" name="photo" accept="image/*"
                       class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-400">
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
                <label class="block text-xs font-semibold text-gray-500 mb-1">
                    Full Name <span class="text-red-400">*</span>
                </label>
                <input type="text" name="emergency_contact_name" value="{{ old('emergency_contact_name') }}"
                       class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-red-300"
                       required>
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-500 mb-1">
                    Contact Number <span class="text-red-400">*</span>
                </label>
                <input type="text" name="emergency_contact_number" value="{{ old('emergency_contact_number') }}"
                       class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-red-300"
                       required>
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
                <label class="block text-xs font-semibold text-gray-500 mb-1">
                    Driver's License Number <span class="text-red-400">*</span>
                </label>
                <input type="text" name="license_number" value="{{ old('license_number') }}"
                       class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-400"
                       required>
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-500 mb-1">
                    License Expiration <span class="text-red-400">*</span>
                </label>
                <input type="date" name="license_expiration" value="{{ old('license_expiration') }}"
                       class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-400"
                       required>
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-500 mb-1">
                    TODA / Association <span class="text-red-400">*</span>
                </label>
                <input type="text" name="toda" value="{{ old('toda') }}"
                       class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-400"
                       required>
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-500 mb-1">
                    Body Number <span class="text-red-400">*</span>
                </label>
                <input type="text" name="body_number" value="{{ old('body_number') }}"
                       class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-400"
                       required>
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-500 mb-1">
                    Plate Number <span class="text-red-400">*</span>
                </label>
                <input type="text" name="plate_number" value="{{ old('plate_number') }}"
                       class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-400"
                       required>
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-500 mb-1">
                    Franchise Number <span class="text-red-400">*</span>
                </label>
                <input type="text" name="franchise_number" value="{{ old('franchise_number') }}"
                       class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-400"
                       required>
            </div>

            <div class="md:col-span-2">
                <label class="block text-xs font-semibold text-gray-500 mb-1">
                    Motorcycle Brand / Model <span class="text-red-400">*</span>
                </label>
                <input type="text" name="vehicle_model" value="{{ old('vehicle_model') }}"
                       class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-400"
                       required>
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
                <label class="block text-xs font-semibold text-gray-500 mb-1">
                    ID Issue Date <span class="text-red-400">*</span>
                </label>
                <input type="date" name="id_issue_date" value="{{ old('id_issue_date') }}"
                       class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-400"
                       required>
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-500 mb-1">
                    ID Expiration Date <span class="text-red-400">*</span>
                </label>
                <input type="date" name="id_expiration_date" value="{{ old('id_expiration_date') }}"
                       class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-400"
                       required>
            </div>

        </div>
    </div>

    {{-- Submit --}}
    <div class="flex items-center gap-3 pb-4">
        <button type="submit"
                class="bg-green-600 hover:bg-green-700 text-white text-sm font-semibold px-6 py-2.5 rounded-lg transition shadow-sm">
            Register Driver
        </button>
        <a href="{{ route('drivers.index') }}"
           class="text-sm text-gray-500 hover:text-gray-700 transition">
            Cancel
        </a>
    </div>

    </form>
</div>
</div>
</x-app-layout>