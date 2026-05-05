<x-app-layout>
<x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">Admin Users</h2>
</x-slot>

<div class="py-6">
<div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-4">

    <div class="flex items-center justify-between">
        <div>
            <h3 class="font-bold text-gray-800 text-lg">Admin Accounts</h3>
            <p class="text-xs text-gray-400 mt-0.5">Manage what each admin can do in the system.</p>
        </div>
        <a href="{{ route('admin.users.create') }}"
           class="bg-green-600 hover:bg-green-700 text-white text-sm font-semibold px-4 py-2 rounded-lg transition shadow-sm">
            + New Admin
        </a>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-100">
                <tr>
                    <th class="px-5 py-3 text-left text-xs font-bold uppercase tracking-wider text-green-700">Name</th>
                    <th class="px-5 py-3 text-left text-xs font-bold uppercase tracking-wider text-green-700">Email</th>
                    <th class="px-5 py-3 text-left text-xs font-bold uppercase tracking-wider text-green-700">Permissions</th>
                    <th class="px-5 py-3 text-left text-xs font-bold uppercase tracking-wider text-green-700">Status</th>
                    <th class="px-5 py-3 text-left text-xs font-bold uppercase tracking-wider text-green-700">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($users as $user)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-5 py-4">
                        <div class="font-semibold text-gray-800">{{ $user->name }}</div>
                        @if($user->isSuperAdmin())
                            <span class="text-xs font-semibold" style="color:#c8a84b;">Super Admin</span>
                        @endif
                    </td>
                    <td class="px-5 py-4 text-gray-500 text-xs">{{ $user->email }}</td>
                    <td class="px-5 py-4">
                        @if($user->isSuperAdmin())
                            <span class="text-xs bg-yellow-100 text-yellow-700 font-semibold px-2 py-1 rounded-full">All permissions</span>
                        @elseif($user->permissions)
                            <div class="flex flex-wrap gap-1">
                                @foreach($user->permissions as $perm => $val)
                                    @if($val)
                                    <span class="text-xs bg-green-100 text-green-700 font-medium px-2 py-0.5 rounded-full">
                                        {{ str_replace('_', ' ', $perm) }}
                                    </span>
                                    @endif
                                @endforeach
                                @if(!in_array(true, $user->permissions))
                                    <span class="text-xs text-gray-400">No permissions</span>
                                @endif
                            </div>
                        @else
                            <span class="text-xs text-red-400">Deactivated</span>
                        @endif
                    </td>
                    <td class="px-5 py-4">
                        @if($user->permissions !== null)
                            <span class="inline-flex items-center gap-1 bg-green-100 text-green-700 text-xs font-semibold px-2.5 py-1 rounded-full">
                                <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span> Active
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1 bg-red-100 text-red-600 text-xs font-semibold px-2.5 py-1 rounded-full">
                                <span class="w-1.5 h-1.5 rounded-full bg-red-500"></span> Deactivated
                            </span>
                        @endif
                    </td>
                    <td class="px-5 py-4">
                        @if(!$user->isSuperAdmin())
                        <div class="flex items-center gap-2">
                            <a href="{{ route('admin.users.edit', $user) }}"
                               class="text-xs font-medium text-yellow-700 hover:bg-yellow-100 px-2 py-1 rounded transition">Edit</a>

                            <form method="POST" action="{{ route('admin.users.toggle', $user) }}" class="inline">
                                @csrf @method('PATCH')
                                <button class="text-xs font-medium px-2 py-1 rounded transition
                                    {{ $user->permissions !== null ? 'text-orange-600 hover:bg-orange-100' : 'text-green-600 hover:bg-green-100' }}">
                                    {{ $user->permissions !== null ? 'Deactivate' : 'Reactivate' }}
                                </button>
                            </form>

                            <form method="POST" action="{{ route('admin.users.destroy', $user) }}"
                                  onsubmit="return confirm('Permanently delete {{ $user->name }}?')" class="inline">
                                @csrf @method('DELETE')
                                <button class="text-xs font-medium text-red-600 hover:bg-red-100 px-2 py-1 rounded transition">Delete</button>
                            </form>
                        </div>
                        @else
                            <span class="text-xs text-gray-300">—</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-12 text-gray-400 text-sm">
                        No admin accounts yet. Create one to get started.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>
</div>
</x-app-layout>