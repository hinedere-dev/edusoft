<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Access Denied - EduOkul</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 flex items-center justify-center min-h-screen">
    <div class="text-center p-8 bg-white rounded-3xl shadow-xl border border-slate-100 max-w-lg">
        <h1 class="text-9xl font-extrabold text-red-600">403</h1>
        <p class="text-2xl font-bold text-slate-800 mt-4">Access Denied</p>
        <p class="text-slate-500 mt-2 mb-8">
            {{ $exception->getMessage() ?: 'You do not have permission to access this page.' }}
        </p>
        <div class="flex flex-col sm:flex-row gap-4">
            <a href="{{ url('/') }}" 
               class="inline-block flex-1 px-10 py-4 bg-blue-600 text-white font-bold rounded-2xl hover:bg-blue-700 transition-all shadow-lg shadow-blue-200 active:scale-95">
                Go to Homepage
            </a>
            <a href="{{ route('profile.edit') }}" 
               class="inline-block flex-1 px-10 py-4 bg-slate-100 text-slate-700 font-bold rounded-2xl hover:bg-slate-200 transition-all active:scale-95">
                My Profile
            </a>
        </div>
    </div>
</body>
</html>
