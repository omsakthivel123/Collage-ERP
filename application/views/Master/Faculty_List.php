	<style>
		.switch {
			position: relative;
			display: inline-block;
			width: 44px;
			height: 22px;
		}

		.switch input {
			opacity: 0;
			width: 0;
			height: 0;
		}

		.slider {
			position: absolute;
			cursor: pointer;
			inset: 0;
			background-color: #ccc;
			transition: .4s;
		}

		.slider:before {
			position: absolute;
			content: "";
			height: 18px;
			width: 18px;
			left: 2px;
			bottom: 2px;
			background-color: #fff;
			transition: .4s;
		}

		input:checked+.slider {
			background-color: #28a745;
		}

		input:checked+.slider:before {
			transform: translateX(22px);
		}

		.slider.round {
			border-radius: 30px;
		}

		.slider.round:before {
			border-radius: 50%;
		}
	</style>
	<div class="main-container">
		<div class="pd-ltr-20">
			<div class="card-header bg-primary text-center py-2">
				<h6 class="mb-0" style="color: white">Faculty Details</h6>
			</div>


			<div class="card-box mb-30">

				<div class="container-fluid py-2">
					<div class="row">

						<div class="col-md-3">
							<div class="form-group">
								<label>Faculty Tye</label>
								<select class="custom-select2 form-control" id="Faculty_Type">
									<option value="Teaching">Teaching</option>
									<option value="Non-Teaching">Non-Teaching</option>
								</select>
							</div>
						</div>


						<div class="col-md-2" style="margin-top: 36px;">
							<button class="button btn btn-secondary btn-sm" id="Faculty_List_View_Btn">View</button>
						</div>

					</div>
				</div>

			</div>

			<div class="card-box mb-30">
				<div class="container-fluid py-4" id="Faculty_List_Container" style="display:none">

					<table class="table hover multiple-select-row data-table-export nowrap table-responsive"
						id="Faculty_List_Table">
						<thead>
							<tr>
								<th>S.NO</th>
								<th>Faculty ID</th>
								<th>Faculty Name</th>
								<th>Department</th>
								<th>Designation</th>
								<th>Mobile</th>
								<th>Type</th>
								<th>Status</th>
								<th>Status</th>
							</tr>
						</thead>
						<tbody></tbody>
					</table>

				</div>
			</div>


			<script src="<?= base_url('assets/Script/Master.js?v=' . filemtime(FCPATH . 'assets/Script/Master.js')) ?>"></script>
			<script src="<?= base_url('assets/Script/IT.js?v=' . filemtime(FCPATH . 'assets/Script/IT.js')) ?>"></script>