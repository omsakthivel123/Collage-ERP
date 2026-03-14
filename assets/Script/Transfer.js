$(document).ready(function () {
	var Today = new Date();
	var Day = ("0" + Today.getDate()).slice(-2);
	var Month = ("0" + (Today.getMonth() + 1)).slice(-2);
	var Year = Today.getFullYear();
	var CurrentDate = Year + "-" + Month + "-" + Day;

	$("#Batch_Starting_Date").val(CurrentDate);
	$("#Batch_Ending_Date").val(CurrentDate);

	var Lcode = $("#Campus_ID").val();

	$.ajax({
		url: baseurl + "Master/Class",
		type: "POST",
		data: { Lcode },
		success: function (response) {
			var ResponseData = JSON.parse(response);
			var Class_Details = ResponseData.Class_Details;

			$("#Class_Details_Table tbody").empty();

			$.each(Class_Details, function (index, item) {
				var row = `
                    <tr>
                        <td>${index + 1}</td>
                        <td>${item.Class}</td>
                    <td><input type="text" class="form-control" style="width:100px;" /></td>
                    <td><input type="text" class="form-control" style="width:100px;" /></td>
                    <td><input type="text" class="form-control" style="width:100px;" /></td>
                    <td><input type="text" class="form-control" style="width:100px;" /></td>

                    </tr>`;
				$("#Class_Details_Table tbody").append(row);
			});
		},
	});

	$("#Master_Details_Update_Btn").on("click", function () {

		var Batch = $("#Acadamic_Year").val();
		var Batch_Starting_Date = $("#Batch_Starting_Date").val();
		var Batch_Ending_Date = $("#Batch_Ending_Date").val();

		var Table_Data = [];

		$("#Class_Details_Table tbody tr").each(function () {
			var className = $(this).find("td:eq(1)").text(); // Class column

			var col1 = $(this).find("td:eq(2) input").val();
			var col2 = $(this).find("td:eq(3) input").val();
			var col3 = $(this).find("td:eq(4) input").val();
			var col4 = $(this).find("td:eq(5) input").val();

			Table_Data.push({
				Class: className,
				Section_I: col1,
				Section_II: col2,
				Section_III: col3,
				Section_IV: col4,
			});
		});

		$.ajax({
			url: baseurl + "Transfer/Master_Details",
			type: "POST",
			data: {
				Batch,
				Batch_Starting_Date,
				Batch_Ending_Date,
				Table_Data,
			},
			success: function (response) {
				var ResponseData = JSON.parse(response);
				var Master_Details = ResponseData.Master_Details;

				if (Master_Details == 1) {
					swal({
						title: "Academic Master",
						icon: "success",
						text: "Details have been updated successfully.",
						type: "success",
						showCancelButton: true,
						confirmButtonClass: "btn btn-success",
						cancelButtonClass: "btn btn-danger",
					});
				} else {
					swal({
						title: "Academic Master",
						icon: "warning",
						text: "Failed to insert Academic Master details. Please check and try again.",
						type: "success",
						showCancelButton: true,
						confirmButtonClass: "btn btn-success",
						cancelButtonClass: "btn btn-danger",
					});
				}
			},
		});
	});
});
