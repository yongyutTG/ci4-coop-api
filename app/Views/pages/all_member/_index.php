<section>

 <main role="main" class="container-fluid">
        <form id="searchForm" class="mb-4">
            <div class="new-member-container">
                <div class="row align-items-center g-2">
                    <div class="col-auto">
                        <h6 class="mb-0">รายชื่อสมาชิกทั้งหมดประจำเดือน</h6>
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
                            <input type="number" name="year" class="form-control" style="width: 80px;"
                                value="<?= date('Y') ?>" required oninput="validateYear(this)">
                        </div>
                    </div>
                    <div class="col-auto">
                            <div class="d-flex align-items-center flex-wrap" style="gap: 10px;">
                                <button type="button" onclick="search_by_month_year()" class="btn btn-success search-btn"
                                    style="min-width: 10px;">
                                    <i class="fas fa-search"></i> ค้นหา
                                </button>
                                <button type="button" onclick="resetForm()" class="btn-reset" style="min-width: 90px;">
                                    <i class="fas fa-redo"></i> รีเซ็ต
                                </button>
                                <button type="button" onclick="resetForm()" class="btn-reset" style="min-width: 90px;">
                                    <i class="fas fa-print"></i> พิมพ์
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
                
                 <div class="card-header bg-white text-dark d-flex align-items-center">
                    <div class="ms-auto">
                        <button onclick="window.print()" class="btn btn-light btn-sm me-2">
                            <i class="fas fa-print"></i> พิมพ์รายงาน
                        </button>
                        <button onclick="downloadPDF()" class="btn btn-success search-btn">
                            <i class="fas fa-file-pdf"></i> ดาวน์โหลด PDF
                        </button>
                    </div>
                </div>
   
                <!-- ตารางและเนื้อหา -->
                <div class="card-body">
                    <div class="table-responsive-custom">
                        <table class="table table-bordered table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th colspan="14" class="text-center text-muted">
                                        <div class="report-title">รายชื่อสมาชิกทั้งหมดประจำเดือน <?= $month ?? '' ?> ปี <?= $year ?? '' ?></div>
                                    </th>
                                </tr>
                                <tr>
                                    <th>ลำดับ</th>
                                    <th>รหัสสมาชิก</th>
                                    <th>รหัสพนักงาน</th>
                                    <th>ชื่อ-นามสกุล</th>
                                    <th>เลขบัตรประชาชน</th>
                                    <th>สัญชาติ (รหัส ISO)</th>
                                    <th>จำนวนหุ้น</th>
                                    <th>มูลค่าหุ้น</th>
                                    <th>วันที่เป็นสมาชิก</th>
                                    <th>ประเภทสมาชิก</th>
                                    <th>ที่อยู่</th>
                                    <th>ตำบล/แขวง</th>
                                    <th>อำเภอ/เขต</th>
                                    <th>จังหวัด</th>
                                    
                                </tr>
                            </thead>

                        <tbody id="reportTable">
                            <?php if (isset($month) && isset($year)): ?>
                                <?php if (!empty($members)): ?>
                                    <?php foreach ($members as $index => $m): ?>
                                        <tr>
                                            <td><?= ($offset ?? 0) + $index + 1 ?></td>
                                            <td><?= esc($m->mem_id) ?></td>
                                            <td><?= esc($m->empid) ?></td>
                                            <td><?= esc($m->fullname) ?></td>
                                            <td><?= esc($m->id_card) ?></td>
                                            <td><?= esc($m->country_code) ?></td>
                                            <td><?= esc(number_format($m->shr_amount, 0)) ?></td>
                                            <td><?= number_format($m->shr_sum_bth) ?></td>
                                             <td><?= esc($m->mem_date) ?></td>
                                            <td><?= esc($m->memtype) ?></td>
                                            <td><?= esc($m->address) ?></td>
                                            <td><?= esc($m->district_name) ?></td>
                                            <td><?= esc($m->tumbol) ?></td>
                                            <td><?= esc($m->province_name) ?></td>
                                        </tr>
                                    <?php endforeach ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="14" class="text-center text-danger">
                                            ไม่พบข้อมูลสมาชิก
                                        </td>
                                    </tr>
                                <?php endif ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="14" class="text-center text-muted">
                                        กรุณาเลือกเดือนและปี แล้วกด <strong>"ค้นหา"</strong> เพื่อแสดงข้อมูลสมาชิก
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                        <tfoot class="print-only">
                            <tr class="table-primary" id="memberCountRow">
                                <td colspan="13" class="text-end fw-bold">จำนวนสมาชิกทั้งหมด:</td>
                                <td id="memberCount" class="fw-bold"><?= $total ?> คน</td>
                            </tr>
                        </tfoot>
                    </nav>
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

function search_by_month_year() {
    if (isLoading) return;
    const form = document.getElementById('searchForm');
    const month = form.querySelector('[name="month"]').value;
    const year = form.querySelector('[name="year"]').value;
    
    if (!month || !year) {
        toastr.error('กรุณากรอกข้อมูลที่เป็นตัวเลข', 'Error')
        return;
    }

    //แสดง loading
    setLoadingState(true);
    
    try {
        const searchParams = new URLSearchParams(window.location.search);
        searchParams.set('month', month);
        searchParams.set('year', year);
        searchParams.set('page', '1');
        window.location.href = `${window.location.pathname}?${searchParams.toString()}`;
    } catch (error) {
        console.error('Error during search:', error);
        setLoadingState(false);
    }
}

function showTable(event) {
    event.preventDefault();
    const loader = document.getElementById('loader');
    
    // แสดง loading
    setLoadingState(true);
    loader.style.display = 'block';
    
    try {
        const currentParams = new URLSearchParams(window.location.search);
        const month = currentParams.get('month');
        const year = currentParams.get('year');
        
        const targetUrl = new URL(event.target.href, window.location.href);
        const targetParams = new URLSearchParams(targetUrl.search);
        
        if (month) targetParams.set('month', month);
        if (year) targetParams.set('year', year);
        
        window.location.href = `${window.location.pathname}?${targetParams.toString()}`;
    } catch (error) {
        console.error('Error showing table:', error);
        setLoadingState(false);
        loader.style.display = 'none';
    }
}

function resetForm() {
    const form = document.getElementById('searchForm');
    form.reset();
    setLoadingState(false);
    //  reportTable.style.display = 'none';
}

</script>
