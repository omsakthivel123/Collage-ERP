<style>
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

    #Balance_Fees_downloadExcel {
        min-width: 130px;
    }
</style>

<div class="main-container">
    <div class="pd-ltr-20">

        <input type="hidden" id="Page_Name" value="Student_Fees_List_Page">

        <div class="card-box mb-30">


            <div class="card-header bg-primary text-center py-2">
                <h6 class="mb-0" style="color: white">Student Semester Attendance List</h6>
            </div>

            <form>
                <div class="container-fluid py-2">
                    <div class="row align-items-end">

                        <div class="col-md-2">
                            <div class="form-group">
                                <label>Department</label>
                                <select class="form-control custom-select2" id="Department"></select>
                            </div>
                        </div>

                        <div class="col-md-2">
                            <div class="form-group">
                                <label>Course Type</label>
                                <select class="form-control custom-select2" id="Course_Type"></select>
                            </div>
                        </div>

                        <div class="col-md-2">
                            <div class="form-group">
                                <label>Batch</label>
                                <select class="form-control custom-select2" id="Batch"></select>
                            </div>
                        </div>

                        <div class="col-md-2">
                            <div class="form-group">
                                <label>Course</label>
                                <select class="form-control custom-select2" id="Course"></select>
                            </div>
                        </div>

                        <div class="col-md-2">
                            <div class="form-group">
                                <label>Section</label>
                                <select class="form-control custom-select2" id="Section"></select>
                            </div>
                        </div>

                        <div class="col-md-2">
                            <div class="form-group">
                                <label>Semester</label>
                                <select class="form-control custom-select2" id="Semester"></select>
                            </div>
                        </div>

                        <div class="col-6 col-md d-flex align-items-end justify-content-start justify-content-md-end" style='margin-bottom:10px;'>
                            <button type="button"
                                class="btn btn-outline-success btn-sm mb-3"
                                id="View_Semester_Attendance">
                                View
                            </button>
                        </div>

                    </div>
                </div>
            </form>


            <div class="container-fluid py-4" id="Student_List_Container">

                <!-- TOP ACTION ROW -->
                <div class="d-flex justify-content-end align-items-center mb-2">
                    <button id="Student_Semester_Attendance_downloadExcel" class="btn btn-success btn-sm" disabled>
                        Download Excel
                    </button>
                </div>

                <div class="table-responsive">
                    <table class="table hover multiple-select-row nowrap" id="BalanceFees_Student_List_Table">
                        <thead>
                            <tr>
                                <th>S.No</th>
                                <th>Roll No</th>
                                <th>Student ID</th>
                                <th>Student Name</th>
                                <th>Course</th>
                                <th>Section</th>
                                <th>Semester</th>
                                <th>Total Leave Taken</th>
                                <th>Total Present Day</th>
                                <th>Total Day</th>
                                <th>Attendance %</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>


            </div>


        </div>

        <script src="<?php echo base_url('assets/Script/Fees_Management.js'); ?>"></script>
        <script src="<?php echo base_url('assets/Script/Reports.js'); ?>"></script>

        <script>
            document.addEventListener("DOMContentLoaded", function() {
                let today = new Date().toISOString().split('T')[0]; // YYYY-MM-DD
                // document.getElementById("From_Date").value = today;
                // document.getElementById("To_Date").value = today;
            });

            
        </script>