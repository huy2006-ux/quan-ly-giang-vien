<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreGiangVienRequest;
use App\Models\BangCap;
use App\Models\DonVi;
use App\Models\GiangVien;
use Illuminate\Http\Request;

class GiangVienController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $giangViens = GiangVien::with(['donVi.parent', 'bangCap'])
            ->orderBy('ma_gv')
            ->paginate(10);

        return view('giangvien.index', compact('giangViens'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $khoas = DonVi::with('children')->whereNull('parent_id')->get();
        $bangCaps = BangCap::all();

        return view('giangvien.create', compact('khoas', 'bangCaps'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreGiangVienRequest $request)
    {
        $data = $request->validated();
        $data['ma_gv'] = GiangVien::taoMaMoi();

        $giangVien = GiangVien::create($data);

        return redirect()->route('giangvien.index')
            ->with('success', 'Đã thêm giảng viên '.$giangVien->ho_ten.' (mã '.$giangVien->ma_gv.').');
    }

    /**
     * Hiển thị hồ sơ giảng viên.
     */
    public function show(GiangVien $giangvien)
    {
        $giangVien = $giangvien->load(['donVi.parent', 'bangCap']);

        return view('giangvien.show', compact('giangVien'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
