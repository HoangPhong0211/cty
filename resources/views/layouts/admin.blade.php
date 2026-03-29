<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin Panel</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f4f7f6;
            display: flex;
        }

        .sidebar {
            width: 260px;
            background: #2c3e50;
            min-height: 100vh;
            color: white;
            position: fixed;
        }

        .sidebar-header {
            padding: 20px;
            text-align: center;
            font-size: 20px;
            font-weight: bold;
            border-bottom: 1px solid #34495e;
        }

        .nav-item {
            padding: 15px 25px;
            display: block;
            color: #bdc3c7;
            text-decoration: none;
            transition: 0.3s;
        }

        .nav-item:hover {
            background: #34495e;
            color: white;
        }

        .nav-item.active {
            background: #3498db;
            color: white;
        }

        .main-content {
            margin-left: 260px;
            flex: 1;
        }

        .header {
            background: white;
            padding: 15px 30px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .container {
            padding: 30px;
        }

        .card-grid {
            display: grid;
            grid-template-cols: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }

        .card {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            text-decoration: none;
            color: #333;
            border-top: 4px solid #3498db;
            transition: 0.3s;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .logout-btn {
            background: none;
            border: none;
            color: #e74c3c;
            cursor: pointer;
            font-size: 16px;
            padding: 15px 25px;
            width: 100%;
            text-align: left;
        }
    </style>
</head>

<body>
    <div class="sidebar">
        <div class="sidebar-header">ADMIN</div>

        <a href="{{ route('admin.dashboard') }}"
            class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="fa fa-home" style="width: 25px;"></i> Bảng điều khiển
        </a>

        <a href="{{ route('admin.posts.index') }}"
            class="nav-item {{ request()->routeIs('admin.posts.*') ? 'active' : '' }}">
            <i class="fa fa-newspaper" style="width: 25px;"></i> Bài viết
        </a>

        <a href="{{ route('admin.services.index') }}"
            class="nav-item {{ request()->routeIs('admin.services.*') ? 'active' : '' }}">
            <i class="fa fa-cogs" style="width: 25px;"></i> Dịch vụ
        </a>

        <a href="{{ route('admin.certificates.index') }}"
            class="nav-item {{ request()->routeIs('admin.certificates.*') ? 'active' : '' }}">
            <i class="fa fa-certificate" style="width: 25px;"></i> Chứng chỉ
        </a>

        <a href="{{ route('admin.documents.index') }}"
            class="nav-item {{ request()->routeIs('admin.documents.*') ? 'active' : '' }}">
            <i class="fa fa-file-pdf" style="width: 25px;"></i> Hồ sơ năng lực
        </a>

        <a href="{{ route('admin.projects.index') }}"
            class="nav-item {{ request()->routeIs('admin.projects.*') ? 'active' : '' }}">
            <i class="fa fa-briefcase" style="width: 25px;"></i> Dự án
        </a>

        {{-- THÊM MỤC LIÊN HỆ TẠI ĐÂY --}}
        <a href="{{ route('admin.contacts.index') }}"
            class="nav-item {{ request()->routeIs('admin.contacts.*') ? 'active' : '' }}"
            style="display: flex; align-items: center; justify-content: space-between;">
            <div>
                <i class="fa fa-envelope" style="width: 25px;"></i> Liên hệ
            </div>
            @php $newContacts = \App\Models\Contact::where('status', 'new')->count(); @endphp
            @if($newContacts > 0)
                <span
                    style="background: #e74c3c; color: white; border-radius: 10px; padding: 2px 8px; font-size: 11px; font-weight: bold;">
                    {{ $newContacts }}
                </span>
            @endif
        </a>

        <form method="POST" action="{{ route('logout') }}" style="margin-top: 50px;">
            @csrf
            <button type="submit" class="logout-btn"><i class="fa fa-sign-out-alt" style="width: 25px;"></i> Đăng
                xuất</button>
        </form>
    </div>

    <div class="main-content">
        <div class="header">
            <h2 style="margin:0;">Hệ thống quản trị</h2>
            <div>Xin chào, <strong>{{ Auth::user()->name }}</strong></div>
        </div>
        <div class="container">
            @yield('content')
        </div>
    </div>

    <script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>
    <script>
        if (typeof ClassicEditor !== 'undefined') {
            document.querySelectorAll('textarea.ckeditor').forEach((element) => {
                ClassicEditor.create(element).catch((error) => {
                    console.error(error);
                });
            });
        }
    </script>
</body>

</html>