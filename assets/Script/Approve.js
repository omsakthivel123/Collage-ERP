$(document).ready(function () {
	var Today = new Date();
	var Day = ("0" + Today.getDate()).slice(-2);
	var Month = ("0" + (Today.getMonth() + 1)).slice(-2);
	var Year = Today.getFullYear();
	var CurrentDate = Year + "-" + Month + "-" + Day;

	$("#Admission_Date").val(CurrentDate);

	var Page_Name = $("#Page_Name").val();

	if (Page_Name == "Assign_Class_Incharge_Page") {
		$.ajax({
			url: baseurl + "Master/Department",
			type: "POST",
			success: function (response) {
				var ResponseData = JSON.parse(response);

				let Department_Details = ResponseData.Department_Detail;

				$("#Department").append(`<option value="">Select Department</option>`);

				Department_Details.forEach(function (item) {
					$("#Department").append(
						`<option value="${item.Department}">${item.Department}</option>`
					);
				});
			},
		});

		$.ajax({
			url: baseurl + "Approve/Course_Type",
			type: "POST",
			success: function (response) {
				var ResponseData = JSON.parse(response);
				var Course_Type_Details = ResponseData.Course_Type_Detail;

				$("#Course_Type").prepend(
					`<option value="">Select Course Type</option>`
				);

				Course_Type_Details.forEach(function (item) {
					$("#Course_Type").append(
						`<option value="${item.Course_Type}">${item.Course_Type}</option>`
					);
				});
			},
		});

		$("#Department").on("change", function () {
			let Department = $("#Department").val();

			$.ajax({
				url: baseurl + "Approve/Faculty_Detail",
				type: "POST",
				data: {
					Department,
				},
				success: function (response) {
					var ResponseData = JSON.parse(response);

					var Faculty_Details = ResponseData.Faculty_Detail;

					$("#Faculty_ID").empty();
					$("#Faculty_ID").append(`<option value="">Select Faculty</option>`);

					Faculty_Details.forEach(function (item) {
						$("#Faculty_ID").append(
							`<option value="${item.Faculty_ID}">${item.Initial} . ${item.FirstName} - ${item.Faculty_ID}</option>`
						);
					});
				},
			});
		});

		$("#Course_Type").on("change", function () {
			let Course_Type = $("#Course_Type").val();

			$.ajax({
				url: baseurl + "Approve/Batch_Detail",
				type: "POST",
				data: {
					Course_Type,
				},
				success: function (response) {
					var ResponseData = JSON.parse(response);

					var Batch_Details = ResponseData.Batch_Details;

					$("#Batch").empty();
					$("#Batch").append(`<option value="">Select Batch</option>`);

					Batch_Details.forEach(function (item) {
						$("#Batch").append(
							`<option value="${item.Batch}">${item.Batch}</option>`
						);
					});

					$.ajax({
						url: baseurl + "Approve/Department_Course",
						type: "POST",
						data: {
							Course_Type,
						},
						success: function (response) {
							var ResponseData = JSON.parse(response);
							var Course_Detail = ResponseData.Course_Detail;

							$("#Course").empty();
							$("#Course").append(`<option value="">Select Course</option>`);

							Course_Detail.forEach(function (item) {
								$("#Course").append(
									`<option value="${item.Course}">${item.Course}</option>`
								);
							});
						},
					});
				},
			});
		});

		// $("#Batch").on("change", function () {
		// 	let Department = $("#Department").val();
		// 	let Course_Type = $("#Course_Type").val();
		// 	let Batch = $("#Batch").val();

		// 	$.ajax({
		// 		url: baseurl + "Approve/Course_Detail",
		// 		type: "POST",
		// 		data: {
		// 			Department,
		// 			Course_Type,
		// 			Batch,
		// 		},
		// 		success: function (response) {
		// 			var ResponseData = JSON.parse(response);

		// 			var Course_Detail = ResponseData.Course_Detail;

		// 			$("#Course").empty();
		// 			$("#Course").append(`<option value="">Select Course</option>`);

		// 			Course_Detail.forEach(function (item) {
		// 				$("#Course").append(
		// 					`<option value="${item.Course}">${item.Course}</option>`
		// 				);
		// 			});
		// 		},
		// 	});
		// });

		$("#Course").on("change", function () {
			let Department = $("#Department").val();
			let Course_Type = $("#Course_Type").val();
			let Batch = $("#Batch").val();

			$.ajax({
				url: baseurl + "Approve/Section_Detail",
				type: "POST",

				success: function (response) {
					var ResponseData = JSON.parse(response);

					var Section_Detail = ResponseData.Section_Detail;

					$("#Section").empty();
					$("#Section").append(`<option value="">Select Section</option>`);

					Section_Detail.forEach(function (item) {
						$("#Section").append(
							`<option value="${item.Section}">${item.Section}</option>`
						);
					});
				},
			});
		});


	} else if ((Page_Name = "Add_Subject_Page")) {
		$("#Course_Type").on("change", function () {
			let Course_Type = $("#Course_Type").val();

			$.ajax({
				url: baseurl + "Approve/Batch_Detail",
				type: "POST",
				data: {
					Course_Type,
				},
				success: function (response) {
					var ResponseData = JSON.parse(response);

					var Batch_Details = ResponseData.Batch_Details;

					$("#Batch").empty();
					$("#Batch").append(`<option value="">Select Batch</option>`);

					Batch_Details.forEach(function (item) {
						$("#Batch").append(
							`<option value="${item.Batch}">${item.Batch}</option>`
						);
					});
				},
			});
		});

		$("#Batch").on("change", function () {
			let Department = $("#Department").val();
			let Course_Type = $("#Course_Type").val();
			let Batch = $("#Batch").val();

			$.ajax({
				url: baseurl + "Approve/Course_Detail",
				type: "POST",
				data: {
					Department,
					Course_Type,
					Batch,
				},
				success: function (response) {
					var ResponseData = JSON.parse(response);

					var Course_Detail = ResponseData.Course_Detail;

					$("#Course").empty();
					$("#Course").append(`<option value="">Select Course</option>`);

					Course_Detail.forEach(function (item) {
						$("#Course").append(
							`<option value="${item.Course}">${item.Course}</option>`
						);
					});
				},
			});
		});

		$("#Course").on("change", function () {
			let Department = $("#Department").val();
			let Course_Type = $("#Course_Type").val();
			let Batch = $("#Batch").val();

			$.ajax({
				url: baseurl + "Approve/Section_Detail",
				type: "POST",

				success: function (response) {
					var ResponseData = JSON.parse(response);

					var Section_Detail = ResponseData.Section_Detail;

					$("#Section").empty();
					$("#Section").append(`<option value="">Select Section</option>`);

					Section_Detail.forEach(function (item) {
						$("#Section").append(
							`<option value="${item.Section}">${item.Section}</option>`
						);
					});
				},
			});
		});

		$("#Add_Subject_Btn").on("click", function () {
			let emptyFields = [];

			let Course_Type = $("#Course_Type").val();
			let Batch = $("#Batch").val();
			let Course = $("#Course").val();
			let Semester = $("#Semester").val();
			let Subject_Name = $("#Subject_Name").val();
			let Subject_Code = $("#Subject_Code").val();
			let Subject_Credit = $("#Subject_Credit").val();
			let Subject_Type = $("#Subject_Type").val();
			let Min_Pass_Mark = $("#Min_Pass_Mark").val();
			let Department = $("#Department").val();

			if (!Course_Type) emptyFields.push("Course Type");
			if (!Batch) emptyFields.push("Batch");
			if (!Course) emptyFields.push("Course");
			if (!Semester) emptyFields.push("Semester");
			if (!Subject_Name) emptyFields.push("Subject_Name");
			if (!Subject_Code) emptyFields.push("Subject_Code");
			if (!Subject_Credit) emptyFields.push("Subject_Credit");
			if (!Subject_Type) emptyFields.push("Subject_Type");
			if (!Min_Pass_Mark) emptyFields.push("Min_Pass_Mark");

			if (emptyFields.length > 0) {
				e.preventDefault();
				showToastList(emptyFields);
				return false;
			}

			$.ajax({
				url: baseurl + "Approve/Add_Subject",
				type: "POST",
				data: {
					Department,
					Course_Type,
					Batch,
					Course,
					Semester,
					Subject_Code,
					Subject_Name,
					Subject_Credit,
					Subject_Type,
					Min_Pass_Mark,
				},

				success: function (response) {
					var ResponseData = JSON.parse(response);
					var Add_Subject_Detail = ResponseData.Add_Subject;

					if (Add_Subject_Detail.Type == "Error") {
						swal({
							title: "Check!",
							text: Add_Subject_Detail.Message,
							type: "warning",
						});

						$("#Subject_Code").val("");
						$("#Subject_Name").val("");
					} else if (Add_Subject_Detail.Type == "Success") {
						swal({
							title: "Good job!",
							text: Add_Subject_Detail.Message,
							type: "success",
						});

						$("#Subject_Code").val("");
						$("#Subject_Name").val("");
					}
				},
			});
		});

		$("#Semester").on("change", function () {
			let Department = $("#Department").val();
			let Course_Type = $("#Course_Type").val();
			let Batch = $("#Batch").val();
			let Course = $("#Course").val();
			let Semester = $("#Semester").val();

			$.ajax({
				url: baseurl + "Approve/Get_Added_Subject",
				type: "POST",
				data: {
					Department,
					Course_Type,
					Batch,
					Course,
					Semester,
				},

				success: function (response) {
					var ResponseData = JSON.parse(response);
					var Get_Added_Subject = ResponseData.Get_Added_Subject;

					if (Get_Added_Subject == 0) {
						$("#Add_Subject_Table_Container").hide();
					} else {
						$("#Add_Subject_Table_Container").show();

						var tbody = $("#Add_Subject_Table tbody");
						tbody.empty();

						$.each(Get_Added_Subject, function (index, row) {
							tbody.append(`
            <tr>
                <td style="text-align:center;">${index + 1}</td>
                <td style="white-space:nowrap; overflow:hidden; text-overflow:ellipsis; text-align:center;">${
									row.Batch
								}</td>
                <td style="white-space:nowrap; overflow:hidden; text-overflow:ellipsis; text-align:center;">${
									row.Course
								}</td>
                <td style="white-space:nowrap; overflow:hidden; text-overflow:ellipsis; text-align:center;">${
									row.Semester
								}</td>
                <td style="white-space:nowrap; overflow:hidden; text-overflow:ellipsis; text-align:center;">${
									row.Subject_Name
								}</td>
                <td style="white-space:nowrap; overflow:hidden; text-overflow:ellipsis; text-align:center;">${
									row.Subject_Code
								}</td>
                <td style="white-space:nowrap; overflow:hidden; text-overflow:ellipsis; text-align:center;">${
									row.Subject_Credit
								}</td>
                <td style="white-space:nowrap; overflow:hidden; text-overflow:ellipsis; text-align:center;">${
									row.Subject_Type
								}</td>
                <td style="white-space:nowrap; overflow:hidden; text-overflow:ellipsis; text-align:center; padding:5px;">
                    <a href="javascript:void(0);" data-toggle="popover" data-html="true" data-trigger="click"
                       data-template='<div class="popover custom-popover" role="tooltip"><div class="arrow"></div><h3 class="popover-header"></h3><div class="popover-body"></div></div>'
                       data-content="
                           <strong>Created By:</strong> ${
															row.CreatedBy || "-"
														}<br>
                           <strong>Created Time:</strong> ${
															row.CreatedTime || "-"
														}<br>
                           <strong>Updated By:</strong> ${
															row.UpdatedBy || "-"
														}<br>
                           <strong>Updated Time:</strong> ${
															row.UpdatedTime || "-"
														}<br>"
                       title="Information"
                       style="color:#17a2b8; font-size:20px;">
                        <i class="fa fa-info-circle"></i>
                    </a>
                </td>
            </tr>
        `);
						});
					}

					$('[data-toggle="popover"]').popover();
				},
			});
		});
	} else {
	}
});
