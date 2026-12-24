<?php

namespace App\Http\Controllers;

class HomeController extends Controller
{
    public function index()
    {
        $tenKhoa = 'Khoa Công nghệ thông tin';

        $thongKe = [
            'Tổng số giảng viên' => 16,
            'Tổ chuyên môn' => 3,
            'Giảng viên có bằng Thạc sĩ' => 9,
        ];

        $chucNang = [
            'Quản lý hồ sơ giảng viên',
            'Tìm kiếm giảng viên',
            'Đăng ký, đăng nhập',
            'Phân quyền người dùng',
        ];

        return view('home', compact(
            'tenKhoa',
            'thongKe',
            'chucNang'
        ));
    }
}
