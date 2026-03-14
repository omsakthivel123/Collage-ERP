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
</style>

<div class="main-container">
    <div class="pd-ltr-20">

        <input type="hidden" id="Page_Name" value="Assign_Class_Incharge_Page">

        <div class="card-box mb-30">
            <div class="card-header bg-primary text-center py-2">
                <h6 class="mb-0" style="color: white">Assign Class Incharge</h6>
            </div>

            <form method="POST" action="<?php echo base_url('Approve/Save_Assign_Incharge'); ?>">

                <div class="container-fluid py-2">
                    <div class="row">

                        <div class="col-md-2">
                            <div class="form-group">
                                <label>Department</label>
                                <select class="custom-select2 form-control" name="Department" id="Department">
                                </select>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Faculty Name</label>
                                <select class="custom-select2 form-control" name="Faculty_ID" id="Faculty_ID">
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

                        <div class="col-md-2" style="margin-top: 36px;">
                            <button type="submit" class="btn btn-secondary btn-sm">Save</button>
                        </div>

                    </div>
                </div>

            </form>

            <?php if (!empty($Class_Incharge_Details)) : ?>

                <div class="container-fluid py-4" id="Student_List_Container">
                    <div class="table-responsive">
                        <table class="table hover multiple-select-row nowrap" id="Student_List_Table">
                            <thead>
                                <tr>
                                    <th>S.NO</th>
                                    <th>Faculty Name</th>
                                    <th>Course Type</th>
                                    <th>Course</th>
                                    <th>Batch</th>
                                    <th>Section</th>
                                    <th>Action</th>
                                </tr>
                            </thead>

                            <tbody>
                                <?php
                                $I = 1;

                                // Convert single object to array for easy looping
                                $DataList = is_array($Class_Incharge_Details)
                                    ? $Class_Incharge_Details
                                    : [$Class_Incharge_Details];

                                foreach ($DataList as $Detail):
                                ?>
                                    <tr>
                                        <td><?= $I ?></td>
                                        <td><?= $Detail->Faculty_Name ?></td>
                                        <td><?= $Detail->Course_Type ?></td>
                                        <td><?= $Detail->Course ?></td>
                                        <td><?= $Detail->Batch ?></td>
                                        <td><?= $Detail->Section ?></td>
                                        <td>

                                            <!-- Info -->
                                            <a href="javascript:void(0);"
                                                data-toggle="popover"
                                                data-html="true"
                                                data-trigger="click"
                                                data-template='<div class="popover custom-popover" role="tooltip">
                                                     <div class="arrow"></div>
                                                     <h3 class="popover-header"></h3>
                                                     <div class="popover-body"></div>
                                                   </div>'
                                                data-content="
                                        <strong>Created By:</strong> <?= $Detail->CreatedBy ?><br>
                                        <strong>Created Time:</strong> <?= $Detail->CreatedTime ?><br>
                                        <strong>Updated By:</strong> <?= $Detail->UpdatedBy ?><br>
                                        <strong>Updated Time:</strong> <?= $Detail->UpdatedTime ?><br>"
                                                title="Information"
                                                style="color:#17a2b8; font-size:20px; margin-right:8px;">
                                                <i class="fa fa-info-circle"></i>
                                            </a>

                                            <!-- Edit -->
                                            <a href="" title="Edit"
                                                style="color:#ffc107; font-size:20px; margin-right:8px;">
                                                <i class="fa fa-edit"></i>
                                            </a>
                                            <a href="<?= base_url('Approve/Delete_Class_Incharge/'
                                                            . $Detail->Faculty_ID . '/'
                                                            . $Detail->Course_Type . '/'
                                                            . $Detail->Batch . '/'
                                                            . $Detail->Section) ?>"
                                                title="Delete"
                                                onclick="return confirm('Are you sure you want to delete this record?');"
                                                style="color:#dc3545; font-size:20px;">
                                                <i class="fa fa-trash"></i>
                                            </a>




                                        </td>
                                    </tr>
                                <?php
                                    $I++;
                                endforeach;
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>

            <?php endif; ?>


        </div>
        <script src="<?= base_url('assets/Script/Approve.js?v=' . filemtime(FCPATH . 'assets/Script/Approve.js')) ?>"></script>






        <!-- Initialize select2 and popovers -->
        <script>
            $(document).ready(function() {
                $('.custom-select2').select2();

                $('[data-toggle="popover"]').popover();

                // Optional: close popovers when clicking outside
                $(document).on('click', function(e) {
                    $('[data-toggle="popover"]').each(function() {
                        if (!$(this).is(e.target) && $(this).has(e.target).length === 0 && $('.popover').has(e.target).length === 0) {
                            $(this).popover('hide');
                        }
                    });
                });
            });
        </script>
        <!-- <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script> -->

        <?php if ($this->session->flashdata('success')) { ?>
            <script>
                swal({
                    icon: 'success',
                    title: 'Success',
                    text: '<?= $this->session->flashdata('success') ?>',
                    timer: 2000,
                    showConfirmButton: false
                });
            </script>
        <?php } ?>

        <?php if ($this->session->flashdata('error')) { ?>
            <script>
                swal({
                    icon: 'error',
                    title: 'Duplicate Entry',
                    text: '<?= $this->session->flashdata('error') ?>'
                });
            </script>
        <?php } ?>
        <script>
            $("form").on("submit", function(e) {

                let emptyFields = [];

                if (!$("#Department").val()) emptyFields.push("Department");
                if (!$("#Faculty_ID").val()) emptyFields.push("Faculty Name");
                if (!$("#Course_Type").val()) emptyFields.push("Course Type");
                if (!$("#Batch").val()) emptyFields.push("Batch");
                if (!$("#Course").val()) emptyFields.push("Course");
                if (!$("#Section").val()) emptyFields.push("Section");

                if (emptyFields.length > 0) {

                    e.preventDefault();

                    swal({
                        title: "⚠ Missing Fields",
                        text: "Please fill:\n\n" + emptyFields.join("\n"),
                        icon: "warning",
                        button: "OK"
                    });

                    return false;
                }
            });
        </script>