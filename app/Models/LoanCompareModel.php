<?php
namespace App\Models;
use CodeIgniter\Model;

class LoanCompareModel extends Model {
    protected $db;

    public function __construct(){
        $this->db = \Config\Database::connect();
    }

    public function getLoanComparisonData(){
        $result = [];
        // 1. คำนวณเดือนก่อนหน้า
        $now = date('Y-m-d');
        $dateNow = new \DateTime($now);
        $dateNow->modify('-1 month');
        $year = (int)$dateNow->format('Y');
        $month = (int)$dateNow->format('m');

        $lastDay = cal_days_in_month(CAL_GREGORIAN, $month, $year);
        $dateEnd = "{$year}-{$month}-{$lastDay}";

        $result['date_thai'] = $this->toThaiDate($dateEnd);

        
        ///เงินกู้เพื่อเหตุฉุกเฉิน
        $result['amount1'] = $this->sumLoanGroup(1);
       //เงินกู้ฉุกเฉินเพื่อการศึกษาบุตร แยกต่างหากจากเงินกู้ฉุกเฉิน

    //  select sum(loan_tmp_contact.lcont_amount_sal)
    //   into  : ldc_amountEdl
    //   from  loan_tmp_contact,   
    //          loan_m_sub_name
    //    where ( loan_tmp_contact.l_type_code = loan_m_sub_name.l_type_code ) and  
    //          ( loan_tmp_contact.lsub_code = loan_m_sub_name.lsub_code ) and  
    //          ( ( loan_tmp_contact.l_type_code = (1) )and 
    // 		 ( ( loan_tmp_contact.lsub_code in (4) )and 	
    //          ( loan_tmp_contact.lcont_amount_sal > 0 ) and  
    //          ( loan_tmp_contact.lcont_status_cont <> ('P') ) ));
    // if isnull (ldc_amountEdl) then ldc_amountEdl = 0
       
        ///เงินกูสามัญ้ที่ใช้หุ้น/เงินฝากค้ำ
        $result['amount2'] = $this->sumLoanByCodes([3,4,5,7,8,12,13,14,17,18,20,21,27,28,29], [2,3,4,7]) + $this->sumLoanSBK();
       //(( loan_tmp_contact.l_type_code in (2) ) and  
        //  ( ( loan_tmp_contact.lsub_code in (4,12,13,14,18,21,27,29,30,32,3,5,12,14,17,20,28,29,31,32))  and   
        
        ///เงินกู้พิเศษ*เคหะ
        $result['amount3'] = $this->sumLoanSpecial([5,6]);
       
        ///เงินกู้ที่ใช้บุคคลค้ำประกัน
        $result['amount4'] = $this->sumLoanOtherPersonGuarantee();  
        // (( loan_tmp_contact.l_type_code in (2) ) and
        // ( ( loan_tmp_contact.lsub_code in (1,2,9,10,11,15,16,19,22,23,24,25,26,33,34,35,36,37,38,39)) and

        ///เงินกู้ที่ใช้หุ้น
        $result['shr_sum_bth'] = $this->sumShrMember();

        ///รวมยอดเงินกู้
        $result['sum_amount'] = $result['amount1'] + $result['amount2'] + $result['amount3'] + $result['amount4'];

        // 3. เพิ่มข้อมูลสัญญาค้ำ (re_amount) และสัญญาตนเอง (main_amount)
        $result['re'] = $this->sumGroupedLoans('re');
        $result['main'] = $this->sumGroupedLoans('main');

        // 4. รวมยอดทั้งหมด
        $result['sum_all_total'] = array_sum($result['re']) + array_sum($result['main']);

        return $result;
    }


