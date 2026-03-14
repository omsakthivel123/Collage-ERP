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

    #Staff_Table thead th {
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

    #Staff_Table {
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


    #Staff_Table th,
    #Staff_Table td {
        white-space: nowrap !important;
        vertical-align: middle;
    }


    #Staff_Table td:nth-child(6) {
        white-space: nowrap !important;
    }


    #Staff_Table td {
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
                <h6 id="HeaderName" class="mb-0" style="color: white"> Staff Details Export </h6>

                <div style="position:absolute; right:5px; top:50%; transform:translateY(-50%);">

                    <button type="button" class="btn btn-sm text-white" onclick="downloadStaffPhotos()"
                        style=" border:none; margin-right:2px;">
                        <i class="fa fa-camera"></i>
                    </button>

                    <!-- <button type="button" class="btn btn-sm text-white" onclick="openIDCard()" style=" border:none;">
                        <i class="fa fa-id-card"></i>
                    </button> -->

                </div>

            </div>

            <form>
                <div class="container-fluid py-2">
                    <div class="row align-items-end">

                        <!-- Status Dropdown -->
                        <div class="col-md-2">
                            <div class="form-group">
                                <label>Status</label>
                                <select class="custom-select2 form-control" name="All" id="All">
                                    <option value="All" selected>All</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-1">
                            <div class="form-group">
                                <button type="button" id="View_Staff" class="btn btn-success btn-sm w-100">
                                    View
                                </button>
                            </div>
                        </div>

                    </div>
            </form>


            <div class="px-0 py-4" id="Student_List_Container">

                <div class="d-flex justify-content-end align-items-center mb-2">
                    <button type="button" id="Staff_Details_downloadExcel" class="btn btn-success btn-sm" disabled>
                        Download Excel
                    </button>
                </div>

                <div class="print-no-break" id="Student_Mark_Entry_Table_Container" style="overflow-x:auto;">

                    <table class="table table-striped table-bordered" id="Staff_Table"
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

        <script>

            function downloadStaffPhotos() {

                $.ajax({
                    url: baseurl + "Reports/Download_Staff_Photos",
                    type: "POST",
                    xhrFields: {
                        responseType: 'blob'
                    },
                    success: function (data) {

                        let blob = new Blob([data], { type: "application/zip" });
                        let link = document.createElement('a');
                        link.href = window.URL.createObjectURL(blob);
                        link.download = "Staff_Photos.zip";
                        document.body.appendChild(link);
                        link.click();
                        document.body.removeChild(link);
                    },
                    error: function () {
                        alert("Download failed");
                    }
                });
            }

        </script>
        <script>
            function openIDCard() {

                let Department = $("#Department").val();
                let Course_Type = $("#Course_Type").val();
                let Batch = $("#Batch").val();
                let Course = $("#Course").val();
                let Section = $("#Section").val();

                if (!Department || !Course_Type || !Batch || !Course || !Section) {
                    alert("Select all filters first");
                    return;
                }

                $.ajax({
                    url: baseurl + "Admin/Student_ID_Card_Excel",
                    type: "GET",
                    data: { Department, Course_Type, Batch, Course, Section },
                    xhrFields: {
                        responseType: 'blob'
                    },
                    success: function (data) {

                        let blob = new Blob([data], { type: "application/vnd.ms-excel" });
                        let link = document.createElement('a');
                        link.href = window.URL.createObjectURL(blob);
                        link.download = "Student_ID_Card_Report_" + Batch + ".xls";
                        document.body.appendChild(link);
                        link.click();
                        document.body.removeChild(link);
                    },
                    error: function () {
                        alert("Download failed");
                    }
                });
            }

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