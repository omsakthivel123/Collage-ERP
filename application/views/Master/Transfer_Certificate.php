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

    #Fess_Pending_Transfer_downloadExcel {
        min-width: 130px;
    }
</style>

<div class="main-container">
    <div class="pd-ltr-20">

        <input type="hidden" id="Page_Name" value="Student_Fees_List_Page">

        <div class="card-box mb-30">

            <div class="card-header bg-primary text-center py-2">
                <h6 class="mb-0" style="color: white">Student TC Received Entry</h6>
            </div>
            <form>
                <div class="container-fluid py-2">
                    <div class="row align-items-end">
                        <div class="col-12 col-md-6 col-lg-2">
                            <div class="form-group">
                                <label>Department</label>
                                <select class="custom-select2 form-control" name="Department" id="Department"></select>
                            </div>
                        </div>

                        <div class="col-12 col-md-6 col-lg-2">
                            <div class="form-group">
                                <label>Course Type</label>
                                <select class="custom-select2 form-control" name="Course_Type" id="Course_Type"></select>
                            </div>
                        </div>

                        <div class="col-12 col-md-6 col-lg-2">
                            <div class="form-group">
                                <label>Batch</label>
                                <select class="custom-select2 form-control" name="Batch" id="Batch"></select>
                            </div>
                        </div>

                        <div class="col-12 col-md-6 col-lg-2">
                            <div class="form-group">
                                <label>Course</label>
                                <select class="custom-select2 form-control" name="Course" id="Course"></select>
                            </div>
                        </div>

                        <div class="col-12 col-md-6 col-lg-2">
                            <div class="form-group">
                                <label>Section</label>
                                <select class="custom-select2 form-control" name="Section" id="Section"></select>
                            </div>
                        </div>

                        <div class="col-12 col-md-6 col-lg-2">
                            <div class="form-group">
                                <label>Date Of Leaving</label>
                                <input class="form-control" type="date" name="Date_Of_Leaving" id="Date_Of_Leaving">
                            </div>
                        </div>

                        <div class="col-12 col-md-6 col-lg-2">
                            <div class="form-group">
                                <label>Date</label>
                                <input class="form-control" type="date" name="Date" id="Date" value="<?= date('Y-m-d') ?>">
                            </div>
                        </div>

                        <div class="col-12 col-md-12 col-lg-auto mt-3 mt-lg-5 d-flex justify-content-center" style="margin-bottom:20px;">
                            <button type="button" class="btn btn-success btn-sm" id="Print_Tc_Btn">View</button>
                        </div>

                    </div>
                </div>

            </form>



            <div class="container-fluid py-4" id="Student_List_Container">
                <table class="table hover multiple-select-row nowrap" id="Student_List_Table">
                    <thead>
                        <tr>
                            <th>S.NO</th>
                            <th>Roll No</th>
                            <th>Student Name</th>
                            <th>Father Mobile</th>
                            <th>Mother Mobile</th>
                            <th>Student Mobile</th>
                            <th>Semester</th>
                            <th>Balance</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>


            </div>

        </div>

        <div class="modal fade" id="TcPrintModal" tabindex="-1">
            <div class="modal-dialog modal-sm modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Print Transfer Certificate</h5>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>

                    <div class="modal-body text-center">
                        <button class="btn btn-warning btn-block mb-2" id="Print_TC_Copy">
                            PRINT COPY
                        </button>

                        <button class="btn btn-success btn-block" id="Print_TC_Original">
                            PRINT ORIGINAL
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <script>
            document.addEventListener("DOMContentLoaded", function() {
                const today = new Date().toISOString().split('T')[0];
                document.getElementById("Date").value = today;
                document.getElementById("Date_Of_Leaving").value = today;
            });
        </script>
        <script src="<?= base_url('assets/Script/Fees_Management.js?v=' . filemtime(FCPATH . 'assets/Script/Fees_Management.js')) ?>"></script>
        <script src="<?= base_url('assets/Script/Reports.js?v=' . filemtime(FCPATH . 'assets/Script/Reports.js')) ?>"></script>