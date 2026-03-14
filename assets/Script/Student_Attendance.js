$(document).ready(function () {
	$.ajax({
		url: baseurl + "Attendance/Course_Type",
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

	$("#Course_type").on("change", function () {
		$.ajax({
			url: baseurl + "Attendance/Batch",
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
	});

	$("#Batch").on("change", function () {
		$.ajax({
			type: "POST",
			url: baseurl + "Attendance/Get_Department",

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
	});

	$("#Dept").on("change", function () {
		var Course_type = $("#Course_type").val();
		var Dept = $("#Dept").val();

		$.ajax({
			url: baseurl + "Attendance/Get_Course_Name",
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

	$("#Course_name").on("change", function () {
		var Course_type = $("#Course_type").val();
		var Batch = $("#Batch").val();
		var Dept = $("#Dept").val();
		var Course_name = $("#Course_name").val();

		$.ajax({
			url: baseurl + "Attendance/Get_Semester",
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

	$("#Semester").on("change", function () {
		$.ajax({
			url: baseurl + "Attendance/Get_Section",
			type: "POST",
			success: function (response) {
				var ResponseData = JSON.parse(response);
				var Get_Section = ResponseData.Get_Section;

				$("#Section").empty();
				$("#Section").append(`<option value=""> Sections</option>`);

				// Create a Set to store unique course types
				let uniqueTypes = [];

				Get_Section.forEach(function (item) {
					if (!uniqueTypes.includes(item.Section)) {
						uniqueTypes.push(item.Section);
						$("#Section").append(
							`<option value="${item.Section}">${item.Section}</option>`
						);
					}
				});
			},
		});
	});

	$("#Student_Attendance_View_Btn").on("click", function () {
		var Course_type = $("#Course_type").val();
		var Batch = $("#Batch").val();
		var Department = $("#Dept").val();
		var Course_name = $("#Course_name").val();
		var Section = $("#Section").val();
		var Semester = $("#Semester").val();

		$.ajax({
			type: "POST",
			url: baseurl + "Attendance/Get_Student",
			data: { Course_type, Batch, Department, Course_name, Section, Semester },

			success: function (response) {
				var responseData = JSON.parse(response);
				$("#student_attendance_entry tbody").empty();

				if (responseData.length === 0) {
					console.log("No data returned from the server.");
					return;
				}

				$.each(responseData, function (index, student) {
					var row = `<tr>
            <td>${index + 1}</td>
            <td>${student.Student_ID}</td>
            <td>${student.Admission_No}</td>
            <td>${student.Semester}</td>
            <td>${student.FirstName}</td>`;

					for (var i = 1; i <= 6; i++) {
						var attendanceValue = student["hour" + i] || "NA";
						row += `
            <td>
                <select class="form-control hour-dropdown" data-index="${index}" data-hour="${i}">
                    <option value="1" ${
											attendanceValue == "1" ? "selected" : ""
										}>P</option>
                    <option value="0" ${
											attendanceValue == "0" ? "selected" : ""
										}>A</option>
                    <option value="-1" ${
											attendanceValue == "-1" ? "selected" : ""
										}>L</option>
                    <option value="-2" ${
											attendanceValue == "-2" ? "selected" : ""
										}>PA</option>
                    <option value="-3" ${
											attendanceValue == "-3" ? "selected" : ""
										}>OD</option>
                </select>
            </td>`;
					}

					row += `<td>
                    <button class="btn btn-danger btn-sm delete-btn" data-id="${student.id}">
                        <i class="fas fa-trash"></i>
                    </button>
                </td>
            </tr>`;

					$("#student_attendance_entry tbody").append(row);
				});

				$("#Student_Attendance_Entry").show();
			},

			error: function () {
				console.error("Error loading student attendance.");
			},
		});
	});

	$("#update_attendance").on("click", function () {
		var updateRows = [];

		$("#student_attendance_entry tbody tr").each(function () {
			var row = $(this);

			var studentId = row.find("td:eq(1)").text();
			var Admission_No = row.find("td:eq(2)").text();
			var semester = row.find("td:eq(3)").text();
			var name = row.find("td:eq(4)").text();

			// Get hour dropdown values
			var attendanceValues = [];
			row.find(".hour-dropdown").each(function () {
				attendanceValues.push($(this).val());
			});

			// Filter dropdown values
			var Course_type = $("#Course_type").val();
			var Batch = $("#Batch").val();
			var Department = $("#Dept").val();
			var Course_name = $("#Course_name").val();
			var Section = $("#Section").val();
			var Semester_f = $("#Semester").val();

			var rowData = {
				StudentId: studentId,
				Admission_No: Admission_No,
				Semester: semester,
				Name: name,
				Course_type: Course_type,
				Batch: Batch,
				Department: Department,
				Course_name: Course_name,
				Section: Section,
				Semester_filter: Semester_f,
				AttendanceValues: attendanceValues,
				date: $("#Attendance_date").val(),
			};

			updateRows.push(rowData);
		});

		$.ajax({
			type: "POST",
			url: baseurl + "Attendance/Student_Attendance_Update",
			data: { rows: updateRows },

			success: function (response) {
				console.log("RAW RESPONSE:", response);

				if (!response) {
					alert("Empty response from server!");
					return;
				}

				var responseData = JSON.parse(response);

				if (responseData == 1) {
					swal({
						title: "Success!",
						text: "Attendance updated successfully.",
						icon: "success",
						button: "OK",
					}).then(function () {
						window.location.reload();
					});
				}
			},
			error: function () {
				console.error("Update error");
			},
		});
	});

	$("#Student_Attendance_Report").on("click", function () {
		var Course_type = $("#Course_type").val();
		var Batch = $("#Batch").val();
		var Department = $("#Dept").val();
		var Course_name = $("#Course_name").val();
		var Section = $("#Section").val();
		var Semester = $("#Semester").val();
		var date = $("#date").val();

		$.ajax({
			type: "POST",
			url: baseurl + "Attendance/Get_Student_Attendance_Report",
			data: {
				Course_type,
				Batch,
				Department,
				Course_name,
				Section,
				Semester,
				date,
			},

			success: function (response) {
				var responseData = JSON.parse(response);
				$("#Student_Attendance_Report_tbl").empty();

				if (responseData.length > 0) {
					var attendanceStyles = {
						1: {
							text: "P",
							textColor: "green",
							backgroundColor: "transparent",
						},
						0: { text: "A", textColor: "red", backgroundColor: "transparent" },
						"-1": {
							text: "L",
							textColor: "orange",
							backgroundColor: "transparent",
						},
						"-2": {
							text: "PA",
							textColor: "black",
							backgroundColor: "lightblue",
						},
						"-3": {
							text: "OD",
							textColor: "black",
							backgroundColor: "lightgray",
						},
					};

					responseData.forEach(function (student, index) {
						let badgeStyle = "";
						let badgeText = "";

						switch (student.Status?.toUpperCase()) {
							case "ACTIVE":
								badgeStyle =
									"background:#28a745;color:#fff;padding:2px 6px;border-radius:4px;";
								badgeText = "Active";
								break;
							case "INACTIVE":
								badgeStyle =
									"background:#dc3545;color:#fff;padding:2px 6px;border-radius:4px;";
								badgeText = "Inactive";
								break;
							case "PENDING":
								badgeStyle =
									"background:#ffc107;color:#fff;padding:2px 6px;border-radius:4px;";
								badgeText = "Pending";
								break;
							default:
								badgeStyle =
									"background:#6c757d;color:#fff;padding:2px 6px;border-radius:4px;";
								badgeText = "Unknown";
								break;
						}

						var row = `
                        <tr>
                            <td>${index + 1}</td>
                            <td>${student.StudentId}</td>
                            <td>${student.StudentName}</td>
                            <td>${student.Batch}</td>
                            <td>${student.Semester}</td>
                            <td>${student.Section}</td>
                    `;

						// ADD HOUR 1 – 6 VALUES
						for (var i = 1; i <= 6; i++) {
							var val = student["Hour_" + i];
							var style = attendanceStyles[val] || {
								text: "",
								textColor: "black",
								backgroundColor: "transparent",
							};

							row += `
                            <td style="color:${style.textColor};background:${style.backgroundColor};text-align:center;">
                                ${style.text}
                            </td>
                        `;
						}

						// ADD AttendanceStatus COLUMN
						row += `
    <td style="font-weight:600; color:#000; text-align:center;">
        ${student.AttendanceStatus ?? ""}
    </td>

    <td><span style="${badgeStyle}">${badgeText}</span></td>

    <td style="text-align:center;">
        <i class="fas fa-info-circle" style="cursor:pointer;"></i>
    </td>
</tr>`;

						$("#Student_Attendance_Report_tbl").append(row);
					});
				}
			},

			error: function () {
				console.error("Error loading attendance");
			},
		});
	});


$.ajax({
		type: "POST",
		url: baseurl + "Department/Get_Department",

		success: function (response) {
			var ResponseData = JSON.parse(response);
			var Get_Department = ResponseData.Get_Department;

			$("#Dept").empty();
			$("#Dept").append(`<option value="">All</option>`);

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

$("#Attendance_Student_Data").off("click").on("click", function () {

    var Date = $("#Date").val();
    var Department = $("#Dept").val();
    Department = Department ? Department.trim() : "";

    if (!Date) {
        alert("Please select Date");
        return;
    }

    $.ajax({
        url: baseurl + "Attendance/OverAll_Attendance_Student_Data",
        type: "POST",
        cache: false,
        dataType: "json",
        data: {
            Date: Date,
            Department: Department
        },
        success: function (response) {

            // 🔒 SAFE DESTROY
            if ($.fn.DataTable.isDataTable("#Students_List")) {
                $("#Students_List").DataTable().destroy();
            }

            $("#Students_List tbody").empty();

            // ❌ NO DATATABLE INIT WHEN NO DATA
            if (!response || response.length === 0) {

                $("#Students_List tbody").append(`
                    <tr>
                        <td></td>
                        <td></td>
                        <td class="text-center text-danger">No data found</td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                `);

                return; // 🚨 STOP HERE (VERY IMPORTANT)
            }

            // ✅ BUILD NORMAL ROWS
            response.forEach(function (row) {

                let isNotDone = row.Status === "Not-Done";
                let rowTextClass = isNotDone ? "text-red" : "";
                let statusClass  = isNotDone ? "status-red" : "status-black";

                let courseDisplay = `
                    <strong>${row.Course}</strong><br>
                    <small>Sem: ${row.Semester} | Sec: ${row.Section}</small>
                `;

                $("#Students_List tbody").append(`
                    <tr>
                        <td>${row.Slno}</td>
                        <td class="${rowTextClass}">${row.Department_Name}</td>
                        <td class="${rowTextClass}">${courseDisplay}</td>
                        <td class="${rowTextClass}">${row.Batch}</td>
                        <td class="${rowTextClass}">${row.Student_Count}</td>
                        <td class="${statusClass}">${row.Status}</td>
                    </tr>
                `);
            });

            // ✅ INIT DATATABLE ONLY WHEN DATA EXISTS
            $("#Students_List").DataTable({
                paging: false,
                ordering: true,
                responsive: true,
                searching: true,
                lengthChange: false,
                info: false
            });
        }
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

		// $("#Student_Attendance_View_Btn").click(function () {
	// 	let semester = $("#Semester").val();

	// 	if (semester == "") {
	// 		alert("Please Select Semester");
	// 		return;
	// 	}

	// 	$.ajax({
	// 		url: baseurl + "Student_Attendance/getMonthlyAttendance",
	// 		type: "POST",
	// 		data: { Semester: semester },
	// 		dataType: "json",

	// 		success: function (response) {
	// 			if (response.status == true) {
	// 				$("#Student_Attendance_View").show();

	// 				// Update summary
	// 				$("#total_days").text(response.total_days);
	// 				$("#total_present").text(response.total_present);
	// 				$("#total_leave").text(response.total_leave);
	// 				$("#attendance_percentage").text(
	// 					response.attendance_percentage + "%",
	// 				);

	// 				// Fill table
	// 				let html = "";
	// 				let sno = 1;

	// 				response.data.forEach(function (row) {
	// 					html += "<tr>";
	// 					html += "<td>" + sno++ + "</td>";
	// 					html += "<td>" + row.Roll_No + "</td>";
	// 					html += "<td>" + row.Student_Name + "</td>";
	// 					html += "<td>" + row.Course + "</td>";
	// 					html += "<td>" + row.Section + "</td>";
	// 					html += "<td>" + row.Semester + "</td>";
	// 					html += "<td>" + row.Month + "</td>";
	// 					html += "<td>" + row.Year + "</td>";
	// 					html += "<td>" + row.Total_Absent + "</td>";
	// 					html += "<td>" + row.Total_Present + "</td>";
	// 					html += "<td>" + row.Working_Days + "</td>";

	// 					for (let i = 1; i <= 31; i++) {
	// 						let dayValue = row["D" + i] ? row["D" + i] : "";

	// 						if (dayValue == "P") {
	// 							html += "<td style='color:green;font-weight:bold;'>P</td>";
	// 						} else if (dayValue == "A") {
	// 							html += "<td style='background:red;color:white;'>A</td>";
	// 						} else if (dayValue == "L") {
	// 							html += "<td style='color:orange;font-weight:bold;'>L</td>";
	// 						} else {
	// 							html += "<td>" + dayValue + "</td>";
	// 						}
	// 					}

	// 					html += "</tr>";
	// 				});

	// 				$("#attendance_report_body").html(html);

					
	// 				if ($.fn.DataTable.isDataTable("#student_attendance_report")) {
	// 					$("#student_attendance_report").DataTable().destroy();
	// 				}

					
	// 				$("#student_attendance_report").DataTable({
	// 					scrollX: true,
	// 					pageLength: 25,
	// 					ordering: true,
	// 					autoWidth: false,
	// 				});
	// 			} else {
	// 				// alert("No Data Found");
	// 				$("#Student_Attendance_View").hide();

	// 				$("#attendance_report_body").html("");
	// 				$("#total_days").text(0);
	// 				$("#total_present").text(0);
	// 				$("#total_leave").text(0);
	// 				$("#attendance_percentage").text("0%");

	// 				swal({
	// 					icon: "info",
	// 					title: "No Data Found",
	// 					text: "There is no attendance data for the selected semester.",
	// 					confirmButtonText: "OK",
	// 				});
	// 			}
	// 		},
	// 	});
	// });


	$("#Student_Attendance_View_Btn").click(function () {

    let semester = $("#Semester").val();

    if (semester == "") {
        alert("Please Select Semester");
        return;
    }

    $.ajax({
        url: baseurl + "Student_Attendance/getMonthlyAttendance",
        type: "POST",
        data: { Semester: semester },
        dataType: "json",

        success: function (response) {

            if (response.status == true) {

                $("#Student_Attendance_View").show();

                $("#total_days").text(response.total_days);
                $("#total_present").text(response.total_present);
                $("#total_leave").text(response.total_leave);
                $("#attendance_percentage").text(response.attendance_percentage + "%");

                let html = "";
                let sno = 1;

                response.data.forEach(function (row) {

                    html += "<tr>";
                    html += "<td>" + sno++ + "</td>";
                    html += "<td>" + row.Roll_No + "</td>";
                    html += "<td>" + row.Student_Name + "</td>";
                    html += "<td>" + row.Course + "</td>";
                    html += "<td>" + row.Section + "</td>";
                    html += "<td>" + row.Semester + "</td>";
                    html += "<td>" + row.Month + "</td>";
                    html += "<td>" + row.Year + "</td>";

                    /* ✅ PERFECT MATCH WITH HEADER */
                    html += "<td>" + row.Calc_Absent + "</td>";       
                    html += "<td>" + row.Calc_Present + "</td>";      
                    html += "<td>" + row.Calc_Working_Days + "</td>"; 

                    for (let i = 1; i <= 31; i++) {

                        let dayValue = row["D" + i] ? row["D" + i] : "";

                        if (dayValue == "P") {
                            html += "<td style='color:green;font-weight:bold;'>P</td>";
                        } 
                        else if (dayValue == "A") {
                            html += "<td style='background:red;color:white;'>A</td>";
                        } 
                        else if (dayValue == "L") {
                            html += "<td style='color:orange;font-weight:bold;'>L</td>";
                        } 
                        else if (dayValue == "OD") {
                            html += "<td style='color:blue;font-weight:bold;'>OD</td>";
                        }
                        else if (dayValue == "H") {
                            html += "<td style='color:gray;'>H</td>";
                        }
                        else {
                            html += "<td>" + dayValue + "</td>";
                        }
                    }

                    html += "</tr>";
                });

                $("#attendance_report_body").html(html);

                if ($.fn.DataTable.isDataTable("#student_attendance_report")) {
                    $("#student_attendance_report").DataTable().destroy();
                }

                $("#student_attendance_report").DataTable({
                    scrollX: true,
                    pageLength: 25,
                    ordering: true,
                    autoWidth: false
                });

            } else {

                $("#Student_Attendance_View").hide();
                $("#attendance_report_body").html("");

                $("#total_days").text(0);
                $("#total_present").text(0);
                $("#total_leave").text(0);
                $("#attendance_percentage").text("0%");

                swal({
                    icon: "info",
                    title: "No Data Found",
                    text: "There is no attendance data for the selected semester."
                });
            }
        }
    });
});



});
