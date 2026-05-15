<section>

 <main role="main" class="container-fluid">
        <form id="searchForm" class="mb-4">
            <div class="all-member-container">
                <div class="row align-items-center g-2">
                    <div class="col-auto">
                        <h6 class="mb-0">รายการหักชำระเงินประจำเดือน</h6>
                    </div>
                    <div class="col-auto">
                        <select name="month" class="form-select" style="width: 120px;" required>
                            <?php
                            $current_month = date('m');
                            $months = [
                                '01' => 'มกราคม',
                                '02' => 'กุมภาพันธ์',
                                '03' => 'มีนาคม',
                                '04' => 'เมษายน',
                                '05' => 'พฤษภาคม',
                                '06' => 'มิถุนายน',
                                '07' => 'กรกฎาคม',
                                '08' => 'สิงหาคม',
                                '09' => 'กันยายน',
                                '10' => 'ตุลาคม',
                                '11' => 'พฤศจิกายน',
                                '12' => 'ธันวาคม'
                            ];
                            foreach ($months as $num => $name) {
                                $selected = ($num === $current_month) ? 'selected' : '';
                                echo "<option value=\"$num\" $selected>$name</option>";
                            }
                            ?>
                        </select>
                    </div>

                    <div class="col-auto">
                        <div class="d-flex align-items-center">
                            <label class="me-1 mb-0">ปี ค.ศ.</label>
                            <input type="number" name="year" class="form-control" style="width: 0px;"
                                value="<?= date('Y') ?>" required oninput="validateYear(this)">
                        </div>
                    </div>
                    <div class="col-auto">
                            <div class="d-flex align-items-center flex-wrap" style="gap: 10px;">
                                <button type="button" onclick="search_by_month_year()" class="btn btn-success search-btn">
                                    <i class="fas fa-search"></i> ค้นหา
                                </button>
                                <button type="button" onclick="resetForm()" class="btn-reset" style="min-width: 90px;">
                                    <i class="fas fa-redo"></i> รีเซ็ต
                                </button>
                               <button onclick="window.print()" class="btn btn-light btn-sm me-2">
                                    <i class="fas fa-print"></i> พิมพ์รายงาน
                                </button>
                                <button onclick="downloadPDF()" class="btn btn-success search-btn">
                                    <i class="fas fa-file-pdf"></i> ดาวน์โหลด PDF
                                </button>
                            </div>
                    </div>                   
                </div>
            </div>
        </form>
        <div class="container-fluid">
            <div class="card">                    
                <div id="loader" 
                    style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; 
                    background-color:rgba(0,0,0,0.5); z-index:9999; text-align:center; 
                    padding-top:200px; color:white;">
                    <i class="fas fa-spinner fa-spin" style="font-size: 100px; color:rgb(54, 30, 94);"></i>
                    <div style="margin-top: 20px;">กำลังโหลดข้อมูล...</div>
                </div> 
                <!-- ตารางและเนื้อหา -->
                <div class="card-body">
                    <div class="table-responsive-custom">
                        <table class="table table-bordered table-hover">
                            <thead>
                <tr class="table-light">
                    <th rowspan="3">รายการส่งหักซองเงินเดือนพนักงานประจำเดือน พฤศจิกายน พ.ศ. 2567</th>
                    <th colspan="1">300001</th>
                    <th colspan="1">300001</th>
                    <th colspan="1">300002</th>
                    <th colspan="2">300003</th>
                    <th colspan="2">300006</th>
                    <th colspan="2">300007</th>
                    <th colspan="1">300008</th>
                    <th colspan="5">300005</th>
                    <th colspan="6">30004</th>
                    <th colspan="1">300012</th>
                    <th colspan="1">300013</th>
                    
                </tr>
                <tr class="table-light">
                    <th rowspan="2">ค่าธรรมเนียมแรกเข้า</th>
                   <th rowspan="2">ค่าธรรมเนียมแรกเข้า</th>
                    <th rowspan="2">ค่าหุ้น</th>
                    <th colspan="2">เงินกู้สามัญ</th>
                    <th colspan="2">เงินกู้ฉุกเฉิน</th>
                    <th colspan="2">เงินกู้พิเศษ</th>
                    <th rowspan="2">เงินฝากทุกประเภท ALL</th>
                    <th rowspan="2">ตัวกลางเบี้ยประกัน</th>
                    <th rowspan="2">เงินรอจ่ายคืนหุ้น</th>
                    <th rowspan="2">เงินรอจ่ายคืนเงินฝาก</th>
                    <th rowspan="2">เงินรอจ่ายคืนเงินกู้</th>
                    <th rowspan="2">เงินรอจ่ายคืนอื่นๆ</th>
                    <th colspan="3">เงินกู้พิเศษ</th>
                    <th rowspan="2">เงินรอจ่ายคืนกองทุน</th>
                    <th rowspan="2">เงินรอจ่ายคืนเงินกู้</th>
                    <th rowspan="2">เงินรอจ่ายคืนอื่นๆ</th>
                    <th rowspan="2">เงินปันผล</th>
                    <th rowspan="2">เงินเฉลี่ยนคืน</th>
                </tr>
                <tr class="table-light">
                    <th>ต้น</th>
                    <th>ดอกเบี้ย</th>
                    <th>ต้น</th>
                    <th>ดอกเบี้ย</th>
                    <th>ต้น</th>
                    <th>ดอกเบี้ย</th>
                    <th>ฉุกเฉิน</th>
                    <th>สามัญ</th>
                    <th>พิเศษ</th>
                </tr>

                <tr class="table-light">
                    <th>จำนวนเงินที่สหกรณ์ ฯ  ส่งไปเรียกเก็บ  SEP   2001</th>
                    <th>0</th>
                    <th>0</th>
                    <th>0</th>
                    <th>0</th>
                    <th>0</th>
                    <th>0</th>
                    <th>0</th>
                    <th>0</th>
                    <th>0</th>
                    <th>0</th>
                    <th>0</th>
                    <th>0</th>
                    <th>0</th>
                    <th>0</th>
                    <th>0</th>
                    <th>0</th>
                    <th>0</th>
                    <th>0</th>
                    <th>0</th>
                    <th>0</th>
                    <th>0</th>
                    <th>0</th>
                </tr>
                <tr class="table-light">
                    <th>หักยอด DELETE 11/2024
                    </th>
                      <th>0</th>
                    <th>0</th>
                    <th>0</th>
                    <th>0</th>
                    <th>0</th>
                    <th>0</th>
                    <th>0</th>
                    <th>0</th>
                    <th>0</th>
                    <th>0</th>
                    <th>0</th>
                    <th>0</th>
                    <th>0</th>
                    <th>0</th>
                    <th>0</th>
                    <th>0</th>
                    <th>0</th>
                    <th>0</th>
                    <th>0</th>
                    <th>0</th>
                    <th>0</th>
                    <th>0</th>
                </tr>
                <tr class="table-light">
                    <th>( ตามรายละเอียดแนบ )
                    </th>
                <tr>

                 <tr class="table-light">
                    <th>บวกยอดเงินที่ได้จากพนักงานพ้นสภาพ
                    </th>
                <tr>
                <tr class="table-light">
                    <th>( ตามรายละเอียดแนบ )
                    </th>
                <tr>

            </thead>


                            <tbody id="reportTable">
                                <?php if (isset($month) && isset($year)): ?>
                                    <?php if (!empty($members)): ?>
                                        <?php foreach ($members as $index => $m): ?>
                                            <tr>
                                                
                                            </tr>
                                        <?php endforeach ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="20" class="text-center text-danger">
                                                ไม่พบข้อมูลสมาชิก
                                            </td>
                                        </tr>
                                    <?php endif ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="23" class="text-center text-muted">
                                            กรุณาเลือกเดือนและปี แล้วกด <strong>"ค้นหา"</strong> เพื่อแสดงข้อมูลสมาชิก
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                            <tfoot class="print-only">
                                <tr class="table-primary" id="memberCountRow">
                                   
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    <div class="d-flex justify-content-center my-3">
                        <nav>
                            <ul class="pagination">
                                <!-- ปุ่มหน้าแรก -->
                                <li class="page-item <?= ($page <= 1) ? 'disabled' : '' ?>">
                                    <a class="page-link" href="?page=1&month=<?= $month ?? '' ?>&year=<?= $year ?? '' ?>" onclick="showTable(event)">หน้าแรก</a>
                                </li>
                                <!-- ปุ่มก่อนหน้า -->
                                <li class="page-item <?= ($page <= 1) ? 'disabled' : '' ?>">
                                    <a class="page-link" href="?page=<?= max(1, $page - 1) ?>&month=<?= $month ?? '' ?>&year=<?= $year ?? '' ?>" onclick="showTable(event)">&laquo;</a>
                                </li>
                                
                                <?php
                                $totalPages = ceil($total / $limit);
                                $start = max(1, $page - 2);
                                $end = min($totalPages, $page + 2);
                                for ($i = $start; $i <= $end; $i++): ?>
                                    <li class="page-item <?= ($i == $page) ? 'active' : '' ?>">
                                        <a class="page-link" href="?page=<?= $i ?>&month=<?= $month ?? '' ?>&year=<?= $year ?? '' ?>" onclick="showTable(event)"><?= $i ?></a>
                                    </li>
                                <?php endfor; ?>

                                <!-- ปุ่มถัดไป -->
                                <li class="page-item <?= ($page >= $totalPages) ? 'disabled' : '' ?>">
                                    <a class="page-link" href="?page=<?= min($totalPages, $page + 1) ?>&month=<?= $month ?? '' ?>&year=<?= $year ?? '' ?>" onclick="showTable(event)">&raquo;</a>
                                </li>
                                <!-- ปุ่มหน้าสุดท้าย -->
                                <li class="page-item <?= ($page >= $totalPages) ? 'disabled' : '' ?>">
                                    <a class="page-link" href="?page=<?= $totalPages ?>&month=<?= $month ?? '' ?>&year=<?= $year ?? '' ?>" onclick="showTable(event)">หน้าสุดท้าย</a>
                                </li>
                            </ul>
                        </nav>
                    </div>
                </div>
            </div>    
        </div>
 </main>
</section>

<script>
let isLoading = false;
const searchBtn = document.querySelector('.search-btn');
const reportTable = document.querySelector('#reportTable');
const loader = document.getElementById('loader');

//function loading
function setLoadingState(loading) {
    isLoading = loading;
    searchBtn.disabled = loading;
    loader.style.display = loading ? 'block' : 'none';
    if (loading) {
        searchBtn.classList.add('loading');
        searchBtn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> กำลังค้นหา...';
    } else {
        searchBtn.classList.remove('loading');
        searchBtn.innerHTML = '<i class="fas fa-search"></i> ค้นหา';
    }
}
</script>

