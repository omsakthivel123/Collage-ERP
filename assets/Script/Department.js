$(document).ready(function () {
	// var Lcode = $("#Campus_ID").val();

	$.ajax({
		url: baseurl + "Department/Course_Type",
		type: "POST",

		success: function (response) {
			var ResponseData = JSON.parse(response);
			var Class_Details = ResponseData.Get_Course_Type;

			$("#Course_type").empty();
			$("#Course_type").append(`<option value="">Course Type</option>`);

			// Create a Set to store unique course types
			let uniqueTypes = [];

			Class_Details.forEach(function (item) {
				if (!uniqueTypes.includes(item.Course_Type)) {
					uniqueTypes.push(item.Course_Type);
					$("#Course_type").append(
						`<option value="${item.Course_Type}">${item.Course_Type}</option>`
					);
				}
			});
		},
	});

	$.ajax({
		type: "POST",
		url: baseurl + "Department/Get_Department",

		success: function (response) {
			var ResponseData = JSON.parse(response);
			var Get_Department = ResponseData.Get_Department;

			$("#Dept").empty();
			$("#Dept").append(`<option value="">Departments</option>`);

			// Create a Set to store unique course types
			let uniqueTypes = [];

			Get_Department.forEach(function (item) {
				if (!uniqueTypes.includes(item.Department)) {
					uniqueTypes.push(item.Department);
					$("#Dept").append(
						`<option value="${item.Department}">${item.Department}</option>`
					);
				}
			});
		},
	});

	$("#Dept").on("change", function () {
		var Course_type = $("#Course_type").val();
		var Dept = $("#Dept").val();

		$.ajax({
			url: baseurl + "Department/Get_Course_Name",
			type: "POST",
			data: {
				Course_type,
				Dept,
			},
			success: function (response) {
				var ResponseData = JSON.parse(response);
				var Get_Course_Name = ResponseData.Get_Course_Name;

				$("#Course_name").empty();
				$("#Course_name").append(`<option value="">Course Names</option>`);

				// Create a Set to store unique course types
				let uniqueTypes = [];

				Get_Course_Name.forEach(function (item) {
					if (!uniqueTypes.includes(item.Course)) {
						uniqueTypes.push(item.Course);
						$("#Course_name").append(
							`<option value="${item.Course}">${item.Course}</option>`
						);
					}
				});
			},
		});
	});

	$.ajax({
		url: baseurl + "Department/Batch",
		type: "POST",
		success: function (response) {
			var ResponseData = JSON.parse(response);
			var Batch_Details = ResponseData.Batch_Details;

			$("#Batch").empty();

			$("#Batch").append(`<option value="">Batchs</option>`);

			Batch_Details.forEach(function (item) {
				$("#Batch").append(
					`<option value="${item.Batch}">${item.Batch}</option>`
				);
			});
		},
	});

	$("#Course_name").on("change", function () {
		var Course_type = $("#Course_type").val();
		var Batch = $("#Batch").val();
		var Dept = $("#Dept").val();
		var Course_name = $("#Course_name").val();

		$.ajax({
			url: baseurl + "Department/Get_Semester",
			type: "POST",
			data: {
				Course_type,
				Batch,
				Dept,
				Course_name,
			},
			success: function (response) {
				var ResponseData = JSON.parse(response);
				var Get_Semester = ResponseData.Get_Semester;

				$("#Semester").empty();
				$("#Semester").append(`<option value=""> Semesters</option>`);

				// Create a Set to store unique course types
				let uniqueTypes = [];

				Get_Semester.forEach(function (item) {
					if (!uniqueTypes.includes(item.Semester)) {
						uniqueTypes.push(item.Semester);
						$("#Semester").append(
							`<option value="${item.Semester}">${item.Semester}</option>`
						);
					}
				});
			},
		});
	});

	$("#Assign_Sub").on("click", function (e) {
		e.preventDefault();

		var formData = {
			Course_type: $("#Course_type").val(),
			Batch: $("#Batch").val(),
			Dept: $("#Dept").val(),
			Course_name: $("#Course_name").val(),
			Semester: $("#Semester").val(),
			SubCode: $("#SubCode").val(),
			SubName: $("#SubName").val(),
			Category: $("#Category_sco").val(),
			Credits: $("#Credits_sco").val(),
			Qualifying_Grade: $("#Qualifying_Grade").val(),
		};

		$.ajax({
			url: baseurl + "Department/Insert_Subject_Data",
			type: "POST",
			data: formData,
			success: function (response) {
				var data = JSON.parse(response);

				if (data.status === "error") {
					swal({
						title: "Duplicate!",
						text: data.message,
						type: "warning",
						confirmButtonClass: "btn btn-warning",
						confirmButtonText: "OK",
					});
				} else {
					swal({
						title: "Success!",
						text: data.message,
						type: "success",
						confirmButtonClass: "btn btn-success",
						confirmButtonText: "OK",
					});
				}
			},
		});
	});

	$("#Semester").on("change", function () {
		var Course_type = $("#Course_type").val();
		var Batch = $("#Batch").val();
		var Dept = $("#Dept").val();
		var Course_name = $("#Course_name").val();
		var Semester = $("#Semester").val();

		$.ajax({
			type: "POST",
			url: baseurl + "Department/Get_Subjects_List",
			data: {
				Course_type,
				Batch,
				Dept,
				Course_name,
				Semester,
			},
			success: function (response) {
				var ResponseData = JSON.parse(response);
				var Get_Subjects_List = ResponseData.Get_Subjects_List;

				$("#Subject_name").empty();
				$("#Subject_name").append(`<option value="">Select Subject</option>`);

				// Store SubjectName → SubjectCode map
				window.subjectMap = {};

				Get_Subjects_List.forEach(function (item) {
					$("#Subject_name").append(
						`<option value="${item.SubjectName}">${item.SubjectName}</option>`
					);

					// Map SubjectName to SubjectCode
					window.subjectMap[item.SubjectName] = item.SubjectCode;
				});
			},

			error: function () {
				console.error("AJAX Error: Unable to load assigned subjects.");
			},
		});
	});

	$("#Subject_name").on("change", function () {
		var selectedName = $(this).val();

		if (selectedName !== "") {
			$("#Subject_code").val(window.subjectMap[selectedName]);
		} else {
			$("#Subject_code").val("");
		}
	});

	$("#Semester").on("change", function () {
		$.ajax({
			type: "POST",
			url: baseurl + "Department/Get_Assigend_Subject",
			data: {
				Course_type: $("#Course_type").val(),
				Batch: $("#Batch").val(),
				Dept: $("#Dept").val(),
				Course_name: $("#Course_name").val(),
				Semester: $("#Semester").val(),
			},
			success: function (response) {
				var responseData = JSON.parse(response);

				$("#all_assign_subject tbody").remove();
				$("#all_assign_subject").append("<tbody></tbody>");

				$.each(responseData, function (index, item) {
					var row = `
        <tr>
            <td>${index + 1}</td>
            <td>${item.SubjectCode}</td>
            <td>${item.SubjectName}</td>
            <td>${item.Category}</td>
            <td>${item.Credits}</td>
            <td>${item.QualifyingGrade}</td>
            <td>
                <i class="fas fa-edit text-primary" style="cursor:pointer;"></i>&nbsp;&nbsp;
                <i class="fas fa-trash text-danger" style="cursor:pointer;"></i>
            </td>
        </tr>
    `;

					$("#all_assign_subject tbody").append(row);
				});
			},
			error: function () {
				console.error("AJAX Error: Unable to load assigned subjects.");
			},
		});
	});

	$.ajax({
		type: "POST",
		url: baseurl + "Department/Get_Department",

		success: function (response) {
			var ResponseData = JSON.parse(response);
			var Get_Department = ResponseData.Get_Department;

			$("#Depts").empty();
			$("#Depts").append(`<option value="">Departments</option>`);

			// Create a Set to store unique course types
			let uniqueTypes = [];

			Get_Department.forEach(function (item) {
				if (!uniqueTypes.includes(item.Department)) {
					uniqueTypes.push(item.Department);
					$("#Depts").append(
						`<option value="${item.Department}">${item.Department}</option>`
					);
				}
			});
		},
	});

	$("#Depts").on("change", function () {
		var Department = $("#Depts").val();

		$.ajax({
			type: "POST",
			url: baseurl + "Department/Get_Dept_Teachers",
			data: { Department: Department },

			success: function (response) {
				var responseData = JSON.parse(response);

				$("#Faculty_name")
					.empty()
					.append('<option value=""> Faculty Names</option>');

				window.teacherList = {};

				responseData.forEach(function (item) {
					var FacultyID = item.Faculty_ID;
					var FirstName = item.FirstName;
					var MiddleName = item.MiddleName;

					var FullName = FirstName + " " + MiddleName;

					$("#Faculty_name").append(
						$("<option></option>").attr("value", FullName).text(FullName)
					);

					window.teacherList[FullName] = FacultyID;
				});
			},
		});
	});

	// Auto-fill Teacher Code
	$("#Faculty_name").on("change", function () {
		var selectedName = $(this).val();
		$("#Faculty_code").val(
			selectedName ? window.teacherList[selectedName] : ""
		);
	});

	$("#Assigen_Course_Mentor").on("click", function (e) {
		e.preventDefault();

		var formData = {
			Course_type: $("#Course_type").val(),
			Batch: $("#Batch").val(),
			Dept: $("#Dept").val(),
			Course_name: $("#Course_name").val(),
			Semester: $("#Semester").val(),
			Subject_code: $("#Subject_code").val(),
			Subject_name: $("#Subject_name").val(),
			Depts: $("#Depts").val(),
			Faculty_name: $("#Faculty_name").val(),
			Faculty_code: $("#Faculty_code").val(),
		};

		$.ajax({
			url: baseurl + "Department/Insert_Course_Mentor",
			type: "POST",
			data: formData,
			dataType: "json",

			success: function (data) {
				if (data.status === "error") {
					swal({
						title: "Duplicate!",
						text: data.message,
						type: "warning",
						confirmButtonClass: "btn btn-warning",
					});
				} else if (data.status === "success") {
					swal({
						title: "Success!",
						text: data.message,
						type: "success",
						confirmButtonClass: "btn btn-success",
					});

					$("#AssignForm")[0].reset();
				}
			},

			error: function () {
				swal("Error!", "Something went wrong!", "error");
			},
		});
	});

	$("#Semester").on("change", function () {
		var Course_type = $("#Course_type").val();
		var Batch = $("#Batch").val();
		var Dept = $("#Dept").val();
		var Course_name = $("#Course_name").val();
		var Semester = $("#Semester").val();

		$.ajax({
			type: "POST",
			url: baseurl + "Department/Get_Assigend_Cours_Mentor_List",
			data: {
				Course_type: Course_type,
				Batch: Batch,
				Dept: Dept,
				Course_name: Course_name,
				Semester: Semester,
			},
			success: function (response) {
				var responseData = JSON.parse(response);

				$("#assign_Course_Mentor tbody").empty();

				$.each(responseData, function (index, item) {
					var row = `
        <tr>
            <td>${index + 1}</td>
            <td>${item.SubjectName}</td>
            <td>${item.Faculty_Id}</td>
            <td>${item.Faculty_Name}</td>
            <td>${item.Course}</td>
            <td>${item.Semester}</td>
            <td style="width: 30px">
                <i class="fas fa-info-circle text-info" style="font-size: 0.75rem; cursor: pointer;"></i>&nbsp;&nbsp;
                <i class="fas fa-toggle-on text-success"></i>&nbsp;&nbsp;
                <i class="fas fa-trash text-danger"></i>
            </td>
        </tr>
    `;

					$("#assign_Course_Mentor tbody").append(row);
				});
			},
			error: function (xhr, status, error) {
				console.error(
					"Error occurred while sending selected value to the controller."
				);
			},
		});
	});
});
