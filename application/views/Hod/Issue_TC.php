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

        <input type="hidden" id="Page_Name" value="Student_Mark_Entry_Page">

        <div class="card-box mb-30">
            <div class="card-header bg-primary text-center py-2">
                <h6 class="mb-0" style="color: white">Student TC Received Entry</h6>
            </div>

            <form>
                <input type="hidden" name="Department" id="Department" value="<?php echo $Department;  ?>">

                <div class="container-fluid py-2">
                    <div class="row">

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
                        <div class="col-md-1" style="margin-top: 36px;">
                            <div>
                                <button type="button" class="btn btn-secondary btn-sm" id="Issue_TC_View_Btn">View</button>
                            </div>
                        </div>
                    </div>
                </div>

            </form>


          	<div class="container-fluid py-4" id="Student_List_Container">
					<div class="table-responsive">
						<table class="table hover multiple-select-row nowrap" id="Students_List">
							<thead>
								<tr>
									<th class="table-plus datatable-nosort">S.NO</th>
                                    <th>Roll_No</th>
                                    <th>Name</th>
									<th>DOB</th>
									<th>Department</th>
									<th>Course</th>
									<th>Tc Resived Date </th>
									
								</tr>
							</thead>
							<tbody></tbody>
						</table>

					</div>
				</div>
        </div>



<script src="<?= base_url('assets/Script/Hod.js?v=' . filemtime(FCPATH.'assets/Script/Hod.js')) ?>"></script>
<script src="<?= base_url('assets/Script/Default.js?v=' . filemtime(FCPATH.'assets/Script/Default.js')) ?>"></script>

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

        