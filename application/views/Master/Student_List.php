	<div class="main-container">
		<div class="pd-ltr-20">
			<div class="card-header bg-primary text-center py-2">
				<h6 class="mb-0" style="color: white">Student Details</h6>
			</div>

			<input type="hidden" id="Page_Name" value="Student_List_Page">


			<div class="card-box mb-30">
				<!-- <h5 class="h5 pd-20" style="text-align:center;">Student Master List</h5> -->


				<div class="container-fluid py-2">
					<div class="row align-items-end">

						<div class="col-12 col-md-3">
							<div class="form-group mb-0">
								<label class="d-block">Department</label>
								<select class="custom-select2 form-control" id="Department"></select>
							</div>
						</div>

						<div class="col-12 col-md-2">
							<div class="form-group mb-0">
								<label class="d-block">Course Type</label>
								<select class="custom-select2 form-control" id="Course_Type"></select>
							</div>
						</div>

						<div class="col-12 col-md-2">
							<div class="form-group mb-0">
								<label class="d-block">Course</label>
								<select class="custom-select2 form-control" id="Course"></select>
							</div>
						</div>

						<div class="col-12 col-md-2">
							<div class="form-group mb-0">
								<label class="d-block">Batch</label>
								<select class="custom-select2 form-control" id="Batch"></select>
							</div>
						</div>

						<!-- Button stays in same row -->
						<div class="col-12 col-md-1 d-flex align-items-end mt-3 mt-md-0">
							<button class="btn btn-secondary btn-sm w-100" id="Student_List_View_Btn">View</button>
						</div>

					</div>
				</div>

				<?php if (!empty($Student_Details) && (is_array($Student_Details) || is_object($Student_Details))) : ?>
					<div class="container-fluid py-4" id="Student_List_Container">
						<div class="table-responsive">
							<table class="table hover multiple-select-row nowrap" id="Student_List_Table">
								<thead>
									<tr>
										<th class="table-plus datatable-nosort">S.NO</th>
										<th>Student Name</th>
										<th>Department</th>
										<th>Course</th>
										<th>DOB</th>
										<th>Roll No</th>
										<th>Action</th>
									</tr>
								</thead>
								<tbody>
									<?php $I = 1;
									foreach ($Student_Details as $Student_Detail): ?>
										<tr>
											<td><?= $I ?></td>
											<td><?= $Student_Detail->FirstName . " " . $Student_Detail->Last_Name ?></td>
											<td><?= $Student_Detail->Department ?></td>
											<td><?= $Student_Detail->Year . " - " . $Student_Detail->Course_Code . " - " . $Student_Detail->Section ?></td>
											<td><?= $Student_Detail->DOB ?></td>
											<td><?= $Student_Detail->Roll_No ?></td>
											<td><a href="<?= base_url('Master/Student_Profile/' . $Student_Detail->Admission_No); ?>" class="btn btn-info btn-sm">Edit</a></td>
										</tr>
									<?php $I++;
									endforeach; ?>
								</tbody>
							</table>

						</div>
					</div>

				<?php endif; ?>

			</div>

			<div class="modal fade" id="QuickAdmissionModal" tabindex="-1" role="dialog" aria-labelledby="QuickAdmissionLabel"
				aria-hidden="true">
				<div class="modal-dialog modal-lg modal-dialog-centered" role="document">
					<div class="modal-content shadow-lg border-0">

						<div class="modal-header bg-primary text-white">
							<h5 class="modal-title" id="QuickAdmissionLabel"><i class="icon-copy dw dw-add"></i> Quick Admission
							</h5>
							<button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
								<span>&times;</span>
							</button>
						</div>

						<div class="modal-body px-5 py-4">
							<form id="QuickAdmissionForm">
								<div class="row">

									<!-- Admission No -->
									<div class="form-group col-md-3">
										<label><b>Admission No</b></label>
										<input type="text" class="form-control" name="Student_ID" id="Student_ID"
											value="<?php echo $Admission_No ?>" readonly>
									</div>


									<!-- Student Name -->
									<div class="form-group col-md-3">
										<label><b>Student Name</b></label>
										<input type="text" class="form-control" name="FirstName" id="FirstName"
											placeholder="Enter Student Name">
									</div>

									<!-- Mobile -->
									<div class="form-group col-md-3">
										<label><b>Mobile No</b></label>
										<input type="text" class="form-control" name="Student_Mobile" id="Student_Mobile"
											placeholder="Enter Mobile No">
									</div>

									<!-- Alt Mobile -->
									<div class="form-group col-md-3">
										<label><b>Alt Mobile No</b></label>
										<input type="text" class="form-control" name="Father_Mobile" id="Father_Mobile"
											placeholder="Enter Alternate Mobile">
									</div>

									<!-- Course Type -->
									<div class="form-group col-md-4">
										<label><b>Course Type</b></label>
										<select class="form-control" id="Course_Type" name="Course_Type">
										</select>
									</div>

									<!-- Department -->
									<div class="form-group col-md-4">
										<label><b>Department Name</b></label>
										<select class="form-control" id="Department" name="Department">
											<option value="">Select Department</option>
										</select>
									</div>


									<!-- Course Name -->
									<div class="form-group col-md-4">
										<label><b>Course Name</b></label>
										<select class="form-control" id="Course" name="Course">
											<option value="">Select Course</option>
										</select>
									</div>

								</div>
							</form>
						</div>

						<div class="modal-footer justify-content-between px-4">
							<button type="button" class="btn btn-secondary" data-dismiss="modal">
								<i class="icon-copy dw dw-cancel"></i> Cancel
							</button>
							<button type="button" id="SaveQuickAdmissionBtn" class="btn btn-success">
								<i class="icon-copy dw dw-diskette"></i> Save Admission
							</button>
						</div>

					</div>
				</div>
			</div>

			<script>
				$(document).on('click', '#QuickAdmissionBtn', function() {
					$('#QuickAdmissionModal').modal({
						backdrop: 'static',
						keyboard: false
					});
					$('#QuickAdmissionModal').modal('show');
				});
			</script>


			<script src="<?= base_url('assets/Script/Default.js?v=' . filemtime(FCPATH . 'assets/Script/Default.js')) ?>"></script>
			<script src="<?= base_url('assets/Script/Management.js?v=' . filemtime(FCPATH . 'assets/Script/Management.js')) ?>"></script>