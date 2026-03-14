<div class="main-container">
    <div class="pd-ltr-20">

        <div class="card-box mb-30">
            <div class="card-header bg-primary text-center py-2" style="color: white;">
                <h6 class="mb-0" style="color: white">College Information</h6>
            </div>

            <div class="container-fluid py-5">

                <form method="POST" action="<?php echo base_url('Management/College_information') ?>" enctype="multipart/form-data">

                    <!-- ========================================================= -->
                    <!-- COLLEGE / INSTITUTION INFORMATION -->
                    <!-- ========================================================= -->
                    <div class="form-row">

                        <div class="form-group col-md-5">
                            <label>Institution Name *</label>
                            <input type="text" class="form-control" name="InstitutionName" value="<?php echo $College_Information->InstitutionName; ?>">
                        </div>

                        <div class="form-group col-md-4">
                            <label>Address 1 *</label>
                            <input type="text" class="form-control" name="Address1" value="<?php echo $College_Information->Address1; ?>">
                        </div>

                        <div class="form-group col-md-3">
                            <label>Address 2</label>
                            <input type="text" class="form-control" name="Address2" value="<?php echo $College_Information->Address2; ?>">
                        </div>

                        <div class="form-group col-md-3">
                            <label>Postal Code *</label>
                            <input type="text" class="form-control" name="PostalCode" value="<?php echo $College_Information->PostalCode; ?>">
                        </div>

                        <div class="form-group col-md-3">
                            <label>Post Office Name *</label>
                            <input type="text" class="form-control" name="PostOfficeName" value="<?php echo $College_Information->PostOfficeName; ?>">
                        </div>

                        <div class="form-group col-md-3">
                            <label>District *</label>
                            <input type="text" class="form-control" name="District" value="<?php echo $College_Information->District; ?>">
                        </div>

                        <div class="form-group col-md-3">
                            <label>State *</label>
                            <input type="text" class="form-control" name="State" value="<?php echo $College_Information->State; ?>">
                        </div>

                        <div class="form-group col-md-4">
                            <label>Email Id *</label>
                            <input type="email" class="form-control" name="EmailId" value="<?php echo $College_Information->EmailId; ?>">
                        </div>

                        <div class="form-group col-md-4">
                            <label>Mobile No *</label>
                            <input type="text" class="form-control" name="MobileNo" value="<?php echo $College_Information->MobileNo; ?>">
                        </div>

                        <div class="form-group col-md-4">
                            <label>Alternate Mobile No</label>
                            <input type="text" class="form-control" name="AlternateMobileNo" value="<?php echo $College_Information->AlternateMobileNo; ?>">
                        </div>

                        <div class="form-group col-md-4">
                            <label>Landline</label>
                            <input type="text" class="form-control" name="Landline" value="<?php echo $College_Information->Landline; ?>">
                        </div>

                        <div class="form-group col-md-4">
                            <label>Website</label>
                            <input type="text" class="form-control" name="Website" value="<?php echo $College_Information->Website; ?>">
                        </div>

                        <div class="form-group col-md-4">
                            <label>Institution Type</label>
                            <input type="text" class="form-control" name="InstitutionType" value="<?php echo $College_Information->InstitutionType; ?>">
                        </div>

                        <div class="form-group col-md-3">
                            <label>Staff-ID Prefix</label>
                            <input type="text" class="form-control" name="StaffIDPrefix" value="<?php echo $College_Information->StaffIDPrefix; ?>">
                        </div>
                        <div class="form-group col-md-3">
                            <label>Created By</label>
                            <input type="text" class="form-control" name="CreatedBy" value="<?php echo $College_Information->UpdatedBy; ?>">
                        </div>
                        <div class="form-group col-md-3">
                            <label>Created Time</label>
                            <input type="text" class="form-control" name="CreatedTime" value="<?php echo $College_Information->UpdatedAt; ?>">
                        </div>
                        <div class="form-group col-md-3">
                            <label>Updated By</label>
                            <input type="text" class="form-control" name="UpdatedBy" value="<?php echo $College_Information->UpdatedBy; ?>">
                        </div>
                        <div class="form-group col-md-3">
                            <label>Updated Time</label>
                            <input type="text" class="form-control" name="UpdatedTime" value="<?php echo $College_Information->UpdatedAt; ?>">
                        </div>

                    </div>

                    <hr>

                    <!-- SUBMIT BUTTON -->
                    <div class="mt-4 text-center p-3">
                        <button type="submit" class="btn btn-success px-4">Update</button>
                    </div>

                </form>

            </div>
        </div>

<script src="<?= base_url('assets/Script/Master.js?v=' . filemtime(FCPATH.'assets/Script/Master.js')) ?>"></script>
<script src="<?= base_url('assets/Script/IT.js?v=' . filemtime(FCPATH.'assets/Script/IT.js')) ?>"></script>
<script src="<?= base_url('assets/Script/Default.js?v=' . filemtime(FCPATH.'assets/Script/Default.js')) ?>"></script>


        <?php if ($this->session->flashdata('msg_type')): ?>
            <script>
                swal({
                    type: '<?php echo $this->session->flashdata('msg_type'); ?>',
                    title: '<?php echo $this->session->flashdata('msg_text'); ?>',
                    confirmButtonText: 'OK'
                });
            </script>
        <?php endif; ?>


