@extends('layouts.app')

@section('title', 'Tổng quan')

@section('content')
    <h1 class="page-title">Tổng quan</h1>
    <p class="page-subtitle">Hệ thống quản lý giảng viên - {{ $tenKhoa }}</p>

    {{-- Thẻ thống kê: duyệt mảng kết hợp, $tieuDe là khóa, $soLuong là giá trị --}}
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

    <div class="card-box">
        <h5 class="mb-3">Chức năng của hệ thống</h5>
        @if (count($chucNang) > 0)
            <ul class="list-group">
                @foreach ($chucNang as $index => $tenChucNang)
                    <li class="list-group-item">{{ $index + 1 }}. {{ $tenChucNang }}</li>
                @endforeach
            </ul>
        @endif
    </div>
@endsection