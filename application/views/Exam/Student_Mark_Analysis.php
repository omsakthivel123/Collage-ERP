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

    @media print {
        @page {
            size: A4 horizontal;
            margin: 6mm;
        }

        body {
            zoom: 1.0;
        }

        html,
        body {
            margin: 0 !important;
            padding: 0 !important;
        }

        .main-container,
        .pd-ltr-20,
        .card-box,
        .container,
        .row,
        [class^="col-"] {
            margin: 0 !important;
            padding: 0 !important;
        }

        body * {
            visibility: hidden;
        }

        #Student_Mark_Entry_Table_Container,
        #Student_Mark_Entry_Table_Container * {
            visibility: visible;
        }

        #Student_Mark_Entry_Table_Container {
            position: absolute !important;
            top: 0 !important;
            left: 0 !important;
            width: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
        }

        table {
            width: 100% !important;
            border-collapse: collapse !important;
            table-layout: auto !important;
            font-size: 6px !important;
        }

        th,
        td {
            border: 0.4px solid #000 !important;
            padding: 1px !important;
            text-align: center;
            white-space: nowrap;
            line-height: 1.1 !important;
        }

        #Student_Mark_Entry_Table th:nth-child(3),
        #Student_Mark_Entry_Table td:nth-child(3) {
            white-space: normal !important;
            overflow: visible !important;
            text-overflow: clip !important;
            text-align: left !important;
            min-width: 150px !important;
        }

        thead {
            display: table-header-group;
        }

        tr {
            page-break-inside: avoid !important;
        }

        .table-responsive {
            overflow: visible !important;
        }

        button,
        input,
        select,
        label {
            visibility: hidden !important;
        }

        #Print_Header,
        #Print_Header * {
            visibility: visible !important;
        }
    }
</style>
<div class="main-container">
    <div class="pd-ltr-20">
        <div class="card-box mb-30 position-relative">
            <div class="card-header bg-primary text-center py-2 position-relative">
                <h6 id="HeaderName" class="mb-0" style="color: white"> Student Mark Analysis </h6> <button
                    type="button" class="btn position-absolute" onclick="openPrintTab()"
                    style=" right: 10px; top: 50%; transform: translateY(-50%); background: rgba(255,255,255,0.2); border: none; padding: 4px 8px; color: #fff;">
                    <i class="fa fa-download"></i></button>
            </div>
            <!-- <form> <input type="hidden" name="Department" id="Department" value="<?php echo $Department; ?>"> -->
            <div class="container-fluid py-2">
                <div class="row">
                    <input type="hidden" id="Page_Name" value="Student_Mark_Entry">
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>Department</label>
                            <select class="custom-select2 form-control" id="Department">
                                <option value="">Select Department</option>
                                <?php foreach ($Departments as $dept): ?>
                                    <option value="<?= $dept ?>">
                                        <?= $dept ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <!-- ✅ Course Type -->
                    <div class="col-md-2">
                        <div class="form-group">
                            <label>Course Type</label>
                            <select class="custom-select2 form-control" id="Course_Type">
                                <option value="">Select Course Type</option>
                            </select>
                        </div>
                    </div>

                    <!-- ✅ Batch -->
                    <div class="col-md-2">
                        <div class="form-group">
                            <label>Batch</label>
                            <select class="custom-select2 form-control" id="Batch">
                                <option value="">Select Batch</option>
                            </select>
                        </div>
                    </div>

                    <!-- ✅ Course -->
                    <div class="col-md-2">
                        <div class="form-group">
                            <label>Course</label>
                            <select class="custom-select2 form-control" id="Course">
                                <option value="">Select Course</option>
                            </select>
                        </div>
                    </div>

                    <!-- ✅ Section -->
                    <div class="col-md-2">
                        <div class="form-group">
                            <label>Section</label>
                            <select class="custom-select2 form-control" id="Section">
                                <option value="">Select Section</option>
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
            <div class="container-fluid py-4" id="Student_Mark_Entry_Table_Container" style="display:none;">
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


            <div id="toastBox"
                style="display:none; position:fixed; top:20px; right:20px; padding:14px 20px; background:#ffffff; color:#c0392b; border:1px solid #c0392b; border-radius:6px; box-shadow:0 4px 12px rgba(0,0,0,0.15); z-index:9999; font-weight:600;">
            </div>
            <script src="<?= base_url('assets/Script/Add_Course_Instructor.js?v=' . filemtime(FCPATH . 'assets/Script/Add_Course_Instructor.js')) ?>"></script>

            <script>
                document.getElementById("Get_Student_Mark_Analysis_btn").addEventListener("click", function() {
                    document.getElementById("Student_Mark_Entry_Table_Container").style.display = "block";
                });
                document.getElementById("Download_PDF_Btn").addEventListener("click", function() {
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
                    let Exam_Type = $("#Exam_Type").val(); // ⭐⭐⭐ ADD THIS

                    if (!Department || !Course_Type || !Batch || !Course || !Semester || !Section || !Exam_Type) {

                        swal({
                            icon: "warning",
                            title: "Missing Fields",
                            text: "Please select all filters before printing"
                        });

                        return;
                    }

                    let form = $('<form>', {
                        action: baseurl + "Exam_Schedule/Student_Mark_Analysis_Print",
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
                    })); // ⭐⭐⭐ IMPORTANT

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