<x-app-layout>
    {{-- Custom Styles for Admin Panel Consistency --}}
    <link rel="stylesheet" href="{{ asset('css/admin-style.css') }}">

    <div class="py-12 bg-slate-50 min-h-screen">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            
            {{-- Header Section --}}
            <div class="mb-8 flex justify-between items-end">
                <div>
                    <h2 class="text-3xl font-black text-slate-800 tracking-tight">Upload New File</h2>
                    <p class="text-slate-500 text-sm mt-1 font-medium italic">Configure download settings for your clients.</p>
                </div>
                <a href="{{ route('admin.download-files.index') }}" class="text-slate-400 hover:text-blue-600 font-bold text-sm transition-colors uppercase tracking-widest">
                    ← Back to List
                </a>
            </div>
@if ($errors->any())
    <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 text-red-700 rounded-r-xl font-bold shadow-sm">
        <ul class="list-disc list-inside uppercase text-xs tracking-tight">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
            {{-- Main Form Card --}}
            <div class="admin-card p-8 bg-white shadow-sm border border-slate-100 rounded-3xl overflow-hidden">
                <form action="{{ route('admin.download-files.store') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
                    @csrf
                    
                    <section class="space-y-6">
                        {{-- Field: File Title --}}
                        <div class="form-group">
                            <label for="title" class="text-xs font-black text-slate-400 uppercase tracking-widest">File Title</label>
                            <input type="text" name="title" id="title" value="{{ old('title') }}" placeholder="e.g. Accounting System v2.0" required 
                                   class="w-full mt-2 p-4 bg-slate-50 border-none rounded-2xl focus:ring-2 focus:ring-blue-500 transition-all font-bold text-slate-700">
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            {{-- Field: Category --}}
                            <div class="form-group">
                                <label for="file_category" class="text-xs font-black text-slate-400 uppercase tracking-widest">Category</label>
                                <select name="file_category" id="file_category" class="w-full mt-2 p-4 bg-slate-50 border-none rounded-2xl focus:ring-2 focus:ring-blue-500 transition-all font-bold text-slate-700">
                                    <option value="Software">Software</option>
                                    <option value="Excel Sheet">Excel Sheet</option>
                                    <option value="PDF Guide">PDF Guide</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>

                            {{-- Field: Active Status --}}
                            <div class="form-group">
                                <label class="text-xs font-black text-slate-400 uppercase tracking-widest block mb-2">Visibility</label>
                                <div class="flex items-center space-x-3 p-4 bg-slate-50 rounded-2xl h-[58px]">
                                    <input type="checkbox" name="is_active" id="is_active" checked class="w-5 h-5 text-blue-600 border-slate-300 rounded focus:ring-blue-500 cursor-pointer">
                                    <label for="is_active" class="text-sm font-bold text-slate-600 cursor-pointer">Active & Visible</label>
                                </div>
                            </div>
                        </div>

                        {{-- Field: Description --}}
                        <div class="form-group">
                            <label for="description" class="text-xs font-black text-slate-400 uppercase tracking-widest">Description (Optional)</label>
                            <textarea name="description" id="description" rows="3" placeholder="Brief explanation of the file content..."
                                      class="w-full mt-2 p-4 bg-slate-50 border-none rounded-2xl focus:ring-2 focus:ring-blue-500 transition-all font-bold text-slate-700">{{ old('description') }}</textarea>
                        </div>

                        {{-- Section: Modern File Upload (Dashed Border) --}}
                        <div class="form-group">
                            <label for="file_upload" class="text-xs font-black text-slate-400 uppercase tracking-widest mb-2 block">
                                File Attachment
                            </label>
                            
                            <div class="relative">
                                {{-- Drag & Drop Zone --}}
                                <div class="flex items-center justify-center w-full">
                                    <label for="file_upload" class="flex flex-col items-center justify-center w-full h-44 border-2 border-slate-300 border-dashed rounded-3xl cursor-pointer bg-slate-50 hover:bg-blue-50 hover:border-blue-400 transition-all duration-300 group">
                                        
                                        <div class="flex flex-col items-center justify-center pt-5 pb-6">
                                            {{-- Upload Icon with Animation --}}
                                            <div class="p-3 bg-white rounded-2xl shadow-sm mb-3 group-hover:scale-110 transition-transform duration-300">
                                                <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                                                </svg>
                                            </div>
                                            
                                            <p class="mb-1 text-sm text-slate-700 font-bold text-center">
                                                Click to upload <span class="text-blue-600 uppercase">or drag and drop here</span>
                                            </p>
                                            <p class="text-[10px] text-slate-400 font-black uppercase tracking-tighter">
                                                Allowed Formats: XLSM, EXE, ZIP, PDF (Max: 50MB)
                                            </p>
                                        </div>

                                        {{-- Hidden File Input --}}
                                        <input type="file" name="file_upload" id="file_upload" class="hidden" onchange="updateFileName(this)" accept=".xlsm,.exe,.zip,.rar,.pdf" required />
                                    </label>
                                </div>

                                {{-- Visual Feedback: Selected File Details --}}
                                <div id="file-name-display" class="hidden mt-4 p-4 bg-blue-50 border border-blue-100 rounded-2xl flex items-center shadow-sm animate-pulse transition-all">
                                    <div class="p-2 bg-blue-600 rounded-lg mr-3 shadow-md shadow-blue-100">
                                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                    </div>
                                    <div class="flex flex-col">
                                        <span class="text-[10px] text-blue-400 font-black uppercase">Ready for upload</span>
                                        <span id="file-name-text" class="text-sm text-blue-800 font-black truncate max-w-[300px]"></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>

                    {{-- Form Submission --}}
                    <div class="pt-6 border-t border-slate-50">
                        <button type="submit" class="w-full py-4 bg-blue-600 hover:bg-blue-700 text-white font-black rounded-2xl shadow-xl shadow-blue-100 transition-all active:scale-[0.98] flex items-center justify-center space-x-2">
                            <svg class="w-6 h-6 mr-2 text-blue-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path>
                            </svg>
                            SAVE AND UPLOAD FILE
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- File Selection Script --}}
    <script>
    
    function updateFileName(input) {
        const display = document.getElementById('file-name-display');
        const text = document.getElementById('file-name-text');
        
        if (input.files && input.files.length > 0) {
            text.innerText = input.files[0].name;
            display.classList.remove('hidden');
            display.classList.add('flex');
        }
    }

   
    const fileInput = document.getElementById('file_upload');
    const dropZone = fileInput.closest('label'); 

    
    ['dragover', 'dragleave', 'drop'].forEach(eventName => {
        dropZone.addEventListener(eventName, (e) => {
            e.preventDefault();
            e.stopPropagation();
        });
    });

    
    dropZone.addEventListener('dragover', () => {
        dropZone.classList.add('bg-blue-100', 'border-blue-500');
    });

    dropZone.addEventListener('dragleave', () => {
        dropZone.classList.remove('bg-blue-100', 'border-blue-500');
    });

    
    dropZone.addEventListener('drop', (e) => {
        dropZone.classList.remove('bg-blue-100', 'border-blue-500');
        
        const droppedFiles = e.dataTransfer.files;
        if (droppedFiles.length > 0) {
            fileInput.files = droppedFiles;
            updateFileName(fileInput);
        }
    });
</script>
</x-app-layout>