<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>รายงานหักเงินกู้</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @media print {
            .no-print { display: none !important; }
            .wrapper { box-shadow: none; margin: 0; }
            .page { page-break-after: always; }
        }

        .wrapper {
            width: 210mm;
            margin: auto;
            background: #fff;
            min-height: 297mm;
            padding: 30px;
        }

        .page {
            padding: 30px;
            border: 1px solid #ddd;
            margin-bottom: 30px;
            background: #fff;
        }

        body {
            background: #f8f9fa;
        }
    </style>
</head>
<body>

<?php
$thai_months = [
    '01' => 'มกราคม', '02' => 'กุมภาพันธ์', '03' => 'มีนาคม', '04' => 'เมษายน',
    '05' => 'พฤษภาคม', '06' => 'มิถุนายน', '07' => 'กรกฎาคม', '08' => 'สิงหาคม',
    '09' => 'กันยายน', '10' => 'ตุลาคม', '11' => 'พฤศจิกายน', '12' => 'ธันวาคม',
];
?>

<div class="container py-4">
    <div class="wrapper shadow p-4 rounded">
        <div class="no-print mb-4">
            <form method="post" action="<?= base_url('loanreport') ?>" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label for="month" class="form-label">เดือน</label>
                    <select name="month" id="month" class="form-select" required>
                        <?php foreach ($thai_months as $key => $value): ?>
                            <option value="<?= $key ?>" <?= ($month == $key) ? 'selected' : '' ?>>
                                <?= $value ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-4">
                    <label for="year" class="form-label">ปี (พ.ศ.)</label>
                    <input type="number" name="year" id="year" class="form-control" value="<?= esc($year ?? '') ?>" required>
                </div>

                <div class="col-md-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary w-100">แสดงรายงาน</button>
                    <?php if ($report): ?>
                        <button type="button" onclick="window.print()" class="btn btn-success w-100">พิมพ์</button>
                    <?php endif; ?>
                </div>
            </form>
        </div>

        <?php if ($report): ?>
            <?php foreach ($report as $row): ?>
                <div class="page">
                    <h4 class="text-center">สหกรณ์ออมทรัพย์พนักงานบริษัทการบินไทย จำกัด</h4>
                    <p>วันที่ <?= date('d') . ' ' . $thai_months[date('m')] . ' ' . (date('Y') + 543) ?></p>
                    <p>เรื่อง: ขอให้ดำเนินการหักบัญชีออมทรัพย์สำหรับหนี้สัญญา <?= esc($row->lcont_id) ?></p>
                    <p>เรียน คุณ <?= esc($row->fname) ?> <?= esc($row->lname) ?> รหัสพนักงาน <?= esc($row->empid) ?></p>

                    <p>อ้างถึง หนังสือสัญญาเงินกู้สามัญ เลขที่  <?= esc($row->lcont_id) ?></p>
                    <p>
                        ตามที่ท่านได้ทำสัญญาเงินกู้เลขที่ <?= esc($row->lcont_id) ?> 
                        โดยมีการชำระหนี้ผ่านบัญชีออมทรัพย์เลขที่ <?= esc($row->account_no) ?> 
                        ประจำเดือน <?= $thai_months[$row->month] ?? $row->month ?> 
                        พ.ศ. <?= $year ?>...
                    </p>
                    <br><br>
                    <div class="text-center">
                        ขอแสดงความนับถือ<br><br>
                        <strong>(นางสาวศิริพร ใจเย็น)</strong><br>
                        เจ้าหน้าที่ฝ่ายสินเชื่อ<br>
                        สหกรณ์ออมทรัพย์พนักงานบริษัทการบินไทย จำกัด
                    </div>
                </div>
            <?php endforeach; ?>
        <?php elseif ($month && $year): ?>
            <div class="alert alert-warning text-center">
                ไม่พบข้อมูลสำหรับการหักในเดือนนี้ <?= $thai_months[$month] ?? $month ?>/<?= $year ?>
            </div>
        <?php endif; ?>
    </div>
</div>

</body>
</html>
