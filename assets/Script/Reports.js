$(document).ready(function () {
	let table = null;

	$.ajax({
		url: baseurl + "Fees/Fees_Type_Details",
		type: "POST",
		success: function (response) {
			var ResponseData = JSON.parse(response);

			var Fees_Type_Detail = ResponseData.Fees_Type_Details;

			$("#Fees_Type").html(`<option value="">Select Type</option>`);

			Fees_Type_Detail.forEach(function (item) {
				$("#Fees_Type").append(
					`<option value="${item.Fees_Type}">${item.Fees_Type}</option>`,
				);
			});
		},
	});


			$("#View_Fess_Dates").on("click", function () {

			let Fees_Type = $("#Fees_Type").val();
			let From_Date = $("#From_Date").val();
			let To_Date = $("#To_Date").val();

			if (!Fees_Type || !From_Date || !To_Date) {
				alert("Please select all fields");
				return;
			}

			$("#View_Fess_Dates").prop("disabled", true);

			$.ajax({
				url: baseurl + "Reports/Fees_Date_Wies",
				type: "POST",
				dataType: "json",
				data: {
					Fees_Type: Fees_Type,
					From_Date: From_Date,
					To_Date: To_Date
				},
				success: function (res) {


					$("#View_Fess_Dates").prop("disabled", false);

					if (!res || res.status !== true || res.data.length === 0) {
						swal("No Data Found", "There are no records for the selected filters.", "warning");
						$("#Student_List_Table tbody").empty();
						$("#Student_List_Table tfoot").hide();
						$("#downloadExcel").prop("disabled", true);
						return;
					}

					$("#Student_List_Table tfoot").show();

					$("#downloadExcel").prop("disabled", false);

					if ($.fn.DataTable.isDataTable("#Student_List_Table")) {
						$("#Student_List_Table").DataTable().clear().destroy();
					}

					let tbody = $("#Student_List_Table tbody");
					tbody.empty();

					let OnlineTotal = 0;
					let OfflineTotal = 0;
					let GrandTotal = 0;

					$.each(res.data, function (i, r) {

						let mode = (r.Payment_Mode || "").trim().toLowerCase();
						let Paid = parseFloat(r.Paid_Amount || 0);

						// let OnlineMode = "";
						// let OfflineMode = "";
						let OnlineAmount = 0;
						let OfflineAmount = 0;


						if (["online", "upi", "bank"].includes(mode)) {
							OnlineAmount = Paid;
							OnlineTotal += Paid;
						} else if (mode === "cash") {
							OfflineAmount = Paid;
							OfflineTotal += Paid;
						}

						GrandTotal += Paid;

						let statusBadge = "";

						if ((r.IsActive || "").toLowerCase() === "yes") {
							statusBadge = `<span class="status-pill active-pill">
							<i class="fa fa-check-circle"></i> Active
					</span>`;
						} else {
							statusBadge = `<span class="status-pill inactive-pill">
							<i class="fa fa-times-circle"></i> Inactive
					</span>`;
						}

						tbody.append(`
						<tr>
							<td>${i + 1}</td>
							<td>${r.Student_ID ?? ""}</td>
							<td>${r.Roll_No ?? ""}</td>
							<td>${r.Student_Name ?? ""}</td>
							<td>${r.Department ?? ""}</td>
							<td>${r.Course ?? ""}</td>
							<td>${r.Semester ?? ""}</td>
							<td>${r.Payment_Mode ?? ""}</td>
							<td>${r.Payment_Date ?? ""}</td>
							<td class="text-right">
								${OnlineAmount.toLocaleString('en-IN', { minimumFractionDigits: 2 })}
							</td>
							<td class="text-right">
								${OfflineAmount.toLocaleString('en-IN', { minimumFractionDigits: 2 })}
							</td>
							<td class="text-center">
					${statusBadge}
				</td>
							<td class="text-center">
								<button class="btn btn-success btn-sm print-btn"
									data-id="${r.Transaction_No ?? ""}">
									<i class="fa fa-print"></i>
								</button>
							</td>
						</tr>
					`);

					});

					$("#Online_Total").text(
						OnlineTotal.toLocaleString('en-IN', { minimumFractionDigits: 2 })
					);

					$("#Offline_Total").text(
						OfflineTotal.toLocaleString('en-IN', { minimumFractionDigits: 2 })
					);

					$("#Grand_Total").text(
						GrandTotal.toLocaleString('en-IN', { minimumFractionDigits: 2 })
					);

					$("#Student_List_Table").DataTable({
						scrollX: true,
						responsive : true,
						paging: false,
						destroy: true,
						dom: 'Bft',
						buttons: [
							{
								extend: "excelHtml5",
								title: `Fees_Report_${From_Date}_to_${To_Date}`
							}
						]
					});

				},
				error: function () {
					$("#View_Fess_Dates").prop("disabled", false);
					alert("Server error. Please try again.");
				}
			});

		});


	$(document).on("click", ".print-btn", function () {

		let transactionId = $(this).data("id");

		if (!transactionId) {
			alert("Invalid Transaction");
			return;
		}


		$("body").append('<div id="printOverlay"></div>');

		$("#printFrame").remove();

		let iframe = $("<iframe>", {
			id: "printFrame",
			src: baseurl + "Reports/Print_Pdf/" + transactionId,
			style: "display:none;"
		});

		$("body").append(iframe);

	});


	$("#downloadExcel").on("click", function () {
		let Fees_Type = $("#Fees_Type").val();
		let From_Date = $("#From_Date").val();
		let To_Date = $("#To_Date").val();

		if (!Fees_Type || !From_Date || !To_Date) {
			alert("Please select all filters");
			return;
		}

		let url =
			baseurl +
			"Reports/Fees_Date_Wies_Excel" +
			"?Fees_Type=" +
			encodeURIComponent(Fees_Type) +
			"&From_Date=" +
			encodeURIComponent(From_Date) +
			"&To_Date=" +
			encodeURIComponent(To_Date);

		window.location.href = url;
	});

	$("#Section").on("change", function () {
		let Department = $("#Department").val();
		let Course_Type = $("#Course_Type").val();
		let Course = $("#Course").val();
		let Batch = $("#Batch").val();
		let Section = $("#Section").val();

		if (!Department || !Course_Type || !Course || !Batch || !Section) {
			$("#downloadExcel").prop("disabled", true);
			return;
		}

		// ✅ store filters globally
		PendingFeesFilters = {
			Department,
			Course_Type,
			Course,
			Batch,
			Section,
		};

		$("#Fess_Pending_Transfer_downloadExcel").prop("disabled", true);

		$.ajax({
			url: baseurl + "Reports/Get_Student_Pending_Fees",
			type: "POST",
			dataType: "json",
			data: PendingFeesFilters,

			success: function (res) {
				// destroy old DataTable safely
				if ($.fn.DataTable.isDataTable("#Student_List_Table")) {
					$("#Student_List_Table").DataTable().clear().destroy();
				}

				let tbody = $("#Student_List_Table tbody");
				tbody.empty();

				if (!res || res.length === 0) {
					tbody.append(`
                    <tr>
                        <td colspan="9" class="text-center">No Pending Fees</td>
                    </tr>
                `);
					$("#Fess_Pending_Transfer_downloadExcel").prop("disabled", true);
					return;
				}

				$.each(res, function (i, row) {
					tbody.append(`
                    <tr>
                        <td>${i + 1}</td>
                        <td>${row.Roll_No || ""}</td>
                        <td>${row.Student_Name || ""}</td>
                        <td>${row.Father_Mobile ?? "-"}</td>
                        <td>${row.Mother_Mobile ?? "-"}</td>
                        <td>${row.Student_Mobile ?? "-"}</td>
                        <td>${row.Semester || ""}</td>
                        <td class="text-right">${parseFloat(row.Pending_Amount || 0).toFixed(2)}</td>
                        <td>
                            <span class="badge badge-danger">${row.Payment_Status || "Pending"}</span>
                        </td>
                    </tr>
                `);
				});

				$("#Student_List_Table").DataTable({
					scrollX: true,
					pageLength: 25,
					destroy: true,
				});

				// ✅ enable Excel only AFTER data load
				$("#Fess_Pending_Transfer_downloadExcel").prop("disabled", false);
			},

			error: function () {
				alert("Server error. Please try again.");
				$("#Fess_Pending_Transfer_downloadExcel").prop("disabled", true);
			},
		});
	});

	$("#Fess_Pending_Transfer_downloadExcel").on("click", function () {
		if ($.isEmptyObject(PendingFeesFilters)) {
			alert("Please load the data first");
			return;
		}

		let url =
			baseurl +
			"Reports/Student_Pending_Fees_Excel?" +
			$.param(PendingFeesFilters);

		window.location.href = url;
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

	$("#BatchWise_View_Fess_Dates").on("click", function () {
		let Department = $("#Department").val();
		let Course_Type = $("#Course_Type").val();
		let Batch = $("#Batch").val();
		let From_Date = $("#From_Date").val();
		let To_Date = $("#To_Date").val();

		if (!Department || !Course_Type || !Batch || !From_Date || !To_Date) {
			alert("Please select all fields");
			return;
		}

		$("#BatchWise_View_Fess_Dates").prop("disabled", true);

		$.ajax({
			url: baseurl + "Reports/Fees_Batch_Wise",
			type: "POST",
			dataType: "json",
			data: {
				Department: Department,
				Course_Type: Course_Type,
				Batch: Batch,
				From_Date: From_Date,
				To_Date: To_Date,
			},
			success: function (res) {
				$("#BatchWise_View_Fess_Dates").prop("disabled", false);

				if (!res || res.status !== true) {
					swal("No Data Found", "There are no records for the selected filters.", "warning");
					$("#Student_List_Table tbody").empty();
					$("#Student_List_Table tfoot").hide();
					return;
				}

				if ($.fn.DataTable.isDataTable("#Student_List_Table")) {
					$("#Student_List_Table").DataTable().clear().destroy();
				}

				let tbody = $("#Student_List_Table tbody");
				tbody.empty();
				let TotalAmount = 0;

				$.each(res.data, function (i, r) {
					let Paid = parseFloat(r.Paid_Amount || 0);
					TotalAmount += Paid;

					let statusBadge = "";

					if ((r.IsActive || "").toLowerCase() === "yes") {
						statusBadge = `
        <span class="status-pill active-pill">
            <i class="fa fa-check-circle"></i> Active
        </span>`;
					} else {
						statusBadge = `
        <span class="status-pill inactive-pill">
            <i class="fa fa-times-circle"></i> Inactive
        </span>`;
					}
					tbody.append(`
                    <tr>
                        <td>${i + 1}</td>
						<td>${r.Roll_No || ""}</td>
                        <td>${r.Student_ID || ""}</td>
                        <td>${r.Student_Name || ""}</td>
						<td>${r.Batch || ""}</td>
                        <td>${r.Department || ""}</td>
                        <td>${r.Course || ""}</td>
                        <td>${r.Semester || ""}</td>
						<td>${r.Payment_Mode || ""}</td>
                        <td>${r.Payment_Date || ""}</td>
						<td class="text-right">
                            ${Paid.toLocaleString('en-IN', { minimumFractionDigits: 2 })}
                        </td>
						<td class="text-center">
        ${statusBadge}
    </td>
						<td class="text-center">
                            <button class="btn btn-success btn-sm print-btn"
                                data-id="${r.Transaction_No}">
                                <i class="fa fa-print"></i>
                            </button>
                        </td>
                    </tr>
                `);
				});

				$("#Total_Amount").text(
					TotalAmount.toLocaleString('en-IN', {
						minimumFractionDigits: 2,
						maximumFractionDigits: 2
					})
				);

				$("#Student_List_Table tfoot").show();

				$("#Student_List_Table").DataTable({
					scrollX: true,
					paging: false,
					destroy: true,
					dom: "Bfrtip",
					buttons: [
						{
							extend: "excelHtml5",
							title: `Fees_Report_${From_Date}_to_${To_Date}`,
						},
					],
				});

				$("#BatchWise_downloadExcel").prop("disabled", false);
			},
			error: function (xhr, status, error) {
				$("#BatchWise_View_Fess_Dates").prop("disabled", false);
				console.error(error);
				alert("Server error. Please try again.");
			},
		});
	});

	$("#BatchWise_downloadExcel").on("click", function () {
		let Department = $("#Department").val();
		let Course_Type = $("#Course_Type").val();
		let Batch = $("#Batch").val();
		let From_Date = $("#From_Date").val();
		let To_Date = $("#To_Date").val();

		if (!Department || !Course_Type || !Batch || !From_Date || !To_Date) {
			alert("Please select all fields");
			return;
		}

		let url =
			baseurl +
			"Reports/Fees_Batch_Wise_Excel" +
			"?Department=" +
			encodeURIComponent(Department) +
			"&Course_Type=" +
			encodeURIComponent(Course_Type) +
			"&Batch=" +
			encodeURIComponent(Batch) +
			"&From_Date=" +
			encodeURIComponent(From_Date) +
			"&To_Date=" +
			encodeURIComponent(To_Date);

		window.location.href = url;
	});

	$("#Balance_View_Fess_Dates").on("click", function () {
		let Department = $("#Department").val();
		let Course_Type = $("#Course_Type").val();
		let Batch = $("#Batch").val();
		let Course = $("#Course").val();
		let Semester = $("#Semester").val();
		let Section = $("#Section").val();

		if (
			!Department ||
			!Course_Type ||
			!Batch ||
			!Course ||
			!Semester ||
			!Section
		) {
			alert("Please select all fields");
			return;
		}

		$("#Balance_Fees_downloadExcel").prop("disabled", true);

		$.ajax({
			url: baseurl + "Reports/Get_Fees_Balance",
			type: "POST",
			dataType: "json",
			data: {
				Department,
				Course_Type,
				Batch,
				Course,
				Semester,
				Section,
			},
			success: function (res) {
				if (!res || res.status !== true || res.data.length === 0) {
					swal("No Data Found", "There are no records for the selected filters.", "warning");
					$("#BalanceFees_Student_List_Table tbody").empty();
					$("#BalanceFees_Student_List_Table tfoot").hide();
					return;
				}

				if ($.fn.DataTable.isDataTable("#BalanceFees_Student_List_Table")) {
					$("#BalanceFees_Student_List_Table").DataTable().clear().destroy();
				}

				let tbody = $("#BalanceFees_Student_List_Table tbody");
				tbody.empty();
				let totalFees = 0;
				let totalConcession = 0;
				let totalPaid = 0;
				let totalPending = 0;

				$.each(res.data, function (i, r) {

					let fees = parseFloat(r.Fees || 0);
					let concession = parseFloat(r.Concession_Amount || 0);
					let paid = parseFloat(r.Paid_Amount || 0);
					let pending = parseFloat(r.Pending_Amount || 0);

					totalFees += fees;
					totalConcession += concession;
					totalPaid += paid;
					totalPending += pending;


					let statusBadge = "";

					if ((r.IsActive || "").toLowerCase() === "yes") {
						statusBadge = `
        <span class="status-pill active-pill">
            <i class="fa fa-check-circle"></i> Active
        </span>`;
					} else {
						statusBadge = `
        <span class="status-pill inactive-pill">
            <i class="fa fa-times-circle"></i> Inactive
        </span>`;
					}

					tbody.append(`
                    <tr>
                        <td>${i + 1}</td>
                        <td>${r.Roll_No || ""}</td>
                        <td>${r.Student_ID || ""}</td>
                        <td>${r.Student_Name || ""}</td>
                        <td>${r.Department || ""}</td>
                        <td>${r.Course || ""}</td>
                        <td>${r.Semester || ""}</td>
                        <td style="text-align:right;">${parseFloat(r.Fees || 0).toFixed(2)}</td>
                        <td style="text-align:right;">${parseFloat(r.Concession_Amount || 0).toFixed(2)}</td>
                        <td style="text-align:right;">${parseFloat(r.Paid_Amount || 0).toFixed(2)}</td>
                        <td style="text-align:right;">${parseFloat(r.Pending_Amount || 0).toFixed(2)}</td>
						<td class="text-center">
        ${statusBadge}
    </td>
                    </tr>
                `);
				});

				$("#totalFees").html(totalFees.toLocaleString('en-IN', { minimumFractionDigits: 2 }));
				$("#totalConcession").html(totalConcession.toLocaleString('en-IN', { minimumFractionDigits: 2 }));
				$("#totalPaid").html(totalPaid.toLocaleString('en-IN', { minimumFractionDigits: 2 }));
				$("#totalPending").html(totalPending.toLocaleString('en-IN', { minimumFractionDigits: 2 }));

				$("#BalanceFees_Student_List_Table tfoot").show();

				$("#BalanceFees_Student_List_Table").DataTable({
					scrollX: true,
					pageLength: 25,
					destroy: true,
				});


				$("#Balance_Fees_downloadExcel").prop("disabled", false);
			},
			error: function () {
				alert("Server error. Please try again.");
				$("#Balance_Fees_downloadExcel").prop("disabled", false);
			},
		});
	});
	$("#Balance_Fees_downloadExcel").on("click", function () {
		let Department = $("#Department").val();
		let Course_Type = $("#Course_Type").val();
		let Batch = $("#Batch").val();
		let Course = $("#Course").val();
		let Semester = $("#Semester").val();
		let Section = $("#Section").val();

		let url =
			baseurl +
			"Reports/Fees_Balance_Excel" +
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
			encodeURIComponent(Section);

		window.location.href = url;
	});

	$("#FeesType_Balance_View_Fess_Datas").on("click", function () {
		let Department = $("#Department").val();
		let Course_Type = $("#Course_Type").val();
		let Batch = $("#Batch").val();
		let Course = $("#Course").val();
		let Semester = $("#Semester").val();
		let Section = $("#Section").val();
		let Fees_Type = $("#Fees_Type").val();

		if (
			!Department ||
			!Course_Type ||
			!Batch ||
			!Course ||
			!Semester ||
			!Section ||
			!Fees_Type
		) {
			alert("Please select all fields");
			return;
		}

		$("#FeesType_Balance_Fees_downloadExcel").prop("disabled", true);

		$.ajax({
			url: baseurl + "Reports/Get_FeesType_Balance",
			type: "POST",
			dataType: "json",
			data: {
				Department,
				Course_Type,
				Batch,
				Course,
				Semester,
				Section,
				Fees_Type,
			},
			success: function (res) {
				if (!res || res.status !== true || res.data.length === 0) {
					swal("No Data Found", "There are no records for the selected filters.", "warning");

					$("#FeesType_BalanceFees_Student_List_Table tbody").empty();
					$("#FeesType_BalanceFees_Student_List_Table tfoot").hide();
					return;
				}

				if (
					$.fn.DataTable.isDataTable("#FeesType_BalanceFees_Student_List_Table")
				) {
					$("#FeesType_BalanceFees_Student_List_Table")
						.DataTable()
						.clear()
						.destroy();
				}

				let tbody = $("#FeesType_BalanceFees_Student_List_Table tbody");

				tbody.empty();
				let totalFees = 0;
				let totalConcession = 0;
				let totalPaid = 0;
				let totalPending = 0;

				$.each(res.data, function (i, r) {

					let fees = parseFloat(r.Fees || 0);
					let concession = parseFloat(r.Concession_Amount || 0);
					let paid = parseFloat(r.Paid_Amount || 0);
					let pending = parseFloat(r.Pending_Amount || 0);

					totalFees += fees;
					totalConcession += concession;
					totalPaid += paid;
					totalPending += pending;

					let statusBadge = "";

					if ((r.IsActive || "").toLowerCase() === "yes") {
						statusBadge = `
        <span class="status-pill active-pill">
            <i class="fa fa-check-circle"></i> Active
        </span>`;
					} else {
						statusBadge = `
        <span class="status-pill inactive-pill">
            <i class="fa fa-times-circle"></i> Inactive
        </span>`;
					}
					tbody.append(`
                    <tr>
                        <td>${i + 1}</td>
                        <td>${r.Roll_No || ""}</td>
                        <td>${r.Student_ID || ""}</td>
                        <td>${r.Student_Name || ""}</td>
                        <td>${r.Department || ""}</td>
                        <td>${r.Course || ""}</td>
                        <td>${r.Semester || ""}</td>
                        <td>${r.Fees_Type || ""}</td>
                        <td style="text-align:right;">${parseFloat(r.Fees || 0).toFixed(2)}</td>
                        <td style="text-align:right;">${parseFloat(r.Concession_Amount || 0).toFixed(2)}</td>
                        <td style="text-align:right;">${parseFloat(r.Paid_Amount || 0).toFixed(2)}</td>
                        <td style="text-align:right;">${parseFloat(r.Pending_Amount || 0).toFixed(2)}</td>
						<td class="text-center">
        ${statusBadge}
    </td>
                    </tr>
                `);
				});

				$("#totalFees").html(totalFees.toLocaleString('en-IN', { minimumFractionDigits: 2 }));
				$("#totalConcession").html(totalConcession.toLocaleString('en-IN', { minimumFractionDigits: 2 }));
				$("#totalPaid").html(totalPaid.toLocaleString('en-IN', { minimumFractionDigits: 2 }));
				$("#totalPending").html(totalPending.toLocaleString('en-IN', { minimumFractionDigits: 2 }));

				$("#FeesType_BalanceFees_Student_List_Table tfoot").show();

				$("#FeesType_BalanceFees_Student_List_Table").DataTable({
					scrollX: true,
					pageLength: 25,
					destroy: true,
				});

				$("#FeesType_Balance_Fees_downloadExcel").prop("disabled", false);
			},
		});
	});

	$("#FeesType_Balance_Fees_downloadExcel").on("click", function () {
		let Department = $("#Department").val();
		let Course_Type = $("#Course_Type").val();
		let Batch = $("#Batch").val();
		let Course = $("#Course").val();
		let Semester = $("#Semester").val();
		let Section = $("#Section").val();
		let Fees_Type = $("#Fees_Type").val();

		let url =
			baseurl +
			"Reports/Fees_Type_Balance_Excel" +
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
			"&Fees_Type=" +
			encodeURIComponent(Fees_Type);

		window.location.href = url;
	});

	/* ================= VIEW BUTTON ================= */
	$("#Student_List_View_Btn").on("click", function () {
		let emptyFields = [];

		let Department = $("#Department").val();
		let Course_Type = $("#Course_Type").val();
		let Batch = $("#Batch").val();
		let Course = $("#Course").val();
		let Section = $("#Section").val();

		if (!Department) emptyFields.push("Department");
		if (!Course_Type) emptyFields.push("Course Type");
		if (!Batch) emptyFields.push("Batch");
		if (!Course) emptyFields.push("Course");
		if (!Section) emptyFields.push("Section");

		if (emptyFields.length > 0) {
			showToastList(emptyFields);
			return;
		}

		$("#Student_List_downloadExcel").prop("disabled", true);

		$.ajax({
			url: baseurl + "Reports/Student_List",
			type: "POST",
			dataType: "json",
			data: { Department, Course, Batch, Course_Type, Section },

			success: function (res) {
				if (!res.status || res.data.length === 0) {
					showToastList(["No data found"]);
					return;
				}

				if ($.fn.DataTable.isDataTable("#Export_Student_List_Table")) {
					$("#Export_Student_List_Table").DataTable().clear().destroy();
				}

				let tbody = $("#Export_Student_List_Table tbody");
				tbody.empty();

				$.each(res.data, function (i, s) {
					let FullName =
						`${s.FirstName} ${s.Middle_Name ?? ""} ${s.Last_Name ?? ""}`.trim();

					tbody.append(`
                    <tr>
                        <td>${i + 1}</td>
                        <td>${s.Roll_No}</td>
                        <td>${s.Student_ID}</td>
                        <td>${FullName}</td>
                        <td>${s.Department}</td>
                        <td>${s.Course_Code} - ${s.Section}</td>
                        <td>${s.DOB ?? "-"}</td>
                    </tr>
                `);
				});

				$("#Export_Student_List_Table").DataTable({
					scrollX: true,
					pageLength: 25,
					ordering: true,
					destroy: true,
				});

				$("#Student_List_downloadExcel").prop("disabled", false);
			},
		});
	});
	$("#Student_List_downloadExcel").on("click", function () {
		let Department = $("#Department").val();
		let Course_Type = $("#Course_Type").val();
		let Batch = $("#Batch").val();
		let Course = $("#Course").val();
		let Semester = $("#Semester").val();
		let Section = $("#Section").val();

		let url =
			baseurl +
			"Reports/Student_List_Excel" +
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
			encodeURIComponent(Section);

		window.location.href = url;
	});

	$("#Hod_TimeTable_View_Btn").on("click", function () {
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

		$("#Hod_TimeTable_downloadExcel").prop("disabled", true);

		$.ajax({
			url: baseurl + "Reports/Get_TimeTable_List",
			type: "POST",
			dataType: "json",
			data: { Department, Course, Batch, Course_Type, Section, Semester },

			success: function (res) {
				if (!res.status || res.data.length === 0) {
					showToastList(["No data found"]);
					return;
				}

				if ($.fn.DataTable.isDataTable("#Hod_TimeTable_Table")) {
					$("#Hod_TimeTable_Table").DataTable().clear().destroy();
				}

				let tbody = $("#Hod_TimeTable_Table tbody");
				tbody.empty();

				$.each(res.data, function (i, s) {
					tbody.append(`
                <tr>
                    <td>${i + 1}</td>
                    <td>${s.Day ?? "-"}</td>
                    <td>${s.Hour1 ?? "-"}</td>
                    <td>${s.Hour2 ?? "-"}</td>
                    <td>${s.Hour3 ?? "-"}</td>
                    <td>${s.Hour4 ?? "-"}</td>
                    <td>${s.Hour5 ?? "-"}</td>
                    <td>${s.Hour6 ?? "-"}</td>
                </tr>
            `);
				});

				$("#Hod_TimeTable_Table").DataTable({
					scrollX: true,
					pageLength: 25,
					ordering: true,
					destroy: true,
				});

				$("#Hod_TimeTable_downloadExcel").prop("disabled", false);
			},
		});
	});

	$("#Hod_TimeTable_downloadExcel").on("click", function () {
		let Department = $("#Department").val();
		let Course_Type = $("#Course_Type").val();
		let Batch = $("#Batch").val();
		let Course = $("#Course").val();
		let Semester = $("#Semester").val();
		let Section = $("#Section").val();

		let url =
			baseurl +
			"Reports/Hod_TimeTable_Excel" +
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
			encodeURIComponent(Section);

		window.location.href = url;
	});

	$(document).ready(function () {
		$("#View_Daily_Attendance").on("click", function () {
			let Date = $("#Attendance_Date").val();

			if (Date === "") {
				Swal.fire({
					icon: "warning",
					title: "Date Required",
					text: "Please select attendance date",
				});
				return;
			}

			$.ajax({
				url: baseurl + "Reports/Faculty_Daily_Attendance_List",
				type: "POST",
				dataType: "json",
				data: { Date: Date },

				success: function (res) {
					let tbody = $("#Faculty_Attendance_Table tbody");
					tbody.empty();

					if (!res.status || res.data.length === 0) {
						tbody.append(`
                        <tr>
                            <td colspan="7" class="text-center text-danger">
                                No attendance data found
                            </td>
                        </tr>
                    `);
						return;
					}

					let deptCount = {};
					res.data.forEach((row) => {
						deptCount[row.Department] = (deptCount[row.Department] || 0) + 1;
					});

					let currentDepartment = "";
					let sno = 0;

					$.each(res.data, function (i, row) {
						let badge = "";
						switch (row.Today_Status) {
							case "P":
								badge = '<span class="badge badge-success">Present</span>';
								break;
							case "A":
								badge = '<span class="badge badge-danger">Absent</span>';
								break;
							case "L":
								badge = '<span class="badge badge-warning">Leave</span>';
								break;
							case "W":
								badge = '<span class="badge badge-info">Week Off</span>';
								break;
							default:
								badge = '<span class="badge badge-secondary">Not Marked</span>';
						}

						let deptCell = "";
						let snoCell = "";

						if (row.Department !== currentDepartment) {
							currentDepartment = row.Department;
							sno++;

							snoCell = `<td rowspan="${deptCount[row.Department]}">${sno}</td>`;
							deptCell = `<td rowspan="${deptCount[row.Department]}"><strong>${row.Department}</strong></td>`;
						}

						tbody.append(`
                        <tr>
                            ${snoCell}
							${deptCell}
                            <td>${row.Faculty_ID}</td>
                            <td>${row.Faculty_Name}</td>
                            <td>${row.CatName}</td>
                            <td>${row.Designation}</td>
                            <td>${badge}</td>
                        </tr>
                    `);
					});
				},
			});
		});
	});

	$("#Faculty_Daily_Attendance_downloadExcel").prop("disabled", true);

	$.ajax({
		url: baseurl + "Reports/Faculty_Daily_Attendance_List",
		type: "POST",
		dataType: "json",
		data: {
			Date: $("#Attendance_Date").val(),
		},

		success: function (res) {
			if (!res.status || res.data.length === 0) {
				showToastList(["No data found"]);
				return;
			}

			if ($.fn.DataTable.isDataTable("#Faculty_Daily_Attendance_Table")) {
				$("#Faculty_Daily_Attendance_Table").DataTable().clear().destroy();
			}

			let tbody = $("#Faculty_Daily_Attendance_Table tbody");
			tbody.empty();

			$.each(res.data, function (i, s) {
				tbody.append(`
                <tr>
                    <td>${i + 1}</td>
                    <td>${s.Department ?? "-"}</td>
                    <td>${s.CatName ?? "-"}</td>
                    <td>${s.Designation ?? "-"}</td>
                    <td>${s.Faculty_ID ?? "-"}</td>
                    <td>${s.Faculty_Name ?? "-"}</td>
                    <td>${s.Month ?? "-"}</td>
                    <td>${s.Today_Status ?? "-"}</td>
                </tr>
            `);
			});

			$("#Faculty_Daily_Attendance_Table").DataTable({
				scrollX: true,
				pageLength: 25,
				ordering: true,
				destroy: true,
			});

			$("#Faculty_Daily_Attendance_downloadExcel").prop("disabled", false);
		},
	});

	$("#Faculty_Daily_Attendance_downloadExcel").on("click", function () {
		let Date = $("#Attendance_Date").val();

		let url =
			baseurl +
			"Reports/Faculty_Daily_Attendance_Excel" +
			"?Date=" +
			encodeURIComponent(Date);

		window.location.href = url;
	});

	$(document).ready(function () {
		$("#Student_Daily_Absent_downloadExcel").prop("disabled", true);

		$("#View_Student_Absent_Attendance").on("click", function () {
			let Date = $("#Attendance_Date").val();

			if (Date === "") {
				Swal.fire({
					icon: "warning",
					title: "Date Required",
					text: "Please select attendance date",
				});
				return;
			}

			$("#Student_Daily_Absent_downloadExcel").prop("disabled", true);

			$.ajax({
				url: baseurl + "Reports/Student_Daily_Absent_Report",
				type: "POST",
				dataType: "json",
				data: { Date: Date },

				success: function (res) {
					let tbody = $("#Absent_Report_Table tbody");
					tbody.empty();

					/* ✅ HOLIDAY HANDLING */
					if (res.isHoliday) {
						tbody.html(`
            <tr>
                <td colspan="10" style="
                    text-align:center;
                    font-weight:bold;
                    font-size:18px;
                    color:#d9534f;
                    padding:20px;">
                    📅 ${res.message}
                </td>
            </tr>
        `);

						return;
					}

					/* ✅ NORMAL EMPTY CHECK */
					if (!res.status || !res.data || res.data.length === 0) {
						tbody.append(`
            <tr>
                <td colspan="10" class="text-center text-danger">
                    No attendance data found
                </td>
            </tr>
        `);

						$("#Student_Daily_Absent_downloadExcel").prop("disabled", true);
						return;
					}

					let groupedData = {};

					// ✅ GROUP BY DEPARTMENT → COURSE
					$.each(res.data, function (i, row) {
						if (!groupedData[row.Department]) {
							groupedData[row.Department] = {};
						}

						if (!groupedData[row.Department][row.Course]) {
							groupedData[row.Department][row.Course] = [];
						}

						groupedData[row.Department][row.Course].push(row);
					});

					let sno = 1;

					// ✅ BUILD UI
					$.each(groupedData, function (department, courses) {
						// Department Header
						tbody.append(`
            <tr class="department-row">
                <td colspan="10"><strong>${department}</strong></td>
            </tr>
        `);

						$.each(courses, function (course, records) {
							// Course Header
							tbody.append(`
                <tr class="course-row">
                    <td colspan="10">
                        <strong class="text-danger">${course}</strong>
                    </td>
                </tr>
            `);

							$.each(records, function (i, row) {
								tbody.append(`
                    <tr>
                        <td>${sno++}</td>
                        <td></td>
                        <td></td>
                        <td>${row.Batch}</td>
                        <td>${row.Semester}</td>
                        <td>${row.Section}</td>
                        <td>${Date}</td>
                        <td class="text-center">${row.Total_Student}</td>
                        <td class="text-center text-danger">
                            <strong>${row.Total_Absent}</strong>
                        </td>
                        <td class="text-center text-warning">
                            <strong>${row.Total_Late}</strong>
                        </td>
                    </tr>
                `);
							});
						});
					});

					$("#Student_Daily_Absent_downloadExcel").prop("disabled", false);
				},
			});
		});

		// ================= EXCEL DOWNLOAD =================
		$("#Student_Daily_Absent_downloadExcel").on("click", function () {
			let Date = $("#Attendance_Date").val();

			if (Date === "") {
				Swal.fire({
					icon: "warning",
					title: "Date Required",
					text: "Please select attendance date",
				});
				return;
			}

			let url =
				baseurl +
				"Reports/Student_Daily_Absent_Report_Excel" +
				"?Date=" +
				encodeURIComponent(Date);

			window.location.href = url;
		});
	});
	$(document).ready(function () {
		function hourCell(val) {
			if (val === "P") return '<span class="badge badge-success">P</span>';
			if (val === "A" || val === "AB")
				return '<span class="badge badge-danger">' + val + "</span>";
			if (val === "LA") return '<span class="badge badge-warning">LA</span>';
			if (val === "OD") return '<span class="badge badge-info">OD</span>';
			return '<span class="badge badge-secondary">-</span>';
		}

		let attendanceTable = null;

		function disableExcel() {
			$("#Student_Daily_Attendance_downloadExcel")
				.prop("disabled", true)
				.removeClass("btn-success")
				.addClass("btn-secondary");
		}

		function enableExcel() {
			$("#Student_Daily_Attendance_downloadExcel")
				.prop("disabled", false)
				.removeClass("btn-secondary")
				.addClass("btn-success");
		}

		/* ✅ INITIAL STATE */
		disableExcel();

		$("#Student_View_Daily_Attendance").on("click", function () {
			let Department = $("#Department").val();
			let Course_Type = $("#Course_Type").val();
			let Batch = $("#Batch").val();
			let Course = $("#Course").val();
			let Section = $("#Section").val();
			let Date = $("#Attendance_Date").val();

			if (!Department || !Course_Type || !Batch || !Course || !Section || !Date) {
				Swal.fire({
					icon: "warning",
					title: "Required",
					text: "Please select all required fields",
				});
				return;
			}

			$.ajax({
				url: baseurl + "Reports/Student_Daily_Attendance_Report",
				type: "POST",
				dataType: "json",
				data: { Department, Course_Type, Batch, Course, Section, Date },

				success: function (res) {
					if ($.fn.DataTable.isDataTable("#Student_Daily_Attendance_Table")) {
						$("#Student_Daily_Attendance_Table").DataTable().clear().destroy();
					}

					let tbody = $("#Student_Daily_Attendance_Table tbody");
					tbody.empty();

					/* ✅ NO DATA */
					if (!res.status || res.data.length === 0) {
						disableExcel();

						tbody.append(`
                        <tr>
                            <td colspan="14" class="text-center text-danger">
                                No attendance data found
                            </td>
                        </tr>
                    `);
						return;
					}

					/* ✅🔥 HOLIDAY CHECK */
					if (res.data[0].Attendance_Status === "Holiday") {
						disableExcel();

						tbody.append(`
                        <tr>
                            <td colspan="14" class="text-center text-danger" 
                                style="font-size:16px;font-weight:bold;">
                                📅 ${res.data[0].Date} is declared as HOLIDAY
                            </td>
                        </tr>
                    `);

						return;
					}

					/* ✅ NORMAL DATA */
					enableExcel();

					$.each(res.data, function (i, row) {
						let hours = [row.H1, row.H2, row.H3, row.H4, row.H5, row.H6];
						let absentCount = hours.filter(
							(h) => h === "A" || h === "AB" || h === "LA",
						).length;
						let odCount = hours.filter((h) => h === "OD").length;

						let totalDay = "-";
						if (odCount > 0) totalDay = "-";
						else if (absentCount > 3) totalDay = 0;
						else totalDay = 1;

						let statusBadge = '<span class="badge badge-secondary">-</span>';
						if (row.Attendance_Status === "P")
							statusBadge = '<span class="badge badge-success">P</span>';
						else if (
							row.Attendance_Status === "A" ||
							row.Attendance_Status === "AB"
						)
							statusBadge = '<span class="badge badge-danger">A</span>';
						else if (row.Attendance_Status === "LA")
							statusBadge = '<span class="badge badge-warning">LA</span>';
						else if (row.Attendance_Status === "OD")
							statusBadge = '<span class="badge badge-info">OD</span>';

						let actionBtn = `
                        <i class="fa fa-info-circle text-primary"
                           style="cursor:pointer;font-size:18px;"
                           data-toggle="popover"
                           data-trigger="hover"
                           data-html="true"
                           data-placement="left"
                           data-content="
                                <div class='record-popover'>
                                    <div><strong>Entry By:</strong> ${row.CreatedBy}</div>
                                    <div><strong>Entry Date:</strong> ${row.CreatedTime}</div>
                                </div>
                           ">
                        </i>
                    `;

						tbody.append(`
                        <tr>
                            <td>${i + 1}</td>
                            <td>${row.Roll_No}</td>
                            <td>${row.Student_Name}</td>
                            <td>${row.Semester}</td>
                            <td>${row.Date}</td>
                            <td class="text-center">${hourCell(row.H1)}</td>
                            <td class="text-center">${hourCell(row.H2)}</td>
                            <td class="text-center">${hourCell(row.H3)}</td>
                            <td class="text-center">${hourCell(row.H4)}</td>
                            <td class="text-center">${hourCell(row.H5)}</td>
                            <td class="text-center">${hourCell(row.H6)}</td>
                            <td class="text-center"><strong>${totalDay}</strong></td>
                            <td class="text-center">${statusBadge}</td>
                            <td class="text-center">${actionBtn}</td>
                        </tr>
                    `);
					});

					attendanceTable = $("#Student_Daily_Attendance_Table").DataTable({
						scrollX: true,
						pageLength: 25,
						ordering: true,
						autoWidth: false,
					});

					setTimeout(function () {
						attendanceTable.columns.adjust().draw(false);
					}, 200);

					$('[data-toggle="popover"]').popover();
				},
			});
		});
	});
	$("#Student_Daily_Attendance_downloadExcel").on("click", function () {
		let Department = $("#Department").val();
		let Course_Type = $("#Course_Type").val();
		let Batch = $("#Batch").val();
		let Course = $("#Course").val();
		let Section = $("#Section").val();
		let Date = $("#Attendance_Date").val();

		if (!Department || !Course_Type || !Batch || !Course || !Section || !Date) {
			Swal.fire({
				icon: "warning",
				title: "Required",
				text: "Please select all required fields",
			});
			return;
		}



		let url =
			baseurl +
			"Reports/Student_Daily_Attendance_Report_Excel" +
			"?Department=" +
			encodeURIComponent(Department) +
			"&Course_Type=" +
			encodeURIComponent(Course_Type) +
			"&Batch=" +
			encodeURIComponent(Batch) +
			"&Course=" +
			encodeURIComponent(Course) +
			"&Section=" +
			encodeURIComponent(Section) +
			"&Date=" +
			encodeURIComponent(Date);

		window.location.href = url;
	});
	$(document).ready(function () {
		function dayCell(val) {
			if (!val) return "";

			val = val.trim(); // ✅ safety (removes spaces)

			if (val === "P") return '<span class="badge badge-success">P</span>';

			if (val === "A" || val === "AB")
				return '<span class="badge badge-danger">AB</span>';

			if (val === "LA") return '<span class="badge badge-warning">LA</span>';

			if (val === "OD") return '<span class="badge badge-info">OD</span>';

			if (val === "W") return '<span class="badge badge-secondary">W</span>';

			if (val === "H")
				// ✅ FIXED (Holiday)
				return '<span class="badge badge-primary">H</span>';

			return "";
		}

		let monthlyTable = null;

		$("#View_Monthly_Attendance").on("click", function () {
			let data = {
				Department: $("#Department").val(),
				Course_Type: $("#Course_Type").val(),
				Batch: $("#Batch").val(),
				Course_Code: $("#Course").val(),
				Section: $("#Section").val(),
				Month: $("#Attendance_Month").val(),
			};

			if (
				!data.Department ||
				!data.Course_Type ||
				!data.Batch ||
				!data.Course_Code ||
				!data.Section ||
				!data.Month
			) {
				Swal.fire("Required", "Please select all fields", "warning");
				return;
			}


			$.ajax({
				url: baseurl + "Reports/Student_Monthly_Attendance_Report",
				type: "POST",
				dataType: "json",
				data: data,

				success: function (res) {
					// ✅ Destroy old table safely
					if ($.fn.DataTable.isDataTable("#Student_Monthly_Attendance_Table")) {
						$("#Student_Monthly_Attendance_Table")
							.DataTable()
							.clear()
							.destroy();
					}

					let tbody = $("#Student_Monthly_Attendance_Table tbody");
					tbody.empty();

					if (!res.status || !res.data || res.data.length === 0) {
						tbody.append(`
                        <tr>
                            <td colspan="40" class="text-center text-danger">
                                No data found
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

							days += `<td class="text-center">${dayCell(val)}</td>`;
						}

						tbody.append(`
                        <tr>
                            <td>${i + 1}</td>
                            <td>${row.Roll_No ?? ""}</td>
                            <td>${row.Student_Name ?? ""}</td>
                            <td>${row.Semester ?? ""}</td>
                            <td>${row.Month ?? ""}</td>
                            <td>${row.Year ?? ""}</td>
                            <td>${row.Total_Late ?? 0}</td>
                            <td>${row.Total_Present ?? 0}</td>
                            <td>${row.Working_Days ?? 0}</td>
                            ${days}
                        </tr>
                    `);
					});

					// ✅ Reinitialize DataTable
					monthlyTable = $("#Student_Monthly_Attendance_Table").DataTable({
						scrollX: true,
						pageLength: 25,
						ordering: true,
						autoWidth: false,
					});

					setTimeout(function () {
						monthlyTable.columns.adjust().draw(false);
					}, 200);
				},

				error: function (err) {
					console.error("AJAX error:", err);
					Swal.fire("Error", "Something went wrong", "error");
				},
			});
		});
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

	$(document).ready(function () {
		let semesterTable = null;

		$("#View_Semester_Attendance").on("click", function () {
			let data = {
				Department: $("#Department").val(),
				Course_Type: $("#Course_Type").val(),
				Batch: $("#Batch").val(),
				Course_Code: $("#Course").val(),
				Section: $("#Section").val(),
				Semester: $("#Semester").val(),
			};

			if (
				!data.Department ||
				!data.Course_Type ||
				!data.Batch ||
				!data.Course_Code ||
				!data.Section ||
				!data.Semester
			) {
				Swal.fire("Required", "Please select all fields", "warning");
				return;
			}

			if ($.fn.DataTable.isDataTable("#BalanceFees_Student_List_Table")) {
				$("#BalanceFees_Student_List_Table").DataTable().clear().destroy();
			}

			let tbody = $("#BalanceFees_Student_List_Table tbody");
			tbody.empty();

			$("#Student_Semester_Attendance_downloadExcel").prop("disabled", true);

			$.ajax({
				url: baseurl + "Reports/Student_Semester_Attendance_Report",
				type: "POST",
				dataType: "json",
				data: data,

				success: function (res) {
					tbody.empty();

					if (!res.status || res.data.length === 0) {
						tbody.append(`
                        <tr>
                            <td colspan="11" class="text-center text-danger">
                                No data found
                            </td>
                        </tr>
                    `);
						return;
					}

					$.each(res.data, function (i, row) {
						let percent = parseFloat(row.Attendance_Percentage ?? 0).toFixed(2);

						let percentBadge =
							percent < 75
								? `<span class="badge badge-danger">${percent}</span>`
								: `<span class="badge badge-success">${percent}</span>`;

						tbody.append(`
                        <tr>
                            <td>${i + 1}</td>
                            <td>${row.Roll_No}</td>
                            <td>${row.Student_ID}</td>
                            <td>${row.Student_Name}</td>
                            <td>${row.Course}</td>
                            <td>${row.Section}</td>
                            <td>${row.Semester}</td>
                            <td>${row.Total_Leave_Taken}</td>
                            <td>${row.Total_Present_Day}</td>
                            <td>${row.Total_Day}</td>
                            <td>${percentBadge}</td>
                        </tr>
                    `);
					});

					semesterTable = $("#BalanceFees_Student_List_Table").DataTable({
						scrollX: true,
						pageLength: 25,
						ordering: true,
						autoWidth: false,
					});

					setTimeout(function () {
						semesterTable.columns.adjust().draw(false);
					}, 200);

					$("#Student_Semester_Attendance_downloadExcel").prop(
						"disabled",
						false,
					);
				},

				error: function (err) {
					console.error("AJAX error:", err);
					Swal.fire("Error", "Something went wrong", "error");
				},
			});
		});
	});

	$("#Student_Semester_Attendance_downloadExcel").on("click", function () {
		let Department = $("#Department").val();
		let Course_Type = $("#Course_Type").val();
		let Batch = $("#Batch").val();
		let Course_Code = $("#Course").val();
		let Section = $("#Section").val();
		let Semester = $("#Semester").val();

		if (
			!Department ||
			!Course_Type ||
			!Batch ||
			!Course_Code ||
			!Section ||
			!Semester
		) {
			Swal.fire({
				icon: "warning",
				title: "Required",
				text: "Please select all required fields",
			});
			return;
		}

		let url =
			baseurl +
			"Reports/Student_Semester_Attendance_Report_Excel" +
			"?Department=" +
			encodeURIComponent(Department) +
			"&Course_Type=" +
			encodeURIComponent(Course_Type) +
			"&Batch=" +
			encodeURIComponent(Batch) +
			"&Course_Code=" +
			encodeURIComponent(Course_Code) +
			"&Section=" +
			encodeURIComponent(Section) +
			"&Semester=" +
			encodeURIComponent(Semester);

		window.location.href = url;
	});

	$("#Concession_View_Fees").on("click", function () {
		let Department = $("#Department").val();
		let Course_Type = $("#Course_Type").val();
		let Batch = $("#Batch").val();
		let Course = $("#Course").val();
		let Semester = $("#Semester").val();
		let Section = $("#Section").val();

		if (
			!Department ||
			!Course_Type ||
			!Batch ||
			!Course ||
			!Semester ||
			!Section
		) {
			alert("Please select all fields");
			return;
		}

		$("#Concession_Fees_downloadExcel").prop("disabled", true);

		$.ajax({
			url: baseurl + "Reports/Get_Concession_Amount_Report",
			type: "POST",
			dataType: "json",
			data: {
				Department,
				Course_Type,
				Batch,
				Course,
				Semester,
				Section,
			},
			success: function (res) {
				if (!res || res.status !== true || res.data.length === 0) {
					swal("No Data Found", "There are no records for the selected filters.", "warning");
					$("#Concession_View_Fees_Table tbody").empty();
					$("#Concession_View_Fees_Table tfoot").hide();
					return;
				}

				$("#Concession_View_Fees_Table tfoot").show();



				if ($.fn.DataTable.isDataTable("#Concession_View_Fees_Table")) {
					$("#Concession_View_Fees_Table").DataTable().clear().destroy();
				}

				let tbody = $("#Concession_View_Fees_Table tbody");
				tbody.empty();
				let totalFees = 0;
				let totalConcession = 0;
				let totalPaid = 0;
				let totalPending = 0;

				$.each(res.data, function (i, r) {

					let fees = parseFloat(r.Fees || 0);
					let concession = parseFloat(r.Concession_Amount || 0);
					let paid = parseFloat(r.Paid_Amount || 0);
					let pending = parseFloat(r.Pending_Amount || 0);

					totalFees += fees;
					totalConcession += concession;
					totalPaid += paid;
					totalPending += pending;


					let statusBadge = "";

					if ((r.IsActive || "").toLowerCase() === "yes") {
						statusBadge = `
        <span class="status-pill active-pill">
            <i class="fa fa-check-circle"></i> Active
        </span>`;
					} else {
						statusBadge = `
        <span class="status-pill inactive-pill">
            <i class="fa fa-times-circle"></i> Inactive
        </span>`;
					}

					tbody.append(`
                    <tr>
                        <td>${i + 1}</td>
                        <td>${r.Roll_No || ""}</td>
                        <td>${r.Student_ID || ""}</td>
                        <td>${r.Student_Name || ""}</td>
                        <td>${r.Fees_Type || ""}</td>
						<td style="text-align:right;">
                ${parseFloat(r.Fees || 0).toFixed(2)}
            </td>
                        <td style="text-align:right;">
                            ${parseFloat(r.Concession_Amount || 0).toFixed(2)}
                        </td>
                        <td style="text-align:right;">
                            ${parseFloat(r.Paid_Amount || 0).toFixed(2)}
                        </td>
                        <td style="text-align:right;">
                            ${parseFloat(r.Pending_Amount || 0).toFixed(2)}
                        </td>
						<td class="text-center">
        ${statusBadge}
    </td>
                    </tr>
                `);
				});

				$("#totalFees").html(totalFees.toLocaleString('en-IN', { minimumFractionDigits: 2 }));
				$("#totalConcession").html(totalConcession.toLocaleString('en-IN', { minimumFractionDigits: 2 }));
				$("#totalPaid").html(totalPaid.toLocaleString('en-IN', { minimumFractionDigits: 2 }));
				$("#totalPending").html(totalPending.toLocaleString('en-IN', { minimumFractionDigits: 2 }));

				$("#Concession_View_Fees_Table").DataTable({
					scrollX: true,
					pageLength: 10,
					destroy: true,
				});

				$("#Concession_Fees_downloadExcel").prop("disabled", false);
			},
			error: function () {
				alert("Server error. Please try again.");
			},
		});

		$("#Concession_Fees_downloadExcel").on("click", function () {
			let Department = $("#Department").val();
			let Course_Type = $("#Course_Type").val();
			let Batch = $("#Batch").val();
			let Course = $("#Course").val();
			let Semester = $("#Semester").val();
			let Section = $("#Section").val();

			if (
				!Department ||
				!Course_Type ||
				!Batch ||
				!Course ||
				!Semester ||
				!Section
			) {
				alert("Please select all fields");
				return;
			}

			let url =
				baseurl +
				"Reports/Concession_Fees_Report_Excel" +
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
				encodeURIComponent(Section);

			window.location.href = url;
		});
	});


	// Report Ajax for Admin

	let studentTable;

	$(document).ready(function () {

		$("#Status").val("Active").trigger("change");

		studentTable = $('#Student_Table').DataTable({
			scrollX: true,
			pageLength: 25,
			lengthMenu: [10, 25, 50, 100],
			ordering: true,
			searching: true,
			responsive: true,
			autoWidth: false,

			dom: '<"row mb-3"<"col-md-6"l><"col-md-6 text-end"f>>' +
				'<"row"<"col-sm-12"tr>>' +
				'<"row mt-3"<"col-md-5"i><"col-md-7 text-end"p>>',

			language: {
				emptyTable: "Please click View to load data"
			}
		});

	});


	function loadStudentList() {

		let Department = $("#Department").val();
		let Course_Type = $("#Course_Type").val();
		let Batch = $("#Batch").val();
		let Status = $("#Status").val();

		if (!Department || !Course_Type || !Batch || !Status) {
			swal("Warning", "Please select all filters", "warning");
			return;
		}

		$.ajax({
			url: baseurl + "Reports/Get_All_Student_List_Admin",
			type: "POST",
			dataType: "json",
			data: {
				Department: Department,
				Course_Type: Course_Type,
				Batch: Batch,
				Status: Status
			},

			beforeSend: function () {
				$("#View_Student_List").prop("disabled", true);
			},

			success: function (response) {

				$("#View_Student_List").prop("disabled", false);


				if ($.fn.DataTable.isDataTable('#Student_Table')) {
					$('#Student_Table').DataTable().clear().destroy();
				}

				let tbody = $("#Student_Table tbody");
				tbody.empty();

				if (!response.status || response.data.length === 0) {
					swal("Info", "No Admission Records Found", "info");
					$("#Admission_Details_downloadExcel").prop("disabled", true);
					return;
				}

				$("#Student_Status_downloadExcel").prop("disabled", false);

				let i = 1;

				$.each(response.data, function (index, row) {

					tbody.append(`
                    <tr>
                        <td>${i++}</td>
                        <td>${row.Application_No || ''}</td>
                        <td>${row.Admission_No || ''}</td>
                        <td>${row.Roll_No || ''}</td>
                        <td>${row.Name || ''}</td>
                        <td>${row.Course || ''}</td>
                        <td>${row.Batch || ''}</td>
                        <td>${row.Aadhaar_No || ''}</td>
                        <td>${row.Student_Mobile || ''}</td>
                        <td>${row.Student_Email || ''}</td>
                        <td>
    <button class="info-icon-btn student-info-btn"
        data-createdby="${row.CreatedBy || ''}"
        data-createdtime="${row.CreatedTime || ''}"
        data-updatedby="${row.UpdatedBy || ''}"
        data-updatedtime="${row.UpdatedTime || ''}">
        <i class="fa-solid fa-info"></i>
    </button>
</td>
                    </tr>
                `);
				});


				$('#Student_Table').DataTable({
					scrollX: true,
					pageLength: 25,
					destroy: true,
					lengthMenu: [10, 25, 50, 100],
					ordering: true,
					searching: true,
					responsive: true,
					autoWidth: false,

					dom: '<"row mb-3"<"col-md-6"l><"col-md-6 text-end"f>>' +
						'<"row"<"col-sm-12"tr>>' +
						'<"row mt-3"<"col-md-5"i><"col-md-7 text-end"p>>',

					language: {
						emptyTable: "No data available in table"
					}
				});

			},

			error: function () {
				$("#View_Student_List").prop("disabled", false);
				swal("Error", "Something went wrong", "error");
			}
		});
	}


	$("#View_Student_List").on("click", function () {
		loadStudentList();
	});
	$("#Student_Status_downloadExcel").on("click", function () {

		let Department = $("#Department").val();
		let Course_Type = $("#Course_Type").val();
		let Batch = $("#Batch").val();
		let Status = $("#Status").val();

		if (!Department || !Course_Type || !Batch || !Status) {
			swal("Warning", "Please select all filters", "warning");
			return;
		}

		let url = baseurl + "Reports/Student_Status_Excel" +
			"?Department=" + encodeURIComponent(Department) +
			"&Course_Type=" + encodeURIComponent(Course_Type) +
			"&Batch=" + encodeURIComponent(Batch) +
			"&Status=" + encodeURIComponent(Status);

		let link = document.createElement("a");
		link.href = url;
		document.body.appendChild(link);
		link.click();
		document.body.removeChild(link);
	});

	let admissionTable;

	$(document).ready(function () {

		admissionTable = $('#Admission_Report_Table').DataTable({
			scrollX: true,
			pageLength: 25,
			lengthMenu: [10, 25, 50, 100],
			ordering: true,
			searching: true,
			autoWidth: false,

			dom: '<"row mb-3"<"col-md-6"l><"col-md-6 text-end"f>>' +
				'<"row"<"col-sm-12"tr>>' +
				'<"row mt-3"<"col-md-5"i><"col-md-7 text-end"p>>',

			language: {
				emptyTable: "Please click View to load admission data"
			}
		});

	});


	function loadAdmissionReport() {

		let Department = $("#Department").val();
		let Course_Type = $("#Course_Type").val();
		let Batch = $("#Batch").val();
		let Admission_Date = $("#Admission_Date").val();

		if (!Department || !Course_Type || !Batch || !Admission_Date) {
			swal("Warning", "Please select all filters", "warning");
			return;
		}

		$.ajax({
			url: baseurl + "Reports/Get_Admission_Date_Wise_Students_Admin",
			type: "POST",
			dataType: "json",
			data: {
				Department: Department,
				Course_Type: Course_Type,
				Batch: Batch,
				Admission_Date: Admission_Date
			},

			beforeSend: function () {
				$("#View_Admission_Report").prop("disabled", true);
			},

			success: function (response) {

				$("#View_Admission_Report").prop("disabled", false);

				if ($.fn.DataTable.isDataTable('#Admission_Report_Table')) {
					$('#Admission_Report_Table').DataTable().clear().destroy();
				}

				let tbody = $("#Admission_Report_Table tbody");
				tbody.empty();

				if (!response.status || response.data.length === 0) {
					swal("Info", "No Admission Records Found", "info");
					$("#Admission_Details_downloadExcel").prop("disabled", true);
					return;
				}

				$("#Admission_Details_downloadExcel").prop("disabled", false);
				let i = 1;

				$.each(response.data, function (index, row) {

					tbody.append(`
    <tr>
        <td>${i++}</td>
        <td>${row.Application_No || ''}</td>
        <td>${row.Admission_No || ''}</td>
        <td>${row.Roll_No || ''}</td>
        <td>${row.Name || ''}</td>
        <td>${row.Course || ''}</td>
        <td>${row.Batch || ''}</td>
        <td>${row.Aadhaar_No || ''}</td>
        <td>${row.Student_Mobile || ''}</td>
        <td>${row.Student_Email || ''}</td>
        <td>
    <button class="info-icon-btn student-info-btn"
        data-createdby="${row.CreatedBy || ''}"
        data-createdtime="${row.CreatedTime || ''}"
        data-updatedby="${row.UpdatedBy || ''}"
        data-updatedtime="${row.UpdatedTime || ''}">
        <i class="fa-solid fa-info"></i>
    </button>
</td>
    </tr>
`);
				});

				admissionTable = $('#Admission_Report_Table').DataTable({
					scrollX: true,
					pageLength: 25,
					destroy: true,
					lengthMenu: [10, 25, 50, 100],
					ordering: true,
					searching: true,
					responsive: true,
					autoWidth: false,

					dom: '<"row mb-3"<"col-md-6"l><"col-md-6 text-end"f>>' +
						'<"row"<"col-sm-12"tr>>' +
						'<"row mt-3"<"col-md-5"i><"col-md-7 text-end"p>>',

					language: {
						emptyTable: "No admission data available"
					}
				});

			},

			error: function () {
				$("#View_Admission_Report").prop("disabled", false);
				swal("Error", "Something went wrong", "error");
			}
		});
	}


	$("#View_Admission_Report").on("click", function () {
		loadAdmissionReport();
	});

	$("#Admission_Details_downloadExcel").on("click", function () {

		let Department = $("#Department").val();
		let Course_Type = $("#Course_Type").val();
		let Batch = $("#Batch").val();
		let Admission_Date = $("#Admission_Date").val();

		if (!Department || !Course_Type || !Batch || !Admission_Date) {
			alert("Please select all fields");
			return;
		}

		let url =
			baseurl +
			"Reports/Admission_Details_Excel" +
			"?Department=" + encodeURIComponent(Department) +
			"&Course_Type=" + encodeURIComponent(Course_Type) +
			"&Batch=" + encodeURIComponent(Batch) +
			"&Admission_Date=" + encodeURIComponent(Admission_Date);

		window.location.href = url;
	});




	$(document).ready(function () {

		$.ajax({
			url: baseurl + "Reports/Get_Scholarship_Type",
			type: "POST",
			dataType: "json",
			success: function (response) {

				if (response.status) {

					let dropdown = $("#Scholorship_Type");
					dropdown.empty();

					$.each(response.data, function (key, value) {
						dropdown.append(
							'<option value="' + value.Type + '">' + value.Type + '</option>'
						);
					});
				}
			}
		});

	});

	let concessionTable;


	$(document).ready(function () {

		$("#Status").val("Active").trigger("change");

		studentTable = $('#View_concession_Report_Table').DataTable({
			scrollX: true,
			pageLength: 25,
			lengthMenu: [10, 25, 50, 100],
			ordering: true,
			searching: true,
			responsive: true,
			autoWidth: false,

			dom: '<"row mb-3"<"col-md-6"l><"col-md-6 text-end"f>>' +
				'<"row"<"col-sm-12"tr>>' +
				'<"row mt-3"<"col-md-5"i><"col-md-7 text-end"p>>',

			language: {
				emptyTable: "Please click View to load data"
			}
		});

	});

	function View_concession_Report() {

		let Department = $("#Department").val();
		let Course_Type = $("#Course_Type").val();
		let Batch = $("#Batch").val();
		let Semester = $("#Semester").val();
		let Scholorship_Type = $("#Scholorship_Type").val();

		if (!Department || !Course_Type || !Batch || !Semester || !Scholorship_Type) {
			swal("Warning", "Please select all filters", "warning");
			return;
		}

		$.ajax({
			url: baseurl + "Reports/Get_Scholarship_Student_List",
			type: "POST",
			dataType: "json",
			data: {
				Department,
				Course_Type,
				Batch,
				Semester,
				Scholorship_Type
			},

			beforeSend: function () {
				$("#View_concession_Report").prop("disabled", true);
			},

			success: function (response) {

				$("#View_concession_Report").prop("disabled", false);

				let table = $('#View_concession_Report_Table');

				if ($.fn.DataTable.isDataTable(table)) {
					table.DataTable().clear().destroy();
				}

				let tbody = table.find("tbody");
				tbody.empty();

				if (!response.status || response.data.length === 0) {
					swal("Info", "No Admission Records Found", "info");
					$("#Student_Concession_downloadExcel").prop("disabled", true);
					return;
				}

				$("#Student_Concession_downloadExcel").prop("disabled", false);

				let i = 1;

				$.each(response.data, function (index, row) {

					tbody.append(`
        <tr>
            <td>${i++}</td>
            <td>${row.Roll_No || ''}</td>
            <td>${row.Student_ID || ''}</td>
            <td>${row.Name || ''}</td>
            <td>${row.Course || ''}</td>
            <td>${row.Scholarship_Type || ''}</td>
            <td>${row.Department || ''}</td>
            <td>${row.Semester || ''}</td>
            <td style="white-space:normal;">${row.Scholarship_Remarks || ''}</td>
            <td class="text-right">
                ${row.Charity_Amount ? parseFloat(row.Charity_Amount).toFixed(2) : '0.00'}
            </td>
        </tr>
    `);
				});

				$('#View_concession_Report_Table').DataTable({
					scrollX: true,
					pageLength: 25,
					destroy: true,
					lengthMenu: [10, 25, 50, 100],
					ordering: true,
					searching: true,
					responsive: true,
					autoWidth: false,

					dom: '<"row mb-3"<"col-md-6"l><"col-md-6 text-end"f>>' +
						'<"row"<"col-sm-12"tr>>' +
						'<"row mt-3"<"col-md-5"i><"col-md-7 text-end"p>>',

					language: {
						emptyTable: "No data available in table"
					}
				});
			},

			error: function () {
				$("#View_concession_Report").prop("disabled", false);
				swal("Error", "Something went wrong", "error");
			}
		});
	}

	$("#View_concession_Report").on("click", View_concession_Report);


	$("#Student_Concession_downloadExcel").on("click", function () {

		let Department = $("#Department").val();
		let Course_Type = $("#Course_Type").val();
		let Batch = $("#Batch").val();
		let Semester = $("#Semester").val();
		let Scholorship_Type = $("#Scholorship_Type").val();

		if (!Department || !Course_Type || !Batch || !Semester || !Scholorship_Type) {
			alert("Please select all filters");
			return;
		}

		let url =
			baseurl +
			"Reports/Concession_Report_Excel" +
			"?Department=" + encodeURIComponent(Department) +
			"&Course_Type=" + encodeURIComponent(Course_Type) +
			"&Batch=" + encodeURIComponent(Batch) +
			"&Semester=" + encodeURIComponent(Semester) +
			"&Scholorship_Type=" + encodeURIComponent(Scholorship_Type);

		window.location.href = url;
	});



	$(document).ready(function () {

		$.ajax({
			url: baseurl + "Reports/Get_Government_Scholarship_Type",
			type: "POST",
			dataType: "json",
			success: function (response) {

				if (response.status) {

					let dropdown = $("#Government_Scholarship");
					dropdown.empty();
					dropdown.append('<option value="">Select</option>');

					$.each(response.data, function (key, value) {
						dropdown.append(
							'<option value="' + value.Type + '">' + value.Type + '</option>'
						);
					});
				}
			}
		});


		$.ajax({
			url: baseurl + "Reports/Get_Charity_Scholarship_Type",
			type: "POST",
			dataType: "json",
			success: function (response) {

				if (response.status) {

					let dropdown = $("#Charity_Scholarship");
					dropdown.empty();
					dropdown.append('<option value="">Select</option>');

					$.each(response.data, function (key, value) {
						dropdown.append(
							'<option value="' + value.Type + '">' + value.Type + '</option>'
						);
					});
				}
			}
		});



		$.ajax({
			url: baseurl + "Reports/Get_Management_Scholarship_Type",
			type: "POST",
			dataType: "json",
			success: function (response) {

				if (response.status) {

					let dropdown = $("#Management_Scholarship");
					dropdown.empty();
					dropdown.append('<option value="">Select</option>');

					$.each(response.data, function (key, value) {
						dropdown.append(
							'<option value="' + value.Type + '">' + value.Type + '</option>'
						);
					});
				}
			}
		});

	});


	let ScholarshipTsble;

	$(document).ready(function () {

		$("#Status").val("Active").trigger("change");

		studentTable = $('#Scholarship_Table').DataTable({
			scrollX: true,
			pageLength: 25,
			lengthMenu: [10, 25, 50, 100],
			ordering: true,
			searching: true,
			responsive: true,
			autoWidth: false,

			dom: '<"row mb-3"<"col-md-6"l><"col-md-6 text-end"f>>' +
				'<"row"<"col-sm-12"tr>>' +
				'<"row mt-3"<"col-md-5"i><"col-md-7 text-end"p>>',

			language: {
				emptyTable: "Please click View to load data"
			}
		});

	});


	function loadScholarshipList() {

		let Department = $("#Department").val();
		let Course_Type = $("#Course_Type").val();
		let Batch = $("#Batch").val();
		let Government_Scholarship = $("#Government_Scholarship").val();
		let Charity_Scholarship = $("#Charity_Scholarship").val();
		let Management_Scholarship = $("#Management_Scholarship").val();

		if (!Department || !Course_Type || !Batch) {
			swal("Warning", "Please select required filters", "warning");
			return;
		}


		if (!Government_Scholarship ||
			!Charity_Scholarship ||
			!Management_Scholarship) {

			swal("Warning", "Please select Government, Charity and Management Scholarship", "warning");
			return;
		}

		$.ajax({
			url: baseurl + "Reports/Scholarship_Student_List",
			type: "POST",
			dataType: "json",
			data: {
				Department: Department,
				Course_Type: Course_Type,
				Batch: Batch,
				Government_Scholarship: Government_Scholarship,
				Charity_Scholarship: Charity_Scholarship,
				Management_Scholarship: Management_Scholarship
			},

			beforeSend: function () {
				$("#View_Scholarship_List").prop("disabled", true);
			},

			success: function (response) {

				$("#View_Scholarship_List").prop("disabled", false);

				if ($.fn.DataTable.isDataTable('#Scholarship_Table')) {
					$('#Scholarship_Table').DataTable().clear().destroy();
				}

				let tbody = $("#Scholarship_Table tbody");
				tbody.empty();

				if (!response.status || response.data.length === 0) {
					swal("Info", "No Admission Records Found", "info");
					$("#Scholarship_downloadExcel").prop("disabled", true);
					return;
				}

				$("#Scholarship_downloadExcel").prop("disabled", false);


				let i = 1;

				$.each(response.data, function (index, row) {

					tbody.append(`
					<tr>
						<td>${i++}</td>
						<td>${row.Roll_No || ''}</td>
						<td>${row.Student_ID || ''}</td>
						<td>${row.Name || ''}</td>
						<td>${row.Department || ''}</td>
						<td>${row.Course || ''}</td>
						<td>${row.Goverment_Scholarship || ''}</td>
						<td>${row.Management_Scholarship || ''}</td>
						<td>${row.Charity_Scholarship || ''}</td>
						<td class="text-right">
							${row.Charity_Amount ? parseFloat(row.Charity_Amount).toFixed(2) : '0.00'}
						</td>
					</tr>
				`);
				});

				$('#Scholarship_Table').DataTable({
					scrollX: true,
					pageLength: 25,
					lengthMenu: [10, 25, 50, 100],
					ordering: true,
					searching: true,
					responsive: true,
					autoWidth: false,
					destroy: true,
					dom:
						'<"row mb-3"<"col-md-6"l><"col-md-6 text-end"f>>' +
						'<"row"<"col-sm-12"tr>>' +
						'<"row mt-3"<"col-md-5"i><"col-md-7 text-end"p>>',
					language: {
						emptyTable: "No data available in table"
					}
				});
			},

			error: function () {
				$("#View_Scholarship_List").prop("disabled", false);
				swal("Error", "Something went wrong", "error");
			}
		});
	}

	$("#View_Scholarship_List").on("click", function () {
		loadScholarshipList();
	});

	$("#Scholarship_downloadExcel").on("click", function () {

		let Department = $("#Department").val();
		let Course_Type = $("#Course_Type").val();
		let Batch = $("#Batch").val();

		let Government_Scholarship = $("#Government_Scholarship").val();
		let Charity_Scholarship = $("#Charity_Scholarship").val();
		let Management_Scholarship = $("#Management_Scholarship").val();

		if (
			!Department ||
			!Course_Type ||
			!Batch ||
			!Government_Scholarship ||
			!Charity_Scholarship ||
			!Management_Scholarship
		) {
			alert("Please select all fields");
			return;
		}

		let url =
			baseurl +
			"Reports/Scholarship_Student_Excel" +
			"?Department=" +
			encodeURIComponent(Department) +
			"&Course_Type=" +
			encodeURIComponent(Course_Type) +
			"&Batch=" +
			encodeURIComponent(Batch) +
			"&Government_Scholarship=" +
			encodeURIComponent(Government_Scholarship) +
			"&Charity_Scholarship=" +
			encodeURIComponent(Charity_Scholarship) +
			"&Management_Scholarship=" +
			encodeURIComponent(Management_Scholarship);

		window.location.href = url;
	});

	let staffTable;

	$(document).ready(function () {

		staffTable = $('#Staff_Table').DataTable({
			scrollX: true,
			pageLength: 25,
			lengthMenu: [10, 25, 50, 100],
			ordering: true,
			searching: true,
			responsive: true,
			autoWidth: false,

			dom: '<"row mb-3"<"col-md-6"l><"col-md-6 text-end"f>>' +
				'<"row"<"col-sm-12"tr>>' +
				'<"row mt-3"<"col-md-5"i><"col-md-7 text-end"p>>',

			language: {
				emptyTable: "Please click View to load data"
			}
		});

	});

	function View_Staff() {

		$.ajax({
			url: baseurl + "Reports/Get_Faculty_List",
			type: "POST",
			dataType: "json",

			beforeSend: function () {
				$("#View_Staff").prop("disabled", true);
			},

			success: function (response) {

				$("#View_Staff").prop("disabled", false);

				if ($.fn.DataTable.isDataTable('#Staff_Table')) {
					$('#Staff_Table').DataTable().clear().destroy();
				}

				let tbody = $("#Staff_Table tbody");
				tbody.empty();


				if (!response.status || response.data.length === 0) {
					swal("Info", "No Admission Records Found", "info");
					$("#Staff_Details_downloadExcel").prop("disabled", true);
					return;
				}

				$("#Staff_Details_downloadExcel").prop("disabled", false);

				let i = 1;

				$.each(response.data, function (index, row) {

					let isActiveBadge = '';

					if (row.IsActive === 'Yes') {
						isActiveBadge = `<span class="badge bg-success text-white">Active</span>`;
					} else if (row.IsActive === 'No') {
						isActiveBadge = `<span class="badge bg-danger text-white">InActive</span>`;
					} else {
						isActiveBadge = row.IsActive || '';
					}

					tbody.append(`
                    <tr>
                        <td>${i++}</td>
                        <td>${row.Faculty_ID || ''}</td>
                        <td>${row.FirstName || ''} ${row.LastName || ''}</td>
                        <td>${row.Department || ''}</td>
                        <td>${row.Designation || ''}</td>
                        <td>${row.MobileNo || ''}</td>
                        <td>${row.Email || ''}</td>
                        <td>${row.Status || ''}</td>
                        <td>${isActiveBadge || ''}</td>
                    </tr>
                `);

				});

				$('#Staff_Table').DataTable({
					scrollX: true,
					pageLength: 25,
					lengthMenu: [10, 25, 50, 100],
					ordering: true,
					searching: true,
					responsive: true,
					autoWidth: false,
					destroy: true,
					dom:
						'<"row mb-3"<"col-md-6"l><"col-md-6 text-end"f>>' +
						'<"row"<"col-sm-12"tr>>' +
						'<"row mt-3"<"col-md-5"i><"col-md-7 text-end"p>>',
					language: {
						emptyTable: "No data available in table"
					}
				});
			},

			error: function () {
				$("#View_Staff").prop("disabled", false);
				swal("Error", "Something went wrong", "error");
			}
		});
	}
	$("#View_Staff").on("click", function () {
		View_Staff();
	});

	$("#Staff_Details_downloadExcel").on("click", function () {

		let Status = $("#All").val();

		if (!Status) {
			alert("Please select Value");
			return;
		}

		let url =
			baseurl +
			"Reports/Staff_List_Excel" +
			"?Status=" +
			encodeURIComponent(Status);

		window.location.href = url;
	});


	let ViewStatusTable;

	$(document).ready(function () {

		ViewStatusTable = $('#View_Status_Table').DataTable({
			scrollX: true,
			pageLength: 25,
			lengthMenu: [10, 25, 50, 100],
			ordering: true,
			searching: true,
			responsive: true,
			autoWidth: false,

			dom: '<"row mb-3"<"col-md-6"l><"col-md-6 text-end"f>>' +
				'<"row"<"col-sm-12"tr>>' +
				'<"row mt-3"<"col-md-5"i><"col-md-7 text-end"p>>',

			language: {
				emptyTable: "Please click View to load data"
			}
		});

	});

	function View_Status() {

		let Status = $("#Status").val();

		$.ajax({
			url: baseurl + "Reports/Get_Faculty_Status",
			type: "POST",
			dataType: "json",
			data: { Status: Status },

			beforeSend: function () {
				$("#View_Status").prop("disabled", true);
			},

			success: function (response) {

				$("#View_Status").prop("disabled", false);

				if ($.fn.DataTable.isDataTable('#View_Status_Table')) {
					$('#View_Status_Table').DataTable().clear().destroy();
				}

				let tbody = $("#View_Status_Table tbody");
				tbody.empty();

				if (!response.status || response.data.length === 0) {
					swal("Info", "No Staff Records Found", "info");
					$("#View_Status_downloadExcel").prop("disabled", true);
					return;
				}

				$("#View_Status_downloadExcel").prop("disabled", false);

				let i = 1;

				$.each(response.data, function (index, row) {

					let isActiveBadge = '';

					if (row.IsActive === 'Yes') {
						isActiveBadge = `<span class="badge bg-success text-white">Active</span>`;
					} else if (row.IsActive === 'No') {
						isActiveBadge = `<span class="badge bg-danger text-white">InActive</span>`;
					}

					tbody.append(`
                    <tr>
                        <td>${i++}</td>
                        <td>${row.Faculty_ID || ''}</td>
                        <td>${row.FirstName || ''} ${row.LastName || ''}</td>
                        <td>${row.Department || ''}</td>
                        <td>${row.Designation || ''}</td>
                        <td>${row.MobileNo || ''}</td>
                        <td>${row.Email || ''}</td>
                        <td>${row.Status || ''}</td>
                        <td>${isActiveBadge}</td>
                    </tr>
                `);

				});

				$('#View_Status_Table').DataTable({
					scrollX: true,
					pageLength: 25,
					destroy: true,
					lengthMenu: [10, 25, 50, 100],
					ordering: true,
					searching: true,
					responsive: true,
					autoWidth: false,

					dom: '<"row mb-3"<"col-md-6"l><"col-md-6 text-end"f>>' +
						'<"row"<"col-sm-12"tr>>' +
						'<"row mt-3"<"col-md-5"i><"col-md-7 text-end"p>>',

					language: {
						emptyTable: "No data available in table"
					}
				});
			},

			error: function () {
				$("#View_Status").prop("disabled", false);
				swal("Error", "Something went wrong", "error");
			}
		});
	}

	$("#View_Status").on("click", function () {
		View_Status();
	});

	$("#Hostel_Student_View_Btn").on("click", function () {

		let emptyFields = [];

		let Course_Type = $("#Course_Type").val();
		let Batch = $("#Batch").val();

		if (!Course_Type) emptyFields.push("Course Type");
		if (!Batch) emptyFields.push("Batch");

		if (emptyFields.length > 0) {
			showToastList(emptyFields);
			return;
		}

		$("#Hostel_Student_downloadExcel").prop("disabled", true);

		$.ajax({
			url: baseurl + "Reports/Get_Hostel_Student_Report",
			type: "POST",
			dataType: "json",
			data: { Course_Type, Batch },

			success: function (res) {

				if (!res.status || res.data.length === 0) {
					showToastList(["No data found"]);
					return;
				}

				// Destroy existing table
				if ($.fn.DataTable.isDataTable("#Hostel_Student_Table")) {
					$("#Hostel_Student_Table").DataTable().clear().destroy();
				}

				$("#Hostel_Student_Table").DataTable({

					data: res.data,
					scrollX: true,
					pageLength: 25,
					ordering: false,
					destroy: true,

					columns: [
						{
							data: null,
							render: function (data, type, row, meta) {
								return meta.row + 1;
							}
						},
						{ data: "Application_No", defaultContent: "-" },
						{ data: "Admission_No", defaultContent: "-" },
						{ data: "Roll_No", defaultContent: "-" },
						{ data: "Name", defaultContent: "-" },
						{ data: "Course", defaultContent: "-" },
						{ data: "Batch", defaultContent: "-" },
						{ data: "Aadhaar_No", defaultContent: "-" },
						{ data: "Student_Mobile", defaultContent: "-" },
						{ data: "Student_Email", defaultContent: "-" }
					],

					rowGroup: {
						dataSrc: "Department"
					}
				});

				$("#Hostel_Student_downloadExcel").prop("disabled", false);
			}
		});

	});
});

$(document).ready(function () {

	if ($("#Page_Name").val() !== "Transfer_Page") return;


	var table = $('#Student_List_Table').DataTable({
		responsive: true,
		autoWidth: false,
		destroy: true
	});


	loadTransactionGroups();


	$("#Save_Group").on("click", function () {

		let Group_Name = $("#Group_Name").val();
		let Transaction_Type = $("#Transaction_Type").val();

		if (!Group_Name || !Transaction_Type) {
			swal("Warning", "Please fill all fields", "warning");
			return;
		}

		$.ajax({
			url: baseurl + "Reports/Add_Transaction_Group",
			type: "POST",
			dataType: "json",
			data: {
				Group_Name: Group_Name,
				Transaction_Type: Transaction_Type
			},
			success: function (res) {

				if (res.status) {

					swal("Success!", "Saved Successfully", "success")
						.then(function () {
							$("#Group_Name").val('');
							$("#Transaction_Type").val('');
							loadTransactionGroups();
						});

				} else {
					swal("Error!", "Something went wrong", "error");
				}
			},
			error: function () {
				swal("Error!", "Server Error", "error");
			}
		});

	});


	function loadTransactionGroups() {

		$.ajax({
			url: baseurl + "Reports/Get_Transaction_Group_List",
			type: "GET",
			dataType: "json",
			success: function (res) {

				table.clear();

				if (res.status && res.data.length > 0) {

					let i = 1;

					$.each(res.data, function (index, row) {

						table.row.add([
							i++,
							row.Group_Name,
							row.Transaction_Type,
							row.CreatedTime,
							`<i class="fa fa-trash delete-icon" data-id="${row.TG_ID}"></i>`
						]);

					});

				}

				table.draw();
			}
		});

	}


	$('#Student_List_Table').on('click', '.delete-icon', function () {

		let TG_ID = $(this).data('id');

		swal({
			title: "Are you sure?",
			text: "This record will be deleted!",
			icon: "warning",
			buttons: true,
			dangerMode: true,
		})
			.then((willDelete) => {

				if (willDelete) {

					$.ajax({
						url: baseurl + "Reports/Delete_Transaction_Group",
						type: "POST",
						dataType: "json",
						data: { TG_ID: TG_ID },
						success: function (res) {

							if (res.status) {

								swal("Deleted!", "Record removed successfully", "success")
									.then(function () {
										loadTransactionGroups();
									});

							} else {
								swal("Error!", "Delete failed", "error");
							}
						},
						error: function () {
							swal("Error!", "Server error", "error");
						}
					});

				}

			});

	});

});
