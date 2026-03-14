<div class="main-container">
	<div class="pd-ltr-20">


		<div class="card-box mb-30">
			<h5 class="h5 pd-20 text-center">Add New Subject</h5>

			<div class="container py-2">
				<form id="AssignForm">

					<!-- ROW 1 -->
					<div class="row">


						<div class="col-md-2">
							<div class="form-group">
								<label>Course Type</label>
								<select class="custom-select2 form-control" id="Course_type" name="Course_type"></select>
							</div>
						</div>
						<div class="col-md-2">
							<div class="form-group">
								<label>Batch</label>
								<select class="custom-select2 form-control" id="Batch" name="Batch"></select>
							</div>
						</div>


						<div class="col-md-3">
							<div class="form-group">
								<label>Department</label>
								<select class="custom-select2 form-control" id="Dept" name="Dept"></select>
							</div>
						</div>


						<div class="col-md-3">
							<div class="form-group">
								<label>Cours Name</label>
								<select class="custom-select2 form-control" id="Course_name" name="Course_name"></select>
							</div>
						</div>
						<div class="col-md-2">
							<div class="form-group">
								<label>Semester</label>
								<select class="custom-select2 form-control" id="Semester" name="Semester"></select>
							</div>
						</div>

						<div class="col-md-2">
							<div class="form-group">
								<label>Subject Code</label>
								<input type="text" class="form-control" id="SubCode" name="SubCode">
							</div>
						</div>

						<div class="col-md-3">
							<div class="form-group">
								<label>Subject Name</label>
								<input type="text" class="form-control" id="SubName" name="SubName">
							</div>
						</div>


						<div class="col-md-2">
							<label>Category</label>
							<select name="Category" class="custom-select2 form-control" id="Category_sco">
								<option value=""></option>
								<option value="Soft Skills">Soft Skills</option>
								<option value="Core">Core</option>
							</select>
						</div>
				
						<div class="col-md-2">
							<label>Credits</label>
							<select name="Credits" class="custom-select2 form-control" id="Credits_sco">
								<option value=""></option>
								<option value="01">01</option>
								<option value="02">02</option>
								<option value="03">03</option>
								<option value="04">04</option>
								<option value="05">05</option>
								<option value="06">06</option>
								<option value="07">07</option>
								<option value="08">08</option>
								<option value="09">09</option>
								<option value="10">10</option>
							</select>
						</div>
						<div class="col-md-2">
							<label>Qualifying Grade</label>
							<select name="Qualifying_Grade" class="custom-select2 form-control" id="Qualifying_Grade">
								<option value=""></option>
								<option value="10">10</option>
								<option value="20">20</option>
								<option value="30">30</option>
								<option value="40">40</option>
								<option value="50">50</option>
								<option value="60">60</option>
								<option value="70">70</option>
								<option value="80">80</option>
								<option value="90">90</option>
								<option value="100">100</option>
							</select>
						</div>

						<div class="col-md-1" style="margin-top: 35px;">
							<button type="button" class="btn btn-secondary btn-sm btn-block" id="Assign_Sub">
								Save
							</button>
						</div>
					</div>

				</form>
			</div>
		</div>

		<div class="card-box mb-30">
			<div class="container py-4">
				<div style="overflow-x:auto; width:100%;">
					<table id="all_assign_subject"
						class="table hover multiple-select-row data-table-export nowrap">

						<thead style="background-color:#302c63;color:white;">
							<tr>
								<th>S.No</th>
								<th>Subject Code</th>
								<th>Subject Name</th>
								<th>Category</th>
								<th>Credits</th>
								<th>Qualifying Grade</th>
								<th>Action</th>
							</tr>
						</thead>

						<tbody></tbody>

					</table>

				</div>
			</div>
		</div>

		<script src="<?php echo base_url('assets/Script/Department.js') ?>"></script>