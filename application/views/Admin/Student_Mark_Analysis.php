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
                <h6 id="HeaderName" class="mb-0" style="color: white"> Student Mark Analysis </h6> <button type="button"
                    class="btn position-absolute" onclick="openPrintTab()"
                    style=" right: 10px; top: 50%; transform: translateY(-50%); background: rgba(255,255,255,0.2); border: none; padding: 4px 8px; color: #fff;">
                    <i class="fa fa-download"></i></button>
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
                                <label>Course</label>
                                <select class="custom-select2 form-control" name="Course" id="Course">
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2">
                            <div class="form-group">
                                <label>Section</label>
                                <select class="custom-select2 form-control" name="Section" id="Section">
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label>Semester</label>
                                <select class="custom-select2 form-control" name="Semester" id="Semester">
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2">
                            <div class="form-group">
                                <label>Exam Type</label>
                                <select class="custom-select2 form-control" name="Exam_Type" id="Exam_Type">
                                    <option value=""></option>
                                    <option value="Internal I">Internal I</option>
                                    <option value="Internal II">Internal II</option>
                                    <option value="Model">Model</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-1" style="margin-top: 36px;"> <button type="button"
                                class="btn btn-secondary btn-sm" id="Get_Student_Mark_Analysis_btn">View</button> </div>

                    </div>
                </div>
            </form>


            <div class="container-fluid py-4" id="Student_List_Container">
                <div class="container py-4" id="Student_Mark_Entry_Table_Container" style="display:none;">
                    <div class="table-responsive print-no-break">
                        <table class="table table-striped" id="Student_Mark_Entry_Table"
                            style="table-layout: fixed; width: 100%; font-size: 10px;">
                            <!-- <thead>
                            <tr>
                                <th style="width: 3%">S.NO</th>
                                <th style="width: 6%">Roll No</th>
                                <th style="width: 20%">Student Name</th>
                                <th style="width: 5%">Section</th>
                                <th style="width: 7%">Semester</th>
                                <th style="width: 8%">Exam Type</th>
                                <th style="width: 5%">Mark</th>
                                <th style="width: 10%">Attendance</th>
                                <th style="width: 5%">Action</th>
                            </tr>
                        </thead> -->
                            <tbody></tbody>
                        </table>
                    </div>
                </div>


            </div>


        </div>
        <script
            src="<?= base_url('assets/Script/Fees_Management.js?v=' . filemtime(FCPATH . 'assets/Script/Fees_Management.js')) ?>"></script>
        <script
            src="<?= base_url('assets/Script/Admin.js?v=' . filemtime(FCPATH . 'assets/Script/Admin.js')) ?>"></script>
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
            function openPrintTab() {

                let Department = $("#Department").val();
                let Course_Type = $("#Course_Type").val();
                let Batch = $("#Batch").val();
                let Course = $("#Course").val();
                let Semester = $("#Semester").val();
                let Section = $("#Section").val();
                let Exam_Type = $("#Exam_Type").val();

                if (!Department || !Course_Type || !Batch || !Course || !Semester || !Section || !Exam_Type) {

                    swal({
                        icon: "warning",
                        title: "Missing Fields",
                        text: "Please select all filters before printing"
                    });

                    return;
                }

                let form = $('<form>', {
                    action: baseurl + "Admin/Student_Mark_Analysis_Print",
                    method: "POST",
                    target: "_blank"
                });

                form.append($('<input>', {
                    name: 'Department',
                    value: Department
                }));
                form.append($('<input>', {
                    name: 'Course_Type',
                    value: Course_Type
                }));
                form.append($('<input>', {
                    name: 'Batch',
                    value: Batch
                }));
                form.append($('<input>', {
                    name: 'Course',
                    value: Course
                }));
                form.append($('<input>', {
                    name: 'Semester',
                    value: Semester
                }));
                form.append($('<input>', {
                    name: 'Section',
                    value: Section
                }));
                form.append($('<input>', {
                    name: 'Exam_Type',
                    value: Exam_Type
                }));

                $('body').append(form);
                form.submit();
                form.remove();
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