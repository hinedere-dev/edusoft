<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>لوحة التحكم - EduOkul</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="card shadow">
            <div class="card-header bg-primary text-white">رفع بيانات الطلاب (Excel)</div>
            <div class="card-body">
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                <form action="{{ route('admin.upload.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">عنوان المجموعة (مثل: طلاب الصف الأول)</label>
                        <input type="text" name="title" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">اختر ملف الـ Excel</label>
                        <input type="file" name="excel_file" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-success w-100">حفظ ورفع البيانات</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>