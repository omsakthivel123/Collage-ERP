	<div class="main-container">
		<div class="pd-ltr-20">

			<div class="card-header bg-primary text-center py-2">
				<h6 class="mb-0" style="color: white">Student Semester Update</h6>
			</div>

			<input type="hidden" id="Page_Name" value="Student_List_Page">
			<div class="card-box mb-30">

				<div class="container py-2">
					<div class="row">
						<div class="col-md-2">
							<div class="form-group">
								<label>Course Type</label>
								<select class="custom-select2 form-control" id="Course_Type">
								</select>
							</div>
						</div>
						<!-- <div class="col-md-1" style="margin-top: 36px;">
							<button class="button btn btn-secondary btn-sm" id="Student_List_View_Btn_Semester_Update">View</button>
						</div> -->
					</div>
				</div>


				<div class="container py-4" id="Student_List_Container">
					<div class="table-responsive">
						<table class="table hover multiple-select-row nowrap" id="Semester_Update_data">
							<thead>
								<tr>
									<th class="table-plus datatable-nosort">S.NO</th>
									<th>Batch</th>
									<th>Semester</th>
									<th>Course</th>
									<th>Semester Starting Date</th>
									<th>Semester Ending Date</th>
								</tr>
							</thead>
							<tbody></tbody>
						</table>

					</div>
				</div>
			</div>

<script src="<?= base_url('assets/Script/Default.js?v=' . filemtime(FCPATH.'assets/Script/Default.js')) ?>"></script>
<script src="<?= base_url('assets/Script/Management.js?v=' . filemtime(FCPATH.'assets/Script/Management.js')) ?>"></script>
