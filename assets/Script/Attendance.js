$(document).ready(function () {

    var Today = new Date();
    var Day = ("0" + Today.getDate()).slice(-2);
    var Month = ("0" + (Today.getMonth() + 1)).slice(-2);
    var Year = Today.getFullYear();
    var CurrentDate = Year + "-" + Month + "-" + Day;

    $("#Attendance_Date").val(CurrentDate);
    $("#Attendance_Month").val(CurrentDate);

$("#Faculy_Attendance_Log_Btn").on("click", function () {
    let value = $("#Attendance_Month").val();
    if (!value) {
        swal("Warning!", "Please select attendance month!", "warning");
        return;
    }

    let [year, month] = value.split("-");
    let Faculty_ID = $("#Token_No").val();

    if (!Faculty_ID) {
        swal("Warning!", "Please select faculty!", "warning");
        return;
    }

    $.ajax({
        url: baseurl + 'Attendance/Attendance_Log',
        type: 'POST',
        data: { Date: value, Faculty_ID: Faculty_ID },
        success: function (response) {
            let ResponseData = JSON.parse(response);
            let AttendanceData = Object.values(ResponseData.Attendance_Log || []);

            if (AttendanceData.length === 0) {
                swal("Attendance Logs Not Found!", "Please download or convert attendance before checking.", "warning");
                $("#calendarBody").html("");
                $("#totalPresent").text(0);
                $("#totalAbsent").text(0);
                $("#totalHolidays").text(0);
                return;
            }

            generateCalendar(parseInt(year), parseInt(month), AttendanceData);
        }
    });
});

function formatAMPM(timeString) {
    if (!timeString) return "";
    let parts = timeString.split(":");
    let hour = parseInt(parts[0], 10);
    let minute = parts[1];
    let ampm = hour >= 12 ? "PM" : "AM";
    hour = hour % 12;
    hour = hour ? hour : 12;
    return `${hour.toString().padStart(2, '0')}:${minute} ${ampm}`;
}

function generateCalendar(year, month, AttendanceData) {
    let totalPresent = 0, totalAbsent = 0, totalHolidays = 0;
    const today = new Date();
    const currentYear = today.getFullYear();
    const currentMonth = today.getMonth() + 1;
    const currentDay = today.getDate();
    const daysInMonth = new Date(year, month, 0).getDate();
    const firstDay = new Date(year, month - 1, 1).getDay();

    let calendarHTML = "";
    let dayCounter = 1;

    for (let row = 0; row < 6; row++) {
        calendarHTML += "<tr>";
        for (let col = 0; col < 7; col++) {

            if (row === 0 && col < firstDay) {
                calendarHTML += "<td></td>";
            } else if (dayCounter > daysInMonth) {
                calendarHTML += "<td></td>";
            } else {
                let d = dayCounter.toString().padStart(2, '0');
                let m = month.toString().padStart(2, '0');
                let dateStr = `${year}-${m}-${d}`;
                let record = AttendanceData.find(r => r.PunchDate === dateStr);

                let isPastDate =
                    year < currentYear ||
                    (year === currentYear && month < currentMonth) ||
                    (year === currentYear && month === currentMonth && dayCounter < currentDay);

                let bgColor = "";
                let timeHTML = "";

                if (!record) {
                    if (isPastDate) {
                        totalAbsent++;
                        bgColor = "#fd7878ff";
                    }
                } else {
                    let firstPunch = record.FirstPunch ? record.FirstPunch.split(" ")[1] : "";
                    let lastPunch = record.LastPunch ? record.LastPunch.split(" ")[1] : "";

                    firstPunch = formatAMPM(firstPunch);
                    lastPunch = formatAMPM(lastPunch);

                    if (firstPunch) timeHTML += `<div>${firstPunch}</div>`;
                    if (lastPunch) timeHTML += `<div>${lastPunch}</div>`;

                    if (firstPunch && lastPunch) {
                        if (isPastDate) totalPresent++;
                        bgColor = "#7eff7eff";
                    } else {
                        if (isPastDate) totalHolidays++;
                        bgColor = "#ffea76ff";
                    }
                }

                calendarHTML += `
                    <td style="background:${bgColor}; vertical-align: top;">
                        <span class="day-number">${dayCounter}</span>
                        ${timeHTML}
                    </td>
                `;
                dayCounter++;
            }
        }
        calendarHTML += "</tr>";
    }

    $("#calendarBody").html(calendarHTML);
    $("#totalPresent").text(totalPresent);
    $("#totalAbsent").text(totalAbsent);
    $("#totalHolidays").text(totalHolidays);
}







    $.ajax({
        url: baseurl + "Attendance/Faculty_Details",
        type: "POST",
        success: function (response) {
            var ResponseData = JSON.parse(response);
            var Faculty_Details = ResponseData.Faculty_Details;

            $("#Token_No").empty();
            $("#Token_No").append(`<option value="">Select Token No</option>`);

            Faculty_Details.forEach(function (item) {
                $("#Token_No").append(
                    `<option value="${item.FacultyID}">${item.FacultyID} - ${item.FirstName} ${item.LastName}</option>`
                );
            });
        },
        error: function () {
            console.error("Failed to load faculty details");
        }
    });

});
