<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class Home extends BaseController
{
    public function index(): string
    {
        $data = [
            'title' => 'หน้าแรก',
            'message' => 'ยินดีต้อนรับสู่ระบบสมาชิก',
        ];

        // ดึงข้อมูลวันที่และเวลา
        // $data['current_datetime'] = date('Y-m-d H:i:s');

        // หากต้องการดึงข้อมูลจากฐานข้อมูล
    //     $db = \Config\Database::connect();
    // $query = $db->query("SELECT CONVERT(VARCHAR, GETDATE(), 120) AS current_datetime"); // รูปแบบ: YYYY-MM-DD HH:MM:SS
    // $row = $query->getRow();

    // $data['current_datetime'] = $row ? $row->current_datetime : 'ไม่สามารถดึงเวลาได้';

    return view('templates/header', $data)
     . view('templates/navbar', $data)
     . view('pages/home', $data)
     . view('templates/footer', $data);

    }
}
