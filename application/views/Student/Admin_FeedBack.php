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
        overflow: hidden;
        text-overflow: ellipsis;
      
    }

   
    .left-fixed-btn {
        margin-left: -15px;
        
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
                <h6 class="mb-0" style="color: white">Student FeedBack List</h6>
            </div>

            <form>
                <div class="container py-2">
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
                        <div class="col-md-2">
                            <div class="form-group">
                                <label>Report Type</label>
                                <select class="custom-select2 form-control" id="View_Type">
                                    <option value="">Select Type</option>
                                    <option value="Overall">Overall</option>
                                    <option value="Subject">Subject</option>
                                    <option value="Staff">Staff</option>
                                </select>
                            </div>
                        </div>

                        <div class="row justify-content-end" style="margin-top: 35px;">
                            <div class="col-auto">
                                <button type="button" class="btn btn-success btn-sm submit"
                                    id="Subject_FeedBack">View</button>
                            </div>
                        </div>

                    </div>
                </div>
            </form>


            <div class="container py-4" id="Student_List_Container">

                <!-- TOP ACTION ROW -->
                <!-- <div class="d-flex justify-content-end align-items-center mb-2">
                    <button id="Student_Semester_Attendance_downloadExcel" class="btn btn-success btn-sm" disabled>
                        Download Excel
                    </button>
                </div> -->

                <div class="table-responsive">
                    <table class="table hover multiple-select-row nowrap" id="Student_Fees_List_Page">
                        <thead>
                            <tr>
                                <th>S.No</th>
                                <th id="Dynamic_Header">Question</th>
                                <th>85-100</th>
                                <th>70-84</th>
                                <th>55-69</th>
                                <th>30-54</th>
                                <th>0-29</th>
                                <th>Respondent</th>
                                <th>Total Students</th>
                            </tr>
                        </thead>
                        <tbody id="Feedback_Container"></tbody>
                    </table>
                </div>


            </div>


        </div>

        <script src="<?php echo base_url('assets/Script/Fees_Management.js'); ?>"></script>
        <script src="<?php echo base_url('assets/Script/Student.js'); ?>"></script>

        <script>
            document.addEventListener("DOMContentLoaded", function () {
                let today = new Date().toISOString().split('T')[0];
            });
        </script>