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

    #View_Status_Table thead th {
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

    #View_Status_Table {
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


    #View_Status_Table th,
    #View_Status_Table td {
        white-space: nowrap !important;
        vertical-align: middle;
    }


    #View_Status_Table td:nth-child(6) {
        white-space: nowrap !important;
    }


    #View_Status_Table td {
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
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<div class="main-container">
    <div class="pd-ltr-20">

        <input type="hidden" id="Page_Name" value="Student_Fees_List_Page">

        <div class="card-box mb-30">
            <div class="card-header bg-primary text-center py-2 position-relative">
                <h6 id="HeaderName" class="mb-0" style="color: white"> Staff Status Report </h6>

            </div>

            <form>
                <div class="container-fluid py-2">
                    <div class="row align-items-end">

                        <!-- Status Dropdown -->
                        <div class="col-md-2">
                            <div class="form-group">
                                <label>Status</label>
                                <select class="custom-select2 form-control" name="Status" id="Status">
                                    <option value="Active" selected>Active</option>
                                    <option value="InActive">InActive</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-1">
                            <div class="form-group">
                                <button type="button" id="View_Status" class="btn btn-success btn-sm w-100">
                                    View
                                </button>
                            </div>
                        </div>

                    </div>
            </form>


            <div class="px-0 py-4" id="Student_List_Container">

                <!-- <div class="d-flex justify-content-end align-items-center mb-2">
                    <button type="button" id="View_Status_downloadExcel" class="btn btn-success btn-sm" disabled>
                        Download Excel
                    </button>
                </div> -->

                <div class="print-no-break" id="Student_Mark_Entry_Table_Container" style="overflow-x:auto;">

                    <table class="table table-striped table-bordered" id="View_Status_Table"
                        style="width:100%; font-size:12px;">

                        <thead>
                            <tr>
                                <th>Slno</th>
                                <th>Faculty ID</th>
                                <th>Name</th>
                                <th>Department</th>
                                <th>Designation</th>
                                <th>Mobile</th>
                                <th>Email</th>
                                <th>Status</th>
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