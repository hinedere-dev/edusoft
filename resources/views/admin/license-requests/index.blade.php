<x-app-layout>
    <div class="p-6 md:p-8">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
            <div>
                <h2 class="text-3xl font-extrabold text-slate-800">License Extension Requests</h2>
                <p class="text-slate-500">Review and approve requests from trial users.</p>
            </div>
        </div>

        @if(session('success'))
            <div class="mb-6 p-4 bg-green-50 border-l-4 border-green-500 text-green-700 font-medium rounded-r-lg">
                {{ session('success') }}
            </div>
        @endif

        @if(session('info'))
            <div class="mb-6 p-4 bg-blue-50 border-l-4 border-blue-500 text-blue-700 font-medium rounded-r-lg">
                {{ session('info') }}
            </div>
        @endif

        <div class="admin-card bg-white border border-slate-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-100">
                            <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-slate-500">User</th>
                            <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-slate-500">School Info</th>
                            <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-slate-500">License Status</th>
                            <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-slate-500">Expiry</th>
                            <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-slate-500 text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @forelse($users as $user)
                            <tr class="hover:bg-slate-50/50 transition-colors">
                                <td class="px-6 py-4">
                                    <div class="font-bold text-slate-700">{{ $user->name }}</div>
                                    <div class="text-xs text-slate-400">{{ $user->email }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex flex-col gap-1">
                                        <span class="px-3 py-1 bg-blue-50 text-blue-700 text-xs font-bold rounded-full w-fit">
                                            {{ $user->school_name ?? 'N/A' }}
                                        </span>
                                        @if($user->school_address)
                                            <div class="text-[10px] text-slate-400 mt-1 max-w-[200px] truncate" title="{{ $user->school_address }}">
                                                <i class="fas fa-map-marker-alt mr-1"></i> {{ $user->school_address }}
                                            </div>
                                        @endif
                                        @if($user->phone)
                                            <div class="text-xs text-slate-500 flex items-center gap-1 mt-1">
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                                                </svg>
                                                {{ $user->phone }}
                                            </div>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex flex-col gap-1">
                                        <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase w-fit {{ 
                                            $user->license_status == 'pending_extension' ? 'bg-orange-100 text-orange-700' : (
                                            $user->license_status == 'active' ? 'bg-green-100 text-green-700' : 'bg-slate-100 text-slate-700')
                                        }}">
                                            {{ str_replace('_', ' ', $user->license_status) }}
                                        </span>
                                        
                                        @if(!$user->is_active)
                                            <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase w-fit bg-red-100 text-red-700">
                                                Suspended
                                            </span>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-sm text-slate-600">
                                    {{ $user->license_expires_at ? $user->license_expires_at->format('Y-m-d') : 'No Expiry' }}
                                    <span class="block text-xs {{ $user->remaining_days > 5 ? 'text-slate-400' : 'text-orange-500' }} font-medium">
                                        ({{ $user->remaining_days }} days left)
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-xs">
                                    <div class="flex flex-wrap justify-center gap-2">
                                        @if($user->license_status == 'pending_extension')
                                            <form action="{{ route('admin.licenses.extend', $user->id) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="px-3 py-1.5 bg-green-600 hover:bg-green-700 text-white font-bold rounded shadow-sm">
                                                    Extend for 1 year
                                                </button>
                                            </form>
                                        @endif

                                        <form action="{{ route('admin.licenses.toggle', $user->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="px-3 py-1.5 border {{ $user->is_active ? 'border-red-200 text-red-600 hover:bg-red-50' : 'border-blue-200 text-blue-600 hover:bg-blue-50' }} font-bold rounded">
                                                {{ $user->is_active ? 'Suspend' : 'Activate' }}
                                            </button>
                                        </form>

                                        <form action="{{ route('admin.licenses.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to permanently delete this user? This action cannot be undone.');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-3 py-1.5 bg-red-50 text-red-600 border border-red-100 hover:bg-red-100 font-bold rounded">
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center">
                                    <div class="flex flex-col items-center">
                                        <div class="p-4 bg-slate-50 text-slate-300 rounded-full mb-4">
                                            <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                                            </svg>
                                        </div>
                                        <h3 class="text-lg font-bold text-slate-400">No pending requests</h3>
                                        <p class="text-slate-300">All license requests have been processed.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