    // เงินกู้เพื่อเหตุฉุกเฉิน
    private function sumLoanGroup($groupId){
        return $this->db->query("
            SELECT SUM(l.lcont_amount_sal) AS total
            FROM loan_tmp_contact l
            JOIN loan_m_sub_name m ON l.l_type_code = m.l_type_code AND l.lsub_code = m.lsub_code
            WHERE m.group_id = ? AND l.lcont_amount_sal > 0 AND l.lcont_status_cont <> 'P'
        ", [$groupId])->getRow()->total ?? 0;
    }


    // เงินกู้สามัญ (ใช้หุ้น/เงินฝากค้ำ)
    private function sumLoanByCodes(array $codes, array $groups){
        return $this->db->query("
            SELECT SUM(l.lcont_amount_sal) AS total
            FROM loan_tmp_contact l
            JOIN loan_m_sub_name m ON l.l_type_code = m.l_type_code AND l.lsub_code = m.lsub_code
            WHERE l.lsub_code IN (" . implode(',', $codes) . ") 
              AND m.group_id IN (" . implode(',', $groups) . ")
              AND l.lcont_amount_sal > 0 AND l.lcont_status_cont <> 'P'
        ")->getRow()->total ?? 0;
    }

    private function sumLoanSBK(){
        return $this->db->query("
            SELECT SUM(l.lcont_amount_sal) AS total
            FROM loan_tmp_contact l
            JOIN loan_m_sub_name m ON l.l_type_code = m.l_type_code AND l.lsub_code = m.lsub_code
            WHERE l.lsub_code IN (7) AND m.group_id = 5
              AND l.lcont_amount_sal > 0 AND l.lcont_status_cont <> 'P'
        ")->getRow()->total ?? 0;
    }

    // เงินกู็พิเศษ
    private function sumLoanSpecial(array $groups){
        return $this->db->query("
            SELECT SUM(l.lcont_amount_sal) AS total
            FROM loan_tmp_contact l
            JOIN loan_m_sub_name m ON l.l_type_code = m.l_type_code AND l.lsub_code = m.lsub_code
            WHERE l.lsub_code NOT IN (6,7,8)
              AND m.group_id IN (" . implode(',', $groups) . ")
              AND l.lcont_amount_sal > 0 AND l.lcont_status_cont <> 'P'
        ")->getRow()->total ?? 0;
    }

    // เงินกู็ที่ใช้บุคคลค้ำประกัน
    private function sumLoanOtherPersonGuarantee(){
        return $this->db->query("
            SELECT SUM(l.lcont_amount_sal) AS total
            FROM loan_tmp_contact l
            JOIN loan_m_sub_name m ON l.l_type_code = m.l_type_code AND l.lsub_code = m.lsub_code
            WHERE l.lsub_code NOT IN (3,4,5,7,8,12,13,14,17,18,20,21,27,28,29)
              AND m.group_id IN (2,3,4,7)
              AND l.lcont_amount_sal > 0 AND l.lcont_status_cont <> 'P'
        ")->getRow()->total ?? 0;
    }

    // เงินกู็ใช้หุ้น
    private function sumShrMember(){
        return $this->db->query("
            SELECT SUM(s.shr_sum_bth) AS total
            FROM loan_tmp_contact l
            JOIN loan_m_sub_name m ON l.l_type_code = m.l_type_code AND l.lsub_code = m.lsub_code
            JOIN view_shr_mem_new s ON l.mem_id = s.mem_id
            WHERE l.lsub_code NOT IN (3,4,5,7,8,12,13,14,17,18,20,21,27,28,29)
              AND m.group_id IN (2,3,4,7)
              AND l.lcont_amount_sal > 0 AND l.lcont_status_cont <> 'P'
        ")->getRow()->total ?? 0;
    }

    private function sumGroupedLoans($type){
        // ข้อมูล config
        $config = [
            're' => [
                [ 'cond' => 'IN (22,9)', 'group' => '2,3,4,7' ], //เงินกู้พัฒนาคุณภาพชีวิต
                [ 'cond' => 'NOT IN (22,9,16,19,26,3,4,5,12,13,14,17,18,20,21,27,28,29)', 'group' => '2,3,4,7' ],  //สามันใบฟ้า
                [ 'cond' => 'NOT IN (1,2,6,7,8,9,22,10,11,15,23,24,25,26,3,4,5,12,13,14,17,18,20,21,27,28,29)', 'group' => '3,4,7' ], //น้ำท่วม
                [ 'cond' => 'NOT IN (22,9,11,1,19,16,3,4,5,12,13,14,17,18,20,21,28,29)', 'group' => '7' ]  //โควิด
            ],
            'main' => [
                [ 'cond' => 'IN (22,9)', 'group' => '2,3,4,7' ],  
                [ 'cond' => 'NOT IN (22,9,16,19,26,3,4,5,12,13,14,17,18,20,21,27,28,29)', 'group' => '2,3,4,7' ],
                [ 'cond' => 'NOT IN (1,2,6,7,8,9,22,10,11,15,23,24,25,26,3,4,5,12,13,14,17,18,20,21,27,28,29)', 'group' => '3,4,7' ],
                [ 'cond' => 'NOT IN (22,9,11,1,19,16,3,4,5,12,13,14,17,18,20,21,28,29)', 'group' => '7' ]  
            ]
        ];

        $totals = [];
        foreach ($config[$type] as $conf) {
            $sql = "
                SELECT SUM(l.lcont_amount_sal) AS total
                FROM loan_tmp_contact l
                JOIN loan_m_sub_name m ON l.l_type_code = m.l_type_code AND l.lsub_code = m.lsub_code
                JOIN view_loan_tmp_contact_main v ON l.lcont_id = v.lcont_id
                WHERE l.lsub_code {$conf['cond']}
                AND m.group_id IN ({$conf['group']})
                AND l.lcont_amount_sal > 0
                AND l.lcont_status_cont <> 'P'
                AND " . ($type === 're' ? "l.lcont_id <> v.lcont_id_main" : "l.lcont_id = v.lcont_id_main");

            $totals[] = $this->db->query($sql)->getRow()->total ?? 0;
        }

        return $totals;
    }

    private function toThaiDate($dateStr) {
        $monthNames = ['','มกราคม','กุมภาพันธ์','มีนาคม','เมษายน','พฤษภาคม','มิถุนายน','กรกฎาคม','สิงหาคม','กันยายน','ตุลาคม','พฤศจิกายน','ธันวาคม'];
        $date = new \DateTime($dateStr);
        $day = $date->format('d');
        $month = $monthNames[(int)$date->format('m')];
        $year = (int)$date->format('Y') + 543;
        return "วันที่ {$day} {$month} พ.ศ. {$year}";
    }
}
