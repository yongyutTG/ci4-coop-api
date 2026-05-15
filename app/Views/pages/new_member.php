<section>
    <main role="main" class="container-fluid">
        <!-- ฟอร์มค้นหา -->
        <form id="searchForm" class="mb-4">
            <div class="new-member-container">
                <div class="row align-items-center g-2">
                    <div class="col-auto">
                        <h6 class="mb-0">จำนวนสมาชิกใหม่ประจำเดือน</h6>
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
                    <div class="col-auto d-flex align-items-center">
                        <div class="d-flex align-items-center flex-wrap" style="gap: 0.75rem;">
                            <button type="button" onclick="search_by_month_year()" class="btn btn-success search-btn"
                                style="min-width: 90px;">
                                <i class="fas fa-search"></i> ค้นหา
                            </button>
                            <button type="button" onclick="resetForm()" class="btn-reset" style="min-width: 90px;">
                                <i class="fas fa-redo"></i> รีเซ็ต
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
        <!-- ส่วนแสดงรายงาน -->
        <div class="container-fluid">
            <div class="card">
                <div class="card-header bg-white text-dark d-flex justify-content-between align-items-center">
                    <h6 class="mb-0">
                        รายงานจำนวนสมาชิกใหม่ประจำเดือน <span id="reportTitle">-</span>
                    </h6>
                    <div>
                        <button onclick="window.print()" class="btn btn-light btn-sm">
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
                                    <th class="text-center" style="width: 10px;">ลำดับ</th>
                                    <th style="width: 3px;">รหัสสมาชิก</th>
                                    <th style="width: 20px;">รหัสพนักงาน</th>
                                    <th style="width: 40px;">ชื่อ-นามสกุล</th>
                                    <th style="width: 10px;">shortname</th>
                                    <th style="width: 20px;">วันที่สมัครสมาชิก</th>
                                    <th style="width: 10px;">สถานะ</th>
                                </tr>
                            </thead>
                            <tbody id="reportTable">
                                <tr>
                                    <td colspan="7" class="text-center">กรุณาคลิกปุ่มค้นหาเพื่อแสดงข้อมูล</td>
                                </tr>
                            </tbody>
                             <tfoot class="print-only">
                                <tr class="table-primary" id="memberCountRow">
                                    <td colspan="6" class="text-end fw-bold">จำนวนสมาชิกทั้งหมด:</td>
                                    <td id="memberCount" class="fw-bold">0 คน</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </main>
