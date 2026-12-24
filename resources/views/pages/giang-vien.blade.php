@extends('layouts.app')

@section('title', 'Quản lý giảng viên')

@section('content')
    <h1 class="page-title">Quản lý giảng viên</h1>
    <p class="page-subtitle">Quản lý thông tin giảng viên và nhân viên</p>

    <div class="card-box">
        <h6 class="fw-semibold mb-3">Danh sách giảng viên</h6>

        @if (count($giangViens) > 0)
            <p class="text-secondary small">Có tổng cộng {{ count($giangViens) }} giảng viên.</p>
        @endif

        <div class="table-responsive">
            <table class="table table-gv mb-0">
                <thead>
                    <tr>
                        <th>Mã GV</th>
                        <th>Họ và tên</th>
                        <th>Email</th>
                        <th>Số điện thoại</th>
                        <th>Đơn vị</th>
                        <th>Bằng cấp</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($giangViens as $giangVien)
                        <tr>
                            <td class="fw-semibold">{{ $giangVien->ma_gv }}</td>
                            <td>{{ $giangVien->ho_ten }}</td>
                            <td>{{ $giangVien->email }}</td>
                            <td>{{ $giangVien->so_dien_thoai }}</td>
                            <td>{{ $giangVien->donVi?->tenDayDu() ?? 'Chưa cập nhật' }}</td>
                            <td>{{ $giangVien->bangCap?->ten_bang_cap ?? 'Chưa cập nhật' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-secondary py-4">Chưa có giảng viên nào.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
