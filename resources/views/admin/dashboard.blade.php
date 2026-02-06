<x-app-layout>
    <div class="p-6 md:p-8">
        @if (request()->query('verified') == 1)
            <div class="mb-6 p-4 bg-green-100 border border-green-200 text-green-800 rounded-xl shadow-sm">
                <div class="flex items-center">
                    <svg class="w-5 h-5 mr-2 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                    </svg>
                    <span>Verification successful. Click <a href="{{ url('/') }}" class="underline font-bold hover:text-green-900">here</a> for the main page.</span>
                </div>
            </div>
        @endif

        <div class="mb-8">
            <h2 class="text-3xl font-extrabold text-slate-800">Welcome Back!</h2>
            <p class="text-slate-500">Managing **EduOkul** is easier than ever.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
            <div class="admin-card p-6 bg-white border border-slate-100">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-slate-500 font-bold uppercase tracking-wider">Active Sections</p>
                        <h3 class="text-3xl font-black text-blue-700 mt-1">{{ $stats['contents_count'] ?? 0 }}</h3>
                    </div>
                    <div class="p-4 bg-blue-50 text-blue-600 rounded-2xl">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                    </div>
                </div>
            </div>

            <div class="admin-card p-6 bg-white border border-slate-100">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-slate-500 font-bold uppercase tracking-wider">Configurations</p>
                        <h3 class="text-3xl font-black text-blue-700 mt-1">{{ $stats['settings_count'] ?? 0 }}</h3>
                    </div>
                    <div class="p-4 bg-blue-50 text-blue-600 rounded-2xl">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path></svg>
                    </div>
                </div>
            </div>
        </div>

        <div class="admin-card bg-gradient-to-r from-blue-700 to-blue-800 p-8 text-white flex flex-col md:flex-row justify-between items-center shadow-lg shadow-blue-200 rounded-3xl">
            <div class="text-center md:text-left mb-6 md:mb-0">
                <h4 class="text-2xl font-bold">Quick Start</h4>
                <p class="opacity-90 text-lg">Update your landing page content in seconds.</p>
            </div>
            <a href="{{ route('admin.contents.index') }}" class="px-8 py-4 bg-white text-blue-700 font-bold rounded-xl hover:bg-slate-50 transition transform hover:-translate-y-1 shadow-md">
                Go to Content Manager
            </a>
        </div>
    </div>
</x-app-layout>