<?php

namespace App\Models;

use CodeIgniter\Model;

class Loan_t_pay_savingModel extends Model{
    protected $table = 'loan_t_pay_saving';

    public function getReport($month, $year){
        return $this->db->table('loan_t_pay_saving')
            ->select('loan_t_pay_saving.*, mem_h_member.empid, mem_h_member.fname, mem_h_member.lname')
            ->join('mem_h_member', 'mem_h_member.mem_id = loan_t_pay_saving.mem_id')
            ->where('loan_t_pay_saving.lcont_id LIKE', 'NCR%')
            ->where('loan_t_pay_saving.month', $month)
            ->where('loan_t_pay_saving.year', $year)
            ->where('loan_t_pay_saving.flag_success !=', 'Y')
            ->get()
            ->getResult();
    }    
}
