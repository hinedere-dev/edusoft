<x-app-layout>
    <div class="py-12 bg-slate-50 min-h-screen">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            
            <div class="mb-6">
                <a href="{{ route('admin.contents.index') }}" class="text-sm font-bold text-blue-600 hover:underline">← Back to List</a>
                <h2 class="text-2xl font-black text-slate-800 mt-2">Update Content</h2>
            </div>

            <div class="admin-card p-8 bg-white">
                <form action="{{ route('admin.contents.update', $content->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="space-y-6">
                        <div class="form-group">
                            <label for="title">Section Title</label>
                            <input type="text" 
                                   name="title" 
                                   id="title" 
                                   value="{{ $content->title }}" 
                                   placeholder="Enter a catchy title...">
                        </div>

                        <div class="form-group">
                            <label for="description">Section Description</label>
                            <textarea name="description" 
                                      id="description" 
                                      rows="6" 
                                      placeholder="Write your content details here...">{{ $content->description }}</textarea>
                            <p class="text-xs text-slate-400 mt-2 italic font-medium uppercase">Character count is dynamic based on your input.</p>
                        </div>
                    </div>

                    <div class="mt-10 pt-6 border-t border-slate-50 flex justify-end">
                        <button type="submit" 
                                class="px-10 py-4 bg-blue-600 hover:bg-blue-700 text-white font-black rounded-xl shadow-lg shadow-blue-100 transition-all transform active:scale-95">
                            Save Text Changes
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>