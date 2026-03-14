$(document).ready(function () {
	var Today = new Date();
	var Day = ("0" + Today.getDate()).slice(-2);
	var Month = ("0" + (Today.getMonth() + 1)).slice(-2);
	var Year = Today.getFullYear();
	var CurrentDate = Year + "-" + Month + "-" + Day;

	$("#AdmissionDate").val(CurrentDate);

	$("#Student_List_View_Btn").on("click", function () {
		var Department = $("#Department").val();
		var Course_Type = $("#Course_Type").val();
		var Batch = $("#Batch").val();
		var Course = $("#Course").val();
		var Section = $("#Section").val();
		var Semester = $("#Semester").val();

		$.ajax({
			url: baseurl + "Admission/Student_List",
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
				var Student_List = ResponseData.Student_List;

				if (Student_List.Icon === "Error") {
					swal({
						type: "info",
						text: Student_List.Message,
						confirmButtonColor: "#3085d6",
					});

					$("#Student_List_Container").hide();
				} else {
					if ($.fn.DataTable.isDataTable("#Student_List_Table")) {
						$("#Student_List_Table").DataTable().clear().destroy();
					}

					$("#Student_List_Table tbody").empty();
					$("#Student_List_Container").show();

					var i = 1;
					Student_List.forEach(function (row) {
						let Badge = "";
						if (row.Admission_Status == "Approved") {
							Badge = '<span class="badge badge-success">Yes</span>';
						} else if (row.Admission_Status == "Pending") {
							Badge = '<span class="badge badge-danger">Pending</span>';
						} else {
							Badge =
								'<span class="badge badge-secondary">' +
								row.Admission_Status +
								"</span>";
						}

						let EditIcon =
							'<form action="' +
							baseurl +
							'Admission/Student" method="post" style="display:inline;">' +
							'<input type="hidden" name="Student_ID" value="' +
							row.Student_ID +
							'">' +
							'<input type="hidden" name="Department" value="' +
							row.Department +
							'">' +
							'<input type="hidden" name="Course_Type" value="' +
							row.Course_Type +
							'">' +
							'<input type="hidden" name="Batch" value="' +
							row.Batch +
							'">' +
							'<input type="hidden" name="Course" value="' +
							row.Course_Code +
							'">' +
							'<input type="hidden" name="Section" value="' +
							row.Section +
							'">' +
							'<button type="submit" class="button btn-sm btn-info">Pay Fees</button>' +
							"</form>";

						$("#Student_List_Table tbody").append(`
                        <tr>
                            <td>${i++}</td>
                            <td>${row.Student_ID}</td>
                            <td>${row.FirstName} ${row.Last_Name ?? ""}</td>
                            <td>${row.Department}</td>
                            <td>${row.Course}</td>
                            <td>${Badge}</td>
							<td>${EditIcon}</td>
                        </tr>
                    `);
					});

					$("#Student_List_Table").DataTable({
						pageLength: 10,
						responsive: true,
						searching: true,
						ordering: true,
						order: [[0, "asc"]],
					});
				}
			},
		});
	});

	$("#Bank_Name").on("change", function () {
		if ($(this).val() === "Other") {
			$("#Other_Bank_Wrap").removeClass("d-none");
		} else {
			$("#Other_Bank_Wrap").addClass("d-none");
			$("#Other_Bank_Name").val("");
		}
	});

	$(document).ready(function () {
		$.ajax({
			url: baseurl + "Master/Bank",
			type: "POST",
			success: function (response) {
				var ResponseData = JSON.parse(response);
				var Bank_Details = ResponseData.Bank_Details;

				$("#Bank_Name").empty();

				$("#Bank_Name").append(`<option value="">Select Bank</option>`);

				Bank_Details.forEach(function (item) {
					$("#Bank_Name").append(
						`<option value="${item.Bank}">${item.Bank}</option>`,
					);
				});
			},
		});

		// Initialize Select2
		$("#Bank_Name").select2({
			theme: "default",
			width: "100%",
		});

		// Payment Mode change
		$("#Payment_Mode").on("change", function () {
			const mode = $(this).val();

			if (mode === "UPI" || mode === "Bank") {
				$(".payment-extra").removeClass("d-none");
				$("#Transaction_Date").prop("readonly", false);
			} else if (mode === "Cash") {
				$("#Transaction_Date").prop("readonly", false);
			} else {
				$(".payment-extra").addClass("d-none");
				$("#Other_Bank_Wrap").addClass("d-none");

				$("#Transaction_ID").val("");
				$("#Bank_Name").val(null).trigger("change");
				$("#Other_Bank_Name").val("");
			}
		});

		// Bank change
		$("#Bank_Name").on("change", function () {
			if ($(this).val() === "Other") {
				$("#Other_Bank_Wrap").removeClass("d-none");
			} else {
				$("#Other_Bank_Wrap").addClass("d-none");
				$("#Other_Bank_Name").val("");
			}
		});
	});

	let txnTimer = null;

	$("#Transaction_ID").on("keyup", function () {
		clearTimeout(txnTimer);

		let txnId = $(this).val().trim();

		if (txnId.length < 5) {
			$("#txn_error").addClass("d-none");
			$("#Pay_Button").prop("disabled", false);
			return;
		}

		txnTimer = setTimeout(function () {
			$.ajax({
				url: baseurl + "Fees/check_Transaction_Id",
				type: "POST",
				dataType: "json",
				data: { Transaction_ID: txnId },
				success: function (res) {
					if (res.exists === true) {
						$("#txn_error").removeClass("d-none");
						$("#Pay_Button").prop("disabled", true);
					} else {
						$("#txn_error").addClass("d-none");
						$("#Pay_Button").prop("disabled", false);
					}
				},
			});
		}, 400);
	});

	$("#Pay_Button").on("click", function () {
		let emptyFields = [];

		let Student_ID = $("#Admission_No").val();
		let Department = $("#Department").val();
		let Course_Type = $("#Course_Type").val();
		let Course = $("#Course_Code").val();
		let Batch = $("#Batch").val();
		let Studing_Semester = $("#Semester").val();

		let FeesType = $("#Pending_Fees_Type").val();
		let PayAmount = parseFloat($("#Pay_Amount").val()) || 0;
		let PaymentMode = $("#Payment_Mode").val();
		let Cash_Collecter = $("#Cash_Collecter").val();

		let BankName = $("#Bank_Name").val();
		let Remarks = $("select[name='Remarks']").val();
		let OtherBankName = $("#Other_Bank_Name").val().trim();
		let TransactionDate = $("#Transaction_Date").val();
		let TransactionID = $("#Transaction_ID").val().trim();

		// Basic validation
		if (!PayAmount || PayAmount <= 0) emptyFields.push("Pay Amount");
		if (!PaymentMode) emptyFields.push("Payment Mode");

		if (PaymentMode !== "Cash") {
			if (!BankName) emptyFields.push("Bank Name");
			if (BankName === "Other" && !OtherBankName) {
				emptyFields.push("Other Bank Name");
			}
			if (!TransactionDate) emptyFields.push("Transaction Date");
			if (!TransactionID) emptyFields.push("Transaction ID");
		}

		if (emptyFields.length > 0) {
			showToastList(emptyFields);
			return false;
		}

		// Resolve final bank name
		let DisplayBankName = "";
		if (PaymentMode !== "Cash") {
			DisplayBankName = BankName === "Other" ? OtherBankName : BankName;
		}

		// Prepare data
		let paymentData = {
			Student_ID,
			Department,
			Course_Type,
			Course,
			Batch,
			Studing_Semester,
			Pending_Fees_Type: FeesType,
			Total_Amount: $("#Total_Amount").val(),
			Pay_Amount: PayAmount.toFixed(2),
			Payment_Mode: PaymentMode,
			Bank_Name: DisplayBankName,
			Transaction_Date: TransactionDate,
			Transaction_ID: TransactionID,
			Cash_Collecter,
			Remarks: Remarks, // ✅ ✅ ADD THIS LINE
		};

		window.paymentData = paymentData;

		// Fill modal
		$("#mStudentID").text(Student_ID);
		$("#mRemarks").text(Remarks);
		$("#mDepartment").text(Department);
		$("#mCourse").text(Course);
		$("#mBatch").text(Batch);
		$("#mSemester").text(Studing_Semester);
		$("#mFeesType").text(FeesType);
		$("#mTotalAmount").text(paymentData.Total_Amount);
		$("#mPayAmount").text(paymentData.Pay_Amount);
		$("#mPaymentMode").text(PaymentMode);
		$("#mCash_Collecter").text(Cash_Collecter);

		// Show / Hide extra payment info
		if (PaymentMode === "Cash") {
			$("#bankRow, #txnDateRow, #txnIdRow").addClass("d-none");
		} else {
			$("#bankRow, #txnDateRow, #txnIdRow").removeClass("d-none");
			$("#mBankName").text(DisplayBankName);
			$("#mTransactionDate").text(TransactionDate);
			$("#mTransactionID").text(TransactionID);
		}

		$("#paymentConfirmModal").modal("show");
	});

	$("#Payment_Mode").on("change", function () {
		let mode = $(this).val();

		if (mode === "Cash") {
			$(".payment-extra").addClass("d-none");
			$("#Other_Bank_Wrap").addClass("d-none");

			$("#Bank_Name").val("").trigger("change");
			$("#Other_Bank_Name").val("");
			$("#Transaction_ID").val("");
		} else {
			$(".payment-extra").removeClass("d-none");
		}
	});

	$("#Bank_Name").on("change", function () {
		if ($(this).val() === "Other") {
			$("#Other_Bank_Wrap").removeClass("d-none");
		} else {
			$("#Other_Bank_Wrap").addClass("d-none");
			$("#Other_Bank_Name").val("");
		}
	});
});

