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
            <div class="card-header bg-primary text-center py-2 position-relative">

                <h6 id="HeaderName" class="mb-0 text-white">
                    Student Export Details
                </h6>

                <!-- Right Side Icons -->
                <div style="position:absolute; right:5px; top:50%; transform:translateY(-50%);">

                    <button type="button" class="btn btn-sm text-white" onclick="openCamera()"
                        style=" border:none; margin-right:2px;">
                        <i class="fa fa-camera"></i>
                    </button>

                    <button type="button" class="btn btn-sm text-white" onclick="openIDCard()" style=" border:none;">
                        <i class="fa fa-id-card"></i>
                    </button>

                </div>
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
                        <div class="col-md-1" style="margin-top: 36px;"> <button type="button"
                                class="btn btn-success btn-sm" id="Student_List_View_Btn">View</button> </div>

                    </div>
                </div>
            </form>


            <div class="container py-4" id="Student_List_Container">

                <div class="d-flex justify-content-end align-items-center mb-2">
                    <button id="Student_List_downloadExcel" class="btn btn-success btn-sm" disabled>
                        Download Excel
                    </button>
                </div>

                <div class="table-responsive">
                    <table class="table hover multiple-select-row nowrap" id="Export_Student_List_Table">
                        <thead>
                            <tr>
                                <th>S.No</th>
                                <th>Roll No</th>
                                <th>Student ID</th>
                                <th>Student Name</th>
                                <th>Department</th>
                                <th>Course</th>
                                <th>DOB</th>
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
            src="<?= base_url('assets/Script/Admin.js?v=' . filemtime(FCPATH . 'assets/Script/Admin.js')) ?>"></script>

        <script>
            function openCamera() {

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
                    url: baseurl + "Admin/Download_Student_Photos",
                    type: "POST",
                    data: { Department, Course_Type, Batch, Course, Section },
                    xhrFields: {
                        responseType: 'blob'
                    },
                    success: function (data) {

                        let blob = new Blob([data], { type: "application/zip" });
                        let link = document.createElement('a');
                        link.href = window.URL.createObjectURL(blob);
                        link.download = "Student_Photos_" + Batch + ".zip";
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

                let url =
                    baseurl +
                    "Admin/Student_ID_Card_Excel" +
                    "?Department=" +
                    encodeURIComponent(Department) +
                    "&Course_Type=" +
                    encodeURIComponent(Course_Type) +
                    "&Batch=" +
                    encodeURIComponent(Batch) +
                    "&Course=" +
                    encodeURIComponent(Course) +
                    "&Section=" +
                    encodeURIComponent(Section);

                window.location.href = url;
            }
        </script>

    </div>