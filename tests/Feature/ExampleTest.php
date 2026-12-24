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

    public function test_resource_routes_are_named_and_legacy_list_route_is_removed(): void
    {
        $this->get('/gioi-thieu')
            ->assertOk()
            ->assertSeeText('Hệ thống quản lý giảng viên');

        $response = $this->get('/giang-vien')
            ->assertOk()
            ->assertSeeText('Trần Minh Đức');
        $response->assertSee('class="nav-link active"', false)
            ->assertSee('href="'.route('giangvien.index').'"', false)
            ->assertSee('Thêm giảng viên');

        $this->get('/danh-sach-giang-vien')->assertNotFound();
        $this->assertSame('/giang-vien', route('giangvien.index', [], false));
        $this->assertSame('/giang-vien/create', route('giangvien.create', [], false));
        $this->assertSame('/giang-vien', route('giangvien.store', [], false));
        $this->assertSame('/giang-vien/1', route('giangvien.show', ['giangvien' => 1], false));
        $this->assertSame('/giang-vien/1', route('giangvien.update', ['giangvien' => 1], false));
        $this->assertSame('/giang-vien/1', route('giangvien.destroy', ['giangvien' => 1], false));
        $this->assertSame('/giang-vien/1/edit', route('giangvien.edit', ['giangvien' => 1], false));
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
        $this->get('/giang-vien')
            ->assertOk()
            ->assertSeeText('Trần Minh Đức')
            ->assertSeeText('Tổ Kỹ thuật phần mềm')
            ->assertSeeText('Thạc sĩ')
            ->assertSeeText('Chưa cập nhật')
            ->assertSeeText('Hiển thị 2 / 2 giảng viên');
    }

    public function test_lecturer_list_is_paginated_ten_per_page_with_bootstrap_links(): void
    {
        $to = DonVi::where('ten_don_vi', 'Tổ Kỹ thuật phần mềm')->firstOrFail();
        GiangVien::factory()->count(9)->create([
            'donvi_id' => $to->id,
            'bangcap_id' => null,
        ]);

        $response = $this->get('/giang-vien')
            ->assertOk()
            ->assertSeeText('Hiển thị')
            ->assertSeeText('đến')
            ->assertSeeText('trong tổng số')
            ->assertSeeText('kết quả')
            ->assertSee('pagination', false);

        $this->assertSame(11, substr_count($response->getContent(), '<tr>'));
    }

    public function test_show_route_binds_lecturer_and_returns_not_found_for_unknown_id(): void
    {
        $this->get(route('giangvien.show', ['giangvien' => 1], false))
            ->assertOk()
            ->assertSeeText('Hồ sơ giảng viên')
            ->assertSeeText('Trần Minh Đức')
            ->assertSeeText('Tổ Kỹ thuật phần mềm - Khoa Công nghệ thông tin')
            ->assertSeeText('Thạc sĩ');

        $this->get('/giang-vien/999')->assertNotFound();
    }

    public function test_create_form_lists_faculties_teams_and_degrees(): void
    {
        $this->get('/giang-vien/create')
            ->assertOk()
            ->assertSeeText('Thêm giảng viên mới')
            ->assertSeeText('Khoa Công nghệ thông tin')
            ->assertSeeText('Tổ Kỹ thuật phần mềm')
            ->assertSeeText('Thạc sĩ');
    }

    public function test_store_generates_the_next_lecturer_code_and_redirects(): void
    {
        $to = DonVi::where('ten_don_vi', 'Tổ Kỹ thuật phần mềm')->firstOrFail();
        $thacSi = BangCap::where('ten_bang_cap', 'Thạc sĩ')->firstOrFail();

        $this->post('/giang-vien', [
            'ho_ten' => 'Nguyễn Minh Anh',
            'email' => 'minhanh@example.test',
            'so_dien_thoai' => '0912345678',
            'donvi_id' => $to->id,
            'bangcap_id' => $thacSi->id,
        ])->assertRedirect(route('giangvien.index'))
            ->assertSessionHas('success', 'Đã thêm giảng viên Nguyễn Minh Anh (mã GV003).');

        $this->assertDatabaseHas('giangvien', [
            'ma_gv' => 'GV003',
            'ho_ten' => 'Nguyễn Minh Anh',
            'donvi_id' => $to->id,
            'bangcap_id' => $thacSi->id,
        ]);

        $this->get(route('giangvien.index'))
            ->assertOk()
            ->assertSeeText('Đã thêm giảng viên Nguyễn Minh Anh (mã GV003).');
    }

    public function test_store_rejects_invalid_fields_with_vietnamese_messages(): void
    {
        $this->from(route('giangvien.create'))
            ->post(route('giangvien.store'), [
                'ho_ten' => '',
                'email' => 'not-an-email',
                'so_dien_thoai' => '123',
                'donvi_id' => 999,
                'bangcap_id' => 999,
            ])
            ->assertRedirect(route('giangvien.create'))
            ->assertSessionHasErrors(['ho_ten', 'email', 'so_dien_thoai', 'donvi_id', 'bangcap_id']);

        $this->get(route('giangvien.create'))
            ->assertOk()
            ->assertSeeText('Vui lòng nhập họ và tên.')
            ->assertSeeText('Email không đúng định dạng.')
            ->assertSeeText('Số điện thoại phải gồm 10 chữ số và bắt đầu bằng số 0.')
            ->assertSeeText('Đơn vị đã chọn không tồn tại.')
            ->assertSeeText('Bằng cấp đã chọn không tồn tại.');
    }

    public function test_store_rejects_duplicate_email_with_custom_message(): void
    {
        $to = DonVi::where('ten_don_vi', 'Tổ Kỹ thuật phần mềm')->firstOrFail();

        $this->from(route('giangvien.create'))
            ->post(route('giangvien.store'), [
                'ho_ten' => 'Nguyễn Minh Anh',
                'email' => 'ductm@example.test',
                'so_dien_thoai' => '0912345678',
                'donvi_id' => $to->id,
            ])
            ->assertRedirect(route('giangvien.create'))
            ->assertSessionHasErrors([
                'email' => 'Email này đã được dùng cho giảng viên khác.',
            ]);
    }

    public function test_layout_displays_flash_error_message(): void
    {
        $this->withSession(['error' => 'Không thể thực hiện thao tác.'])
            ->get('/giang-vien')
            ->assertOk()
            ->assertSeeText('Không thể thực hiện thao tác.');
    }
}
