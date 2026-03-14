$(document).ready(function () {
	// When Class / Batch / Exam_Category changes → Load Subjects
	$("#Class, #Batch, #Exam_Category").on("change", function () {
		let Class = $("#Class").val();
		let Batch = $("#Batch").val();
		let ExamCategory = $("#Exam_Category").val();

		// If any field empty → Clear Subject dropdown
		if (!Class || !Batch || !ExamCategory) {
			$("#Subject").html('<option value="">Select Subject</option>');
			return;
		}

		// AJAX to get subjects
		$.ajax({
			url: baseurl + "Stu_Mark/Get_Subject",
			type: "POST",
			data: { Class: Class, Batch: Batch, Exam_Category: ExamCategory },
			dataType: "json",

			success: function (response) {
				$("#Subject").empty(); // Clear old data

				if (response.length > 0) {
					$("#Subject").append('<option value="">Select Subject</option>');

					$.each(response, function (i, row) {
						$("#Subject").append(`
                            <option value="${row.SubjectName}">
                                ${row.SubjectName}
                            </option>
                        `);
					});
				} else {
					// No subject found
					$("#Subject").html('<option value="">No Subjects Found</option>');
				}
			},
		});
	});

	$("#Subject").on("change", function () {
		var Subject = $(this).val();

		if (Subject == "") {
			$("#Category").val("");
			$("#Credits").val("");
			$("#Qualifying").val("");
			return;
		}

		$.ajax({
			url: baseurl + "Stu_Mark/getSubjectDetails",
			type: "POST",
			data: { Subject: Subject },
			dataType: "json",
			success: function (data) {
				$("#Category").val(data.Category);
				$("#Credits").val(data.Credits);
				$("#Qualifying").val(data.QualifyingGrade);
			},
		});
	});

	$("#Subject").on("change", function () {
		var Batch = $("#Batch").val();
		var Class = $("#Class").val();
		var Section = $("#Section").val();
		var Subject = $("#Subject").val();
		// alert(Subject);
		var Exam_Type = $("#Exam_Category").val();

		$.ajax({
			type: "POST",
			url: baseurl + "Stu_Mark/Create_Mark_Table",
			data: {
				Batch: Batch,
				Class: Class,
				Section: Section,
				Subject: Subject,
				Exam_Type: Exam_Type,
			},
			success: function (response) {
				var responseData = JSON.parse(response);
			},
		});
	});

	$("#Stu_Mark_List").hide();
	// $("#Stu_List").click(function () {

	// 	$("#Stu_Mark_List").show();

	// 	const Batch = $("#Batch").val();
	// 	const Class = $("#Class").val();
	// 	const Section = $("#Section").val();
	// 	const Subject = $("#Subject").val();
	// 	const Exam_Type = $("#Exam_Category").val();
	// 	const Qualifying_Grade = $("#Qualifying").val();

	// 	if (!Batch || !Class || !Section || !Subject || !Exam_Type) {
	// 		Swal.fire("Warning", "Please select all fields", "warning");
	// 		return;
	// 	}

	// 	$.ajax({
	// 		type: "POST",
	// 		url: baseurl + "Stu_Mark/Student_Marks_Rows",
	// 		data: {
	// 			Batch: Batch,
	// 			Class: Class,
	// 			Section: Section,
	// 			Subject: Subject,
	// 			Exam_Type: Exam_Type,
	// 		},
	// 		success: function (response) {
	// 			const responseData = JSON.parse(response);
	// 			const Student_Mark_Data = responseData.Student_Marks_Rows;

	// 			$("#Stu_Mark_Entry").empty();

	// 			if (Student_Mark_Data && Student_Mark_Data.length > 0) {
	// 				$.each(Student_Mark_Data, function (index, item) {
	// 					const attendanceColor = item.Attendance === "P" ? "green" : "red";
	// 					const readonly = item.Attendance === "A" ? "readonly" : "";

	// 					const row = `
	//                     <tr>
	//                         <td>${index + 1}</td>
	//                         <td>${item.Student_Id}</td>
	//                         <td>${item.StudentName}</td>
	//                         <td>${item.Batch}</td>
	//                         <td>${item.Class}</td>
	//                         <td>${item.Section}</td>
	//                         <td>${item.ExamDate}</td>

	//                         <td>
	//                             <input type="number"
	//                                 class="form-control mark-input"
	//                                 value="${item.Mark}"
	//                                 ${readonly}
	//                                 max="100">
	//                         </td>

	//                         <td style="color:${attendanceColor};">${
	// 						item.Attendance
	// 					}</td>
	//                         <td class="mark-grade">${getMarkGrade(
	// 														item.Mark,
	// 														Qualifying_Grade
	// 													)}</td>
	//                     </tr>
	//                 `;

	// 					$("#Sco_student_mark_entry").append(row);
	// 				});
	// 			} else {
	// 				Swal.fire("No Data", "No students found for selection", "warning");
	// 			}
	// 		},
	// 	});
	// });

	$("#Stu_List").click(function () {
		$("#Stu_Mark_List").show();
		const Batch = $("#Batch").val();
		const Class = $("#Class").val();
		const Section = $("#Section").val();
		const Subject = $("#Subject").val();
		const Exam_Type = $("#Exam_Category").val();
		const Qualifying_Grade = $("#Qualifying").val();

		$.ajax({
			type: "POST",
			url: baseurl + "Stu_Mark/Student_Marks_Rows",
			data: {
				Batch: Batch,
				Class: Class,
				Section: Section,
				Subject: Subject,
				Exam_Type: Exam_Type,
			},
			success: function (response) {
				const responseData = JSON.parse(response);
				const Student_Mark_Data = responseData.Student_Marks_Rows;

				$("#Stu_Mark_Entry tbody").empty();

				// Check if data is available
				if (Student_Mark_Data && Student_Mark_Data.length > 0) {
					// Generate table rows for each student mark
					$.each(Student_Mark_Data, function (index, item) {
						const attendanceColor = item.Attendance === "P" ? "green" : "red";
						const inputFieldAttributes =
							item.Attendance === "A" ? "readonly" : "";
						const markGrade = getMarkGrade(item.Mark, Qualifying_Grade);

						const row = `<tr>
							<td>${index + 1}</td>
							<td>${item.Student_Id}</td>
							<td>${item.StudentName}</td>
							<td>${item.Batch}</td>
							<td>${item.Class}</td>
							<td>${item.Section}</td>
							<td>${item.ExamDate}</td>
							<td>
								<input type="number" class="form-control" style="width: 80px;" id="Student_Mark_${index}" value="${
							item.Mark
						}" ${inputFieldAttributes} max="100">
								<div class="error-message" id="error_${index}" style="color: red; display: none;">Check It Mark.</div>
							</td>
							<td style="color: ${attendanceColor};">${item.Attendance}</td>
							<td class="mark-grade">${markGrade}</td>
							<td></td>
						</tr>`;

						$("#Stu_Mark_Entry tbody").append(row);
					});

					// Input validation for marks
					$(document).on("input", 'input[type="number"]', function () {
						const inputField = $(this);
						const errorMessage = inputField.next(".error-message");
						const value = parseFloat(inputField.val());

						if (value > 100) {
							errorMessage.show();
							inputField.val(100);
						} else {
							errorMessage.hide();
						}

						const row = inputField.closest("tr");
						row.data("updated", true);
					});

					// Handle the Update button click
					$(document).on("click", "#Mark_Update", function () {
						// alert('hi')
						const updatedData = [];
						const rows = $("#Stu_Mark_Entry tr");

						rows.each(function () {
							const row = $(this);
							if (row.data("updated")) {
								const studentId = row.find("td:eq(1)").text();
								const studentName = row.find("td:eq(2)").text();
								const batch = row.find("td:eq(3)").text();
								const classs = row.find("td:eq(4)").text();
								const section = row.find("td:eq(5)").text();
								const examdate = row.find("td:eq(6)").text();
								const subject = $("#Subject").val();
								const examType = $("#Exam_Category").val();
								const mark =
									parseFloat(row.find('input[type="number"]').val()) || 0;
								const attendance = row.find("td:eq(8)").text();

								if (
									studentId &&
									studentName &&
									batch &&
									classs &&
									section &&
									subject &&
									examType &&
									attendance &&
									!isNaN(mark)
								) {
									const markGrade = getMarkGrade(mark, Qualifying_Grade);
									row.find(".mark-grade").text(markGrade);

									updatedData.push({
										studentId,
										studentName,
										batch,
										classs,
										section,
										subject,
										examType,
										examdate,
										mark,
										attendance,
										result: markGrade,
									});

									row.data("updated", false);
								}
							}
						});

						if (updatedData.length > 0) {
							$.ajax({
								url: baseurl + "Stu_Mark/Update_Mark",
								method: "POST",
								contentType: "application/json", // Set content type to JSON
								data: JSON.stringify({ updatedData }), // Send the data as a JSON string
								success: function (response) {
									var responseData = JSON.parse(response);

									if (responseData.success) {
										swal({
											title: "Marks Updated Successfully!",
											text: "Marks have been updated successfully.",
											icon: "success",
											confirmButtonText: "OK",
										}).then(function () {
											location.reload();
										});
									} else {
										swql({
											title: "Error!",
											text: "Failed to update marks. Please try again.",
											icon: "error",
											confirmButtonText: "OK",
										});
									}
								},

								error: function (xhr, status, error) {
									console.error("Error updating marks: ", error);
								},
							});
						}
					});
				} else {
					// No data available, show SweetAlert
					Swal.fire({
						icon: "warning",
						title: "No Students Found",
						text: "No student data available for the selected criteria.",
						confirmButtonText: "OK",
					});
				}
			},
			error: function (xhr, status, error) {
				alert("Error retrieving student marks: " + error);
			},
		});
	});

	function getMarkGrade(mark, qualifyingGrade) {
		if (mark === "") return "-";
		if (mark <= qualifyingGrade) return "Fail";
		if (mark <= 75) return "Pass";
		return "High";
	}



    	$("#Stu_List").on("click", function () {
		$("#student_mark_report").empty();
		$("#student_mark_report_head").empty();

		const Class = $("#Class").val();
		const Batch = $("#Batch").val();
		const Section = $("#Section").val();
		const Exam_Type = $("#Exam_Category").val();

		$.ajax({
			url: baseurl + "Stu_Mark/Reports",
			method: "POST",
			data: { Class, Batch, Section, Exam_Type },

			success: function (response) {
				let responseData = JSON.parse(response);
				let Student_Mark_Data = responseData.Student_Mark_Report;

				$("#student_mark_report").empty();
				$("#student_mark_report_head").empty();

				if (Student_Mark_Data && Student_Mark_Data.length > 0) {
					// 🔹 UNIQUE SUBJECT LIST (for main table header)
					const uniqueSubjects = [
						...new Set(Student_Mark_Data.map((s) => s.SubjectName)),
					];

					// 🔹 HEADER
					let headerRow = `
                    <tr>
                        <th>S.No</th>
                        <th>Student ID</th>
                        <th>Student Name</th>
                        <th>Batch</th>
                        <th>Class</th>
                        <th>Section</th>
                `;

					uniqueSubjects.forEach((sub) => {
						headerRow += `<th>${sub}</th>`;
					});

					headerRow += `<th>Percentage</th><th>Action</th></tr>`;

					$("#student_mark_report_head").append(headerRow);

					// 🔹 MAP STUDENTS
					const studentMap = {};

					Student_Mark_Data.forEach((item) => {
						if (!studentMap[item.Student_Id]) {
							studentMap[item.Student_Id] = {
								Student_Id: item.Student_Id,
								StudentName: item.StudentName,
								Batch: item.Batch,
								Class: item.Class,
								Section: item.Section,
								Qualifying_Grade: item.Qualifying_Grade,
								Marks: {},
							};
						}

						// store mark (may be null/empty)
						studentMap[item.Student_Id].Marks[item.SubjectName] = item.Mark;
					});

					// 🔹 BUILD ROWS
					let index = 1;
					let rows = "";

					for (let studentId in studentMap) {
						let stu = studentMap[studentId];

						let row = `
                        <tr>
                            <td>${index++}</td>
                            <td>${stu.Student_Id}</td>
                            <td>${stu.StudentName}</td>
                            <td>${stu.Batch}</td>
                            <td>${stu.Class}</td>
                            <td>${stu.Section}</td>
                    `;

						let totalMarks = 0;
						let subjectCount = 0;

						uniqueSubjects.forEach((sub) => {
							let mark = stu.Marks.hasOwnProperty(sub) ? stu.Marks[sub] : "";

							let style =
								mark === "" || Number(mark) < Number(stu.Qualifying_Grade)
									? "color:red;"
									: "";

							row += `<td style="${style}">${mark}</td>`;

							// only count if the student actually has that subject mark (not empty)
							if (mark !== "" && mark !== null && mark !== undefined) {
								totalMarks += Number(mark);
								subjectCount++;
							}
						});

						// calculate percentage based on subjects that the student actually has marks for
						let percentage =
							subjectCount > 0 ? (totalMarks / (subjectCount * 100)) * 100 : 0;

						// IMPORTANT: encode student object so popup can decode safely
						const encodedStudent = encodeURIComponent(JSON.stringify(stu));

						row += `
                        <td>${percentage.toFixed(2)}%</td>
                        <td>
                            <button class="btn btn-primary btn-sm viewReport"
                                data-student='${encodedStudent}'>
                                Report
                            </button>
                        </td>
                    </tr>`;

						rows += row;
					}

					$("#student_mark_report").append(rows);

					// 🔹 DATATABLE
					$("#student_mark_report_table").DataTable({
						paging: true,
						searching: true,
						responsive: true,
						ordering: true,
						info: true,
						destroy: true,
						dom: "Bfrtip",
						buttons: ["copy", "excel", "pdf", "print"],
					});
				} else {
					Swal.fire({
						icon: "warning",
						title: "No Students Found",
						text: "No student data available for the selected criteria.",
					});
				}
			},
		});
	});

	
	$(document).on("click", ".viewReport", function () {
    // decode student object
    let stu = JSON.parse(decodeURIComponent($(this).attr("data-student")));

    if (!stu || !stu.Marks) {
        alert("Student data missing!");
        return;
    }

    const Exam_Type = stu.ExamCategory ?? "Term 1";
    const subjects = Object.keys(stu.Marks || {});
    let totalMarks = 0;
    let countedSubjects = 0;

    subjects.forEach((sub) => {
        const m = stu.Marks[sub];
        if (m !== "" && m !== null && m !== undefined) {
            totalMarks += Number(m);
            countedSubjects++;
        }
    });

    let percentage =
        countedSubjects > 0
            ? ((totalMarks / (countedSubjects * 100)) * 100).toFixed(2)
            : "0.00";
    let totalAbsences = stu.Absences ?? 0;

    function getGrade(mark) {
        if (mark === "Absent" || mark === "" || mark === null || mark === undefined)
            return "";
        if (mark >= 90) return "A";
        else if (mark >= 80) return "B";
        else if (mark >= 70) return "C";
        else if (mark >= 60) return "D";
        else return "F";
    }

    // OPEN NEW TAB
    let win = window.open("", "_blank");

    let subjectsHtml = subjects
        .map((sub) => {
            let rawMark = stu.Marks[sub];
            let displayMark =
                rawMark === "" || rawMark === null || rawMark === undefined
                    ? "Absent"
                    : rawMark;
            let grade = getGrade(displayMark);
            let remark = "";
            if (displayMark !== "Absent") {
                remark =
                    Number(displayMark) < (stu.Qualifying_Grade ?? 35)
                        ? "Needs Improvement"
                        : "Good";
            }
            return `
            <div class="table-row">
                <div class="cell subject">${sub}</div>
                <div class="cell mark">${displayMark}</div>
                <div class="cell grade">${grade}</div>
                <div class="cell remark">${remark}</div>
            </div>
        `;
        })
        .join("");

    let htmlContent = `
<html>
<head>
<meta charset="utf-8">
<title>${stu.StudentName} - Report Card</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
<style>
body{
    font-family:'Poppins',sans-serif;
    background:#f0f4ff;
    margin:0;
    padding:0;
}
.report-wrapper{
    width:210mm;
    min-height:297mm;
    margin:auto;
    padding:15mm;
    background:#fff;
    box-sizing:border-box;
    position:relative;
    border-radius:8px;
}
/* SCHOOL HEADER */
.school-header-full{ display:flex; border-bottom:4px solid #1a237e; padding-bottom:12px; margin-bottom:15px; }
.school-logo{ width:90px; height:90px; background:#fff; border-radius:50%; border:3px solid #1a237e; display:flex; justify-content:center; align-items:center; overflow:hidden; }
.school-logo img{ width:75px; }
.school-details{ flex:1; text-align:center; padding-top:5px; }
.school-details h1{ margin:0; font-size:28px; font-weight:700; color:#1a237e; }
.school-details h2{ margin:0; font-size:16px; font-weight:500; color:#444; }
.school-details p{ margin:4px 0; font-size:13px; color:#666; }
/* STUDENT INFO */
.info-box{ border:1px solid #cdd2ff; padding:10px; border-radius:6px; background:#f9fbff; margin-bottom:18px; }
.info-grid{ display:grid; grid-template-columns:repeat(3,1fr); gap:10px; }
.info-grid div label{ font-size:12px; font-weight:600; }
.info-grid div input{ width:100%; padding:6px; border:1px solid #d0d0d0; border-radius:4px; background:#fff; }
/* MARK TABLE */
.table-container{ margin-top:10px; }
.table-header{ background:#1a237e; color:#fff; display:grid; grid-template-columns:2fr 1fr 1fr 1fr; padding:8px; font-weight:600; border-radius:4px 4px 0 0; }
.table-row{ display:grid; grid-template-columns:2fr 1fr 1fr 1fr; padding:10px 6px; border-bottom:1px solid #e6e6e6; font-size:14px; }
.table-row:nth-child(even){ background:#f7f9ff; }
/* SUMMARY */
.summary-box{ margin-top:18px; display:grid; grid-template-columns:repeat(4,1fr); gap:12px; }
.summary-box div{ border:1px solid #cdd2ff; padding:10px; border-radius:6px; background:#f9fbff; }
.summary-box div label{ font-size:12px; font-weight:600; }
.summary-box div input{ width:100%; padding:6px; border-radius:4px; border:1px solid #cfcfcf; text-align:center; }
/* SIGNATURES */
.signature-section{ margin-top:40px; display:flex; justify-content:space-between; text-align:center; }
.signature-box{ width:30%; }
.signature-line{ border-bottom:2px dashed #555; height:35px; }
/* FOOTER */
.report-footer{ margin-top:40px; padding-top:10px; border-top:2px solid #1a237e; text-align:center; }
.report-footer p{ margin:3px 0; font-size:12px; color:#555; }
.school-stamp{ position:absolute; bottom:50px; right:35px; opacity:0.25; }
.school-stamp img{ width:130px; }
</style>
</head>
<body>

<div style="text-align:right; margin:10px 0; margin-right:60px;">
    <button onclick="window.print();" 
            style="padding:10px 20px; font-size:16px; cursor:pointer;
                   background-color:#1a237e; color:#fff; border:none; border-radius:5px;">
        Print Report
    </button>
</div>


<div class="report-wrapper">

    <!-- SCHOOL HEADER -->
    <div class="school-header-full">
        <div class="school-logo">
            <img src="${baseurl}assets/school_logo.png">
        </div>
        <div class="school-details">
            <h1>SCOTO INTERNATIONAL SCHOOL</h1>
            <h2>Affiliated to State Board | School Code: 10293</h2>
            <p>No. 45, Main Road, Chennai - 600 001</p>
            <p>Phone: +91 98765 43210 | Email: info@scoto.in | Web: www.scoto.in</p>
        </div>
    </div>

    <div style="text-align:center; margin-bottom: 20px; font-family: Arial, sans-serif;">
        <h1 style="margin:0; font-size:20px; letter-spacing:1px; text-transform:uppercase;">
            STUDENT REPORT CARD
        </h1>
        <p style="margin:3px 0 0 0; font-size:16px; font-weight:bold;">
            Academic Performance Record
        </p>
    </div>

    <div class="info-box">
        <div class="info-grid">
            <div><label>Student Name</label><input value="${stu.StudentName}" readonly></div>
            <div><label>School Year</label><input value="${stu.Batch}" readonly></div>
            <div><label>Class</label><input value="${stu.Class}" readonly></div>
            <div><label>Exam Term</label><input value="${Exam_Type}" readonly></div>
            <div><label>Class Teacher</label><input value="${stu.ClassTeacher ?? "N/A"}" readonly></div>
            <div><label>Issue Date</label><input value="${new Date().toLocaleDateString()}" readonly></div>
        </div>
    </div>

    <div class="table-container">
        <div class="table-header">
            <div>Subject</div>
            <div>Mark</div>
            <div>Grade</div>
            <div>Remark</div>
        </div>
        ${subjectsHtml}
    </div>

    <div class="summary-box">
        <div><label>Total Absent</label><input value="${totalAbsences}" readonly></div>
        <div><label>Attendance %</label><input value="${stu.AttendancePercent ?? 100}" readonly></div>
        <div><label>Total Marks</label><input value="${totalMarks}" readonly></div>
        <div><label>Percentage</label><input value="${percentage}" readonly></div>
    </div>

    <div class="signature-section">
        <div class="signature-box"><div class="signature-line"></div>Class Teacher</div>
        <div class="signature-box"><div class="signature-line"></div>Principal</div>
        <div class="signature-box"><div class="signature-line"></div>Parent</div>
    </div>

    <div class="school-stamp">
        <img src="${baseurl}assets/stamp.png">
    </div>

    <div class="report-footer">
        <p>This is a computer-generated academic performance report.</p>
        <p>For any clarification, contact school office.</p>
        <p>© ${new Date().getFullYear()} SCOTO International School</p>
    </div>
</div>

</body>
</html>
`;

    win.document.write(htmlContent);
    win.document.close();
});


	function checkQualification(mark, qualifyingGrade) {
		
		if (mark === "" || Number(mark) < Number(qualifyingGrade)) {
			return false; 
		}
		return true; 
	}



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

	$("#Student_Mark_View_Btn").click(function () {
		var semester = $("#Semester").val();

		if (semester == "") {
			Swal.fire("Please select semester");
			return;
		}

		$.ajax({
			url: baseurl + "Stu_Mark/get_student_mark",
			type: "POST",
			data: { semester: semester },
			dataType: "json",
			success: function (response) {
				if (response.status == true) {
					$("#Student_Mark_View").show();

					var html = "";
					var i = 1;

					$.each(response.data, function (key, value) {
						html += "<tr>";
						html += "<td>" + i++ + "</td>";
						html += "<td>" + value.Roll_No + "</td>";
						html += "<td>" + value.Student_Name + "</td>";
						html += "<td>" + value.Department + "</td>";
						html += "<td>" + value.Section + "</td>";
						html += "<td>" + value.Batch + "</td>";
						html += "<td>" + value.Semester + "</td>";
						html += "<td>" + value.Subject_Name + "</td>";

						html += "<td>" + (value.Internal_I ?? "") + "</td>";
						html += "<td>" + (value.Internal_II ?? "") + "</td>";
						html += "<td>" + (value.Model ?? "") + "</td>";

						html += "</tr>";
					});

					$("#mark_report_body").html(html);

					if ($.fn.DataTable.isDataTable("#Student_Mark_View_Table")) {
						$("#Student_Mark_View_Table").DataTable().destroy();
					}

					
					$("#Student_Mark_View_Table").DataTable({
						scrollX: true,
						pageLength: 25,
						ordering: true,
						autoWidth: false,
					});

					
				} else {
					  swal({
							icon: 'info',
							title: 'No Data Found',
							text: 'There is no mark data for the selected semester.',
							confirmButtonText: 'OK'
							
						});
					$("#Student_Mark_View").hide();
				}
			},
		});
	});

});
