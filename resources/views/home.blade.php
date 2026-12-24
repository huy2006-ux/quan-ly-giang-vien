@extends('layouts.app')

@section('title', 'Tổng quan')

@section('content')
    <h1 class="page-title">Tổng quan</h1>
    <p class="page-subtitle">Hệ thống quản lý giảng viên - Khoa Công nghệ thông tin</p>

    <div class="row g-3 mb-4">
        @foreach ($thongKe as $tieuDe => $soLuong)
            <div class="col-md-4">
                <div class="card-box stat-card">
                    <div class="text-secondary">{{ $tieuDe }}</div>
                    <div class="stat-number">{{ $soLuong }}</div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="row g-3">
        <div class="col-md-6">
            <div class="card-box h-100">
                <h6 class="fw-semibold mb-3">Giảng viên theo tổ chuyên môn</h6>
                <table class="table mb-0">
                    <tbody>
                        @forelse ($theoTo as $to)
                            <tr>
                                <td>{{ $to->ten_don_vi }}</td>
                                <td class="text-end fw-semibold">{{ $to->giang_viens_count }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2" class="text-center text-secondary">Chưa có tổ chuyên môn.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card-box h-100">
                <h6 class="fw-semibold mb-3">Giảng viên theo bằng cấp</h6>
                <table class="table mb-0">
                    <tbody>
                        @forelse ($theoBangCap as $bangCap)
                            <tr>
                                <td>{{ $bangCap->ten_bang_cap }}</td>
                                <td class="text-end fw-semibold">{{ $bangCap->giang_viens_count }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2" class="text-center text-secondary">Chưa có bằng cấp.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection