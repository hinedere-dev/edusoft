<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page Not Found - EduOkul</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 flex items-center justify-center min-h-screen">
    <div class="text-center p-8 bg-white rounded-3xl shadow-xl border border-slate-100 max-w-lg">
        <h1 class="text-9xl font-extrabold text-blue-600">404</h1>
        <p class="text-2xl font-bold text-slate-800 mt-4">Oops! Page not found.</p>
        <p class="text-slate-500 mt-2 mb-8">The page you are looking for might have been removed or the session has expired.</p>
         <a href="{{ route('login') }}" 
           class="inline-block w-full sm:w-auto px-10 py-4 bg-blue-600 text-white font-bold rounded-2xl hover:bg-blue-700 transition-all shadow-lg shadow-blue-200 active:scale-95">
            Log In to Your Account
        </a>
    </div>
</body>
</html>