</section>
    <!-- JavaScript -->
    <script>
        // ตัวแปรสำหรับเก็บ elements
        let isLoading = false;
        let dataTable = null;
        const reportContainer = document.querySelector('#reportTable');
        const memberCountElement = document.querySelector('#memberCount');
        const reportTitleElement = document.getElementById('reportTitle');

        // ฟังก์ชันสำหรับค้นหาข้อมูล
        async function search_by_month_year() {
            if (isLoading) return; // ป้องกันการกดซ้ำระหว่างโหลด

            const month = document.querySelector('select[name="month"]').value;
            const year = document.querySelector('input[name="year"]').value;
            const searchBtn = document.querySelector('.search-btn');

            // ตรวจสอบข้อมูล
            if (!month || !year) {
                toastr.error('กรุณาเลือกเดือนและปีที่ต้องการค้นหา', 'Error');
                return;
            }

            // อัปเดตชื่อเดือนและปีในหัวข้อรายงาน
            reportTitleElement.textContent = `${getMonthName(month)} ปี ${year}`;

            // แสดงสถานะกำลังโหลด
            isLoading = true;
            searchBtn.disabled = true;   //ปิดปุ่ม
            searchBtn.classList.add('loading');
            searchBtn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> กำลังค้นหา...';
            reportContainer.innerHTML = '<tr><td colspan="7" class="text-center">กำลังโหลดข้อมูล...</td></tr>';
            memberCountElement.textContent = '0 คน';

           try {
                const response = await fetch(`<?= base_url('api/membermaster/search') ?>?month=${month}&year=${year}`);
                const data = await response.json();
                if (data.status === 'success' && data.data && data.data.length > 0) {
                    reportContainer.innerHTML = data.data.map((member, index) => `
                        <tr>
                            <td class="text-center">${index + 1}</td>
                            <td>${member.mem_id || '-'}</td>
                            <td>${member.empid || '-'}</td>
                            <td>${member.fullname || ''}</td>
                            <td>${member.shortname || '-'}</td>
                            <td>${member.mem_date || '-'}</td>
                            <td>${member.status_name || '-'}</td>
                        </tr>
                    `).join('');
                    memberCountElement.textContent = `${data.data.length} คน`;
                    // แสดงแถวจำนวนสมาชิกทั้งหมด
                    document.getElementById('memberCountRow').style.display = '';
                } else {
                    reportContainer.innerHTML = '<tr><td colspan="7" class="text-center text-danger">ไม่พบข้อมูล</td></tr>';
                    memberCountElement.textContent = '0 คน';
                    document.getElementById('memberCountRow').style.display = 'none';
                }
            } catch (error) {
                console.error('Error:', error);
                reportContainer.innerHTML = '<tr><td colspan="7" class="text-center text-danger">ไมพบข้อมูลในการโหลด</td></tr>';
                memberCountElement.textContent = '0 คน';
                document.getElementById('memberCountRow').style.display = 'none';
            } finally {
                isLoading = false;
                searchBtn.disabled = false;
                searchBtn.classList.remove('loading');
                searchBtn.innerHTML = '<i class="fas fa-search"></i> ค้นหา';
            }
        }

        function resetForm() {
            document.getElementById('searchForm').reset();
            reportContainer.innerHTML = '<tr><td colspan="7" class="text-center">กรุณาคลิกปุ่มค้นหาเพื่อแสดงข้อมูล</td></tr>';
            memberCountElement.textContent = '0 คน';
            reportTitleElement.textContent = '';
            // ซ่อนแถวจำนวนสมาชิกทั้งหมด
            document.getElementById('memberCountRow').style.display = 'none';
        }
        // ฟังก์ชันแปลงเลขเดือนเป็นชื่อเดือน
        function getMonthName(monthNumber) {
            const months = {
                '01': 'มกราคม', '02': 'กุมภาพันธ์', '03': 'มีนาคม',
                '04': 'เมษายน', '05': 'พฤษภาคม', '06': 'มิถุนายน',
                '07': 'กรกฎาคม', '08': 'สิงหาคม', '09': 'กันยายน',
                '10': 'ตุลาคม', '11': 'พฤศจิกายน', '12': 'ธันวาคม'
            };
            return months[monthNumber] || '';
        }

        function validateYear(input) {
            const year = parseInt(input.value, 10);
            if (year < 1900 || year > 2100) {
                input.setCustomValidity("ปีไม่ถูกต้อง");
            } else {
                input.setCustomValidity("");
            }
        }

        async function downloadPDF() {
            try {
                if (isLoading) return;

                const monthSelect = document.querySelector('select[name="month"]');
                const yearInput = document.querySelector('input[name="year"]');
                const tableBody = document.getElementById('reportTable');
                const downloadBtn = document.querySelector('button[onclick="downloadPDF()"]');
                const reportSection = document.querySelector('.report-container'); // เลือกส่วนแสดงรายงาน

                if (!monthSelect || !yearInput || !tableBody || !downloadBtn || !reportSection) {
                    throw new Error('ไม่พบ elements ที่จำเป็น');
                }

                if (tableBody.rows.length === 1 && tableBody.rows[0].cells[0].textContent.includes('กรุณาคลิก')) {
                    toastr.error('กรุณาเลือกเดือนและปีที่ต้องการค้นหา', 'Error');
                    return;
                }

                const month = monthSelect.value;
                const year = yearInput.value;

                // เตรียมข้อมูลสำหรับ PDF
                const content = document.createElement('div');
                content.style.display = 'block'; // แสดงเนื้อหาสำหรับ PDF
                content.className = 'pdf-content'; // กำหนดคลาสสำหรับสไตล์ PDF
                content.style.margin = '0 auto'; // จัดกึ่งกลาง
                content.style.padding = '20px'; // เพิ่ม padding เพื่อความสวยงาม
                content.style.fontSize = '12px'; // กำหนดขนาดตัวอักษร
                content.style.fontFamily = 'Arial, sans-serif'; // กำหนดฟอนต์
                content.style.backgroundColor = '#fff'; // กำหนดสีพื้นหลัง
                content.style.boxShadow = '0 2px 4px rgba(0, 0, 0, 0.1)'; // เพิ่มเงาให้กับเนื้อหา
                content.style.paddingTop = '20px'; // เพิ่ม padding ด้านบน
                content.style.paddingBottom = '20px'; // เพิ่ม padding ด้านล่าง
                content.style.paddingLeft = '20px'; // เพิ่ม padding ด้านซ้าย
                content.style.paddingRight = '20px'; // เพิ่ม padding ด้านขวา
                content.style.maxWidth = '1122px'; // กำหนดความกว้างสูงสุดให้เหมาะสมกับ A4 แนวนอน
                content.innerHTML = `
                    <div class="pdf-header text-center mb-4">
                        <h6>สหกรณ์ออมทรัพย์พนักงานบริษัทการบินไทย จำกัด</h6>
                        <h6>รายงานจำนวนสมาชิกใหม่ประจำเดือน ${getMonthName(month)} ปี ${year}</h6>
                    </div>
                `;

                // คัดลอกตารางและปรับความกว้าง
                const table = document.querySelector('.table').cloneNode(true);
                content.appendChild(table);

                // แสดงสถานะกำลังดาวน์โหลด
                const originalContent = downloadBtn.innerHTML;
                isLoading = true;
                downloadBtn.disabled = true;
                downloadBtn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> กำลังสร้าง PDF...';

                // กำหนดค่า options สำหรับ PDF
                const opt = {
                    margin: [0.5, 0.3, 0.3, 0.3], // [บน, ขวา, ล่าง, ซ้าย] หน่วยเป็นนิ้ว (เพิ่มขอบล่าง)
                    filename: `รายงานสมาชิกใหม่_${getMonthName(month)}_${year}.pdf`,
                    image: { type: 'jpeg', quality: 0.98 },
                    html2canvas: {
                        scale: 2,
                        useCORS: true
                    },
                    jsPDF: {
                        unit: 'in',
                        format: 'a4',
                        orientation: 'landscape'
                    }
                };

                await html2pdf().set(opt).from(content).save();

            } catch (error) {
                console.error('Error generating PDF:', error);
                alert('เกิดข้อผิดพลาดในการสร้าง PDF: ' + error.message);
            } finally {
                const downloadBtn = document.querySelector('button[onclick="downloadPDF()"]');
                if (downloadBtn) {
                    isLoading = false;
                    downloadBtn.disabled = false;
                    downloadBtn.innerHTML = '<i class="fas fa-file-pdf"></i> ดาวน์โหลด PDF';
                }
            }
        }

        
    </script>


    <!-- เพิ่ม HTML2PDF Library -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>

    <div id="reportContent" style="display: none;">
        <!-- ส่วนนี้จะถูกใช้สำหรับสร้าง PDF -->
        <div class="pdf-header text-center mb-4">
            <h3>สหกรณ์ออมทรัพย์พนักงานบริษัทการบินไทยจำกัด</h3>
            <h4>รายงานจำนวนสมาชิกใหม่ประจำเดือน <span class="pdf-month-year"></span></h4>
        </div>
    </div>






