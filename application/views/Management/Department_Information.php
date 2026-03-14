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


strong{
    color : black;
}
</style>

<div class="main-container">
    <div class="pd-ltr-20">
        <div class="card-box mb-30">
            <div class="card-header bg-primary text-center py-2">
                <h6 class="mb-0 text-white">Department Information</h6>
            </div>

            <div class="container-fluid py-5">
                <form method="POST" action="<?php echo base_url('Management/Department_Information'); ?>" enctype="multipart/form-data">
                    <div class="form-row">
                        <div class="form-group col-md-5">
                            <label>Department Name *</label>
                            <input type="text" class="form-control" name="Department" required>
                        </div>
                        <div class="form-group col-md-4">
                            <label>Department Code *</label>
                            <input type="text" class="form-control" name="Department_Code" required>
                        </div>
                        <div class="text-center" style="margin-top: 34px;">
                            <button type="submit" class="btn btn-success px-4">Add Department</button>
                        </div>
                    </div>

                    <table class="table table-bordered mt-4">
                        <thead>
                            <tr>
                                <th>S.NO</th>
                                <th>Department</th>
                                <th>Department Code</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php
                            $I = 1;
                            foreach ($Department_Detatils as $Department_Detatil): ?>
                                <tr>
                                    <td><?php echo $I++; ?></td>
                                    <td><?php echo $Department_Detatil->Department; ?></td>
                                    <td><?php echo $Department_Detatil->Department_ID; ?></td>
                                    <td>
                                        <a href="javascript:void(0);"
                                           data-toggle="popover"
                                           data-html="true"
                                           data-trigger="click"
                                           data-template='<div class="popover custom-popover" role="tooltip"><div class="arrow"></div><h3 class="popover-header"></h3><div class="popover-body"></div></div>'
                                           data-content='
                                               <strong>Created By:</strong> <?php echo $Department_Detatil->CreatedBy; ?><br>
                                               <strong>Created Time:</strong> <?php echo $Department_Detatil->CreatedTime; ?><br>
                                               <strong>Updated By:</strong> <?php echo $Department_Detatil->UpdatedBy; ?><br>
                                               <strong>Updated Time:</strong> <?php echo $Department_Detatil->UpdatedTime; ?><br>'
                                           title="Information"
                                           style="color:#17a2b8; font-size:20px; margin-right:8px;">
                                            <i class="fa fa-info-circle"></i>
                                        </a>

                                        <a href="<?php echo base_url('Management/Edit_Department/'.$Department_Detatil->Department_ID); ?>"
                                           title="Edit"
                                           style="color:#ffc107; font-size:20px; margin-right:8px;">
                                            <i class="fa fa-edit"></i>
                                        </a>

                                        <a href="<?php echo base_url('Management/Delete_Department/'.$Department_Detatil->Department_ID); ?>"
                                           title="Delete"
                                           style="color:#dc3545; font-size:20px;"
                                           onclick="return confirm('Are you sure you want to delete this department?');">
                                            <i class="fa fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </form>
            </div>

<script src="<?= base_url('assets/Script/Master.js?v=' . filemtime(FCPATH.'assets/Script/Master.js')) ?>"></script>
<script src="<?= base_url('assets/Script/IT.js?v=' . filemtime(FCPATH.'assets/Script/IT.js')) ?>"></script>
<script src="<?= base_url('assets/Script/Default.js?v=' . filemtime(FCPATH.'assets/Script/Default.js')) ?>"></script>


        <?php if ($this->session->flashdata('msg_type')): ?>
            <script>
                swal({
                    icon: '<?php echo $this->session->flashdata('msg_type'); ?>',
                    title: '<?php echo $this->session->flashdata('msg_text'); ?>',
                    button: 'OK'
                });
            </script>
        <?php endif; ?>
    </div>



<script>
$(document).ready(function () {
    $('[data-toggle="popover"]').popover({
        container: 'body'
    });
    
    // Close other popovers when opening a new one
    $('[data-toggle="popover"]').on('click', function () {
        $('[data-toggle="popover"]').not(this).popover('hide');
    });
});
</script>
