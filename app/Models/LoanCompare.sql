-- เงินกู็เพื่อเหตุฉุกเฉิน
select sum(loan_tmp_contact.lcont_amount_sal)
  into :ldc_amount1
  from loan_tmp_contact
       join loan_m_sub_name
       on loan_tmp_contact.l_type_code = loan_m_sub_name.l_type_code
       and loan_tmp_contact.lsub_code = loan_m_sub_name.lsub_code
 where loan_tmp_contact.l_type_code = 1
   and loan_tmp_contact.lsub_code <> 4
   and loan_tmp_contact.lcont_amount_sal > 0
   and loan_tmp_contact.lcont_status_cont <> 'P';
if isnull(ldc_amount1) then ldc_amount1 = 0

-- เงินกู้ฉุกเฉินเพื่อการศึกษาบุตร
select sum(loan_tmp_contact.lcont_amount_sal)
  into :ldc_amountEdl
  from loan_tmp_contact
       join loan_m_sub_name
       on loan_tmp_contact.l_type_code = loan_m_sub_name.l_type_code
       and loan_tmp_contact.lsub_code = loan_m_sub_name.lsub_code
 where loan_tmp_contact.l_type_code = 1
   and loan_tmp_contact.lsub_code = 4
   and loan_tmp_contact.lcont_amount_sal > 0
   and loan_tmp_contact.lcont_status_cont <> 'P';
if isnull(ldc_amountEdl) then ldc_amountEdl = 0

-- เงินกูสามัญ้ที่ใช้หุ้น/เงินฝากค้ำ
select sum(loan_tmp_contact.lcont_amount_sal)
  into :ldc_amount2
  from loan_tmp_contact
       join loan_m_sub_name
       on loan_tmp_contact.l_type_code = loan_m_sub_name.l_type_code
       and loan_tmp_contact.lsub_code = loan_m_sub_name.lsub_code
 where loan_tmp_contact.l_type_code = 2
   and loan_tmp_contact.lsub_code in (4,12,13,14,18,21,27,29,30,32,3,5,14,17,20,28,31)
   and loan_tmp_contact.lcont_amount_sal > 0
   and loan_tmp_contact.lcont_status_cont <> 'P';
if isnull(ldc_amount2) then ldc_amount2 = 0
ldc_amount2 = ldc_amount2 + ldc_amountEdl   -- บวก เงินกู้ฉุกเฉินเพื่อการศึกษาบุตร

-- เงินกู็ที่ใช้บุคคลค้ำ
select sum(loan_tmp_contact.lcont_amount_sal)
  into :ldc_amount4
  from loan_tmp_contact
       join loan_m_sub_name
       on loan_tmp_contact.l_type_code = loan_m_sub_name.l_type_code
       and loan_tmp_contact.lsub_code = loan_m_sub_name.lsub_code
 where loan_tmp_contact.l_type_code = 2
   and loan_tmp_contact.lsub_code in (1,2,9,10,11,15,16,19,22,23,24,25,26,33,34,35,36,37,38,39)
   and loan_tmp_contact.lcont_amount_sal > 0
   and loan_tmp_contact.lcont_status_cont <> 'P';
if isnull(ldc_amount4) then ldc_amount4 = 0

-- เงินกู้พิเศษ*เคหะ
select sum(loan_tmp_contact.lcont_amount_sal)
  into :ldc_amount3
  from loan_tmp_contact
       join loan_m_sub_name
       on loan_tmp_contact.l_type_code = loan_m_sub_name.l_type_code
       and loan_tmp_contact.lsub_code = loan_m_sub_name.lsub_code
 where loan_tmp_contact.l_type_code = 3
   and loan_tmp_contact.lcont_amount_sal > 0
   and loan_tmp_contact.lcont_status_cont <> 'P';
if isnull(ldc_amount3) then ldc_amount3 = 0

