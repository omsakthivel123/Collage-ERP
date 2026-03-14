$(document).ready(function () {
	let Page_Name = $("#Page_Name").val();

	if (Page_Name == "Add_Course_Instructor") {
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

		$("#Course_Instructor_Department").on("change", function () {
			let Department = $("#Course_Instructor_Department").val();

			$.ajax({
				url: baseurl + "Approve/Teaching_Faculty",
				type: "POST",
				data: {
					Department,
				},
				success: function (response) {
					var ResponseData = JSON.parse(response);

					var Teaching_Faculty = ResponseData.Teaching_Faculty;

					$("#Faculty_Name").empty();
					$("#Faculty_Name").append(`<option value="">Select Faculty</option>`);

					Teaching_Faculty.forEach(function (item) {

						let firstName = item.FirstName ? item.FirstName.trim() : '';
						let initial = item.Initial ? item.Initial.trim().replace('.', '') : '';
						let title = item.Title ? item.Title.trim().replace('.', '') : '';

						let fullName = '';

						if (title !== '') {
							fullName = title + '.' + firstName;
						} else {
							fullName = firstName;
						}

						if (initial !== '') {
							fullName += '.' + initial;
						}

						$("#Faculty_Name").append(
							`<option value="${item.Faculty_ID}">${fullName}</option>`
						);
					});
				},
			});
		});

		$("#Course_Instructor_Save_btn").on("click", function (e) {
			let Course_Type = $("#Course_Type").val();
			let Batch = $("#Batch").val();
			let Course = $("#Course").val();
			let Semester = $("#Semester").val();
			let Section = $("#Section").val();
			let Subject_Name = $("#Subject_Name").val();
			let Subject_Code = $("#Subject_Code").val();
			let Subject_Credit = $("#Subject_Credit").val();
			let Subject_Type = $("#Subject_Type").val();
			let Min_Pass_Mark = $("#Min_Pass_Mark").val();
			let Course_Instructor_Department = $(
				"#Course_Instructor_Department",
			).val();
			let Faculty_Name = $("#Faculty_Name").val();

			let emptyFields = [];

			if (!Course_Type) emptyFields.push("Course Type");
			if (!Batch) emptyFields.push("Batch");
			if (!Course) emptyFields.push("Course");
			if (!Semester) emptyFields.push("Semester");
			if (!Section) emptyFields.push("Section");
			if (!Subject_Name) emptyFields.push("Subject Name");
			if (!Subject_Code) emptyFields.push("Subject Code");
			if (!Subject_Credit) emptyFields.push("Subject Credit");
			if (!Subject_Type) emptyFields.push("Subject Type");
			if (!Min_Pass_Mark) emptyFields.push("Min Pass Mark");
			if (!Course_Instructor_Department) emptyFields.push("Department");
			if (!Faculty_Name) emptyFields.push("Faculty Name");

			if (emptyFields.length > 0) {
				e.preventDefault();
				showToastList(emptyFields);
				return false;
			}

			$.ajax({
				url: baseurl + "Approve/Save_Course_Instructor",
				type: "POST",
				data: {
					Course_Type,
					Batch,
					Course,
					Semester,
					Section,
					Subject_Code,
					Subject_Name,
					Subject_Credit,
					Subject_Type,
					Min_Pass_Mark,
					Course_Instructor_Department,
					Faculty_ID: Faculty_Name,
				},
				success: function (response) {
					var ResponseData = JSON.parse(response);
					var Save_Course_Instructor = ResponseData.Save_Course_Instructor;

					if (Save_Course_Instructor == 1) {
						swal({
							type: "success",
							title: "Success",
							text: "Course Instructor saved successfully!",
						});
					} else if (Save_Course_Instructor == 2) {
						swal({
							type: "warning",
							title: "Warning",
							text: "Course Instructor already exists!",
						});
					} else {
						swal({
							type: "error",
							title: "Oops...",
							text: "Something went wrong!",
						});
					}
				},
			});
		});

		$("#Section").on("change", function () {
			let Course_Type = $("#Course_Type").val();
			let Batch = $("#Batch").val();
			let Course = $("#Course").val();
			let Section = $("#Section").val();

			$.ajax({
				url: baseurl + "Approve/Course_Instructor_List",
				type: "POST",
				data: {
					Course_Type,
					Batch,
					Course,
					Section,
				},
				success: function (response) {
					var ResponseData = JSON.parse(response);
					var Course_Instructor_List = ResponseData.Course_Instructor_List;

					if (Course_Instructor_List && Course_Instructor_List.length > 0) {
						$("#Course_Instructor_Table_Container").show();
						$("#Course_Instructor_Table tbody").html("");

						for (var i = 0; i < Course_Instructor_List.length; i++) {
							var item = Course_Instructor_List[i];

							var row =
								"<tr>" +
								"<td style='white-space:nowrap;overflow:hidden;text-overflow:ellipsis;text-align:center;'>" +
								(i + 1) +
								"</td>" +
								"<td style='white-space:nowrap;overflow:hidden;text-overflow:ellipsis;text-align:center;'>" +
								item.Course_Code +
								"</td>" +
								"<td style='white-space:nowrap;overflow:hidden;text-overflow:ellipsis;text-align:center;'>" +
								item.Section +
								"</td>" +
								"<td style='white-space:nowrap;overflow:hidden;text-overflow:ellipsis;text-align:center;'>" +
								item.Semester +
								"</td>" +
								"<td style='white-space:nowrap;overflow:hidden;text-overflow:ellipsis;text-align:center;'>" +
								item.Subject_Name +
								"</td>" +
								"<td style='white-space:nowrap;overflow:hidden;text-overflow:ellipsis;text-align:center;'>" +
								item.Subject_Code +
								"</td>" +
								"<td style='white-space:nowrap;overflow:hidden;text-overflow:ellipsis;text-align:center;'>" +
								item.Subject_Credit +
								"</td>" +
								"<td style='white-space:nowrap;overflow:hidden;text-overflow:ellipsis;text-align:center;'>" +
								item.Subject_Type +
								"</td>" +
								"<td style='white-space:nowrap;overflow:hidden;text-overflow:ellipsis;text-align:center;'>" +
								item.Faculty_Name +
								"</td>" +
								"<td style='white-space:nowrap;overflow:hidden;text-overflow:ellipsis;text-align:center;padding:5px;'>" +
								"<a href='javascript:void(0);' data-toggle='popover' data-html='true' data-trigger='click' " +
								'data-template=\'<div class="popover custom-popover" role="tooltip"><div class="arrow"></div><h3 class="popover-header"></h3><div class="popover-body"></div></div>\' ' +
								'data-content="' +
								"<strong>Created By:</strong> " +
								(item.CreatedBy || "-") +
								"<br>" +
								"<strong>Created Time:</strong> " +
								(item.CreatedTime || "-") +
								"<br>" +
								"<strong>Updated By:</strong> " +
								(item.UpdatedBy || "-") +
								"<br>" +
								"<strong>Updated Time:</strong> " +
								(item.UpdatedTime || "-") +
								'"' +
								" title='Information' style='color:#17a2b8;font-size:20px;'>" +
								"<i class='fa fa-info-circle'></i>" +
								"</a>" +
								"</td>" +
								"</tr>";

							$("#Course_Instructor_Table tbody").append(row);
							$('[data-toggle="popover"]').popover();
						}
					} else {
						$("#Course_Instructor_Table_Container").hide();
					}
				},
			});
		});
	} else if (Page_Name == "Student_Mark_Entry") {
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
			$("#Semester").empty(); // ✅ IMPORTANT

			if (!Course) return;

			$.ajax({
				url: baseurl + "Class_Incharge/Assign_Section",
				type: "POST",
				data: { Department, Course_Type, Batch, Course },

				success: function (response) {
					let ResponseData = JSON.parse(response);

					let Section_Detail = ResponseData.Assign_Section;
					let Semester_Detail = ResponseData.Semester_Details;

					/* ✅ LOAD SECTIONS */
					$("#Section").append(`<option value="">Select Section</option>`);

					Section_Detail.forEach((item) => {
						$("#Section").append(
							`<option value="${item.Section}">${item.Section}</option>`,
						);
					});

					/* ✅ LOAD SEMESTERS ⭐⭐⭐ */
					$("#Semester").append(`<option value="">Select Semester</option>`);

					Semester_Detail.forEach((item) => {
						$("#Semester").append(
							`<option value="${item.Semester}">
                        ${item.Semester}
                    </option>`,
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

// 	$("#Exam_Student_List_Btn").on("click", function () {

//     let emptyFields = [];

//     let Department      = $("#Department").val();
//     let Course_Type     = $("#Course_Type").val();
//     let Batch           = $("#Batch").val();
//     let Course          = $("#Course").val();
//     let Section         = $("#Section").val();
//     let Semester        = $("#Semester").val();
//     let Exam_Type       = $("#Exam_Type").val();
//     let Subject_Code    = $("#Subject_Code").val();
//     let Subject_Name    = $("#Subject_Name").val();
//     let Subject_Credit  = $("#Subject_Credit").val();
//     let Subject_Type    = $("#Subject_Type").val();
//     let Min_Pass_Mark   = $("#Min_Pass_Mark").val();

//     if (!Department)  emptyFields.push("Department");
//     if (!Course_Type) emptyFields.push("Course Type");
//     if (!Batch)       emptyFields.push("Batch");
//     if (!Course)      emptyFields.push("Course");
//     if (!Semester)    emptyFields.push("Semester");
//     if (!Exam_Type)   emptyFields.push("Exam Type");
//     if (!Subject_Code) emptyFields.push("Subject");
//     if (!Section)     emptyFields.push("Section");

//     if (emptyFields.length > 0) {
//         showToastList(emptyFields);
//         return;
//     }

//     $.ajax({
//         url: baseurl + "Exam_Schedule/Student_Mark_Entry_Save",
//         type: "POST",
//         dataType: "json",

//         data: {
//             Department,
//             Course_Type,
//             Batch,
//             Course,
//             Section,
//             Semester,
//             Exam_Type,
//             Subject_Code,
//             Subject_Name,
//             Subject_Credit,
//             Subject_Type,
//             Min_Pass_Mark
//         },

     
//  success: function (res) {

//     let Student_Mark_List = res.Student_Mark_Entry_Save.Student_Mark_List || [];

//     /* ✅ DESTROY OLD DATATABLE */
//     if ($.fn.DataTable.isDataTable("#Student_Mark_Entry_Table")) {
//         $("#Student_Mark_Entry_Table").DataTable().clear().destroy();
//     }

//     if (Student_Mark_List.length === 0) {

//         swal({
//             icon: "info",
//             title: "No Records",
//             text: "No students found"
//         });

//         return;
//     }

//     let tbody = "";

//     Student_Mark_List.forEach(function (item) {

//         let readonlyAttr = item.Mark === "AB" ? "readonly" : "";

//         tbody += `
//             <tr>
//                 <td class="text-center"></td>   <!-- ⭐ EMPTY S.NO -->
//                 <td class="text-center">${item.Roll_No ?? ""}</td>
//                 <td>${item.Student_Name ?? ""}</td>
//                 <td class="text-center">${item.Section ?? ""}</td>
//                 <td class="text-center">${item.Semester ?? ""}</td>
//                 <td class="text-center">${item.Exam_Type ?? ""}</td>

//                 <td class="text-center">
//                     <input type="text" 
//                            class="form-control mark-input"
//                            value="${item.Mark ?? ""}"
//                            data-student-id="${item.Student_ID}"
//                            data-subject-code="${item.Subject_Code}"
//                            style="width:80px;text-align:center;"
//                            ${readonlyAttr}>
//                 </td>

//                 <td class="text-center">${item.Attendance_Status ?? ""}</td>

//                 <td class="text-center">
//                     <a href="javascript:void(0);" 
//                        data-toggle="popover"
//                        data-html="true"
//                        data-trigger="click"
//                        title="Information"
//                        data-content="
//                            <strong>Created By:</strong> ${item.CreatedBy ?? "-"}<br>
//                            <strong>Created Time:</strong> ${item.CreatedTime ?? "-"}<br>
//                            <strong>Updated By:</strong> ${item.UpdatedBy ?? "-"}<br>
//                            <strong>Updated Time:</strong> ${item.UpdatedTime ?? "-"}<br>
//                        "
//                        style="color:#17a2b8;font-size:18px;">
//                         <i class="fa fa-info-circle"></i>
//                     </a>
//                 </td>
//             </tr>
//         `;
//     });

//     $("#Student_Mark_Entry_Table tbody").html(tbody);
//     $("#Student_Mark_Entry_Table_Container").show();

//     /* ✅ INIT POPOVER */
//     $('[data-toggle="popover"]').popover();

//     /* ✅ INIT DATATABLE */
//     let table = $("#Student_Mark_Entry_Table").DataTable({

//         responsive: true,
//         autoWidth: false,
//         ordering: true,

//         order: [[1, "asc"]], // Roll_No sorting

//         columnDefs: [
//             { targets: 0, orderable: false }, 
//             { targets: 1, type: "roll-sort" } // ⭐ CUSTOM SORT
//         ],

//         pageLength: 25
//     });

//     /* ⭐⭐⭐ AUTO SERIAL NUMBER ⭐⭐⭐ */
//     table.on('order.dt search.dt draw.dt', function () {

//         table.column(0, { search: 'applied', order: 'applied' })
//             .nodes()
//             .each(function (cell, i) {

//                 cell.innerHTML = i + 1;

//             });

//     }).draw();
// }
// ,


//         error: function () {

//             swal({
//                 icon: "error",
//                 title: "Server Error",
//                 text: "Failed to load student mark entry"
//             });
//         }
//     });
// });


// $("#Exam_Student_List_Btn").on("click", function () {

//     let emptyFields = [];

//     let Department      = $("#Department").val();
//     let Course_Type     = $("#Course_Type").val();
//     let Batch           = $("#Batch").val();
//     let Course          = $("#Course").val();
//     let Section         = $("#Section").val();
//     let Semester        = $("#Semester").val();
//     let Exam_Type       = $("#Exam_Type").val();
//     let Subject_Code    = $("#Subject_Code").val();
//     let Subject_Name    = $("#Subject_Name").val();
//     let Subject_Credit  = $("#Subject_Credit").val();
//     let Subject_Type    = $("#Subject_Type").val();
//     let Min_Pass_Mark   = $("#Min_Pass_Mark").val();

//     if (!Department)  emptyFields.push("Department");
//     if (!Course_Type) emptyFields.push("Course Type");
//     if (!Batch)       emptyFields.push("Batch");
//     if (!Course)      emptyFields.push("Course");
//     if (!Semester)    emptyFields.push("Semester");
//     if (!Exam_Type)   emptyFields.push("Exam Type");
//     if (!Subject_Code) emptyFields.push("Subject");
//     if (!Section)     emptyFields.push("Section");

//     if (emptyFields.length > 0) {
//         showToastList(emptyFields);
//         return;
//     }

//     $.ajax({
//         url: baseurl + "Exam_Schedule/Student_Mark_Entry_Save",
//         type: "POST",
//         dataType: "json",

//         data: {
//             Department,
//             Course_Type,
//             Batch,
//             Course,
//             Section,
//             Semester,
//             Exam_Type,
//             Subject_Code,
//             Subject_Name,
//             Subject_Credit,
//             Subject_Type,
//             Min_Pass_Mark
//         },

     
// success: function (res) {

//     console.log(res);   // ⭐ KEEP THIS

//     /* ✅ SAFETY CHECK */

//     if (!res || !res.Student_Mark_Entry_Save) {

//         swal({
//             icon: "error",
//             title: "Server Error",
//             text: "Invalid server response"
//         });

//         return;
//     }

//     let response = res.Student_Mark_Entry_Save;

//     /* ✅ CRITICAL FIX 🔥🔥🔥 */

//     if (response.status === false) {

//         swal({
//             icon: "warning",
//             title: "Exam Not Scheduled",
//             text: response.message || "Exam not scheduled for selected subject"
//         });

//         return;
//     }

//     let Student_Mark_List = response.Student_Mark_List || [];

//     /* ✅ DESTROY OLD DATATABLE */
//     if ($.fn.DataTable.isDataTable("#Student_Mark_Entry_Table")) {
//         $("#Student_Mark_Entry_Table").DataTable().clear().destroy();
//     }

//     if (Student_Mark_List.length === 0) {

//         swal({
//             icon: "info",
//             title: "No Records",
//             text: "No students found"
//         });

//         return;
//     }

//     let tbody = "";

//     Student_Mark_List.forEach(function (item) {

//         let readonlyAttr = item.Mark === "AB" ? "readonly" : "";

//         tbody += `
//             <tr>
//                 <td class="text-center"></td>
//                 <td class="text-center">${item.Roll_No ?? ""}</td>
//                 <td>${item.Student_Name ?? ""}</td>
//                 <td class="text-center">${item.Section ?? ""}</td>
//                 <td class="text-center">${item.Semester ?? ""}</td>
//                 <td class="text-center">${item.Exam_Type ?? ""}</td>

//                 <td class="text-center">
//                     <input type="text" 
//                            class="form-control mark-input"
//                            value="${item.Mark ?? ""}"
//                            data-student-id="${item.Student_ID}"
//                            data-subject-code="${item.Subject_Code}"
//                            style="width:80px;text-align:center;"
//                            ${readonlyAttr}>
//                 </td>

//                 <td class="text-center">${item.Attendance_Status ?? ""}</td>

//                 <td class="text-center">
//                     <a href="javascript:void(0);" 
//                        data-toggle="popover"
//                        data-html="true"
//                        data-trigger="click"
//                        title="Information"
//                        data-content="
//                            <strong>Created By:</strong> ${item.CreatedBy ?? "-"}<br>
//                            <strong>Created Time:</strong> ${item.CreatedTime ?? "-"}<br>
//                            <strong>Updated By:</strong> ${item.UpdatedBy ?? "-"}<br>
//                            <strong>Updated Time:</strong> ${item.UpdatedTime ?? "-"}<br>
//                        "
//                        style="color:#17a2b8;font-size:18px;">
//                         <i class="fa fa-info-circle"></i>
//                     </a>
//                 </td>
//             </tr>
//         `;
//     });

//     $("#Student_Mark_Entry_Table tbody").html(tbody);
//     $("#Student_Mark_Entry_Table_Container").show();

//     $('[data-toggle="popover"]').popover();
// }
// ,


//         error: function () {

//             swal({
//                 icon: "error",
//                 title: "Server Error",
//                 text: "Failed to load student mark entry"
//             });
//         }
//     });
// });

$("#Exam_Student_List_Btn").on("click", function () {

    let emptyFields = [];

    let Department      = $("#Department").val();
    let Course_Type     = $("#Course_Type").val();
    let Batch           = $("#Batch").val();
    let Course          = $("#Course").val();
    let Section         = $("#Section").val();
    let Semester        = $("#Semester").val();
    let Exam_Type       = $("#Exam_Type").val();
    let Subject_Code    = $("#Subject_Code").val();
    let Subject_Name    = $("#Subject_Name").val();
    let Subject_Credit  = $("#Subject_Credit").val();
    let Subject_Type    = $("#Subject_Type").val();
    let Min_Pass_Mark   = $("#Min_Pass_Mark").val();

    if (!Department)  emptyFields.push("Department");
    if (!Course_Type) emptyFields.push("Course Type");
    if (!Batch)       emptyFields.push("Batch");
    if (!Course)      emptyFields.push("Course");
    if (!Semester)    emptyFields.push("Semester");
    if (!Exam_Type)   emptyFields.push("Exam Type");
    if (!Subject_Code) emptyFields.push("Subject");
    if (!Section)     emptyFields.push("Section");

    if (emptyFields.length > 0) {
        showToastList(emptyFields);
        return;
    }

    $.ajax({
        url: baseurl + "Exam_Schedule/Student_Mark_Entry_Save",
        type: "POST",
        dataType: "json",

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
            Min_Pass_Mark
        },

        success: function (res) {

            console.log(res);

            if (!res || !res.Student_Mark_Entry_Save) {
                swal({
                    icon: "error",
                    title: "Server Error",
                    text: "Invalid server response"
                });
                return;
            }

            let response = res.Student_Mark_Entry_Save;

            if (response.status === false) {
                swal({
                    icon: "warning",
                    title: "Exam Not Scheduled",
                    text: response.message || "Exam not scheduled for selected subject"
                });
                return;
            }

            let Student_Mark_List = response.Student_Mark_List || [];

            /* SORT BY ROLL NUMBER (ALPHANUMERIC SAFE SORT) */
            Student_Mark_List.sort(function (a, b) {
                return (a.Roll_No || "").localeCompare(b.Roll_No || "", undefined, { numeric: true });
            });

            /* DESTROY OLD DATATABLE */
            if ($.fn.DataTable.isDataTable("#Student_Mark_Entry_Table")) {
                $("#Student_Mark_Entry_Table").DataTable().clear().destroy();
            }

            if (Student_Mark_List.length === 0) {
                swal({
                    icon: "info",
                    title: "No Records",
                    text: "No students found"
                });
                return;
            }

            let tbody = "";

            Student_Mark_List.forEach(function (item, index) {

let readonlyAttr = (item.Mark && ["AB", "OD"].includes(item.Mark.toUpperCase())) 
    ? "readonly" 
    : "";
                tbody += `
                    <tr>
                        <td class="text-center">${index + 1}</td>
                        <td class="text-center">${item.Roll_No ?? ""}</td>
                        <td>${item.Student_Name ?? ""}</td>
                        <td class="text-center">${item.Section ?? ""}</td>
                        <td class="text-center">${item.Semester ?? ""}</td>
                        <td class="text-center">${item.Exam_Type ?? ""}</td>

                        <td class="text-center">
                            <input type="text" 
                                   class="form-control mark-input"
                                   value="${item.Mark ?? ""}"
                                   data-student-id="${item.Student_ID}"
                                   data-subject-code="${item.Subject_Code}"
                                   style="width:80px;text-align:center;"
                                   ${readonlyAttr}>
                        </td>

                        <td class="text-center">${item.Attendance_Status ?? ""}</td>

                        <td class="text-center">
                            <a href="javascript:void(0);" 
                               data-toggle="popover"
                               data-html="true"
                               data-trigger="click"
                               title="Information"
                               data-content="
                                   <strong>Created By:</strong> ${item.CreatedBy ?? "-"}<br>
                                   <strong>Created Time:</strong> ${item.CreatedTime ?? "-"}<br>
                                   <strong>Updated By:</strong> ${item.UpdatedBy ?? "-"}<br>
                                   <strong>Updated Time:</strong> ${item.UpdatedTime ?? "-"}<br>
                               "
                               style="color:#17a2b8;font-size:18px;">
                                <i class="fa fa-info-circle"></i>
                            </a>
                        </td>
                    </tr>
                `;
            });

            $("#Student_Mark_Entry_Table tbody").html(tbody);
            $("#Student_Mark_Entry_Table_Container").show();

            /* REINITIALIZE DATATABLE WITH DEFAULT ORDER */
            $("#Student_Mark_Entry_Table").DataTable({
                order: [[1, "asc"]],  // Roll_No column
                pageLength: 25,
                responsive: true
            });

            $('[data-toggle="popover"]').popover();
        },

        error: function () {
            swal({
                icon: "error",
                title: "Server Error",
                text: "Failed to load student mark entry"
            });
        }
    });
});

let debounceTimeout;

$(document).on("keyup", ".mark-input", function () {

    const input = $(this);
    const row = input.closest("tr");

    clearTimeout(debounceTimeout);

    debounceTimeout = setTimeout(() => {

        let Student_ID = input.data("student-id");
        let Subject_Code = input.data("subject-code");

        let Mark = input.val().trim();

        /* ✅ RESET STATE */
        input.removeClass("is-valid is-invalid");

        /* ================================
           ✅ EMPTY → CLEAR MARK
        ================================= */
        if (Mark === "") {

            input.addClass("is-valid");
            SaveMark(null);
            return;
        }

        /* ================================
           ✅ ALLOW AB
        ================================= */
        if (Mark.toUpperCase() === "AB") {

            input.addClass("is-valid");
            SaveMark("AB");
            return;
        }

        /* ================================
           ❌ NON NUMERIC
        ================================= */
        if (isNaN(Mark)) {

            input.addClass("is-invalid");

            swal({
                icon: "error",
                title: "Invalid Mark",
                text: "Only numbers (0 – 100) or AB allowed"
            });

            return;
        }

        Mark = parseInt(Mark);

        /* ================================
           ❌ RANGE VALIDATION
        ================================= */
        if (Mark < 0 || Mark > 100) {

            input.addClass("is-invalid");

            swal({
                icon: "warning",
                title: "Invalid Mark Range",
                text: "Mark must be between 0 and 100"
            });

            return;
        }

        /* ✅ VALID INPUT */
        input.addClass("is-valid");

        SaveMark(Mark);

        /* ================================
           ✅ SAVE FUNCTION
        ================================= */
        function SaveMark(markValue) {

            $.ajax({
                url: baseurl + "Exam_Schedule/Save_Student_Marks",
                type: "POST",
                dataType: "json",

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
                    Mark: markValue
                },

                success: function (res) {

                    if (res.status) {

                        row.addClass("row-success");
                        setTimeout(() => row.removeClass("row-success"), 300);

                    } else {

                        input.removeClass("is-valid").addClass("is-invalid");

                        swal({
                            icon: "error",
                            title: "Save Failed",
                            text: res.message || "Unable to save mark"
                        });
                    }
                },

                error: function () {

                    input.removeClass("is-valid").addClass("is-invalid");

                    swal({
                        icon: "error",
                        title: "Server Error",
                        text: "Unable to connect to server"
                    });
                }
            });
        }

    }, 350); // ✅ Faster + smoother than 500ms
});

	} else if (Page_Name == "Student_Mark_Report_Page") {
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
			$("#Semester").empty(); // ✅ IMPORTANT

			if (!Course) return;

			$.ajax({
				url: baseurl + "Class_Incharge/Assign_Section",
				type: "POST",
				data: { Department, Course_Type, Batch, Course },

				success: function (response) {
					let ResponseData = JSON.parse(response);

					let Section_Detail = ResponseData.Assign_Section;
					let Semester_Detail = ResponseData.Semester_Details;

					/* ✅ LOAD SECTIONS */
					$("#Section").append(`<option value="">Select Section</option>`);

					Section_Detail.forEach((item) => {
						$("#Section").append(
							`<option value="${item.Section}">${item.Section}</option>`,
						);
					});

					/* ✅ LOAD SEMESTERS ⭐⭐⭐ */
					$("#Semester").append(`<option value="">Select Semester</option>`);

					Semester_Detail.forEach((item) => {
						$("#Semester").append(
							`<option value="${item.Semester}">
                        ${item.Semester}
                    </option>`,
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

    let emptyFields = [];

    let Department   = $("#Department").val();
    let Course_Type  = $("#Course_Type").val();
    let Batch        = $("#Batch").val();
    let Course       = $("#Course").val();
    let Semester     = $("#Semester").val();
    let Section      = $("#Section").val();
    let Subject_Code = $("#Subject_Code").val();

    if (!Department)   emptyFields.push("Department");
    if (!Course_Type)  emptyFields.push("Course Type");
    if (!Batch)        emptyFields.push("Batch");
    if (!Course)       emptyFields.push("Course");
    if (!Semester)     emptyFields.push("Semester");
    if (!Section)      emptyFields.push("Section");
    if (!Subject_Code) emptyFields.push("Subject");

    if (emptyFields.length > 0) {
        showToastList(emptyFields);
        return;
    }

    /* ✅ DISABLE EXCEL BUTTON */
    $("#Student_Mark_Report_downloadExcel").prop("disabled", true);

    /* ✅ HIDE TABLE WHILE LOADING */
    $("#Student_Mark_Report_Table_Container").hide();

    $.ajax({
        url: baseurl + "Exam_Schedule/Get_Student_Mark_Report",
        type: "POST",
        dataType: "json",
        data: {
            Department,
            Course_Type,
            Batch,
            Course,
            Semester,
            Section,
            Subject_Code,
        },

        success: function (res) {

            if (!res.Student_Mark_Report || res.Student_Mark_Report.length === 0) {
                showToastList(["No data found"]);
                return;
            }

          

            let tbody = $("#Student_Mark_Report_Table tbody");
            tbody.empty();

            let sno = 1;

            res.Student_Mark_Report.forEach(function (row) {

                let passMark = parseInt(row.Sub_Min_Pass_Mark) || 0;

                /* ✅ INTERNAL I */
                let internal1 = "-";
                let internal1Value = null;

                if (row.Internal_I_Att === "A") {
                    internal1 = "AB";
                } else if (row.Internal_I) {
                    internal1Value = parseInt(row.Internal_I);
                    internal1 = internal1Value;
                }

                /* ✅ INTERNAL II */
                let internal2 = "-";
                let internal2Value = null;

                if (row.Internal_II_Att === "A") {
                    internal2 = "AB";
                } else if (row.Internal_II) {
                    internal2Value = parseInt(row.Internal_II);
                    internal2 = internal2Value;
                }

                /* ✅ MODEL */
                let model = "-";
                let modelValue = null;

                if (row.Model_Att === "A") {
                    model = "AB";
                } else if (row.Model) {
                    modelValue = parseInt(row.Model);
                    model = modelValue;
                }

                /* ✅ BEST TWO */
                let numericMarks = [];

                if (internal1Value !== null) numericMarks.push(internal1Value);
                if (internal2Value !== null) numericMarks.push(internal2Value);
                if (modelValue !== null)     numericMarks.push(modelValue);

                numericMarks.sort((a, b) => b - a);

                let H1 = numericMarks[0] ?? "-";
                let H2 = numericMarks[1] ?? "-";

                let Total =
                    typeof H1 === "number" && typeof H2 === "number"
                        ? (H1 + H2) / 2
                        : "-";

                let Percentage =
                    typeof Total === "number"
                        ? Total.toFixed(2) + "%"
                        : "-";

                /* ✅ FAIL LOGIC */
                let internal1Fail = typeof internal1Value === "number" && internal1Value < passMark;
                let internal2Fail = typeof internal2Value === "number" && internal2Value < passMark;
                let modelFail     = typeof modelValue === "number"     && modelValue < passMark;
                let totalFail     = typeof Total === "number"          && Total < passMark;

                let i1Class    = internal1Fail ? "fail-mark" : "";
                let i2Class    = internal2Fail ? "fail-mark" : "";
                let modelClass = modelFail     ? "fail-mark" : "";
                let totalClass = totalFail     ? "fail-mark" : "";

                if (internal1 === "AB") i1Class = "absent-mark";
                if (internal2 === "AB") i2Class = "absent-mark";
                if (model === "AB")     modelClass = "absent-mark";

                tbody.append(`
                    <tr>
                        <td>${sno++}</td>
                        <td>${row.Roll_No}</td>
                        <td >${row.Student_Name}</td>
                        <td>${row.Section}</td>
                        <td class="text-left">${row.Subject_Name}</td>

                        <td class="${i1Class}">${internal1}</td>
                        <td class="${i2Class}">${internal2}</td>
                        <td class="${modelClass}">${model}</td>

                        <td class="highest-mark">${H1}</td>
                        <td class="highest-mark">${H2}</td>

                        <td class="total-mark ${totalClass}">
                            ${Total !== "-" ? Total.toFixed(2) : "-"}
                        </td>

                        <td class="total-mark ${totalClass}">
                            ${Percentage}
                        </td>
                    </tr>
                `);
            });


            /* ✅ SHOW TABLE */
            $("#Student_Mark_Report_Table_Container").show();

            /* ✅ ENABLE EXCEL BUTTON */
            $("#Student_Mark_Report_downloadExcel").prop("disabled", false);
        },

        error: function () {
            showToastList(["Server Error"]);
        }
    });
});


	$("#Student_Mark_Report_downloadExcel").on("click", function () {
		let Department = $("#Department").val();
		let Course_Type = $("#Course_Type").val();
		let Batch = $("#Batch").val();
		let Course = $("#Course").val();
		let Semester = $("#Semester").val();
		let Section = $("#Section").val();
		let Subject_Code = $("#Subject_Code").val();

		if (
			!Department ||
			!Course_Type ||
			!Batch ||
			!Course ||
			!Semester ||
			!Section ||
			!Subject_Code
		) {
			alert("Missing Filters");
			return;
		}

		let url =
			baseurl +
			"Exam_Schedule/Student_Mark_Report_Excel" +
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
			encodeURIComponent(Section) +
			"&Subject_Code=" +
			encodeURIComponent(Subject_Code);

		window.location.href = url;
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
			url: baseurl + "Exam_Schedule/Get_Student_Mark_Analysis_CH",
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
});

$(document).ready(function () {
	if ($("#Page_Name").val() !== "Student_Attendance_Page") return;

	$("#Department").on("change", function () {
		let Department = $(this).val();

		$("#Course_Type")
			.empty()
			.append(`<option value="">Select Course Type</option>`);
		$("#Batch").empty();
		$("#Course").empty();
		$("#Section").empty();

		if (!Department) return;

		$.ajax({
			url: baseurl + "Course_Instructor/Get_CourseType",
			type: "POST",
			dataType: "json",
			data: { Department: Department },
			success: function (response) {
				if (!Array.isArray(response)) return;

				response.forEach(function (item) {
					$("#Course_Type").append(
						`<option value="${item.Course_Type}">
                ${item.Course_Type}
             </option>`,
					);
				});
			},
		});
	});

	$("#Course_Type").on("change", function () {
		let Department = $("#Department").val();
		let Course_Type = $(this).val();

		$("#Batch").empty().append(`<option value="">Select Batch</option>`);
		$("#Course").empty();
		$("#Section").empty();

		if (!Department || !Course_Type) return;

		$.ajax({
			url: baseurl + "Course_Instructor/Get_Batch",
			type: "POST",
			dataType: "json",
			data: {
				Department: Department,
				Course_Type: Course_Type,
			},
			success: function (response) {
				// 🔥 Since response is direct array
				if (!Array.isArray(response)) return;

				response.forEach(function (item) {
					$("#Batch").append(
						`<option value="${item.Batch}">
                        ${item.Batch}
                     </option>`,
					);
				});
			},
			error: function (xhr) {
				console.log("Error:", xhr.responseText);
			},
		});
	});

	$("#Batch").on("change", function () {
		let Department = $("#Department").val();
		let Course_Type = $("#Course_Type").val();
		let Batch = $(this).val();

		$("#Course").empty().append(`<option value="">Select Course</option>`);
		$("#Section").empty();

		if (!Batch) return;

		$.ajax({
			url: baseurl + "Course_Instructor/Get_Course",
			type: "POST",
			dataType: "json",
			data: {
				Department: Department,
				Course_Type: Course_Type,
				Batch: Batch,
			},
			success: function (response) {
				if (!Array.isArray(response)) return;

				response.forEach(function (item) {
					$("#Course").append(
						`<option value="${item.Course}">
                        ${item.Course}
                     </option>`,
					);
				});
			},
		});
	});

	$("#Course").on("change", function () {
		let Department = $("#Department").val();
		let Course_Type = $("#Course_Type").val();
		let Batch = $("#Batch").val();
		let Course = $(this).val(); // better name

		$("#Section").empty().append(`<option value="">Select Section</option>`);

		if (!Course) return;

		$.ajax({
			url: baseurl + "Course_Instructor/Get_Section",
			type: "POST",
			dataType: "json", // IMPORTANT
			data: {
				Department: Department,
				Course_Type: Course_Type,
				Batch: Batch,
				Course: Course, // match controller
			},
			success: function (response) {
				// 🔥 response is direct array
				if (!Array.isArray(response)) return;

				response.forEach(function (item) {
					$("#Section").append(
						`<option value="${item.Section}">
                        ${item.Section}
                     </option>`,
					);
				});
			},
			error: function (xhr) {
				console.log(xhr.responseText);
			},
		});
	});

	$("#Section").change(function () {
		let Department = $("#Department").val();
		let Course_Type = $("#Course_Type").val();
		let Batch = $("#Batch").val();
		let Course = $("#Course").val();
		let Section = $(this).val();

		$("#Semester").html('<option value="">Select Semester</option>');

		if (Section == "") return;

		$.post(
			baseurl + "Course_Instructor/Get_Semester",
			{
				Department: Department,
				Course_Type: Course_Type,
				Batch: Batch,
				Course: Course,
				Section: Section,
			},
			function (res) {
				let data = JSON.parse(res);

				$("#Semester").html('<option value="">Select Semester</option>');

				$.each(data, function (i, row) {
					$("#Semester").append(
						'<option value="' +
							row.Semester +
							'">' +
							row.Semester +
							"</option>",
					);
				});
			},
		);
	});

	$("#Semester").on("change", function () {
		let dataObj = {
			Department: $("#Department").val(),
			Course_Type: $("#Course_Type").val(),
			Batch: $("#Batch").val(),
			Course: $("#Course").val(),
			Section: $("#Section").val(),
			Semester: $(this).val(),
		};

		$("#Day").html('<option value="">Select Day Order</option>');
		$("#Hour").html('<option value="">Select Hour</option>');

		if (!dataObj.Semester) return;

		$.ajax({
			url: baseurl + "Course_Instructor/Get_DayOrder",
			type: "POST",
			dataType: "json",
			data: dataObj,
			success: function (response) {
				if (!Array.isArray(response)) return;

				response.forEach(function (row) {
					$("#Day").append(
						`<option value="${row.Day}">
                        ${row.Day}
                     </option>`,
					);
				});
			},
		});
	});

	$("#Day").on("change", function () {
		let dataObj = {
			Department: $("#Department").val(),
			Course_Type: $("#Course_Type").val(),
			Batch: $("#Batch").val(),
			Course: $("#Course").val(),
			Section: $("#Section").val(),
			Semester: $("#Semester").val(),
			Day: $(this).val(),
		};

		AssignedHours = []; // reset
		$("#Hour").val("");

		if (!dataObj.Day) return;

		$.ajax({
			url: baseurl + "Course_Instructor/Get_Assigned_Hours",
			type: "POST",
			dataType: "json",
			data: dataObj,
			success: function (response) {
				if (Array.isArray(response) && response.length > 0) {
					AssignedHours = response.map(Number);

					let formatted = AssignedHours.map((h) => "Hour " + h);
					$("#Hour").val(formatted.join(", "));
				}
			},
		});
	});

	$(document).on("click", "#Attendance_List_Btn", function () {
		let Department = $("#Department").val();
		let Course_Type = $("#Course_Type").val();
		let Batch = $("#Batch").val();
		let Course = $("#Course").val();
		let Section = $("#Section").val();
		let Attendance_Date = $("#Attendance_Date").val();

		if (
			!Department ||
			!Course_Type ||
			!Batch ||
			!Course ||
			!Section ||
			!Attendance_Date
		) {
			alert("Fill all fields");
			return;
		}

		$("#Attendance_List_Btn").prop("disabled", true);

		$.ajax({
			url: baseurl + "Course_Instructor/Student_Attendance_Data",
			type: "POST",
			dataType: "json",
			data: {
				Department,
				Course_Type,
				Batch,
				Course,
				Section,
				Attendance_Date,
			},

			success: function (response) {
				if (!response || response.status !== true) {
					alert(response?.message || "No Data Found");
					return;
				}

				let StudentData = response.Student_Attendance_Data || [];

				if (!Array.isArray(StudentData) || StudentData.length === 0) {
					alert("No Data Found");
					return;
				}

				if (!AssignedHours || AssignedHours.length === 0) {
					alert("Please Select Day First");
					return;
				}
				$("#Student_Attendance_Entry").show();
				let $table = $("#Student_Attendance_Entry");
				let $theadRow = $("#attendance_header");
				let $tbody = $table.find("tbody");

				$tbody.empty();
				$theadRow.find(".dynamic-hour").remove();

				/* ===== BUILD HEADER ONLY ASSIGNED HOURS ===== */
				AssignedHours.forEach(function (h) {
					$("<th>")
						.addClass("dynamic-hour")
						.css("width", "70px")
						.text("Hour " + h)
						.insertBefore($theadRow.find("th:last"));
				});

				$("#attendance_table_wrapper").show(); // 🔥 show table

				/* ===== SORT ===== */
				StudentData.sort((a, b) =>
					(a.Roll_No || "").localeCompare(b.Roll_No || "", undefined, {
						numeric: true,
					}),
				);

				/* ===== BUILD ROWS ===== */
				$.each(StudentData, function (index, row) {
					let tr = $("<tr>");

					tr.append("<td>" + (index + 1) + "</td>");
					tr.append("<td>" + (row.Roll_No || "") + "</td>");
					tr.append("<td>" + (row.Student_Name || "") + "</td>");
					tr.append("<td>" + (row.Exam_Reg_No || "") + "</td>");
					tr.append("<td>" + (row.Semester || "") + "</td>");
					tr.append("<td>" + (row.Date || "") + "</td>");

					/* 🔥 Only Assigned Hours */
					AssignedHours.forEach(function (h) {
						let hourValue = row["H" + h] || "P"; // ✅ Default P

						let select = `
        <select class="attendance-select" data-hour="${h}">
            <option value="P" ${hourValue === "P" ? "selected" : ""}>P</option>
            <option value="A" ${hourValue === "A" ? "selected" : ""}>A</option>
            <option value="LA" ${hourValue === "LA" ? "selected" : ""}>LA</option>
            <option value="OD" ${hourValue === "OD" ? "selected" : ""}>OD</option>
        </select>
    `;

						tr.append($("<td>").append(select));
					});

					tr.append(`
             <td style="text-align:center;">
                            <a href="javascript:void(0);"
                               data-toggle="popover"
                               data-html="true"
                               data-trigger="click"
                               data-content="
                                   <strong>Created By:</strong> ${row.CreatedBy || "-"}<br>
                                   <strong>Created Time:</strong> ${row.CreatedTime || "-"}<br>
                                   <strong>Updated By:</strong> ${row.UpdatedBy || "-"}<br>
                                   <strong>Updated Time:</strong> ${row.UpdatedTime || "-"}<br>"
                               title="Information"
                               style="color:#17a2b8;font-size:20px;">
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
			},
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
			$tr.find(".attendance-select").each(function () {
				let realHour = $(this).data("hour"); // ✅ REAL hour number
				hours["H" + realHour] = $(this).val();
			});

			attendanceData.push({
				Roll_No: Roll_No,
				hours: hours,
			});
		});

		if (attendanceData.length === 0) {
			alert("No attendance data to update!");
			return;
		}

		$("#Attendance_Update_Btn").prop("disabled", true);

		$.ajax({
			url: baseurl + "Course_Instructor/Update_Student_Attendance",
			type: "POST",
			dataType: "json",
			data: {
				Department,
				Course_Type,
				Batch,
				Course,
				Section,
				Attendance_Date,
				attendanceData,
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
			},
		});
	});
});
