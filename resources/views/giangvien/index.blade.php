@extends('layouts.app')

@section('title', 'Quản lý giảng viên')

@section('content')
    <div class="d-flex justify-content-between align-items-start">
        <div>
            <h1 class="page-title">Quản lý giảng viên</h1>
            <p class="page-subtitle">Quản lý thông tin giảng viên và nhân viên</p>
        </div>
        <a href="{{ route('giangvien.create') }}" class="btn btn-hactech">
            <i class="bi bi-plus-lg"></i> Thêm giảng viên
        </a>
    </div>

    <div class="card-box">
        <h6 class="fw-semibold mb-3">Danh sách giảng viên</h6>

        <p class="text-secondary small">
            Hiển thị <strong>{{ $giangViens->count() }}</strong> / {{ $giangViens->total() }} giảng viên
        </p>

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
                        <th class="text-center">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($giangViens as $giangVien)
                        <tr>
                            <td class="fw-semibold">{{ $giangVien->ma_gv }}</td>
                            <td>{{ $giangVien->ho_ten }}</td>
                            <td>{{ $giangVien->email }}</td>
                            <td>{{ $giangVien->so_dien_thoai }}</td>
                            <td>{{ $giangVien->donVi->ten_don_vi }}</td>
                            <td>{{ $giangVien->bangCap?->ten_bang_cap ?? 'Chưa cập nhật' }}</td>
                            <td class="text-center text-nowrap">
                                <a href="{{ route('giangvien.show', $giangVien) }}" class="action-icon text-secondary" title="Xem">
                                    <i class="bi bi-eye"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-secondary py-4">Chưa có giảng viên nào.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $giangViens->links() }}
        </div>
    </div>
@endsection
