<div class="flex flex-col items-center justify-center min-h-screen bg-white">
    <div class="max-w-md w-full p-8 text-center border border-slate-100 rounded-3xl shadow-2xl shadow-blue-50">
        <div class="w-20 h-20 bg-blue-50 text-blue-600 rounded-full flex items-center justify-center mx-auto mb-6">
            <i class="fas fa-shield-halved text-3xl"></i>
        </div>
        
        <h2 class="text-2xl font-bold text-slate-800 mb-2">Security Verification</h2>
        <p class="text-slate-500 mb-8">نحن نقوم بحماية بياناتك، يرجى التأكيد أنك لست روبوت للاستمرار في التحميل.</p>

        <form action="{{ route('download.process', $id) }}" method="POST" id="verifyForm">
            @csrf
            <button type="submit" 
                    class="g-recaptcha w-full py-4 bg-blue-600 text-white font-bold rounded-2xl hover:bg-blue-700 transition-all flex items-center justify-center gap-3"
                    data-sitekey="{{ config('services.recaptcha.site_key') }}" 
                    data-callback='onSubmit' 
                    data-action='submit'>
                <i class="fas fa-user-check"></i>
                Verify & Continue
            </button>
        </form>

        <div class="mt-8 flex items-center justify-center gap-2 text-slate-400 text-xs">
            <img src="https://www.gstatic.com/recaptcha/api2/logo_48.png" class="w-4 h-4 grayscale" alt="reCAPTCHA">
            <span>Protected by reCAPTCHA v3</span>
        </div>
    </div>
</div>

<script src="https://www.google.com/recaptcha/api.js"></script>

<script>
   function onSubmit(token) {
     // جوجل ستقوم تلقائياً بإنشاء حقل g-recaptcha-response ووضع التوكن فيه
     // كل ما علينا فعله هو إرسال الفورم
     document.getElementById("verifyForm").submit();
   }
</script>