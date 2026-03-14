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

    #FeesType_Balance_Fees_downloadExcel {
        min-width: 130px;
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

    #FeesType_BalanceFees_Student_List_Table tfoot {
        display: none;
    }
    
</style>

<div class="main-container">
    <div class="pd-ltr-20">

        <input type="hidden" id="Page_Name" value="Student_Fees_List_Page">

        <div class="card-box mb-30">


            <div class="card-header bg-primary text-center py-2">
                <h6 class="mb-0" style="color: white">Student Fees Balance By Fees Type List</h6>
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
                                <label>Course</label>
                                <select class="custom-select2 form-control" name="Course" id="Course">
                                </select>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Section</label>
                                <select class="custom-select2 form-control" name="Section" id="Section">
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Semester</label>
                                <select class="custom-select2 form-control" name="Semester" id="Semester">
                                </select>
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
                                    id="FeesType_Balance_View_Fess_Datas">View</button>
                            </div>
                        </div>

                    </div>
                </div>
            </form>


            <div class="container-fluid py-4" id="Student_List_Container">

                <!-- TOP ACTION ROW -->
                <div class="d-flex justify-content-end align-items-center mb-2">
                    <button id="FeesType_Balance_Fees_downloadExcel" class="btn btn-success btn-sm" disabled>
                        Download Excel
                    </button>
                </div>

                <div class="table-responsive">
                    <table class="table hover multiple-select-row nowrap" id="FeesType_BalanceFees_Student_List_Table">
                        <thead>
                            <tr>
                                <th>S.No</th>
                                <th>Roll No</th>
                                <th>Student ID</th>
                                <th>Student Name</th>
                                <th>Department</th>
                                <th>Course</th>
                                <th>Semester</th>
                                <th>Fees Type</th>
                                <th>Fees Amount</th>
                                <th>Concession Amount</th>
                                <th>Paid Amount</th>
                                <th>Pending Amount</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                        <tfoot>
                            <tr style="font-weight:bold;background:#f5f5f5;">
                                <th colspan="8" style="text-align:right;">Grand Total</th>
                                <th id="totalFees" style="text-align:right;"></th>
                                <th id="totalConcession" style="text-align:right;"></th>
                                <th id="totalPaid" style="text-align:right;"></th>
                                <th id="totalPending" style="text-align:right;"></th>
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