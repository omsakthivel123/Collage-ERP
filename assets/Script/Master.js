$(document).ready(function () {
	var Today = new Date();
	var Day = ("0" + Today.getDate()).slice(-2);
	var Month = ("0" + (Today.getMonth() + 1)).slice(-2);
	var Year = Today.getFullYear();
	var CurrentDate = Year + "-" + Month + "-" + Day;

	$("#DOJ").val(CurrentDate);

	loadLeaveRecords();

	var Lcode = $("#Campus_ID").val();

	$.ajax({
		url: baseurl + "Master/State",
		type: "POST",
		data: { Lcode },
		success: function (response) {
			var ResponseData = JSON.parse(response);
			var State_Details = ResponseData.State_Details;
			var selectedState = "<?php echo $Student_Details->State ?>";

			// Check if the default option is already present and if not, add it
			if ($("#State option[value='']").length === 0) {
				$("#State").prepend(`<option value="">Select State</option>`);
			}
			if ($("#PresentState option[value='']").length === 0) {
				$("#PresentState").prepend(`<option value="">Select State</option>`);
			}
			if ($("#PermanentState option[value='']").length === 0) {
				$("#PermanentState").prepend(`<option value="">Select State</option>`);
			}

			// Append new state options
			State_Details.forEach(function (item) {
				var isSelected = item.State === selectedState ? "selected" : "";
				$("#State").append(
					`<option value="${item.State}" ${isSelected}>${item.State}</option>`
				);
				$("#PresentState").append(
					`<option value="${item.State}" ${isSelected}>${item.State}</option>`
				);
				$("#PermanentState").append(
					`<option value="${item.State}" ${isSelected}>${item.State}</option>`
				);
			});
		},
	});

	$.ajax({
		url: baseurl + "Master/District",
		type: "POST",
		data: { Lcode },
		success: function (response) {
			var ResponseData = JSON.parse(response);
			var District_Details = ResponseData.District_Details;
			var selectedDistrict = "<?php echo $Student_Details->City ?>";

			// Check if the default option is already present and if not, add it
			if ($("#District option[value='']").length === 0) {
				$("#District").prepend(`<option value="">Select District</option>`);
			}
			if ($("#PermanentCity option[value='']").length === 0) {
				$("#PermanentCity").prepend(
					`<option value="">Select District</option>`
				);
			}
			if ($("#PresentCity option[value='']").length === 0) {
				$("#PresentCity").prepend(`<option value="">Select District</option>`);
			}

			// Append new district options
			District_Details.forEach(function (item) {
				var isSelected = item.District === selectedDistrict ? "selected" : "";
				$("#District").append(
					`<option value="${item.District}" ${isSelected}>${item.District}</option>`
				);
				$("#PermanentCity").append(
					`<option value="${item.District}" ${isSelected}>${item.District}</option>`
				);
				$("#PresentCity").append(
					`<option value="${item.District}" ${isSelected}>${item.District}</option>`
				);
			});
		},
	});

	$.ajax({
		url: baseurl + "Master/Area_Details",
		type: "POST",
		success: function (response) {
			var ResponseData = JSON.parse(response);
			var Area_Details = ResponseData.Area_Details;

			// The selected area for the student
			var selectedArea = "<?php echo $Student_Details->Area ?>";

			// Clear existing options
			$("#Area").empty();
			$("#Area").append(`<option value="">Select Area</option>`);

			// Populate dropdown
			Area_Details.forEach(function (item) {
				let selected = item.Area == selectedArea ? "selected" : "";
				$("#Area").append(
					`<option value="${item.Area}" ${selected}>${item.Area}</option>`
				);
			});
		},
		error: function (xhr, status, error) {
			console.error("AJAX Error:", error);
		},
	});

	$.ajax({
		url: baseurl + "Master/Department",
		type: "POST",
		success: function (response) {
			let ResponseData = {};
			try {
				ResponseData = JSON.parse(response);
			} catch (e) {
				return;
			}

			let Department_Details = ResponseData.Department_Detail || [];
			let Section_Details = ResponseData.Section_Detail || [];
			let Batch_Details = ResponseData.Batch_Detail || [];

			let SelectedDepartment =
				"<?php echo $Student_Details->Department ?? ''; ?>";
			let SelectedSection = "<?php echo $Student_Details->Section ?? ''; ?>";
			let SelectedBatch = "<?php echo $Student_Details->Batch ?? ''; ?>";

			$("#Department").html(`<option value="">Select Department</option>`);
			$("#Section").html(`<option value="">Select Section</option>`);
			$("#Batch").html(`<option value="">Select Batch</option>`);

			Department_Details.forEach(function (item) {
				let selected = item.Department == SelectedDepartment ? "selected" : "";
				$("#Department").append(
					`<option value="${item.Department}" ${selected}>${item.Department}</option>`
				);
			});

			Section_Details.forEach(function (item) {
				let selected = item.Section == SelectedSection ? "selected" : "";
				$("#Section").append(
					`<option value="${item.Section}" ${selected}>${item.Section}</option>`
				);
			});

			Batch_Details.forEach(function (item) {
				let selected = item.Batch == SelectedBatch ? "selected" : "";
				$("#Batch").append(
					`<option value="${item.Batch}" ${selected}>${item.Batch}</option>`
				);
			});
		},
	});

		$.ajax({
		url: baseurl + "Master/Bank",
		type: "POST",
		success: function (response) {

			var ResponseData = JSON.parse(response);
			var Bank_Details = ResponseData.Bank_Details;

			var EditBank = $("#EditBankName").val(); 

			$("#BankName").empty();
			$("#BankName").append(`<option value="">Select Bank</option>`);

			Bank_Details.forEach(function (item) {

				var selected = "";

				if (item.Bank == EditBank) {
					selected = "selected";
				}

				$("#BankName").append(
					`<option value="${item.Bank}" ${selected}>${item.Bank}</option>`
				);
			});

			$("#BankName").trigger("change"); 
		},
	});

	$("#Faculty_List_View_Btn").on("click", function () {

    let Faculty_Type = $("#Faculty_Type").val();

    $.ajax({
        url: baseurl + "Master/Faculty_List",
        type: "POST",
        data: { Faculty_Type },
        success: function (response) {

            let res = JSON.parse(response);
            let Faculty_List = res.Faculty_List;

            if (Faculty_List.Icon === "Error") {
                swal({
                    type: "info",
                    text: Faculty_List.Message,
                    confirmButtonColor: "#3085d6",
                });
                $("#Faculty_List_Container").hide();
                return;
            }

            // Destroy existing DataTable
            if ($.fn.DataTable.isDataTable("#Faculty_List_Table")) {
                $("#Faculty_List_Table").DataTable().clear().destroy();
            }

            $("#Faculty_List_Table tbody").empty();
            $("#Faculty_List_Container").show();

            let i = 1;

            Faculty_List.forEach(function (row) {

                /* ================= STATUS TOGGLE ================= */
                let StatusToggle = `
                    <label class="switch">
                        <input type="checkbox"
                            class="faculty-toggle"
                            data-faculty-id="${row.Faculty_ID}"
                            data-mobile="${row.MobileNo}"
                            ${row.IsActive === "Yes" ? "checked" : ""}>
                        <span class="slider round"></span>
                    </label>
                `;

                /* ================= EDIT BUTTON (OLD CODE) ================= */
                let EditIcon =
                    '<a href="' +
                    baseurl +
                    'Master/Faculty_Profile/' +
                    row.Faculty_ID +
                    '" class="button btn-sm btn-info" ' +
                    'style="cursor:pointer;" data-student-id="' +
                    row.Faculty_ID +
                    '">Edit</a>';

                /* ================= APPEND ROW ================= */
                $("#Faculty_List_Table tbody").append(`
                    <tr>
                        <td>${i++}</td>
                        <td>${row.Faculty_ID}</td>
                        <td>${row.FirstName} ${row.Initial}</td>
                        <td>${row.Department}</td>
                        <td>${row.Designation}</td>
                        <td>${row.MobileNo}</td>
                        <td>${row.CatName}</td>
                        <td class="text-center">${StatusToggle}</td>
                        <td class="text-center">${EditIcon}</td>
                    </tr>
                `);
            });

            // Re-init DataTable
            $("#Faculty_List_Table").DataTable({
                pageLength: 10,
                responsive: true,
                searching: true,
                ordering: true,
                order: [[0, "asc"]],
            });
        }
    });
});
$(document).on("change", ".faculty-toggle", function () {

    let el = this;

    let data = {
        Faculty_ID: $(el).data("faculty-id"),
        MobileNo: $(el).data("mobile"),
        FacultyActive: el.checked ? "Yes" : "No",
        HodStatus: el.checked ? "Active" : "Inactive",
        ClassInchargeActive: el.checked ? "Yes" : "No",
        LoginStatus: el.checked ? "Yes" : "No"
    };

    $.ajax({
        url: baseurl + "Master/Toggle_Faculty_Status",
        type: "POST",
        data: data,
        success: function (res) {
            let r = JSON.parse(res);
            if (!r.success) {
                alert(r.message || "Update failed");
                el.checked = !el.checked; // rollback
            }
        },
        error: function () {
            alert("Server error");
            el.checked = !el.checked;
        }
    });
});

	$("#upload_excel_btn").on("click", function () {
		var file_data = $("#leave_excel_file").prop("files")[0];

		if (!file_data) {
			swal("No File Selected", "Please choose an Excel file!", "warning");
			return;
		}

		var form_data = new FormData();
		form_data.append("leave_excel_file", file_data);

		$.ajax({
			url: baseurl + "Master/Upload_Excel",
			type: "POST",
			data: form_data,
			contentType: false,
			processData: false,
			dataType: "json",

			success: function (response) {
				if (response.status === "success") {
					swal({
						title: "Uploaded Successfully!",
						text:
							"Inserted: " +
							response.inserted +
							"\n" +
							"Skipped (Duplicates): " +
							response.skipped,
						icon: "success",
					}).then(() => {
						location.reload();
					});
				} else {
					swal("Error", response.message, "error");
				}
			},

			error: function (xhr, status, error) {
				swal("Error", "Something went wrong!", "error");
			},
		});
	});
	function loadLeaveRecords() {
		$.ajax({
			url: baseurl + "Master/Get_Leave_Records",
			type: "GET",
			dataType: "json",
			success: function (data) {
				var tbody = $("#leave_table tbody");
				tbody.empty();

				if (data.length === 0) {
					tbody.append(
						'<tr><td colspan="8" class="text-center">No Records Found</td></tr>'
					);
					return;
				}

				$.each(data, function (i, row) {
					tbody.append(
						"<tr>" +
							"<td>" +
							(i + 1) +
							"</td>" +
							"<td>" +
							row.Holiday_Name +
							"</td>" +
							"<td>" +
							row.Holiday_Type +
							"</td>" +
							"<td>" +
							row.Holiday_Date +
							"</td>" +
							"<td>" +
							row.Year +
							"</td>" +
							"<td>" +
							row.Description +
							"</td>" +
							"<td>" +
							row.Applied_By +
							"</td>" +
							"<td>" +
							row.Uploaded_On +
							"</td>" +
							"</tr>"
					);
				});
			},
			error: function () {
				$("#leave_table tbody").html(
					'<tr><td colspan="8" class="text-center text-danger">Failed to load data</td></tr>'
				);
			},
		});
	}

	$(document).ready(function () {
		$(".custom-select2").select2();

		// On page load
		if ($("#Scholarship_Eligible").val() === "Yes") {
			loadScholarships(true); // auto load + auto select
		} else {
			clearScholarships();
		}

		// On change
		$("#Scholarship_Eligible").on("change", function () {
			if ($(this).val() === "Yes") {
				loadScholarships(false);
			} else {
				clearScholarships();
			}
		});
	});

	/* ================= LOAD SCHOLARSHIPS ================= */
	function loadScholarships(isPageLoad) {
		$.ajax({
			url: baseurl + "Master/Scholarship_Details",
			type: "POST",
			dataType: "json",
			success: function (res) {
				fillDropdown(
					"#Goverment_Scholarship",
					res.Goverment_Scholarship,
					"Select Government Scholarship",
					isPageLoad ? DB_GOV : "",
				);

				fillDropdown(
					"#Charity_Scholarship",
					res.Charity_Scholarship,
					"Select Charity Scholarship",
					isPageLoad ? DB_CHAR : "",
				);

				fillDropdown(
					"#Management_Scholarship",
					res.Management_Scholarship,
					"Select Management Scholarship",
					isPageLoad ? DB_MGMT : "",
				);
			},
		});
	}

	/* ================= COMMON DROPDOWN FUNCTION ================= */
	function fillDropdown(selector, data, placeholder, selectedVal) {
		let $el = $(selector);
		$el.empty().append(`<option value="">${placeholder}</option>`);

		$.each(data, function (_, item) {
			$el.append(`<option value="${item.Type}">${item.Type}</option>`);
		});

		if (selectedVal) {
			$el.val(selectedVal).trigger("change");
		}
	}

	/* ================= CLEAR & DISABLE ================= */
	function clearScholarships() {
		$("#Goverment_Scholarship, #Charity_Scholarship, #Management_Scholarship")
			.empty()
			.append('<option value="">Not Applicable</option>')
			.val("")
			.trigger("change");
	}

	$.ajax({
		url: baseurl + "Master/Course_Type",
		type: "POST",
		data: { Lcode: Lcode },
		success: function (response) {
			var ResponseData = JSON.parse(response);
			var Course_Type_Details = ResponseData.Course_Type_Details;
			if ($("#Course_Type option[value='']").length === 0) {
				$("#Course_Type").prepend(
					`<option value="">Select Course Type</option>`
				);
			}
			Course_Type_Details.forEach(function (item) {
				$("#Course_Type").append(
					`<option value="${item.Course_Type}">${item.Course_Type}</option>`
				);
			});
		},
	});

	$("#Course_Type").on("change", function () {
		var Course_Type = $("#Course_Type").val();

		// Clear old semesters
		$("#Semester").empty().append('<option value="">Select Semester</option>');

		$.ajax({
			url: baseurl + "Master/Semester",
			type: "POST",
			data: { Course_Type: Course_Type },
			success: function (response) {
				console.log("Response:", response);
				var ResponseData = JSON.parse(response);
				var Get_Semester = ResponseData.Get_Semester;

				// Validate if semesters exist
				if (Get_Semester && Get_Semester.length > 0) {
					// Use a Set to avoid duplicates
					let uniqueSemesters = new Set();

					Get_Semester.forEach(function (item) {
						if (!uniqueSemesters.has(item.Semester)) {
							uniqueSemesters.add(item.Semester);
							$("#Semester").append(
								`<option value="${item.Semester}">${item.Semester}</option>`
							);
						}
					});
				}
			},
			error: function (xhr) {
				console.error("AJAX Error:", xhr.responseText);
			},
		});
	});

	$.ajax({
		url: baseurl + "Master/Department",
		type: "POST",
		data: { Lcode: Lcode },
		success: function (response) {
			var ResponseData = JSON.parse(response);
			var Department_Details = ResponseData.Department_Details;
			var SelectedDepartment = "<?php echo $Student_Details->Department; ?>";

			if ($("#Department option[value='']").length === 0) {
				$("#State").prepend(`<option value="">Select State</option>`);
			}

			Department_Details.forEach(function (item) {
				// Check if this department is the one saved in Faculty_Details
				var selected = item.Department == SelectedDepartment ? "selected" : "";
				$("#Department").append(
					`<option value="${item.Department}" ${selected}>${item.Department}</option>`
				);
			});
		},
	});

// $("#SaveQuickAdmissionBtn").on("click", function () {

//     let Admission_No = $("#Admission_No").val();
//     let Student_Name = $("#FirstName").val();
//     let Mobile_No = $("#Student_Mobile").val();
//     let Alt_Mobile = $("#Father_Mobile").val();
//     let Department = $("#Department").val();
//     let Course_Type = $("#Course_Type").val();
//     let Course = $("#Course").val();
//     let Semester = $("#Semester").val();
//     let Section = $("#Section").val();
//     let Batch = $("#Batch").val();
//     let DOB = $("#DOB").val();
//     let Initial = $("#Initial").val();

//     // ✅ FIXED
//     let Admission_Fees_Type = $("#Admission_Fees_Type").val();

//     // alert(Semester);

//     $.ajax({
//         url: baseurl + "Master/Save_Ouick_Admission",
//         type: "POST",
//         data: {
//             Admission_No,
//             Student_Name,
//             Mobile_No,
//             Alt_Mobile,
//             Department,
//             Course_Type,
//             Course,
//             Section,
//             Semester,
//             Batch,
//             DOB,
//             Initial,
//             Admission_Fees_Type
//         },
//         success: function (response) {

//             var ResponseData = JSON.parse(response);
//             var AdmissionStatus = ResponseData.status;

//             if (AdmissionStatus === true) {
//                 swal({
//                     type: "success",
//                     title: "Success",
//                     text: "Admission Details Saved Successfully!",
//                 }).then(() => {
//                     location.reload();
//                 });
//             } 
//             else if (AdmissionStatus === "fees_not_found") {
//                 swal({
//                     type: "warning",
//                     title: "Fees Missing",
//                     text: "Admission Fees not created!",
//                 });
//             } 
//             else if (AdmissionStatus === "fees_zero") {
//                 swal({
//                     type: "warning",
//                     title: "Fees Not Assigned",
//                     text: "Admission Fees is zero!",
//                 });
//             } 
//             else if (AdmissionStatus === "student_exists") {
//                 swal({
//                     type: "warning",
//                     title: "Duplicate Entry",
//                     text: "Student already exists!",
//                 });
//             } 
//             else {
//                 swal({
//                     type: "error",
//                     title: "Failed",
//                     text: "Admission Save Failed!",
//                 });
//             }
//         }
//     });
// }); 


$("#SaveQuickAdmissionBtn").on("click", function () {

    let emptyFields = [];

    let Admission_No  = $("#Admission_No").val();
    let Student_Name  = $("#FirstName").val();
    let Mobile_No     = $("#Student_Mobile").val();
    let Alt_Mobile    = $("#Father_Mobile").val();
    let Department    = $("#Department").val();
    let Course_Type   = $("#Course_Type").val();
    let Course        = $("#Course").val();
    let Semester      = $("#Semester").val();
    let Section       = $("#Section").val();
    let Batch         = $("#Batch").val();
    let DOB           = $("#DOB").val();
    let Initial       = $("#Initial").val();
    let Admission_Fees_Type = $("#Admission_Fees_Type").val();
let Application_No = $("#Application_No").val();
let Mode = $("#Mode").val();
    // ✅ REQUIRED FIELD CHECKS

    if (!Student_Name) emptyFields.push("Student Name");
    if (!Initial)      emptyFields.push("Initial");
    if (!Mobile_No)    emptyFields.push("Mobile Number");
    if (!Department)   emptyFields.push("Department");
    if (!Course_Type)  emptyFields.push("Course Type");
    if (!Course)       emptyFields.push("Course");
    if (!Semester)     emptyFields.push("Semester");
    if (!Section)      emptyFields.push("Section");
    if (!Batch)        emptyFields.push("Batch");
    if (!DOB)          emptyFields.push("Date of Birth");
if (!Application_No)          emptyFields.push("Application No");
    // ✅ SHOW TOAST IF MISSING

    if (emptyFields.length > 0) {
        showToastList(emptyFields);
        return;
    }

    // ✅ AJAX ONLY IF VALID

    $.ajax({
        url: baseurl + "Master/Save_Ouick_Admission",
        type: "POST",
        data: {
            Admission_No,
            Student_Name,
            Mobile_No,
            Alt_Mobile,
            Department,
            Course_Type,
            Course,
            Section,
            Semester,
            Batch,
            DOB,
            Initial,
            Admission_Fees_Type,
Application_No,
Mode
        },

        success: function (response) {

            var ResponseData = JSON.parse(response);
            var AdmissionStatus = ResponseData.status;

            if (AdmissionStatus === true) {

                swal({
                    type: "success",
                    title: "Success",
                    text: "Admission Details Saved Successfully!",
                }).then(() => {
                    location.reload();
                });

            } 
            else if (AdmissionStatus === "fees_not_found") {

                swal({
                    type: "warning",
                    title: "Fees Missing",
                    text: "Admission Fees not created!",
                });

            } 
            else if (AdmissionStatus === "fees_zero") {

                swal({
                    type: "warning",
                    title: "Fees Not Assigned",
                    text: "Admission Fees is zero!",
                });

            } 
            else if (AdmissionStatus === "student_exists") {

                swal({
                    type: "warning",
                    title: "Duplicate Entry",
                    text: "Student already exists!",
                });

            } 
            else {

                swal({
                    type: "error",
                    title: "Failed",
                    text: "Admission Save Failed!",
                });
            }
        }
    });
});
$("#Print_Tc_Btn").on("click", function () {
		if (
			!$("#Course_Type").val() ||
			!$("#Department").val() ||
			!$("#Batch").val() ||
			!$("#Course").val() ||
			!$("#Section").val() ||
			!$("#Date_Of_Leaving").val() ||
			!$("#Date").val()
		) {
			swal("Info", "Please fill all fields", "info");
			return;
		}

		$("#TcPrintModal").modal("show");
	});

	function printTC(type) {
		let form = $("<form>", {
			method: "POST",
			action: baseurl + "Master/TC_Print",
			target: "_blank",
		});

		let data = {
			Course_Type: $("#Course_Type").val(),
			Department: $("#Department").val(),
			Batch: $("#Batch").val(),
			Course: $("#Course").val(),
			Section: $("#Section").val(),
			Date_Of_Leaving: $("#Date_Of_Leaving").val(),
			Print_Date: $("#Date").val(),
			Print_Type: type,
		};

		$.each(data, function (k, v) {
			form.append(`<input type="hidden" name="${k}" value="${v}">`);
		});

		$("body").append(form);
		form.submit();
		form.remove();
	}

	$("#Print_TC_Copy").click(function () {
		$("#TcPrintModal").modal("hide");
		printTC("COPY");
	});

	$("#Print_TC_Original").click(function () {
		$("#TcPrintModal").modal("hide");
		printTC("ORIGINAL");
	});


$(document).ready(function () {
	
		loadFeesType();
		$("#Save_Fees_Type").click(function () {
			let Fees_Type = $("#Fees_Type").val().trim();

			if (Fees_Type === "") {
				swal({
					title: "Warning",
					icon: "Warning",
					text: "Enter Fees Type",
				});
				return;
			}

			$.ajax({
				url: baseurl + "Master/saveFeesType",
				type: "POST",
				data: { Fees_Type: Fees_Type },
			})
				.done(function (res) {
					let response = JSON.parse(res);

					swal({
						title: "Saved Successfully!",
						icon: "Success",
						text: response.Message,
						timer: 2000,
						showConfirmButton: false,
					});

					$("#Fees_Type").val("");
					loadFeesType();
				})
				.fail(function () {
					swal({
						title: "Error",
						icon: "error",
						text: "Error while saving",
					});
				});
		});
		function loadFeesType() {
			if ($.fn.DataTable.isDataTable("#Fees_Type_Table")) {
				$("#Fees_Type_Table").DataTable().destroy();
			}

			$.ajax({
				url: baseurl + "Master/getFeesType",
				type: "GET",
			})
				.done(function (res) {
					let data = JSON.parse(res);
					let html = "";
					let sno = 1;

					data.forEach(function (row) {
						html += `
                    <tr>
                        <td>${sno++}</td>
                        <td>${row.Fees_Type}</td>
                        <td>${row.CreatedTime}</td>
                        <td class="text-center">
                            <i class="fa fa-trash text-danger deleteBtn"
                               style="cursor:pointer; font-size:18px;"
                               data-id="${row.Fees_ID}"
                               title="Delete"></i>
                        </td>
                    </tr>
                `;
					});

					$("#Fees_Type_Table tbody").html(html);

					$("#Fees_Type_Table").DataTable({
						pageLength: 10,
						responsive: true,
						searching: true,
						ordering: true,
						order: [[0, "asc"]],
						destroy: true,
						autoWidth: false,
					});
				})
				.fail(function () {
					swal({
						icon: "error",
						title: "Error",
						text: "Error loading data",
					});
				});
		}
		$(document).on("click", ".deleteBtn", function () {
			let id = $(this).data("id");

			swal({
				title: "Are you sure?",
				text: "Do you want to delete this Fees Type?",
				icon: "warning",
				buttons: ["Cancel", "Yes, delete it!"],
				dangerMode: true,
			}).then(function (willDelete) {
				if (willDelete) {
					$.ajax({
						url: baseurl + "Master/deleteFeesType",
						type: "POST",
						data: { id: id },
						success: function (res) {
							let response = JSON.parse(res);
							loadFeesType();
						},
						error: function () {
							swal({
								title: "Error",
								text: "Error while deleting",
								icon: "error",
							});
						},
					});
				}
			});
		});
	});




});
