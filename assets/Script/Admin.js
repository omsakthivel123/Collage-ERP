$(document).ready(function () {
	$.ajax({
		url: baseurl + "Admin/Department",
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

	$("#Department").on("change", function () {
		let Department = $("#Department").val();

		$.ajax({
			url: baseurl + "Admin/Faculty_Details",
			type: "POST",
			data: {
				Department,
			},
			success: function (response) {
				var ResponseData = JSON.parse(response);

				let Faculty_Details = ResponseData.Faculty_Details;

				$("#Faculty").empty();
				$("#Faculty").append(`<option value="">Select Faculty</option>`);

				Faculty_Details.forEach(function (item) {
					$("#Faculty").append(
						`<option value="${item.Faculty_ID}">${item.FirstName}.${item.Initial}</option>`
					);
				});
			},
		});
	});

	$("#Assign_HOD_Btn").on("click", function (e) {
		let emptyFields = [];

		let Department = $("#Department").val();
		let Faculty_ID = $("#Faculty").val();

		if (!Department) emptyFields.push("Department");
		if (!Faculty_ID) emptyFields.push("Faculty");

		if (emptyFields.length > 0) {
			e.preventDefault();
			showToastList(emptyFields);
			return false;
		}

		$.ajax({
			url: baseurl + "Admin/Assign_Faculty",
			type: "POST",
			data: {
				Department: Department,
				Faculty_ID: Faculty_ID,
			},
			success: function (response) {
				var ResponseData = JSON.parse(response);
				let Assign_Faculty = ResponseData.Assign_Faculty;

				if (Assign_Faculty == "success") {
					swal({
						type: "success",
						title: "Assigned Successfully",
						text: "Faculty assigned as HOD",
						confirmButtonColor: "#3085d6",
					}).then(function () {
						location.reload();
					});
				} else if (Assign_Faculty == "duplicate") {
					swal({
						type: "warning",
						title: "Already Assigned",
						text: "This faculty is already assigned as HOD",
						confirmButtonColor: "#f39c12",
					});
				} else {
					swal({
						type: "error",
						title: "Error",
						text: "Something went wrong",
						confirmButtonColor: "#d33",
					});
				}
			},
		});
	});

	$("#Assign_Cashier_Btn").on("click", function (e) {
		let emptyFields = [];

		let Department = $("#Department").val();
		let Faculty_ID = $("#Faculty").val();

		if (!Department) emptyFields.push("Department");
		if (!Faculty_ID) emptyFields.push("Faculty");

		if (emptyFields.length > 0) {
			e.preventDefault();
			showToastList(emptyFields);
			return false;
		}

		$.ajax({
			url: baseurl + "Admin/Save_Cashier",
			type: "POST",
			data: {
				Department: Department,
				Faculty_ID: Faculty_ID,
			},
			success: function (response) {
				var ResponseData = JSON.parse(response);
				let Assign_Faculty = ResponseData.Save_Cashier;

				if (Assign_Faculty == "success") {
					swal({
						type: "success",
						title: "Assigned Successfully",
						text: "Faculty assigned as Cashier",
						confirmButtonColor: "#3085d6",
					}).then(function () {
						location.reload();
					});
				} else if (Assign_Faculty == "duplicate") {
					swal({
						type: "warning",
						title: "Already Assigned",
						text: "This faculty is already assigned as Cashier",
						confirmButtonColor: "#f39c12",
					});
				} else {
					swal({
						type: "error",
						title: "Error",
						text: "Something went wrong",
						confirmButtonColor: "#d33",
					});
				}
			},
		});
	});




	$("#Get_Student_Mark_Analysis_btn").on("click", function () {
		let Department = $("#Department").val();
		let Course_Type = $("#Course_Type").val();
		let Batch = $("#Batch").val();
		let Course = $("#Course").val();
		let Semester = $("#Semester").val();
		let Section = $("#Section").val();
		let Exam_Type = $("#Exam_Type").val();
		if (
			!Department ||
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
			url: baseurl + "Admin/Get_Student_Mark_Analysis_Admin",
			type: "POST",
			data: {
				Department,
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
	$("#Student_List_View_Btn").on("click", function () {
		let emptyFields = [];

		let Department = $("#Department").val();
		let Course_Type = $("#Course_Type").val();
		let Batch = $("#Batch").val();
		let Course = $("#Course").val();
		let Section = $("#Section").val();

		if (!Department) emptyFields.push("Department");
		if (!Course_Type) emptyFields.push("Course Type");
		if (!Batch) emptyFields.push("Batch");
		if (!Course) emptyFields.push("Course");
		if (!Section) emptyFields.push("Section");

		if (emptyFields.length > 0) {
			showToastList(emptyFields);
			return;
		}

		$("#Student_List_downloadExcel").prop("disabled", true);

		$.ajax({
			url: baseurl + "Admin/Student_List",
			type: "POST",
			dataType: "json",
			data: { Department, Course, Batch, Course_Type, Section },

			success: function (res) {
				if (!res.status || res.data.length === 0) {
					showToastList(["No data found"]);
					return;
				}

				if ($.fn.DataTable.isDataTable("#Export_Student_List_Table")) {
					$("#Export_Student_List_Table").DataTable().clear().destroy();
				}

				let tbody = $("#Export_Student_List_Table tbody");
				tbody.empty();

				$.each(res.data, function (i, s) {
					let FullName =
						`${s.FirstName} ${s.Middle_Name ?? ""} ${s.Last_Name ?? ""}`.trim();

					tbody.append(`
                    <tr>
                        <td>${i + 1}</td>
                        <td>${s.Roll_No}</td>
                        <td>${s.Student_ID}</td>
                        <td>${FullName}</td>
                        <td>${s.Department}</td>
                        <td>${s.Course_Code} - ${s.Section}</td>
                        <td>${s.DOB ?? "-"}</td>
                    </tr>
                `);
				});

				$("#Export_Student_List_Table").DataTable({
					scrollX: true,
					pageLength: 25,
					ordering: true,
					destroy: true,
				});

				$("#Student_List_downloadExcel").prop("disabled", false);
			},
		});
	});
	$("#Student_List_downloadExcel").on("click", function () {
		let Department = $("#Department").val();
		let Course_Type = $("#Course_Type").val();
		let Batch = $("#Batch").val();
		let Course = $("#Course").val();
		let Semester = $("#Semester").val();
		let Section = $("#Section").val();

		let url =
			baseurl +
			"Admin/Student_List_Excel" +
			"?Department=" +
			encodeURIComponent(Department) +
			"&Course_Type=" +
			encodeURIComponent(Course_Type) +
			"&Batch=" +
			encodeURIComponent(Batch) +
			"&Course=" +
			encodeURIComponent(Course) +
			"&Semester=" +
			encodeURIComponent(Semester) +
			"&Section=" +
			encodeURIComponent(Section);

		window.location.href = url;
	});


$(document).ready(function () {

		$('#Report').select2({
			placeholder: "Select Report",
			width: '100%',
			closeOnSelect: false
		});

		$('#Criteria').select2({
			placeholder: "Select Criteria",
			width: '100%',
			closeOnSelect: false
		});

		$("#Level_Div").hide();

		$.ajax({
			url: baseurl + "Admin/Get_Event_Category",
			type: "POST",
			dataType: "json",
			success: function (res) {

				let dropdown = $("#Category");
				dropdown.empty();
				dropdown.append('<option value="">Select Category</option>');

				if (res.Category_List && res.Category_List.length > 0) {

					$.each(res.Category_List, function (i, item) {
						dropdown.append(
							`<option value="${item.Category}">
                            ${item.Category}
                        </option>`
						);
					});
				}

				dropdown.trigger('change');
			},
			error: function (xhr) {
				console.log("Error:", xhr.responseText);
			}
		});


		$("#Category").on("change", function () {

			let Category = $(this).val();

			$("#Sub_Category").empty();
			$("#Sub_Category").append('<option value="">Select Sub Category</option>');

			$("#Level_Div").hide();
			$("#Level").val("").trigger("change");


			if (!Category) return;

			$.ajax({
				url: baseurl + "Admin/Get_Event_Sub_Category",
				type: "POST",
				dataType: "json",
				data: { Category: Category },

				success: function (res) {

					if (res.Sub_Category_List && res.Sub_Category_List.length > 0) {

						$.each(res.Sub_Category_List, function (i, item) {
							$("#Sub_Category").append(
								`<option value="${item.Sub_Category}">
                                ${item.Sub_Category}
                            </option>`
							);
						});
					}
				}
			});

		});
		$("#Sub_Category").on("change", function () {

			let category = $("#Category").val();
			let subCategory = $(this).val();


			if (
				category === "Events" &&
				subCategory !== "" &&
				subCategory !== "Other Activities" &&
				subCategory !== "Refresher Course"
			) {
				$("#Level_Div").show();

				setTimeout(function () {
					$('#Level').select2({
						width: '100%'
					});
				}, 100);
			} else {
				$("#Level_Div").hide();
				$("#Level").val("").trigger("change");
			}


			if (category === "Events" && subCategory === "Books Authored") {

				$("#Books_Div").slideDown();


				$("#Topic").closest(".col-md-6").hide();
				$("#Name_Of_Event").closest(".col-md-6").hide();

			} else {

				$("#Books_Div").slideUp();

				$("#Title_Of_The_Book").val("");
				$("#ISSN_ISBN_No").val("");
				$("#Year_Of_Edition").val("");
				$("#Publisher_Name").val("");

				$("#Topic").closest(".col-md-6").show();
				$("#Name_Of_Event").closest(".col-md-6").show();
			}

		});


		$("#Programme_Type").on("change", function () {

			let programmeType = $(this).val();

			if (programmeType === "Organized") {


				$("#ChiefGuest_Div").slideDown();


				$("#Venue").val("Annai Veilankanni College Of Arts And Science");


				$("#Venue").prop("readonly", true);

			} else {


				$("#ChiefGuest_Div").slideUp();
				$("#Chief_Guest").val("");


				$("#Venue").val("");


				$("#Venue").prop("readonly", false);
			}

		});




	});

	$("#Save_Event").on("click", function () {

		let missingFields = [];

		let Category = $("#Category").val();
		let Sub_Category = $("#Sub_Category").val();
		let Programme_Type = $("#Programme_Type").val();
		let Participation = $("#Participation").val();
		let Event_From_Date = $("#Event_From_Date").val();
		let Event_To_Date = $("#Event_To_Date").val();
		let Venue = $("#Venue").val();
		let Name_Of_Event = $("#Name_Of_Event").val();
		let Topic = $("#Topic").val();
		let Report = $("#Report").val();
		let Criteria = $("#Criteria").val();
		let Level = $("#Level").val();

		// 🔹 Basic Required Fields
		if (!Category) missingFields.push("Category");
		if (!Sub_Category) missingFields.push("Sub Category");
		if (!Programme_Type) missingFields.push("Programme Type");
		if (!Participation) missingFields.push("Participation");
		if (!Event_From_Date) missingFields.push("Event From Date");
		if (!Event_To_Date) missingFields.push("Event To Date");
		if (!Venue) missingFields.push("Venue");
		if (!Name_Of_Event) missingFields.push("Name of the Event");
		if (!Topic) missingFields.push("Topic");
		if (!Report || Report.length === 0) missingFields.push("Report");
		if (!Criteria || Criteria.length === 0) missingFields.push("Criteria");

		// 🔹 Level Required Only If Visible
		if ($("#Level_Div").is(":visible") && !Level) {
			missingFields.push("Level");
		}

		// 🔹 Chief Guest Required If Visible
		if ($("#ChiefGuest_Div").is(":visible") && !$("#Chief_Guest").val()) {
			missingFields.push("Chief Guest / Resource Person");
		}

		// 🔹 Books Authored Required Fields
		if ($("#Books_Div").is(":visible")) {

			if (!$("#Title_Of_The_Book").val())
				missingFields.push("Title Of The Book");

			if (!$("#ISSN_ISBN_No").val())
				missingFields.push("ISSN / ISBN No");

			if (!$("#Year_Of_Edition").val())
				missingFields.push("Year Of Edition");

			if (!$("#Publisher_Name").val())
				missingFields.push("Publisher Name");
		}

		// 🔴 If Any Missing → Show Toast
		if (missingFields.length > 0) {
			showToastList(missingFields);
			return;
		}

		// ✅ Prepare Data
		let data = {
			Category: Category,
			Sub_Category: Sub_Category,
			Programme_Type: Programme_Type,
			Participation: Participation,
			Event_From_Date: Event_From_Date,
			Event_To_Date: Event_To_Date,
			Venue: Venue,
			Name_Of_Event: Name_Of_Event,
			Title_Of_The_Book: $("#Title_Of_The_Book").val(),
			ISSN_ISBN_No: $("#ISSN_ISBN_No").val(),
			Chief_Guest: $("#Chief_Guest").val(),
			Year_Of_Edition: $("#Year_Of_Edition").val(),
			Publisher_Name: $("#Publisher_Name").val(),
			Topic: Topic,
			Report: (Report || []).join(", "),
			Level: Level,
			Criteria: (Criteria || []).join(", ")
		};

		$.ajax({
			url: baseurl + "Admin/Insert_Event",
			type: "POST",
			dataType: "json",
			data: data,
			success: function (res) {

				if (res.status === "success") {

					swal({
						type: "success",
						title: "Saved Successfully",
						text: "Event created successfully",
						confirmButtonColor: "#3085d6",
					}).then(function () {
						window.location.reload();
					});

				} else if (res.status === "duplicate") {

					swal({
						type: "warning",
						title: "Duplicate Event",
						text: "This event already exists",
						confirmButtonColor: "#f39c12",
					});

				} else if (res.status === "session_expired") {

					swal({
						type: "error",
						title: "Session Expired",
						text: "Please login again",
						confirmButtonColor: "#d33",
					});

				} else {

					swal({
						type: "error",
						title: "Error",
						text: "Something went wrong",
						confirmButtonColor: "#d33",
					});

				}
			}
		});

	});

	$("#View_Event").on("click", function () {

		let data = {
			Category: $("#Category").val(),
			Sub_Category: $("#Sub_Category").val(),
			Event_From_Date: $("#Event_From_Date").val(),
			Event_To_Date: $("#Event_To_Date").val()
		};

		let missingFields = [];

		if (!data.Category) missingFields.push("Category");
		if (!data.Sub_Category) missingFields.push("Sub Category");
		if (!data.Event_From_Date) missingFields.push("Event From Date");
		if (!data.Event_To_Date) missingFields.push("Event To Date");

		
		if (missingFields.length > 0) {
			showToastList(missingFields);
			return;
		}

		// Save filters
		localStorage.setItem("view_Category", data.Category);
		localStorage.setItem("view_Sub_Category", data.Sub_Category);
		localStorage.setItem("view_From", data.Event_From_Date);
		localStorage.setItem("view_To", data.Event_To_Date);

		loadEventList(data);
	});

	function loadEventList(data) {

		$.ajax({
			url: baseurl + "Admin/Get_Event_List",
			type: "POST",
			dataType: "json",
			data: data,
			success: function (res) {

				if ($.fn.DataTable.isDataTable("#Event_Table")) {
					$("#Event_Table").DataTable().clear().destroy();
				}

				let tbody = $("#Event_Table tbody");
				tbody.empty();

				if (!res || !res.status || !res.data || res.data.length === 0) {

					$("#Event_Table").DataTable({
						scrollX: true,
						pageLength: 25,
						destroy: true,
						responsive: true,
						ordering: true,
						language: {
							emptyTable: "No Records Found"
						}
					});

					return;
				}

				$.each(res.data, function (index, row) {

					let dateDisplay = "-";

					if (row.Event_From_Date && row.Event_To_Date) {
						dateDisplay = row.Event_From_Date === row.Event_To_Date
							? row.Event_From_Date
							: row.Event_From_Date + " - " + row.Event_To_Date;
					}

					tbody.append(`
                    <tr>
                        <td>${index + 1}</td>
                        <td>${dateDisplay}</td>
                        <td>${row.Programme_Type || "-"}</td>
                        <td>${row.Venue || "-"}</td>
                        <td>${row.Name_Of_Event || "-"}</td>
                        <td>${row.Topic || "-"}</td>
                        <td>${row.Level || "-"}</td>
                        <td>${row.ISSN_ISBN_No || "-"}</td>
                        <td>${row.Chief_Guest || "-"}</td>
                        <td>${row.Participation || "-"}</td>
                        <td>
                            <button class="btn btn-sm btn-primary edit-btn"
                                data-id="${row.Event_ID}">
                                <i class="fa fa-edit"></i>
                            </button>
                            <button class="btn btn-sm btn-danger delete-btn"
                                data-id="${row.Event_ID}">
                                <i class="fa fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                `);
				});

				$("#Event_Table").DataTable({
					scrollX: true,
					pageLength: 25,
					destroy: true,
					responsive: true,
					ordering: true,
					order: [[4, "asc"]]
				});

			},
			error: function (xhr) {
				console.log("AJAX Error:", xhr.responseText);
			}
		});
	}
	$(document).ready(function () {


		let savedCategory = localStorage.getItem("view_Category");
		let savedSubCategory = localStorage.getItem("view_Sub_Category");
		let savedFrom = localStorage.getItem("view_From");
		let savedTo = localStorage.getItem("view_To");

		if (savedCategory && savedSubCategory && savedFrom && savedTo) {

			$("#Category").val(savedCategory).trigger("change");
			$("#Sub_Category").val(savedSubCategory).trigger("change");
			$("#Event_From_Date").val(savedFrom);
			$("#Event_To_Date").val(savedTo);


			loadEventList({
				Category: savedCategory,
				Sub_Category: savedSubCategory,
				Event_From_Date: savedFrom,
				Event_To_Date: savedTo
			});
		}

	});$("#Event_downloadExcel").on("click", function () {

		let Category = $("#Category").val();
		let Sub_Category = $("#Sub_Category").val();
		let Event_From_Date = $("#Event_From_Date").val();
		let Event_To_Date = $("#Event_To_Date").val();

		if (!Category || !Sub_Category || !Event_From_Date || !Event_To_Date) {

			Swal.fire("Required", "Please select all fields", "warning");
			return;
		}

		let url =
			baseurl +
			"Admin/Event_List_Excel" +
			"?Category=" + encodeURIComponent(Category) +
			"&Sub_Category=" + encodeURIComponent(Sub_Category) +
			"&Event_From_Date=" + encodeURIComponent(Event_From_Date) +
			"&Event_To_Date=" + encodeURIComponent(Event_To_Date);

		window.location.href = url;

	});



	$(document).on("click", ".edit-btn", function () {

		let eventId = $(this).data("id");

		if (!eventId) {
			alert("Invalid Event ID");
			return;
		}

		window.location.href = baseurl + "Admin/Edit_Event/" + eventId;

	});


	$("#Update_Event").on("click", function () {

		let data = $("#Update_Form").serialize();


		$.ajax({
			url: baseurl + "Admin/Update_Event",
			type: "POST",
			dataType: "json",
			data: data,
			success: function (res) {

				if (res.status === "success") {

					swal({
						title: "Updated Successfully",
						text: "Event updated successfully",
						icon: "success",
						button: "OK"
					}).then(function () {

						window.location.href =
							baseurl + "Admin/Edit_Event/" + res.event_id;

					});

				} else if (res.status === "duplicate") {

					swal({
						title: "Duplicate Event",
						text: "This event already exists",
						icon: "warning",
						button: "OK"
					});

				} else if (res.status === "session_expired") {

					swal({
						title: "Session Expired",
						text: "Please login again",
						icon: "error",
						button: "OK"
					});

				} else {

					swal({
						title: "Error",
						text: "Something went wrong",
						icon: "error",
						button: "OK"
					});

				}
			}
		});

	});
$(document).on("click", ".delete-btn", function () {

		let eventID = $(this).data("id");

		if (!eventID) {
			swal("Error", "Invalid Event ID", "error");
			return;
		}

		swal({
			title: "Are you sure?",
			text: "This event will be permanently deleted!",
			icon: "warning",
			buttons: true,
			dangerMode: true,
		})
			.then((willDelete) => {

				if (willDelete) {

					$.ajax({
						url: baseurl + "Admin/Delete_Event",
						type: "POST",
						dataType: "json",
						data: { Event_ID: eventID },

						success: function (res) {

							if (res.status) {

								swal("Deleted!", res.message, "success")
									.then(() => {
										location.reload();
									});

							} else {

								swal("Error", res.message, "error");

							}
						}
					});

				} else {
					swal("Your event is safe!");
				}

			});

	});$("#Event_downloadExcel").on("click", function () {

	let Category = $("#Category").val();
	let Sub_Category = $("#Sub_Category").val();
	let Event_From_Date = $("#Event_From_Date").val();
	let Event_To_Date = $("#Event_To_Date").val();

	if (!Category || !Sub_Category || !Event_From_Date || !Event_To_Date) {

		Swal.fire("Required", "Please select all fields", "warning");
		return;
	}

	let url =
		baseurl +
		"Admin/Event_List_Excel" +
		"?Category=" + encodeURIComponent(Category) +
		"&Sub_Category=" + encodeURIComponent(Sub_Category) +
		"&Event_From_Date=" + encodeURIComponent(Event_From_Date) +
		"&Event_To_Date=" + encodeURIComponent(Event_To_Date);

	window.location.href = url;

});

$(document).ready(function () {

	let Event_ID = $("input[name='Event_ID']").val();

	if (!Event_ID) return;

	loadFiles();

	function loadFiles() {

		$.ajax({
			url: baseurl + "Admin/Get_Event_Files",
			type: "POST",
			dataType: "json",
			data: { Event_ID: Event_ID },
			success: function (res) {

				let tbody = $("#Event_File_Table tbody");
				tbody.empty();

				if (!res.status || res.data.length === 0) {
					tbody.append(`
                        <tr>
                            <td colspan="4" class="text-center">
                                No Files Uploaded
                            </td>
                        </tr>
                    `);
					return;
				}

				$.each(res.data, function (i, r) {

					tbody.append(`
                        <tr>
                            <td>${i + 1}</td>
                            <td>${r.File_Type}</td>
                            <td>
                                <a href="${baseurl}${r.File_Path}" target="_blank">
                                    ${r.File_Name}
                                </a>
                            </td>
                            <td>
                                <button class="btn btn-danger btn-sm delete-file"
                                    data-id="${r.File_ID}">
                                    <i class="fa fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                    `);
				});
			}
		});
	}


	$("#Add_File").on("click", function () {

		let File_Type = $("#File_Type").val();
		let fileInput = $("#Upload_File")[0].files[0];

		if (!File_Type || !fileInput) {
			alert("Select File Type & Choose File");
			return;
		}

		let formData = new FormData();
		formData.append("Event_ID", Event_ID);
		formData.append("File_Type", File_Type);
		formData.append("Upload_File", fileInput);

		$.ajax({
			url: baseurl + "Admin/Add_Event_File",
			type: "POST",
			data: formData,
			processData: false,
			contentType: false,
			dataType: "json",
			success: function (res) {

				if (res.status) {

					swal("File Added!", res.message, "success");
					$("#Upload_File").val("");
					$("#File_Type").val("").trigger("change");

					loadFiles();

				} else {
					alert(res.message);
				}
			}
		});
	});


	$(document).on("click", ".delete-file", function () {

		let btn = $(this);
		let File_ID = btn.data("id");

		$.ajax({
			url: baseurl + "Admin/Delete_Event_File",
			type: "POST",
			dataType: "json",
			data: {
				File_ID: File_ID,
				Event_ID: Event_ID
			},
			success: function (res) {

				if (res.status) {


					btn.closest("tr").remove();
					swal("Deleted!", res.message, "success");

					if ($("#Event_File_Table tbody tr").length === 0) {
						$("#Event_File_Table tbody").append(`
                            <tr>
                                <td colspan="4" class="text-center">
                                    No Files Uploaded
                                </td>
                            </tr>
                        `);
					}

				} else {
					alert(res.message);
				}
			}
		});

	});

});

$(document).ready(function () {

		let editMode = false;


		$("#Add_Person").on("click", function () {

			editMode = false;

			$(".modal-title").text("New Student Application Form");
			$("#Add_Application").text("Add");

			$("#ApplicationModal").find("input").val("");
			$("#ApplicationModal").find("select").val("").trigger("change");

			$("#Department").closest(".col-md-3").show();
			$("#Course_Type").closest(".col-md-3").show();
			$("#Course").closest(".col-md-3").show();

			$("#Status_Group").hide();

			$("#Application_No").prop("readonly", false);

			$("#ApplicationModal").modal("show");
		});



		$(document).on("click", ".edit-application", function () {

			let appNo = $(this).data("appno");
			editMode = true;

			$.ajax({
				url: baseurl + "Admin/Get_Application_By_ID",
				type: "POST",
				dataType: "json",
				data: { Application_No: appNo },

				success: function (response) {

					if (!response.status) {
						swal("Error", "Application not found", "error");
						return;
					}

					let data = response.data;

					$(".modal-title").text("Edit Student Application Form");
					$("#Add_Application").text("Update");

					$("#Application_No")
						.val(data.Application_No)
						.data("old", data.Application_No);

					$("#Student_Name").val(data.Student_Name);
					$("#Student_Mobile").val(data.Student_Mobile);
					$("#Alt_Mobile_No").val(data.Alternative_Mobile_No);

					$("#Status").val(data.Status).trigger("change");

					$("#Department").closest(".col-md-3").hide();
					$("#Course_Type").closest(".col-md-3").hide();
					$("#Course").closest(".col-md-3").hide();

					$("#Status_Group").show();

					$("#ApplicationModal").modal("show");
				}
			});
		});



		$("#Add_Application").on("click", function () {

			let Application_No = $("#Application_No").val();
			let Old_Application_No = $("#Application_No").data("old");

			let Student_Name = $("#Student_Name").val();
			let Student_Mobile = $("#Student_Mobile").val();
			let Alternative_Mobile_No = $("#Alt_Mobile_No").val();
			let Department = $("#Department").val();
			let Course_Type = $("#Course_Type").val();
			let Course = $("#Course").val();
			let Status = $("#Status").val();

						if (!editMode) {

				if (!Application_No) {
					swal("Warning", "Please enter Application No", "warning");
					return;
				}

				if (!Student_Name) {
					swal("Warning", "Please enter Student Name", "warning");
					return;
				}

				if (!Student_Mobile) {
					swal("Warning", "Please enter Mobile Number", "warning");
					return;
				}

				if (!Department) {
					swal("Warning", "Please select Department", "warning");
					return;
				}

				if (!Course_Type) {
					swal("Warning", "Please select Course Type", "warning");
					return;
				}

				if (!Course) {
					swal("Warning", "Please select Course", "warning");
					return;
				}

			}

			if (editMode) {

				if (!Application_No || !Student_Name || !Student_Mobile) {
					swal("Warning", "Please fill required fields", "warning");
					return;
				}

			}

			let url = editMode
				? "Admin/Update_Application_Form"
				: "Admin/Add_Application_Form";

			$.ajax({
				url: baseurl + url,
				type: "POST",
				dataType: "json",
				data: editMode
					? {
						Old_Application_No: Old_Application_No,
						Application_No: Application_No,
						Student_Name: Student_Name,
						Student_Mobile: Student_Mobile,
						Alternative_Mobile_No: Alternative_Mobile_No,
						Status: Status
					}
					: {
						Application_No: Application_No,
						Student_Name: Student_Name,
						Student_Mobile: Student_Mobile,
						Alternative_Mobile_No: Alternative_Mobile_No,
						Department: Department,
						Course_Type: Course_Type,
						Course: Course
					},

				beforeSend: function () {
					$("#Add_Application").prop("disabled", true);
				},

				success: function (response) {

					$("#Add_Application").prop("disabled", false);

					if (response.status) {

						swal({
							title: "Success",
							text: editMode ? "Updated Successfully" : "Added Successfully",
							icon: "success",
							buttons: true
						}).then(function () {

							$("#ApplicationModal").modal("hide");

							Load_Application_List();

						});

					} else {
						swal("Error", response.message, "error");
					}
				},

				error: function () {

					$("#Add_Application").prop("disabled", false);

					swal("Error", "Something went wrong", "error");

				}
			});
		});

	});
function Load_Application_List() {

		let Year = $("#Year").val();

		$.ajax({
			url: baseurl + "Admin/Get_Application_List",
			type: "POST",
			dataType: "json",
			data: { Year: Year },

			success: function (response) {

				if ($.fn.DataTable.isDataTable('#Application_Table')) {
					$('#Application_Table').DataTable().clear().destroy();
				}

				let tbody = $("#Application_Table tbody");
				tbody.empty();

				let i = 1;

				$.each(response.data, function (index, row) {

					let statusColor = row.Status === "Joined"
						? '<span class="text-success font-weight-bold">Joined</span>'
						: '<span class="text-danger font-weight-bold">Not Joined</span>';

					tbody.append(`
                    <tr>
                        <td>${i++}</td>
                        <td>${row.Application_No}</td>
                        <td>${row.Student_Name}</td>
                        <td>${row.Student_Mobile}</td>
                        <td>${row.Alternative_Mobile_No}</td>
                        <td>${row.Course_Type}</td>
                        <td>${row.Department}</td>
                        <td>${row.Course}</td>
                        <td>
    <input type="text"
        class="form-control form-control-sm remarks-input" style="min-width: 250px;"
        data-appno="${row.Application_No}"
        value="${row.Remarks ? row.Remarks : ''}">
</td>
                        <td>${statusColor}</td>
						<td class="text-center">
    <i class="fa fa-edit text-success mr-2 edit-application"
        style="cursor:pointer;"
        data-appno="${row.Application_No}"
        title="Edit"></i>

    <i class="fa fa-info-circle text-info custom-tooltip-trigger"
    data-entryby="${row.CreatedBy}"
    data-entrydate="${row.CreatedTime}"
    data-modifiedby="${row.UpdatedBy}"
    data-modifieddate="${row.UpdatedTime}"
    style="cursor:pointer;">
</i>
</td>
                    </tr>
                `);
				});
				$('#Application_Table').DataTable({
					scrollX: true,
					pageLength: 25,
					responsive: true,
					ordering: true,
					destroy: true,
					language: {
						emptyTable: "No Records Found"
					}
				});
			}

		});
	}

	$("#Year").on("change", function () {
		Load_Application_List();
	});

	$(document).ready(function () {
		Load_Application_List();
	});

$(document).on("blur", ".remarks-input", function () {

		let Remarks = $(this).val();
		let Application_No = $(this).data("appno");

		$.ajax({
			url: baseurl + "Admin/Update_Application_Remarks",
			type: "POST",
			dataType: "json",
			data: {
				Application_No: Application_No,
				Remarks: Remarks
			},
			success: function (response) {

				if (response.status) {
					console.log("Remarks Updated Successfully");
				} else {
					swal("Error", response.message, "error");
				}
			},
			error: function () {
				swal("Error", "Remarks Update Failed", "error");
			}
		});

	});
	
});
