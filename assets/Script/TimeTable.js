$(document).ready(function () {
	var Today = new Date();
	var Day = ("0" + Today.getDate()).slice(-2);
	var Month = ("0" + (Today.getMonth() + 1)).slice(-2);
	var Year = Today.getFullYear();
	var CurrentDate = Year + "-" + Month + "-" + Day;

	$("#Date").val(CurrentDate);

	$("#Stu_TimeTable_List").hide();

	$("#TimeTable_List").on("click", function () {
		$("#Stu_TimeTable_List").show();

		let Class = $("#Class").val();
		let Batch = $("#Batch").val();
		let Section = $("#Section").val();

		$.ajax({
			url: baseurl + "TimeTable/Student_Timetable_Data",
			type: "POST",
			data: { Class, Batch, Section },
			dataType: "json",

			success: function (res) {
				// ========= SUBJECT OPTIONS ============
				let subjects = res.Cls_Subject || [];
				let options = `<option value="">Select</option>`;

				$.each(subjects, function (i, sub) {
					options += `<option value="${sub.SubjectCode}">${sub.SubjectName}</option>`;
				});

				$(".timetable-select").html(options);

				// ========= SAVED DATA FILLING =========
				let saved = res.Student_timetable || [];

				saved.forEach((row, rowIndex) => {
					let tr = $("tbody tr").eq(rowIndex);

					tr.find(".period1").val(row.Period1);
					tr.find(".period2").val(row.Period2);
					tr.find(".period3").val(row.Period3);
					tr.find(".period4").val(row.Period4);
					tr.find(".period5").val(row.Period5);
					tr.find(".period6").val(row.Period6);
				});
			},
		});
	});

	// =========================
	// SAVE STUDENT TIMETABLE
	// =========================
	$("#Assign_TimeTable").on("click", function () {
		let Class = $("#Class").val();
		let Batch = $("#Batch").val();
		let Section = $("#Section").val();

		if (!Class || !Batch || !Section) {
			alert("Please select Class, Batch and Section!");
			return;
		}

		let timetable = [];

		$("tbody tr").each(function (i, row) {
			let day_name = "Day-" + (i + 1);

			// Loop all selects inside a day row
			$(row)
				.find("select")
				.each(function () {
					let id = $(this).attr("id"); // example: day1-hour2
					let sub_code = $(this).val(); // subject code
					let subject = $(this).find("option:selected").text();

					if (!sub_code || sub_code === "0") return; // skip empty

					let match = id.match(/hour(\d+)/);
					if (!match) return;

					let hour_no = match[1]; // 1,2,3...
					let hour_column = "HOUR_" + hour_no;

					timetable.push({
						Day: day_name,
						Hour: hour_column,
						Subject: subject,
						Sub_Code: sub_code,
					});
				});
		});

		$.ajax({
			url: baseurl + "TimeTable/Save_Student_Timetable",
			type: "POST",
			data: { Class, Batch, Section, timetable },
			dataType: "json",
			success: function (res) {
				if (res.status === "success") {
					alert("TimeTable saved successfully!");
				} else {
					alert("Failed: " + res.message);
				}
			},
		});
	});

	function Load_TimeTable() {
		let Class = $("#Class").val();
		let Batch = $("#Batch").val();
		let Section = $("#Section").val();

		$.ajax({
			url: baseurl + "TimeTable/Get_Student_Timetable",
			type: "POST",
			data: { Class, Batch, Section },
			dataType: "json",
			success: function (data) {
				data.forEach(function (row) {
					// Day-01 → 1
					let dayNumber = parseInt(row.DAY.replace("Day-", ""));

					let hourColumns = [
						"HOUR_1",
						"HOUR_2",
						"HOUR_3",
						"HOUR_4",
						"HOUR_5",
						"HOUR_6",
						"HOUR_7",
						"HOUR_8",
					];

					hourColumns.forEach((h) => {
						let value = row[h]; // actual subject code

						if (value && value !== "") {
							let hour_no = h.split("_")[1];

							// Your HTML pattern → day1-hour1
							let select_id = `#day${dayNumber}-hour${hour_no}`;

							// 👉 check value inside dropdown exists
							let exists = $(
								select_id + " option[value='" + value + "']"
							).length;

							console.log(
								"Select:",
								select_id,
								"Set:",
								value,
								"Exists:",
								exists
							);

							// 👉 this will select the value in dropdown
							$(select_id).val(value);
						}
					});
				});
			},
		});
	}

	$("#Class, #Batch, #Section").change(function () {
		Load_TimeTable();
	});

	$("#Hour").on("change", function () {
		var Class = $("#Class").val();
		var Batch = $("#Batch").val();
		var Section = $("#Section").val();
		var Date = $("#Date").val();
		var Day_Order = $("#Day_Order").val();
		var Hour = $(this).val();

		if (!Class || !Batch || !Section || !Date || !Day_Order || !Hour) return;

		$.ajax({
			url: baseurl + "TimeTable/Get_Mentor",
			type: "POST",
			data: {
				Class: Class,
				Batch: Batch,
				Section: Section,
				Date: Date,
				Day_Order: Day_Order,
				Hour: Hour,
			},
			success: function (response) {
				var responseData = JSON.parse(response);

				// fill subject + mentor name
				var Subject = "";
				var Faculty_Name = "";

				if (responseData.get_mentor_list.length > 0) {
					Subject = responseData.get_mentor_list[0].Subject;
					Faculty_Name = responseData.get_mentor_list[0].Course_Mentor_Name;
				}

				$("#Subject").val(Subject);
				$("#Faculty_Name").val(Faculty_Name);

				// Fill Mentor Department select
				$("#Mentor_Dept")
					.empty()
					.append('<option value="">Select Department</option>');

				if (responseData.Course_Mentor_Departments.length > 0) {
					$.each(responseData.Course_Mentor_Departments, function (i, dept) {
						$("#Mentor_Dept").append(
							'<option value="' +
								dept.Faculty_Department +
								'">' +
								dept.Faculty_Department +
								"</option>"
						);
					});

					// select first department by default
					// $("#Mentor_Dept").val(responseData.Course_Mentor_Departments[0].Faculty_Department);
				}
			},
		});
	});

	$("#Mentor_Dept").on("change", function () {
		let selectedDept = $(this).val();
		if (!selectedDept) return;

		$.ajax({
			url: baseurl + "TimeTable/Get_Mentor_By_Department",
			type: "POST",
			data: { Department: selectedDept },
			success: function (response) {
				let mentors = JSON.parse(response);

				$("#Mentor_Name").empty();
				$("#Mentor_Name").append('<option value="">Select Mentor</option>');

				if (mentors.length > 0) {
					$.each(mentors, function (i, m) {
						$("#Mentor_Name").append(
							'<option value="' +
								m.Faculty_Name +
								'">' +
								m.Faculty_Name +
								"</option>"
						);
					});
				} else {
					$("#Mentor_Name").append(
						'<option value="">No Mentors Found</option>'
					);
				}

				$("#Mentor_Name").trigger("change");
			},
		});
	});

	$("#Assign_Substitution").on("click", function () {
		var Batch = $("#Batch").val();
		var Class = $("#Class").val();
		var Section = $("#Section").val();
		var Hour = $("#Hour").val();
		var Date = $("#Date").val();
		var Day_Order = $("#Day_Order").val();
		var Subject = $("#Subject").val();
		var Absent_Mentor = $("#Faculty_Name").val();
		var Course_Mentor_Department = $("#Mentor_Dept").val();
		var Course_Mentor = $("#Mentor_Name").val();

		if (
			!Batch ||
			!Class ||
			!Section ||
			!Hour ||
			!Date ||
			!Day_Order ||
			!Subject ||
			!Absent_Mentor
		) {
			Swal.fire("Warning!", "Please fill all required fields!", "warning");
			return;
		}

		$.ajax({
			url: baseurl + "TimeTable/Create_Substitution",
			type: "POST",
			data: {
				Batch: Batch,
				Class: Class,
				Section: Section,
				Hour: Hour,
				Date: Date,
				Day_Order: Day_Order,
				Subject: Subject,
				Absent_Mentor: Absent_Mentor,
				Course_Mentor_Department: Course_Mentor_Department,
				Course_Mentor: Course_Mentor,
			},
			success: function (response) {
				var result = JSON.parse(response);

				if (result === "Inserted") {
					swal({
						title: "Success!",
						text: "Substitution added successfully!",
						icon: "success",
					}).then(() => {
						window.location.reload();
					});
				} else if (result === "Updated") {
					swal({
						title: "Updated!",
						text: "Substitution updated successfully!",
						icon: "success",
					}).then(() => {
						window.location.reload();
					});
				} else if (result === "FACULTY_NOT_FOUND") {
					swal({
						title: "Faculty Not Found!",
						text: "Faculty ID does not match.",
						icon: "warning",
					});
				} else if (result === "ASSIGN_MENTOR_NOT_FOUND") {
					swal({
						title: "Mentor Not Found!",
						text: "Assigned mentor details missing.",
						icon: "warning",
					});
				} else {
					swal({
						title: "Error!",
						text: "Something went wrong!",
						icon: "error",
					});
				}
			},
		});
	});

$(document).ready(function () {
		loadSemester();
	});

	function loadSemester() {
		$("#Semester").empty();
		$("#Semester").append('<option value="">Select Semester</option>');

		$.ajax({
			url: baseurl + "Student_Attendance/Semester",
			type: "POST",
			dataType: "json",
			success: function (response) {
				console.log(response);

				if (response.status == true && response.Semester_Details.length > 0) {
					let uniqueSemesters = new Set();

					response.Semester_Details.forEach(function (item) {
						if (!uniqueSemesters.has(item.Semester)) {
							uniqueSemesters.add(item.Semester);

							$("#Semester").append(
								`<option value="${item.Semester}">
                                ${item.Semester}
                             </option>`,
							);
						}
					});
				} else {
					$("#Semester").append('<option value="">No Semester Found</option>');
				}
			},
			error: function (xhr) {
				console.error("AJAX Error:", xhr.responseText);
			},
		});
	}
	

	$("#Student_TimeTable_View_Btn").click(function () {
		var semester = $("#Semester").val();

		if (semester == "") {
			Swal.fire("Please Select Semester");
			return;
		}

		$.ajax({
			url: baseurl + "TimeTable/getStudentTimeTable",
			type: "POST",
			data: { Semester: semester },
			dataType: "json",
			success: function (response) {
			
				if (!response || response.length === 0) {
					$("#mark_report_body").html("");
					$("#Student_Mark_View").hide();

					swal({
						icon: "info",
						title: "No Data Found",
						text: "No timetable available for selected semester",
					});

					return;
				}

				var groupedData = {};

				$.each(response, function (key, val) {
					if (!groupedData[val.Day]) {
						groupedData[val.Day] = {
							Hour1: "",
							Hour2: "",
							Hour3: "",
							Hour4: "",
							Hour5: "",
							Hour6: "",
						};
					}

					if (val.Hour1)
						groupedData[val.Day].Hour1 =
							val.Hour1 + "<br><small>" + val.Subject_Name + "</small>";

					if (val.Hour2)
						groupedData[val.Day].Hour2 =
							val.Hour2 + "<br><small>" + val.Subject_Name + "</small>";

					if (val.Hour3)
						groupedData[val.Day].Hour3 =
							val.Hour3 + "<br><small>" + val.Subject_Name + "</small>";

					if (val.Hour4)
						groupedData[val.Day].Hour4 =
							val.Hour4 + "<br><small>" + val.Subject_Name + "</small>";

					if (val.Hour5)
						groupedData[val.Day].Hour5 =
							val.Hour5 + "<br><small>" + val.Subject_Name + "</small>";

					if (val.Hour6)
						groupedData[val.Day].Hour6 =
							val.Hour6 + "<br><small>" + val.Subject_Name + "</small>";
				});

				var html = "";

				$.each(groupedData, function (day, hours) {
					html += "<tr>";
					html += "<td>" + day + "</td>";
					html += "<td>" + (hours.Hour1 || "-") + "</td>";
					html += "<td>" + (hours.Hour2 || "-") + "</td>";
					html += "<td>" + (hours.Hour3 || "-") + "</td>";
					html += "<td>" + (hours.Hour4 || "-") + "</td>";
					html += "<td>" + (hours.Hour5 || "-") + "</td>";
					html += "<td>" + (hours.Hour6 || "-") + "</td>";
					html += "</tr>";
				});

				$("#mark_report_body").html(html);
				$("#Student_Mark_View").removeClass("d-none");

				if ($.fn.DataTable.isDataTable("#Student_Mark_View_Table")) {
						$("#Student_Mark_View_Table").DataTable().destroy();
					}
					$("#Student_Mark_View_Table").DataTable({
						scrollX: true,
						pageLength: 25,
						ordering: true,
						autoWidth: false,
					});


				$("#Student_Mark_View").show();
			},
		});
	});




});
