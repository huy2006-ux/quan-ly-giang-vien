@extends('layouts.app')

@section('title', 'Thêm giảng viên mới')

@section('content')
    <h1 class="page-title">Thêm giảng viên mới</h1>
    <p class="page-subtitle">Nhập thông tin giảng viên mới</p>

    <div class="card-box" style="max-width: 760px">
        <form action="{{ route('giangvien.store') }}" method="POST">
            @csrf

            <div class="row g-3">
                <div class="col-md-6">
                    <label for="ho_ten" class="form-label">Họ và tên <span class="text-danger">*</span></label>
                    <input type="text" name="ho_ten" id="ho_ten" value="{{ old('ho_ten') }}"
                           class="form-control soft @error('ho_ten') is-invalid @enderror">
                    @error('ho_ten')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                    <input type="text" name="email" id="email" value="{{ old('email') }}"
                           class="form-control soft @error('email') is-invalid @enderror">
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="so_dien_thoai" class="form-label">Số điện thoại <span class="text-danger">*</span></label>
                    <input type="text" name="so_dien_thoai" id="so_dien_thoai" value="{{ old('so_dien_thoai') }}"
                           class="form-control soft @error('so_dien_thoai') is-invalid @enderror">
                    @error('so_dien_thoai')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="donvi_id" class="form-label">Đơn vị <span class="text-danger">*</span></label>
                    <select name="donvi_id" id="donvi_id" class="form-select soft @error('donvi_id') is-invalid @enderror">
                        <option value="">Chọn đơn vị</option>
                        @foreach ($khoas as $khoa)
                            <option value="{{ $khoa->id }}" {{ old('donvi_id') == $khoa->id ? 'selected' : '' }}>
                                {{ $khoa->ten_don_vi }}
                            </option>
                            @foreach ($khoa->children as $to)
                                <option value="{{ $to->id }}" {{ old('donvi_id') == $to->id ? 'selected' : '' }}>
                                    └ {{ $to->ten_don_vi }}
                                </option>
                            @endforeach
                        @endforeach
                    </select>
                    @error('donvi_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="bangcap_id" class="form-label">Bằng cấp</label>
                    <select name="bangcap_id" id="bangcap_id" class="form-select soft @error('bangcap_id') is-invalid @enderror">
                        <option value="">Chọn bằng cấp</option>
                        @foreach ($bangCaps as $bangCap)
                            <option value="{{ $bangCap->id }}" {{ old('bangcap_id') == $bangCap->id ? 'selected' : '' }}>
                                {{ $bangCap->ten_bang_cap }}
                            </option>
                        @endforeach
                    </select>
                    @error('bangcap_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2 mt-4">
                <a href="{{ route('giangvien.index') }}" class="btn btn-outline-secondary">Hủy</a>
                <button type="submit" class="btn btn-hactech">Thêm mới</button>
            </div>
        </form>
    </div>
@endsection
