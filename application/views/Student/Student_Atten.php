<div class="main-container">
    <div class="pd-ltr-20">

        <!-- ================= FILTER SECTION ================= -->
        <div class="card-box mb-30">
            <div class="container-fluid py-3">
                <div class="row">

                    <!-- Semester Dropdown -->
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>Select Semester</label>
                            <select class="form-control custom-select2" id="Semester" name="Semester">
                            </select>
                        </div>
                    </div>

                    <!-- View Button -->
                    <div class="col-md-2" style="margin-top:30px;">
                        <button class="btn btn-primary" id="Student_Attendance_View_Btn">
                            View
                        </button>
                    </div>

                </div>
            </div>
        </div>


        <!-- ================= REPORT SECTION ================= -->
        <div class="card-box mb-30" id="Student_Attendance_View" style="display:none;">
            <div class="container-fluid py-4">

                <h4 class="text-center mb-4">Student Attendance Report</h4>

                <!-- Summary -->
                <div class="row mb-3 text-center">
                    <div class="col-md-3">
                        <h6>Total Days</h6>
                        <h4 id="total_days">0</h4>
                    </div>
                    <div class="col-md-3">
                        <h6>Total Present Days</h6>
                        <h4 id="total_present">0</h4>
                    </div>
                    <div class="col-md-3">
                        <h6>Total Leave Days</h6>
                        <h4 id="total_leave">0</h4>
                    </div>
                    <div class="col-md-3">
                        <h6>Attendance %</h6>
                        <h4 id="attendance_percentage">0%</h4>
                    </div>
                </div>

                <!-- Table -->
                <div style="">
                    <table class="table table-bordered table-striped nowrap mt-4" id="student_attendance_report">
                        <thead >
                            <tr>
                                <th>S.No</th>
                                <th>Roll No</th>
                                <th>Name</th>
                                <th>Course</th>
                                <th>Section</th>
                                <th>Semester</th>
                                <th>Month</th>
                                <th>Year</th>
                                <th>TLD</th>
                                <th>TPD</th>
                                <th>TD</th>
                                
                                

                                <?php for($d=1;$d<=31;$d++): ?>
                                    <th><?= str_pad($d,2,'0',STR_PAD_LEFT); ?></th>
                                <?php endfor; ?>
                            </tr>
                        </thead>
                        <tbody id="attendance_report_body">
                        </tbody>
                    </table>
                </div>

            </div>
        </div>



<script src="<?= base_url('assets/Script/Student_Attendance.js?v=' . filemtime(FCPATH.'assets/Script/Student_Attendance.js')) ?>"></script>