$("#ConfirmPaymentBtn").on("click", function () {
	if (!window.paymentData) {
		swal("Error", "Payment data missing", "error");
		return;
	}

	$.ajax({
		url: baseurl + "Admission/Submit_Payment",
		type: "POST",
		data: window.paymentData,
		dataType: "json",

		success: function (res) {
			if (!res || !res.Payment_Status) {
				swal("Error", "Invalid server response", "error");
				return;
			}

			let ps = res.Payment_Status;

			swal({
				icon: ps.Status === "Success" ? "success" : "error",
				title: ps.Status,
				text: ps.Message,
			}).then(() => {
				if (ps.Status === "Success") {
					$("#paymentConfirmModal").modal("hide");

					// ✅ GET RETURNED DATA
					let data = ps.Data;

					// ✅ REDIRECT WITH PARAMETERS
					window.location.href =
						baseurl +
						"Admission/Student?" +
						"Student_ID=" +
						data.Admission_No +
						"&Department=" +
						encodeURIComponent(data.Department) +
						"&Batch=" +
						encodeURIComponent(data.Batch) +
						"&Course=" +
						encodeURIComponent(data.Course) +
						"&Section=" +
						encodeURIComponent(data.Section);
				}
			});
		},
		error: function () {
			swal("Error", "Server error occurred", "error");
		},
	});
});

