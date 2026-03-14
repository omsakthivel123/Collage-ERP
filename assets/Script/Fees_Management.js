$(document).ready(function () {
	let Page_Name = $("#Page_Name").val();

	if (Page_Name == "Fees_Create_Page") {
		$.ajax({
			url: baseurl + "Fees/Course_Type",
			type: "POST",
			success: function (response) {
				var ResponseData = JSON.parse(response);
				var Course_Type_Details = ResponseData.Course_Type_Detail;

				$("#Course_Type").prepend(
					`<option value="">Select Course Type</option>`,
				);

				Course_Type_Details.forEach(function (item) {
					$("#Course_Type").append(
						`<option value="${item.Course_Type}">${item.Course_Type}</option>`,
					);
				});
			},
		});

		$("#Course_Type").on("change", function () {
			let Course_Type = $("#Course_Type").val();

			$.ajax({
				url: baseurl + "Fees/Batch_Detail",
				type: "POST",
				data: {
					Course_Type,
				},
				success: function (response) {
					var ResponseData = JSON.parse(response);

					var Batch_Details = ResponseData.Batch_Details;

					$("#Batch").empty();
					$("#Batch").append(`<option value="">Select Batch</option>`);

					Batch_Details.forEach(function (item) {
						$("#Batch").append(
							`<option value="${item.Batch}">${item.Batch}</option>`,
						);
					});
				},
			});
		});

		$("#Course_Type").on("change", function () {
			var Course_Type = $("#Course_Type").val();

			$.ajax({
				url: baseurl + "Fees/Semester_Details",
				type: "POST",
				data: { Course_Type },

				success: function (response) {
					var ResponseData = JSON.parse(response);

					var Semester_Details = ResponseData.Semester_Details || [];

					$("#Semester").html(`<option value="">Select Semester</option>`);

					Semester_Details.forEach(function (item) {
						$("#Semester").append(
							`<option value="${item.Semester}">${item.Semester}</option>`,
						);
					});
				},
			});
		});
$("#Semester").on("change", function () {
		$.ajax({
			url: baseurl + "Fees/Fees_Type_Details",
			type: "POST",
			success: function (response) {
				var ResponseData = JSON.parse(response);

				var Fees_Type_Detail = ResponseData.Fees_Type_Details;

				$("#Fees_Type").html(`<option value="">Select Type</option>`);

				Fees_Type_Detail.forEach(function (item) {
					$("#Fees_Type").append(
						`<option value="${item.Fees_ID}">${item.Fees_Type}</option>`,
					);
				});
			},
		});
});
		$("#Fees_Type").on("change", function () {
			let Course_Type = $("#Course_Type").val();
			let Batch = $("#Batch").val();
			let Semester = $("#Semester").val();
			let Fees_Type = $("#Fees_Type").val();

			$.ajax({
				url: baseurl + "Fees/Get_Course_Details",
				type: "POST",
				data: { Course_Type, Batch, Semester, Fees_Type },
				success: function (response) {
					var ResponseData = JSON.parse(response);
					var Get_Course_Details = ResponseData.Get_Course_Details;

					let tbody = $("#Fees_Create_Table tbody");
					tbody.empty();

					if (Get_Course_Details.length > 0) {
						$("#Fees_Create_Table_Container").show();

						$.each(Get_Course_Details, function (index, row) {
							let tr = `
        <tr>
            <td style="white-space:nowrap;text-align:center;">${index + 1}</td>

            <td style="white-space:nowrap;text-align:center;">
                ${row.Department}
                <input type="hidden" class="department" value="${
									row.Department
								}">
            </td>

            <td style="white-space:nowrap;text-align:center;">
                ${row.Course}
                <input type="hidden" class="course_code" value="${
									row.Course_Code
								}">
            </td>

            <td style="white-space:nowrap;text-align:center;">
                <input type="number"
                       class="form-control form-control-sm fees-input"
                       style="width:120px;margin:auto;"
                       value="${row.Fees || ""}">
            </td>

           <td style="white-space:nowrap;overflow:hidden;text-overflow:ellipsis;text-align:center;padding:5px;">
                    <a href="javascript:void(0);" data-toggle="popover" data-html="true" data-trigger="click"
                       data-template='<div class="popover custom-popover" role="tooltip"><div class="arrow"></div><h3 class="popover-header"></h3><div class="popover-body"></div></div>'
                       data-content="
                           <strong>Created By:</strong> ${
															row.CreatedBy || "-"
														}<br>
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
                       style="color:#17a2b8;font-size:20px;">
                        <i class="fa fa-info-circle"></i>
                    </a>
                </td>
        </tr>
    `;

							tbody.append(tr);
						});

						$('[data-toggle="popover"]').popover();
					} else {
						$("#Fees_Create_Table_Container").hide();
					}
				},
			});
		});

		$(document).on("keyup", ".fees-input", function () {
			let row = $(this).closest("tr");

			let Fees = $(this).val();
			let Department = row.find(".department").val();
			let Course_Code = row.find(".course_code").val();

			let Course_Type = $("#Course_Type").val();
			let Batch = $("#Batch").val();
			let Semester = $("#Semester").val();
			let Fees_ID = $("#Fees_Type").val();

			$.ajax({
				url: baseurl + "Fees/Update_Fees_Amount",
				type: "POST",
				data: {
					Course_Type,
					Batch,
					Semester,
					Fees_ID,
					Department,
					Course_Code,
					Fees,
				},
			});
		});
	} else if (Page_Name == "Student_Fees_Update_Page") {
		$.ajax({
			url: baseurl + "Approve/Department",
			type: "POST",
			success: function (response) {
				var ResponseData = JSON.parse(response);

				let Department_Details = ResponseData.Department;

				$("#Department").append(`<option value="">Select Department</option>`);

				Department_Details.forEach(function (item) {
					$("#Department").append(
						`<option value="${item.Department}">${item.Department}</option>`,
					);
				});
			},
		});

		$.ajax({
			url: baseurl + "Fees/Course_Type",
			type: "POST",
			success: function (response) {
				var ResponseData = JSON.parse(response);
				var Course_Type_Details = ResponseData.Course_Type_Detail;

				$("#Course_Type").prepend(
					`<option value="">Select Course Type</option>`,
				);

				Course_Type_Details.forEach(function (item) {
					$("#Course_Type").append(
						`<option value="${item.Course_Type}">${item.Course_Type}</option>`,
					);
				});
			},
		});

		$("#Course_Type").on("change", function () {
			let Course_Type = $("#Course_Type").val();

			$.ajax({
				url: baseurl + "Fees/Batch_Detail",
				type: "POST",
				data: {
					Course_Type,
				},
				success: function (response) {
					var ResponseData = JSON.parse(response);

					var Batch_Details = ResponseData.Batch_Details;

					$("#Batch").empty();
					$("#Batch").append(`<option value="">Select Batch</option>`);

					Batch_Details.forEach(function (item) {
						$("#Batch").append(
							`<option value="${item.Batch}">${item.Batch}</option>`,
						);
					});
				},
			});
		});

		$("#Course_Type").on("change", function () {
			var Course_Type = $("#Course_Type").val();

			$.ajax({
				url: baseurl + "Fees/Semester_Details",
				type: "POST",
				data: { Course_Type },

				success: function (response) {
					var ResponseData = JSON.parse(response);

					var Semester_Details = ResponseData.Semester_Details || [];

					$("#Semester").html(`<option value="">Select Semester</option>`);

					Semester_Details.forEach(function (item) {
						$("#Semester").append(
							`<option value="${item.Semester}">${item.Semester}</option>`,
						);
					});
				},
			});
		});
$("#Semester").on("change", function () {
		$.ajax({
			url: baseurl + "Fees/Fees_Type_Details",
			type: "POST",
			success: function (response) {
				var ResponseData = JSON.parse(response);

				var Fees_Type_Detail = ResponseData.Fees_Type_Details;

				$("#Fees_Type").html(`<option value="">Select Type</option>`);

				Fees_Type_Detail.forEach(function (item) {
					$("#Fees_Type").append(
						`<option value="${item.Fees_ID}">${item.Fees_Type}</option>`,
					);
				});
			},
		});
	});
		$("#Fees_Type").on("change", function () {
			let Course_Type = $("#Course_Type").val();
			let Batch = $("#Batch").val();
			let Semester = $("#Semester").val();
			let Fees_Type = $("#Fees_Type").val();

			$.ajax({
				url: baseurl + "Fees/Get_Course_Details",
				type: "POST",
				data: { Course_Type, Batch, Semester, Fees_Type },
				success: function (response) {
					var ResponseData = JSON.parse(response);
					var Get_Course_Details = ResponseData.Get_Course_Details;

					let tbody = $("#Fees_Update_Table tbody");
					tbody.empty();

					if (Get_Course_Details.length > 0) {
						$("#Fees_Update_Table_Container").show();

						$.each(Get_Course_Details, function (index, row) {
							let tr = `
        <tr>
            <td style="white-space:nowrap;text-align:center;">${index + 1}</td>

            <td style="white-space:nowrap;text-align:center;">
                ${row.Department}
                <input type="hidden" class="department" value="${
									row.Department
								}">
            </td>

            <td style="white-space:nowrap;text-align:center;">
                ${row.Course_Code}
                <input type="hidden" class="course_code" value="${
									row.Course_Code
								}">
            </td>

            <td style="white-space:nowrap;text-align:center;">
                <input type="number"
                       class="form-control form-control-sm fees-input"
                       style="width:120px;margin:auto;"
                       value="${row.Fees || ""}" readonly>
            </td>

			 <td style="white-space:nowrap;text-align:center;">
                <button class="button btn-success btn-sm update-fees-btn">Update</button>
            </td>

           <td style="white-space:nowrap;overflow:hidden;text-overflow:ellipsis;text-align:center;padding:5px;">
                    <a href="javascript:void(0);" data-toggle="popover" data-html="true" data-trigger="click"
                       data-template='<div class="popover custom-popover" role="tooltip"><div class="arrow"></div><h3 class="popover-header"></h3><div class="popover-body"></div></div>'
                       data-content="
                           <strong>Created By:</strong> ${
															row.CreatedBy || "-"
														}<br>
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
                       style="color:#17a2b8;font-size:20px;">
                        <i class="fa fa-info-circle"></i>
                    </a>
                </td>
        </tr>
    `;

							tbody.append(tr);
						});

						$('[data-toggle="popover"]').popover();
					} else {
						$("#Fees_Update_Table_Container").hide();
					}
				},
			});
		});

		$(document).on("click", ".update-fees-btn", function () {
			var $row = $(this).closest("tr");

			let Course_Type = $("#Course_Type").val();
			let Batch = $("#Batch").val();
			let Semester = $("#Semester").val();
			let Fees_Type = $("#Fees_Type").val();

			var Department = $row.find(".department").val();
			var Course_Code = $row.find(".course_code").val();
			var Fees = $row.find(".fees-input").val();

			$.ajax({
				url: baseurl + "Fees/Update_Fees_Student",
				type: "POST",
				data: {
					Department,
					Course_Type,
					Batch,
					Course_Code,
					Semester,
					Fees_Type,
					Fees,
				},
				success: function (response) {
					var ResponseData = JSON.parse(response);
					var Update_Fees_Student = ResponseData.Update_Fees_Student;

					if (Update_Fees_Student == "success") {
						swal({
							type: "success",
							title: "Success",
							text: "Fees updated successfully",
						});
					} else if (Update_Fees_Student == "duplicate") {
						swal({
							type: "warning",
							title: "Already Exists",
							text: "Fees already assigned for this student",
						});
					} else {
						swal({
							type: "error",
							title: "Error",
							text: "Something went wrong. Please try again",
						});
					}
				},
			});
		});
	} else if (Page_Name == "Student_Payment_Section_Page") {
		let Student_ID = $("#Student_ID").val();
		let Department = $("#Department").val();
		let Course_Type = $("#Course_Type").val();
		let Batch = $("#Batch").val();
		let Course = $("#Course_Code").val();
		let Section = $("#Section").val();

		$.ajax({
			url: baseurl + "Fees/Student_Fees_Pending_Semester",
			type: "POST",
			data: {
				Student_ID,
				Department,
				Course_Type,
				Course,
				Batch,
				Section,
			},
			success: function (response) {
				let ResponseData = JSON.parse(response);
				let Student_Fees_Pending_Semester =
					ResponseData.Student_Fees_Pending_Semester;

				$("#Fees_Pending_Semester").append(
					`<option value="">Select Semester</option>`,
				);

				Student_Fees_Pending_Semester.forEach(function (item) {
					$("#Fees_Pending_Semester").append(
						`<option value="${item.Semester}">${item.Semester}</option>`,
					);
				});
			},
		});

		$("#Fees_Pending_Semester").on("change", function () {
			let Student_ID = $("#Student_ID").val();
			let Department = $("#Department").val();
			let Course_Type = $("#Course_Type").val();
			let Batch = $("#Batch").val();
			let Course = $("#Course_Code").val();
			let Section = $("#Section").val();
			let Fees_Pending_Semester = $("#Fees_Pending_Semester").val();

			$.ajax({
				url: baseurl + "Fees/Student_Fees_Pending_Fees_Type",
				type: "POST",
				data: {
					Student_ID,
					Department,
					Course_Type,
					Course,
					Batch,
					Section,
					Fees_Pending_Semester,
				},
				success: function (response) {
					let ResponseData = JSON.parse(response);
					let Student_Fees_Pending_Fees_Type =
						ResponseData.Student_Fees_Pending_Fees_Type;

					$("#Pending_Fees_Type").empty();
					$("#Pending_Fees_Type").append(
						`<option value="">Select Fees Type</option>`,
					);

					Student_Fees_Pending_Fees_Type.forEach(function (item) {
						$("#Pending_Fees_Type").append(
							`<option value="${item.Fees_Type}">${item.Fees_Type}</option>`,
						);
					});
				},
			});
		});

		let originalPending = 0;
		let originalPaid = 0;

		$("#Pending_Fees_Type").on("change", function () {
			let data = {
				Student_ID: $("#Student_ID").val(),
				Department: $("#Department").val(),
				Course_Type: $("#Course_Type").val(),
				Course: $("#Course_Code").val(),
				Batch: $("#Batch").val(),
				Section: $("#Section").val(),
				Fees_Pending_Semester: $("#Fees_Pending_Semester").val(),
				Pending_Fees_Type: $(this).val(),
			};

			if (data.Pending_Fees_Type == "Tuition Fee") {
				$("#Concession_Fee_Section").show();
			} else {
				$("#Concession_Fee_Section").hide();
			}

			if (!data.Pending_Fees_Type) return;

			$.ajax({
				url: baseurl + "Fees/Student_Fees_Amount",
				type: "POST",
				data: data,
				dataType: "json",
				success: function (res) {
					if (!res.Student_Fees_Amount || res.Student_Fees_Amount.length === 0)
						return;

					let fee = res.Student_Fees_Amount[0];

					let Total_Amount = parseFloat(fee.Amount) || 0;
					originalPaid = parseFloat(fee.Paid_Amount) || 0;

					let Concession_Amount = 0;

					if (data.Pending_Fees_Type == "Tuition Fee") {
						let Concession_Fees_Details = res.Concession_Student_Fees_Amount;
						if (Concession_Fees_Details && Concession_Fees_Details.length > 0) {
							Concession_Amount =
								parseFloat(Concession_Fees_Details[0].Concession_Amount) || 0;
						}
					}

					originalPending = Math.max(
						Total_Amount - originalPaid - Concession_Amount,
						0,
					);

					$("#Total_Amount").val(Total_Amount.toFixed(2));
					$("#Paid_Amount").val(originalPaid.toFixed(2));
					$("#Pending_Amount").val(originalPending.toFixed(2));
					$("#Pay_Amount").val("");
					$("#Concession_Amount").val(Concession_Amount.toFixed(2));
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


		$("#Pay_Amount").on("input", function () {
			let pay = parseFloat($(this).val()) || 0;

			if (pay < 0) pay = 0;
			if (pay > originalPending) pay = originalPending;

			let newPending = originalPending - pay;
			let newPaid = originalPaid + pay;

			$(this).val(pay);
			$("#Pending_Amount").val(newPending.toFixed(2));
			$("#Paid_Amount").val(newPaid.toFixed(2));
		});

		$("#Pay_Button").on("click", function () {
			let emptyFields = [];

			let Student_ID = $("#Student_ID").val();
			let Department = $("#Department").val();
			let Course_Type = $("#Course_Type").val();
			let Course = $("#Course_Code").val();
			let Batch = $("#Batch").val();
			let Studing_Semester = $("#Semester").val();

			let Semester = $("#Fees_Pending_Semester").val();
			let FeesType = $("#Pending_Fees_Type").val();
			let PayAmount = parseFloat($("#Pay_Amount").val()) || 0;
			let PaymentMode = $("select[name='Payment_Mode']").val();
			let Remarks = $("select[name='Remarks']").val();
			let Cash_Collecter = $("#Cash_Collecter").val();
			let Concession_Amount = $("#Concession_Amount").val();

			let BankName = $("#Bank_Name").val();
			let OtherBankName = $("#Other_Bank_Name").val().trim();
			let TransactionDate = $("#Transaction_Date").val();
			let TransactionID = $("#Transaction_ID").val().trim();

			if (!Fees_Pending_Semester) emptyFields.push("Fees Pending Semester");
			if (!FeesType) emptyFields.push("Pending Fees Type");
			if (!PayAmount) emptyFields.push("Enter Pay Amount");
			if (!PaymentMode) emptyFields.push("Select Payment Mode");
			if (!Remarks) emptyFields.push("Select Payment Remarks");

			if (PaymentMode !== "Cash") {
				if (!BankName) emptyFields.push("Bank Name");
				if (BankName === "Other" && !OtherBankName) {
					emptyFields.push("Other Bank Name");
				}
				if (!TransactionDate) emptyFields.push("Transaction Date");
				if (!TransactionID) emptyFields.push("Transaction ID");
			}

			// Resolve final bank name
			let DisplayBankName = "";
			if (PaymentMode !== "Cash") {
				DisplayBankName = BankName === "Other" ? OtherBankName : BankName;
			}

			if (emptyFields.length > 0) {
				showToastList(emptyFields);
				return false;
			}

			let paymentData = {
				Student_ID: Student_ID,
				Department: Department,
				Course_Type,
				Course: Course,
				Batch: Batch,
				Studing_Semester,
				Fees_Pending_Semester: Semester,
				Pending_Fees_Type: FeesType,
				Total_Amount: $("#Total_Amount").val(),
				Paid_Amount: $("#Paid_Amount").val(),
				Pending_Amount: $("#Pending_Amount").val(),
				Pay_Amount: PayAmount.toFixed(2),
				Payment_Mode: PaymentMode,
				Remarks: Remarks,
				Cash_Collecter: Cash_Collecter,
				Concession_Amount,

				Bank_Name: DisplayBankName,
				Transaction_Date: TransactionDate,
				Transaction_ID: TransactionID,
			};

			window.paymentData = paymentData;

			$("#mStudentID").text(paymentData.Student_ID);
			$("#mDepartment").text(paymentData.Department);
			$("#mCourse").text(paymentData.Course);
			$("#mBatch").text(paymentData.Batch);
			$("#mSemester").text(paymentData.Fees_Pending_Semester);
			$("#mFeesType").text(paymentData.Pending_Fees_Type);
			$("#mTotalAmount").text(paymentData.Total_Amount);
			$("#mPendingAmount").text(paymentData.Pending_Amount);
			$("#mPayAmount").text(paymentData.Pay_Amount);
			$("#mPaymentMode").text(paymentData.Payment_Mode);
			$("#mRemarks").text(paymentData.Remarks);
			$("#mCash_Collecter").text(paymentData.Cash_Collecter);
			$("#mConcession_Amount").text(paymentData.Concession_Amount);
			// Show / Hide extra payment info
			if (PaymentMode == "Cash" || PaymentMode == "Cash") {
				$("#bankRow, #txnDateRow, #txnIdRow").addClass("d-none");
			} else {
				$("#bankRow, #txnDateRow, #txnIdRow").removeClass("d-none");
				$("#mBankName").text(DisplayBankName);
				$("#mTransactionDate").text(TransactionDate);
				$("#mTransactionID").text(TransactionID);
			}

			$("#paymentConfirmModal").modal("show");
		});

		// $("#ConfirmPaymentBtn").on("click", function () {
		// 	if (!window.paymentData) return;

		// 	$.ajax({
		// 		url: baseurl + "Fees/Submit_Payment",
		// 		type: "POST",
		// 		data: window.paymentData,
		// 		success: function (response) {
		// 			let ResponseData = JSON.parse(response);
		// 			let Payment_Status = ResponseData.Payment_Status;

		// 			if (Payment_Status.Status === "Success") {
		// 				swal({
		// 					type: "success",
		// 					title: "Success",
		// 					text: Payment_Status.Message,
		// 				}).then(() => {
		// 					$("#paymentConfirmModal").modal("hide");
		// 					location.reload();
		// 				});
		// 			} else {
		// 				swal({
		// 					type: "error",
		// 					title: "Failed",
		// 					text: Payment_Status.Message,
		// 				});
		// 			}
		// 		},
		// 	});
		// });

		// $("#ConfirmPaymentBtn").on("click", function () {
		// 	if (!window.paymentData) return;

		// 	$(this).prop("disabled", true);

		// 	$.ajax({
		// 		url: baseurl + "Fees/Submit_Payment",
		// 		type: "POST",
		// 		data: window.paymentData,
		// 		success: function (response) {
		// 			let ResponseData = JSON.parse(response);
		// 			let Payment_Status = ResponseData.Payment_Status;

		// 			if (Payment_Status.Status === "Success") {
		// 				swal({
		// 					type: "success",
		// 					title: "Success",
		// 					text: Payment_Status.Message,
		// 				}).then(() => {
		// 					$("#paymentConfirmModal").modal("hide");
		// 					window.location.href = baseurl + "Fees/Student";
		// 				});
		// 			} else {
		// 				swal({
		// 					type: "error",
		// 					title: "Failed",
		// 					text: Payment_Status.Message,
		// 				});
		// 				$("#ConfirmPaymentBtn").prop("disabled", false);
		// 			}
		// 		},
		// 		error: function () {
		// 			$("#ConfirmPaymentBtn").prop("disabled", false);
		// 		},
		// 	});
		// });


	$("#ConfirmPaymentBtn").on("click", function () {

    let btn = $(this);
    btn.prop("disabled", true);

    if (!window.paymentData) {
        btn.prop("disabled", false);
        return;
    }

    $.ajax({
        url: baseurl + "Fees/Submit_Payment",
        type: "POST",
        data: window.paymentData,
        success: function (response) {

            btn.prop("disabled", false);

            let ResponseData = JSON.parse(response);

            if (ResponseData.Payment_Status.Status === "Success") {
                swal({
                    type: "success",
                    title: "Success",
                    text: ResponseData.Payment_Status.Message,
                }).then(() => {
                    location.reload();
                });
            } else {
                swal({
                    type: "error",
                    title: "Failed",
                    text: ResponseData.Payment_Status.Message,
                });
            }
        },
        error: function () {
            btn.prop("disabled", false);
        }
    });
});

		// $("#ConfirmPaymentBtn").on("click", function () {
		// 	if (!window.paymentData) return;

		// 	$(this).prop("disabled", true);

		// 	$.ajax({
		// 		url: baseurl + "Fees/Submit_Payment",
		// 		type: "POST",
		// 		data: window.paymentData,
		// 		success: function (response) {
		// 			let ResponseData = JSON.parse(response);
		// 			let Payment_Status = ResponseData.Payment_Status;

		// 			if (Payment_Status.Status === "Success") {
		// 				swal({
		// 					type: "success",
		// 					title: "Success",
		// 					text: Payment_Status.Message,
		// 				}).then(() => {
		// 					$("#paymentConfirmModal").modal("hide");
		// 					window.location.href = baseurl + "Fees/Student";
		// 				});
		// 			} else {
		// 				swal({
		// 					type: "error",
		// 					title: "Failed",
		// 					text: Payment_Status.Message,
		// 				});
		// 				$("#ConfirmPaymentBtn").prop("disabled", false);
		// 			}
		// 		},
		// 		error: function () {
		// 			$("#ConfirmPaymentBtn").prop("disabled", false);
		// 		},
		// 	});
		// });
	} else if (Page_Name == "Student_Concession_Fees_Assign_Page") {
		$.ajax({
			url: baseurl + "Approve/Department",
			type: "POST",
			success: function (response) {
				var ResponseData = JSON.parse(response);
				var Department_Details = ResponseData.Department;

				$("#Department").append(`<option value="">Select Department</option>`);

				Department_Details.forEach(function (item) {
					$("#Department").append(
						`<option value="${item.Department}">${item.Department}</option>`,
					);
				});
			},
		});

		$.ajax({
			url: baseurl + "Fees/Course_Type",
			type: "POST",
			success: function (response) {
				var ResponseData = JSON.parse(response);
				var Course_Type_Details = ResponseData.Course_Type_Detail;

				$("#Course_Type").prepend(
					`<option value="">Select Course Type</option>`,
				);

				Course_Type_Details.forEach(function (item) {
					$("#Course_Type").append(
						`<option value="${item.Course_Type}">${item.Course_Type}</option>`,
					);
				});
			},
		});

		$("#Course_Type").on("change", function () {
			let Course_Type = $("#Course_Type").val();

			$.ajax({
				url: baseurl + "Fees/Batch_Detail",
				type: "POST",
				data: { Course_Type },
				success: function (response) {
					var ResponseData = JSON.parse(response);
					var Batch_Details = ResponseData.Batch_Details;

					$("#Batch").empty();
					$("#Batch").append(`<option value="">Select Batch</option>`);

					Batch_Details.forEach(function (item) {
						$("#Batch").append(
							`<option value="${item.Batch}">${item.Batch}</option>`,
						);
					});
				},
			});

			$.ajax({
				url: baseurl + "Fees/Semester_Details",
				type: "POST",
				data: { Course_Type },
				success: function (response) {
					var ResponseData = JSON.parse(response);
					var Semester_Details = ResponseData.Semester_Details || [];

					$("#Semester").html(`<option value="">Select Semester</option>`);

					Semester_Details.forEach(function (item) {
						$("#Semester").append(
							`<option value="${item.Semester}">${item.Semester}</option>`,
						);
					});
				},
			});
		});

		$("#Batch").on("change", function () {
			let Department = $("#Department").val();
			let Course_Type = $("#Course_Type").val();
			let Batch = $("#Batch").val();

			$.ajax({
				url: baseurl + "Approve/Course_Detail",
				type: "POST",
				data: { Department, Course_Type, Batch },
				success: function (response) {
					var ResponseData = JSON.parse(response);
					var Course_Detail = ResponseData.Course_Detail;

					$("#Course").empty();
					$("#Course").append(`<option value="">Select Course</option>`);

					Course_Detail.forEach(function (item) {
						$("#Course").append(
							`<option value="${item.Course_Code}">${item.Course_Code}</option>`,
						);
					});
				},
			});
		});

		$("#Course").on("change", function () {
			$.ajax({
				url: baseurl + "Approve/Section_Detail",
				type: "POST",
				success: function (response) {
					var ResponseData = JSON.parse(response);
					var Section_Detail = ResponseData.Section_Detail;

					$("#Section").empty();
					$("#Section").append(`<option value="">Select Section</option>`);

					Section_Detail.forEach(function (item) {
						$("#Section").append(
							`<option value="${item.Section}">${item.Section}</option>`,
						);
					});
				},
			});
		});

// 	$("#Semester").on("change", function () {

		//     let Department = $("#Department").val();
		//     let Course_Type = $("#Course_Type").val();
		//     let Course = $("#Course").val();
		//     let Batch = $("#Batch").val();
		//     let Section = $("#Section").val();
		//     let Semester = $("#Semester").val();

		//     $.ajax({
		//         url: baseurl + "Fees/Get_Student_Details",
		//         type: "POST",
		//         data: { Department, Course, Course_Type, Batch, Section, Semester },

		//         success: function (response) {

		//             var ResponseData = JSON.parse(response);
		//             var Student_Details = ResponseData.Get_Student_Details;

		//             $("#Student_Concession_Fees_Table_Container").show();

		//             if ($.fn.DataTable.isDataTable("#Student_Concession_Fees_Table")) {
		//                 $("#Student_Concession_Fees_Table").DataTable().clear().destroy();
		//             }

		//             $("#Student_Concession_Fees_Table tbody").empty();

		//             Student_Details.forEach(function (student, index) {

		//                 var row = `
		//                 <tr>
		//                     <td>${index + 1}</td>
		//                     <td style="text-align:center;">${student.Student_ID}</td>
		//                     <td>${student.FirstName}</td>
		//                     <td style="text-align:center;">${student.Course_Code}</td>
		//                     <td style="text-align:center;">${student.Semester}</td>

		//                     <td style="text-align:center;">
		//                         <div style="display:flex; align-items:center;">
		//                             <input type="number"
		//                                    class="form-control form-control-sm concession-fees-input"
		//                                    value="${student.Amount}"
		//                                    data-student_id="${student.Student_ID}" />

		//                             <i class="fa fa-check-circle tick-success"></i>
		//                         </div>
		//                     </td>

		//                     <td style="text-align:center;padding:5px;">
		//                         <a href="javascript:void(0);"
		//                            data-toggle="popover"
		//                            data-html="true"
		//                            data-trigger="click"
		//                            data-content="
		//                                <strong>Created By:</strong> ${student.CreatedBy || "-"}<br>
		//                                <strong>Created Time:</strong> ${student.CreatedTime || "-"}<br>
		//                                <strong>Updated By:</strong> ${student.UpdatedBy || "-"}<br>
		//                                <strong>Updated Time:</strong> ${student.UpdatedTime || "-"}<br>"
		//                            title="Information"
		//                            style="color:#17a2b8;font-size:20px;">
		//                             <i class="fa fa-info-circle"></i>
		//                         </a>
		//                     </td>
		//                 </tr>
		//                 `;

		//                 $("#Student_Concession_Fees_Table tbody").append(row);
		//             });

		//             $('[data-toggle="popover"]').popover();

		//             $("#Student_Concession_Fees_Table").DataTable({
		//                 paging: false,
		//                 searching: true,
		//                 ordering: true,
		//                 info: false,
		//                 autoWidth: false,
		//                 columnDefs: [{ orderable: false, targets: 5 }]
		//             });
		//         }
		//     });
		// });
		// $(document).on("keyup", ".concession-fees-input", function () {

		//     var inputField = $(this);
		//     var Student_ID = inputField.data("student_id");
		//     var Concession_Amount = inputField.val();

		//     let Department = $("#Department").val();
		//     let Course_Type = $("#Course_Type").val();
		//     let Course = $("#Course").val();
		//     let Batch = $("#Batch").val();
		//     let Section = $("#Section").val();
		//     let Semester = $("#Semester").val();

		//     $.ajax({
		//         url: baseurl + "Fees/Update_Concession_Amount",
		//         method: "POST",
		//         data: {
		//             Student_ID: Student_ID,
		//             Concession_Amount: Concession_Amount,
		//             Department: Department,
		//             Course_Type: Course_Type,
		//             Course: Course,
		//             Batch: Batch,
		//             Section: Section,
		//             Semester: Semester,
		//         },

		//         success: function () {

		//             // ✅ GREEN HIGHLIGHT
		//             inputField.addClass("concession-updated");

		//             // ✅ SHOW GREEN TICK ✔
		//             inputField.siblings(".tick-success").fadeIn();

		//             // ✅ AUTO RESET EFFECT
		//             setTimeout(function () {
		//                 inputField.removeClass("concession-updated");
		//                 inputField.siblings(".tick-success").fadeOut();
		//             }, 2000);
		//         }
		//     });
		// });

		$("#Semester").on("change", function () {
			let Department = $("#Department").val();
			let Course_Type = $("#Course_Type").val();
			let Course = $("#Course").val();
			let Batch = $("#Batch").val();
			let Section = $("#Section").val();
			let Semester = $("#Semester").val();

			$.ajax({
				url: baseurl + "Fees/Get_Student_Details",
				type: "POST",
				data: { Department, Course, Course_Type, Batch, Section, Semester },

				success: function (response) {
					var ResponseData = JSON.parse(response);
					var Student_Details = ResponseData.Get_Student_Details;
					var ScholarshipTypes = ResponseData.Scholarship_Types;

					$("#Student_Concession_Fees_Table_Container").show();

					if ($.fn.DataTable.isDataTable("#Student_Concession_Fees_Table")) {
						$("#Student_Concession_Fees_Table").DataTable().clear().destroy();
					}

					$("#Student_Concession_Fees_Table tbody").empty();

					/* ✅ Build Scholarship Dropdown */
					let scholarshipOptions = '<option value="">Select</option>';

					if (ScholarshipTypes !== 0) {
						ScholarshipTypes.forEach(function (sch) {
							scholarshipOptions += `<option value="${sch.Type}">${sch.Type}</option>`;
						});
					}

				Student_Details.forEach(function (student, index) {

    let statusBadge = '';

    if (student.IsActive === "Yes" && student.Admission_Status === "Confirm") {
        statusBadge = `<span class="badge bg-success">Active</span>`;
    } else {
        statusBadge = `<span class="badge bg-danger">Inactive</span>`;
    }

    var row = `
<tr>
    <td>${index + 1}</td>
    <td style="text-align:center;">${student.Student_ID}</td>
    <td>${student.FirstName}</td>
    <td style="text-align:center;">${student.Course_Code}</td>
    <td style="text-align:center;">${student.Semester}</td>

    <td>
        <div class="input-wrapper">
            <input type="number" 
                   class="form-control concession-fees-input"
                   value="${student.Amount}"
                   data-student_id="${student.Student_ID}"
                   data-original="${student.Amount}" />
            <i class="fa fa-check-circle tick-success"></i>
        </div>
    </td>

    <td class="scholarship-col">
        <div class="input-wrapper">
            <select class="form-control scholarship-dropdown"
                    data-student_id="${student.Student_ID}"
                    data-original="${student.Scholarship_Type}">
                ${scholarshipOptions}
            </select>
            <i class="fa fa-check-circle tick-success"></i>
        </div>
    </td>

    <td class="referred-col">
        <div class="input-wrapper">
            <input type="text"
                   class="form-control referred-by-input"
                   value="${student.Referred_By}"
                   data-student_id="${student.Student_ID}"
                   data-original="${student.Referred_By}" />
            <i class="fa fa-check-circle tick-success"></i>
        </div>
    </td>

    <td style="text-align:center;">
        ${statusBadge}
    </td>

    <td style="text-align:center; padding:5px;">
        <a href="javascript:void(0);"
           data-toggle="popover"
           data-html="true"
           data-trigger="click"
           title="Information"
           data-content="
                <div style='min-width:220px'>
                    <div><strong>Created By:</strong> ${student.CreatedBy || "-"}</div>
                    <div><strong>Created Time:</strong> ${student.CreatedTime || "-"}</div>
                    <hr style='margin:6px 0'>
                    <div><strong>Updated By:</strong> ${student.UpdatedBy || "-"}</div>
                    <div><strong>Updated Time:</strong> ${student.UpdatedTime || "-"}</div>
                </div>"
           style="color:#17a2b8; font-size:20px; cursor:pointer;">
            <i class="fa fa-info-circle"></i>
        </a>
    </td>
</tr>
`;

    $("#Student_Concession_Fees_Table tbody").append(row);

    var newRow = $("#Student_Concession_Fees_Table tbody tr:last");

    newRow.find(".scholarship-dropdown").val(student.Scholarship_Type);
});

					$("#Student_Concession_Fees_Table").DataTable({
						paging: false,
						searching: true,
						ordering: true,
						info: false,
						autoWidth: false,
					});

					 /* ✅ Reinitialize Popovers (CRITICAL FIX) */
            $('[data-toggle="popover"]').popover({
                container: 'body',
                placement: 'left',
                trigger: 'click'
            });
				},
			});
		});

		$(document).on("input", ".concession-fees-input", function () {
			let original = $(this).data("original");
			let current = $(this).val();

			let tick = $(this).siblings(".tick-success");

			if (current != original) {
				tick.show();
			} else {
				tick.hide();
			}
		});
		$(document).on("change", ".scholarship-dropdown", function () {
			let original = $(this).data("original");
			let current = $(this).val();

			let tick = $(this).siblings(".tick-success");

			if (current != original) {
				tick.show();
			} else {
				tick.hide();
			}
		});
		$(document).on("input", ".referred-by-input", function () {
			let original = $(this).data("original");
			let current = $(this).val();

			let tick = $(this).siblings(".tick-success");

			if (current != original) {
				tick.show();
			} else {
				tick.hide();
			}
		});

		function CheckRowChanges(row) {
			var concession = row.find(".concession-fees-input");
			var scholarship = row.find(".scholarship-dropdown");
			var referred = row.find(".referred-by-input");

			var isChanged = false;

			if (concession.val() != concession.data("original")) isChanged = true;
			if (scholarship.val() != scholarship.data("original")) isChanged = true;
			if (referred.val() != referred.data("original")) isChanged = true;

			if (isChanged) {
				row.find(".tick-success").fadeIn();
			} else {
				row.find(".tick-success").fadeOut();
			}
		}
		function UpdateConcessionRow(row) {
			var Student_ID = row.find(".concession-fees-input").data("student_id");
			var Concession_Amount = row.find(".concession-fees-input").val();
			var Scholarship_Type = row.find(".scholarship-dropdown").val();
			var Referred_By = row.find(".referred-by-input").val();

			let Department = $("#Department").val();
			let Course_Type = $("#Course_Type").val();
			let Course = $("#Course").val();
			let Batch = $("#Batch").val();
			let Section = $("#Section").val();
			let Semester = $("#Semester").val();

			$.ajax({
				url: baseurl + "Fees/Update_Concession_Amount",
				method: "POST",
				data: {
					Student_ID,
					Concession_Amount,
					Scholarship_Type,
					Referred_By,
					Department,
					Course_Type,
					Course,
					Batch,
					Section,
					Semester,
				},

				success: function () {
					/* ✅ Update original values after save */
					row
						.find(".concession-fees-input")
						.data("original", Concession_Amount);
					row.find(".scholarship-dropdown").data("original", Scholarship_Type);
					row.find(".referred-by-input").data("original", Referred_By);

					CheckRowChanges(row);

					var inputField = row.find(".concession-fees-input");

					inputField.addClass("concession-updated");

					setTimeout(function () {
						inputField.removeClass("concession-updated");
					}, 1200);
				},
			});
		}
		$(document).on("keyup", ".concession-fees-input", function () {
			var row = $(this).closest("tr");
			CheckRowChanges(row);
			UpdateConcessionRow(row);
		});

		$(document).on("change", ".scholarship-dropdown", function () {
			var row = $(this).closest("tr");
			CheckRowChanges(row);
			UpdateConcessionRow(row);
		});

		$(document).on("keyup", ".referred-by-input", function () {
			var row = $(this).closest("tr");
			CheckRowChanges(row);
			UpdateConcessionRow(row);
		});
	}
});

$(document).ready(function () {

    if ($("#Page_Name").val() !== "Student_Fees_List_Page") return;

    let restoreData = null;
    let isRestoring = true;

    /* ================= RESTORE DATA ================= */
    function getRestoreData() {
        if (!restoreData) {
            const saved = sessionStorage.getItem("Student_Fees_List_Filters");
            restoreData = saved ? JSON.parse(saved) : null;
        }
        return restoreData;
    }

    function stopRestore() {
        isRestoring = false;
        restoreData = null;
        sessionStorage.removeItem("Student_Fees_List_Filters");
    }

    /* ================= CLEAR TABLE ================= */
    function clearStudentTable() {
        if ($.fn.DataTable.isDataTable("#Student_Fees_Table")) {
            $("#Student_Fees_Table").DataTable().clear().destroy();
        }
        $("#Student_Fees_Table tbody").empty();
        $("#Student_Fees_Table_Container").hide();
    }

    /* ================= RESET DROPDOWNS ================= */
    function resetAfterDepartment() {
        $("#Course_Type").html(`<option value="">Select Course Type</option>`);
        $("#Batch").html(`<option value="">Select Batch</option>`);
        $("#Course").html(`<option value="">Select Course</option>`);
        $("#Section").html(`<option value="">Select Section</option>`);
        $("#Semester").html(`<option value="">Select Semester</option>`);
    }

    /* ================= LOAD DEPARTMENT ================= */
    $.post(baseurl + "Approve/Department", function (res) {
        const data = JSON.parse(res).Department || [];
        $("#Department").html(`<option value="">Select Department</option>`);
        data.forEach(d =>
            $("#Department").append(`<option value="${d.Department}">${d.Department}</option>`)
        );

        const f = getRestoreData();
        if (f) $("#Department").val(f.Department).trigger("change");
    });

    /* ================= DEPARTMENT CHANGE ================= */
    $("#Department").on("change", function () {
        clearStudentTable();
        resetAfterDepartment();

        if (!isRestoring) stopRestore();

        $.post(baseurl + "Fees/Course_Type", function (res) {
            const data = JSON.parse(res).Course_Type_Detail || [];
            data.forEach(c =>
                $("#Course_Type").append(`<option value="${c.Course_Type}">${c.Course_Type}</option>`)
            );

            const f = getRestoreData();
            if (isRestoring && f) {
                $("#Course_Type").val(f.Course_Type).trigger("change");
            }
        });
    });

    /* ================= COURSE TYPE CHANGE ================= */
    $("#Course_Type").on("change", function () {
        clearStudentTable();

        $("#Batch").html(`<option value="">Select Batch</option>`);
        $("#Course").html(`<option value="">Select Course</option>`);
        $("#Section").html(`<option value="">Select Section</option>`);
        $("#Semester").html(`<option value="">Select Semester</option>`);

        const Course_Type = $(this).val();
        if (!Course_Type) return;

        $.post(baseurl + "Fees/Batch_Detail", { Course_Type }, function (res) {
            const data = JSON.parse(res).Batch_Details || [];
            data.forEach(b =>
                $("#Batch").append(`<option value="${b.Batch}">${b.Batch}</option>`)
            );

            const f = getRestoreData();
            if (isRestoring && f) {
                $("#Batch").val(f.Batch).trigger("change");
            }
        });

        $.post(baseurl + "Fees/Semester_Details", { Course_Type }, function (res) {
            const data = JSON.parse(res).Semester_Details || [];
            data.forEach(s =>
                $("#Semester").append(`<option value="${s.Semester}">${s.Semester}</option>`)
            );
        });
    });

    /* ================= BATCH CHANGE ================= */
    $("#Batch").on("change", function () {
        clearStudentTable();

        $("#Course").html(`<option value="">Select Course</option>`);
        $("#Section").html(`<option value="">Select Section</option>`);

        const payload = {
            Department: $("#Department").val(),
            Course_Type: $("#Course_Type").val(),
            Batch: $(this).val()
        };

        if (!payload.Batch) return;

        $.post(baseurl + "Approve/Course_Detail", payload, function (res) {
            const data = JSON.parse(res).Course_Detail || [];
            data.forEach(c =>
                $("#Course").append(`<option value="${c.Course_Code}">${c.Course_Code}</option>`)
            );

            const f = getRestoreData();
            if (isRestoring && f) {
                $("#Course").val(f.Course).trigger("change");
            }
        });
    });

    /* ================= COURSE CHANGE ================= */
    $("#Course").on("change", function () {
        clearStudentTable();

        $("#Section").html(`<option value="">Select Section</option>`);

        $.post(baseurl + "Approve/Section_Detail", function (res) {
            const data = JSON.parse(res).Section_Detail || [];
            data.forEach(s =>
                $("#Section").append(`<option value="${s.Section}">${s.Section}</option>`)
            );

            const f = getRestoreData();
            if (isRestoring && f) {
                $("#Section").val(f.Section);
                isRestoring = false; // ✅ STOP restore permanently
                $("#Student_Fees_List_Btn").trigger("click");
            }
        });
    });

    /* ================= SECTION CHANGE ================= */
    $("#Section").on("change", function () {
        clearStudentTable();
    });

      /* ================= LOAD STUDENTS ================= */
    $("#Student_Fees_List_Btn").on("click", function () {
        clearStudentTable();

        const payload = {
            Department: $("#Department").val(),
            Course_Type: $("#Course_Type").val(),
            Batch: $("#Batch").val(),
            Course: $("#Course").val(),
            Section: $("#Section").val()
        };

        if (!payload.Section) return;

        $.post(baseurl + "Fees/Student_Fees_Details", payload, function (res) {
            const data = JSON.parse(res).Student_Fees_Details || [];
	data.sort(function(a, b) {
    return (a.Roll_No || "").localeCompare(b.Roll_No || "", undefined, { numeric: true });
});
            $("#Student_Fees_Table_Container").show();

           data.forEach((s, i) => {

    let totalFees = parseFloat(s.Total_Fees || 0).toFixed(2);
    let concession = parseFloat(s.Total_Concession || 0).toFixed(2);
    let paid = parseFloat(s.Total_Paid_Fees || 0).toFixed(2);
    let pending = parseFloat(s.Total_Pending_Fees || 0).toFixed(2);

    $("#Student_Fees_Table tbody").append(`
        <tr>
            <td>${i + 1}</td>
            <td>${s.Student_ID}</td>
<td>${s.Roll_No}</td>
            <td>${s.Student_Name}</td>
            <td>₹ ${totalFees}</td>
            <td class="text-warning fw-bold">₹ ${concession}</td>
            <td class="text-success fw-bold">₹ ${paid}</td>
            <td class="text-danger fw-bold">₹ ${pending}</td>
            <td>
                <button class="btn btn-sm btn-primary view-btn"
    data-student_id="${s.Student_ID}"
    data-department="${s.Department}"
    data-course_type="${s.Course_Type}"
    data-batch="${s.Batch}"
    data-course="${s.Course_Code}"
    data-section="${s.Section}">
    View
</button>
            </td>
        </tr>
    `);
});

            $("#Student_Fees_Table").DataTable({
                paging: false,
                searching: true,
                ordering: true,
                info: false,
                destroy: true,
                columnDefs: [{ orderable: false, targets: 6 }]
            });
        });
    });

	/* ================= FAST SEARCH ================= */

let searchTimer;

$("#StudentFees_Search").on("keyup", function () {

    clearTimeout(searchTimer);

    let search = $(this).val().trim();

    searchTimer = setTimeout(function () {

        if (search === "") {
            $("#Student_Fees_Table tbody").empty();
            return;
        }

        $.ajax({
            url: baseurl + "Fees/Search_Student_Fees",
            type: "POST",
            dataType: "json",
            data: { search: search },

            success: function (res) {

                const data = res.data || [];

                if ($.fn.DataTable.isDataTable("#Student_Fees_Table")) {
                    $("#Student_Fees_Table").DataTable().destroy();
                }

                $("#Student_Fees_Table tbody").empty();

                data.forEach((s, i) => {

                    let totalFees = parseFloat(s.Total_Fees || 0).toFixed(2);
                    let concession = parseFloat(s.Total_Concession || 0).toFixed(2);
                    let paid = parseFloat(s.Total_Paid_Fees || 0).toFixed(2);
                    let pending = parseFloat(s.Total_Pending_Fees || 0).toFixed(2);

                    $("#Student_Fees_Table tbody").append(`
                        <tr>
                            <td>${i + 1}</td>
                            <td>${s.Student_ID}</td>
                            <td>${s.Roll_No}</td>
                            <td>${s.Student_Name}</td>
                            <td>₹ ${totalFees}</td>
                            <td class="text-warning fw-bold">₹ ${concession}</td>
                            <td class="text-success fw-bold">₹ ${paid}</td>
                            <td class="text-danger fw-bold">₹ ${pending}</td>
                            <td>
                                  <button class="btn btn-sm btn-primary view-btn"
            data-student_id="${s.Student_ID}"
            data-department="${s.Department}"
            data-course_type="${s.Course_Type}"
            data-batch="${s.Batch}"
            data-course="${s.Course_Code}"
            data-section="${s.Section}">
            View
        </button>
                            </td>
                        </tr>
                    `);

                });

                $("#Student_Fees_Table").DataTable({
                    paging: false,
                    searching: false,
                    ordering: true,
                    info: false
                });

            }
        });

    }, 300);

});


/* ================= VIEW STUDENT ================= */

$("#Student_Fees_Table").on("click", ".view-btn", function () {

    const Student_ID = $(this).data("student_id");

    if (!Student_ID) return;

    /* get values from button OR fallback to dropdowns */

    const filters = {
        Department: $(this).data("department") || $("#Department").val(),
        Course_Type: $(this).data("course_type") || $("#Course_Type").val(),
        Batch: $(this).data("batch") || $("#Batch").val(),
        Course: $(this).data("course") || $("#Course").val(),
        Section: $(this).data("section") || $("#Section").val()
    };

    /* save filters for restore */

    sessionStorage.setItem(
        "Student_Fees_List_Filters",
        JSON.stringify(filters)
    );

    const form = $("<form>", {
        action: baseurl + "Fees/Student",
        method: "POST"
    });

    form.append(`<input type="hidden" name="Student_ID" value="${Student_ID}">`);

    Object.entries(filters).forEach(([key, value]) => {
        form.append(`<input type="hidden" name="${key}" value="${value || ''}">`);
    });

    $("body").append(form);
    form.submit();

});

});


$(document).ready(function () {
	/* =========================
       GLOBAL VARIABLES
    ========================= */
	var selectedSemesters = [];
	var totalAmount = 0;

	/* =========================
       LOAD FEES TYPE
    ========================= */
	$.ajax({
		url: baseurl + "Fees/Student_FeesType_Details",
		type: "POST",
		dataType: "json",
		success: function (res) {
			$("#Fees_Type").html('<option value="">Select Fees Type</option>');

			if (res && res.status === true && Array.isArray(res.data)) {
				// ✅ Collect unique Fees_Type values
				const uniqueFeesTypes = [
					...new Set(res.data.map((item) => item.Fees_Type)),
				];

				// ✅ Append only once
				uniqueFeesTypes.forEach(function (feeType) {
					$("#Fees_Type").append(
						`<option value="${feeType}">${feeType}</option>`,
					);
				});
			}
		},
	});

	/* =========================
       LOAD TABLE (ONLY ON FEES TYPE CHANGE)
    ========================= */
	$(document).on("change", "#Fees_Type", function () {
		let Fees_Type = $(this).val();
		if (!Fees_Type) return;

		$.ajax({
			url: baseurl + "Fees/Get_Student_Fees_Details",
			type: "POST",
			data: { Fees_Type },
			success: function (response) {
				let responseData = JSON.parse(response);
				let tbody = $("#your_table_id tbody");

				// RESET STATE
				selectedSemesters = [];
				totalAmount = 0;
				tbody.empty();
				$("#total_row").remove();
				$("#totalAmount").val("0.00");

				if (responseData === 0 || !responseData.fees_details) {
					tbody.append(`
                        <tr>
                            <td colspan="7" class="text-center">
                                All due amounts have been paid...!!
                            </td>
                        </tr>
                    `);
					return;
				}

				let feesList = responseData.fees_details;
				let concession = parseFloat(responseData.concession || 0);
				let FeesType = feesList[0].Fees_Type;

				feesList.forEach(function (item, index) {
					let fees = parseFloat(item.Fees || 0);
					let pending = parseFloat(item.Pending_Amount || 0);
					let balance = pending;

					if (item.Fees_Type === "Tuition Fee") {
						balance = pending - concession;
						if (balance < 0) balance = 0;
					}

					let row =
						"<tr>" +
						"<td>" +
						(index + 1) +
						"</td>" +
						"<td>" +
						item.Fees_Type +
						"</td>" +
						"<td>" +
						item.Semester +
						"</td>" +
						"<td>" +
						fees.toFixed(2) +
						"</td>" +
						"<td>" +
						concession.toFixed(2) +
						"</td>" +
						"<td>" +
						balance.toFixed(2) +
						"</td>" +
						"<td>" +
						"<input type='checkbox' class='fee-check' " +
						"data-semester='" +
						item.Semester +
						"' " +
						"data-feestype='" +
						item.Fees_Type +
						"' " +
						"data-amount='" +
						balance +
						"'>" +
						"</td>";

					// ✅ SHOW SPLIT BUTTON FOR EVERY TUITION FEE ROW
					if (item.Fees_Type === "Tuition Fee") {
						row +=
							"<td>" +
							"<button type='button' class='btn btn-warning btn-sm split-btn'>" +
							"Split" +
							"</button>" +
							"</td>";
					} else {
						row += "<td></td>";
					}

					row += "</tr>";
					tbody.append(row);
				});
			},
		});
	});

	/* =========================
       CHECKBOX CLICK (NO AJAX)
    ========================= */
	$(document).on("change", ".fee-check", function () {
		let semester = $(this).data("semester");
		let feestype = $(this).data("feestype");
		let amount = parseFloat($(this).data("amount")) || 0;

		if (this.checked) {
			if (
				!selectedSemesters.some(
					(s) => s.semester === semester && s.feestype === feestype,
				)
			) {
				selectedSemesters.push({ semester, feestype, amount });
			}
		} else {
			selectedSemesters = selectedSemesters.filter(
				(s) => !(s.semester === semester && s.feestype === feestype),
			);
		}

		updateTotalAmount();
	});

	/* =========================
       TOTAL CALCULATION
    ========================= */
	function updateTotalAmount() {
		totalAmount = selectedSemesters.reduce(function (sum, item) {
			return sum + parseFloat(item.amount || 0);
		}, 0);

		$("#total_row").remove();

		if (totalAmount > 0) {
			$("#your_table_id tbody").append(
				"<tr id='total_row'>" +
					"<td colspan='5' style='text-align:right;font-weight:bold;'>Total</td>" +
					"<td style='font-weight:bold;'>" +
					totalAmount.toFixed(2) +
					"</td>" +
					"<td></td></tr>",
			);
		}

		$("#totalAmount").val(totalAmount.toFixed(2));
	}

	/* =========================
       SPLIT BUTTON (SAME FORMAT)
    ========================= */
	$(document).on("click", ".split-btn", function () {
		let $row = $(this).closest("tr");

		let sno = $row.find("td:eq(0)").text();
		let feestype = $row.find("td:eq(1)").text();
		let semester = $row.find("td:eq(2)").text();
		let concession = parseFloat($row.find("td:eq(4)").text()) || 0;
		let balance = parseFloat($row.find("td:eq(5)").text()) || 0;

		if (balance <= 1) {
			alert("Cannot split this amount");
			return;
		}

		let half = (balance / 2).toFixed(2);

		let splitRow = `
        <tr>
            <td>${sno}</td>
            <td>${feestype}</td>
            <td>${semester} (Split)</td>
            <td>${half}</td>
            <td>${concession.toFixed(2)}</td>
            <td>${half}</td>
            <td>
                <input type="checkbox" class="fee-check"
                    data-semester="${semester}"
                    data-feestype="${feestype}"
                    data-amount="${half}">
            </td>
            <td></td>
        </tr>
    `;

		// ✅ INSERT TWO SPLIT ROWS IN SAME POSITION
		$row.after(splitRow + splitRow);

		// ✅ REMOVE ORIGINAL ROW
		$row.remove();

		// ✅ RESET TOTALS
		selectedSemesters = [];
		totalAmount = 0;
		$("#total_row").remove();
		$("#totalAmount").val("0.00");
	});

	/* =========================
       PAY NOW → RAZORPAY
    ========================= */
	$("#rzp-button").on("click", function () {
		if (selectedSemesters.length === 0) {
			swal({
				title: "Select Fees",
				text: "Please select at least one fee",
				icon: "warning",
			});
			return;
		}

		let serializedData = JSON.stringify(selectedSemesters);
		$("#selectedSemesters").val(serializedData);

		$.ajax({
			url: baseurl + "Fees/Fetch_fee",
			type: "POST",
			dataType: "json",
			data: {
				totalAmount: totalAmount,
				semester: serializedData,
			},
			success: function (response) {
				let d1 = response.data1;
				let d2 = response.data2;

				openRazorpay(
					d2.order_id,
					d2.amount,
					serializedData,
					totalAmount,
					d1.initial + "." + d1.name,
					d1.Student_Email,
					d1.mobile_no,
				);
			},
		});
	});

	/* =========================
       RAZORPAY
    ========================= */
	function openRazorpay(
		order_id,
		amount,
		serializedData,
		totalAmount,
		fullname,
		Student_Email,
		mobile,
	) {
		let options = {
			key: "rzp_live_S6OjgQCHsQ73Kr",
			amount: amount,
			currency: "INR",
			name: "Annaiveilankannis Group Of Educational Institute",
			order_id: order_id,
			handler: function (response) {
				$("#payment_id").val(response.razorpay_payment_id);
				$("#order_id").val(response.razorpay_order_id);
				$("#signature_value").val(response.razorpay_signature);
				$("#selectedSemesters").val(serializedData);
				$("#totalAmount").val(totalAmount);
				$("#razorpay-form").submit();
			},
			prefill: { name: fullname, email: Student_Email, contact: mobile },
			theme: { color: "#3399cc" },
		};

		new Razorpay(options).open();
	}
	
	$("#Student_Payment_View_Btn").on("click", function () {

		let Semester = $("#Semester").val();

		if (!Semester) {
			swal("Warning", "Please select Semester", "warning");
			return;
		}

		$.ajax({
			url: baseurl + "Fees/Student_Payment",
			type: "POST",
			dataType: "json",
			data: { Semester: Semester },

			success: function (response) {

				if (!response.status || response.data.length === 0) {
					swal("Info", "No Payment Found", "info");
					$("#Student_Payment_View").addClass("d-none");
					return;
				}

				$("#Student_Payment_View").removeClass("d-none");

				
				if ($.fn.DataTable.isDataTable('#Student_Payment_Table')) {
					$('#Student_Payment_Table').DataTable().clear().destroy();
				}

				let tbody = $("#payment_report_body");
				tbody.empty();

				let i = 1;

				response.data.forEach(function (row) {

					tbody.append(`
                    <tr>
                        <td>${i++}</td>
                        <td>${row.Payment_Date}</td>
                        <td>₹ ${row.Paid_Amount}</td>
                        <td>${row.Payment_Mode}</td>
                        <td>${row.Payment_Status}</td>
						<td>
            <button class="btn btn-sm btn-success print-receipt"
        data-id="${row.ID}">
    <i class="fa fa-print me-1"></i> Print
</button>
        </td>
                    </tr>
                `);
				});


				$('#Student_Payment_Table').DataTable({
					"pageLength": 10,
					"ordering": true,
					"searching": true,
					"lengthChange": true,
					"responsive": true
				});

			},
			error: function () {
				swal("Error", "Something went wrong", "error");
			}
		});

	});

	$(document).on("click", ".print-receipt", function () {

		let paymentID = $(this).data("id");

		if (!paymentID) {
			swal("Error", "Invalid Receipt ID", "error");
			return;
		}


		$("#printFrame").remove();


		let iframe = $('<iframe>', {
			id: 'printFrame',
			src: baseurl + "Fees/Print_Receipt/" + paymentID,
			style: 'display:none;'
		});

		$("body").append(iframe);

		iframe.on("load", function () {
			this.contentWindow.focus();
			this.contentWindow.print();
		});

	});


});

$(document).ready(function () {
	$("#Fees_Paid_Students").on("click", function () {
		let Department = $("#Department").val();
		let Course_Type = $("#Course_Type").val();
		let Batch = $("#Batch").val();
		let Course = $("#Course").val();
		let Semester = $("#Semester").val();
		let Section = $("#Section").val();

		let missing = [];

		if (!Department) missing.push("Department");
		if (!Course_Type) missing.push("Course Type");
		if (!Batch) missing.push("Batch");
		if (!Course) missing.push("Course");
		if (!Semester) missing.push("Semester");
		if (!Section) missing.push("Section");

		if (missing.length > 0) {
			showToastList(missing);
			return;
		}

		$("#Student_Payments_downloadExcel").prop("disabled", true);

		$.ajax({
			url: baseurl + "Fees/Get_Student_Payments",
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
					showToastList(["No records found"]);
					return;
				}

				if ($.fn.DataTable.isDataTable("#Student_Payments_Table")) {
					$("#Student_Payments_Table").DataTable().clear().destroy();
				}

				let tbody = $("#Student_Payments_Table tbody");
				tbody.empty();

				/* ✅ TOTAL VARIABLES */
				let totalFees = 0;
				let totalConcession = 0;
				let totalPaid = 0;
				let totalPending = 0;

				$.each(res.data, function (i, r) {
					let fees = parseFloat(r.Fees || 0);
					let concession = parseFloat(r.Concession_Amount || 0);
					let paid = parseFloat(r.Paid_Amount || 0);
					let pending = parseFloat(r.Pending_Amount || 0);

					/* ✅ ACCUMULATE */
					totalFees += fees;
					totalConcession += concession;
					totalPaid += paid;
					totalPending += pending;

					tbody.append(`
            <tr>
                <td>${i + 1}</td>
                <td>${r.Roll_No || ""}</td>
                <td>${r.Student_ID || ""}</td>
                <td>${r.Student_Name || ""}</td>
                <td>${r.Department || ""}</td>
                <td>${r.Course_Code || ""}</td>
                <td>${r.Semester || ""}</td>
                <td>${r.Fees_Type || ""}</td>

                <td style="text-align:right;">${fees.toFixed(2)}</td>
                <td style="text-align:right;">${concession.toFixed(2)}</td>
                <td style="text-align:right;">${paid.toFixed(2)}</td>
                <td style="text-align:right;">${pending.toFixed(2)}</td>
            </tr>
        `);
				});

				/* ✅ UPDATE FOOTER TOTALS */
				$("#Total_Fees").text(totalFees.toFixed(2));
				$("#Total_Concession").text(totalConcession.toFixed(2));
				$("#Total_Paid").text(totalPaid.toFixed(2));
				$("#Total_Pending").text(totalPending.toFixed(2));

				$("#Student_Payments_Table").DataTable({
					scrollX: true,
					pageLength: 10,
					destroy: true,
					searching: false,
				});

				$("#Student_Payments_downloadExcel").prop("disabled", false);
			},
			error: function () {
				showToastList(["Server error"]);
			},
		});
	});
});

$(document).ready(function () {
	/* ✅ INIT DATATABLE ONLY ONCE */
	let table = $("#Student_Payments_Table").DataTable({
		scrollX: true,
		pageLength: 10,
		searching: false,
	});

	/* ✅ COMMON RENDER FUNCTION */
	function renderTable(data) {
		table.clear();

		let totalFees = 0;
		let totalConcession = 0;
		let totalPaid = 0;
		let totalPending = 0;

		if (!data || data.length === 0) {
			updateTotals(0, 0, 0, 0);

			table.row
				.add(["", "", "", "No records found", "", "", "", "", "", "", "", ""])
				.draw();

			return;
		}

		$.each(data, function (i, r) {
			let fees = parseFloat(r.Fees || 0);
			let concession = parseFloat(r.Concession_Amount || 0);
			let paid = parseFloat(r.Paid_Amount || 0);
			let pending = parseFloat(r.Pending_Amount || 0);

			totalFees += fees;
			totalConcession += concession;
			totalPaid += paid;
			totalPending += pending;

			table.row.add([
				i + 1,
				r.Roll_No,
				r.Student_ID,
				r.Student_Name,
				r.Department,
				r.Course_Code,
				r.Semester,
				r.Fees_Type,
				fees.toFixed(2),
				concession.toFixed(2),
				paid.toFixed(2),
				pending.toFixed(2),
			]);
		});

		table.draw();

		updateTotals(totalFees, totalConcession, totalPaid, totalPending);
	}

	/* ✅ TOTAL UPDATE */
	function updateTotals(fees, concession, paid, pending) {
		$("#Total_Fees").text(fees.toFixed(2));
		$("#Total_Concession").text(concession.toFixed(2));
		$("#Total_Paid").text(paid.toFixed(2));
		$("#Total_Pending").text(pending.toFixed(2));
	}

	/* ✅ FILTER BUTTON */
	$("#Fees_Paid_Students").on("click", function () {
		let Department = $("#Department").val();
		let Course_Type = $("#Course_Type").val();
		let Batch = $("#Batch").val();
		let Course = $("#Course").val();
		let Semester = $("#Semester").val();
		let Section = $("#Section").val();

		let missing = [];

		if (!Department) missing.push("Department");
		if (!Course_Type) missing.push("Course Type");
		if (!Batch) missing.push("Batch");
		if (!Course) missing.push("Course");
		if (!Semester) missing.push("Semester");
		if (!Section) missing.push("Section");

		if (missing.length > 0) {
			showToastList(missing);
			return;
		}

		$.ajax({
			url: baseurl + "Fees/Get_Student_Payments",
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
				renderTable(res.data);
			},
		});
	});

	/* ✅ FAST SEARCH */
	let timer;

	$("#CollectFees_Search").on("keyup", function () {
		clearTimeout(timer);

		let search = $(this).val().trim();

		timer = setTimeout(function () {
			/* ✅ EMPTY SEARCH → CLEAR TABLE */
			if (search === "") {
				table.clear().draw();
				updateTotals(0, 0, 0, 0);
				return;
			}

			$.ajax({
				url: baseurl + "Fees/Search_Collect_Fees",
				type: "POST",
				dataType: "json",
				data: { search: search },

				success: function (res) {
					renderTable(res.data);
				},
			});
		}, 300);
	});

	/* ✅ Excel Button */
	$("#Student_Payments_downloadExcel").on("click", function () {
		let Department = $("#Department").val();
		let Course_Type = $("#Course_Type").val();
		let Batch = $("#Batch").val();
		let Course = $("#Course").val();
		let Semester = $("#Semester").val();
		let Section = $("#Section").val();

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

	$(document).ready(function () {

		loadCreditTotal();

		$("#Attendance_Month").on("change", function () {
			loadCreditTotal($(this).val());
		});

	});

	function loadCreditTotal(Month = "") {

		$.ajax({
			url: baseurl + "Reports/Get_Credit_Total",
			type: "POST",
			dataType: "json",
			data: { Month: Month },

			success: function (res) {

				let tbody = $("#Credit_Table tbody");
				tbody.empty();

				if (!res.status) {
					tbody.append(`
                    <tr>
                        <td colspan="4" class="text-center">No data found</td>
                    </tr>
                `);
					return;
				}

				let now = new Date();
				let today = now.toISOString().split('T')[0];

				let displayDate;
				let descriptionText;

				if (!Month) {

					
					displayDate = today;
					descriptionText = "Today Credit";

				} else {

					let selected = new Date(Month + "-01");

					
					if (selected.getFullYear() === now.getFullYear() &&
						selected.getMonth() === now.getMonth()) {

						displayDate = today;
						descriptionText = "Month-to-Date Credit";

					} else {

						
						let lastDay = new Date(
							selected.getFullYear(),
							selected.getMonth() + 1,
							0
						).toISOString().split('T')[0];

						displayDate = lastDay;
						descriptionText = "Monthly Credit";
					}
				}

				let formattedTotal = parseFloat(res.total || 0)
					.toLocaleString('en-IN', {
						minimumFractionDigits: 2,
						maximumFractionDigits: 2
					});

				tbody.append(`
                <tr>
                    <td>1</td>
                    <td>${displayDate}</td>
                    <td>${descriptionText}</td>
                    <td class="text-success font-weight-bold">
                        ${formattedTotal}
                    </td>
                </tr>
            `);
			}
		});
	}
});
