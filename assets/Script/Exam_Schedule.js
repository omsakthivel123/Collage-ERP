$(document).ready(function () {
	var Today = new Date();
	var Day = ("0" + Today.getDate()).slice(-2);
	var Month = ("0" + (Today.getMonth() + 1)).slice(-2);
	var Year = Today.getFullYear();
	var CurrentDate = Year + "-" + Month + "-" + Day;

	$("#Admission_Date").val(CurrentDate);

	$("#Exam_Details_Get_Btn").on("click", function () {
		let emptyFields = [];

		let Department = $("#Department").val();
		let Course_Type = $("#Course_Type").val();
		let Batch = $("#Batch").val();
		let Course = $("#Course").val();
		let Semester = $("#Semester").val();
		let Exam_Type = $("#Exam_Type").val();

		if (!Department) emptyFields.push("Department");
		if (!Course_Type) emptyFields.push("Course Type");
		if (!Batch) emptyFields.push("Batch");
		if (!Course) emptyFields.push("Course");
		if (!Semester) emptyFields.push("Semester");
		if (!Exam_Type) emptyFields.push("Exam Type");

		if (emptyFields.length > 0) {
			showToastList(emptyFields);
			return;
		}

		$.ajax({
			url: baseurl + "Exam_Schedule/Exam_Details_Get",
			type: "POST",
			data: {
				Department,
				Course_Type,
				Course,
				Batch,
				Semester,
				Exam_Type,
			},
			success: function (response) {
				var ResponseData = JSON.parse(response);
				var Exam_Details_Get = ResponseData.Exam_Details_With_Schedule;

				var tbody = "";

				Exam_Details_Get.forEach(function (item, index) {
					var examDate = item.Date ? item.Date : "";
					var session = item.Session ? item.Session : "";

					tbody += `
            <tr 
                data-subject-code="${item.Subject_Code}"
                data-subject-name="${item.Subject_Name}"
            >
                <td>${index + 1}</td>
                <td>${item.Subject_Name}</td>
                <td>${item.Subject_Code}</td>
                <td>
                    <input type="date" class="form-control exam-date" value="${examDate}">
                </td>
                <td>
                    <select class="form-control exam-session">
                        <option value="">Select Session</option>
                        <option value="Morning" ${
													session === "Morning" ? "selected" : ""
												}>Morning</option>
                        <option value="Afternoon" ${
													session === "Afternoon" ? "selected" : ""
												}>Afternoon</option>
                    </select>
                </td>
            </tr>
        `;
				});

				$("#Exam_Schedule_Table tbody").html(tbody);
				$("#Exam_Schedule_Table_Container").show();
			},
		});
	});

	let debounceTimer = null;

	$(document).on("change", ".exam-date, .exam-session", function () {
		let row = $(this).closest("tr");

		let Department = $("#Department").val();
		let Course_Type = $("#Course_Type").val();
		let Batch = $("#Batch").val();
		let Course = $("#Course").val();
		let Semester = $("#Semester").val();
		let Exam_Type = $("#Exam_Type").val();

		if (
			!Department ||
			!Course_Type ||
			!Batch ||
			!Course ||
			!Semester ||
			!Exam_Type
		) {
			showToastList(["Fill all filters"]);
			return;
		}

		let Subject_Code = row.data("subject-code");
		let Subject_Name = row.data("subject-name");

		let Exam_Date = row.find(".exam-date").val();
		let Session = row.find(".exam-session").val();

		/* ✅ RESET UI */
		row.find(".exam-date, .exam-session").removeClass("is-valid is-invalid");

		if (!Exam_Date || !Session) return;

		/* =====================================================
       ✅ SUNDAY VALIDATION
    ===================================================== */

		let selectedDate = new Date(Exam_Date);

		if (selectedDate.getDay() === 0) {
			row.find(".exam-date").addClass("is-invalid");

			swal({
				icon: "warning",
				title: "Invalid Date",
				text: "Sunday exams are not allowed",
			});

			row.find(".exam-date").val("");
			return;
		}

		/* =====================================================
       ✅ SESSION CLASH VALIDATION ⭐⭐⭐ IMPORTANT
    ===================================================== */

		let clashFound = false;

		$(".exam-date").each(function () {
			let r = $(this).closest("tr");

			if (r[0] === row[0]) return;

			let rDate = r.find(".exam-date").val();
			let rSession = r.find(".exam-session").val();

			if (rDate === Exam_Date && rSession === Session) {
				clashFound = true;

				r.find(".exam-date, .exam-session").addClass("is-invalid");
			}
		});

		if (clashFound) {
			row.find(".exam-date, .exam-session").addClass("is-invalid");

			swal({
				icon: "error",
				title: "Session Clash",
				text: `Only one subject allowed for ${Session} session on this date`,
			});

			return;
		}

		/* =====================================================
       ✅ SAVE WITH FAST DEBOUNCE
    ===================================================== */

		clearTimeout(debounceTimer);

		debounceTimer = setTimeout(() => {
			SaveExam(row, {
				Department,
				Course_Type,
				Batch,
				Course,
				Semester,
				Exam_Type,
				Subject_Code,
				Subject_Name,
				Exam_Date,
				Session,
			});
		}, 250);
	});

	function SaveExam(row, payload) {
		$.ajax({
			url: baseurl + "Exam_Schedule/Exam_Schedule_Save",
			type: "POST",
			dataType: "json",
			data: payload,

			success: function (res) {
				if (res.Exam_Schedule_Save === "duplicate") {
					row.find(".exam-date, .exam-session").addClass("is-invalid");

					swal({
						icon: "warning",
						title: "Already Assigned",
						text: "This subject exam already scheduled",
					});

					return;
				}

				/* ✅ SUCCESS */
				row.find(".exam-date, .exam-session").addClass("is-valid");

				row.addClass("row-success");

				setTimeout(() => row.removeClass("row-success"), 400);
			},

			error: function () {
				swal({
					icon: "error",
					title: "Server Error",
					text: "Unable to save exam schedule",
				});
			},
		});
	}

	let Page_Name = $("#Page_Name").val();

	if (Page_Name == "Student_Mark_Entry_Page") {
		$.ajax({
			url: baseurl + "Approve/Department",
			type: "POST",
			success: function (response) {
				var ResponseData = JSON.parse(response);

				let Department_Details = ResponseData.Department;

				$("#Course_Instructor_Department").append(
					`<option value="">Select Department</option>`,
				);

				Department_Details.forEach(function (item) {
					$("#Course_Instructor_Department").append(
						`<option value="${item.Department}">${item.Department}</option>`,
					);
				});
			},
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
							`<option value="${item.Course}">${item.Course}</option>`,
						);
					});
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
				url: baseurl + "Approve/Get_Added_Subjects",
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
					var Get_Added_Subject = ResponseData.Get_Added_Subjects;

					$("#Subject_Name").empty();
					$("#Subject_Name").append(`<option value="">Select Subject</option>`);

					Get_Added_Subject.forEach(function (item) {
						$("#Subject_Name").append(
							`<option value="${item.Subject_Code}">${item.Subject_Name}</option>`,
						);
					});
				},
			});
		});

		$("#Subject_Name").on("change", function () {
			$("#Subject_Code").val();
			$("#Subject_Credit").val();
			$("#Subject_Type").val();
			$("#Min_Pass_Mark").val();

			let Department = $("#Department").val();
			let Course_Type = $("#Course_Type").val();
			let Batch = $("#Batch").val();
			let Course = $("#Course").val();
			let Semester = $("#Semester").val();
			let Subject_Code = $("#Subject_Name").val();

			$.ajax({
				url: baseurl + "Approve/Get_Added_Subjects_Details",
				type: "POST",
				data: {
					Department,
					Course_Type,
					Batch,
					Course,
					Semester,
					Subject_Code,
				},

				success: function (response) {
					var ResponseData = JSON.parse(response);
					var Get_Added_Subjects_Detail =
						ResponseData.Get_Added_Subjects_Details[0];

					$("#Subject_Code").val();
					$("#Subject_Credit").val();
					$("#Subject_Type").val();
					$("#Min_Pass_Mark").val();

					$("#Subject_Code").val(Get_Added_Subjects_Detail.Subject_Code);
					$("#Subject_Credit").val(Get_Added_Subjects_Detail.Subject_Credit);
					$("#Subject_Type").val(Get_Added_Subjects_Detail.Subject_Type);
					$("#Min_Pass_Mark").val(Get_Added_Subjects_Detail.Min_Pass_Mark);
				},
			});
		});

		$("#Exam_Student_List_Btn").on("click", function () {
			let emptyFields = [];

			let Department = $("#Department").val();
			let Course_Type = $("#Course_Type").val();
			let Batch = $("#Batch").val();
			let Course = $("#Course").val();
			let Section = $("#Section").val();
			let Semester = $("#Semester").val();
			let Exam_Type = $("#Exam_Type").val();
			let Subject_Code = $("#Subject_Code").val();
			let Subject_Name = $("#Subject_Name").val();
			let Subject_Credit = $("#Subject_Credit").val();
			let Subject_Type = $("#Subject_Type").val();
			let Min_Pass_Mark = $("#Min_Pass_Mark").val();

			if (!Department) emptyFields.push("Department");
			if (!Course_Type) emptyFields.push("Course Type");
			if (!Batch) emptyFields.push("Batch");
			if (!Course) emptyFields.push("Course");
			if (!Semester) emptyFields.push("Semester");
			if (!Exam_Type) emptyFields.push("Exam Type");
			if (!Subject_Code) emptyFields.push("Subject Name");
			if (!Section) emptyFields.push("Section");

			if (emptyFields.length > 0) {
				showToastList(emptyFields);
				return;
			}

			$.ajax({
				url: baseurl + "Exam_Schedule/Student_Mark_Entry_Save",
				type: "POST",
				data: {
					Department,
					Course_Type,
					Batch,
					Course,
					Section,
					Semester,
					Exam_Type,
					Subject_Code,
					Subject_Name,
					Subject_Credit,
					Subject_Type,
					Min_Pass_Mark,
				},
				success: function (response) {
					var ResponseData = JSON.parse(response);
					var Student_Mark_List =
						ResponseData.Student_Mark_Entry_Save.Student_Mark_List;

					var tbody = "";

					Student_Mark_List.forEach(function (item, index) {
						// Check if mark is 'AB' to make input readonly
						var readonlyAttr = item.Mark == "AB" ? "readonly" : "";

						tbody += `
        <tr>
            <td style="text-align:center;">${index + 1}</td>
            <td style="text-align:center;">${item.Roll_No || ""}</td>
            <td style="text-align:left;">${item.Student_Name || ""}</td>
            <td style="text-align:center;">${item.Section || ""}</td>
            <td style="text-align:center;">${item.Semester || ""}</td>
            <td style="text-align:center;">${item.Exam_Type || ""}</td>
            <td style="text-align:center;">
                <input type="text" class="form-control mark-input" value="${
									item.Mark || ""
								}" 
                       data-student-id="${item.Student_ID}" 
                       data-subject-code="${item.Subject_Code}" 
                       style="width:80px; text-align:center;"
                       ${readonlyAttr}>
            </td>
            <td style="text-align:center;">${item.Attendance_Status || ""}</td>
            <td style="white-space:nowrap; overflow:hidden; text-overflow:ellipsis; text-align:center; padding:5px;">
                <a href="javascript:void(0);" data-toggle="popover" data-html="true" data-trigger="click"
                   data-template='<div class="popover custom-popover" role="tooltip"><div class="arrow"></div><h3 class="popover-header"></h3><div class="popover-body"></div></div>'
                   data-content="
                       <strong>Created By:</strong> ${item.CreatedBy || "-"}<br>
                       <strong>Created Time:</strong> ${
													item.CreatedTime || "-"
												}<br>
                       <strong>Updated By:</strong> ${item.UpdatedBy || "-"}<br>
                       <strong>Updated Time:</strong> ${
													item.UpdatedTime || "-"
												}<br>"
                   title="Information"
                   style="color:#17a2b8; font-size:20px;">
                    <i class="fa fa-info-circle"></i>
                </a>
            </td>
        </tr>
    `;
					});

					$("#Student_Mark_Entry_Table tbody").html(tbody);
					$("#Student_Mark_Entry_Table_Container").show();
					$('[data-toggle="popover"]').popover();
				},
			});
		});

		let debounceTimeout;
		$(document).on("keyup", ".mark-input", function () {
			const input = $(this);
			clearTimeout(debounceTimeout);
			debounceTimeout = setTimeout(() => {
				var row = input.closest("tr");
				var Student_ID = input.data("student-id");
				var Subject_Code = input.data("subject-code");
				var Mark = input.val();

				if (Mark === "") return;

				$.ajax({
					url: baseurl + "Exam_Schedule/Save_Student_Marks",
					type: "POST",
					data: {
						Department: $("#Department").val(),
						Course_Type: $("#Course_Type").val(),
						Batch: $("#Batch").val(),
						Course: $("#Course").val(),
						Section: $("#Section").val(),
						Semester: $("#Semester").val(),
						Exam_Type: $("#Exam_Type").val(),
						Subject_Code: Subject_Code,
						Student_ID: Student_ID,
						Mark: Mark,
					},
					success: function (response) {
						var res = JSON.parse(response);
						if (res.status) {
							row.css("background-color", "#d4edda");
							setTimeout(() => row.css("background-color", ""), 500);
						} else {
							alert("Error saving mark: " + res.message);
						}
					},
					error: function (xhr, status, error) {
						console.error("AJAX Error:", error);
						alert("An error occurred while saving the mark.");
					},
				});
			}, 500);
		});
	} else if (Page_Name == "Student_Mark_Report_Page") {
		$.ajax({
			url: baseurl + "Approve/Department",
			type: "POST",
			success: function (response) {
				var ResponseData = JSON.parse(response);

				let Department_Details = ResponseData.Department;

				$("#Course_Instructor_Department").append(
					`<option value="">Select Department</option>`,
				);

				Department_Details.forEach(function (item) {
					$("#Course_Instructor_Department").append(
						`<option value="${item.Department}">${item.Department}</option>`,
					);
				});
			},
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
							`<option value="${item.Course}">${item.Course}</option>`,
						);
					});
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
				url: baseurl + "Approve/Get_Added_Subjects",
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
					var Get_Added_Subject = ResponseData.Get_Added_Subjects;

					$("#Subject_Name").empty();
					$("#Subject_Name").append(`<option value="">Select Subject</option>`);

					Get_Added_Subject.forEach(function (item) {
						$("#Subject_Name").append(
							`<option value="${item.Subject_Code}">${item.Subject_Name}</option>`,
						);
					});
				},
			});
		});

		$("#Subject_Name").on("change", function () {
			$("#Subject_Code").val();
			$("#Subject_Credit").val();
			$("#Subject_Type").val();
			$("#Min_Pass_Mark").val();

			let Department = $("#Department").val();
			let Course_Type = $("#Course_Type").val();
			let Batch = $("#Batch").val();
			let Course = $("#Course").val();
			let Semester = $("#Semester").val();
			let Subject_Code = $("#Subject_Name").val();

			$.ajax({
				url: baseurl + "Approve/Get_Added_Subjects_Details",
				type: "POST",
				data: {
					Department,
					Course_Type,
					Batch,
					Course,
					Semester,
					Subject_Code,
				},

				success: function (response) {
					var ResponseData = JSON.parse(response);
					var Get_Added_Subjects_Detail =
						ResponseData.Get_Added_Subjects_Details[0];

					$("#Subject_Code").val();
					$("#Subject_Credit").val();
					$("#Subject_Type").val();
					$("#Min_Pass_Mark").val();

					$("#Subject_Code").val(Get_Added_Subjects_Detail.Subject_Code);
					$("#Subject_Credit").val(Get_Added_Subjects_Detail.Subject_Credit);
					$("#Subject_Type").val(Get_Added_Subjects_Detail.Subject_Type);
					$("#Min_Pass_Mark").val(Get_Added_Subjects_Detail.Min_Pass_Mark);
				},
			});
		});
	}

	$("#Exam_Student_List_Btn").on("click", function () {
		let Course_Type = $("#Course_Type").val();
		let Batch = $("#Batch").val();
		let Course = $("#Course").val();
		let Semester = $("#Semester").val();
		let Section = $("#Section").val();
		let Subject_Code = $("#Subject_Code").val();

		if (
			!Course_Type ||
			!Batch ||
			!Course ||
			!Semester ||
			!Section ||
			!Subject_Code
		) {
			alert("Please select all fields before clicking View");
			return;
		}

		$.ajax({
			url: baseurl + "Exam_Schedule/Get_Student_Mark_Report",
			type: "POST",
			data: {
				Course_Type,
				Batch,
				Course,
				Semester,
				Section,
				Subject_Code,
			},

			success: function (response) {
				let ResponseData = JSON.parse(response);
				let Student_Mark_Report = ResponseData.Student_Mark_Report;

				if (
					!Array.isArray(Student_Mark_Report) ||
					Student_Mark_Report.length === 0
				) {
					alert("No records found");
					return;
				}

				let tbody = "";
				let sno = 1;

				Student_Mark_Report.forEach(function (row) {
					let internal1 =
						row.Internal_I !== null && row.Internal_I !== ""
							? parseInt(row.Internal_I)
							: "";

					let internal2 =
						row.Internal_II !== null && row.Internal_II !== ""
							? parseInt(row.Internal_II)
							: "";

					let model =
						row.Model !== null && row.Model !== "" ? parseInt(row.Model) : "";

					let markArray = [];

					if (typeof internal1 === "number") markArray.push(internal1);
					if (typeof internal2 === "number") markArray.push(internal2);
					if (typeof model === "number") markArray.push(model);

					markArray.sort((a, b) => b - a);

					let H1 = markArray[0] ?? "-";
					let H2 = markArray[1] ?? "-";

					let Total =
						typeof H1 === "number" && typeof H2 === "number"
							? ((H1 + H2) / 2).toFixed(2)
							: "-";

					tbody += `
            <tr>
    <td style="white-space:nowrap;overflow:hidden;text-overflow:ellipsis;text-align:center;" class="text-center">${sno++}</td>
    <td style="white-space:nowrap;overflow:hidden;text-overflow:ellipsis;text-align:center;" class="text-center">${row.Roll_No}</td>
    <td style="white-space:nowrap;overflow:hidden;text-overflow:ellipsis;text-align:center;">${row.Student_Name}</td>
    <td style="white-space:nowrap;overflow:hidden;text-overflow:ellipsis;text-align:center;" class="text-center">${row.Section}</td>
    <td style="white-space:nowrap;overflow:hidden;text-overflow:ellipsis;text-align:center;">${row.Subject_Name}</td>
    <td style="white-space:nowrap;overflow:hidden;text-overflow:ellipsis;text-align:center;" class="text-center">${internal1}</td>
    <td style="white-space:nowrap;overflow:hidden;text-overflow:ellipsis;text-align:center;" class="text-center">${internal2}</td>
    <td style="white-space:nowrap;overflow:hidden;text-overflow:ellipsis;text-align:center;" class="text-center">${model}</td>
    <td style="white-space:nowrap;overflow:hidden;text-overflow:ellipsis;text-align:center;" class="text-center"><strong>${H1}</strong></td>
    <td style="white-space:nowrap;overflow:hidden;text-overflow:ellipsis;text-align:center;" class="text-center"><strong>${H2}</strong></td>
    <td style="white-space:nowrap;overflow:hidden;text-overflow:ellipsis;text-align:center;" class="text-center"><strong>${Total}</strong></td>
</tr>

        `;
				});

				$("#Student_Mark_Report_Table tbody").html(tbody);
				$("#Student_Mark_Report_Table_Container").show();
			},
		});
	});

	$("#Get_Student_Mark_Analysis_btn").on("click", function () {
		let Course_Type = $("#Course_Type").val();
		let Batch = $("#Batch").val();
		let Course = $("#Course").val();
		let Semester = $("#Semester").val();
		let Section = $("#Section").val();
		let Exam_Type = $("#Exam_Type").val();
		if (
			!Course_Type ||
			!Batch ||
			!Course ||
			!Semester ||
			!Section ||
			!Exam_Type
		) {
			alert("Please select all fields before clicking View");
			return;
		}

		$.ajax({
			url: baseurl + "Exam_Schedule/Get_Student_Mark_Analysis",
			type: "POST",
			data: {
				Course_Type,
				Batch,
				Course,
				Semester,
				Section,
				Exam_Type,
			},

			success: function (response) {
				let ResponseData = JSON.parse(response);
				let data = ResponseData.Student_Mark_Analysis;

				if (!Array.isArray(data) || data.length === 0) {
					alert("No records found");
					return;
				}

				let Selected_Exam = $("#Exam_Type").val();
				let markField = "";
				let attField = "";

				if (Selected_Exam === "Internal I") {
					markField = "Internal_I";
					attField = "Internal_I_Att";
				} else if (Selected_Exam === "Internal II") {
					markField = "Internal_II";
					attField = "Internal_II_Att";
				} else if (Selected_Exam === "Model") {
					markField = "Model";
					attField = "Model_Att";
				}

				let subjectMap = {};
				let passMarkMap = {};
				let instructorMap = {};

				data.forEach((row) => {
					if (!subjectMap[row.Subject_Code]) {
						subjectMap[row.Subject_Code] = row.Subject_Name;
						passMarkMap[row.Subject_Code] = parseInt(row.Pass_Mark ?? 30);
						instructorMap[row.Subject_Code] = row.Course_Instructor_Name ?? "";
					}
				});

				let subjectTable = `
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th style="width:60px;">S.No</th>
                    <th>Subject Name</th>
                </tr>
            </thead>
            <tbody>
    `;

				let sNo = 1;
				Object.entries(subjectMap).forEach(([code, name]) => {
					subjectTable += `
            <tr>
                <td>${sNo++}</td>
                <td>${code} - ${name}</td>
            </tr>
        `;
				});

				subjectTable += `</tbody></table>`;

				let students = {};

				data.forEach((row) => {
					if (!students[row.Roll_No]) {
						students[row.Roll_No] = {
							Roll_No: row.Roll_No,
							Name: row.Student_Name,
							marks: {},
						};
					}

					let mark = "";
					if (row.Internal_I_Att === "AB") {
						mark = "AB";
					} else if (row[markField] !== null && row[markField] !== undefined) {
						mark = row[markField];
					}

					students[row.Roll_No].marks[row.Subject_Code] = mark;
				});

				let analysisTable = `
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th style="width:60px;">S.No</th>
                    <th>Roll No</th>
                    <th>Name</th>
    `;

				Object.keys(subjectMap).forEach((code) => {
					analysisTable += `<th style="text-align:center;">${code}</th>`;
				});

				analysisTable += `</tr></thead><tbody>`;

				let rowNo = 1;
				Object.values(students).forEach((stu) => {
					analysisTable += `
            <tr>
                <td>${rowNo++}</td>
                <td>${stu.Roll_No}</td>
                <td>${stu.Name}</td>
        `;

					Object.keys(subjectMap).forEach((code) => {
						let val = stu.marks[code] ?? "";
						analysisTable += `<td style="text-align:center;">${val}</td>`;
					});

					analysisTable += `</tr>`;
				});

				analysisTable += `</tbody></table>`;

				let summary = {};
				let totalStudents = Object.keys(students).length;

				Object.keys(subjectMap).forEach((code) => {
					summary[code] = {
						roll: totalStudents,
						absent: 0,
						present: 0,
						pass: 0,
						fail: 0,
					};
				});

				Object.values(students).forEach((stu) => {
					Object.keys(subjectMap).forEach((code) => {
						let val = stu.marks[code];
						let passMark = passMarkMap[code];

						if (val === "AB") {
							summary[code].absent++;
						} else if (val !== "") {
							summary[code].present++;

							let m = parseInt(val);
							if (!isNaN(m)) {
								if (m >= passMark) summary[code].pass++;
								else summary[code].fail++;
							}
						}
					});
				});

				Object.keys(summary).forEach((code) => {
					summary[code].present = summary[code].roll - summary[code].absent;
				});

				let summaryTable = `
        <table class="table table-bordered table-striped mt-4">
            <thead>
                <tr>
                    <th style="width:60px;">S.No</th>
                    <th>Description</th>
    `;

				Object.keys(subjectMap).forEach((code) => {
					summaryTable += `<th style="text-align:center;">${code}</th>`;
				});

				summaryTable += `</tr></thead><tbody>`;

				let rows = [
					"NO ON ROLL",
					"NO PRESENT",
					"NO ABSENT",
					"NO PASS",
					"NO FAIL",
					"PASS PERCENTAGE",
					"COURSE INSTRUCTOR",
				];

				rows.forEach((label, i) => {
					summaryTable += `
            <tr>
                <td>${i + 1}</td>
                <td>${label}</td>
        `;

					Object.keys(subjectMap).forEach((code) => {
						let value = "";

						switch (label) {
							case "NO ON ROLL":
								value = summary[code].roll;
								break;
							case "NO PRESENT":
								value = summary[code].present;
								break;
							case "NO ABSENT":
								value = summary[code].absent;
								break;
							case "NO PASS":
								value = summary[code].pass;
								break;
							case "NO FAIL":
								value = summary[code].fail;
								break;
							case "PASS PERCENTAGE":
								value =
									summary[code].present === 0
										? "0%"
										: Math.round(
												(summary[code].pass / summary[code].present) * 100,
											) + "%";
								break;
							case "COURSE INSTRUCTOR":
								value = instructorMap[code];
								break;
						}

						summaryTable += `<td style="text-align:center;">${value}</td>`;
					});

					summaryTable += `</tr>`;
				});

				summaryTable += `</tbody></table>`;

				$("#Student_Mark_Entry_Table_Container").show();
				$("#Student_Mark_Entry_Table_Container").html(
					subjectTable + "<br>" + analysisTable + "<br>" + summaryTable,
				);
			},
		});
	});
});
