<?php
namespace App\Controllers\egp;
use App\Controllers\BaseController;
use App\Models\egp\egpModel;

;

class EgpController extends BaseController
{
    protected $egp;

    public function __construct()
    {
        $this->egp = new egpModel();
    }

    public function index()
    {
        $month = $this->request->getGet('month');
        $year  = $this->request->getGet('year');
        $page  = $this->request->getGet('page') ?? 1;

        $limit = 50;
        $offset = ($page - 1) * $limit;

        $data = [
            'month' => $month,
            'year' => $year,
            'page' => $page,
            'limit' => $limit,
            'members' => [],
            'total' => 0,
            'offset' => $offset,
        ];

    try {
        if ($month && $year) {
            $data['members'] = $this->egp->EgpgetMembersByMonthYear($limit, $offset, $month, $year);
            $data['total'] = $this->egp->EgpcountMembersByMonthYear($month, $year);

        }
            log_message('info', '[รายชื่อสมาชิกทั้งหมดประจำเดือน] Request - page: ' . $page . ', month: ' . $month . ', year: ' . $year . ', IP: ' . $this->request->getIPAddress());
            log_message('info', '[รายชื่อสมาชิกทั้งหมดประจำเดือน] View member list successful');

        
            return view('templates/header', $data)
                . view('templates/navbar', $data)
                . view('pages/egp/index', $data)
                . view('templates/footer', $data);
    
    } catch (\Throwable $e) {
            log_message('error', '[รายชื่อสมาชิกทั้งหมดประจำเดือน] Error: ' . $e->getMessage());
            return view('errors/html/error_404', ['message' => 'ไม่สามารถโหลดข้อมูลสมาชิกได้']);
     }
    }
}
