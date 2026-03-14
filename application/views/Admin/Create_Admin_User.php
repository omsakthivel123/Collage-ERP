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

	.switch {
		position: relative;
		display: inline-block;
		width: 42px;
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
		top: 0;
		left: 0;
		right: 0;
		bottom: 0;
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
		background-color: white;
		transition: .4s;
	}

	input:checked+.slider {
		background-color: #28a745;
	}

	input:checked+.slider:before {
		transform: translateX(20px);
	}

	.slider.round {
		border-radius: 34px;
	}

	.slider.round:before {
		border-radius: 50%;
	}
</style>


<div class="main-container">
	<div class="pd-ltr-20">

		<input type="hidden" id="Page_Name" value="Student_List_Page">
		<div class="card-box mb-30">

			<div class="card-header bg-primary text-center py-2">
				<h6 class="mb-0" style="color: white">Create Admin Users</h6>
			</div>

			<div class="container-fluid py-2">
				<div class="row">
					<div class="col-md-4">
						<div class="form-group">
							<label>Department</label>
							<select class="custom-select2 form-control" id="Department">
								<option value="">Select Department</option>
							</select>
						</div>
					</div>
					<div class="col-md-4">
						<div class="form-group">
							<label>Faculty'S</label>
							<select class="custom-select2 form-control" id="Faculty">
								<option value="">Select Faculty</option>
							</select>
						</div>
					</div>

					<input type="hidden" name="Faculty_ID" id="Faculty_ID">

					<div class="col-md-1" style="margin-top: 36px;">
						<button class="button btn btn-secondary btn-sm" id="Assigen_Faculty">Assigen</button>
					</div>
				</div>
			</div>
			<div class="container-fluid py-4" id="Student_List_Container">
				<div class="table-responsive">
					<table class="table table-bordered table-hover nowrap text-center" id="Student_List_Table">
						<thead class="thead-light">
							<tr>
								<th style="width:60px;">S.NO</th>
								<th>Department</th>
								<th>Faculty</th>
								<th style="width:120px;">Status</th>
								<th style="width:80px;">Info</th>
							</tr>
						</thead>

						<tbody>
							<?php
							$i = 1;
							if (!empty($Admin_Users) && is_array($Admin_Users)) {
								foreach ($Admin_Users as $row) {
							?>
									<tr>
										<td><?= $i++; ?></td>

										<td class="text-left">
											<?= htmlspecialchars($row->Department); ?>
										</td>

										<td class="text-left">
											<?= htmlspecialchars($row->UserName); ?>
										</td>

										<!-- STATUS TOGGLE -->
										<td>
											<label class="switch">
												<input type="checkbox"
													<?= ($row->Status === 'Yes') ? 'checked' : '' ?>
													onchange="toggleStatus('<?= $row->UserID ?>', this)">
												<span class="slider round"></span>
											</label>
										</td>

										<!-- INFO -->
										<td>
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
                                       <strong>Created By:</strong> <?= $row->CreatedBy ?><br>
                                       <strong>Created Time:</strong> <?= $row->CreatedTime ?><br>
                                       <strong>Updated By:</strong> <?= $row->UpdatedBy ?><br>
                                       <strong>Updated Time:</strong> <?= $row->UpdatedTime ?><br>"
												title="Information"
												style="color:#17a2b8; font-size:20px;">
												<i class="fa fa-info-circle"></i>
											</a>
										</td>
									</tr>
								<?php
								}
							} else {
								?>
								<tr>
									<td colspan="5" class="text-center text-danger">
										No Admin Users Found
									</td>
								</tr>
							<?php } ?>
						</tbody>
					</table>
				</div>
			</div>

		</div>
		<script src="<?= base_url('assets/Script/Admin_Users.js?v=' . filemtime(FCPATH . 'assets/Script/Admin_Users.js')) ?>"></script>
		<script>
			$(document).on("click", ".show-info", function() {

				let userName = $(this).data("username");
				let createdBy = $(this).data("createdby");
				let createdTime = $(this).data("createdtime");

				swal({
					title: "Admin User Info",
					icon: "info",
					html: "<b>Faculty Name:</b> " + userName + "<br>" +
						"<b>Created By:</b> " + createdBy + "<br>" +
						"<b>Created Date:</b> " + createdTime,
					confirmButtonText: "OK"
				});
			});
		</script>

		<script>
			function toggleStatus(UserID, el) {
				let status = el.checked ? 'Yes' : 'No';

				fetch("<?= base_url('Management/Toggle_Admin_Status') ?>", {
						method: "POST",
						headers: {
							"Content-Type": "application/x-www-form-urlencoded"
						},
						body: "UserID=" + UserID + "&Status=" + status
					})
					.then(res => res.json())
					.then(data => {
						if (!data.success) {
							alert(data.message);
							el.checked = !el.checked; // rollback toggle
						}
					});
			}
		</script>