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

    #BatchWise_downloadExcel {
        min-width: 130px;
    }

    #Student_List_Table td:nth-child(11),
    #Student_List_Table th:nth-child(11) {
        text-align: right;
    }

    .status-pill {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 5px 12px;
        border-radius: 30px;
        font-size: 12px;
        font-weight: 600;
    }

    .active-pill {
        background: linear-gradient(135deg, #28a745, #1e7e34);
        color: #fff;
    }

    .inactive-pill {
        background: linear-gradient(135deg, #dc3545, #a71d2a);
        color: #fff;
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
                <h6 class="mb-0" style="color: white">Student Fees Payment List (Batch-Wise)</h6>
            </div>

            <form>
                <div class="container-fluid py-2">
                    <div class="row">

                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Department</label>
                                <select class="custom-select2 form-control" name="Department" id="Department">
                                </select>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Course Type</label>
                                <select class="custom-select2 form-control" name="Course_Type" id="Course_Type">
                                </select>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Batch</label>
                                <select class="custom-select2 form-control" name="Batch" id="Batch">
                                </select>
                            </div>
                        </div>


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
                        <div class="row justify-content-end" style="margin-top: 35px;">
                            <div class="col-auto">
                                <button type="button" class="btn btn-outline-success btn-sm submit"
                                    id="BatchWise_View_Fess_Dates">View</button>
                            </div>
                        </div>

                    </div>
                </div>
            </form>


            <div class="container-fluid py-4" id="Student_List_Container">
                <!-- TOP ACTION ROW -->
                <div class="d-flex justify-content-end align-items-center mb-2">
                    <button id="BatchWise_downloadExcel" class="btn btn-success btn-sm" disabled>
                        Download Excel
                    </button>

                </div>


                <div class="table-responsive">
                    <table class="table hover multiple-select-row nowrap" id="Student_List_Table">
                        <thead>
                            <tr>
                                <th class="table-plus datatable-nosort">S.NO</th>
                                <th>Roll No</th>
                                <th>Student ID</th>
                                <th>Student Name</th>
                                <th>Batch</th>
                                <th>Department</th>
                                <th>Course</th>
                                <th>Semester</th>
                                <th>Payment Mode</th>
                                <th>Payment Date</th>
                                <th>Paid Amount</th>
                                <th>Status</th>
                                <th class="datatable-nosort text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                        <tfoot>
                            <tr style="font-weight:bold;background:#f2f2f2;">
                                <th colspan="10" class="text-right">Grand Total</th>
                                <th id="Total_Amount" class="text-right">0.00</th>
                                <th></th>
                                <th></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>

            </div>

        </div>


        <script
            src="<?= base_url('assets/Script/Fees_Management.js?v=' . filemtime(FCPATH . 'assets/Script/Fees_Management.js')) ?>"></script>
        <script
            src="<?= base_url('assets/Script/Reports.js?v=' . filemtime(FCPATH . 'assets/Script/Reports.js')) ?>"></script>