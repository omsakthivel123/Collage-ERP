$(document).ready(function () {
	let isEditLoad = true;
	let SelectedDepartment = $("#SelectedDepartment").val();
	let SelectedCourseType = $("#SelectedCourseType").val();
	let SelectedCourse = $("#SelectedCourse").val();
	let SelectedSemester = $("#SelectedSemester").val();
	let SelectedSection = $("#SelectedSection").val();
	let SelectedBatch = $("#SelectedBatch").val();
	let SelectedQuota = $("#SelectedQuota").val();
	let SelectedMedium = $("#SelectedMedium").val();
	let SelectReligion = $("#SelectedReligion").val();
	let SelectCommunity = $("#SelectedCommunity").val();
	let SelectedBloodGroup = $("#SelectedBloodGroup").val();


	$("#Course_Types").on("change", function () {
		SelectedCourseType = $(this).val();

		$("#Departments").empty();
		$("#Courses").empty();

		if (!SelectedCourseType) return;

		$.ajax({
			url: baseurl + "Master/Department",
			type: "POST",
			dataType: "json",
			success: function (res) {
				let departments = res.Department_Detail || [];
				$("#Departments").empty();
				departments.forEach((item) => {
					$("#Departments").append(new Option(item.Department, item.Department));
				});
				if (SelectedDepartment) {
					$("#Departments")
						.val(String(SelectedDepartment).trim())
						.trigger("change");
				}
			},
			error: function (xhr, status, error) {
				console.error("Error loading departments:", error);
			},
		});

	});

	$.ajax({
		url: baseurl + "Master/Course_Type",
		type: "POST",
		data: { Department: SelectedDepartment },
		success: function (response) {
			let courseTypes = JSON.parse(response).Course_Type_Detail || [];
			$("#Course_Types").empty();
			courseTypes.forEach((item) => {
				$("#Course_Types").append(
					new Option(item.Course_Type, item.Course_Type)
				);
			});
			if (SelectedCourseType) {
				$("#Course_Types")
					.val(String(SelectedCourseType).trim())
					.trigger("change");
			}
		},
		error: function (xhr, status, error) {
			console.error("Error loading course types:", error);
		},
	});


	$("#Departments").on("change", function () {
		SelectedDepartment = $(this).val();

		$("#Courses").empty();

		if (!SelectedDepartment || !SelectedCourseType) return;

		if (!isEditLoad) {
			SelectedCourse = "";
		}


		$.ajax({
			url: baseurl + "Master/Course",
			type: "POST",
			data: {
				Course_Type: SelectedCourseType,
				Department: SelectedDepartment,
			},
			success: function (response) {
				const courses = JSON.parse(response).Course_Detail || [];
				$("#Courses").empty();
				if (courses.length > 0) {
					courses.forEach((item) => {
						$("#Courses").append(new Option(item.Course_Code, item.Course_Code));
					});
					if (isEditLoad && SelectedCourse) {
						$("#Courses option").each(function () {
							if ($(this).val().trim() === SelectedCourse.trim()) {
								$(this).prop("selected", true);
							}
						});
					}

					$("#Courses").trigger("change");


					isEditLoad = false;

				} else {
					$("#Courses").append(new Option("No Courses Available", ""));
				}
			},
			error: function (xhr, status, error) {
				console.error("Error loading courses:", error);
			},
		});

	});


	$("#Course_Types").on("change", function () {
		SelectedCourseType = $(this).val();

		$("#Semester").empty();

		if (!SelectedCourseType) return;

		$.ajax({
			url: baseurl + "Master/Semester",
			type: "POST",
			data: { Course_Type: SelectedCourseType },
			success: function (response) {
				const semesters = JSON.parse(response).Semester_Details || [];
				$("#Semester").empty();
				semesters.forEach((item) => {
					$("#Semester").append(new Option(item.Semester, item.Semester));
				});
				if (SelectedSemester) {
					$("#Semester").val(SelectedSemester.trim()).trigger("change");
				}
			},
			error: function (xhr, status, error) {
				console.error("Error loading semesters:", error);
			},
		});
	});




	$.ajax({
		url: baseurl + "Master/Section",
		type: "POST",
		data: {
			Course: SelectedCourse,
			Semester: SelectedSemester,
		},
		success: function (response) {
			const sections = JSON.parse(response).Section_Details || [];
			const selectedSection = $("#SelectedSection").val();

			$("#Section").empty();

			sections.forEach((item) => {
				let option = new Option(
					item.Section,
					item.Section,
					false,
					item.Section.trim() === selectedSection.trim()
				);
				$("#Section").append(option);
			});

			$("#Section").trigger("change");
		},
		error: function (xhr, status, error) {
			console.error("Error loading sections:", error);
		},
	});


	$("#Course_Types").on("change", function () {

		SelectedCourseType = $(this).val();


		SelectedBatch = "";

		$("#Batch").empty();

		if (!SelectedCourseType) return;

		$.ajax({
			url: baseurl + "Master/Batch",
			type: "POST",
			data: {
				Course_Type: SelectedCourseType,
			},
			success: function (response) {
				const batches = JSON.parse(response).Batch_Details || [];
				$("#Batch").empty();

				batches.forEach((item) => {
					$("#Batch").append(new Option(item.Batch, item.Batch));
				});

				if (SelectedBatch) {
					$("#Batch").val(SelectedBatch.trim());
				}
			},
			error: function (xhr, status, error) {
				console.error("Error loading batches:", error);
			},
		});

	});


	$.ajax({
	// 	url: baseurl + "Master/Quota",
	// 	type: "POST",
	// 	success: function (response) {

	// 		const quotas = JSON.parse(response).Quota_Details || [];

	// 		$("#Quota").empty();
	// 		$("#Quota").append(new Option("Select Quota", ""));

	// 		quotas.forEach((item) => {

	// 			const option = new Option(item.Quota, item.Quota);

	// 			if (
	// 				SelectedQuota &&
	// 				item.Quota.trim().toLowerCase() === SelectedQuota.trim().toLowerCase()
	// 			) {
	// 				option.selected = true;
	// 			}

	// 			$("#Quota").append(option);
	// 		});
	// 	},
	// 	error: function (xhr, status, error) {
	// 		console.error("Error loading Quota:", error);
	// 	},
	// });


	$.ajax({
		url: baseurl + "Master/Medium",
		type: "POST",
		data: {
			Medium: SelectedMedium,
		},
		success: function (response) {
			const medium = JSON.parse(response).Medium_Details || [];

			$("#Medium").empty();

			const uniqueMediums = [
				...new Set(
					medium
						.map((item) => item.Medium)
						.filter(
							(value) =>
								value !== null && value !== undefined && value.trim() !== ""
						)
				),
			];

			uniqueMediums.forEach((medium) => {
				$("#Medium").append(new Option(medium, medium));
			});

			if (SelectedMedium) {
				$("#Medium").val(SelectedMedium.trim());
			}
		},
		error: function (xhr, status, error) {
			console.error("Error loading Medium:", error);
		},
	});



	$.ajax({
		url: baseurl + "Master/Religion",
		type: "POST",
		data: {
			Religion: SelectReligion,
		},
		success: function (response) {
			const religions = JSON.parse(response).Religion_Details || [];
			$("#Religion").empty();
			religions.forEach((item) => {
				$("#Religion").append(new Option(item.Religion, item.Religion));
			});
			if (SelectReligion) {
				$("#Religion").val(SelectReligion.trim()).trigger("change");
			}
		},
		error: function (xhr, status, error) {
			console.error("Error loading Religion:", error);
		},

	});


	$.ajax({
		url: baseurl + "Master/Community",
		type: "POST",
		data: {
			Religion: SelectCommunity,
		},
		success: function (response) {
			const community = JSON.parse(response).Community_Details || [];
			$("#Community").empty();
			community.forEach((item) => {
				$("#Community").append(new Option(item.Community, item.Community));
			});
			if (SelectCommunity) {
				$("#Community").val(SelectCommunity.trim()).trigger("change");
			}
		},
		error: function (xhr, status, error) {
			console.error("Error loading Religion:", error);
		},

	});




	// $.ajax({
	// 	url: baseurl + "Master/BloodGroup",
	// 	type: "POST",
	// 	data: {
	// 		BloodGroup: SelectedBloodGroup,
	// 	},
	// 	success: function (response) {

	// 		const bloodgroup = JSON.parse(response).BloodGroup_Details || [];
	// 		$("#Blood_Group").empty();

	// 		bloodgroup.forEach((item) => {
	// 			$("#Blood_Group").append(
	// 				new Option(item.Blood_Group, item.Blood_Group)
	// 			);
	// 		});


	// 		if (SelectedBloodGroup) {
	// 			$("#Blood_Group")
	// 				.val(String(SelectedBloodGroup).trim())
	// 				.trigger("change");
	// 		}
	// 	},
	// 	error: function (xhr, status, error) {
	// 		console.error("Error loading Blood Group:", error);
	// 	},
	// });


});
