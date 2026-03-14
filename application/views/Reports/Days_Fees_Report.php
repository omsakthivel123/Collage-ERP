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

    #downloadExcel {
        min-width: 130px;
    }

    .print-btn {
        padding: 3px 8px;
        font-size: 12px;
        border-radius: 4px;
    }

    #Student_List_Table td {
        vertical-align: middle !important;
    }

    .status-pill {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 6px 12px;
        border-radius: 50px;
        font-size: 13px;
        font-weight: 600;
        letter-spacing: 0.3px;
    }

    .active-pill {
        background: linear-gradient(135deg, #28a745, #1e7e34);
        color: #fff;
        box-shadow: 0 2px 6px rgba(40, 167, 69, 0.3);
    }

    .inactive-pill {
        background: linear-gradient(135deg, #dc3545, #a71d2a);
        color: #fff;
        box-shadow: 0 2px 6px rgba(220, 53, 69, 0.3);
    }

    #Student_List_Table tfoot {
        display: none;
    }
</style>

<div class="main-container">
    <div class="pd-ltr-20">

        <input type="hidden" id="Page_Name" value="Student_Fees_List_Page">

        <div class="card-box mb-30">


            <div class="card-header bg-primary text-center py-2">
                <h6 class="mb-0" style="color: white">Student Fees Payment List (Date-wise)</h6>
            </div>


            <form>
                <div class="container-fluid py-2">
                    <div class="row">

                        <div class="col-md-3">
                            <div class="form-group">
                                <label>From Date</label>
                                <input class="form-control" type="date" id="From_Date">
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group">
                                <label>To Date</label>
                                <input class="form-control" type="date" id="To_Date">
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Fees Type</label>
                                <select class="custom-select2 form-control" id="Fees_Type"></select>
                            </div>
                        </div>

                        <div class="row justify-content-end" style="margin-top: 35px;">
                            <div class="col-auto">
                                <button type="button" class="btn btn-outline-success btn-sm submit"
                                    id="View_Fess_Dates">View</button>
                            </div>
                        </div>

                    </div>
                </div>
            </form>


            <div class="container-fluid py-4" id="Student_List_Container">
                <!-- TOP ACTION ROW -->
                <div class="d-flex justify-content-end align-items-center mb-2">
                    <button id="downloadExcel" class="btn btn-success btn-sm" disabled>
                        Download Excel
                    </button>
                </div>


                <div class="table-responsive">
                    <table class="table hover multiple-select-row nowrap" id="Student_List_Table">
                        <thead>
                            <tr>
                                <th>S.NO</th>
                                <th>Student ID</th>
                                <th>Roll No</th>
                                <th>Student Name</th>
                                <th>Department</th>
                                <th>Course</th>
                                <th>Semester</th>
                                <th>Payment Mode</th>
                                <th>Payment Date</th>
                                <th>Online Amount</th>
                                <th>Offline Amount</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                        <tfoot>
                            <tr style="background:#f2f2f2;font-weight:600">
                                <th colspan="9" class="text-right">Grand Total</th>
                                <th id="Online_Total" class="text-right">0.00</th>
                                <th id="Offline_Total" class="text-right">0.00</th>
                                <th></th>
                                <th></th>
                            </tr>

                            <tr style="background:#e9ecef;font-weight:600">
                                <th colspan="9" class="text-right">Overall Total</th>
                                <th colspan="2" id="Grand_Total" class="text-right">0.00</th>
                                <th></th>
                                <th></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>

            </div>

        </div>


<script
            src="<?= base_url('assets/Script/Reports.js?v=' . filemtime(FCPATH . 'assets/Script/Reports.js')) ?>"></script>
        <script>
            document.addEventListener("DOMContentLoaded", function () {
                let today = new Date().toISOString().split('T')[0]; // YYYY-MM-DD
                document.getElementById("From_Date").value = today;
                document.getElementById("To_Date").value = today;
            });
        </script>