<div class="main-container">
    <div class="pd-ltr-20">
        <div class="card-box mb-30">
            <div class="container-fluid">
                <form method="POST">

                    <div class="row py-3">
                        <div class="form-group col-md-3">
                            <label>Attendance Month</label>
                            <input type="date" class="form-control" id="Attendance_Month">
                        </div>

                        <div class="form-group col-md-4">
                            <label>Token No</label>
                            <select class="custom-select2 form-control" id="Token_No"></select>
                        </div>

                        <div class="col-md-2" style="margin-top: 36px;">
                            <button type="button" class="button btn btn-secondary btn-sm" id="Faculy_Attendance_Log_Btn">View</button>
                        </div>
                    </div>

                    <div class="row mt-4">

                        <!-- Calendar -->
                        <div class="col-md-8">
                            <div class="calendar-container">
                                <div class="calendar-header">
                                    <h2>Attendance Calendar</h2>
                                </div>

                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>Sun</th>
                                            <th>Mon</th>
                                            <th>Tue</th>
                                            <th>Wed</th>
                                            <th>Thu</th>
                                            <th>Fri</th>
                                            <th>Sat</th>
                                        </tr>
                                    </thead>
                                    <tbody id="calendarBody"></tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Summary -->
                        <div class="col-md-4">
                            <div class="attendance-summary p-3 rounded shadow-sm bg-light">
                                <h4 class="mb-3">Attendance Summary</h4>
                                <ul class="list-group">
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        Total Present
                                        <span class="badge bg-success rounded-pill" id="totalPresent">0</span>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        Total Absent
                                        <span class="badge bg-danger rounded-pill" id="totalAbsent">0</span>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        Total Holidays
                                        <span class="badge bg-warning text-dark rounded-pill" id="totalHolidays">0</span>
                                    </li>
                                </ul>
                            </div>
                        </div>

                    </div>

                </form>
            </div>
        </div>

<style>
    table th { background: #d0bbffff; text-align: center; }
    table td { height: 100px; vertical-align: top; padding: 5px; position: relative; }
    .day-number { position: absolute; top: 5px; right: 5px; font-size: 13px; color: #444; }
    td .day-number {
    display: block;
    font-weight: bold;
    margin-bottom: 5px;
}
td div {
    font-size: 12px;
}

</style>

