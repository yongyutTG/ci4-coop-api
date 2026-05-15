<section>
    <main role="main">
        <section class="container-fluid">
            <br>
          

           
            <!-- Loader -->
            <div id="loader" style="display: none; text-align: center; margin-top: 20px;">
                <i class="fas fa-spinner fa-spin" style="font-size: 54px; color:rgb(139, 108, 189);"></i>
            </div>


            <!-- <div id="search-result" class="leave-policy" style="display: none;"> -->
            <div id="search-result" class="leave-policy">   
            <nav>
                <p>
                <i class="fas fa-user-plus fa-2x"></i> สมัครสมาชิกทะเบียนหุ้น
                </p>
                <div class="nav nav-tabs" id="nav-tab" role="tablist">
                    <a class="nav-item nav-link active" id="nav-home-tab" data-toggle="tab" href="#nav-home" role="tab" aria-controls="nav-home" aria-selected="true">
                        <i class="fas fa-user"></i> ชื่อ-นามสกุล
                    </a>
                    <a class="nav-item nav-link" id="nav-profile-tab" data-toggle="tab" href="#nav-profile" role="tab" aria-controls="nav-profile" aria-selected="false">
                        <i class="fas fa-map-marker-alt"></i> ที่อยู่ติดต่อ
                    </a>
                </div>
            </nav>

                <div class="tab-content" id="nav-tabContent">
                    <!--แถบชื่อ-นามสกุล-->
                    <div class="tab-pane fade show active" id="nav-home" role="tabpanel" aria-labelledby="nav-home-tab">
                        <form>
                            <div class="form-row">
                                <div class="col-md-1 mb-3">
                                    <label for="personalId">ID</label>
                                    <input type="text" class="form-control" id="personalId" >
                                </div>
                                <div class="col-md-2 mb-3">
                                    <label for="memberId">MemberId</label>
                                    <input type="text" class="form-control" id="mem_id" >
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label for="fname">Firstname</label>
                                    <input type="text" class="form-control" id="fname" >
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label for="lname">Lastname</label>
                                    <input type="text" class="form-control" id="lname" >
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label for="daterecord">Daterecord</label>
                                    <input type="date" class="form-control" id="daterecord" >
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label for="dateupdate">Dateupdate</label>
                                    <input type="date" class="form-control" id="dateupdate" >
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label for="position">Position</label>
                                    <input type="text" class="form-control" id="position" >
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label for="date_ekyc">date_ekyc</label>
                                    <input type="date" class="form-control" id="date_ekyc" >
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label for="user_id">User เจ้าหน้าที่บันทึก</label>
                                    <input type="text" class="form-control" id="user_id" >
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label for="max_address">max_address</label>
                                    <input type="text" class="form-control" id="max_address" >
                                </div>
                            </div>
                        </form>
                    </div>

                    <!-- ที่อยู่ติดต่อ  -->
                    <div class="tab-pane fade" id="nav-profile" role="tabpanel" aria-labelledby="nav-profile-tab">
                        <form>
                            <div class="form-row">
                                <div class="col-md-3 mb-3">
                                    <label for="email">Email</label>
                                    <input type="email" class="form-control" id="email" >
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label for="tel">Tel</label>
                                    <input type="text" class="form-control" id="tel" >
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label for="chk">Chk</label>
                                    <input type="text" class="form-control" id="chk" >
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label for="password">Password</label>
                                    <input type="text" class="form-control" id="password" >
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- ปุ่มฟอร์ม -->
                <div class="d-flex justify-content-center mt-3">
                    <button class="btn btn-success mx-2" onclick="getById()">
                        <i class="fas fa-save"></i> Save
                    </button>

                    <button class="btn btn-danger mx-2" onclick="getById()">
                        <i class="fas fa-times"></i> Cancel
                    </button>
                </div>

            </div>
            
        </section>
    </main>
</section>

<script>
</script>
