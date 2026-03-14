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

    #Student_Table thead th {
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

    #Student_Table {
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


    #Student_Table th,
    #Student_Table td {
        white-space: nowrap !important;
        vertical-align: middle;
    }


    #Student_Table td:nth-child(6) {
        white-space: nowrap !important;
    }


    #Student_Table td {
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
	
	    .custom-tooltip {
        position: absolute;
        background: #ffffff;
        color: #000000;
        padding: 10px 12px;
        border-radius: 6px;
        font-size: 12px;
        line-height: 1.6;
        z-index: 9999;
        min-width: 220px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
    }
</style>

<div class="main-container">
    <div class="pd-ltr-20">

        <input type="hidden" id="Page_Name" value="Student_Fees_List_Page">

        <div class="card-box mb-30">
            <div class="card-header bg-primary text-center py-2 position-relative">
                <h6 id="HeaderName" class="mb-0" style="color: white"> Student Status Report </h6>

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
                                <label>Status</label>
                                <select class="custom-select2 form-control" name="Status" id="Status">
                                    <option value="Active" selected>Active</option>
                                    <option value="InActive">InActive</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-1" style="margin-top: 36px;">  <button type="button"
                                    class="btn btn-success btn-sm"
                                    id="View_Student_List">
                                    View
                                </button> </div>

                      
                    </div>
            </form>


            <div class="px-0 py-4" id="Student_List_Container" style="max-width:100%;">

                <div class="d-flex justify-content-end align-items-center mb-2">
                    <button type="button" id="Student_Status_downloadExcel" class="btn btn-success btn-sm" disabled>
                        Download Excel
                    </button>
                </div>

                <div class="print-no-break" id="Student_Mark_Entry_Table_Container" style="overflow-x:auto;">

                    <table class="table table-striped table-bordered" id="Student_Table"
                        style="width:100%; font-size:12px;">

                        <thead>
                            <tr>
                                <th>Slno</th>
                                <th>Application No</th>
                                <th>Admission No</th>
                                <th>Roll No</th>
                                <th>Name</th>
                                <th>Course</th>
                                <th>Batch</th>
                                <th>Aadhar Card No</th>
                                <th>Mobile No</th>
                                <th>Email</th>
                                <th>Action</th>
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

        <script>
            $(document).on("mouseenter", ".student-info-btn", function () {

                let createdBy = $(this).data("createdby");
                let createdTime = $(this).data("createdtime");
                let updatedBy = $(this).data("updatedby");
                let updatedTime = $(this).data("updatedtime");

                let tooltipHtml = `
        <div class="custom-tooltip">
            <div><strong>Created By:</strong> ${createdBy}</div>
            <div><strong>Created Time:</strong> ${createdTime}</div>
            <div><strong>Updated By:</strong> ${updatedBy}</div>
            <div><strong>Updated Time:</strong> ${updatedTime}</div>
        </div>
    `;

                $("body").append(tooltipHtml);

                let offset = $(this).offset();

                $(".custom-tooltip").css({
                    top: offset.top - $(".custom-tooltip").outerHeight() - 8,
                    left: offset.left - 120
                });

            });

            $(document).on("mouseleave", ".student-info-btn", function () {
                $(".custom-tooltip").remove();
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