<!-- ใช้ submit -->
<!-- <section>
    <main role="main" class="container-fluid">
        <form id="searchForm" class="mb-4">
            <div class="new-member-container">
                <div class="row align-items-center g-2">
                    <div class="col-auto">
                        <h5 class="mb-0">จำนวนสมาชิกใหม่ประจำเดือน</h5>
                    </div>

                    <div class="col-auto">
                        <select name="month" class="form-select" required>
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
                                   value="<?= date('Y') ?>" required
                                   oninput="validateYear(this)">
                        </div>
                    </div>                        
                    <div class="col-auto d-flex align-items-center">
                        <div class="d-flex gap-2" style="white-space: nowrap;">
                            <button type="submit" class="btn btn-primary" style="min-width: 90px;">
                                <i class="fas fa-search"></i> ค้นหา
                            </button>
                            <button type="reset" class="btn btn-secondary" style="min-width: 90px;">
                                <i class="fas fa-redo"></i> รีเซ็ต
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </form>

        
        <div class="report-container mt-4">
            <div class="card shadow">
                <div class="card-header bg-white text-dark d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        รายงานจำนวนสมาชิกใหม่ประจำเดือน <span id="reportTitle">-</span>
                    </h5>
                    <button onclick="window.print()" class="btn btn-light btn-sm">
                        <i class="fas fa-print"></i> พิมพ์รายงาน 
                    </button>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead class="table-light">
                                <tr>
                                    <th class="text-center" style="width: 60px;">ลำดับ</th>
                                    <th>รหัสสมาชิก</th>
                                    <th>รหัสพนักงาน</th>
                                    <th>ชื่อ-นามสกุล</th>
                                    <th>shortname</th>
                                    <th>วันที่สมัครสมาชิก</th>
                                    <th>สถานะ</th>


                                   
                                   
                                </tr>
                            </thead>
                            <tbody id="reportTable">
                                <tr>
                                    <td colspan="7" class="text-center">กรุณาคลิกปุ่มค้นหาเพื่อแสดงข้อมูล</td>
                                </tr>
                            </tbody>
                            <tfoot>
                                <tr class="table-primary">
                                    <td colspan="6" class="text-end fw-bold">จำนวนสมาชิกทั้งหมด:</td>
                                    <td id="memberCount" class="fw-bold">0 คน</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </main>


    <script>
        function getMonthName(monthNumber) {
            const months = {
                '01': 'มกราคม', '02': 'กุมภาพันธ์', '03': 'มีนาคม',
                '04': 'เมษายน', '05': 'พฤษภาคม', '06': 'มิถุนายน',
                '07': 'กรกฎาคม', '08': 'สิงหาคม', '09': 'กันยายน',
                '10': 'ตุลาคม', '11': 'พฤศจิกายน', '12': 'ธันวาคม'
            };
            return months[monthNumber] || '';
        }

        function validateYear(input) {
            const year = parseInt(input.value, 10);
            if (year < 1900 || year > 2100) {
                input.setCustomValidity("ปีไม่ถูกต้อง");
            } else {
                input.setCustomValidity("");
            }
        }

        document.addEventListener('DOMContentLoaded', function () {
            const searchForm = document.getElementById('searchForm');
            const reportContainer = document.querySelector('#reportTable');
            const memberCountElement = document.querySelector('#memberCount');
            const reportTitleElement = document.getElementById('reportTitle');

            async function loadData(month, year) {
                reportContainer.innerHTML = '<tr><td colspan="7" class="text-center">กำลังโหลดข้อมูล...</td></tr>';
                memberCountElement.textContent = '0 คน';

                try {
                    const response = await fetch(`<?= base_url('api/membermaster/search') ?>?month=${month}&year=${year}`);
                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }

                    const data = await response.json();

                    if (data.status === 'success' && data.data && data.data.length > 0) {
                        reportContainer.innerHTML = data.data.map((member, index) => `
                            <tr>
                                <td class="text-center">${index + 1}</td>
                                <td>${member.mem_id || '-'}</td>
                                <td>${member.empid || '-'}</td>
                                <td>${member.fullname || '-'}</td>
                                <td>${member.shortname || '-'}</td>
                                <td>${member.mem_date}</td>
                                <td>${member.status_name || '-'}</td>
                            </tr>
                        `).join('');
                        memberCountElement.textContent = `${data.data.length} คน`;
                    } else {
                        reportContainer.innerHTML = '<tr><td colspan="7" class="text-center text-danger">ไม่พบข้อมูล</td></tr>';
                        memberCountElement.textContent = '0 คน';
                    }
                } catch (error) {
                    console.error('Error:', error);
                    reportContainer.innerHTML = '<tr><td colspan="7" class="text-center text-danger">เกิดข้อผิดพลาดในการโหลดข้อมูล</td></tr>';
                    memberCountElement.textContent = '0 คน';
                }
            }

            searchForm.addEventListener('submit', async function (e) {
                e.preventDefault();
                const formData = new FormData(this);
                const month = formData.get('month');
                const year = formData.get('year');

                const submitBtn = this.querySelector('button[type="submit"]');
                const originalContent = submitBtn.innerHTML;
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> กำลังค้นหา...';

                reportTitleElement.textContent = `${getMonthName(month)} ปี ${year}`;

                try {
                    await loadData(month, year);
                } finally {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalContent;
                }
            });

            searchForm.addEventListener('reset', function (e) {
                e.preventDefault();
                reportContainer.innerHTML = '<tr><td colspan="7" class="text-center">กรุณาคลิกปุ่มค้นหาเพื่อแสดงข้อมูล</td></tr>';
                memberCountElement.textContent = '0 คน';
                reportTitleElement.textContent = '';
            });
        });
    </script>
</section> -->