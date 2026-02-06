<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DownloadFile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DownloadFileController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        
       $files = DownloadFile::latest()->get();
        return view('admin.download-files.index', compact('files'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.download-files.create');
    }

    /**
     * Store a newly created resource in storage.
     */
   public function store(Request $request)
{
    // Allow long execution time for large files
    @set_time_limit(0);
    @ini_set('max_input_time', '0');

    // 1. Validation: We only check if it's a file and the size
    // We removed 'mimes' from here to handle it manually like your successful example
    $request->validate([
        'title'         => 'required|string|max:255',
        'file_category' => 'required|string',
        'file_upload'   => 'required|file|max:512000', // Max 500MB
    ]);

    try {
        $data = $request->all();
        $data['is_active'] = $request->has('is_active') ? 1 : 0;

        if ($request->hasFile('file_upload')) {
            $file = $request->file('file_upload');
            
            // 2. Manual Extension Check (The most reliable way for .xlsm and .exe)
            $extension = strtolower($file->getClientOriginalExtension());
            $allowedExtensions = ['xlsm', 'exe', 'zip', 'rar', 'pdf'];
            
            // 💡 Check for duplication before creating
        // If a file with the same title already exists, return with error
        $exists = DownloadFile::where('title', $request->title)
                             ->where('created_at', '>', now()->subSeconds(30))
                             ->first();
                             
        if ($exists) {
            return back()->withErrors(['error' => 'This file was just uploaded. Please wait a moment.']);
        }

            if (!in_array($extension, $allowedExtensions)) {
                return back()->withErrors(['file_upload' => 'The file extension must be: xlsm, exe, zip, rar, or pdf.'])->withInput();
            }

            // 3. Define Secure Path & Filename
            $fileName = time() . '_' . $file->getClientOriginalName();
            $destinationPath = storage_path('app/private_files');

            // Ensure Directory exists (From your successful example logic)
            if (!\File::isDirectory($destinationPath)) {
                \File::makeDirectory($destinationPath, 0755, true, true);
            }

            // 4. Move the file physically
            $file->move($destinationPath, $fileName);

            // 5. Map data to Database structure
            $data['storage_path']   = 'private_files/' . $fileName;
            $data['file_extension'] = $extension;

            // Remove the temporary upload object before database creation
            unset($data['file_upload']);
        }

        // Final Mass Assignment Creation
        DownloadFile::create($data);

        return redirect()->route('admin.download-files.index')
                         ->with('success', 'File uploaded and secured successfully.');

    } catch (\Exception $e) {
        \Log::error('Upload Failed: ' . $e->getMessage());
        return back()->withInput()->withErrors(['error' => 'Critical Error: ' . $e->getMessage()]);
    }
}
    /**
 * Download the specified file securely.
 * This method ensures the file is not publicly accessible via URL.
 */
public function download($id)
{
    // 1. Fetch record or return 404
    $fileEntry = DownloadFile::findOrFail($id);

    // 2. Build the absolute physical path to the file
    // We use storage_path('app/...') because we used the manual move() method
    $fullPath = storage_path('app/' . $fileEntry->storage_path);

    // 3. Verify file existence on the disk
    if (!\File::exists($fullPath)) {
        return redirect()->back()->with('error', 'The physical file was not found on the server.');
    }

    // 4. Return secure stream download
    // This hides the actual server path from the user
    return response()->download(
        $fullPath, 
        $fileEntry->title . '.' . $fileEntry->file_extension
    );
}

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
    //     // Find by ID and pass it to the view
    // $file = DownloadFile::findOrFail($id);
    
    // // Ensure the view path matches your folder structure
    // return view('admin.download-files.edit', compact('file'));
        // Find the record by ID
    $fileEntry = DownloadFile::findOrFail($id);
    
    // Return the edit view with the file data
    return view('admin.download-files.edit', compact('fileEntry'));
    }

    /**
     * Update the specified resource in storage.
     */
   public function update(Request $request, $id)
{
    // 1. Find the record or fail
    $fileRecord = DownloadFile::findOrFail($id);

    // 2. Validation with nullable file (since it's an update)
    $request->validate([
        'title' => 'required|string|max:255',
        'file_category' => 'required|string',
        'file_upload' => 'nullable|file|max:51200', 
    ]);

    try {
        // 3. Prevent Duplicate Titles (Excluding current ID)
        $duplicate = DownloadFile::where('title', $request->title)
                                 ->where('id', '!=', $id)
                                 ->first();
        if ($duplicate) {
            return back()->withInput()->withErrors(['title' => 'This title is already used by another file.']);
        }

        $data = $request->all();
        $data['is_active'] = $request->has('is_active') ? 1 : 0;

        // 4. Handle File Update Logic
        if ($request->hasFile('file_upload')) {
            // Delete old physical file if it exists
            $oldPath = storage_path('app/' . $fileRecord->storage_path);
            if (\File::exists($oldPath)) {
                \File::delete($oldPath);
            }

            // Upload new file using the "Move" method
            $newFile = $request->file('file_upload');
            $extension = strtolower($newFile->getClientOriginalExtension());
            $fileName = time() . '_' . $newFile->getClientOriginalName();
            $destinationPath = storage_path('app/private_files');

            $newFile->move($destinationPath, $fileName);

            // Update path and extension in the data array
            $data['storage_path'] = 'private_files/' . $fileName;
            $data['file_extension'] = $extension;
        }

        // 5. Finalize Update via Mass Assignment
        unset($data['file_upload']); // Ensure the file object doesn't cause SQL errors
        $fileRecord->update($data);

        return redirect()->route('admin.download-files.index')
                         ->with('success', 'Resource updated successfully.');

    } catch (\Exception $e) {
        \Log::error('Update Logic Failure: ' . $e->getMessage());
        return back()->withInput()->withErrors(['error' => 'Update failed: ' . $e->getMessage()]);
    }
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
        // Find the record using the ID passed from the route
        $fileRecord = DownloadFile::findOrFail($id);

        // Define the physical path
        $fullPath = storage_path('app/' . $fileRecord->storage_path);

        // Delete physical file if exists
        if (\File::exists($fullPath)) {
            \File::delete($fullPath);
        }

        // Delete the database record
        $fileRecord->delete();

        return redirect()->route('admin.download-files.index')
                         ->with('success', 'File deleted successfully.');

    } catch (\Exception $e) {
        // Log the error for debugging
        \Log::error('Delete Error: ' . $e->getMessage());
        return back()->withErrors(['error' => 'Delete failed. Check logs for details.']);
    }
  }
  public function showVerification($id) 
{
    return view('download.verify_page', compact('id'));
}

public function processVerification(Request $request, $id) 
{
    // ... كود التحقق من جوجل (نفسه لا يتغير) ...
    $token = $request->input('g-recaptcha-response');
    $response = Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
        'secret'   => config('services.recaptcha.secret'),
        'response' => $token,
    ]);
    $data = $response->json();

    if ($data['success'] && $data['score'] >= 0.5) {
        
        // استخدام switch يجعل الكود أدق في التعرف على الـ ID
        switch ($id) {
            case 'register-access':
                return redirect()->route('register');
            
            case 'login-access':
                return redirect()->route('login');

            default:
                // إذا لم يكن تسجيل دخول، فهو محاولة تحميل ملف
                if (auth()->check()) {
                    if ($id === 'discipline-files') {
                        return response()->download(public_path('assets/files/DİSİPLİN KURULU.xlsx'));
                    }
                    return redirect()->route('admin.download-files.download', $id);
                }
                return redirect()->route('register')->with('info', 'Please sign up to download.');
        }
    }

    return back()->with('error', 'Security check failed.');
}
  
}
