$(document).ready(function () {
	var Today = new Date();
	var Day = ("0" + Today.getDate()).slice(-2);
	var Month = ("0" + (Today.getMonth() + 1)).slice(-2);
	var Year = Today.getFullYear();
	var CurrentDate = Year + "-" + Month + "-" + Day;

	// $("#DOJ").val(CurrentDate);

	$.ajax({
		url: baseurl + "Route/Route_Details",
		type: "POST",

		success: function (response) {
			var ResponseData = JSON.parse(response);
			var Route_Details = ResponseData.Route_Details;

			$("#Route").empty();
			$("#From_Route").empty();
			$("#To_Route").empty();

			$("#Route").append(`<option value="">Select To Route</option>`);
			$("#From_Route").append(`<option value="">Select Form Route</option>`);
			$("#To_Route").append(`<option value="">Select To Route</option>`);

			Route_Details.forEach(function (item) {
				$("#From_Route").append(
					`<option value="${item.Route}">${item.Route}</option>`
				);
				$("#To_Route").append(
					`<option value="${item.Route}">${item.Route}</option>`
				);
				$("#Route").append(
					`<option value="${item.Route}">${item.Route}</option>`
				);
			});
		},
	});

	$.ajax({
		url: baseurl + "Route/Bus_Details",
		type: "POST",

		success: function (response) {
			var ResponseData = JSON.parse(response);
			var Bus_Details = ResponseData.Bus_Details;

			$("#Bus_Name").empty();

			$("#Bus_Name").append(`<option value="">Select Bus No</option>`);

			Bus_Details.forEach(function (item) {
				$("#Bus_Name").append(
					`<option value="${item.Bus_Number}">${item.Bus_Number}</option>`
				);
			});
		},
	});

	let CombinedAreas = new Set();

	function loadAreas(route) {
		$.ajax({
			url: baseurl + "Route/Area_Details",
			type: "POST",
			data: { Route: route },
			success: function (response) {
				let ResponseData = JSON.parse(response);
				let Area_Details = ResponseData.Area_Details;

				Area_Details.forEach((item) => {
					CombinedAreas.add(item.Area);
				});

				$("#Area").empty();
				$("#Area").append(`<option value="">Select Area</option>`);

				CombinedAreas.forEach((area) => {
					$("#Area").append(`<option value="${area}">${area}</option>`);
				});

				$("#Area").selectpicker("refresh");
			},
		});
	}

	$("#From_Route").on("change", function () {
		loadAreas($(this).val());
	});

	$("#To_Route").on("change", function () {
		loadAreas($(this).val());
	});

	$.ajax({
		url: baseurl + "Route/Mapping_Routes",
		type: "POST",

		success: function (response) {
			var ResponseData = JSON.parse(response);
			var Mapping_Routes = ResponseData.Mapping_Routes;

			$("#Mapping_Route").empty();

			$("#Mapping_Route").append(`<option value="">Select Bus Route</option>`);

			Mapping_Routes.forEach(function (item) {
				$("#Mapping_Route").append(
					`<option value="${item.Mapping_ID}">${item.From_Route}  -  ${item.To_Route}</option>`
				);
			});
		},
	});

	$("#Mapping_Route").on("change", function () {
		var Mapping_Route = $("#Mapping_Route").val();

		$.ajax({
			url: baseurl + "Route/Mapping_Area",
			type: "POST",
			data: { Mapping_Route },

			success: function (response) {
				var ResponseData = JSON.parse(response);
				var Mapping_Area = ResponseData.Mapping_Area;

				$("#Mapping_Area").empty();
				$("#Mapping_Area").append(`<option value="">Select Bus Area</option>`);

				Mapping_Area.forEach(function (item) {
					$("#Mapping_Area").append(
						`<option value="${item.Area}">${item.Area}</option>`
					);
				});
			},
		});
	});
});
