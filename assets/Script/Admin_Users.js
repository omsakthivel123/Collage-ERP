$(document).ready(function () {
	$.ajax({
		url: baseurl + "Management/Departments",
		type: "POST",
		success: function (response) {
			let ResponseData =
				typeof response === "string" ? JSON.parse(response) : response;

			let Departments = ResponseData.Departments || [];

			$("#Department").html('<option value="">Select Department</option>');

			Departments.forEach(function (item) {
				$("#Department").append(
					`<option value="${item.Department}">
                ${item.Department}
             </option>`,
				);
			});
		},
	});

	$("#Department").on("change", function () {
		var Department = $(this).val();

		if (!Department) {
			$("#Faculty").html('<option value="">Select Faculty</option>');
			return;
		}
		$.ajax({
			url: baseurl + "Management/Faculty",
			type: "POST",
			data: { Department: Department },
			dataType: "json",

			success: function (response) {
				let Faculty = response.Faculty || [];

				$("#Faculty").html('<option value="">Select Faculty</option>');
				$("#Faculty_ID").val(""); // reset hidden field

				Faculty.forEach(function (item) {
					let FacultyName =
						item.FirstName + (item.Initial ? " " + item.Initial : "");

					$("#Faculty").append(
						`<option value="${item.Faculty_ID}">
                    ${FacultyName}
                 </option>`,
					);
				});
			},

			error: function () {
				$("#Faculty").html('<option value="">Unable to load faculty</option>');
				$("#Faculty_ID").val("");
			},
		});
	});

	$("#Faculty").on("change", function () {
		let Faculty_ID = $(this).val();
		$("#Faculty_ID").val(Faculty_ID);
	});

	$("#Assigen_Faculty").on("click", function () {
		let Department = $("#Department").val();
		let Faculty_ID = $("#Faculty_ID").val();

		if (!Department || !Faculty_ID) {
			swal("Error", "Please select Department and Faculty", "error");
			return;
		}

		$.ajax({
			url: baseurl + "Management/Asigen_Admin",
			type: "POST",
			data: {
				Department: Department,
				Faculty: $("#Faculty").val(),
				Faculty_ID: Faculty_ID,
			},
			dataType: "json",

			success: function (response) {
				if (response.status === true) {
					swal({
						title: "Success!",
						text: response.message,
						type: "success",
						button: "OK",
					}).then(function () {
						location.reload();
					});
				} else {
					swal({
						title: "Error!",
						text: response.message,
						type: "error",
						button: "OK",
					});
				}
			},

			error: function () {
				swal({
					title: "Error!",
					text: "Server error occurred",
					type: "error",
					button: "OK",
				});
			},
		});
	});
});

$(document).ready(function () {
	let Page_Name = $("#Page_Name").val(); // IMPORTANT

	if (Page_Name === "Application_Settings") {
		$(document).on("change", ".rights-toggle, #Attendance_Entry", function () {
			let column = $(this).data("key");

			if (!column) {
				column = "Student_Attendance_Entry";
			}

			let status = $(this).is(":checked") ? 1 : 0;

			$.ajax({
				url: baseurl + "Admin/updateUserRights",
				type: "POST",
				dataType: "json",
				data: {
					column: column,
					status: status,
				},
				success: function (response) {
					if (response.status === "success") {
						console.log(column + " updated to " + status);
					} else {
						alert("Update Failed");
					}
				},
				error: function (xhr) {
					console.log(xhr.responseText);
					alert("Server Error");
				},
			});
		});

		$(document).on("change", "#From_Date, #To_Date", function () {
			let fromDate = $("#From_Date").val();
			let toDate = $("#To_Date").val();

			if (!fromDate || !toDate) return;

			let dateRange = fromDate + " to " + toDate;

			$.ajax({
				url: baseurl + "Admin/updateAttendanceDateRange",
				type: "POST",
				dataType: "json",
				data: {
					Attendance_Date_Range: dateRange,
				},
				success: function (response) {
					if (response.status === "success") {
						console.log("Date Range Updated:", dateRange);
					} else {
						alert("Update Failed");
					}
				},
				error: function (xhr) {
					console.log(xhr.responseText);
					alert("Server Error");
				},
			});
		});
		$(document).on("change", ".rights-select", function () {
			let column = $(this).data("column");
			let value = $(this).val();

			$.ajax({
				url: baseurl + "Admin/updateUserRightsSettings",
				type: "POST",
				dataType: "json",
				data: {
					column: column,
					value: value,
				},
				success: function (response) {
					if (response.status === "success") {
						console.log(column + " updated to " + value);
					} else {
						alert("Update Failed");
					}
				},
				error: function (xhr) {
					console.log(xhr.responseText);
					alert("Server Error");
				},
			});
		});

$(document).ready(function () {

    // If using Select2
    $('#Disabled_Batches').select2({
        width: '100%',
        closeOnSelect: false
    });

    // IMPORTANT: use change, NOT click
    $('#Disabled_Batches').on('change', function () {

        let disabledBatches = $(this).val() || [];

        console.log(disabledBatches); // Check in console

        $.ajax({
            url: baseurl + "Admin/Save_Application_Settings",
            type: "POST",
            data: {
                Disabled_Batches: disabledBatches
            },
            dataType: "json",
            success: function (response) {
                if (response.status === true) {
                    console.log("Saved Successfully");
                }
            },
            error: function () {
                console.log("AJAX Error");
            }
        });

    });

});
	}
});
