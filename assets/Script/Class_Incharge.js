$(document).ready(function () {
	var Today = new Date();
	var Day = ("0" + Today.getDate()).slice(-2);
	var Month = ("0" + (Today.getMonth() + 1)).slice(-2);
	var Year = Today.getFullYear();
	var CurrentDate = Year + "-" + Month + "-" + Day;

	$("#Attendance_Date").val(CurrentDate);

	var Page_Name = $("#Page_Name").val();

	if (Page_Name == "Student_Attendance_Entry") {
		$("#Department").on("change", function () {
			let Department = $(this).val();

			$("#Course_Type").empty();
			$("#Batch").empty();
			$("#Course").empty();
			$("#Section").empty();

			if (!Department) return;

			$.ajax({
				url: baseurl + "Class_Incharge/Assign_Course_Type",
				type: "POST",
				data: { Department },
				success: function (response) {
					let ResponseData = JSON.parse(response);
					let Course_Type_Details = ResponseData.Assign_Course_Type;

					$("#Course_Type").append(
						`<option value="">Select Course Type</option>`,
					);

					Course_Type_Details.forEach((item) => {
						$("#Course_Type").append(
							`<option value="${item.Course_Type}">${item.Course_Type}</option>`,
						);
					});
				},
			});
		});


		$("#Course_Type").on("change", function () {

    let Department = $("#Department").val();
    let Course_Type = $(this).val();

    $("#Batch").empty().append(`<option value="">Select Batch</option>`);

    if (!Course_Type || !Department) return;

    $.ajax({
        url: baseurl + "Class_Incharge/Assign_Batch_Attendance",
        type: "POST",
        data: {
            Department: Department,
            Course_Type: Course_Type
        },
        dataType: "json",
        success: function (response) {

            if (!response.Assign_Batch) return;

            response.Assign_Batch.forEach((item) => {

                $("#Batch").append(
                    `<option value="${item.Batch}">
                        ${item.Batch}
                     </option>`
                );

            });
        }
    });

});

		$("#Batch").on("change", function () {
			let Department = $("#Department").val();
			let Course_Type = $("#Course_Type").val();
			let Batch = $(this).val();

			$("#Course").empty();
			$("#Section").empty();

			if (!Batch) return;

			$.ajax({
				url: baseurl + "Class_Incharge/Assign_Course",
				type: "POST",
				data: { Department, Course_Type, Batch },
				success: function (response) {
					let ResponseData = JSON.parse(response);
					let Course_Detail = ResponseData.Assign_Course;

					$("#Course").append(`<option value="">Select Course</option>`);

					Course_Detail.forEach((item) => {
						$("#Course").append(
							`<option value="${item.Course}">${item.Course}</option>`,
						);
					});
				},
			});
		});

		$("#Course").on("change", function () {
			let Department = $("#Department").val();
			let Course_Type = $("#Course_Type").val();
			let Batch = $("#Batch").val();
			let Course = $(this).val();

			$("#Section").empty();

			if (!Course) return;

			$.ajax({
				url: baseurl + "Class_Incharge/Assign_Section",
				type: "POST",
				data: { Department, Course_Type, Batch, Course },
				success: function (response) {
					let ResponseData = JSON.parse(response);
					let Section_Detail = ResponseData.Assign_Section;

					$("#Section").append(`<option value="">Select Section</option>`);

					Section_Detail.forEach((item) => {
						$("#Section").append(
							`<option value="${item.Section}">${item.Section}</option>`,
						);
					});
				},
			});
		});

	
		// 	$(document).on("click", "#Attendance_List_Btn", function () {
		// 	let emptyFields = [];

		// 	let Department = $("#Department").val();
		// 	let Course_Type = $("#Course_Type").val();
		// 	let Batch = $("#Batch").val();
		// 	let Course = $("#Course").val();
		// 	let Section = $("#Section").val();
		// 	let Attendance_Date = $("#Attendance_Date").val();

		// 	if (!Department) emptyFields.push("Department");
		// 	if (!Course_Type) emptyFields.push("Course Type");
		// 	if (!Batch) emptyFields.push("Batch");
		// 	if (!Course) emptyFields.push("Course");
		// 	if (!Section) emptyFields.push("Section");
		// 	if (!Attendance_Date) emptyFields.push("Attendance Date");

		// 	if (emptyFields.length > 0) {
		// 		showToastList(emptyFields);
		// 		return;
		// 	}

		// 	$("#Attendance_List_Btn").prop("disabled", true);

		// 	$.ajax({
		// 		url: baseurl + "Class_Incharge/Student_Attendance_Data",
		// 		type: "POST",
		// 		dataType: "json",
		// 		data: {
		// 			Department,
		// 			Course_Type,
		// 			Batch,
		// 			Course,
		// 			Section,
		// 			Attendance_Date,
		// 		},
		// 		success: function (response) {
		// 			var Student_Attendance_Data = response.Student_Attendance_Data;
		// 			var $tbody = $("#Student_Attendance_Entry tbody");
		// 			$tbody.empty();

		// 			$("#Total_Present").val("");
		// 			$("#Total_Absent").val("");
		// 			$("#Total_Late").val("");
		// 			$("#Total_OD").val("");

		// 			if (
		// 				!Student_Attendance_Data ||
		// 				Student_Attendance_Data.length === 0
		// 			) {
		// 				$tbody.append(`
        //     <tr>
        //         <td colspan="13" style="text-align:center; color:red; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">
        //             No attendance data found
        //         </td>
        //     </tr>
        // `);
		// 				return;
		// 			}

		// 			Student_Attendance_Data.sort(function (a, b) {
		// 				let rollA = (a.Roll_No || "").toString().trim();
		// 				let rollB = (b.Roll_No || "").toString().trim();

		// 				if (!isNaN(rollA) && !isNaN(rollB)) {
		// 					return Number(rollA) - Number(rollB);
		// 				}

		// 				return rollA.localeCompare(rollB, undefined, {
		// 					numeric: true,
		// 					sensitivity: "base",
		// 				});
		// 			});

		// 			$("#Student_Attendance_Entry").show();

		// 			function selectBox(value) {
		// 				return `
        //     <select style="width:100%; padding:2px; white-space:nowrap; text-align:center;">
        //         <option value="P" ${
		// 							value === "P" || value === "" || value == null
		// 								? "selected"
		// 								: ""
		// 						}>P</option>
        //         <option value="A" ${value === "A" ? "selected" : ""}>A</option>
        //         <option value="LA" ${
		// 							value === "LA" ? "selected" : ""
		// 						}>LA</option>
        //         <option value="OD" ${
		// 							value === "OD" ? "selected" : ""
		// 						}>OD</option>
        //     </select>
        // `;
		// 			}

		// 			let totalP = 0,
		// 				totalA = 0,
		// 				totalLA = 0,
		// 				totalOD = 0;

		// 			$.each(Student_Attendance_Data, function (index, row) {
		// 				let periods = [row.H1, row.H2, row.H3, row.H4, row.H5, row.H6];
		// 				let studentStatus = "P";

		// 				if (periods.includes("A")) studentStatus = "A";
		// 				else if (periods.includes("LA")) studentStatus = "LA";
		// 				else if (periods.includes("OD")) studentStatus = "OD";

		// 				if (studentStatus === "P") totalP++;
		// 				else if (studentStatus === "A") totalA++;
		// 				else if (studentStatus === "LA") totalLA++;
		// 				else if (studentStatus === "OD") totalOD++;

		// 				let tr = `
        //     <tr>
        //         <td style="white-space:nowrap; text-align:center; padding:5px;">${
		// 							index + 1
		// 						}</td>
        //         <td style="white-space:nowrap; text-align:center; padding:5px;">${
		// 							row.Roll_No || ""
		// 						}</td>
        //         <td style="white-space:nowrap; text-align:center; padding:5px;">${
		// 							row.Student_Name || ""
		// 						}</td>
        //         <td style="white-space:nowrap; text-align:center; padding:5px;">${
		// 							row.Exam_Reg_No || ""
		// 						}</td>
        //         <td style="white-space:nowrap; text-align:center; padding:5px;">${
		// 							row.Semester || ""
		// 						}</td>
        //         <td style="white-space:nowrap; text-align:center; padding:5px;">${
		// 							row.Date || ""
		// 						}</td>
        //         <td style="text-align:center; padding:5px;">${selectBox(
		// 							row.H1,
		// 						)}</td>
        //         <td style="text-align:center; padding:5px;">${selectBox(
		// 							row.H2,
		// 						)}</td>
        //         <td style="text-align:center; padding:5px;">${selectBox(
		// 							row.H3,
		// 						)}</td>
        //         <td style="text-align:center; padding:5px;">${selectBox(
		// 							row.H4,
		// 						)}</td>
        //         <td style="text-align:center; padding:5px;">${selectBox(
		// 							row.H5,
		// 						)}</td>
        //         <td style="text-align:center; padding:5px;">${selectBox(
		// 							row.H6,
		// 						)}</td>
        //         <td style="text-align:center; padding:5px;">
        //             <a href="javascript:void(0);" data-toggle="popover" data-html="true" data-trigger="click"
        //                data-template='<div class="popover custom-popover" role="tooltip"><div class="arrow"></div><h3 class="popover-header"></h3><div class="popover-body"></div></div>'
        //                data-content="
        //                    <strong>Created By:</strong> ${
		// 													row.CreatedBy || "-"
		// 												}<br>
        //                    <strong>Created Time:</strong> ${
		// 													row.CreatedTime || "-"
		// 												}<br>
        //                    <strong>Updated By:</strong> ${
		// 													row.UpdatedBy || "-"
		// 												}<br>
        //                    <strong>Updated Time:</strong> ${
		// 													row.UpdatedTime || "-"
		// 												}<br>"
        //                title="Information"
        //                style="color:#17a2b8; font-size:20px;">
        //                 <i class="fa fa-info-circle"></i>
        //             </a>
        //         </td>
        //     </tr>
        // `;
		// 				$tbody.append(tr);
		// 			});

		// 			$('[data-toggle="popover"]').popover();

		// 			$("#Total_Present").val(totalP);
		// 			$("#Total_Absent").val(totalA);
		// 			$("#Total_Late").val(totalLA);
		// 			$("#Total_OD").val(totalOD);
		// 		},
		// 		error: function () {
		// 			alert("Server error. Please try again.");
		// 		},
		// 		complete: function () {
		// 			$("#Attendance_List_Btn").prop("disabled", false);
		// 		},
		// 	});
		// });












		// $(document).on("click", "#Attendance_List_Btn", function () {
// 			let emptyFields = [];

// 			let Department = $("#Department").val();
// 			let Course_Type = $("#Course_Type").val();
// 			let Batch = $("#Batch").val();
// 			let Course = $("#Course").val();
// 			let Section = $("#Section").val();
// 			let Attendance_Date = $("#Attendance_Date").val();

// 			if (!Department) emptyFields.push("Department");
// 			if (!Course_Type) emptyFields.push("Course Type");
// 			if (!Batch) emptyFields.push("Batch");
// 			if (!Course) emptyFields.push("Course");
// 			if (!Section) emptyFields.push("Section");
// 			if (!Attendance_Date) emptyFields.push("Attendance Date");

// 			if (emptyFields.length > 0) {
// 				showToastList(emptyFields);
// 				return;
// 			}

// 			$("#Attendance_List_Btn").prop("disabled", true);

// 			$.ajax({
// 				url: baseurl + "Class_Incharge/Student_Attendance_Data",
// 				type: "POST",
// 				dataType: "json",
// 				data: {
// 					Department,
// 					Course_Type,
// 					Batch,
// 					Course,
// 					Section,
// 					Attendance_Date,
// 				},

// 				success: function (response) {
// 					var $tbody = $("#Student_Attendance_Entry tbody");

// 					$tbody.empty();

// 					$("#Total_Present").val("");
// 					$("#Total_Absent").val("");
// 					$("#Total_Late").val("");
// 					$("#Total_OD").val("");

// 					$("#Student_Attendance_Entry").show();

// 					/* ✅ ERP CALENDAR VALIDATION */

// 					if (!response.status && response.type === "calendar_missing") {
// 						$tbody.html(`
//                     <tr>
//                         <td colspan="13" style="
//                             text-align:center;
//                             font-weight:bold;
//                             font-size:16px;
//                             color:#d9534f;
//                             padding:20px;">
//                             📅 ${Attendance_Date} <br>
//                             ${response.message}
//                         </td>
//                     </tr>
//                 `);

// 						return;
// 					}

// 					if (!response.status && response.type === "session_expired") {
// 						swal("Session Expired", response.message, "warning").then(() =>
// 							location.reload(),
// 						);

// 						return;
// 					}

// 					var Student_Attendance_Data = response.Student_Attendance_Data;

// 					if (
// 						!Student_Attendance_Data ||
// 						Student_Attendance_Data.length === 0
// 					) {
// 						$tbody.append(`
//                     <tr>
//                         <td colspan="13" style="text-align:center; color:red; font-weight:bold;">
//                             No attendance data found
//                         </td>
//                     </tr>
//                 `);

// 						return;
// 					}

// 					let isFullHoliday = Student_Attendance_Data.every(
// 						(row) => row.Attendance_Status === "Holiday",
// 					);

// 					if (isFullHoliday) {
// 						$tbody.html(`
//                     <tr>
//                         <td colspan="13" style="
//                             text-align:center;
//                             font-weight:bold;
//                             font-size:16px;
//                             color:#d9534f;
//                             padding:15px;">
//                             📅 ${Attendance_Date} is declared as HOLIDAY
//                         </td>
//                     </tr>
//                 `);

// 						return;
// 					}

// 					Student_Attendance_Data.sort((a, b) =>
// 						(a.Roll_No || "").localeCompare(b.Roll_No || "", undefined, {
// 							numeric: true,
// 						}),
// 					);

// 					function selectBox(value, isHoliday) {
// 						if (isHoliday) {
// 							return `
//                         <select disabled class="attendance-select" style="width:100%;text-align:center;background:#f5f5f5;">
//                             <option value="H" selected>H</option>
//                         </select>
//                     `;
// 						}

// 						return `
//                     <select class="attendance-select" style="width:100%;text-align:center;">
//                         <option value="P" ${value === "P" || value === "" || value == null ? "selected" : ""}>P</option>
//                         <option value="A" ${value === "A" ? "selected" : ""}>A</option>
//                         <option value="LA" ${value === "LA" ? "selected" : ""}>LA</option>
//                         <option value="OD" ${value === "OD" ? "selected" : ""}>OD</option>
//                     </select>
//                 `;
// 					}

// 					$.each(Student_Attendance_Data, function (index, row) {
// 						let isHoliday = row.Attendance_Status === "Holiday";

// 						let tr = `
//                     <tr class="${isHoliday ? "holiday-row" : ""}">

//                         <td style="white-space:nowrap; text-align:center; padding:5px;">${index + 1}</td>
//                         <td style="white-space:nowrap; text-align:center; padding:5px;">${row.Roll_No || ""}</td>
//                         <td style="white-space:nowrap; text-align:center; padding:5px;">${row.Student_Name || ""}</td>
//                         <td style="white-space:nowrap; text-align:center; padding:5px;">${row.Exam_Reg_No || ""}</td>
//                         <td style="white-space:nowrap; text-align:center; padding:5px;">${row.Semester || ""}</td>

//                         <td style="white-space:nowrap; text-align:center; padding:5px;">
//                             ${row.Date || ""}
//                             ${isHoliday ? '<span style="color:red;font-weight:bold;"> (Holiday)</span>' : ""}
//                         </td>

//                         <td style="white-space:nowrap; text-align:center; padding:5px;">${selectBox(row.H1, isHoliday)}</td>
//                         <td style="white-space:nowrap; text-align:center; padding:5px;">${selectBox(row.H2, isHoliday)}</td>
//                         <td style="white-space:nowrap; text-align:center; padding:5px;">${selectBox(row.H3, isHoliday)}</td>
//                         <td style="white-space:nowrap; text-align:center; padding:5px;">${selectBox(row.H4, isHoliday)}</td>
//                         <td style="white-space:nowrap; text-align:center; padding:5px;">${selectBox(row.H5, isHoliday)}</td>
//                         <td style="white-space:nowrap; text-align:center; padding:5px;">${selectBox(row.H6, isHoliday)}</td>

//                        <td style="text-align:center; padding:5px;">
//                    <a href="javascript:void(0);" data-toggle="popover" data-html="true" data-trigger="click"
//                        data-template='<div class="popover custom-popover" role="tooltip"><div class="arrow"></div><h3 class="popover-header"></h3><div class="popover-body"></div></div>'
//                         data-content="
//                        <strong>Created By:</strong> ${row.CreatedBy || "-"}<br>
//                            <strong>Created Time:</strong> ${
// 															row.CreatedTime || "-"
// 														}<br>
//                            <strong>Updated By:</strong> ${
// 															row.UpdatedBy || "-"
// 														}<br>
//                            <strong>Updated Time:</strong> ${
// 															row.UpdatedTime || "-"
// 														}<br>"
//                        title="Information"
//                        style="color:#17a2b8; font-size:20px;">
//                         <i class="fa fa-info-circle"></i>
//                     </a>
//                 </td>
//                     </tr>
//                 `;

// 						$tbody.append(tr);
// 					});

// 					$('[data-toggle="popover"]').popover();

// 					/* ✅ INITIAL TOTAL CALCULATION */
// 					RecalculateTotals();
// 				},

// 				complete: function () {
// 					$("#Attendance_List_Btn").prop("disabled", false);
// 				},
// 			});
// 		});

// 		/* ✅✅✅ ERP LIVE TOTAL ENGINE */

// 		function RecalculateTotals() {
// 			let totalP = 0,
// 				totalA = 0,
// 				totalLA = 0,
// 				totalOD = 0;

// 			$("#Student_Attendance_Entry tbody tr").each(function () {
// 				let isHoliday = $(this).hasClass("holiday-row");

// 				if (isHoliday) return;

// 				let statuses = [];

// 				$(this)
// 					.find(".attendance-select")
// 					.each(function () {
// 						statuses.push($(this).val());
// 					});

// 				let studentStatus = "P";

// 				if (statuses.includes("A")) studentStatus = "A";
// 				else if (statuses.includes("LA")) studentStatus = "LA";
// 				else if (statuses.includes("OD")) studentStatus = "OD";

// 				if (studentStatus === "P") totalP++;
// 				if (studentStatus === "A") totalA++;
// 				if (studentStatus === "LA") totalLA++;
// 				if (studentStatus === "OD") totalOD++;
// 			});

// 			$("#Total_Present").val(totalP);
// 			$("#Total_Absent").val(totalA);
// 			$("#Total_Late").val(totalLA);
// 			$("#Total_OD").val(totalOD);
// 		}

// 		/* ✅ LIVE UPDATE */

// 		$(document).on("change", ".attendance-select", function () {
// 			RecalculateTotals();
// 		});

// 		$("#Attendance_Update_Btn").on("click", function () {
// 			let emptyFields = [];

// 			let Department = $("#Department").val();
// 			let Course_Type = $("#Course_Type").val();
// 			let Batch = $("#Batch").val();
// 			let Course = $("#Course").val();
// 			let Section = $("#Section").val();
// 			let Attendance_Date = $("#Attendance_Date").val();

// 			if (!Department) emptyFields.push("Department");
// 			if (!Course_Type) emptyFields.push("Course Type");
// 			if (!Batch) emptyFields.push("Batch");
// 			if (!Course) emptyFields.push("Course");
// 			if (!Section) emptyFields.push("Section");
// 			if (!Attendance_Date) emptyFields.push("Attendance Date");

// 			if (emptyFields.length > 0) {
// 				showToastList(emptyFields);
// 				return;
// 			}

// 			let attendanceData = [];
// 			$("#Student_Attendance_Entry tbody tr").each(function () {
// 				let $tr = $(this);
// 				let Roll_No = $tr.find("td:eq(1)").text().trim();
// 				let H1 = $tr.find("td:eq(6) select").val();
// 				let H2 = $tr.find("td:eq(7) select").val();
// 				let H3 = $tr.find("td:eq(8) select").val();
// 				let H4 = $tr.find("td:eq(9) select").val();
// 				let H5 = $tr.find("td:eq(10) select").val();
// 				let H6 = $tr.find("td:eq(11) select").val();

// 				attendanceData.push({
// 					Roll_No,
// 					H1,
// 					H2,
// 					H3,
// 					H4,
// 					H5,
// 					H6,
// 				});
// 			});

// 			if (attendanceData.length === 0) {
// 				alert("No attendance data to update!");
// 				return;
// 			}

// 			$("#Attendance_Update_Btn").prop("disabled", true);

// 			$.ajax({
// 				url: baseurl + "Class_Incharge/Update_Student_Attendance",
// 				type: "POST",
// 				dataType: "json",
// 				data: {
// 					Department,
// 					Course_Type,
// 					Batch,
// 					Course,
// 					Section,
// 					Attendance_Date,
// 					attendanceData,
// 				},
// 				success: function (response) {
// 					var Update_Student_Attendance =
// 						response.Update_Student_Attendance || response;

// 					if (Update_Student_Attendance.success === true) {
// 						swal({
// 							title: "Good job!",
// 							text: Update_Student_Attendance.message,
// 							type: "success",
// 							showCancelButton: true,
// 							confirmButtonClass: "btn btn-success",
// 							cancelButtonClass: "btn btn-danger",
// 						});
// 					} else {
// 						swal({
// 							type: "error",
// 							title: "Oops...",
// 							text:
// 								Update_Student_Attendance.message || "Something went wrong!",
// 						});
// 					}
// 				},

// 				error: function () {
// 					alert("Server error. Please try again.");
// 				},
// 				complete: function () {
// 					$("#Attendance_Update_Btn").prop("disabled", false);
// 				},
// 			});
// 		});



	$(document).on("click", "#Attendance_List_Btn", function () {

    let Department = $("#Department").val();
    let Course_Type = $("#Course_Type").val();
    let Batch = $("#Batch").val();
    let Course = $("#Course").val();
    let Section = $("#Section").val();
    let Attendance_Date = $("#Attendance_Date").val();

    if (!Department || !Course_Type || !Batch || !Course || !Section || !Attendance_Date) {
        alert("Fill all fields");
        return;
    }

    $("#Attendance_List_Btn").prop("disabled", true);

    $.ajax({
        url: baseurl + "Class_Incharge/Student_Attendance_Data",
        type: "POST",
        dataType: "json",
        data: {
            Department,
            Course_Type,
            Batch,
            Course,
            Section,
            Attendance_Date
        },

        success: function (response) {

            if (!response.status) {
                alert(response.message);
                return;
            }

            let Max_Hours = response.Max_Hours || 6;
            let StudentData = response.Student_Attendance_Data || [];

            if (!Array.isArray(StudentData) || StudentData.length === 0) {
                alert("No Data Found");
                return;
            }

            let $table = $("#Student_Attendance_Entry");
            let $theadRow = $("#attendance_header");
            let $tbody = $table.find("tbody");

            $tbody.empty();

            /* ========= BUILD HEADER ========= */
$theadRow.find(".dynamic-hour").remove();

for (let h = 1; h <= Max_Hours; h++) {
    $("<th>")
        .addClass("dynamic-hour")
        .css("width", "70px")
        .text("Hour " + h)
        .insertBefore($theadRow.find("th:last"));
}

$("#attendance_table_wrapper").fadeIn(200);
            /* ========= SORT ========= */

            StudentData.sort((a, b) =>
                (a.Roll_No || "").localeCompare(b.Roll_No || "", undefined, { numeric: true })
            );

            /* ========= BUILD ROWS ========= */

            $.each(StudentData, function (index, row) {

                let tr = $("<tr>");

                tr.append("<td>" + (index + 1) + "</td>");
                tr.append("<td>" + (row.Roll_No || "") + "</td>");
                tr.append("<td>" + (row.Student_Name || "") + "</td>");
                tr.append("<td>" + (row.Exam_Reg_No || "") + "</td>");
                tr.append("<td>" + (row.Semester || "") + "</td>");
                tr.append("<td>" + (row.Date || "") + "</td>");

                for (let h = 1; h <= Max_Hours; h++) {

    let hourValue = row["H" + h] || "";

  let select = `
    <select class="attendance-select">
        <option value="P" ${hourValue === "" || hourValue === "P" ? "selected" : ""}>P</option>
        <option value="A" ${hourValue === "A" ? "selected" : ""}>A</option>
        <option value="LA" ${hourValue === "LA" ? "selected" : ""}>LA</option>
        <option value="OD" ${hourValue === "OD" ? "selected" : ""}>OD</option>
    </select>
`;

    tr.append($("<td>").append(select));
}

                tr.append(`
                   <td style="text-align:center; padding:5px;">
                   <a href="javascript:void(0);" data-toggle="popover" data-html="true" data-trigger="click"
                       data-template='<div class="popover custom-popover" role="tooltip"><div class="arrow"></div><h3 class="popover-header"></h3><div class="popover-body"></div></div>'
                        data-content="
                       <strong>Created By:</strong> ${row.CreatedBy || "-"}<br>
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
                `);

                $tbody.append(tr);
            });
$('[data-toggle="popover"]').popover();
            RecalculateTotals();
        },

        complete: function () {
            $("#Attendance_List_Btn").prop("disabled", false);
        }
    });
});

		/* ✅✅✅ ERP LIVE TOTAL ENGINE */

		function RecalculateTotals() {
			let totalP = 0,
				totalA = 0,
				totalLA = 0,
				totalOD = 0;

			$("#Student_Attendance_Entry tbody tr").each(function () {
				let isHoliday = $(this).hasClass("holiday-row");

				if (isHoliday) return;

				let statuses = [];

				$(this)
					.find(".attendance-select")
					.each(function () {
						statuses.push($(this).val());
					});

				let studentStatus = "P";

				if (statuses.includes("A")) studentStatus = "A";
				else if (statuses.includes("LA")) studentStatus = "LA";
				else if (statuses.includes("OD")) studentStatus = "OD";

				if (studentStatus === "P") totalP++;
				if (studentStatus === "A") totalA++;
				if (studentStatus === "LA") totalLA++;
				if (studentStatus === "OD") totalOD++;
			});

			$("#Total_Present").val(totalP);
			$("#Total_Absent").val(totalA);
			$("#Total_Late").val(totalLA);
			$("#Total_OD").val(totalOD);
		}

		/* ✅ LIVE UPDATE */

		$(document).on("change", ".attendance-select", function () {
			RecalculateTotals();
		});

		$("#Attendance_Update_Btn").on("click", function () {

    let emptyFields = [];

    let Department = $("#Department").val();
    let Course_Type = $("#Course_Type").val();
    let Batch = $("#Batch").val();
    let Course = $("#Course").val();
    let Section = $("#Section").val();
    let Attendance_Date = $("#Attendance_Date").val();

    if (!Department) emptyFields.push("Department");
    if (!Course_Type) emptyFields.push("Course Type");
    if (!Batch) emptyFields.push("Batch");
    if (!Course) emptyFields.push("Course");
    if (!Section) emptyFields.push("Section");
    if (!Attendance_Date) emptyFields.push("Attendance Date");

    if (emptyFields.length > 0) {
        showToastList(emptyFields);
        return;
    }

    let attendanceData = [];

    $("#Student_Attendance_Entry tbody tr").each(function () {

        let $tr = $(this);
        let Roll_No = $tr.find("td:eq(1)").text().trim();

        let hours = {};
        $tr.find(".attendance-select").each(function (index) {
            hours["H" + (index + 1)] = $(this).val();
        });

        attendanceData.push({
            Roll_No: Roll_No,
            hours: hours
        });

    });

    if (attendanceData.length === 0) {
        alert("No attendance data to update!");
        return;
    }

    $("#Attendance_Update_Btn").prop("disabled", true);

    $.ajax({
        url: baseurl + "Class_Incharge/Update_Student_Attendance",
        type: "POST",
        dataType: "json",
        data: {
            Department,
            Course_Type,
            Batch,
            Course,
            Section,
            Attendance_Date,
            attendanceData
        },
     success: function (response) {

    if (response.success === true) {
        swal("Success", response.message, "success");
    } else {
        swal("Error", response.message, "error");
    }
},
        complete: function () {
            $("#Attendance_Update_Btn").prop("disabled", false);
        }
    });
});


	} else if (Page_Name == "Student_Daily_Attendance_Report") {
		$("#Department").on("change", function () {
			let Department = $(this).val();

			$("#Course_Type").empty();
			$("#Batch").empty();
			$("#Course").empty();
			$("#Section").empty();

			if (!Department) return;

			$.ajax({
				url: baseurl + "Class_Incharge/Assign_Course_Type",
				type: "POST",
				data: { Department },
				success: function (response) {
					let ResponseData = JSON.parse(response);
					let Course_Type_Details = ResponseData.Assign_Course_Type;

					$("#Course_Type").append(
						`<option value="">Select Course Type</option>`,
					);

					Course_Type_Details.forEach((item) => {
						$("#Course_Type").append(
							`<option value="${item.Course_Type}">${item.Course_Type}</option>`,
						);
					});
				},
			});
		});

		$("#Course_Type").on("change", function () {
			let Department = $("#Department").val();
			let Course_Type = $(this).val();

			$("#Batch").empty();
			$("#Course").empty();
			$("#Section").empty();

			if (!Course_Type) return;

			$.ajax({
				url: baseurl + "Class_Incharge/Assign_Batch",
				type: "POST",
				data: { Department, Course_Type },
				success: function (response) {
					let ResponseData = JSON.parse(response);
					let Batch_Details = ResponseData.Assign_Batch;

					$("#Batch").append(`<option value="">Select Batch</option>`);

					Batch_Details.forEach((item) => {
						$("#Batch").append(
							`<option value="${item.Batch}">${item.Batch}</option>`,
						);
					});
				},
			});
		});

		$("#Batch").on("change", function () {
			let Department = $("#Department").val();
			let Course_Type = $("#Course_Type").val();
			let Batch = $(this).val();

			$("#Course").empty();
			$("#Section").empty();

			if (!Batch) return;

			$.ajax({
				url: baseurl + "Class_Incharge/Assign_Course",
				type: "POST",
				data: { Department, Course_Type, Batch },
				success: function (response) {
					let ResponseData = JSON.parse(response);
					let Course_Detail = ResponseData.Assign_Course;

					$("#Course").append(`<option value="">Select Course</option>`);

					Course_Detail.forEach((item) => {
						$("#Course").append(
							`<option value="${item.Course}">${item.Course}</option>`,
						);
					});
				},
			});
		});

		$("#Course").on("change", function () {
			let Department = $("#Department").val();
			let Course_Type = $("#Course_Type").val();
			let Batch = $("#Batch").val();
			let Course = $(this).val();

			$("#Section").empty();

			if (!Course) return;

			$.ajax({
				url: baseurl + "Class_Incharge/Assign_Section",
				type: "POST",
				data: { Department, Course_Type, Batch, Course },
				success: function (response) {
					let ResponseData = JSON.parse(response);
					let Section_Detail = ResponseData.Assign_Section;

					$("#Section").append(`<option value="">Select Section</option>`);

					Section_Detail.forEach((item) => {
						$("#Section").append(
							`<option value="${item.Section}">${item.Section}</option>`,
						);
					});
				},
			});
		});

		$("#Student_Attendance_View_Btn").on("click", function () {
			let emptyFields = [];

			let Department = $("#Department").val();
			let Course_Type = $("#Course_Type").val();
			let Batch = $("#Batch").val();
			let Course = $("#Course").val();
			let Section = $("#Section").val();
			let Attendance_Date = $("#Attendance_Date").val();

			if (!Department) emptyFields.push("Department");
			if (!Course_Type) emptyFields.push("Course Type");
			if (!Batch) emptyFields.push("Batch");
			if (!Course) emptyFields.push("Course");
			if (!Section) emptyFields.push("Section");
			if (!Attendance_Date) emptyFields.push("Attendance Date");

			if (emptyFields.length > 0) {
				showToastList(emptyFields);
				return;
			}

			$.ajax({
				url: baseurl + "Class_Incharge/Daily_Attendance_Report",
				type: "POST",
				data: {
					Department,
					Course_Type,
					Batch,
					Course,
					Section,
					Attendance_Date,
				},

				success: function (response) {
					var ResponseData = JSON.parse(response);
					var Daily_Attendance_Report = ResponseData.Daily_Attendance_Report;

					var $tbody = $("#Student_Daily_Attendance_Report tbody");
					$tbody.empty();

					/* ✅ CELL COLOR ENGINE */
					function getHourStyle(value) {
						if (value === "H") {
							return "background-color:#f8d7da;color:#721c24;font-weight:bold;";
						}

						if (value === "P") {
							return "color:green;font-weight:bold;";
						}

						if (value === "A" || value === "AB") {
							return "background-color:#ff7676;color:#721c24;font-weight:bold;";
						}

						if (value === "LA") {
							return "background-color:#fff3cd;color:#856404;font-weight:bold;";
						}

						if (value === "OD") {
							return "background-color:#d1ecf1;color:#0c5460;font-weight:bold;";
						}

						return "";
					}

					/* ✅ NO DATA */
					if (
						!Daily_Attendance_Report ||
						Daily_Attendance_Report.length === 0
					) {
						$tbody.append(`
                    <tr>
                        <td colspan="14" style="text-align:center;color:red;font-weight:bold;">
                            No attendance data found
                        </td>
                    </tr>
                `);

						$("#Student_Daily_Attendance_Report").show();
						return;
					}

					/* ✅ FULL HOLIDAY DETECTION */
					let isHolidayDay = Daily_Attendance_Report.every(
						(row) => row.Attendance_Status === "Holiday",
					);

					if (isHolidayDay) {
						$tbody.html(`
                    <tr>
                        <td colspan="14" style="
                            text-align:center;
                            font-weight:bold;
                            font-size:16px;
                            color:#dc3545;
                            padding:15px;">
                            📅 ${Attendance_Date} — HOLIDAY
                        </td>
                    </tr>
                `);

						$("#Student_Daily_Attendance_Report")
							.removeAttr("style")
							.addClass("nowrap-table")
							.show();

						return;
					}

					/* ✅ SORT ROLL NUMBERS */
					Daily_Attendance_Report.sort(function (a, b) {
						let rollA = (a.Roll_No || "").toString().trim();
						let rollB = (b.Roll_No || "").toString().trim();

						return rollA.localeCompare(rollB, undefined, {
							numeric: true,
							sensitivity: "base",
						});
					});

					/* ✅ BUILD ROWS */
					$.each(Daily_Attendance_Report, function (index, student) {
						let isHoliday = student.Attendance_Status === "Holiday";

						var row = `
                    <tr class="${isHoliday ? "holiday-row" : ""}">

                        <td>${index + 1}</td>
                        <td>${student.Roll_No}</td>
                        <td style="text-align:left;padding-left:5px;">
                            ${student.Student_Name}
                        </td>
                        <td>${student.Exam_Reg_No || "-"}</td>
                        <td>${student.Semester}</td>
                        <td>${student.Date}</td>

                        <td style="${getHourStyle(student.H1)}">${student.H1}</td>
                        <td style="${getHourStyle(student.H2)}">${student.H2}</td>
                        <td style="${getHourStyle(student.H3)}">${student.H3}</td>
                        <td style="${getHourStyle(student.H4)}">${student.H4}</td>
                        <td style="${getHourStyle(student.H5)}">${student.H5}</td>
                        <td style="${getHourStyle(student.H6)}">${student.H6}</td>

                        <td style="text-align:center;">

                            ${
															isHoliday
																? '<span class="badge badge-danger">Holiday</span>'
																: '<span class="badge badge-success">Working Day</span>'
														}

                        </td>

                        <td style="text-align:center;">
                            <a href="javascript:void(0);"
                               data-toggle="popover"
                               data-html="true"
                               data-trigger="click"
                               data-content="
                                   <strong>Created By:</strong> ${student.CreatedBy || "-"}<br>
                                   <strong>Created Time:</strong> ${student.CreatedTime || "-"}<br>
                                   <strong>Updated By:</strong> ${student.UpdatedBy || "-"}<br>
                                   <strong>Updated Time:</strong> ${student.UpdatedTime || "-"}<br>"
                               title="Information"
                               style="color:#17a2b8;font-size:20px;">
                                <i class="fa fa-info-circle"></i>
                            </a>
                        </td>

                    </tr>
                `;

						$tbody.append(row);
					});

					$('[data-toggle="popover"]').popover();

					/* ✅ PERFECT TABLE LAYOUT */
					$("#Student_Daily_Attendance_Report")
						.removeAttr("style")
						.addClass("nowrap-table")
						.show();
				},
			});
		});
	} else if (Page_Name == "Student_Month_Attendance_Report") {
		$("#Department").on("change", function () {
			let Department = $(this).val();

			$("#Course_Type").empty();
			$("#Batch").empty();
			$("#Course").empty();
			$("#Section").empty();

			if (!Department) return;

			$.ajax({
				url: baseurl + "Class_Incharge/Assign_Course_Type",
				type: "POST",
				data: { Department },
				success: function (response) {
					let ResponseData = JSON.parse(response);
					let Course_Type_Details = ResponseData.Assign_Course_Type;

					$("#Course_Type").append(
						`<option value="">Select Course Type</option>`,
					);

					Course_Type_Details.forEach((item) => {
						$("#Course_Type").append(
							`<option value="${item.Course_Type}">${item.Course_Type}</option>`,
						);
					});
				},
			});
		});

		$("#Course_Type").on("change", function () {
			let Department = $("#Department").val();
			let Course_Type = $(this).val();

			$("#Batch").empty();
			$("#Course").empty();
			$("#Section").empty();

			if (!Course_Type) return;

			$.ajax({
				url: baseurl + "Class_Incharge/Assign_Batch",
				type: "POST",
				data: { Department, Course_Type },
				success: function (response) {
					let ResponseData = JSON.parse(response);
					let Batch_Details = ResponseData.Assign_Batch;

					$("#Batch").append(`<option value="">Select Batch</option>`);

					Batch_Details.forEach((item) => {
						$("#Batch").append(
							`<option value="${item.Batch}">${item.Batch}</option>`,
						);
					});
				},
			});
		});

		$("#Batch").on("change", function () {
			let Department = $("#Department").val();
			let Course_Type = $("#Course_Type").val();
			let Batch = $(this).val();

			$("#Course").empty();
			$("#Section").empty();

			if (!Batch) return;

			$.ajax({
				url: baseurl + "Class_Incharge/Assign_Course",
				type: "POST",
				data: { Department, Course_Type, Batch },
				success: function (response) {
					let ResponseData = JSON.parse(response);
					let Course_Detail = ResponseData.Assign_Course;

					$("#Course").append(`<option value="">Select Course</option>`);

					Course_Detail.forEach((item) => {
						$("#Course").append(
							`<option value="${item.Course}">${item.Course}</option>`,
						);
					});
				},
			});
		});

		$("#Course").on("change", function () {
			let Department = $("#Department").val();
			let Course_Type = $("#Course_Type").val();
			let Batch = $("#Batch").val();
			let Course = $(this).val();

			$("#Section").empty();

			if (!Course) return;

			$.ajax({
				url: baseurl + "Class_Incharge/Assign_Section",
				type: "POST",
				data: { Department, Course_Type, Batch, Course },
				success: function (response) {
					let ResponseData = JSON.parse(response);
					let Section_Detail = ResponseData.Assign_Section;

					$("#Section").append(`<option value="">Select Section</option>`);

					Section_Detail.forEach((item) => {
						$("#Section").append(
							`<option value="${item.Section}">${item.Section}</option>`,
						);
					});
				},
			});
		});
		$("#Student_Monthly_Attendance_View_Btn").on("click", function () {
			let emptyFields = [];

			let Department = $("#Department").val();
			let Course_Type = $("#Course_Type").val();
			let Batch = $("#Batch").val();
			let Course = $("#Course").val();
			let Section = $("#Section").val();
			let Attendance_Month = $("#Attendance_Month").val();

			if (!Department) emptyFields.push("Department");
			if (!Course_Type) emptyFields.push("Course Type");
			if (!Batch) emptyFields.push("Batch");
			if (!Course) emptyFields.push("Course");
			if (!Section) emptyFields.push("Section");
			if (!Attendance_Month) emptyFields.push("Attendance Month");

			if (emptyFields.length > 0) {
				showToastList(emptyFields);
				return;
			}

			$.ajax({
				url: baseurl + "Class_Incharge/Month_Attendance_Report",
				type: "POST",
				data: {
					Department,
					Course_Type,
					Batch,
					Course,
					Section,
					Attendance_Month,
				},

				success: function (response) {
					var ResponseData = JSON.parse(response);
					var AttendanceData = ResponseData.Month_Attendance_Report;

					var tbody = $("#Student_Month_Attendance_Report tbody");
					tbody.empty();

					/* ✅ NO DATA */
					if (!AttendanceData || AttendanceData.length === 0) {
						tbody.append(`
                    <tr>
                        <td colspan="40" style="
                            text-align:center;
                            font-weight:bold;
                            color:red;">
                            No attendance data found
                        </td>
                    </tr>
                `);

						$("#Student_Month_Attendance_Report").show();
						return;
					}

					/* ✅ SORT ROLL NUMBERS */
					AttendanceData.sort(function (a, b) {
						let rollA = (a.Roll_No || "").toString().trim();
						let rollB = (b.Roll_No || "").toString().trim();

						return rollA.localeCompare(rollB, undefined, {
							numeric: true,
							sensitivity: "base",
						});
					});

					/* ✅ BUILD ROWS */
					$.each(AttendanceData, function (index, student) {
						var tr = "<tr>";

						tr += `<td>${index + 1}</td>`;
						tr += `<td>${student.Roll_No}</td>`;
						tr += `<td style="text-align:left;padding-left:5px;">${student.Student_Name}</td>`;
						tr += `<td>${student.Exam_Reg_No || "-"}</td>`;
						tr += `<td>${student.Semester}</td>`;
						tr += `<td>${student.Month}</td>`;
						tr += `<td>${student.Year}</td>`;
						tr += `<td>${student.Total_Absent || 0}</td>`;
						tr += `<td>${student.Total_Present || 0}</td>`;

						/* ✅ DAY COLOR ENGINE */
						for (var d = 1; d <= 31; d++) {
							var key = "D" + d;
							var value = student[key] || "";

							var style = `
                        white-space:nowrap;
                        text-align:center;
                        font-weight:bold;
                    `;

							if (value === "P") style += "color:green; font-weight:bold;";
							else if (value === "W")
								style += "background:#eeeeee; color:#666;";
							else if (value === "A" || value === "AB")
								style += "background:red; color:white; font-weight:bold;";
							else if (value === "H")
								// ✅ HOLIDAY → BLUE
								style += "background:#d1ecf1; color:#0c5460;";

							tr += `<td style="${style}">${value}</td>`;
						}

						/* ✅ ACTION COLUMN */
						tr += `
                    <td style="text-align:center;">
                        <a href="javascript:void(0);"
                           data-toggle="popover"
                           data-html="true"
                           data-trigger="click"
                           data-content="
                               <strong>Created By:</strong> ${student.CreatedBy || "-"}<br>
                               <strong>Created Time:</strong> ${student.CreatedTime || "-"}<br>
                               <strong>Updated By:</strong> ${student.UpdatedBy || "-"}<br>
                               <strong>Updated Time:</strong> ${student.UpdatedTime || "-"}<br>"
                           title="Information"
                           style="color:#17a2b8;font-size:20px;">
                            <i class="fa fa-info-circle"></i>
                        </a>
                    </td>
                `;

						tr += "</tr>";

						tbody.append(tr);
					});

					$('[data-toggle="popover"]').popover();

					$("#Student_Month_Attendance_Report")
						.removeAttr("style")
						.addClass("nowrap-table")
						.show();
				},
			});
		});
	} else if (Page_Name == "Student_Semester_Attendance_Report") {
		$("#Department").on("change", function () {
			let Department = $(this).val();

			$("#Course_Type").empty();
			$("#Batch").empty();
			$("#Course").empty();
			$("#Section").empty();

			if (!Department) return;

			$.ajax({
				url: baseurl + "Class_Incharge/Assign_Course_Type",
				type: "POST",
				data: { Department },
				success: function (response) {
					let ResponseData = JSON.parse(response);
					let Course_Type_Details = ResponseData.Assign_Course_Type;

					$("#Course_Type").append(
						`<option value="">Select Course Type</option>`,
					);

					Course_Type_Details.forEach((item) => {
						$("#Course_Type").append(
							`<option value="${item.Course_Type}">${item.Course_Type}</option>`,
						);
					});
				},
			});
		});

		$("#Course_Type").on("change", function () {
			let Department = $("#Department").val();
			let Course_Type = $(this).val();

			$("#Batch").empty();
			$("#Course").empty();
			$("#Section").empty();

			if (!Course_Type) return;

			$.ajax({
				url: baseurl + "Class_Incharge/Assign_Batch",
				type: "POST",
				data: { Department, Course_Type },
				success: function (response) {
					let ResponseData = JSON.parse(response);
					let Batch_Details = ResponseData.Assign_Batch;

					$("#Batch").append(`<option value="">Select Batch</option>`);

					Batch_Details.forEach((item) => {
						$("#Batch").append(
							`<option value="${item.Batch}">${item.Batch}</option>`,
						);
					});
				},
			});
		});

		$("#Batch").on("change", function () {
			let Department = $("#Department").val();
			let Course_Type = $("#Course_Type").val();
			let Batch = $(this).val();

			$("#Course").empty();
			$("#Section").empty();

			if (!Batch) return;

			$.ajax({
				url: baseurl + "Class_Incharge/Assign_Course",
				type: "POST",
				data: { Department, Course_Type, Batch },
				success: function (response) {
					let ResponseData = JSON.parse(response);
					let Course_Detail = ResponseData.Assign_Course;

					$("#Course").append(`<option value="">Select Course</option>`);

					Course_Detail.forEach((item) => {
						$("#Course").append(
							`<option value="${item.Course}">${item.Course}</option>`,
						);
					});
				},
			});
		});

		$("#Course").on("change", function () {
			let Department = $("#Department").val();
			let Course_Type = $("#Course_Type").val();
			let Batch = $("#Batch").val();
			let Course = $(this).val();

			$("#Section").empty();

			if (!Course) return;

			$.ajax({
				url: baseurl + "Class_Incharge/Assign_Section",
				type: "POST",
				data: { Department, Course_Type, Batch, Course },
				success: function (response) {
					let ResponseData = JSON.parse(response);
					let Section_Detail = ResponseData.Assign_Section;

					$("#Section").append(`<option value="">Select Section</option>`);

					Section_Detail.forEach((item) => {
						$("#Section").append(
							`<option value="${item.Section}">${item.Section}</option>`,
						);
					});
				},
			});
		});

		$("#Section").on("change", function () {
			let Department = $("#Department").val();
			let Course_Type = $("#Course_Type").val();
			let Batch = $("#Batch").val();
			let Course = $("#Course").val();
			let Section = $("#Section").val();

			$.ajax({
				url: baseurl + "Class_Incharge/Assign_Semester",
				type: "POST",
				data: {
					Department,
					Course_Type,
					Course,
					Batch,
					Section,
				},
				success: function (response) {
					var ResponseData = JSON.parse(response);

					var Assign_Semester = ResponseData.Assign_Semester;

					$("#Semester").empty();
					$("#Semester").append(`<option value="">Select Semester</option>`);

					Assign_Semester.forEach(function (item) {
						$("#Semester").append(
							`<option value="${item.Semester}">${item.Semester}</option>`,
						);
					});
				},
			});
		});

		$("#Student_Semester_Attendance_View_Btn").on("click", function () {
			let emptyFields = [];

			let Department = $("#Department").val();
			let Course_Type = $("#Course_Type").val();
			let Batch = $("#Batch").val();
			let Course = $("#Course").val();
			let Section = $("#Section").val();
			let Semester = $("#Semester").val();

			if (!Department) emptyFields.push("Department");
			if (!Course_Type) emptyFields.push("Course Type");
			if (!Batch) emptyFields.push("Batch");
			if (!Course) emptyFields.push("Course");
			if (!Section) emptyFields.push("Section");
			if (!Semester) emptyFields.push("Semester");

			if (emptyFields.length > 0) {
				showToastList(emptyFields);
				return;
			}

			$.ajax({
				url: baseurl + "Class_Incharge/Semester_Attendance_Report",
				type: "POST",
				data: {
					Department,
					Course_Type,
					Batch,
					Course,
					Section,
					Semester,
				},

				success: function (response) {
					var ResponseData = JSON.parse(response);
					var Semester_Attendance_Report =
						ResponseData.Semester_Attendance_Report;

					var tbody = $("#Student_Semester_Attendance_Report tbody");
					tbody.empty();

					if (
						!Semester_Attendance_Report ||
						Semester_Attendance_Report.length === 0
					) {
						tbody.append(`
                    <tr>
                        <td colspan="11" style="
                            text-align:center;
                            font-weight:bold;
                            color:red;">
                            No attendance data found
                        </td>
                    </tr>
                `);

						$("#Student_Semester_Attendance_Report").show();
						return;
					}

					Semester_Attendance_Report.sort(function (a, b) {
						let rollA = (a.Roll_No || "").toString().trim();
						let rollB = (b.Roll_No || "").toString().trim();

						return rollA.localeCompare(rollB, undefined, {
							numeric: true,
							sensitivity: "base",
						});
					});

					$.each(Semester_Attendance_Report, function (index, student) {
						let holidays = parseInt(student.Total_Holidays || 0);
						let workingDays = parseInt(student.Total_Working_Days || 0);
						let presentDays = parseInt(student.Total_Present_Days || 0);
						let leaveDays = parseInt(student.Total_Leave_Days || 0);

						/* ✅ ERP CORRECT TOTAL */
						let totalDays = workingDays + holidays;

						/* ✅ ERP CORRECT % */
						let percentage =
							workingDays > 0
								? ((presentDays / workingDays) * 100).toFixed(2)
								: "0.00";

						var tr = `
                    <tr>

                        <td>${index + 1}</td>
                        <td>${student.Roll_No}</td>
                        <td style="text-align:left;padding-left:5px;">
                            ${student.Student_Name}
                        </td>
                        <td>${student.Student_Course || ""}</td>
                        <td>${student.Student_Section || ""}</td>
                        <td>${student.Student_Semester || ""}</td>

                        <td>${leaveDays}</td>
                        <td>${presentDays}</td>
                      
                        <td>${totalDays}</td>    <!-- ✅ FIXED -->
                        <td>${percentage}%</td>

                    </tr>
                `;

						tbody.append(tr);
					});

					$("#Student_Semester_Attendance_Report")
						.removeAttr("style")
						.addClass("nowrap-table")
						.show();
				},
			});
		});
	}
});
