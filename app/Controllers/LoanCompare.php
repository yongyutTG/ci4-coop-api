<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\LoanCompareModel;

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;

use Mpdf\Mpdf;

class LoanCompare extends BaseController
{
    public function index()
    {
        $model = new LoanCompareModel();

        // เรียกข้อมูลจาก Model
        $data = $model->getLoanComparisonData();
        $data['title'] = 'เปรียบเทียบความเสี่ยง';
        return view('templates/header', $data)
             . view('templates/navbar', $data)
             . view('pages/LoanCompare_risk_view/index', $data)
             . view('templates/footer', $data);
    }
     public function exportExcel(){
        $model = new LoanCompareModel();
        $data = $model->getLoanComparisonData();

        // สร้าง Spreadsheet
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

           // แทรกรูปโลโก้
        $logoPath = FCPATH . 'images/logo_coop.png'; // ใส่โลโก้ไว้ที่ public/logo.png
        if (file_exists($logoPath)) {
            $drawing = new Drawing();
            $drawing->setName('Logo');
            $drawing->setDescription('Organization Logo');
            $drawing->setPath($logoPath);
            $drawing->setHeight(80); // ปรับขนาดโลโก้
            $drawing->setCoordinates('A1');
            $drawing->setWorksheet($sheet);
        }

        // เริ่มข้อมูลที่แถว 6
        $row = 6;
        $sheet->setCellValue("A{$row}", 'ประเภทเงินกู้');
        $sheet->setCellValue("B{$row}", 'หนี้คงเหลือ (บาท)');
        $row++;

        $sheet->setCellValue("A{$row}", '1. เงินกู้ฉุกเฉิน');
        $sheet->setCellValue("B{$row}", $data['amount1']); $row++;

        $sheet->setCellValue("A{$row}", '2. เงินกู้สามัญ (ใช้หุ้น/เงินฝากค้ำ)');
        $sheet->setCellValue("B{$row}", $data['amount2']); $row++;

        $sheet->setCellValue("A{$row}", '3. เงินกู้พิเศษ');
        $sheet->setCellValue("B{$row}", $data['amount3']); $row++;

        $sheet->setCellValue("A{$row}", '4. เงินกู้ใช้บุคคลค้ำ');
        $sheet->setCellValue("B{$row}", $data['amount4']); $row++;

        $sheet->setCellValue("A{$row}", 'รวมยอดหมวด 1-4');
        $sheet->setCellValue("B{$row}", $data['sum_amount']); $row += 2;

        // === ตารางสัญญาค้ำ (re)
        $sheet->setCellValue("A{$row}", 'รายละเอียดสัญญาค้ำ (re)'); $row++;
        $sheet->setCellValue("A{$row}", 'ลำดับ');
        $sheet->setCellValue("B{$row}", 'ยอดเงิน (บาท)'); $row++;

        foreach ($data['re'] as $index => $amount) {
            $sheet->setCellValue("A{$row}", $index + 1);
            $sheet->setCellValue("B{$row}", $amount);
            $row++;
        }

        $sheet->setCellValue("A{$row}", 'รวมสัญญาค้ำ');
        $sheet->setCellValue("B{$row}", array_sum($data['re'])); $row += 2;

        // === ตารางสัญญาตนเอง (main)
        $sheet->setCellValue("A{$row}", 'รายละเอียดสัญญาตนเอง (main)'); $row++;
        $sheet->setCellValue("A{$row}", 'ลำดับ');
        $sheet->setCellValue("B{$row}", 'ยอดเงิน (บาท)'); $row++;

        foreach ($data['main'] as $index => $amount) {
            $sheet->setCellValue("A{$row}", $index + 1);
            $sheet->setCellValue("B{$row}", $amount);
            $row++;
        }

        $sheet->setCellValue("A{$row}", 'รวมสัญญาตนเอง');
        $sheet->setCellValue("B{$row}", array_sum($data['main'])); $row += 2;

        // รวมยอดทั้งหมด
        $sheet->setCellValue("A{$row}", 'รวมยอดทั้งหมด');
        $sheet->setCellValue("B{$row}", $data['sum_all_total']); $row += 2;

        // วันที่
        $sheet->setCellValue("A{$row}", 'ข้อมูล ณ ' . $data['date_thai']);

        // ตั้งความกว้างอัตโนมัติ
        foreach (range('A', 'B') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        // สร้างชื่อไฟล์
        $filename = 'loan_comparison_excel' . date('Ymd') . '.xlsx';

        // ส่ง header
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header("Content-Disposition: attachment;filename=\"{$filename}\"");
        header('Cache-Control: max-age=0');

        // ส่งออก
        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }

    public function ExportPdf(){
         $this->loan_model = new LoanCompareModel();
           // เรียกข้อมูลจาก Model
            $results = $this->loan_model->getLoanComparisonData(); 
            $data['results'] = $results;
            $data['title'] = 'เปรียบเทียบความเสี่ยง';
            $data['amount1'] = $results['amount1'];
            $data['amount2'] = $results['amount2'];
            $data['amount3'] = $results['amount3'];
            $data['amount4'] = $results['amount4'];
            $data['shr_sum_bth'] = $results['shr_sum_bth'];
            $data['sum_all_total'] = $results['sum_all_total'];
            $data['sum_amount'] = $results['sum_amount'];
            $data['re'] = $results['re'];
            $data['main'] = $results['main'];
            $data['date_thai'] = $results['date_thai'];
            $filename = 'loan_comparison_pdf_' . date('YmdHis') . '.pdf';
         
       
        try {
            // กำหนดค่า mPDF
            $configFonts = include(APPPATH . 'Libraries/config_fonts.php');

            $mpdf = new \Mpdf\Mpdf([
                'mode' => 'utf-8',
                'format' => 'A4',
                'default_font' => $configFonts['default_font'],     // ✅
                'tempDir' => WRITEPATH . 'cache',
                'fontDir' => array_merge((new \Mpdf\Config\ConfigVariables())->getDefaults()['fontDir'], $configFonts['fontDir']),
                'fontdata' => array_merge((new \Mpdf\Config\FontVariables())->getDefaults()['fontdata'], $configFonts['fontdata']),
            ]);
            


            //ตั้งค่าเนื้อหา
            $border = 0;
            $mpdf->shrink_tables_to_fit = 1;
            $mpdf->text_input_as_HTML = true;
            $mpdf->useDictionaryLBR = true;
            $mpdf->defaultfooterline = 1;
            $mpdf->setAutoTopMargin = 'stretch';
            $mpdf->setAutoBottomMargin = 'stretch';
            $mpdf->SetProtection(['copy', 'print'], '', 'password');
            $mpdf->SetDisplayMode('fullpage');
            
            // ตั้งค่าหัวและท้าย
            $data_header['title'] = 'สหกรณ์ออมทรัพย์พนักงานบริษัทการบินไทย จำกัด';
            $mpdf->SetTitle('สหกรณ์ออมทรัพย์พนักงานบริษัทการบินไทย จำกัด เปรียบเทียบความเสี่ยง');
    
            $mpdf->SetHTMLFooter('<div style="text-align: center;">หน้าที่ {PAGENO} / {nbpg}</div>');
          
            $html = view('pdf_template',$data);  
            // ใส่ HTML เข้าไป
            $mpdf->WriteHTML($html);
        
            
            $this->response->setHeader('Content-Type', 'application/pdf');
            $mpdf->Output($filename, 'I');

           
        } catch (\Exception $e) {
    log_message('error', 'PDF Generation Error: ' . $e->getMessage());

    return $this->response
        ->setStatusCode(500)
        ->setJSON([
            'error' => 'Failed to generate PDF',
            'message' => $e->getMessage(), // 👈 เพิ่มบรรทัดนี้
        ]);
    }

    }
}
