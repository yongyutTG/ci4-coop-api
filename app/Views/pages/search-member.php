<section>
    <main role="main" class="container-fluid">
     
        <!-- ช่องค้นหา: Card-style, responsive and clean -->
        <div class="search-container">
            <div class="card shadow-sm mb-3">
                <div class="card-body py-3">
                    <form class="row g-2 align-items-center">
                        <div class="col-sm-4 col-md-3">
                            <label for="SearchId" class="form-label visually-hidden">เลขสมาชิก</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-id-badge"></i></span>
                                <input type="text" id="SearchId" class="form-control search-input" placeholder="เลขสมาชิก" aria-label="เลขสมาชิก">
                            </div>
                        </div>
                        <div class="col-sm-4 col-md-3">
                            <label for="SearchMemberId" class="form-label visually-hidden">เลขพนักงาน</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-user"></i></span>
                                <input type="text" id="SearchMemberId" class="form-control search-input" placeholder="เลขพนักงาน" aria-label="เลขพนักงาน">
                            </div>
                        </div>
                        <div class="col-auto">
                            <button id="searchBtn" class="btn btn-primary btn-custom" onclick="loadDataMemberSavingLoan()" type="button">
                                <i class="fas fa-search me-1"></i> ค้นหา
                            </button>
                            <button class="btn btn-outline-secondary btn-custom-clear ms-2" onclick="clearInput()" type="button">
                                <i class="fas fa-times me-1"></i> ล้างข้อมูล
                            </button>
                        </div>
                        <div class="col-12">
                            <small class="text-muted">กรอกเลขสมาชิกหรือเลขพนักงานแล้วกดค้นหา (กด Enter ได้เช่นกัน)</small>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
        
        <!-- แสดงข้อมูลสมาชิก -->
        <div id="search-result" class="tab-show">
            <div id="loader"
                style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background-color:rgba(0,0,0,0.5); z-index:9999; text-align:center; padding-top:200px; font-size:24px; color:white;">
                <i class="fas fa-spinner fa-spin" style="font-size: 100px; color:rgb(54, 30, 94);"></i>
                <div style="margin-top: 20px;">กำลังโหลดข้อมูล...</div>
            </div>
            <nav>
                <!-- <p>
                    <i class="fas fa-user-plus fa-2x"></i> รายละเอียดสมาชิก
                </p> -->
                <div class="nav nav-pills mb-3" id="pills-tab" role="tablist">
                    <a class="nav-item nav-link active" id="nav-home-tab" data-bs-toggle="tab" href="#nav-home"
                        role="tab" aria-controls="nav-home" aria-selected="true">
                        <i class="fas fa-id-card"></i> ชื่อ-นามสกุล
                    </a>
                    <a class="nav-item nav-link" id="nav-address-tab" data-bs-toggle="tab" href="#nav-address"
                        role="tab" aria-controls="nav-address" aria-selected="false">
                        <i class="fas fa-address-book"></i> ที่อยู่ติดต่อ
                    </a>
                    <a class="nav-item nav-link" id="nav-finance-tab" data-bs-toggle="tab" href="#nav-finance"
                        role="tab" aria-controls="nav-finance" aria-selected="false">
                        <i class="fas fa-piggy-bank"></i> เงินฝาก
                    </a>
                    <a class="nav-item nav-link" id="nav-loan-tab" data-bs-toggle="tab" href="#nav-loan" role="tab"
                        aria-controls="nav-loan" aria-selected="false">
                        <i class="fas fa-hand-holding-usd"></i> เงินกู้
                    </a>
                    <a class="nav-item nav-link" id="nav-stock-tab" data-bs-toggle="tab" href="#nav-stock" role="tab"
                        aria-controls="nav-stock" aria-selected="false">
                        <i class="fas fa-chart-line"></i> หุ้น
                    </a>
                </div>
            </nav>
            <div class="tab-content" id="nav-tabContent">
                <div class="tab-pane fade show active" id="nav-home" role="tabpanel" aria-labelledby="nav-home-tab">
                    <form>
                        <br>
                        <div class="row">
                             <div class="col-md-3 mb-3">
                                <label for="mem_id">เลขสมาชิก</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-user"></i></span>
                                    <input type="text" class="form-control" id="mem_id" disabled readonly>
                                </div>
                            </div>
                           <div class="col-md-3 mb-3">
                                <label for="empid">เลขพนักงาน</label>
                                 <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-id-badge"></i></span>
                                    <input type="text" class="form-control" id="empid" disabled readonly>
                                </div>
                            </div>
                             <div class="col-md-3 mb-3">
                                <label for="fullname">ชื่อ-นามสกุล</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-user"></i></span>
                                    <input type="text" class="form-control" id="fullname" disabled readonly>
                                </div>
                            </div>
                             <div class="col-md-3 mb-3">
                                <label for="shortname">ชื่อย่อ</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-user-circle"></i></span>
                                    <input type="text" class="form-control" id="shortname" disabled readonly>
                                </div>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label for="tried_flg">สถานะสมาชิก</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-info-circle"></i></span>
                                <input type="text" class="form-control" id="tried_flg" disabled readonly>
                                </div>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label for="id_card">เลขบัตรประชาชน</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-id-card"></i></span>
                                <input type="text" class="form-control" id="id_card" disabled readonly>
                                </div>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label for="country_code">เชื่อชาติ</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-flag"></i></span>
                                <input type="text" class="form-control" id="country_code" disabled readonly>
                                </div>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label for="memtype">ประเภทสมาชิก</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-users"></i></span>
                                    <input type="text" class="form-control" id="memtype" disabled readonly>
                                </div>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label for="section_id">ฝ่าย</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-building"></i></span>
                                <input type="text" class="form-control" id="section_id" disabled readonly>
                                </div>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label for="subsection_id">แผนก</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-sitemap"></i></span>
                                <input type="text" class="form-control" id="subsection_id" disabled readonly>
                                </div>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label for="status_name">สถานะการสมัคร</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-info-circle"></i></span>
                                <input type="text" class="form-control" id="status_name" disabled readonly>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="tab-pane fade" id="nav-address" role="tabpanel" aria-labelledby="nav-address-tab">
                    <form>
                        <br>
                        <div class="row">
                            <div class="col-md-3 mb-3">
                                <label for="mem_date">วันที่สมัครสมาชิก</label>
                                <input type="email" class="form-control" id="mem_date" disabled readonly>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label for="kasean_date">วันที่เกษียณ</label>
                                <input type="text" class="form-control" id="kasean_date" disabled readonly>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label for="tried_date">tried_date</label>
                                <input type="text" class="form-control" id="tried_date" disabled readonly>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label for="dmyretire">dmyretire</label>
                                <input type="text" class="form-control" id="dmyretire" disabled readonly>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label for="shr_sum_bth">มูลค่าหุ้น</label>
                                <input type="number" class="form-control" id="shr_sum_bth" disabled readonly>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label for="shr_amount">จำนวนหุ้น</label>
                                <input type="number" class="form-control" id="shr_amount" disabled readonly>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label for="address">เลขที่</label>
                                <input type="text" class="form-control" id="address" disabled readonly>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label for="tumbol">ตำบล</label>
                                <input type="text" class="form-control" id="tumbol" disabled readonly>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label for="district_name">อำเภอ/เขต</label>
                                <input type="text" class="form-control" id="district_name" disabled readonly>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label for="province_name">จังหวัด</label>
                                <input type="text" class="form-control" id="province_name" disabled readonly>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label for="zip_code">รหัสไปรษณีย์</label>
                                <input type="text" class="form-control" id="zip_code" disabled readonly>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label for="pager">มือถือ</label>
                                <input type="text" class="form-control" id="pager" disabled readonly>
                            </div>
                        </div>
                    </form>
                </div>
                <!-- บัญชีออมทรัพย์ -->
                <div class="tab-pane fade" id="nav-finance" role="tabpanel" aria-labelledby="nav-finance-tab">
                    <!-- ตารางบัญชีจะแสดงที่นี่ -->
                </div>
                <!-- เงินกู้ -->
                <div class="tab-pane fade" id="nav-loan" role="tabpanel" aria-labelledby="nav-loan-tab">
                    <!-- ตารางเงินกู้จะแสดงที่นี่ -->
                </div>
                <!-- หุ้น -->
                <div class="tab-pane fade" id="nav-stock" role="tabpanel" aria-labelledby="nav-stock-tab">
                    <!-- ตารางหุ้นจะแสดงที่นี่ -->
                </div>
            </div>
        </div>
    </main>
