@extends('layouts.app')

@section('title', 'Giới thiệu')

@section('content')
    <h1 class="page-title">Giới thiệu</h1>
    <p class="page-subtitle">Thông tin về hệ thống</p>

    <div class="card-box">
        <p><strong>Môn học:</strong> {{ $monHoc }}</p>
        <p><strong>Đơn vị:</strong> {{ $donVi }}</p>
        <p class="mb-2"><strong>Công nghệ sử dụng:</strong></p>
        @foreach ($congNghe as $tenCongNghe)
            <span class="badge text-bg-danger fs-6 me-1">{{ $tenCongNghe }}</span>
        @endforeach
    </div>
@endsection