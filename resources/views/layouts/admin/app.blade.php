<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Quản lý</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        :root {
            --primary-color: #007bff;
            --sidebar-bg: #212529;
            --sidebar-text: #e9ecef;
        }

        body {
            background-color: #f8f9fa;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
        }

        .admin-wrapper {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar */
        .admin-sidebar {
            width: 250px;
            background-color: var(--sidebar-bg);
            color: var(--sidebar-text);
            padding: 20px 0;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
            left: 0;
            top: 0;
            box-shadow: 2px 0 5px rgba(0, 0, 0, 0.1);
        }

        .admin-sidebar .logo {
            padding: 15px 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            margin-bottom: 20px;
            font-weight: bold;
            font-size: 1.3em;
        }

        .admin-sidebar .nav-link {
            color: var(--sidebar-text);
            padding: 12px 20px;
            display: block;
            text-decoration: none;
            transition: all 0.3s;
            border-left: 3px solid transparent;
        }

        .admin-sidebar .nav-link:hover,
        .admin-sidebar .nav-link.active {
            background-color: rgba(255, 255, 255, 0.1);
            border-left-color: var(--primary-color);
            color: white;
        }

        .admin-sidebar .nav-section {
            padding: 10px 0;
        }

        .admin-sidebar .nav-section-title {
            padding: 10px 20px;
            font-size: 0.85em;
            font-weight: 600;
            color: #6c757d;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        /* Main Content */
        .admin-main {
            flex: 1;
            margin-left: 250px;
            display: flex;
            flex-direction: column;
        }

        /* Top Bar */
        .admin-topbar {
            background-color: white;
            padding: 15px 30px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .admin-topbar h2 {
            margin: 0;
            font-size: 1.5em;
            color: #333;
        }

        .admin-topbar-right {
            display: flex;
            gap: 20px;
            align-items: center;
        }

        /* Content Area */
        .admin-content {
            flex: 1;
            padding: 30px;
            background-color: #f8f9fa;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .admin-sidebar {
                width: 100%;
                height: auto;
                position: relative;
                border-bottom: 1px solid rgba(0, 0, 0, 0.1);
            }

            .admin-main {
                margin-left: 0;
            }

            .admin-wrapper {
                flex-direction: column;
            }
        }

        /* Utility Classes */
        .badge-status {
            padding: 6px 12px;
            border-radius: 4px;
            font-size: 0.85em;
        }

        .btn-sm-icon {
            width: 36px;
            height: 36px;
            padding: 0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
    </style>
    @stack('styles')
</head>

<body>
    <div class="admin-wrapper">
        <!-- Sidebar -->
        <aside class="admin-sidebar">
            <div class="logo">
                <i class="fas fa-cube"></i> Admin
            </div>
            <nav>
                <div class="nav-section">
                    <div class="nav-section-title">Quản lý</div>
                    <a href="{{ route('admin.products.index') }}" class="nav-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
                        <i class="fas fa-box"></i> Sản phẩm
                    </a>
                    @if (request()->routeIs('admin.products.variants.*'))
                    <a href="{{ route('admin.products.index') }}" class="nav-link" style="padding-left: 40px; font-size: 0.9em;">
                        <i class="fas fa-arrow-left"></i> Quay lại Sản phẩm
                    </a>
                    @endif
                </div>
                <div class="nav-section">
                    <div class="nav-section-title">Khác</div>
                    <a href="/" class="nav-link">
                        <i class="fas fa-home"></i> Trang chủ
                    </a>
                </div>
            </nav>
        </aside>

        <!-- Main Content -->
        <div class="admin-main">
            <!-- Top Bar -->
            <header class="admin-topbar">
                <div>
                    @yield('page-title', 'Dashboard')
                </div>
                <div class="admin-topbar-right">
                    <a href="/" class="btn btn-sm btn-outline-secondary">
                        <i class="fas fa-eye"></i> Xem trang web
                    </a>
                    <div class="dropdown">
                        <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                            <i class="fas fa-user"></i> Admin
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="#"><i class="fas fa-user-circle"></i> Hồ sơ</a></li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li><a class="dropdown-item" href="#"><i class="fas fa-sign-out-alt"></i> Đăng xuất</a></li>
                        </ul>
                    </div>
                </div>
            </header>

            <!-- Content -->
            <main class="admin-content">
                @yield('content')
            </main>

            <!-- Footer -->
            <footer style="background-color: white; padding: 20px 30px; border-top: 1px solid #dee2e6; text-align: center; color: #6c757d; font-size: 0.9em;">
                <p>&copy; {{ date('Y') }} Admin Panel. All rights reserved.</p>
            </footer>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>

</html>