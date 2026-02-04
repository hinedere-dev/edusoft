<x-app-layout>
    <link rel="stylesheet" href="{{ asset('css/admin-style.css') }}">

    <div class="py-12 bg-slate-50 min-h-screen">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            
            {{-- Header Section --}}
            <div class="mb-8 flex justify-between items-end">
                <div>
                    <h2 class="text-3xl font-black text-slate-800 tracking-tight">Edit File</h2>
                    <p class="text-slate-500 text-sm mt-1 font-medium italic">Current: {{ $fileEntry->title }}</p>
                </div>
                <a href="{{ route('admin.download-files.index') }}" class="text-slate-400 hover:text-blue-600 font-bold text-sm transition-colors">
                    ← DISCARD CHANGES
                </a>
            </div>

            <div class="admin-card p-8 bg-white shadow-sm border border-slate-100 rounded-3xl overflow-hidden">
                <form action="{{ route('admin.download-files.update', $fileEntry->id) }}" method="POST" enctype="multipart/form-data" class="space-y-8">
                    @csrf
                    @method('PUT')
                    
                    <section class="space-y-6">
                        {{-- File Title --}}
                        <div class="form-group">
                            <label for="title" class="text-xs font-black text-slate-400 uppercase tracking-widest">File Title</label>
                            <input type="text" name="title" id="title" value="{{ old('title', $fileEntry->title) }}" required 
                                   class="w-full mt-2 p-4 bg-slate-50 border-none rounded-2xl focus:ring-2 focus:ring-blue-500 transition-all">
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            {{-- Category Selection --}}
                            <div class="form-group">
                                <label for="file_category" class="text-xs font-black text-slate-400 uppercase tracking-widest">Category</label>
                                <select name="file_category" id="file_category" class="w-full mt-2 p-4 bg-slate-50 border-none rounded-2xl focus:ring-2 focus:ring-blue-500 transition-all">
                                    <option value="Software" {{ $fileEntry->file_category == 'Software' ? 'selected' : '' }}>Software</option>
                                    <option value="Excel Sheet" {{ $fileEntry->file_category == 'Excel Sheet' ? 'selected' : '' }}>Excel Sheet</option>
                                    <option value="PDF Guide" {{ $fileEntry->file_category == 'PDF Guide' ? 'selected' : '' }}>PDF Guide</option>
                                    <option value="Other" {{ $fileEntry->file_category == 'Other' ? 'selected' : '' }}>Other</option>
                                </select>
                            </div>

                            {{-- Active Status Toggle --}}
                            <div class="form-group">
                                <label class="text-xs font-black text-slate-400 uppercase tracking-widest">Visibility</label>
                                <div class="flex items-center space-x-3 mt-2 p-4 bg-slate-50 rounded-2xl h-[56px]">
                                    <input type="checkbox" name="is_active" id="is_active" {{ $fileEntry->is_active ? 'checked' : '' }} class="w-5 h-5 text-blue-600 border-slate-300 rounded focus:ring-blue-500">
                                    <label for="is_active" class="text-sm font-bold text-slate-600 uppercase tracking-tight">Keep active</label>
                                </div>
                            </div>
                        </div>

                        {{-- Current File Metadata (Informational) --}}
                        <div class="p-4 bg-blue-50/50 rounded-2xl border border-blue-100 flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <div class="p-2 bg-white rounded-xl shadow-sm border border-blue-100 text-blue-600 font-black text-xs">
                                    {{ strtoupper($fileEntry->file_extension) }}
                                </div>
                                <div>
                                    <p class="text-[10px] font-black text-blue-400 uppercase tracking-widest">Current File Attached</p>
                                    <p class="text-sm font-bold text-slate-700 truncate max-w-xs">{{ basename($fileEntry->storage_path) }}</p>
                                </div>
                            </div>
                        </div>

                        {{-- File Upload Area (Dashed Border) --}}
                        <div class="form-group">
                            <label class="text-xs font-black text-slate-400 uppercase tracking-widest">Replace File (Optional)</label>
                            <div class="relative group mt-2">
                                <input type="file" name="file_upload" id="file_upload" 
                                       class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">
                                <div class="border-2 border-dashed border-slate-200 group-hover:border-blue-400 rounded-3xl p-10 transition-all bg-slate-50 group-hover:bg-blue-50/50 text-center">
                                    <div class="text-slate-400 group-hover:text-blue-600 transition-colors">
                                        <svg class="w-10 h-10 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                                        </svg>
                                        <span class="text-sm font-black uppercase tracking-widest" id="file-name-display">Click to upload new version</span>
                                        <p class="text-[10px] mt-2 font-bold opacity-60">Accepted: .xlsm, .exe, .zip, .rar, .pdf (Max 50MB)</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Description --}}
                        <div class="form-group">
                            <label for="description" class="text-xs font-black text-slate-400 uppercase tracking-widest">Short Description</label>
                            <textarea name="description" id="description" rows="3" 
                                      class="w-full mt-2 p-4 bg-slate-50 border-none rounded-2xl focus:ring-2 focus:ring-blue-500 transition-all"
                                      placeholder="Brief details about this update...">{{ old('description', $fileEntry->description) }}</textarea>
                        </div>
                    </section>

                    {{-- Submit Action --}}
                    <div class="pt-6 border-t border-slate-50">
                        <button type="submit" class="w-full py-5 bg-blue-600 hover:bg-blue-700 text-white font-black rounded-2xl shadow-xl shadow-blue-200 transition-all transform active:scale-[0.98] flex items-center justify-center">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                            </svg>
                            SYNC AND UPDATE DATABASE
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Script to display the selected filename --}}
   <script>
    const fileInput = document.getElementById('file_upload');
    const fileNameDisplay = document.getElementById('file-name-display');
    const dropZone = fileInput.closest('.relative'); 

    
    fileInput.onchange = function() {
        const fileName = this.files[0] ? this.files[0].name : "Click to upload new version";
        fileNameDisplay.textContent = fileName;
        if(this.files[0]) fileNameDisplay.classList.add('text-blue-600');
    };

   
    ['dragover', 'dragleave', 'drop'].forEach(eventName => {
        fileInput.addEventListener(eventName, (e) => {
            e.preventDefault();
            e.stopPropagation();
        });
    });

    
    fileInput.addEventListener('dragover', () => {
        dropZone.querySelector('.border-dashed').classList.add('border-blue-400', 'bg-blue-50');
    });

    fileInput.addEventListener('dragleave', () => {
        dropZone.querySelector('.border-dashed').classList.remove('border-blue-400', 'bg-blue-50');
    });

    fileInput.addEventListener('drop', () => {
        dropZone.querySelector('.border-dashed').classList.remove('border-blue-400', 'bg-blue-50');
    });
</script>
</div>
</x-app-layout>