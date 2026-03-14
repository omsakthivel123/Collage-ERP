<style>
    .timetable-select {
        /* min-width: 100px !important; */
        width: 80px !important;
    }
</style>


<div class="main-container">
    <div class="pd-ltr-20">


        <div class="card-box mb-30">
            <h5 class="h5 pd-20" style="text-align:center;">Student TimeTable Assign</h5>


            <div class="container py-2">
                <div class="row">

                    <div class="col-md-3">
                        <div class="form-group">
                            <label>Class</label>
                            <select class="custom-select2 form-control" id="Class">
                            </select>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <label>Batch</label>
                            <select class="custom-select2 form-control" id="Batch">
                            </select>
                        </div>
                    </div>

                    <div class="col-md-2">
                        <div class="form-group">
                            <label>Section</label>
                            <select class="custom-select2 form-control" id="Section">
                            </select>
                        </div>
                    </div>

                    <div class="col-md-2" style="margin-top: 36px;">
                        <button class="button btn btn-secondary btn-sm" id="TimeTable_List">View</button>
                    </div>

                </div>


                <div class="mb-30 mt-30">
                    <div class="mb-4" id="Stu_TimeTable_List">
                        <div class="">
                            <div class="table-responsive">
                                <table class="table table-bordered table-sm">
                                    <thead>
                                        <tr>
                                            <th>Slno</th>
                                            <th>Day</th>
                                            <th>Period I</th>
                                            <th>Period II</th>
                                            <th>Break</th>
                                            <th>Period III</th>
                                            <th>Period IV</th>
                                            <th>Lunch Break</th>
                                            <th>Period V</th>
                                            <th>Period VI</th>
                                            <th>Break</th>
                                            <th>Period VII</th>
                                            <th>Period VIII</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php for ($d = 1; $d <= 6; $d++): ?>
                                            <tr>
                                                <td><?= $d ?>.</td>
                                                <td>Day-<?= str_pad($d, 2, "0", STR_PAD_LEFT) ?></td>

                                                <?php for ($h = 1; $h <= 8; $h++): ?>
                                                    <td>
                                                        <select id="day<?= $d ?>-hour<?= $h ?>" class="form-control timetable-select custom-select2">
                                                            <option value="">Select Subject</option>
                                                            <?php foreach ($subjects as $sub): ?>
                                                                <!-- Use Sub_Code as value, Sub_Name as text -->
                                                                <option value="<?= $sub['Sub_Code'] ?>"><?= $sub['Sub_Name'] ?></option>
                                                            <?php endforeach; ?>
                                                        </select>
                                                    </td>

                                                    <!-- Insert Break / Lunch -->
                                                    <?php if ($h == 2 || $h == 4 || $h == 6): ?>
                                                        <td>
                                                            <input type="text" class="form-control"
                                                                placeholder="<?= ($h == 2 || $h == 6) ? 'Break' : 'Lunch Break' ?>"
                                                                id="day<?= $d ?>-break<?= $h ?>">
                                                        </td>
                                                    <?php endif; ?>

                                                <?php endfor; ?>
                                            </tr>
                                        <?php endfor; ?>
                                    </tbody>
                                </table>
                            </div>

                            <div class="row justify-content-end py-3">
                                <div class="col-auto">
                                    <button type="button" class="btn btn-outline-danger btn-sm" id="Assign_TimeTable">Save</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>