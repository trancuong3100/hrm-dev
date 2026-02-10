<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        div.login-form { position: absolute; top: 50%; left: 50%; transform: translate(-50%,-50%); width: 400px; }
    </style>
</head>
<body class="bg-light">

    <div class="login-form text-center rounded bg-white shadow overflow-hidden">
        <form method="POST" action="{{ route('admin.login.post') }}">
            @csrf <h4 class="bg-dark text-white py-3">Trang Quản Lý</h4>
            
            <div class="p-4">
                @if(session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif

                <div class="mb-3">
                    <input name="admin_name" type="text" class="form-control shadow-none text-center" placeholder="Username" required>
                </div>
                <div class="mb-4">
                    <input name="password" type="password" class="form-control shadow-none text-center" placeholder="Password" required>
                </div>
                <button type="submit" class="btn text-white custom-bg shadow-none bg-dark">Đăng Nhập</button>
            </div>
        </form>
    </div>

</body>
</html>