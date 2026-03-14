	<div class="main-container">
		<div class="pd-ltr-20">


			<div class="card-box mb-30">

				<div class="col-md-12 py-3 d-flex justify-content-end gap-2">

				</div>

				<h5 class="h5 pd-20" style="text-align:center;">New Admission Student List</h5>


				<div class="container-fluid py-2">
					<div class="row">

						<div class="form-group col-md-3">
							<label>Department</label>
							<select class="form-control custom-select2" name="Department" id="Department">

							</select>
						</div>

						<div class="form-group col-md-2">
							<label>Course Type</label>
							<select class="form-control custom-select2" name="Course_Type" id="Course_Type">

							</select>
						</div>
						<div class="form-group col-md-2">
							<label>Batch</label>
							<select class="form-control custom-select2" name="Batch" id="Batch">
							</select>
						</div>

						<div class="form-group col-md-2">
							<label>Course</label>
							<select class="form-control custom-select2" name="Course" id="Course">

							</select>
						</div>

						<div class="form-group col-md-2">
							<label>Section</label>
							<select class="form-control custom-select2" name="Section" id="Section">

							</select>
						</div>


						<div class="form-group col-md-2">
							<label>Semester</label>
							<select class="form-control custom-select2" name="Semester" id="Semester">

							</select>
						</div>





						<div class="col-md-2" style="margin-top: 36px;">
							<button class="button btn btn-secondary btn-sm" id="Student_List_View_Btn">View</button>
						</div>

					</div>
				</div>

				<div class="container-fluid py-4" id="Student_List_Container">
					<div class="table-responsive">
						<table class="table hover multiple-select-row nowrap" id="Student_List_Table">
							<thead>
								<tr>
									<th class="table-plus datatable-nosort">S.NO</th>
									<th>Student ID</th>
									<th>Student Name</th>
									<th>Department</th>
									<th>Course</th>
									<th>Status</th>
									<th>Action</th>
								</tr>
							</thead>
							<tbody>
								<?php
								$I = 1;

								if (!empty($Admission_Student) && is_array($Admission_Student)) {
									foreach ($Admission_Student as $Student_Detail) {

										$badge_class = '';
										if ($Student_Detail->Admission_Status == 'Pending') {
											$badge_class = 'badge-danger';
										} elseif ($Student_Detail->Admission_Status == 'Active') {
											$badge_class = 'badge-success';
										} elseif ($Student_Detail->Admission_Status == 'Inactive') {
											$badge_class = 'badge-secondary';
										} else {
											$badge_class = 'badge-primary';
										}
								?>
										<tr>
											<td><?= $I ?></td>
											<td><?= $Student_Detail->Student_ID ?></td>
											<td><?= $Student_Detail->FirstName ?></td>
											<td><?= $Student_Detail->Department ?></td>
											<td><?= $Student_Detail->Course ?></td>
											<td><span class="badge <?= $badge_class; ?>"><?= $Student_Detail->Admission_Status; ?></span></td>
											<td>
												<a href="<?= base_url('Admission/Student/?Student_ID=' . $Student_Detail->Student_ID . '&Batch=' . $Student_Detail->Batch . '&Department=' . $Student_Detail->Department . '&Course=' . $Student_Detail->Course . '&Section=' . $Student_Detail->Section); ?>" class="btn btn-success btn-block">Pay Fees</a>
											</td>
										</tr>
									<?php
										$I++;
									}
								} else {
									?>
									<tr>
										<td colspan="7" class="text-center text-danger">No Students Found</td>
									</tr>
								<?php } ?>

							</tbody>
						</table>
					</div>
				</div>

			</div>
			<script src="<?= base_url('assets/Script/IT.js?v=' . filemtime(FCPATH . 'assets/Script/IT.js')) ?>"></script>
			<script src="<?= base_url('assets/Script/Default.js?v=' . filemtime(FCPATH . 'assets/Script/Default.js')) ?>"></script>
			<script src="<?= base_url('assets/Script/Admission.js?v=' . filemtime(FCPATH . 'assets/Script/Admission.js')) ?>"></script>