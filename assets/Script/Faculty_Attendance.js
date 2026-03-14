$(document).ready(function () {



	var Today = new Date();
	var Day = ("0" + Today.getDate()).slice(-2);
	var Month = ("0" + (Today.getMonth() + 1)).slice(-2);
	var Year = Today.getFullYear();
	var CurrentDate = Year + "-" + Month + "-" + Day;

	$("#Attendance_Date").val(CurrentDate);
	$("#Attendance_Month").val(CurrentDate);


	$("#Attendance_Date").on("change", function () {
		var Date = $("#Attendance_Date").val();

		$.ajax({
			type: "POST",
			url: baseurl + "Faculty_Attendance/Create_Month_Attendance",
			data: {
				Date: Date,
			},
			success: function (response) {
				// const responseData = JSON.parse(response);
				// const Faculty_List = responseData.Faculty_List;
			},
		});
	});

	$("#Faculty_Attendance_View_Btn").on("click", function () {
		let date = $("#Attendance_Date").val();

		$.ajax({
			type: "POST",
			url: baseurl + "Faculty_Attendance/Faculty_List",
			data: { Date: date },
			dataType: "json",

			success: function (res) {
				if (!res.status) {
					alert(res.message);
					return;
				}

				const data = res.data;
				$("#Attendance_Entry").empty();
				$("#head tr").empty();

				let daysInMonth = new Date(
					new Date(date).getFullYear(),
					new Date(date).getMonth() + 1,
					0
				).getDate();

				let header = `
                <th>S.No</th>
                <th>Faculty ID</th>
                <th>Department</th>
                <th>Faculty Name</th>
            `;

				for (let d = 1; d <= daysInMonth; d++) {
					header += `<th>DAY-${d}</th>`;
				}

				$("#head tr").html(header);

				let sno = 1;
				let today = new Date(date).getDate();

				data.forEach((staff) => {
					let row = `
                    <tr>
                        <td>${sno++}</td>
                        <td>${staff.Faculty_ID}</td>
                        <td>${staff.Department}</td>
                        <td>${staff.Faculty_Name}</td>
                `;

					for (let d = 1; d <= daysInMonth; d++) {
						let key = `DAY_${d}`;
						let val = staff[key];

						// Normalize DB junk values
						if (val === "-0" || val === null) val = "";

						if (d === today) {
							row += `
                           <td>
    <select class="attendance-dropdown form-control"
            data-Faculty-id="${staff.Faculty_ID}"
            data-date="${d}">
        <option value="P" ${val === "P" ? "selected" : ""}>P</option>
        <option value="A" ${val === "A" ? "selected" : ""}>AB</option>
        <option value="L" ${val === "L" ? "selected" : ""}>L</option>
        <option value="W" ${val === "W" ? "selected" : ""}>W</option>
    </select>
</td>`;
						} else {
							let color =
								{
									P: "green",
									A: "red",
									L: "orange",
									W: "blue",
								}[val] || "";

							row += `<td><span style="color:${color}">${val}</span></td>`;
						}
					}

					row += "</tr>";
					$("#Attendance_Entry").append(row);
				});
			},

			error: function () {
				alert("Server error while loading attendance");
			},
		});
	});

	$(document).on("change", ".attendance-dropdown", function () {
		let v = $(this).val();
		let color =
			{
				P: "green",
				A: "red",
				L: "orange",
				W: "blue",
			}[v] || "#000";

		$(this).css("color", color);
	});

	$("#update_attendance").on("click", function () {
		const attendanceLog = [];
		const fullDate = $("#Attendance_Date").val();

		$(".attendance-dropdown").each(function () {
			attendanceLog.push({
				faculty_id: $(this).data("faculty-id"),
				day_column: $(this).data("date"),
				attendance: $(this).val(),
				full_date: fullDate,
			});
		});

		if (!attendanceLog.length) {
			Swal.fire("Warning", "No attendance data found", "warning");
			return;
		}

		$.ajax({
			type: "POST",
			url: baseurl + "Faculty_Attendance/Update",
			contentType: "application/json",
			dataType: "json", // ✅ REQUIRED
			data: JSON.stringify(attendanceLog),

			success: function (response) {
				// ✅ NO JSON.parse needed
				if (response.status == 1) {
					swal({
						title: "Success!",
						text: "Attendance updated successfully.",
						type: "success",
						button: "OK",
					});
				} else {
					swal({
						title: "Error!",
						text: response.message,
						type: "error",
						confirmButtonText: "OK",
					});
				}
			},

			error: function () {
				swal({
					title: "Server Error",
					text: "Unable to update attendance. Please try again.",
					type: "error",
					confirmButtonText: "OK",
				});
			},
		});
	});




	let Page_Name = $("#Page_Name").val();

	if (Page_Name == "Fees_Create_Page") {

		$(document).ready(function () {


			let today = new Date().toISOString().split('T')[0];
			$("#Attendance_Date").val(today);

			loadFacultyAttendance();
		});

		let attendanceInterval = null;

		$("#Faculty_Attendance_View_Btn").on("click", function (e) {

			e.preventDefault();

			let selectedDate = $("#Attendance_Date").val();

			if (!selectedDate) {
				alert("Please select date");
				return;
			}


			loadFacultyAttendance();
		});

		function loadFacultyAttendance() {

			let Attendance_Date = $("#Attendance_Date").val();

			if (!Attendance_Date) {
				alert("Please select date");
				return;
			}

			$.ajax({
				url: baseurl + "Faculty_Attendance/Get_Staff_Attendance_List",
				type: "POST",
				dataType: "json",
				data: {
					Attendance_Date: Attendance_Date
				},
				success: function (res) {

					let tbody = $("#Staff_Attendance_Table tbody");
					tbody.empty();


					if (!res.status && res.type === "holiday") {

						$("#Staff_Attendance_Table").hide();
						$("#Holiday_Message")
							.html("Today is Holiday")
							.show();


						if (attendanceInterval) {
							clearInterval(attendanceInterval);
							attendanceInterval = null;
						}

						return;
					}

					$("#Holiday_Message").hide();
					$("#Staff_Attendance_Table").show();

					if (!res.status) return;

					let currentDept = "";
					let currentType = "";
					let sno = 1;

					res.data.forEach(function (row) {

						let title = row.Title ? row.Title.trim() + " " : "";
						let firstName = row.Faculty_Name ? row.Faculty_Name.trim() : "";
						let initial = row.Initial ? " " + row.Initial.trim() : "";
						let fullName = title + firstName + initial;

						if (currentDept !== row.Department) {
							tbody.append(`
                        <tr class="dept-row">
                            <td colspan="10">${row.Department.toUpperCase()}</td>
                        </tr>
                    `);
							currentDept = row.Department;
							currentType = "";
						}

						if (currentType !== row.CatName) {
							tbody.append(`
                        <tr class="desig-row">
                            <td colspan="10">${row.CatName}</td>
                        </tr>
                    `);
							currentType = row.CatName;
						}

						tbody.append(`
                    <tr data-id="${row.Faculty_ID}">
                        <td>${sno++}</td>
                        <td>${row.Faculty_ID}</td>
                        <td>${fullName}</td>

                        <td>
                            <input type="time"
                                class="form-control in_time"
                                step="60"
                                value="${row.In_Time}">
                        </td>

                        <td>
                            <input type="time"
                                class="form-control out_time"
                                step="60"
                                value="${row.Out_Time}">
                        </td>

                        <td class="total_hours">
                            ${row.Total_Hours ? row.Total_Hours : '00:00:00'}
                        </td>

                        <td>${Attendance_Date}</td>

                        <td>
                            <select class="form-control attendance-dropdown">
                                <option value="HD" ${row.Status == 'HD' ? 'selected' : ''}>HD</option>
                                <option value="LA" ${row.Status == 'LA' ? 'selected' : ''}>LA</option>
                                <option value="CL" ${row.Status == 'CL' ? 'selected' : ''}>CL</option>
                                <option value="ML" ${row.Status == 'ML' ? 'selected' : ''}>ML</option>
                                <option value="OD" ${row.Status == 'OD' ? 'selected' : ''}>OD</option>
                                <option value="OOD" ${row.Status == 'OOD' ? 'selected' : ''}>OOD</option>
                                <option value="AB" ${row.Status == 'AB' ? 'selected' : ''}>AB</option>
                                <option value="POD" ${row.Status == 'POD' ? 'selected' : ''}>POD</option>
                                <option value="PR" ${row.Status == 'PR' ? 'selected' : ''}>PR</option>
                                <option value="PE" ${row.Status == 'PE' ? 'selected' : ''}>PE</option>
                                <option value="H-D" ${row.Status == 'H-D' ? 'selected' : ''}>H-D</option>
                            </select>
                        </td>

                        <td>${row.Day_Count}</td>

                        <td>
                            <input type="text"
                                class="form-control remark"
                                value="${row.Remark ? row.Remark : ''}">
                        </td>
                    </tr>
                `);

					});

				}
			});
		}


		let updateTimeout = null;

		$(document).on("change", ".in_time, .out_time, .attendance-dropdown, .remark", function () {

			let row = $(this).closest("tr");

			let facultyId = row.data("id");
			let inTime = row.find(".in_time").val();
			let outTime = row.find(".out_time").val();
			let status = row.find(".attendance-dropdown").val();
			let remark = row.find(".remark").val();
			let date = $("#Attendance_Date").val();

			if (!date) return;


			let total = calculateHours(inTime, outTime);
			row.find(".total_hours").text(total);


			clearTimeout(updateTimeout);

			updateTimeout = setTimeout(function () {

				$.ajax({
					url: baseurl + "Faculty_Attendance/Update_Working_Hours",
					type: "POST",
					dataType: "json",
					data: {
						Faculty_ID: facultyId,
						In_Time: inTime,
						Out_Time: outTime,
						Total_Hours: total,
						Status: status,
						Remark: remark,
						Date: date
					},
					success: function (res) {

						if (!res.status) {
							console.log("Update failed");
						} else {
							console.log("Updated successfully");
						}

					},
					error: function () {
						console.log("Server error");
					}
				});

			}, 300);

		});


		function calculateHours(inTime, outTime) {

			if (!inTime || !outTime) return "00:00:00";

			let start = new Date("01/01/2000 " + inTime);
			let end = new Date("01/01/2000 " + outTime);

			let diff = (end - start) / 1000;

			if (diff < 0) return "00:00:00";

			let hrs = Math.floor(diff / 3600);
			let mins = Math.floor((diff % 3600) / 60);

			return (
				("0" + hrs).slice(-2) + ":" +
				("0" + mins).slice(-2) + ":00"
			);
		}

	} else if (Page_Name == "Faculty_Details_Page") {

		$("#Attendance_Month").on("change", function () {

			let month = $(this).val();

			$.ajax({
				type: "POST",
				url: baseurl + "Faculty_Attendance/Get_Staff_Attendance_Month_List",
				data: { Attendance_Month: month },
				dataType: "json",

				success: function (res) {

					let tbody = $("#Staff_Attendance_tbody");
					tbody.empty();

					if (!res.status) {

						tbody.append(`
                    <tr>
                        <td colspan="10" class="text-center text-danger">
                            ${res.message}
                        </td>
                    </tr>
                    `);

						return;
					}

					$.each(res.data, function (i, row) {

						let statusClass = (row.Status === 'PR')
							? 'badge-success'
							: 'badge-danger';

						let tr = `
    <tr>
        <td>${i + 1}</td>

        <td>
            <span class="badge badge-primary">
                ${row.Faculty_ID}
            </span>
        </td>

        <td>${row.Title} ${row.Faculty_Name}</td>

        <td>${row.Department}</td>

        <td>${(row.In_Time ?? '-')} - ${(row.Out_Time ?? '-')}</td>

        <td>${row.Total_Hours ?? '-'}</td>

        <td>${row.Date}</td>

        <td>
            <span class="badge ${statusClass}">
                ${row.Status}
            </span>
        </td>

        <td>${row.Remark ?? '-'}</td>

        <td>${row.Day_Count ?? '0'}</td>
    </tr>
    `;

						tbody.append(tr);

					});

				},

				error: function () {

					$("#Staff_Attendance_tbody").html(`
                <tr>
                    <td colspan="10" class="text-center text-danger">
                        Server Error
                    </td>
                </tr>
                `);

				}

			});

		});
	} else if (Page_Name == "Faculty_Month_Attendance_Report_Page") {


		$("#Attendance_Month").on("change", function () {

			let month = $(this).val();

			$.ajax({
				type: "POST",
				url: baseurl + "Faculty_Attendance/Faculty_Monthly_Attendance_Report",
				data: { Attendance_Month: month },
				dataType: "json",

				success: function (res) {

					let tbody = $("#Faculty_Attendance_tbody");
					tbody.empty();

					if (!res.status) {

						tbody.append(`
				<tr>
					<td colspan="50" class="text-center text-danger">
						${res.message}
					</td>
				</tr>
				`);

						return;
					}

					$.each(res.data, function (i, row) {

						let days = "";

						for (let d = 1; d <= 31; d++) {

							let key = "D" + d;
							let val = row[key] ?? "";

							let badge = "";

							if (val === "P")
								badge = `<span class="badge badge-success">P</span>`;

							else if (val === "A")
								badge = `<span class="badge badge-danger">A</span>`;

							else if (val === "LA")
								badge = `<span class="badge badge-warning">LA</span>`;

							else if (val === "OD")
								badge = `<span class="badge badge-info">OD</span>`;

							else if (val === "W")
								badge = `<span class="badge badge-secondary">W</span>`;

							else if (val === "H")
								badge = `<span class="badge badge-primary">H</span>`;

							days += `<td class="text-center">${badge}</td>`;
						}

						let tr = `
				<tr>

					<td>${i + 1}</td>

					<td>
						<span class="badge badge-primary">
							${row.Faculty_ID}
						</span>
					</td>

					<td>${row.Faculty_Name}</td>

					<td>${row.Department}</td>

					<td>${row.CatName}</td>

					<td>${row.Total_Absent ?? 0}</td>


					<td>${row.Total_Present ?? 0}</td>

					<td>${row.Goverment_Leaves ?? 0}</td>

					<td>${row.Management_Leaves ?? 0}</td>

					<td>${row.OD ?? 0}</td>

					<td>${row.OOD ?? 0}</td>

					<td>${row.POD ?? 0}</td>

					<td>${row.PE ?? 0}</td>

					<td>${row.PR ?? 0}</td>

					<td>
						<span class="badge badge-success">
							${row.Total_Present ?? 0}
						</span>
					</td>

					${days}

				</tr>
				`;

						tbody.append(tr);

					});

				},

				error: function () {

					$("#Faculty_Attendance_tbody").html(`
			<tr>
				<td colspan="50" class="text-center text-danger">
					Server Error
				</td>
			</tr>
			`);

				}

			});

		});


		$(document).ready(function () {

			let today = new Date();
			let year = today.getFullYear();
			let month = ("0" + (today.getMonth() + 1)).slice(-2);

			let currentMonth = year + "-" + month;

			$("#Attendance_Month").val(currentMonth).trigger("change");

		});


		$("#Student_Monthly_Attendance_downloadExcel").on("click", function () {
			let Department = $("#Department").val();
			let Course_Type = $("#Course_Type").val();
			let Batch = $("#Batch").val();
			let Course = $("#Course").val();
			let Section = $("#Section").val();
			let Month = $("#Attendance_Month").val();

			if (!Department || !Course_Type || !Batch || !Course || !Section || !Month) {
				Swal.fire({
					icon: "warning",
					title: "Required",
					text: "Please select all required fields",
				});
				return;
			}

			let url =
				baseurl +
				"Reports/Student_Monthly_Attendance_Report_Excel" +
				"?Department=" + encodeURIComponent(Department) +
				"&Course_Type=" + encodeURIComponent(Course_Type) +
				"&Batch=" + encodeURIComponent(Batch) +
				"&Course=" + encodeURIComponent(Course) +
				"&Section=" + encodeURIComponent(Section) +
				"&Month=" + encodeURIComponent(Month);


			window.location.href = url;
		});
	}


});
