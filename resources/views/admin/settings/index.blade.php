<x-app-layout>
    {{-- نعتمد على ملف CSS الموحد لضمان تناسق الحقول --}}
    <link rel="stylesheet" href="{{ asset('css/admin-style.css') }}">

    <div class="py-12 bg-slate-50 min-h-screen">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            
            <div class="mb-8 flex justify-between items-end">
                <div>
                    <h2 class="text-3xl font-black text-slate-800 tracking-tight">Global Site Settings</h2>
                    <p class="text-slate-500 text-sm mt-1 font-medium">Update your website branding and contact information.</p>
                </div>
                {{-- أيقونة تدل على الإعدادات لإضافة لمسة جمالية --}}
                <div class="hidden md:block p-3 bg-white rounded-2xl shadow-sm border border-slate-100">
                    <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                </div>
            </div>

            @if(session('success'))
                <div class="mb-6 p-4 bg-green-50 border-l-4 border-green-500 text-green-700 rounded-r-xl font-bold flex items-center shadow-sm">
                    <svg class="w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                    {{ session('success') }}
                </div>
            @endif

            <div class="admin-card p-8 bg-white overflow-hidden">
                <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data" class="space-y-10">
                    @csrf
                    
                    <section>
                        <div class="flex items-center space-x-3 mb-6 border-b border-slate-50 pb-4">
                            <span class="bg-blue-600 text-white w-8 h-8 rounded-lg flex items-center justify-center font-black text-sm shadow-md shadow-blue-100">1</span>
                            <h3 class="text-lg font-black text-slate-800 uppercase tracking-tight">Branding & Identity</h3>
                        </div>

                        <div class="grid grid-cols-1 gap-8">
                            {{-- Site Name Input --}}
                            <div class="form-group max-w-lg">
                                <label for="site_name">Site Name</label>
                                <input type="text" name="site_name" id="site_name" value="{{ $settings['site_name'] ?? '' }}" placeholder="Enter website name">
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                                {{-- Logo Upload Section --}}
                                <div class="space-y-3">
                                    <label>Website Logo</label>
                                    <input type="file" name="logo" class="block w-full text-sm text-slate-500 file:mr-4 file:py-2.5 file:px-6 file:rounded-xl file:border-0 file:text-sm file:font-bold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 transition shadow-sm">
                                    
                                    <div class="relative p-6 border-2 border-dashed border-slate-200 rounded-3xl bg-slate-50/50 flex flex-col items-center justify-center min-h-[160px] group hover:border-blue-300 transition-colors">
                                        @if(isset($settings['logo']) && $settings['logo'])
                                            <img src="{{ asset('storage/' . $settings['logo']) }}" class="h-24 object-contain drop-shadow-md" alt="Logo">
                                            <div class="mt-3 flex items-center space-x-1">
                                                <span class="w-2 h-2 rounded-full bg-green-500 animate-pulse"></span>
                                                <p class="text-[10px] text-green-600 font-black uppercase">Active Logo</p>
                                            </div>
                                        @else
                                            <p class="text-slate-400 text-xs italic">No logo uploaded yet</p>
                                        @endif
                                    </div>
                                </div>

                                {{-- Favicon Upload Section --}}
                                <div class="space-y-3">
                                    <label>Site Favicon</label>
                                    <input type="file" name="favicon" class="block w-full text-sm text-slate-500 file:mr-4 file:py-2.5 file:px-6 file:rounded-xl file:border-0 file:text-sm file:font-bold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 transition shadow-sm">
                                    
                                    <div class="relative p-6 border-2 border-dashed border-slate-200 rounded-3xl bg-slate-50/50 flex flex-col items-center justify-center min-h-[160px] group hover:border-blue-300 transition-colors">
                                        @if(isset($settings['favicon']) && $settings['favicon'])
                                            <img src="{{ asset('storage/' . $settings['favicon']) }}" class="w-14 h-14 object-contain shadow-sm rounded-lg" alt="Favicon">
                                            <div class="mt-3 flex items-center space-x-1">
                                                <span class="w-2 h-2 rounded-full bg-green-500 animate-pulse"></span>
                                                <p class="text-[10px] text-green-600 font-black uppercase">Active Favicon</p>
                                            </div>
                                        @else
                                            <p class="text-slate-400 text-xs italic">No favicon uploaded yet</p>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>

                    <section>
                        <div class="flex items-center space-x-3 mb-6 border-b border-slate-50 pb-4">
                            <span class="bg-blue-600 text-white w-8 h-8 rounded-lg flex items-center justify-center font-black text-sm shadow-md shadow-blue-100">2</span>
                            <h3 class="text-lg font-black text-slate-800 uppercase tracking-tight">Contact Information</h3>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="form-group">
                                <label for="email">Contact Email</label>
                                <input type="email" name="email" id="email" value="{{ $settings['email'] ?? '' }}" placeholder="e.g., info@eduokul.com">
                            </div>
                            <div class="form-group">
                                <label for="phone">Phone Number</label>
                                <input type="text" name="phone" id="phone" value="{{ $settings['phone'] ?? '' }}" placeholder="+90 XXX XXX XX XX">
                            </div>
                        </div>
                        <div class="form-group mt-4">
                            <label for="address">Physical Address</label>
                            <input type="text" name="address" id="address" value="{{ $settings['address'] ?? '' }}" placeholder="Istanbul, Turkey, Beyoğlu...">
                        </div>
                    </section>

                    <div class="pt-8 flex justify-end border-t border-slate-50">
                        <button type="submit" class="px-12 py-4 bg-blue-600 hover:bg-blue-700 text-white font-black rounded-2xl shadow-xl shadow-blue-100 transition-all active:scale-95 flex items-center space-x-2">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                            SAVE ALL SETTINGS
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>