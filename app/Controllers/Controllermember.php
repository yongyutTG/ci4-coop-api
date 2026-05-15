<?php
namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;
use App\Models\Modelmember;

class Controllermember extends ResourceController
{
    protected $Modelmember;
    
    public function __construct(){
        $this->Modelmember = new Modelmember(); 
    }

    public function show($memid = null)
    {
        // ตรวจสอบว่า $id เป็นค่าว่างหรือไม่
        if (empty($memid)) {
            log_message('warning', 'ร้องขอข้อมูลสมาชิกโดยไม่ระบุ memid');
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'กรุณาระบุรหัสสมาชิก',
                'data' => null
            ], 400);
        }

        // ตรวจสอบรูปแบบของ $id (ตัวอย่าง: ต้องเป็นตัวเลขเท่านั้น)
        if (!is_numeric($memid)) {
            log_message('warning', 'ร้องขอข้อมูลสมาชิก memid ไม่ถูกต้อง: ' . $memid);
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'รหัสสมาชิกต้องเป็นตัวเลขเท่านั้น',
                'data' => null
            ], 400);
        }

        // เรียกฟังก์ชันจากโมเดลเพื่อดึงข้อมูลตาม mem_id
        $data = $this->Modelmember->getMemberDetailById($memid);
   
        if ($data) {
            log_message('info', 'ดึงข้อมูลสมาชิกสำเร็จ memid: ' . $memid);
            return $this->response->setJSON([
                'status' => 'success',
                'data' => $data
            ], 200);
        } else {
            log_message('notice', 'ไม่พบข้อมูลสมาชิก memid: ' . $memid);
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'ไม่พบข้อมูล',
                'data' => null
            ], 404);
        }

          
       
    }

    
   }
