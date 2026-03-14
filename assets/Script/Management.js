$(document).ready(function () {
	$("#Student_List_View_Btn").on("click", function () {
		var Department = $("#Department").val();
		var Course = $("#Course").val();
		var Batch = $("#Batch").val();
		var Course_Type = $("#Course_Type").val();

		$.ajax({
			url: baseurl + "Management/Student_List",
			type: "POST",
			data: { Department, Course, Batch, Course_Type },
			success: function (response) {
				var data = JSON.parse(response);
				var Student_List = data.Student_List;

				if ($.fn.DataTable.isDataTable("#Student_List_Table")) {
					$("#Student_List_Table").DataTable().clear().destroy();
				}

				$("#Student_List_Table tbody").empty();

				$.each(Student_List, function (index, s) {
					$("#Student_List_Table tbody").append(`
                    <tr>
                        <td>${index + 1}</td>
                        <td>${s.FirstName}</td>
                        <td>${s.Department}</td>
                        <td>${s.Year} - ${s.Course_Code} - ${s.Section}</td>
                        <td>${s.DOB}</td>
                        <td>${s.Roll_No}</td>
                        <td>
                            <a href="${baseurl}Master/Student_Profile/${s.Admission_No}"
                               class="btn btn-info btn-sm">Edit</a>
                        </td>
                    </tr>
                `);
				});

				$("#Student_List_Table").DataTable({
					destroy: true,
					responsive: true,
				});
			},
		});
	});

	$("#Student_List_View_Btns").on("click", function () {
		var Department = $("#Department").val();
		var Course = $("#Course").val();
		var Batch = $("#Batch").val();
		var Course_Type = $("#Course_Type").val();

		$.ajax({
			url: baseurl + "Management/RollNo_Student_List",
			type: "POST",
			data: { Department, Course, Batch, Course_Type },
			dataType: "json",
			success: function (data) {
				let Student_List = data.Student_List || [];

				if ($.fn.DataTable.isDataTable("#Student_List_Table")) {
					$("#Student_List_Table").DataTable().clear().destroy();
				}

				let tbody = $("#Student_List_Table tbody");
				tbody.empty();

				$.each(Student_List, function (index, s) {
					let FullName =
						`${s.FirstName ?? ""} ${s.Middle_Name ?? ""} ${s.Last_Name ?? ""}`.trim();

					tbody.append(`
        <tr>
            <td>${index + 1}</td>

            <!-- ✅ Roll No Editable -->
            <td>
                <input type="text"
                       class="form-control form-control-sm roll-input"
                       value="${s.Roll_No ?? ""}"
                       data-id="${s.Student_ID}">
            </td>

            <!-- ✅ Exam Register No Editable ⭐⭐⭐ -->
            <td>
                <input type="text"
                       class="form-control form-control-sm exam-input"
                       value="${s.University_Reg_No ?? ""}"
                       data-id="${s.Student_ID}">
            </td>

            <td>${FullName}</td>
            <td>${s.DOB ?? "-"}</td>
            <td>${s.Batch ?? "-"}</td>
        </tr>
    `);
				});

				$("#Student_List_Table").DataTable({
					responsive: true,
					autoWidth: false,
					ordering: true,
					order: [[3, "asc"]], // ✅ Sort by Name
					columnDefs: [{ targets: 0, orderable: false }],
				});
			},
		});
	});

	let rollSaveTimer = null;

	$(document).on("keyup", ".roll-input", function () {
		let input = $(this);
		let studentId = input.data("id");
		let rollNo = input.val().trim();

		clearTimeout(input.data("timer"));

		if (rollNo === "") {
			input.removeClass("is-valid is-invalid");
			return;
		}

		let timer = setTimeout(function () {
			$.ajax({
				url: baseurl + "Master/updateSingleRoll",
				type: "POST",
				dataType: "json",
				data: { Student_ID: studentId, Roll_No: rollNo },

				success: function (res) {
					if (res.status === true) {
						input.removeClass("is-invalid").addClass("is-valid");
					} else if (res.type === "duplicate") {
						input.removeClass("is-valid").addClass("is-invalid");

						swal("Duplicate!", "Roll Number already exists.", "warning");
					}
				},
			});
		}, 600);

		input.data("timer", timer);
	});
	$(document).on("keyup", ".exam-input", function () {
		let input = $(this);
		let studentId = input.data("id");
		let examNo = input.val().trim();

		clearTimeout(input.data("timer"));

		if (examNo === "") {
			input.removeClass("is-valid is-invalid");
			return;
		}

		let timer = setTimeout(function () {
			$.ajax({
				url: baseurl + "Master/updateSingleExamRegNo",
				type: "POST",
				dataType: "json",
				data: {
					Student_ID: studentId,
					University_Reg_No: examNo,
				},

				success: function (res) {
					if (res.status === true) {
						input.removeClass("is-invalid").addClass("is-valid");
					} else if (res.type === "duplicate") {
						input.removeClass("is-valid").addClass("is-invalid");

						swal({
							title: "Duplicate!",
							text: "Exam Register Number already exists.",
							icon: "warning",
							button: "OK",
						});
					}
				},
			});
		}, 600);

		input.data("timer", timer);
	});

	$("#Course_Type").on("change", function () {

    var Course_Type = $("#Course_Type").val();

    $.ajax({
        url: baseurl + "Management/Semester_List",
        type: "POST",
        data: { Course_Type },
        dataType: "json",
        success: function (response) {

            let responseData = response.Semester_List || [];

            let tbody = $("#Semester_Update_data tbody");
            tbody.empty();

            let index = 1;
            let uniqueBatches = {};

            $.each(responseData, function (i, item) {

                if (!uniqueBatches[item.Batch]) {
                    uniqueBatches[item.Batch] = true;

                    tbody.append(`
                        <tr>
                            <td>${index++}</td>
                            <td class="batch">${item.Batch}</td>
                            <td class="Semester">${item.Semester}</td>
                            <td class="Course">${item.Course}</td>
                            <td>
                                <input type="date"
                                       class="form-control Semester-Start"
                                       value="${item.Semester_Starting_Date || ''}">
                            </td>
                            <td>
                                <input type="date"
                                       class="form-control Semester-End"
                                       value="${item.Semester_Ending_Date || ''}">
                            </td>
                        </tr>
                    `);
                }
            });
        },
        error: function () {
            alert("Failed to load semester data");
        }
    });
});


$("#Semester_Update_data").on("change", 'input[type="date"]', function () {
		var $row = $(this).closest("tr");

		var Batch = $row.find(".batch").text();
		var Semester = $row.find(".Semester").text();
		var Course = $row.find(".Course").text();
		var startDate = $row.find(".Semester-Start").val();
		var endDate = $row.find(".Semester-End").val();
		var Course_Type = $("#Course_Type").val();

		$.ajax({
			type: "POST",
			url: baseurl + "Management/Semester_Update_Data",
			data: {
				Batch,Semester,Course,startDate,endDate,Course_Type
			},
			success: function (response) {
				// if(response == 1){
				// 	Swal.fire({
				// 		title: "Success",
				// 		text: "Semester details updated successfully!",
				// 		icon: "success",
				// 	});
				// }
			},
		});
	});



	$("#Issue_TC_View_Btn").on("click", function () {
		var Course_Type = $("#Course_Type").val();
		var Department = $("#Department").val();
		var Batch = $("#Batch").val();
		var Course = $("#Course").val();
		var Section = $("#Section").val();

		$.ajax({
			type: "POST",
			url: baseurl + "Management/Get_Students_List",
			data: {
				Course_Type,
				Department,
				Batch,
				Course,
				Section,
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
						{ orderable: false, targets: 6 }, // TC date column
					],
				});
			},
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
				url: baseurl + "Management/Save_TC_Received_Date",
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


$("#Add_Course").on("click", function () {
		var Duration_Year = $("#Duration_Year").val();
		var Department = $("#Department").val();
		var Course = $("#Course").val();
		var Course_Code = $("#Course_Code").val();
		var Course_Type = $("#Course_Type").val();

		$.ajax({
			url: baseurl + "Management/Add_Course_Details",
			type: "POST",
			data: { Duration_Year, Department, Course, Course_Code, Course_Type },
			dataType: "json",

			success: function (res) {
				if (res.status === true) {
					swal({
						icon: "success",
						title: "Success",
						text: "Course Added Successfully!",
					}).then(() => location.reload());
				} else if (res.type === "duplicate") {
					swal(
						"Duplicate",
						"Course Code already exists for this Department",
						"warning",
					);
				} else {
					swal("Error", "Course Insert Failed", "error");
				}
			},
		});
	});
	$(document).on("click", ".DeleteCourseBtn", function () {
		let Department = $(this).data("dept");
		let Course_Code = $(this).data("code");
		let Course_Type = $(this).data("type");

		swal({
			title: "Are you sure?",
			text: "This course will be removed!",
			icon: "warning",
			buttons: true,
			dangerMode: true,
		}).then((confirm) => {
			if (!confirm) return;

			$.ajax({
				url: baseurl + "Management/Delete_Course",
				type: "POST",
				data: { Department, Course_Code, Course_Type },
				dataType: "json",

				success: function (res) {
					if (res.status === true) {
						swal("Success", "Course removed successfully", "success").then(() =>
							location.reload(),
						);
					} else {
						swal("Error", "Delete Failed", "error");
					}
				},
			});
		});
	});


	$("#Add_Batch").on("click", function () {

    let Batch_Date_Range = $("#Batch_Date_Range").val();
    let Batch            = $("#Batch").val();
    let Course_Type      = $("#Course_Type").val();

    let emptyFields = [];

    if (!Batch_Date_Range) emptyFields.push("Batch Date Range");
    if (!Batch) emptyFields.push("Batch");
    if (!Course_Type) emptyFields.push("Course Type");

    if (emptyFields.length > 0) {
        showToastList(emptyFields);
        return;
    }

    $.ajax({
        url: baseurl + "Management/Insert_Batch",
        type: "POST",
        data: {
            Batch_Date_Range,
            Batch,
            Course_Type
        },
        dataType: "json",

        success: function (res) {

            if (res.status === true) {

                swal("Success", res.message, "success")
                    .then(() => location.reload());

            } 
            else if (res.type === "duplicate") {

                swal("Duplicate", res.message, "warning");

            } 
            else {

                swal("Error", res.message, "error");

            }
        },

        error: function () {
            swal("Error", "Server Error Occurred", "error");
        }
    });

});

$(document).on("change", ".SemesterDropdown", function () {

    let Semester = $(this).val();
    let Batch = $(this).data("batch");
    let Course_Type = $(this).data("type");

    $.ajax({
        url: baseurl + "Management/Update_Batch_Semester",
        type: "POST",
        data: {
            Batch,
            Course_Type,
            Semester
        },
        dataType: "json",

        beforeSend: function () {
            $("body").addClass("loading");   // optional loader
        },

        success: function (res) {

            $("body").removeClass("loading");

            if (res.status === true) {

                swal("Success", "Semester Updated Successfully", "success");

            } else {

                swal("Error", res.message || "Update Failed", "error");
            }
        },

        error: function () {
            $("body").removeClass("loading");
            swal("Error", "Server Error", "error");
        }
    });
});
$(document).on("change", ".BatchStatusDropdown", function () {

    let Status = $(this).val();
    let Batch = $(this).data("batch");
    let Course_Type = $(this).data("type");

    $.ajax({
        url: baseurl + "Management/Update_Batch_Status",
        type: "POST",
        data: { Batch, Course_Type, Status },
        dataType: "json",

        success: function (res) {

            if (res.status === true) {

                swal("Success", "Batch Status Updated", "success");

            } else {

                swal("Error", res.message || "Update Failed", "error");
            }
        }
    });
});

$("#Year").on("change", function () {
		let Year = $(this).val();

		$.ajax({
			url: baseurl + "Management/Filter_Holiday_By_Year",
			type: "POST",
			dataType: "json",
			data: { Year },

			success: function (response) {
				let $tbody = $("table tbody");
				$tbody.empty();

				if (!response.Holiday_List || response.Holiday_List.length === 0) {
					$tbody.html(`
                    <tr>
                        <td colspan="6" class="text-center text-danger font-weight-bold">
                            No Holiday Records Found
                        </td>
                    </tr>
                `);
					return;
				}

				response.Holiday_List.forEach((Row, index) => {
					let badgeClass =
						Row.Status === "Holiday" ? "badge-danger" : "badge-success";

					$tbody.append(`
                    <tr>
                        <td>${index + 1}</td>
                        <td><span class="badge badge-primary">${Row.Month}</span></td>
                        <td>${FormatDate(Row.Date)}</td>
                        <td><span class="badge ${badgeClass}">${Row.Status}</span></td>
                        <td>${Row.Working_Day}</td>
                        <td>
                            <i class="fa fa-trash text-danger DeleteHolidayBtn"
                               style="cursor:pointer;"
                               data-date="${Row.Date}">
                            </i>
                        </td>
                    </tr>
                `);
				});
			},
		});
	});
	$("#Add_Day").on("click", function () {
		let Date = $("#Date").val();
		let Working_Type = $("#Working_Type").val();
		let Day = $("#Day").val();

		if (!Date) {
			swal("Warning", "Please Select Date", "warning");
			return;
		}

		$.ajax({
			url: baseurl + "Management/Insert_Holiday",
			type: "POST",
			dataType: "json",
			data: { Date, Working_Type, Day },

			success: function (response) {
				if (response.status) {
					swal("Success", response.message, "success");
					$("#Year").trigger("change"); // ✅ Reload table
				} else {
					swal("Warning", response.message, "warning");
				}
			},
		});
	});
	$(document).on("click", ".DeleteHolidayBtn", function () {
		let Date = $(this).data("date");
		let row = $(this).closest("tr");

		swal({
			title: "Delete this day?",
			type: "warning",
			showCancelButton: true,
		}).then(function (result) {
			if (result.value) {
				$.ajax({
					url: baseurl + "Management/Delete_Holiday",
					type: "POST",
					dataType: "json",
					data: { Date },

					success: function (response) {
						if (response.status) {
							row.fadeOut(300);
							swal("Deleted", response.message, "success");
						}
					},
				});
			}
		});
	});
	function FormatDate(dateString) {
		let d = new Date(dateString);

		let day = String(d.getDate()).padStart(2, "0");
		let month = String(d.getMonth() + 1).padStart(2, "0");
		let year = d.getFullYear();

		return `${day}-${month}-${year}`;
	}
});