</section>
    <script>
         document.getElementById('SearchId').addEventListener('keyup', function (event) {
            if (event.key === 'Enter') {
                event.preventDefault(); // กัน submit form ซ้ำ
                if (!document.getElementById('searchBtn').disabled) {
                    loadDataMemberSavingLoan();
                }
            }
        });
        async function loadDataMemberSavingLoan() {
            const ValueId = $("#SearchId").val();
            const loader = document.getElementById('loader');
            const searchBtn = document.getElementById('searchBtn');  

            // แสดงสถานะกำลังโหลด
            let isLoading = false;
            searchBtn.disabled = true;   //ปิดปุ่ม
            searchBtn.innerHTML = `<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> กำลังโหลด`;
            
            // ซ่อนผลลัพธ์เก่า (เฉพาะข้อมูล ไม่ซ่อนหัวข้อ)
            document.getElementById('nav-home').querySelectorAll('input').forEach(e => e.value = '');
            document.getElementById('nav-address').querySelectorAll('input').forEach(e => e.value = '');
            document.getElementById('nav-finance').innerHTML = '';
            document.getElementById('nav-loan').innerHTML = '';
            document.getElementById('nav-stock').innerHTML = '';

            const apiBaseUrl = '/api/member/';

            if (ValueId === "" || !/^\d+$/.test(ValueId)) {
                toastr.error('กรุณากรอกข้อมูลที่เป็นตัวเลข', 'Error');
                document.getElementById("SearchId").focus();
                loader.style.display = 'none';
                searchBtn.disabled = false;
                searchBtn.innerHTML = `<i class="fas fa-search"></i> ค้นหา`;
                return;
            }

            loader.style.display = 'block';

            try {
                //Getข้อมูลสมาชิก
                const response = await fetch(`${apiBaseUrl}${encodeURIComponent(ValueId)}`, {
                    method: 'GET',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    }
                });

                if (!response.ok) {
                    throw new Error(`HTTP Error: ${response.status}`);
                }

                const data = await response.json();

                if (data.status !== 'success' || !data.data) {
                    toastr.error('ไม่พบข้อมูลสมาชิก', 'Error');
                    document.getElementById("SearchId").focus();
                    return;
                }

                const request = data.data;

                //แสดงข้อมูลสมาชิก
                document.getElementById("mem_id").value = request.mem_id || '';
                document.getElementById("empid").value = request.empid || '';
                document.getElementById("fullname").value = request.fullname || '';
                document.getElementById("shortname").value = request.shortname || '';
                document.getElementById("tried_flg").value = request.tried_flg || '';
                document.getElementById("id_card").value = request.id_card || '';
                document.getElementById("country_code").value = request.country_code || '';
                document.getElementById("memtype").value = request.memtype || '';
                document.getElementById("section_id").value = request.section_id || '';
                document.getElementById("subsection_id").value = request.subsection_id || '';
                document.getElementById("status_name").value = request.status_name || '';
                document.getElementById("mem_date").value = request.mem_date || '';
                document.getElementById("kasean_date").value = request.kasean_date || '';
                document.getElementById("tried_date").value = request.tried_date || '';
                document.getElementById("dmyretire").value = request.dmyretire || '';
                document.getElementById("shr_sum_bth").value = request.shr_sum_bth || '';
                document.getElementById("shr_amount").value = request.shr_amount || '';
                document.getElementById("address").value = request.address || '';
                document.getElementById("tumbol").value = request.tumbol || '';
                document.getElementById("district_name").value = request.district_name || '';
                document.getElementById("province_name").value = request.province_name || '';
                document.getElementById("zip_code").value = request.zip_code || '';
                document.getElementById("pager").value = request.pager || '';

                //Getข้อมูลบัญชีออมทรัพย์
                const savingRes = await fetch(`/api/saving-accounts/${encodeURIComponent(ValueId)}`, {
                    method: 'GET',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    }
                });

                if (!savingRes.ok) {
                    throw new Error(`HTTP Error: ${savingRes.status}`);
                }

                const savingData = await savingRes.json();
                const container = document.getElementById('nav-finance');
                container.innerHTML = '';

                if (!Array.isArray(savingData.data) || savingData.data.length === 0) {
                    container.innerHTML = `<p>ไม่พบข้อมูลบัญชี</p>`;
                } else {
                    let html = `
                    <div class="table-responsive">
                        <table class="table table-bordered table-sm">
                            <thead class="table-light">
                                <tr>
                                    <th>เลขบัญชี</th>
                                    <th>ประเภทบัญชี</th>
                                    <th>ยอดคงเหลือ</th>
                                    <th>ยอดใช้ได้</th>
                                </tr>
                            </thead>
                            <tbody>
                `;
                    savingData.data.forEach(acc => {
                        html += `
                        <tr>
                            <td>${acc.account_no}</td>
                            <td>${acc.acc_desc}</td>
                            <td class="text-end">${parseFloat(acc.balance).toFixed(2)}</td>
                            <td class="text-end">${parseFloat(acc.available).toFixed(2)}</td>
                        </tr>
                    `;
                    });
                    html += `</tbody></table></div>`;
                    container.innerHTML = html;
                }

                //Getข้อมูลเงินกู้
                const loanRes = await fetch(`/api/loan/${encodeURIComponent(ValueId)}`, {
                    method: 'GET',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    }
                });

                if (!loanRes.ok) {
                    throw new Error(`HTTP Error: ${loanRes.status}`);
                }

                const loanData = await loanRes.json();
                const loanContainer = document.getElementById('nav-loan');
                loanContainer.innerHTML = '';

                if (!Array.isArray(loanData.data) || loanData.data.length === 0) {
                    loanContainer.innerHTML = `<p>ไม่พบข้อมูลเงินกู้</p>`;
                } else {
                    let html = `
                    <div class="table-responsive">
                        <table class="table table-bordered table-sm">
                            <thead class="table-light">
                                <tr>
                                    <th>เลขที่สัญญา</th>
                                    <th>ประเภทเงินกู้</th>
                                    <th>วันที่อนุมัติ</th>
                                    <th>ยอดเงินกู้</th>
                                </tr>
                            </thead>
                            <tbody>
                `;
                    loanData.data.forEach(loan => {
                        html += `
                        <tr>
                            <td>${loan.lcont_id}</td>
                            <td>${loan.l_type_code}</td>
                            <td>${loan.lcont_sal_date}</td>
                            <td class="text-end">${parseFloat(loan.lcont_amount_sal).toFixed(2)}</td>
                        </tr>
                    `;
                    });
                    html += `</tbody></table></div>`;
                    loanContainer.innerHTML = html;
                }

                //Getข้อมูลหุ้น
                const stockRes = await fetch(`/api/stock/${encodeURIComponent(ValueId)}`, {
                    method: 'GET',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    }
                });

                if (!stockRes.ok) {
                    throw new Error(`HTTP Error: ${stockRes.status}`);
                }

                const stockData = await stockRes.json();
                const stockContainer = document.getElementById('nav-stock');
                stockContainer.innerHTML = '';

                if (!Array.isArray(stockData.data) || stockData.data.length === 0) {
                    stockContainer.innerHTML = `<p>ไม่พบข้อมูลหุ้น</p>`;
                } else {
                    let html = `
                    <div class="table-responsive">
                        <table class="table table-bordered table-sm">
                            <thead class="table-light">
                                <tr>
                                    <th>จำนวนหุ้น(หุ้น)</th>
                                    <th>ทุนเรือนหุ้น(บาท)</th>
                                    <th>หุ้นยกมาต้นปี(บาท)</th>
                                </tr>
                            </thead>
                            <tbody>
                `;
                    stockData.data.forEach(stock => {
                        html += `
                        <tr>
                            <td class="text-end">${parseFloat(stock.shr_sum_shr).toFixed(2)}</td>
                            <td class="text-end">${parseFloat(stock.shr_sum_bth).toFixed(2)}</td>
                            <td class="text-end">${parseFloat(stock.outstanding).toFixed(2)}</td>
                        </tr>
                    `;
                    });
                    html += `</tbody></table></div>`;
                    stockContainer.innerHTML = html;
                }
            } catch (error) {
                console.error("Error fetching data:", error);
                toastr.error(error.message || 'เกิดข้อผิดพลาดในการเชื่อมต่อ API', 'Error');
                // ไม่ต้องซ่อนหัวข้อ UI
            } finally {
                searchBtn.disabled = false;
                loader.style.display = 'none';
                searchBtn.innerHTML = `<i class="fas fa-search"></i> ค้นหา`;
                return;
            }
        }

        function clearInput() {
            document.getElementById("SearchId").value = "";
            document.getElementById("SearchId").focus();
            // ล้างข้อมูลในฟอร์ม
            document.getElementById('nav-home').querySelectorAll('input').forEach(e => e.value = '');
            document.getElementById('nav-address').querySelectorAll('input').forEach(e => e.value = '');
            document.getElementById('nav-finance').innerHTML = '';
            document.getElementById('nav-loan').innerHTML = '';
            document.getElementById('nav-stock').innerHTML = '';
        }
    </script>