-- จำนวนหุ้นทั้งหมดของสมาชิกที่ใช้บุคคลค้ำประกัน
select sum(view_shr_mem_new.shr_sum_bth)
  into :ldc_shr_sum_bth
  from loan_tmp_contact
       join loan_m_sub_name
       on loan_tmp_contact.l_type_code = loan_m_sub_name.l_type_code
       and loan_tmp_contact.lsub_code = loan_m_sub_name.lsub_code
       join view_shr_mem_new
       on loan_tmp_contact.mem_id = view_shr_mem_new.mem_id
 where loan_tmp_contact.lsub_code not in (3,4,5,7,8,12,13,14,17,18,20,21,27,28,29)
   and loan_m_sub_name.group_id in (2,3,4,7)
   and loan_tmp_contact.lcont_amount_sal > 0
   and loan_tmp_contact.lcont_status_cont <> 'P';
if isnull(ldc_shr_sum_bth) then ldc_shr_sum_bth = 0

-- insert 
ll_row = dw_show.insertrow(0)
ls_date = "วันที่ "+String (day(ld_date_end)) + " "  +f_thai_month(month(ld_date_end))+"  พ.ศ. "+String(year(  ld_date_end )+543 )
dw_show.Object.end_date[ll_row] =  ls_date 

-- เงินกู้เพื่อเหตุฉุกเฉิน
dw_show.Object.amount1[ll_row]= ldc_amount1

-- เงินกูสามัญ้ที่ใช้หุ้น/เงินฝากค้ำ เพิ่ม SBK
dw_show.Object.amount2[ll_row]= ldc_amount2

-- เงินกู้พิเศษ*เคหะ
dw_show.Object.amount3[ll_row]= ldc_amount3

-- เงินกู็ที่ใช้บุคคลค้ำ
dw_show.Object.amount4[ll_row]= ldc_amount4

-- จำนวนหุ้นทั้งหมดของสมาชิกที่ใช้บุคคลค้ำประกัน
dw_show.Object.shr_sum_bth[ll_row]= ldc_shr_sum_bth

-- รวมยอดหนี้คงเหลือ
ldc_sum_amount =  ldc_amount1 + ldc_amount2 + ldc_amount3 + ldc_amount4   
dw_show.Object.sum_amount[ll_row] =  ldc_sum_amount

-- รวมอัตราร้อยละ
ldc_per_amount1 = dw_show.Object.per_amount1[dw_show.GetRow()]
ldc_per_amount2 = dw_show.Object.per_amount2[dw_show.GetRow()]
ldc_per_amount3 = dw_show.Object.per_amount3[dw_show.GetRow()]


ldc_per_amount4 = dw_show.Object.per_amount4[dw_show.GetRow()]
ldc_sum_per_amount = ldc_per_amount1+ldc_per_amount2+ldc_per_amount3+ldc_per_amount4
dw_show.Object.sum_per_amount[ll_row] =  ldc_sum_per_amount

-- สัญญาที่รับภาระค้ำประกัน  เงินกู้พัฒนาชีวิต  
 select sum(loan_tmp_contact.lcont_amount_sal)
  into  : ldc_re_amount1
  from  loan_tmp_contact,   
         loan_m_sub_name ,
         view_loan_tmp_contact_main  
   where ( loan_tmp_contact.l_type_code = loan_m_sub_name.l_type_code ) and  
         ( loan_tmp_contact.lsub_code = loan_m_sub_name.lsub_code ) and  
         ( loan_tmp_contact.lcont_id = view_loan_tmp_contact_main.lcont_id ) and 			
         ( ( loan_tmp_contact.lsub_code in (9) ) and 
			( loan_tmp_contact.l_type_code in (2)  and  
        // ( loan_m_sub_name.l_type_code in (2,3,4,7) ) and  
         ( loan_tmp_contact.lcont_id <> view_loan_tmp_contact_main.lcont_id_main ) and  
         ( loan_tmp_contact.lcont_amount_sal > 0 ) and  
         ( loan_tmp_contact.lcont_status_cont <> ('P') ) ) ) ; 
if isnull (ldc_re_amount1) then ldc_re_amount1 = 0
-- Messagebox(' ldc_re_amount1 ',string(ldc_re_amount1  ))	

