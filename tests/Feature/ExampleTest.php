<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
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
}
