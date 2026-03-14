$(document).ready(function () {
	var Today = new Date();
	var Day = ("0" + Today.getDate()).slice(-2);
	var Month = ("0" + (Today.getMonth() + 1)).slice(-2);
	var Year = Today.getFullYear();
	var CurrentDate = Year + "-" + Month + "-" + Day;

	$("#SMS_Send_Date").val(CurrentDate);

	$.ajax({
		url: baseurl + "Approve/Course_Type",
		type: "POST",
		success: function (response) {
			var ResponseData = JSON.parse(response);
			var Course_Type_Details = ResponseData.Course_Type_Detail;

			$("#Course_Type").prepend(`<option value="">Course Type</option>`);

			Course_Type_Details.forEach(function (item) {
				$("#Course_Type").append(
					`<option value="${item.Course_Type}">${item.Course_Type}</option>`
				);
			});
		},
	});

	$.ajax({
		url: baseurl + "SMS/Balance",
		type: "GET",
		dataType: "json",
		success: function (response) {
			var creditsString = response.Data[0].Credits;
			var credits = creditsString.replace("CREDITS", "").split(".")[0];
			$("#SMS_Balance").val(credits);
		},
		error: function (xhr, status, error) {
			console.error("Error fetching balance:", error);
		},
	});

	$.ajax({
		url: baseurl + "SMS/Sender_ID",
		type: "GET",
		dataType: "json",
		success: function (response) {
			var options = '<option value="">Sender ID</option>';

			$.each(response.Data, function (index, item) {
				options +=
					'<option value="' +
					item.SenderId +
					'">' +
					item.SenderId +
					"</option>";
			});

			$("#SMS_Sender_ID").html(options);
		},
		error: function (xhr, status, error) {
			console.error(error);
		},
	});

	let Absent_Student_Data = [];

	$("#View_Absent_Student").on("click", function () {
		let Date = $("#SMS_Send_Date").val();
		let Course_Type = $("#Course_Type").val();

		$.ajax({
			url: baseurl + "Admin/Get_Absent_List",
			type: "POST",
			data: {
				Date,
				Course_Type,
			},
			success: function (response) {
				const ResponseData = JSON.parse(response);
				const Absent_List = ResponseData.Get_Absent_List;
				Absent_Student_Data = Absent_List;

				let table = $("#Absent_Student_Table");

				if ($.fn.DataTable.isDataTable(table)) {
					table.DataTable().clear().destroy();
				}

				let tbody = table.find("tbody");
				tbody.empty();

				if (Absent_List.length > 0) {
					$.each(Absent_List, function (index, student) {
						let row = `
                <tr>
                    <td class="text-center">${index + 1}</td>
                    <td class="text-center">${student.Student_ID}</td>
                    <td class="text-center">${student.FirstName}</td>
                    <td class="text-center">${student.Father_Mobile}</td>
                    <td class="text-center">${student.Course}</td>
                    <td class="text-center">${student.Attendance_Status}</td>
                    <td class="text-center">${student.Gender}</td>
                    <td class="text-center">
                        <a href="javascript:void(0);"
                           data-toggle="popover"
                           data-html="true"
                           data-trigger="click"
                           title="Information"
                           data-content="
                               <strong>Created By:</strong> ${
																	student.CreatedBy || "-"
																}<br>
                               <strong>Created Time:</strong> ${
																	student.CreatedTime || "-"
																}<br>
                               <strong>Updated By:</strong> ${
																	student.UpdatedBy || "-"
																}<br>
                               <strong>Updated Time:</strong> ${
																	student.UpdatedTime || "-"
																}<br>"
                           style="color:#17a2b8; font-size:20px;">
                            <i class="fa fa-info-circle"></i>
                        </a>
                    </td>
                </tr>
            `;

						tbody.append(row);
					});
				} else {
					tbody.append(`
            <tr>
                <td colspan="8" class="text-center text-danger">No Absent Students Found</td>
            </tr>
        `);
				}

				

				$('[data-toggle="popover"]').popover();
			},
		});
	});


	// $("#Send_SMS_Parent").on("click", function (e) {
	// 	let emptyFields = [];

	// 	let Date = $("#SMS_Send_Date").val();
	// 	let Course_Type = $("#Course_Type").val();
	// 	let Sender_ID = $("#SMS_Sender_ID").val();

	// 	if (!Course_Type) emptyFields.push("Course Type");
	// 	if (!Date) emptyFields.push("Date");
	// 	if (!Sender_ID) emptyFields.push("Sender ID");

	// 	if (emptyFields.length > 0) {
	// 		e.preventDefault();
	// 		showToastList(emptyFields);
	// 		return false;
	// 	}

	// 	$.ajax({
	// 		url: baseurl + "SMS/Send_Absent_SMS",
	// 		type: "POST",
	// 		data: {
	// 			Date: Date,
	// 			Course_Type: Course_Type,
	// 			Sender_ID: Sender_ID,
	// 			Absent_List: JSON.stringify(Absent_Student_Data),
	// 		},
	// 		dataType: "json",
	// 		success: function (response) {
	// 			if (response.success) {
	// 				swal({
	// 					type: "success",
	// 					title: "Success",
	// 					text: response.message,
	// 					confirmButtonText: "OK",
	// 				}).then(function () {
    //         location.reload();
    //     });
	// 			} else {
	// 				swal({
	// 					type: "error",
	// 					title: "Error",
	// 					text: response.message,
	// 					confirmButtonText: "OK",
	// 				});
	// 			}
	// 		},
	// 		error: function (xhr, status, error) {
	// 			swal({
	// 				type: "error",
	// 				title: "AJAX Error",
	// 				text: error,
	// 				confirmButtonText: "OK",
	// 			});
	// 		},
	// 	});
	// });


$("#Send_SMS_Parent").on("click", function (e) {

    let emptyFields = [];

    let Date = $("#SMS_Send_Date").val();
    let Course_Type = $("#Course_Type").val();
    let Sender_ID = $("#SMS_Sender_ID").val();

    if (!Course_Type) emptyFields.push("Course Type");
    if (!Date) emptyFields.push("Date");
    if (!Sender_ID) emptyFields.push("Sender ID");

    if (emptyFields.length > 0) {
        e.preventDefault();
        showToastList(emptyFields);
        return false;
    }

    // ✅ SHOW LOADER
    $("#SmsLoader").fadeIn(200);

    // ✅ DISABLE BUTTON (Very Important)
    $("#Send_SMS_Parent").prop("disabled", true);

    $.ajax({
        url: baseurl + "SMS/Send_Absent_SMS",
        type: "POST",
        data: {
            Date: Date,
            Course_Type: Course_Type,
            Sender_ID: Sender_ID,
            Absent_List: JSON.stringify(Absent_Student_Data),
        },
        dataType: "json",

        success: function (response) {

            // ✅ HIDE LOADER
            $("#SmsLoader").fadeOut(200);

            $("#Send_SMS_Parent").prop("disabled", false);

            if (response.success) {

                swal({
                    type: "success",
                    title: "Success",
                    text: response.message,
                    confirmButtonText: "OK",
                }).then(function () {
                    location.reload();
                });

            } else {

                swal({
                    type: "error",
                    title: "Error",
                    text: response.message,
                    confirmButtonText: "OK",
                });
            }
        },

        error: function (xhr, status, error) {

            // ✅ HIDE LOADER EVEN ON ERROR
            $("#SmsLoader").fadeOut(200);

            $("#Send_SMS_Parent").prop("disabled", false);

            swal({
                type: "error",
                title: "AJAX Error",
                text: error,
                confirmButtonText: "OK",
            });
        }
    });
});

	$("#View_SMS_Report").on("click", function () {
		let SMS_Send_Date = $("#SMS_Send_Date").val();

		$.ajax({
			url: baseurl + "SMS/Send_Report",
			type: "POST",
			data: { SMS_Send_Date: SMS_Send_Date },
			dataType: "json",
			success: function (response) {
				let SMS_Send_Report = response.SMS_Send_Report;
				let tbody = $("#SMS_Report_Table tbody");
				tbody.empty();

				if (SMS_Send_Report && SMS_Send_Report.length > 0) {
					SMS_Send_Report.forEach(function (item, index) {
						let deliverdDate = item.Date ? item.CreatedTime : "-";

						let statusBadge =
							item.Status === "DELIVERED"
								? '<span class="badge border border-success text-success">DELIVERED</span>'
								: '<span class="badge border border-danger text-danger">FAILED</span>';

						let row = `<tr>
                        <td class="text-center">${index + 1}</td>
                        <td class="text-center">${
													item.Father_Mobile || "-"
												}</td>
                        <td>${item.Message || "-"}</td>
                        <td class="text-center">${item.Date || "-"}</td>
                        <td class="text-center">${deliverdDate}</td>
                        <td class="text-center">${statusBadge}</td>
                    </tr>`;

						tbody.append(row);
					});
				} else {
					tbody.append(
						'<tr><td colspan="6" class="text-center">No records found</td></tr>'
					);

					swal({
						title: "No Records",
						text: "No SMS report found for the selected date.",
						type: "info",
						confirmButtonText: "OK",
					});
				}


				
			},
			error: function (xhr, status, error) {
				swal({
					title: "AJAX Error",
					text: error,
					type: "error",
					confirmButtonText: "OK",
				});
			},
		});
	});
});
