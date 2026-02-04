<x-app-layout>
    <link rel="stylesheet" href="{{ asset('css/admin-style.css') }}">

    <div class="py-12 bg-slate-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="flex justify-between items-center mb-8">
                <div>
                    <h2 class="text-3xl font-bold text-slate-800">Page Content Management</h2>
                    <p class="text-slate-500 text-sm mt-1">Update the text and files for each section of your landing page.</p>
                </div>
            </div>

            @if(session('success'))
                <div class="mb-6 p-4 bg-green-100 border-l-4 border-green-500 text-green-700 rounded shadow-sm font-bold">
                    {{ session('success') }}
                </div>
            @endif

            <div class="admin-card overflow-hidden bg-white shadow-xl rounded-2xl border border-slate-100">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-slate-50 border-b border-slate-100">
                        <tr>
                            <th class="p-4 text-xs uppercase tracking-wider font-bold text-slate-400">Section</th>
                            <th class="p-4 text-sm font-bold text-slate-700">Display Title</th>
                            <th class="p-4 text-sm font-bold text-slate-700">Description Preview</th>
                            <th class="p-4 text-sm font-bold text-slate-700 text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @foreach($contents as $item)
                        <tr class="hover:bg-blue-50/30 transition-colors duration-200">
                            <td class="p-4">
                                <span class="px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-xs font-extrabold uppercase">
                                    {{ str_replace('_', ' ', $item->section_name) }}
                                </span>
                            </td>
                            
                            <td class="p-4 font-semibold text-slate-700">{{ $item->title }}</td>
                            
                            <td class="p-4 text-slate-500 text-sm leading-relaxed">
                                {{ Str::limit($item->description, 60) }}
                            </td>


                            <td class="p-4 text-center">
                                <a href="{{ route('admin.contents.edit', $item->id) }}" 
                                   class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold rounded-lg transition shadow-md shadow-blue-100">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                    Edit Text
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-6 p-4 bg-blue-50 rounded-xl border border-blue-100">
                <p class="text-blue-800 text-xs flex items-center">
                    <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20"><path d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z"></path></svg>
                    <strong>Note:</strong> Sections are pre-defined. You can only edit the text and upload files to maintain the page design.
                </p>
            </div>
        </div>
    </div>
</x-app-layout>