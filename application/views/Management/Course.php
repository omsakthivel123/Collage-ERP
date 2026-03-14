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
                <h6 class="mb-0 text-white">Add Course Details</h6>
            </div>

            <div class="container-fluid py-2">
                <div class="row">
                    <input type="hidden" id="Page_Name" value="Course_Add_Page">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Course Name In Short Description </label>
                            <input type="text" class=" form-control" id="Course_Code" placeholder="B.SC (CS)" required>

                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Course Name In Brief Description </label>
                            <input type="text" class=" form-control" id="Course" placeholder="Bachelor of Science (Computer Science)" required>

                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group">
                            <label>Duration of Course</label>
                            <select class="custom-select2 form-control" id="Duration_Year">
                                <option value="1 Year">1 Year</option>
                                <option value="2 Year">2 Year</option>
                                <option value="3 Year">3 Year</option>
                                <option value="4 Year">4 Year</option>
                                <option value="5 Year">5 Year</option>
                            </select>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group">
                            <label>Department</label>
                            <select class="custom-select2 form-control" id="Department">
                            </select>
                        </div>
                    </div>

                    <div class="col-md-2">
                        <div class="form-group">
                            <label>Course Type</label>
                            <select class="custom-select2 form-control" id="Course_Type">
                            </select>
                        </div>
                    </div>

                    <div class="col-md-3" style="margin-top: 35px;">
                        <button type="button" class="btn btn-success btn-sm" id="Add_Course">
                            Add Course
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
                                <th>Department Name</th>
                                <th>Course Name</th>
                                <th>Course Code</th>
                                <th>Course Type</th>
                                <th>Course Duration</th>
                                <th>Status</th>

                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php
                            $I = 1;

                            if (!empty($Admission_Student) && is_array($Admission_Student)) {
                                foreach ($Admission_Student as $Row) {

                                    $status_badge = ($Row->IsActive == 'Yes')
                                        ? 'badge-success'
                                        : 'badge-danger';

                                    $status_text = ($Row->IsActive == 'Yes')
                                        ? 'Active'
                                        : 'Inactive';
                            ?>
                                    <tr>

                                        <td><?= $I ?></td>

                                        <td><?= $Row->Department ?></td>

                                        <td><?= $Row->Course ?></td>

                                        <td><?= $Row->Course_Code ?></td>

                                        <td>
                                            <span class="badge badge-primary">
                                                <?= $Row->Course_Type ?>
                                            </span>
                                        </td>

                                        <td>
                                            <?= !empty($Row->Duration_Year) ? $Row->Duration_Year : '-' ?>
                                        </td>

                                        <td>
                                            <span class="badge <?= $status_badge ?>">
                                                <?= $status_text ?>
                                            </span>
                                        </td>

                                        <td>

                                            <a href="javascript:void(0);"
                                                data-toggle="popover"
                                                data-html="true"
                                                data-trigger="click"
                                                data-template='<div class="popover custom-popover" role="tooltip"><div class="arrow"></div><h3 class="popover-header"></h3><div class="popover-body"></div></div>'
                                                data-content='
                        <strong>Created By:</strong> <?= $Row->CreatedBy ?><br>
                        <strong>Created Time:</strong> <?= $Row->CreatedTime ?: "N/A" ?><br>
                        <strong>Updated By:</strong> <?= $Row->UpdatedBy ?: "N/A" ?><br>
                        <strong>Updated Time:</strong> <?= $Row->UpdatedTime ?: "N/A" ?><br>
                    '
                                                title="Information"
                                                style="color:#17a2b8; font-size:20px; margin-right:10px;">
                                                <i class="fa fa-info-circle"></i>
                                            </a>

                                            <?php if ($Row->IsActive == 'Yes') { ?>

                                                <i
                                                    class="fa fa-trash text-danger DeleteCourseBtn"
                                                    style="cursor:pointer; font-size:18px;"
                                                    data-dept="<?= $Row->Department ?>"
                                                    data-code="<?= $Row->Course_Code ?>"
                                                    data-type="<?= $Row->Course_Type ?>"
                                                    title="Delete Course"></i>

                                            <?php } ?>

                                        </td>

                                    </tr>
                                <?php
                                    $I++;
                                }
                            } else {
                                ?>
                                <tr>
                                    <td colspan="8" class="text-center text-danger">
                                        No Records Found
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>


                    </table>
                </div>
            </div>

        </div>


        <div id="toastBox"
            style="display:none; position:fixed; top:20px; right:20px; padding:14px 20px; 
                        background:#ffffff; color:#c0392b; border:1px solid #c0392b; border-radius:6px; 
                        box-shadow:0 4px 12px rgba(0,0,0,0.15); z-index:9999; font-weight:600; 
                        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;">
        </div>


        <script src="<?= base_url('assets/Script/Default.js?v=' . filemtime(FCPATH . 'assets/Script/Default.js')) ?>"></script>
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