<aside class="sidebar">
    <nav class="nav flex-column">
        <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">
            <i class="bi bi-house"></i> Tổng quan
        </a>
        <a class="nav-link {{ request()->routeIs('giangvien.mau') ? 'active' : '' }}" href="{{ route('giangvien.mau') }}">
            <i class="bi bi-people"></i> Quản lý giảng viên
        </a>

        <div class="menu-title"><i class="bi bi-gear"></i> Hệ thống</div>
        <a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">
            <i class="bi bi-info-circle"></i> Giới thiệu
        </a>
    </nav>
</aside>