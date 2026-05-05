<x-app-layout>
<x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        {{ isset($user) ? 'Edit Admin' : 'New Admin' }}
    </h2>
</x-slot>

<div class="py-6">
<div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">

    <div class="px-6 py-4 border-b border-gray-100">
        <h3 class="font-bold text-gray-700">{{ isset($user) ? 'Edit Admin Account' : 'Create Admin Account' }}</h3>
        <p class="text-xs text-gray-400 mt-0.5">Set the account details and what this admin is allowed to do.</p>
    </div>

    <form method="POST"
          action="{{ isset($user) ? route('admin.users.update', $user) : route('admin.users.store') }}"
          class="px-6 py-5 space-y-5">
        @csrf
        @if(isset($user)) @method('PATCH') @endif

        @if($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg text-sm">
            <ul class="list-disc list-inside space-y-1">
                @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
            </ul>
        </div>
        @endif

        <div class="grid grid-cols-1 gap-4">
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Full Name</label>
                <input type="text" name="name" value="{{ old('name', $user->name ?? '') }}"
                       class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-400"
                       required>
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Email Address</label>
                <input type="email" name="email" value="{{ old('email', $user->email ?? '') }}"
                       class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-400"
                       required>
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">
                    Password @if(isset($user)) <span class="text-gray-400 font-normal">(leave blank to keep current)</span> @endif
                </label>
                <input type="password" name="password"
                       class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-400"
                       {{ isset($user) ? '' : 'required' }}>
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Confirm Password</label>
                <input type="password" name="password_confirmation"
                       class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-400"
                       {{ isset($user) ? '' : 'required' }}>
            </div>
        </div>

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">Permissions</label>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                @foreach($permissions as $perm)
                <label class="flex items-center gap-3 bg-gray-50 border border-gray-200 rounded-lg px-4 py-3 cursor-pointer hover:bg-green-50 hover:border-green-300 transition">
                    <input type="checkbox"
                           name="perm_{{ $perm }}"
                           class="rounded border-gray-300 text-green-600 focus:ring-green-400"
                           {{ (isset($user) && !empty($user->permissions[$perm])) ? 'checked' : '' }}>
                    <div>
                        <span class="text-sm font-medium text-gray-700 capitalize">{{ str_replace('_', ' ', $perm) }}</span>
                        <p class="text-xs text-gray-400">
                            @if($perm === 'create_drivers') Register new tricycle drivers
                            @elseif($perm === 'edit_drivers') Edit driver information
                            @elseif($perm === 'delete_drivers') Delete driver records
                            @elseif($perm === 'print_ids') Print driver ID cards
                            @elseif($perm === 'change_status') Activate, suspend, or expire drivers
                            @endif
                        </p>
                    </div>
                </label>
                @endforeach
            </div>
        </div>

        <div class="flex items-center gap-3 pt-2 border-t border-gray-100">
            <button type="submit"
                    class="bg-green-600 hover:bg-green-700 text-white font-semibold px-5 py-2 rounded-lg transition text-sm shadow-sm">
                {{ isset($user) ? 'Save Changes' : 'Create Admin' }}
            </button>
            <a href="{{ route('admin.users.index') }}"
               class="border border-gray-300 text-gray-600 hover:text-gray-800 font-semibold px-5 py-2 rounded-lg transition text-sm">
                Cancel
            </a>
        </div>
    </form>

</div>
</div>
</div>
</x-app-layout>