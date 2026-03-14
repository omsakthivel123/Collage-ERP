<style>
    strong { color: black; }

    .nowrap {
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    #Student_Mark_Report_Table {
        font-size: 13px;
        background: #fff;
        width: 100% !important;
    }

    #Student_Mark_Report_Table thead th {
        text-align: center;
        vertical-align: middle;
        white-space: nowrap;
    }

    #Student_Mark_Report_Table td {
        text-align: center;
        vertical-align: middle;
        white-space: nowrap;
    }

    .text-left { text-align: left !important; }

    .fail-mark {
        color: #dc3545 !important;
        font-weight: bold;
        background-color: #fff3f3;
    }

    .absent-mark {
        color: #dc3545 !important;
        font-weight: bold;
    }

    .highest-mark { font-weight: bold; }

    .total-mark { font-weight: bold; }

    #Student_Mark_Report_downloadExcel {
        min-width: 130px;
    }
</style>

<div class="main-container">
<div class="pd-ltr-20">

    <input type="hidden" id="Page_Name" value="Student_Mark_Report_Page">

    <div class="card-box mb-30">

        <div class="card-header bg-primary text-center py-2">
            <h6 class="mb-0 text-white">Student Mark Report</h6>
        </div>

          <form>
                <!-- <input type="hidden" name="Department" id="Department" value="<?php echo $Department; ?>"> -->

                <div class="container-fluid py-2">
                    <div class="row">
                        <input type="hidden" id="Page_Name" value="Student_Mark_Report_Page">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Department</label>
                                <select class="custom-select2 form-control" id="Department">
                                    <option value="">Select Department</option>
                                    <?php foreach ($Departments as $dept): ?>
                                        <option value="<?= $dept ?>">
                                            <?= $dept ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <!-- ✅ Course Type -->
                        <div class="col-md-2">
                            <div class="form-group">
                                <label>Course Type</label>
                                <select class="custom-select2 form-control" id="Course_Type">
                                    <option value="">Select Course Type</option>
                                </select>
                            </div>
                        </div>

                        <!-- ✅ Batch -->
                        <div class="col-md-2">
                            <div class="form-group">
                                <label>Batch</label>
                                <select class="custom-select2 form-control" id="Batch">
                                    <option value="">Select Batch</option>
                                </select>
                            </div>
                        </div>

                        <!-- ✅ Course -->
                        <div class="col-md-2">
                            <div class="form-group">
                                <label>Course</label>
                                <select class="custom-select2 form-control" id="Course">
                                    <option value="">Select Course</option>
                                </select>
                            </div>
                        </div>

                        <!-- ✅ Section -->
                        <div class="col-md-2">
                            <div class="form-group">
                                <label>Section</label>
                                <select class="custom-select2 form-control" id="Section">
                                    <option value="">Select Section</option>
                                </select>
                            </div>
                        </div>



                        <div class="col-md-2">
                            <div class="form-group">
                                <label>Semester</label>
                                <select class="custom-select2 form-control" name="Semester" id="Semester">
                                </select>
                            </div>
                        </div>


                        <div class="col-md-3">
                            <label>Subject</label>
                            <select class="custom-select2 form-control" id="Subject_Name"></select>
                        </div>

                        <div class="col-md-2">
                            <label>Subject Code</label>
                            <input type="text" class="form-control" id="Subject_Code" readonly>
                        </div>

                        <div class="col-md-2">
                            <label>Credit</label>
                            <input type="text" class="form-control" id="Subject_Credit" readonly>
                        </div>

                        <div class="col-md-2">
                            <label>Subject Type</label>
                            <input type="text" class="form-control" id="Subject_Type" readonly>
                        </div>

                        <div class="col-md-2">
                            <label>Mininum Pass Mark</label>
                            <input type="text" class="form-control" id="Min_Pass_Mark" readonly>
                        </div>

                        <div class="col-md-1" style="margin-top: 36px;">
                            <!-- ✅ GREEN SUCCESS BUTTON -->
                            <button type="button"
                                class="btn btn-success btn-sm w-100"
                                id="Exam_Student_List_Btn">
                                View
                            </button>
                        </div>

                    </div>
                </div>
            </form>

        <!-- ✅ TABLE -->
        <div class="container-fluid py-4" id="Student_Mark_Report_Table_Container" style="display:none;">

            <div class="d-flex justify-content-end mb-2">
                <button id="Student_Mark_Report_downloadExcel"
                        class="btn btn-success btn-sm" disabled>
                    Download Excel
                </button>
            </div>

            <div class="table-responsive">
                <table class="table table-striped nowrap"
                       id="Student_Mark_Report_Table">

                    <thead>
                        <tr>
                            <th>S.NO</th>
                            <th>Roll No</th>
                            <th>Student Name</th>
                            <th>Section</th>
                            <th>Subject Name</th>
                            <th>Internal I</th>
                            <th>Internal II</th>
                            <th>Model</th>
                            <th>H1</th>
                            <th>H2</th>
                            <th>Total</th>
                            <th>Percentage</th>
                        </tr>
                    </thead>

                    <tbody></tbody>
                </table>
            </div>

        </div>
    </div>


        <script src="<?= base_url('assets/Script/Add_Course_Instructor.js?v=' . filemtime(FCPATH . 'assets/Script/Add_Course_Instructor.js')) ?>"></script>
