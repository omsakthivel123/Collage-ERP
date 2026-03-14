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

    .nowrap {
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    #Balance_Fees_downloadExcel {
        min-width: 130px;
    }

    #Scholarship_Table thead th {
        font-weight: 600;
        text-align: left;
    }

    .dataTables_wrapper .dataTables_filter input {
        margin-left: 5px;
    }

    .dataTables_wrapper {
        width: 100%;
    }

    .dataTables_wrapper .row {
        margin-left: 0;
        margin-right: 0;
    }

    #Scholarship_Table {
        width: 100% !important;
    }

    .info-icon-btn {
        width: 24px;
        height: 24px;
        border-radius: 50%;
        background-color: #17a2b8;
        border: none;
        color: #fff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        font-size: 11px;
        padding: 0;
    }


    .info-icon-btn:hover {
        background-color: #138496;
    }


    #Scholarship_Table th,
    #Scholarship_Table td {
        white-space: nowrap !important;
        vertical-align: middle;
    }


    #Scholarship_Table td:nth-child(6) {
        white-space: nowrap !important;
    }


    #Scholarship_Table td {
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .dataTables_wrapper {
        padding-left: 0 !important;
        padding-right: 0 !important;
    }

    .dataTables_scrollBody {
        border-bottom: none !important;
    }

    .dataTables_scrollHead {
        border-top: none !important;
    }


</style>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<div class="main-container">
    <div class="pd-ltr-20">

        <input type="hidden" id="Page_Name" value="Student_Fees_List_Page">

        <div class="card-box mb-30">
            <div class="card-header bg-primary text-center py-2 position-relative">
                <h6 id="HeaderName" class="mb-0" style="color: white"> Student Scholarship Report </h6>

            </div>

            <form>
                <div class="container-fluid py-2">
                    <div class="row">

                        <div class="col-md-2">
                            <div class="form-group">
                                <label>Department</label>
                                <select class="custom-select2 form-control" name="Department" id="Department">
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2">
                            <div class="form-group">
                                <label>Course Type</label>
                                <select class="custom-select2 form-control" name="Course_Type" id="Course_Type">
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2">
                            <div class="form-group">
                                <label>Batch</label>
                                <select class="custom-select2 form-control" name="Batch" id="Batch">
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2">
                            <div class="form-group">
                                <label>Government Scholarship</label>
                                <select class="custom-select2 form-control" name="Government_Scholarship"
                                    id="Government_Scholarship">
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2">
                            <div class="form-group">
                                <label>Charity Scholarship</label>
                                <select class="custom-select2 form-control" name="Charity_Scholarship"
                                    id="Charity_Scholarship">
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2">
                            <div class="form-group">
                                <label>Management Scholarship</label>
                                <select class="custom-select2 form-control" name="Management_Scholarship"
                                    id="Management_Scholarship">
                                </select>
                            </div>
                        </div>

                        
                            <div class="col-6 col-md d-flex align-items-end justify-content-start justify-content-md-end">
                                <button type="button" id="View_Scholarship_List"
                                    class="btn btn-success btn-sm">View</button>
                            </div>
                       
                    </div>
            </form>


            <div class="px-0 py-4" id="Student_List_Container">

                <div class="d-flex justify-content-end align-items-center mb-2">
                    <button type="button" id="Scholarship_downloadExcel" class="btn btn-success btn-sm" disabled>
                        Download Excel
                    </button>
                </div>

                <div class="print-no-break" id="Student_Mark_Entry_Table_Container" style="overflow-x:auto;">

                    <table class="table table-striped table-bordered" id="Scholarship_Table"
                        style="width:100%; font-size:12px;">

                        <thead>
                            <tr>
                                <th>Slno</th>
                                <th>Roll Number</th>
                                <th>Student ID</th>
                                <th>Name</th>
                                <th>Department</th>
                                <th>Course</th>
                                <th>Government Scholarship</th>
                                <th>Management Scholarship</th>
                                <th>Charity Scholarship</th>
                                <th>Charity Amount</th>
                            </tr>
                        </thead>

                        <tbody></tbody>
                    </table>

                </div>
            </div>
        </div>
        <script
            src="<?= base_url('assets/Script/Fees_Management.js?v=' . filemtime(FCPATH . 'assets/Script/Fees_Management.js')) ?>"></script>
        <script
            src="<?= base_url('assets/Script/Reports.js?v=' . filemtime(FCPATH . 'assets/Script/Reports.js')) ?>"></script>
        <script>
            document.getElementById("Get_Student_Mark_Analysis_btn").addEventListener("click", function () {
                document.getElementById("Student_Mark_Entry_Table_Container").style.display = "block";
            });
            document.getElementById("Download_PDF_Btn").addEventListener("click", function () {
                const container = document.getElementById("Student_Mark_Entry_Table_Container");
                if (container.style.display === "none") {
                    swal({
                        title: "⚠️ No Data",
                        text: "Please click 'View' to generate the report before printing",
                        type: "warning",
                        confirmButtonClass: "btn btn-danger",
                        buttonsStyling: false,
                        animation: true,
                        allowOutsideClick: false
                    });
                    return;
                }

            });
        </script>

        <?php if ($this->session->flashdata('swal')):
            $swal = $this->session->flashdata('swal'); ?>
            <script>
                swal({
                    title: "<?php echo $swal['title']; ?>",
                    text: "<?php echo $swal['message']; ?>",
                    type: "<?php echo $swal['type']; ?>",
                    confirmButtonClass: "btn btn-success",
                    buttonsStyling: false
                });
            </script>
        <?php endif; ?>
    </div>