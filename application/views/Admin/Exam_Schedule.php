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

	.exam-date.is-invalid,
	.exam-session.is-invalid {
		border: 2px solid #dc3545 !important;
	}

	.exam-date.is-valid,
	.exam-session.is-valid {
		border: 2px solid #28a745 !important;
	}

	.row-success {
		background-color: #d4edda !important;
		transition: 0.3s;
	}
</style>

<div class="main-container">
	<div class="pd-ltr-20">

		<input type="hidden" id="Page_Name" value="Assign_Student_Exam_Schedule_Page">

		<div class="card-box mb-30">
			<div class="card-header bg-primary text-center py-2">
				<h6 class="mb-0" style="color: white">Assign Student Exam Schedule</h6>
			</div>

			<form>

				<div class="container-fluid py-2">
					<div class="row">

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


								<div class="col-md-2">
									<div class="form-group">
										<label>Semester</label>
										<select class="custom-select2 form-control" name="Semester" id="Semester">
										</select>
									</div>
								</div>


								<div class="col-md-2">
									<div class="form-group">
										<label>Examp Type</label>
										<select class="custom-select2 form-control" name="Exam_Type" id="Exam_Type">
											<option value=""></option>
											<option value="Internal I">Internal I</option>
											<option value="Internal II">Internal II</option>
											<option value="Model">Model</option>
										</select>
									</div>
								</div>



								<div class="col-6 col-md d-flex align-items-end justify-content-start justify-content-md-end" >
									<!-- ✅ GREEN SUCCESS BUTTON -->
									<button type="button"
										class="btn btn-success btn-sm "
										id="Exam_Details_Get_Btn">
										View
									</button>
								</div>

							</div>
						</div>

			</form>
		</div>
	</div>
	<div class="container-fluid py-4" id="Exam_Schedule_Table_Container" style="display: none;">
		<div class="table-responsive">
			<table class="table table-striped w-100" id="Exam_Schedule_Table">
				<thead>
					<tr>
						<th class="text-center">S.NO</th>
						<th class="text-center">Subject</th>
						<th class="text-center">Subject Code</th>
						<th class="text-center">Date</th>
						<th class="text-center">Session</th>
					</tr>
				</thead>
				<tbody></tbody>
			</table>
		</div>
	</div>

</div>

<div id="toastBox"
	style="display:none; position:fixed; top:20px; right:20px; padding:14px 20px; 
                        background:#ffffff; color:#c0392b; border:1px solid #c0392b; border-radius:6px; 
                        box-shadow:0 4px 12px rgba(0,0,0,0.15); z-index:9999; font-weight:600; 
                        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;">
</div>


<script src="<?= base_url('assets/Script/Exam_Schedule.js?v=' . filemtime(FCPATH . 'assets/Script/Exam_Schedule.js')) ?>"></script>
<script src="<?= base_url('assets/Script/Default.js?v=' . filemtime(FCPATH . 'assets/Script/Default.js')) ?>"></script>


<script>
	function showToastList(messages) {
		let audio = new Audio('<?php echo base_url("assets/Sounds/Errors/Missing_Feilds.mp3") ?>');
		audio.play();
		let box = document.getElementById("toastBox");
		let html = "<strong>Please fill the following fields:</strong><ul>";
		messages.forEach(msg => html += "<li>" + msg + "</li>");
		html += "</ul>";
		box.innerHTML = html;
		box.style.display = "block";
		box.style.right = "20px";
		setTimeout(() => {
			box.style.right = "-350px";
		}, 4000);
	}
</script>