$(document).ready(function () {
	const tamilNaduBanks = [
		"State Bank of India",
		"Indian Bank",
		"Indian Overseas Bank",
		"Canara Bank",
		"Union Bank of India",
		"Punjab National Bank",
		"Bank of Baroda",
		"Central Bank of India",
		"Axis Bank",
		"HDFC Bank",
		"ICICI Bank",
		"Karur Vysya Bank",
		"City Union Bank",
		"Tamilnad Mercantile Bank",
		"Laxmi Vilas Bank",
		"Yes Bank",
		"IndusInd Bank",
	];

	// Load banks
	let bankOptions = `<option value="">Select Bank</option>`;
	tamilNaduBanks.forEach((bank) => {
		bankOptions += `<option value="${bank}">${bank}</option>`;
	});
	bankOptions += `<option value="Other">Others</option>`;

	$("#Bank_Name").html(bankOptions);

	// Initialize Select2
	$("#Bank_Name").select2({
		theme: "default",
		width: "100%",
		placeholder: "Select Bank",
		allowClear: true,
	});

	// Payment Mode change
	$("#Payment_Mode").on("change", function () {
		const mode = $(this).val();

		if (mode === "UPI" || mode === "Bank") {
			$(".payment-extra").removeClass("d-none");
			$("#Transaction_Date").prop("readonly", false);
		} else {
			$(".payment-extra").addClass("d-none");
			$("#Other_Bank_Wrap").addClass("d-none");

			$("#Transaction_ID").val("");
			$("#Bank_Name").val(null).trigger("change");
			$("#Other_Bank_Name").val("");
		}
	});

	// Bank change
	$("#Bank_Name").on("change", function () {
		if ($(this).val() === "Other") {
			$("#Other_Bank_Wrap").removeClass("d-none");
		} else {
			$("#Other_Bank_Wrap").addClass("d-none");
			$("#Other_Bank_Name").val("");
		}
	});
});
