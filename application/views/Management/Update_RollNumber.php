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

    td {
        color: #474747ff;
    }
</style>

<div class="main-container">
    <div class="pd-ltr-20">


        <div class="card-box mb-30">
            <div class="card-header bg-primary text-center py-2">
                <h6 class="mb-0 text-white">Student Update RollNo</h6>
            </div>

            <div class="container-fluid py-2">
                <div class="row">
                    <input type="hidden" id="Page_Name" value="Student_Attendance_Entry">
                    <!-- ✅ Department (MANDATORY NOW) -->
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
                     <div class="col-md-1" style="margin-top: 35px;">
                        <button type="button"
                            class="btn btn-success btn-sm px-4"
                            id="Student_List_View_Btns">
                            View
                        </button>
                    </div>


                </div>
            </div>



            <div class="container-fluid py-4" id="Student_List_Container">
                <div class="table-responsive">
                    <table class="table hover multiple-select-row nowrap" id="Student_List_Table">
                        <thead>
                            <tr>
                                <th class="table-plus datatable-nosort">S.NO</th>
                                <th>Roll No</th>
                                <th>Exam Register Number</th>
                                <th>Name</th>
                                <th>DOB</th>
                                <th>Batch</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>

                </div>
            </div>

        </div>


        <script src="<?= base_url('assets/Script/Class_Incharge.js?v=' . filemtime(FCPATH . 'assets/Script/Class_Incharge.js')) ?>"></script>
        <script src="<?= base_url('assets/Script/Management.js?v=' . filemtime(FCPATH . 'assets/Script/Management.js')) ?>"></script>

        <script>
            $(document).ready(function() {
                $('.custom-select2').select2();
                $('[data-toggle="popover"]').popover();

                $(document).on('click', function(e) {
                    $('[data-toggle="popover"]').each(function() {
                        if (!$(this).is(e.target) && $(this).has(e.target).length === 0 && $('.popover').has(e.target).length === 0) {
                            $(this).popover('hide');
                        }
                    });
                });
            });

            function showToastList(messages) {
                let audio = new Audio('<?php echo base_url("assets/Sounds/Errors/Missing_Feilds.mp3") ?>');
                audio.play();
                let box = document.getElementById("toastBox");
                let html = "<strong>Please fill the following fields:</strong><ul>";
                messages.forEach(msg => html += "<li>" + msg + "</li>");
                html += "</ul>";
                box.innerHTML = html;
                box.style.display = "block";
                box.style.right = "20px";
                setTimeout(() => {
                    box.style.right = "-350px";
                }, 4000);
            }
        </script>