-- สัญญาที่รับภาระค้ำประกัน   สามัญ
 select sum(loan_tmp_contact.lcont_amount_sal)
  into  : ldc_re_amount2
  from  loan_tmp_contact,   
         loan_m_sub_name ,
         view_loan_tmp_contact_main  
   where ( loan_tmp_contact.l_type_code = loan_m_sub_name.l_type_code ) and  
         ( loan_tmp_contact.lsub_code = loan_m_sub_name.lsub_code ) and  
         ( loan_tmp_contact.lcont_id = view_loan_tmp_contact_main.lcont_id ) and  
         ( ( loan_tmp_contact.lsub_code  not in (22,9,16,19,26,3,4,5,12,13,14,17,18,20,21,27,28,29) ) and
         //( loan_m_sub_name.l_type_code in (2,3,4,7) ) and  
				( loan_tmp_contact.l_type_code in (2))  and  
         ( loan_tmp_contact.lcont_id <> view_loan_tmp_contact_main.lcont_id_main ) and  
         ( loan_tmp_contact.lcont_amount_sal > 0 ) and  
         ( loan_tmp_contact.lcont_status_cont <> ('P') ) ) ;   
if isnull (ldc_re_amount2) then ldc_re_amount2 = 0
-- Messagebox(' ldc_re_amount2 ',string(ldc_re_amount2  ))	

-- สัญญาที่รับภาระค้ำประกัน   น้ำท่วม
 select sum(loan_tmp_contact.lcont_amount_sal)
  into  : ldc_re_amount3
  from  loan_tmp_contact,   
         loan_m_sub_name ,
         view_loan_tmp_contact_main  
   where ( loan_tmp_contact.l_type_code = loan_m_sub_name.l_type_code ) and  
         ( loan_tmp_contact.lsub_code = loan_m_sub_name.lsub_code ) and  
         ( loan_tmp_contact.lcont_id = view_loan_tmp_contact_main.lcont_id ) and  
         ( ( loan_tmp_contact.lsub_code  not in (22,9,11,1,26,3,4,5,12,13,14,17,18,20,21,27,28,29) ) and
			( loan_tmp_contact.l_type_code in (2))  and  
         //( loan_m_sub_name.group_id in (3,4,7) ) and  
         ( loan_tmp_contact.lcont_id <> view_loan_tmp_contact_main.lcont_id_main ) and  
         ( loan_tmp_contact.lcont_amount_sal > 0 ) and  
         ( loan_tmp_contact.lcont_status_cont <> ('P') ) ) ;   
if isnull (ldc_re_amount3) then ldc_re_amount3 = 0
-- Messagebox(' ldc_re_amount3 ',string(ldc_re_amount3  ))	
-- สัญญาที่รับภาระค้ำประกัน   โควิต
 select sum(loan_tmp_contact.lcont_amount_sal)
  into  : ldc_re_amount4
  from  loan_tmp_contact,   
         loan_m_sub_name ,
         view_loan_tmp_contact_main  
   where ( loan_tmp_contact.l_type_code = loan_m_sub_name.l_type_code ) and  
         ( loan_tmp_contact.lsub_code = loan_m_sub_name.lsub_code ) and  
         ( loan_tmp_contact.lcont_id = view_loan_tmp_contact_main.lcont_id ) and  
         ( ( loan_tmp_contact.lsub_code not in (22,9,11,1,19,16,3,4,5,12,13,14,17,18,20,21,27,28,29) ) and  
			( loan_tmp_contact.l_type_code in (2))  and  
        // ( loan_m_sub_name.group_id in (7) ) and  
         ( loan_tmp_contact.lcont_id <> view_loan_tmp_contact_main.lcont_id_main ) and  
         ( loan_tmp_contact.lcont_amount_sal > 0 ) and  
         ( loan_tmp_contact.lcont_status_cont <> ('P') ) ) ;   
if isnull (ldc_re_amount4) then ldc_re_amount4 = 0
-- Messagebox(' ldc_re_amount4 ',string(   ldc_re_amount4  ))				

