<style>
	.attendance-dropdown {
		min-width: 70px;
		height: 38px;
		padding: 4px 10px;
		font-size: 14px;
		font-weight: 600;
		text-align: center;

		/* REMOVE DROPDOWN ICON */
		appearance: none;
		-webkit-appearance: none;
		-moz-appearance: none;

		background-image: none !important;
	}
</style>

<div class="main-container">
	<div class="pd-ltr-20">
		<div class="card-box mb-30">
			<div class="card-header bg-primary text-center py-2">
				<h6 class="mb-0" style="color: white">Faculty Attendance Entry</h6>
			</div>

			<div class="container py-2">
				<div class="row py-2">
					<div class="form-group col-md-3">
						<label>Attendance Date</label>
						<input type="date" class="form-control" name="Attendance_Date" id="Attendance_Date">
					</div>
					<div class="col-md-5" style="margin-top: 36px;">
						<button class="button btn btn-secondary btn-sm" id="Faculty_Attendance_View_Btn">View</button>
						<button class="button btn btn-success btn-sm" id="update_attendance">Update</button>
					</div>
				</div>

				<div class="row">
					<div style="overflow-x:auto; width:100%;">
						<table class="table hover multiple-select-row data-table-export nowrap" id="">
							<thead id="head">
								<tr>
								</tr>
							</thead>
							<tbody id="Attendance_Entry"></tbody>
						</table>
					</div>
				</div>
			</div>

		</div>


<script src="<?= base_url('assets/Script/Faculty_Attendance.js?v=' . filemtime(FCPATH.'assets/Script/Faculty_Attendance.js')) ?>"></script>
