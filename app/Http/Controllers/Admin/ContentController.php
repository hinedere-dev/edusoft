<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Content;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ContentController extends Controller
{
    /**
     * Display a listing of all sections.
     */
   public function index()
    {
        $contents = Content::orderBy('order')->get();
        return view('admin.contents.index', compact('contents'));
    }
    
    public function edit(Content $content)
    {
        return view('admin.contents.edit', compact('content'));
    }
    
    public function update(Request $request, Content $content)
     {
        // Validate that only text is being sent
        $request->validate([
        'title' => 'required|string|max:255',
        'description' => 'nullable|string',
    ]);

        // Update only the text fields
        $content->update($request->only('title', 'description'));

        return redirect()->route('admin.contents.index')
        ->with('success', 'Content updated successfully!');
    }

    



    /**
     * Remove a section (e.g., deleting a Service).
     */
    public function destroy(Content $content)
    {

        $content->delete();

        return back()->with('success', 'Section removed successfully!');
    }
}