-- สัญญาตนเอง  เงินกู้พัฒนาชีวิต
  select sum(loan_tmp_contact.lcont_amount_sal)
  into  : ldc_main_amount1
  from  loan_tmp_contact,   
         loan_m_sub_name ,
         view_loan_tmp_contact_main  
   where ( loan_tmp_contact.l_type_code = loan_m_sub_name.l_type_code ) and  
         ( loan_tmp_contact.lsub_code = loan_m_sub_name.lsub_code ) and  
         ( loan_tmp_contact.lcont_id = view_loan_tmp_contact_main.lcont_id ) and  
         ( ( loan_tmp_contact.lsub_code in (9) ) and  
         ( loan_tmp_contact.lcont_amount_sal > 0 ) and  
         ( loan_tmp_contact.lcont_status_cont <> ('P') ) AND 
			( loan_tmp_contact.l_type_code in (2))  and  
    --  ( loan_m_sub_name.l_type_code in (2,3,4,7) ) AND  
         ( loan_tmp_contact.lcont_id = view_loan_tmp_contact_main.lcont_id_main ) ) ;    
if isnull (ldc_main_amount1) then ldc_main_amount1 = 0

-- สัญญาตนเอง  สามัญฟ้า
select sum(loan_tmp_contact.lcont_amount_sal)
  into  : ldc_main_amount2
  from  loan_tmp_contact,   
         loan_m_sub_name ,
         view_loan_tmp_contact_main 
   where ( loan_tmp_contact.l_type_code = loan_m_sub_name.l_type_code ) and  
         ( loan_tmp_contact.lsub_code = loan_m_sub_name.lsub_code ) and  
         ( loan_tmp_contact.lcont_id = view_loan_tmp_contact_main.lcont_id ) and  
        ( ( loan_tmp_contact.lsub_code  not in (22,9,16,19,26,3,4,5,12,13,14,17,18,20,21,27,28,29) ) and
		  ( loan_tmp_contact.l_type_code in (2))  and  
        // ( loan_m_sub_name.l_type_code in (2,3,4,7) ) and  
         ( loan_tmp_contact.lcont_id = view_loan_tmp_contact_main.lcont_id_main ) and  
         ( loan_tmp_contact.lcont_amount_sal > 0 ) and  
         ( loan_tmp_contact.lcont_status_cont <> ('P') ) );  
if isnull (ldc_main_amount2) then ldc_main_amount2 = 0
       
-- สัญญาตนเอง    น้ำท่วม		 
  select sum(loan_tmp_contact.lcont_amount_sal)
  into  : ldc_main_amount3
  from  loan_tmp_contact,   
         loan_m_sub_name ,
         view_loan_tmp_contact_main 
   where ( loan_tmp_contact.l_type_code = loan_m_sub_name.l_type_code ) and  
         ( loan_tmp_contact.lsub_code = loan_m_sub_name.lsub_code ) and  
         ( loan_tmp_contact.lcont_id = view_loan_tmp_contact_main.lcont_id ) and  
          ( loan_tmp_contact.lcont_id = view_loan_tmp_contact_main.lcont_id ) and  
	    ( ( loan_tmp_contact.lsub_code not in (1,2,6,7,8,9,22,10,11,15,23,24,25,26,3,4,5,12,13,14,17,18,20,21,27,28,29) ) and  
		 ( loan_tmp_contact.l_type_code in (2))  and  
         // ( loan_m_sub_name.group_id in (3,4,7) ) and  
	     ( loan_tmp_contact.lcont_id = view_loan_tmp_contact_main.lcont_id_main ) and  
         ( loan_tmp_contact.lcont_amount_sal > 0 ) and  
         ( loan_tmp_contact.lcont_status_cont <> ('P') ));
if isnull (ldc_main_amount3) then ldc_main_amount3 = 0
    
