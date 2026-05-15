<?php
namespace App\Controllers\Api;
use CodeIgniter\RESTful\ResourceController;
use App\Models\search_member_model;
class member_controller  extends ResourceController{
    protected $search_member_model;
    public function __construct(){
        $this->search_member_model = new search_member_model(); }

    public function show($memid = null){
        if(empty($memid)){
            return $this->fail("กรุณาระบุรหัสสมาชิก");
        }
    //echo "memid: " . $memid;

        $member  = $this->search_member_model->GetMemberByMember($memid);
        if(empty($member)){
            log_message('warning', 'ไม่พบข้อมูลสมาชิก memid: ' . $memid);
            return $this->response->setJSON([
                'status' => 'error',
                'message' => "ไม่พบข้อมูลสมาชิก",
                'data' => null
            ], 404);
        }
        $saving  = $this->search_member_model->GetSavingAccountsByMember($memid);
        $loan    = $this->search_member_model->GetLoanByMember($memid);
        $stock   = $this->search_member_model->GetStockByMember($memid);

        log_message('info', 'ดึงข้อมูลสมาชิกสำเร็จ memid: ' . $memid);
        return $this->response->setJSON([
            "status" => "success",
            "member" => $member,
            "saving_accounts" => $saving,
            "stock" => $stock,
            "loan" => $loan
        ]);
    }
}
