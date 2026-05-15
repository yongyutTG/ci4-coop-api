<?php
namespace App\Controllers\all_member;
use App\Controllers\BaseController;
use App\Models\all_member\allmemberModel;


class allmemberController extends BaseController
{
    protected $allmember;
    public function __construct(){
        $this->allmember = new allmemberModel();
    }

    public function index(){
    $limit = 50; 
    $page = $this->request->getGet('page') ?? 1;
    $month = $this->request->getGet('month');
    $year = $this->request->getGet('year');
    $offset = ($page - 1) * $limit;
    
    try {
            // ดึงข้อมูลสมาชิก
            $members = $this->allmember->getMembersByMonthYear($limit, $offset, $month, $year);
            $total = $this->allmember->countMembersByMonthYear($month, $year);

            log_message('info', '[รายชื่อสมาชิกทั้งหมดประจำเดือน] Request - page: ' . $page . ', month: ' . $month . ', year: ' . $year . ', IP: ' . $this->request->getIPAddress());
            log_message('info', '[รายชื่อสมาชิกทั้งหมดประจำเดือน] Response - total: ' . $total . ', count_this_page: ' . count($members));
            log_message('info', '[รายชื่อสมาชิกทั้งหมดประจำเดือน] View member list successful');

            $data = [
                'offset' => $offset,
                'members' => $members,
                'total' => $total,
                'page' => $page,
                'limit' => $limit,
                'month' => $month,
                'year' => $year
            ];

            return view('templates/header', $data)
                . view('templates/navbar', $data)
                . view('pages/all_member/index', $data)
                . view('templates/footer', $data);

        } catch (\Throwable $e) {
            log_message('error', '[รายชื่อสมาชิกทั้งหมดประจำเดือน] Error: ' . $e->getMessage());
            return view('errors/html/error_500', ['message' => 'ไม่สามารถโหลดข้อมูลสมาชิกได้']);
        }
    }

}