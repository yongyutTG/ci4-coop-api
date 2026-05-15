<?php
// คำนวณเดือนและปีที่แล้ว
$prev_month = date('m', strtotime('first day of last month'));
$prev_year = date('Y', strtotime('first day of last month'));
?>
<section>
    <main role="main" class="container-fluid">

        <form id="searchForm" class="mb-4" onsubmit="return false;">
            <div class="master-member-container">
                <div class="row align-items-center g-2">
                    <div class="col-auto">
                        <h6 class="mb-0">เปรียบเทียบเพื่อหาความเสี่ยง สถานะเงินกู้</h6>
                    </div>
                    <div class="col-auto">
                        <select id="monthSelect" class="form-select" style="width: 120px;" required>
                            <?php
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
                                $selected = ($num === $prev_month) ? 'selected' : '';
                                echo "<option value=\"$num\" $selected>$name</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div class="col-auto">
                        <div class="d-flex align-items-center">
                            <label class="me-1 mb-0">ปี ค.ศ.</label>
                            <input id="yearInput" type="number" class="form-control"
                                style="width: 80px; display:inline-block;" value="<?= $prev_year ?>" min="2000"
                                max="2100">
                        </div>

                    </div>
                    <div class="col-auto d-flex align-items-center">
                       <div class="d-flex align-items-center flex-wrap" style="gap: 0.75rem;">
                            <button type="button" onclick="showReportSection()" class="btn btn-success search-btn"
                                style="min-width: 90px;">
                                <i class="fas fa-search"></i> ค้นหา
                            </button>
                            <button type="button" onclick="resetForm()" class="btn-reset"
                                style="min-width: 90px;">
                                <i class="fas fa-redo"></i> รีเซ็ต
                            </button>
                            <button onclick="window.print()" class="btn-print"
                                style="min-width: 90px;">
                            <i class="fas fa-print"></i> Print
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </form>

        <!-- ครอบส่วนแสดงผลทั้งหมดด้วย div ที่ซ่อนอยู่ -->
        <div id="reportSection" style="display:none;">
            <div class="print-logo"></div>
            <!-- <div class="export-buttons d-flex justify-content-end align-items-center" style="gap: 0.75rem; margin-bottom: 20px;">
                <button onclick="window.print()" class="btn btn-secondary">
                    <i class="fas fa-print"></i> Print
                </button>
                <a href="<?= base_url('loanComparePdf') ?>" class="btn-custom" target="_blank">
                    <i class="fas fa-file-pdf"></i> ExportPDF
                </a>
                <a href="<?= base_url('loanCompareExcel') ?>" class="btn btn-success">
                    <i class="fas fa-file-excel"></i> ExportExcel
                </a>
            </div> -->
            
            <div id="reportTitle" style="text-align:center;font-weight: bold;">
                <?= 'เปรียบเทียบเพื่อหาความเสี่ยง สถานะเงินกู้ ณ ' . ($date_thai ?? '') ?>
            </div>
            <div class="section-title">1. ข้อมูลแบ่งตามประเภทเงินกู้</div>
            
            <table>
                <thead>
                    <tr class="column-head">
                        <th style="text-align: center; font-weight: bold;">ประเภทเงินกู้</th>
                        <th style="text-align: center; font-weight: bold;">หนี้คงเหลือ</th>
                        <th style="text-align: center; font-weight: bold;">อัตราร้อยละ</th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="column-emergency">
                        <td class="label">เงินกู้เพื่อเหตุฉุกเฉิน</td>
                        <td><?= number_format($amount1) ?></td>
                        <td><?= number_format(($amount1 / $sum_amount) * 100, 2) ?>%</td>
                    </tr>
                    <tr class="column-regular">
                        <td class="label">เงินกู้สามัญ (ใช้หุ้น/เงินฝากค้ำ)</td>
                        <td><?= number_format($amount2) ?></td>
                        <td><?= number_format(($amount2 / $sum_amount) * 100, 2) ?>%</td>
                    </tr>
                    <tr class="column-special">
                        <td class="label">เงินกู้พิเศษ (เคหะ)</td>
                        <td><?= number_format($amount3) ?></td>
                        <td><?= number_format(($amount3 / $sum_amount) * 100, 2) ?>%</td>
                    </tr>
                    <tr class="column-personal">
                        <td class="label">เงินกู้ที่ใช้บุคคลค้ำ</td>
                        <td><?= number_format($amount4) ?></td>
                        <td><?= number_format(($amount4 / $sum_amount) * 100, 2) ?>%</td>
                    </tr>
                    <tr class="column-total">
                        <td class="label">รวม</td>
                        <td><?= number_format($sum_amount) ?></td>
                        <td><?= number_format(($sum_amount / $sum_amount) * 100, 2) ?>%</td>
                    </tr>
                </tbody>
            </table>

            <div class="section-title">2. จํานวนหุ้นทั้งหมดของสมาชิกผู้กู้ที่ใช้บุคคลค้ำประกัน
                <?= number_format($shr_sum_bth) ?>
            </div>

            <?php
            function percent($value, $total)
            {
                return $total > 0 ? number_format(($value / $total) * 100, 2) . '%' : '0.00%';
            }
            ?>

            <div class="section-title">3. เงินกู้ที่ใช้บุคคลค้ำประกัน</div>
            <table>
                <thead>
                    <tr class="column-head">
                        <th style="text-align: center; font-weight: bold;">ประเภทเงินกู้</th>
                        <th style="text-align: center; font-weight: bold;">เงินกู้พัฒนาคุณภาพชีวิต</th>
                        <th style="text-align: center; font-weight: bold;">สามัญฟ้า</th>
                        <th style="text-align: center; font-weight: bold;">น้ำท่วม</th>
                        <th style="text-align: center; font-weight: bold;">วิกฤตโควิด</th>
                        <th style="text-align: center; font-weight: bold;">รวมยอดทั้งหมด</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>สัญญาที่รับภาระค้ำประกัน<br><span
                                class="percent-cell">คิดเป็นร้อยละของเงินกู้รวมที่ใช้คนค้ำประกัน</span></td>
                        <td><?= number_format($re[0]) ?><br><span
                                class="percent-cell"><?= percent($re[0], $sum_all_total) ?></span></td>
                        <td><?= number_format($re[1]) ?><br><span
                                class="percent-cell"><?= percent($re[1], $sum_all_total) ?></span></td>
                        <td><?= number_format($re[2]) ?><br><span
                                class="percent-cell"><?= percent($re[2], $sum_all_total) ?></span></td>
                        <td><?= number_format($re[3]) ?><br><span
                                class="percent-cell"><?= percent($re[3], $sum_all_total) ?></span></td>
                        <td class="highlight">
                            <?= number_format(array_sum($re)) ?><br><?= percent(array_sum($re), $sum_all_total) ?>
                        </td>
                    </tr>
                    <tr>
                        <td>สัญญาตนเอง<br><span class="percent-cell">คิดเป็นร้อยละของเงินกู้รวมที่ใช้คนค้ำประกัน</span>
                        </td>
                        <td><?= number_format($main[0]) ?><br><span
                                class="percent-cell"><?= percent($main[0], $sum_all_total) ?></span></td>
                        <td><?= number_format($main[1]) ?><br><span
                                class="percent-cell"><?= percent($main[1], $sum_all_total) ?></span></td>
                        <td><?= number_format($main[2]) ?><br><span
                                class="percent-cell"><?= percent($main[2], $sum_all_total) ?></span></td>
                        <td><?= number_format($main[3]) ?><br><span
                                class="percent-cell"><?= percent($main[3], $sum_all_total) ?></span></td>
                        <td><strong><?= number_format(array_sum($main)) ?><br><?= percent(array_sum($main), $sum_all_total) ?></strong>
                        </td>
                    </tr>
                    <tr class="column-total">
                        <td>รวม<br><span class="percent-cell">คิดเป็นร้อยละของเงินกู้รวมที่ใช้คนค้ำประกัน</span></td>
                        <td><strong><?= number_format($re[0] + $main[0]) ?><br><span
                                    class="percent-cell"><?= percent($re[0] + $main[0], $sum_all_total) ?></span></strong>
                        </td>
                        <td><strong><?= number_format($re[1] + $main[1]) ?><br><span
                                    class="percent-cell"><?= percent($re[1] + $main[1], $sum_all_total) ?></span></strong>
                        </td>
                        <td><strong><?= number_format($re[2] + $main[2]) ?><br><span
                                    class="percent-cell"><?= percent($re[2] + $main[2], $sum_all_total) ?></span></strong>
                        </td>
                        <td><strong><?= number_format($re[3] + $main[3]) ?><br><span
                                    class="percent-cell"><?= percent($re[3] + $main[3], $sum_all_total) ?></span></strong>
                        </td>
                        <td><strong><?= number_format(array_sum($main) + array_sum($re)) ?><br><?= number_format(($sum_all_total / $sum_all_total) * 100, 2) ?>%</strong>
                        </td>
                    </tr>
                </tbody>
            </table>

            <br>
            <br>
            <div class="section-title">กราฟแสดงสัดส่วนประเภทเงินกู้</div>
            <canvas id="loanChart" width="150" height="50"></canvas>

            <script>
                const ctx = document.getElementById('loanChart').getContext('2d');
                const loanChart = new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: ['ฉุกเฉิน', 'สามัญ', 'พิเศษ', 'ใช้คนค้ำ'],
                        datasets: [{
                            label: 'ยอดเงินกู้',
                            data: [
                                <?= $amount1 ?>,
                                <?= $amount2 ?>,
                                <?= $amount3 ?>,
                                <?= $amount4 ?>
                            ],
                            backgroundColor: [
                                '#f39c12',
                                '#3498db',
                                '#2ecc71',
                                '#e74c3c'
                            ],
                            borderColor: '#ffffff',
                            borderWidth: 2
                        }]
                    },
                    options: {
                        responsive: true,
                        plugins: {
                            legend: {
                                position: 'top'
                            },
                            title: {
                                display: true,
                                text: 'สัดส่วนประเภทเงินกู้'
                            },
                            tooltip: {
                                enabled: true
                            },
                            datalabels: {
                                anchor: 'end',
                                align: 'end',
                                color: '#000',
                                font: {
                                    weight: 'bold',
                                    size: 12
                                },
                                formatter: function (value) {
                                    return value.toLocaleString();
                                }
                            }
                        }
                    },
                    plugins: [ChartDataLabels]
                });
            </script>

            <div class="section-title">กราฟแสดงสัดส่วนสัญญารายประเภท</div>
            <canvas id="contractChart" width="200" height="100"></canvas>

            <script>
                const ctx2 = document.getElementById('contractChart').getContext('2d');
                const contractChart = new Chart(ctx2, {
                    type: 'bar',
                    data: {
                        labels: ['พัฒนาคุณภาพชีวิต', 'สามัญฟ้า', 'น้ำท่วม', 'วิกฤตโควิด'],
                        datasets: [
                            {
                                label: 'สัญญาที่รับภาระค้ำประกัน',
                                data: [<?= implode(',', $re) ?>],
                                backgroundColor: 'rgba(255, 99, 132, 0.7)'
                            },
                            {
                                label: 'สัญญาตนเอง',
                                data: [<?= implode(',', $main) ?>],
                                backgroundColor: 'rgba(54, 162, 235, 0.7)'
                            },
                            {
                                label: 'ยอดรวมต่อประเภท',
                                data: [
                                    <?= $re[0] + $main[0] ?>,
                                    <?= $re[1] + $main[1] ?>,
                                    <?= $re[2] + $main[2] ?>,
                                    <?= $re[3] + $main[3] ?>
                                ],
                                backgroundColor: 'rgba(75, 192, 192, 0.7)'
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        plugins: {
                            tooltip: {
                                callbacks: {
                                    label: function (context) {
                                        let percent = ((context.raw / <?= $sum_all_total ?>) * 100).toFixed(2);
                                        return `${context.dataset.label}: ${context.raw.toLocaleString()} บาท (${percent}%)`;
                                    }
                                }
                            },
                            title: {
                                display: true,
                                text: 'เปรียบเทียบสัญญาแต่ละประเภท'
                            },
                            datalabels: {
                                anchor: 'end',
                                align: 'end',
                                color: '#000',
                                font: {
                                    weight: 'bold',
                                    size: 12
                                },
                                formatter: function (value) {
                                    return value.toLocaleString();
                                }
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    callback: function (value) {
                                        return value.toLocaleString();
                                    }
                                }
                            }
                        }
                    },
                    plugins: [ChartDataLabels]
                });
            </script>
        </div>

        <script>

            function showReportSection() {

                const searchBtn = document.querySelector('.search-btn');
                // เปลี่ยนปุ่มค้นหาเป็นปุ่มกำลังโหลด
                searchBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> กำลังโหลด...';
                // รอ 1 วินาทีเพื่อให้ผู้ใช้เห็นการเปลี่ยนแปลง
                setTimeout(() => {
                    searchBtn.innerHTML = '<i class="fas fa-search"></i> ค้นหา';
                }, 1000);


                // รับค่าเดือนและปีจากฟอร์ม
                const month = document.getElementById('monthSelect').value;
                const year = document.getElementById('yearInput').value;

                // คำนวณวันสิ้นเดือน
                const lastDay = new Date(year, parseInt(month, 10), 0).getDate();

                // แปลงเดือนเป็นชื่อภาษาไทย
                const monthNames = [
                    '', 'มกราคม', 'กุมภาพันธ์', 'มีนาคม', 'เมษายน', 'พฤษภาคม', 'มิถุนายน',
                    'กรกฎาคม', 'สิงหาคม', 'กันยายน', 'ตุลาคม', 'พฤศจิกายน', 'ธันวาคม'
                ];
                const monthName = monthNames[parseInt(month, 10)];

                // สร้างข้อความใหม่
                const title = `เปรียบเทียบเพื่อหาความเสี่ยง สถานะเงินกู้ ณ วันที่ ${lastDay} ${monthName} พ.ศ. ${parseInt(year, 10) + 543}`;

                // แสดงผล
                document.getElementById('reportTitle').innerText = title;
                document.getElementById('reportSection').style.display = 'block';
            }

        </script>
        <!-- <script>
            function printReport() {
            // ซ่อนปุ่ม export ก่อนพิมพ์
            const exportBtns = document.querySelector('.export-buttons');
            exportBtns.style.display = 'none';
            // พิมพ์เฉพาะส่วน reportSection (รวม reportTitle)
            window.print();
            // แสดงปุ่ม export กลับหลังพิมพ์
            setTimeout(() => {
                exportBtns.style.display = '';
            }, 500);
        } -->

        </script>
        <script>
            function resetForm() {
                // รีเซ็ตปีเป็นค่า default
                document.getElementById('yearInput').value = <?= $prev_year ?>;
                // ซ่อนผลลัพธ์
                document.getElementById('reportSection').style.display = 'none';
            }
        </script>
    </main>
</section>