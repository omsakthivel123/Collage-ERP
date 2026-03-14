<style>
    .custom-popover {
        color: #fff;
        border: 1px solid #0056b3;
    }

    .custom-popover .popover-header {
        background: #0056b3;
        color: #ffffff;
        font-weight: bold;
    }

    strong {
        color: black;
    }

    td {
        color: #474747ff;
    }

    /* Custom popover styling */
    .custom-popover {
        color: #fff;
        border: 1px solid #0056b3;
    }

    .custom-popover .popover-header {
        background: #0056b3;
        color: #ffffff;
        font-weight: bold;
    }

    strong {
        color: black;
    }

    .nowrap {
        white-space: nowrap;
        /* Keep content in a single line */
        overflow: hidden;
        /* Hide overflow */
        text-overflow: ellipsis;
        /* Show ... for long content */
    }

    /* Remove container left padding only for download button */
    .left-fixed-btn {
        margin-left: -15px;
        /* cancels bootstrap container padding */
    }

    .nowrap {
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    #Student_List_downloadExcel {
        min-width: 130px;
    }
</style>

<div class="main-container">
    <div class="pd-ltr-20">

        <input type="hidden" id="Page_Name" value="Student_Daily_Attendance_Report">

        <!-- <input type="hidden" id="Department" value="<?php echo $Department; ?>">
        <input type="hidden" id="User_ID" value="<?php echo $User_ID; ?>"> -->

        <div class="card-box mb-30">
            <div class="card-header bg-primary text-center py-2">
                <h6 class="mb-0" style="color: white">Student Details Report</h6>
            </div>

            <form>
                <div class="container-fluid py-2">
                    <div class="row">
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
                        <div class="col-md-3">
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

                        <div class="col-md-12 mt-3">
                            <div class="d-flex justify-content-end">
                                <button type="button"
                                    class="btn btn-success btn-sm"
                                    id="Student_List_View_Btn">
                                    View
                                </button>
                            </div>
                        </div>



                    </div>

                </div>
            </form>

            <div class="container-fluid py-4" id="Student_List_Container">

                <!-- TOP ACTION ROW -->
                <div class="d-flex justify-content-end align-items-center mb-2">
                    <button id="Student_List_downloadExcel" class="btn btn-success btn-sm" disabled>
                        Download Excel
                    </button>
                </div>

                <div class="table-responsive">
                    <table class="table hover multiple-select-row nowrap" id="Export_Student_List_Table">
                        <thead>
                            <tr>
                                <th>S.No</th>
                                <th>Roll No</th>
                                <th>Student ID</th>
                                <th>Student Name</th>
                                <th>Department</th>
                                <th>Course</th>
                                <th>DOB</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>

            </div>
        </div>


        <script src="<?= base_url('assets/Script/Reports.js?v=' . filemtime(FCPATH . 'assets/Script/Reports.js')) ?>"></script>

        <script src="<?= base_url('assets/Script/Class_Incharge.js?v=' . filemtime(FCPATH . 'assets/Script/Class_Incharge.js')) ?>"></script>



        <!-- TOAST -->
        <div id="toastBox"
            style="display:none; position:fixed; top:20px; right:20px; padding:14px 20px;
                background:#fff; color:#c0392b; border:1px solid #c0392b; border-radius:6px;
                box-shadow:0 4px 12px rgba(0,0,0,0.15); z-index:9999; font-weight:600;">
        </div>
        <script>
            $(document).ready(function() {
                $('.custom-select2').select2();
            });

            /* ================= TOAST FUNCTION ================= */
            function showToastList(messages) {
                let audio = new Audio('<?= base_url("assets/Sounds/Errors/Missing_Feilds.mp3") ?>');
                audio.play();

                let box = document.getElementById("toastBox");
                let html = "<strong>Please fill the following fields:</strong><ul>";
                messages.forEach(m => html += `<li>${m}</li>`);
                html += "</ul>";

                box.innerHTML = html;
                box.style.display = "block";
                box.style.right = "20px";

                setTimeout(() => {
                    box.style.right = "-350px";
                }, 4000);
            }
        </script>