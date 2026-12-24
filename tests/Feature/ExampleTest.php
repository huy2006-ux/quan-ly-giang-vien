<?php

namespace Tests\Feature;

use App\Models\BangCap;
use App\Models\DonVi;
use App\Models\GiangVien;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $khoa = DonVi::create(['ten_don_vi' => 'Khoa Công nghệ thông tin']);
        $to = DonVi::create([
            'ten_don_vi' => 'Tổ Kỹ thuật phần mềm',
            'parent_id' => $khoa->id,
        ]);
        $thacSi = BangCap::create(['ten_bang_cap' => 'Thạc sĩ']);

        GiangVien::create([
            'ma_gv' => 'GV001',
            'ho_ten' => 'Trần Minh Đức',
            'email' => 'ductm@example.test',
            'so_dien_thoai' => '0912345601',
            'donvi_id' => $to->id,
            'bangcap_id' => $thacSi->id,
        ]);
        GiangVien::create([
            'ma_gv' => 'GV002',
            'ho_ten' => 'Lê Thị Thu Hà',
            'email' => 'haltt@example.test',
            'so_dien_thoai' => '0912345602',
            'donvi_id' => $to->id,
            'bangcap_id' => null,
        ]);
    }

    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function test_named_routes_and_route_parameters_work(): void
    {
        $this->get('/gioi-thieu')
            ->assertOk()
            ->assertSeeText('Hệ thống quản lý giảng viên');

        $this->get('/giang-vien/GV001')
            ->assertOk()
            ->assertSeeText('Thông tin giảng viên có mã: GV001');

        $this->get('/giang-vien/ABC')
            ->assertNotFound();

        $this->get('/xin-chao')
            ->assertOk()
            ->assertSeeText('Xin chào thầy cô!');

        $this->get('/xin-chao/Hoa')
            ->assertOk()
            ->assertSeeText('Xin chào Hoa!');

        $this->get('/xin-chao/Hoa123')
            ->assertNotFound();

        $this->get('/lien-ket')
            ->assertOk()
            ->assertSee('/giang-vien/GV001')
            ->assertSee('/xin-chao/Hoa');
    }

    public function test_contact_page_displays_contact_information(): void
    {
        $this->get('/lien-he')
            ->assertOk()
            ->assertSeeText('Liên hệ: Khoa Công nghệ thông tin - Trường Cao đẳng nghề Bách khoa Hà Nội - Email: cntt@hactech.edu.vn');
    }

    public function test_dashboard_displays_database_counts_and_breakdowns(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSeeText('Tổng số giảng viên')
            ->assertSeeText('Giảng viên có bằng sau đại học')
            ->assertSeeText('Tổ Kỹ thuật phần mềm')
            ->assertSeeText('Thạc sĩ')
            ->assertSeeText('2')
            ->assertSeeText('1');
    }

    public function test_lecturer_list_displays_eager_loaded_relations_and_missing_degree(): void
    {
        $this->get('/danh-sach-giang-vien')
            ->assertOk()
            ->assertSeeText('Trần Minh Đức')
            ->assertSeeText('Tổ Kỹ thuật phần mềm - Khoa Công nghệ thông tin')
            ->assertSeeText('Thạc sĩ')
            ->assertSeeText('Chưa cập nhật');
    }
}
