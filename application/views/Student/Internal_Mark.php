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
                        <button class="btn btn-primary" id="Student_Mark_View_Btn">
                            View
                        </button>
                    </div>

                </div>
            </div>
        </div>

        <div class="card-box mb-30" id="Student_Mark_View" style="display:none;">
            <div class="container-fluid py-4">

                <h4 class="text-center mb-4">Student Mark Report</h4>

                <div>
                    <table class="table table-bordered table-striped nowrap" id="Student_Mark_View_Table">
                        <thead>
                            <tr>
                                <th>S.No</th>
                                <th>Roll No</th>
                                <th>Name</th>
                                <th>Department</th>
                                <th>Section</th>
                                <th>Batch</th>
                                <th>Semester</th>
                                <th>Subject Name</th>
                                <th>Internal I</th>
                                <th>Internal II</th>
                                <th>Model</th>
                            </tr>
                        </thead>
                        <tbody id="mark_report_body">
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
     


        <script src="<?= base_url('assets/Script/Stu_Mark.js?v=' . filemtime(FCPATH . 'assets/Script/Stu_Mark.js')) ?>"></script>