-- สัญญาตนเอง  โควิต
  select sum(loan_tmp_contact.lcont_amount_sal)
  into  : ldc_main_amount4
  from  loan_tmp_contact,   
         loan_m_sub_name ,
         view_loan_tmp_contact_main 
   where ( loan_tmp_contact.l_type_code = loan_m_sub_name.l_type_code ) and  
         ( loan_tmp_contact.lsub_code =loan_m_sub_name.lsub_code ) and  
         ( loan_tmp_contact.lcont_id = view_loan_tmp_contact_main.lcont_id ) and  
         ( ( loan_tmp_contact.lsub_code not in (22,9,11,1,19,16,3,4,5,12,13,14,17,18,20,21,27,28,29) ) and  
			( loan_tmp_contact.l_type_code in (2))  and  
        // ( loan_m_sub_name.group_id in (7) ) and 
         ( loan_tmp_contact.lcont_amount_sal > 0 ) and  
          ( loan_tmp_contact.lcont_status_cont <> ('P') ));
if isnull (ldc_main_amount4) then ldc_main_amount4 = 0

-- insert data
-- //////////สัญญาที่รับภาระค้ำประกัน  เงินกู้พัฒนาชีวิต  
dw_show.Object.re_amount1[ll_row]= ldc_re_amount1
//////////สัญญาที่รับภาระค้ำประกัน   สามัญ
dw_show.Object.re_amount2 [ll_row]= ldc_re_amount2
//////////สัญญาที่รับภาระค้ำประกัน   น้ำท่วม
dw_show.Object.re_amount3[ll_row]= ldc_re_amount3
//////////สัญญาที่รับภาระค้ำประกัน   โควิต
dw_show.Object.re_amount4[ll_row]= ldc_re_amount4
//////////sum สัญญาที่รับภาระ
ldc_sum_re_amount =  ldc_re_amount1 + ldc_re_amount2 + ldc_re_amount3 + ldc_re_amount4   
dw_show.Object.sum_re_amount[ll_row] =  ldc_sum_re_amount

-- ///////สัญญาตนเอง  เงินกู้พัฒนาชีวิต
dw_show.Object.main_amount1[ll_row]= ldc_main_amount1
-- ///////สัญญาตนเอง  สามัญฟ้า
dw_show.Object.main_amount2[ll_row]= ldc_main_amount2
-- //////สัญญาตนเอง    น้ำท่วม		
dw_show.Object.main_amount3[ll_row]= ldc_main_amount3       
-- //////สัญญาตนเอง  โควิต
dw_show.Object.main_amount4[ll_row]= ldc_main_amount4
//////////sum สัญญาตนเอง
ldc_sum_main_all =  ldc_main_amount1 + ldc_main_amount2 + ldc_main_amount3+ ldc_main_amount4   
dw_show.Object.sum_main_amount[ll_row] =  ldc_sum_main_all

/////toltal 
//sum เงินกู้พัฒนาคุณภาพชีวิต
ldc_sum_toltal1 =  ldc_re_amount1 + ldc_main_amount1
dw_show.Object.sum_toltal1[ll_row] =  ldc_sum_toltal1
//sum สามัญฟ้า
ldc_sum_toltal2 = ldc_re_amount2 + ldc_main_amount2
dw_show.Object.sum_toltal2[ll_row] =  ldc_sum_toltal2
//sum น้ำท่วม
ldc_sum_toltal3 = ldc_re_amount3 + ldc_main_amount3
dw_show.Object.sum_toltal3[ll_row] =  ldc_sum_toltal3
//sum วิกฤตโควิด
ldc_sum_toltal4 = ldc_re_amount4 + ldc_main_amount4
dw_show.Object.sum_toltal4[ll_row] =  ldc_sum_toltal4
//รวม
ldc_sum_all_total =   ldc_re_amount1 + ldc_re_amount2 + ldc_re_amount3 + ldc_re_amount4 + ldc_main_amount1 + ldc_main_amount2 + ldc_main_amount3+ ldc_main_amount4   
dw_show.setitem(ll_row, "sum_all_total" , dec(ldc_sum_all_total))

Messagebox("ผลการทำงาน","ดึงข้อมูลเรียบร้อยแล้ว")

