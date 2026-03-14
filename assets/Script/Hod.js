$(document).ready(function () {
	var Today = new Date();
	var Day = ("0" + Today.getDate()).slice(-2);
	var Month = ("0" + (Today.getMonth() + 1)).slice(-2);
	var Year = Today.getFullYear();
	var CurrentDate = Year + "-" + Month + "-" + Day;

	$("#Date").val(CurrentDate);

	let Page_Name = $("#Page_Name").val();

	if (Page_Name == "Assign_Student_TimeTable_Page") {
		$("#Semester").on("change", function () {
			let emptyFields = [];

			let Department = $("#Department").val();
			let Course_Type = $("#Course_Type").val();
			let Batch = $("#Batch").val();
			let Course = $("#Course").val();
			let Semester = $("#Semester").val();
			let Section = $("#Section").val();

			if (!Course_Type) emptyFields.push("Course Type");
			if (!Batch) emptyFields.push("Batch");
			if (!Course) emptyFields.push("Course");
			if (!Semester) emptyFields.push("Semester");
			if (!Section) emptyFields.push("Section");

			if (emptyFields.length > 0) {
				showToastList(emptyFields);
				return false;
			}

			$.ajax({
				url: baseurl + "Hod/Course_Instructor_List",
				type: "POST",
				data: {
					Department,
					Course_Type,
					Batch,
					Course,
					Semester,
					Section,
				},
				success: function (response) {
					var ResponseData = JSON.parse(response);

					var Course_Instructor_Subject = ResponseData.Course_Instructor_List;
					var TimeTable_Data = ResponseData.TimeTable_Data;

					var Working_Day = parseInt(
						ResponseData.Working_Day[0].Weekly_Working_Days
					);
					var Attendance_Hour = parseInt(
						ResponseData.Working_Day[0].Attendance_Hours_Per_Day
					);

					var subjectOptions = '<option value=""></option>';
					$.each(Course_Instructor_Subject, function (i, sub) {
						subjectOptions += `
            <option value="${sub.Subject_Code}">
                ${sub.Subject_Name}
            </option>`;
					});

					$("#Student_TimeTable_Table tbody").empty();

					for (var d = 1; d <= Working_Day; d++) {
						var row = `<tr>
            <td style="text-align:center;">${d}</td>
            <td style="text-align:center;">Day-${d}</td>`;

						for (var h = 1; h <= Attendance_Hour; h++) {
							row += `
                <td>
                    <select class="form-control form-control-sm timetable-select"
                            data-day="Day-${d}"
                            data-hour="Hour${h}">
                        ${subjectOptions}
                    </select>
                </td>`;
						}

						row += `</tr>`;

						$("#Student_TimeTable_Table tbody").append(row);
					}

					$.each(TimeTable_Data, function (i, tt) {
						$("#Student_TimeTable_Table tbody tr").each(function () {
							var rowDay = $(this).find("td:eq(1)").text();

							if (rowDay === tt.Day) {
								$(this)
									.find("select.timetable-select")
									.each(function () {
										if (
											$(this).data("day") === tt.Day &&
											$(this).data("hour") === tt.Hour
										) {
											$(this).val(tt.Subject_Code);
										}
									});
							}
						});
					});

					$("#Student_TimeTable_Container").show();
				},
			});
		});

		$(document).on("change", ".timetable-select", function () {
			let Department = $("#Department").val();
			let Course_Type = $("#Course_Type").val();
			let Batch = $("#Batch").val();
			let Course = $("#Course").val();
			let Semester = $("#Semester").val();
			let Section = $("#Section").val();

			let Selected_Subject = $(this).val();
			let Day = $(this).data("day");
			let Hour = $(this).data("hour");

			if (!Selected_Subject) return;

			$.ajax({
				url: baseurl + "Hod/Save_TimeTable",
				type: "POST",
				data: {
					Department,
					Course_Type,
					Batch,
					Course,
					Semester,
					Section,
					Day,
					Hour,
					Selected_Subject,
				},
				success: function (response) {
					var ResponseData = JSON.parse(response);
					var Save_Time_Table = ResponseData.Save_TimeTable;

					if (Save_Time_Table.status === false) {
						let duplicateMessage =
							`Faculty: ${Save_Time_Table.Faculty_Name}\n` +
							`Day: ${Save_Time_Table.Day}\n` +
							`Hour: ${Save_Time_Table.Hour}\n` +
							`Course: ${Save_Time_Table.Course}\n` +
							`Batch: ${Save_Time_Table.Batch}\n` +
							`Section: ${Save_Time_Table.Section}`;

						swal({
							title: "Duplicate Found!",
							text: duplicateMessage,
							type: "warning",
							buttons: {
								confirm: {
									text: "Change Subject",
									value: true,
									visible: true,
									className: "btn btn-primary",
								},
								cancel: {
									text: "Cancel",
									value: false,
									visible: true,
									className: "btn btn-secondary",
								},
							},
						}).then((confirmed) => {
							if (confirmed) {
								$(`select[data-day="${Day}"][data-hour="${Hour}"]`).val("");
							}
						});
					}
				},
			});
		});
	} else if (Page_Name == "Substitution_Page") {
		$.ajax({
			url: baseurl + "Approve/Department",
			type: "POST",
			success: function (response) {
				var ResponseData = JSON.parse(response);

				let Department_Details = ResponseData.Department;

				$("#Course_Instructor_Department").append(
					`<option value="">Select Department</option>`
				);

				Department_Details.forEach(function (item) {
					$("#Course_Instructor_Department").append(
						`<option value="${item.Department}">${item.Department}</option>`
					);
				});
			},
		});

		$.ajax({
			url: baseurl + "Hod/Working_Day",
			type: "POST",
			success: function (response) {
				var ResponseData = JSON.parse(response);

				let Working_Day = parseInt(
					ResponseData.Working_Day[0].Weekly_Working_Days
				);
				let Attendance_Hour = parseInt(
					ResponseData.Working_Day[0].Attendance_Hours_Per_Day
				);

				$("#Day_Order").empty().append(`<option value="">Day Order</option>`);
				$("#Hour").empty().append(`<option value="">Select Hour</option>`);

				for (let d = 1; d <= Working_Day; d++) {
					$("#Day_Order").append(`<option value="Day-${d}">Day-${d}</option>`);
				}

				const roman = ["I", "II", "III", "IV", "V", "VI"];
				for (let h = 1; h <= Attendance_Hour; h++) {
					$("#Hour").append(
						`<option value="Hour${h}">Hour ${roman[h - 1]}</option>`
					);
				}
			},
		});

		$("#Day_Order").on("change", function () {
			let Department = $("#Department").val();
			let Course_Type = $("#Course_Type").val();
			let Batch = $("#Batch").val();
			let Course = $("#Course").val();
			let Date = $("#Date").val();
			let Section = $("#Section").val();
			let Hour = $("#Hour").val();
			let Day_Order = $("#Day_Order").val();

			$.ajax({
				url: baseurl + "Hod/Assigned_Faculty_List",
				type: "POST",
				data: {
					Department,
					Course_Type,
					Batch,
					Course,
					Date,
					Section,
					Hour,
					Day_Order,
				},
				success: function (response) {
					var ResponseData = JSON.parse(response);
					var Assigned_Faculty_List = ResponseData.Assigned_Faculty_List[0];

					$("#Faculty_Name")
						.val(Assigned_Faculty_List.Faculty_Name)
						.prop("readonly", true);
					$("#Subject_Name")
						.val(Assigned_Faculty_List.Subject_Name)
						.prop("readonly", true);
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
				url: baseurl + "Hod/Get_Added_Subjects",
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

					$("#Assign_Subject").empty();
					$("#Assign_Subject").append(
						`<option value="">Select Subject</option>`
					);

					Get_Added_Subject.forEach(function (item) {
						$("#Assign_Subject").append(
							`<option value="${item.Subject_Code}">${item.Subject_Name}</option>`
						);
					});
				},
			});
		});

		$("#Course_Instructor_Department").on("change", function () {
			let Department = $("#Course_Instructor_Department").val();
			let Day_Order = $("#Day_Order").val();
			let Hour = $("#Hour").val();

			$.ajax({
				url: baseurl + "Hod/Get_Available_Faculty",
				type: "POST",
				data: {
					Department,
					Day_Order,
					Hour,
				},

				success: function (response) {
					var ResponseData = JSON.parse(response);
					var Get_Available_Faculty = ResponseData.Get_Available_Faculty;

					$("#Substitution_Assign").empty();
					$("#Substitution_Assign").append(
						`<option value="">Select Faculty</option>`
					);

					Get_Available_Faculty.forEach(function (item) {
						$("#Substitution_Assign").append(
							`<option value="${item.Faculty_ID}">${item.FirstName}. ${item.Initial}</option>`
						);
					});
				},
			});
		});

		$("#Course_Instructor_Save_btn").on("click", function () {
			let emptyFields = [];

			let Department = $("#Department").val();
			let Course_Type = $("#Course_Type").val();
			let Batch = $("#Batch").val();
			let Course = $("#Course").val();
			let Section = $("#Section").val();
			let Semester = $("#Semester").val();
			let Date = $("#Date").val();
			let Hour = $("#Hour").val();
			let Day_Order = $("#Day_Order").val();
			let Faculty_Name = $("#Faculty_Name").val();
			let Subject_Name = $("#Subject_Name").val();
			let Assign_Subject = $("#Assign_Subject").val();
			let Course_Instructor_Department = $(
				"#Course_Instructor_Department"
			).val();
			let Substitution_Assign = $("#Substitution_Assign").val();

			if (!Course_Type) emptyFields.push("Course Type");
			if (!Batch) emptyFields.push("Batch");
			if (!Course) emptyFields.push("Course");
			if (!Section) emptyFields.push("Section");
			if (!Semester) emptyFields.push("Semester");
			if (!Date) emptyFields.push("Date");
			if (!Day_Order) emptyFields.push("Day Order");
			if (!Hour) emptyFields.push("Hour");
			if (!Faculty_Name) emptyFields.push("Faculty Name");
			if (!Assign_Subject) emptyFields.push("Assign Subject");
			if (!Course_Instructor_Department)
				emptyFields.push("Instructor Department");
			if (!Substitution_Assign) emptyFields.push("Assign Faculty");

			if (emptyFields.length > 0) {
				showToastList(emptyFields);
				return false;
			}

			$.ajax({
				url: baseurl + "Hod/Save_Substitution",
				type: "POST",
				data: {
					Department,
					Course_Type,
					Batch,
					Course,
					Section,
					Semester,
					Date,
					Day_Order,
					Hour,
					Faculty_Name,
					Subject_Name,
					Assign_Subject,
					Course_Instructor_Department,
					Substitution_Assign,
				},
				success: function (response) {
					let ResponseData = JSON.parse(response);
					let Save_Substitution = ResponseData.Save_Substitution;

					if (
						Save_Substitution.status === false &&
						Save_Substitution.message === "Duplicate found"
					) {
						swal({
							title: "Duplicate Found!",
							text:
								"Faculty " +
								Save_Substitution.Faculty_Name +
								" is already assigned on " +
								Save_Substitution.Day +
								" (" +
								Save_Substitution.Hour +
								").\nDo you want to change the subject?",
							type: "warning",
							buttons: {
								confirm: {
									text: "Change Subject",
									value: true,
									visible: true,
									className: "btn btn-primary",
								},
								cancel: {
									text: "Cancel",
									value: false,
									visible: true,
									className: "btn btn-secondary",
								},
							},
						}).then(function (isConfirm) {
							if (isConfirm) {
								$("#Assign_Subject").focus();
							}
						});

						return;
					}

					if (Save_Substitution.status === true) {
						swal({
							title: "Success!",
							text: Save_Substitution.message,
							type: "success",
							button: "OK",
						}).then(function () {
							location.reload();
						});

						return;
					}

					swal({
						title: "Error!",
						text: Save_Substitution.message || "Something went wrong",
						type: "error",
						button: "OK",
					});
				},
			});
		});
	}


$("#Issue_TC_View_Btn").on("click", function () {

    var Course_Type = $("#Course_Type").val();
    var Department = $("#Department").val();
    var Batch = $("#Batch").val();
    var Course = $("#Course").val();
    var Section = $("#Section").val();

    $.ajax({
        type: "POST",
        url: baseurl + "Hod/Get_Students_List",
        data: {
            Course_Type,
            Department,
            Batch,
            Course,
            Section
        },
        dataType: "json",
        success: function (response) {

            // ✅ 1. Destroy DataTable if already exists
            if ($.fn.DataTable.isDataTable("#Students_List")) {
                $("#Students_List").DataTable().clear().destroy();
            }

            // ✅ 2. Empty tbody
            $("#Students_List tbody").empty();

            // ✅ 3. Append rows
            let i = 1;
            response.forEach(function (row) {

                $("#Students_List tbody").append(`
<tr
    data-student-id="${row.Student_ID}"
    data-roll-no="${row.Roll_No}"
    data-name="${row.FirstName}"
    data-dob="${row.DOB}"
    data-department="${row.Department}"
    data-course-type="${row.Course_Type}"
    data-course="${row.Course}"
    data-batch="${row.Batch}"
    data-section="${row.Section}"
>
    <td>${i++}</td>
    <td>${row.Roll_No}</td>
    <td>${row.FirstName}</td>
    <td>${row.DOB}</td>
    <td>${row.Department}</td>
    <td>${row.Course}</td>
    <td>
        <input type="date"
               class="form-control tc-date"
               value="${row.Tc_Received_Date ?? ""}">
    </td>
</tr>
                `);
            });

            // ✅ 4. Re-initialize DataTable (SAME AS FACULTY)
            $("#Students_List").DataTable({
                pageLength: 10,
                responsive: true,
                searching: true,
                ordering: true,
                order: [[0, "asc"]],
                columnDefs: [
                    { orderable: false, targets: 6 } // TC date column
                ]
            });
        }
    });
});


	$(document).on("change", ".tc-date", function () {
		let tcDate = $(this).val();
		if (tcDate === "") return;

		let row = $(this).closest("tr");

		let payload = {
			Student_ID: row.data("student-id"),
			Roll_No: row.data("roll-no"),
			Student_Name: row.data("name"),
			DOB: row.data("dob"),
			Department: row.data("department"),
			Course_Type: row.data("course-type"),
			Course: row.data("course"),
			Batch: row.data("batch"),
			Section: row.data("section"),
			Tc_Received_Date: tcDate,
		};

		swal({
			title: "Confirm Save",
			text: "Do you want to save TC Received Date?",
			type: "warning",
			buttons: true,
			dangerMode: true,
		}).then(function (willSave) {
			if (!willSave) {
				$(".tc-date").val("");
				return;
			}

			$.ajax({
				type: "POST",
				url: baseurl + "Hod/Save_TC_Received_Date",
				data: payload,
				dataType: "json",
				success: function (res) {
					if (res.status === "inserted") {
						swal({
							title: "Saved!",
							text: "TC Received Date saved successfully.",
							type: "success",
							button: "OK",
						});
					} else if (res.status === "updated") {
						swal({
							title: "Updated!",
							text: "TC Received Date updated successfully.",
							type: "success",
							button: "OK",
						});
					} else {
						swal({
							title: "Error!",
							text: "Failed to save TC Received Date.",
							type: "error",
							button: "OK",
						});
					}
				},
				error: function () {
					swal({
						title: "Server Error!",
						text: "Please try again later.",
						type: "error",
						button: "OK",
					});
				},
			});
		});
	});
	
	$(document).ready(function () {

		$("#View_Fees_Defaulters").on("click", function () {

			let data = {

				Course_Type: $("#Course_Type").val(),
				Batch: $("#Batch").val(),
				Course: $("#Course").val(),
				Semester: $("#Semester").val(),
				Section: $("#Section").val()
			};

			if (

				!data.Course_Type ||
				!data.Batch ||
				!data.Course ||
				!data.Semester ||
				!data.Section
			) {
				Swal.fire("Required", "Please select all fields", "warning");
				return;
			}

			let tbody = $("#Fees_Defaulters_Table tbody");
			tbody.empty();

			$.ajax({
				url: baseurl + "Hod/Fees_Defaulters_List",
				type: "POST",
				dataType: "json",
				data: data,

				success: function (res) {

					if ($.fn.DataTable.isDataTable('#Fees_Defaulters_Table')) {
						$('#Fees_Defaulters_Table').DataTable().clear().destroy();
					}
					let tbody = $("#Fees_Defaulters_Table tbody");
					tbody.empty();

					$("#Download_Fees_Defaulters").prop("disabled", true);


					if (!res.Fees_Defaulters_List || res.Fees_Defaulters_List == 0) {

						tbody.append(`
                        <tr>
                            <td colspan="10" class="text-center text-danger">
                                No Fees Defaulters Found
                            </td>
                        </tr>
                    `);

						return;
					}

					let count = 1;

					$.each(res.Fees_Defaulters_List, function (i, row) {

						tbody.append(`
                        <tr>
                            <td>${count++}</td>
                            <td>${row.Roll_No}</td>
                            <td>${row.Student_ID}</td>
                            <td>${row.Student_Name}</td>
                            <td>${row.Fees_Type}</td>
                            <td>${row.Fees ?? 0}</td>
                            <td>${row.Concession_Amount ?? 0}</td>
                            <td>${row.Paid_Amount ?? 0}</td>
                            <td class="text-danger font-weight-bold">
                                ${row.Pending_Amount}
                            </td>
                        </tr>
                    `);
					});

					$("#Download_Fees_Defaulters").prop("disabled", false);

					$("#Fees_Defaulters_Table").DataTable({
						destroy: true,
						scrollX: true,
						pageLength: 25
					});
				},

				error: function (xhr) {
					console.log(xhr.responseText);
					Swal.fire("Error", "Something went wrong", "error");
				}
			});

		});

	});

	$("#Download_Fees_Defaulters").on("click", function () {


		let Course_Type = $("#Course_Type").val();
		let Batch = $("#Batch").val();
		let Course = $("#Course").val();
		let Semester = $("#Semester").val();
		let Section = $("#Section").val();

		if (!Course_Type || !Batch || !Course || !Semester || !Section) {
			Swal.fire("Required", "Please select all fields", "warning");
			return;
		}

		let url =
			baseurl +
			"Hod/Fees_Defaulters_Excel" +
			"?Course_Type=" + encodeURIComponent(Course_Type) +
			"&Batch=" + encodeURIComponent(Batch) +
			"&Course=" + encodeURIComponent(Course) +
			"&Semester=" + encodeURIComponent(Semester) +
			"&Section=" + encodeURIComponent(Section);

		window.location.href = url;
	});
});
