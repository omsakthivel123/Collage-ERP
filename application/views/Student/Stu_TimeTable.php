<style>
#Student_Mark_View_Table {
	width: 100% !important;
}
.dataTables_wrapper {
	width: 100%;
}
</style>


<div class="main-container">
    <div class="pd-ltr-20">

        <!-- ================= FILTER SECTION ================= -->
        <div class="card-box mb-30">
            <div class="container-fluid py-3">
                <div class="row">

                    <!-- Semester Dropdown -->
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>Select Semester</label>
                            <select class="form-control custom-select2" id="Semester" name="Semester">
                            </select>
                        </div>
                    </div>

                    <!-- View Button -->
                    <div class="col-md-2" style="margin-top:30px;">
                        <button class="btn btn-primary" id="Student_TimeTable_View_Btn">
                            View
                        </button>
                    </div>

                </div>
            </div>
        </div>

        <div class="card-box mb-30 d-none" id="Student_Mark_View">
            <div class="container-fluid py-4">

                <h4 class="text-center mb-4">Student Mark Report</h4>

                <div>
                    <table class="table table-bordered table-striped" id="Student_Mark_View_Table" style="width:100%">
                        <thead>
                                <tr>
                                    <th>Day</th>
                                    <th>Hour1</th>
                                    <th>Hour2</th>
                                    <th>Hour3</th>
                                    <th>Hour4</th>
                                    <th>Hour5</th>
                                    <th>Hour6</th>
                                   
                                </tr>
                            </thead>
                        <tbody id="mark_report_body">
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
       


        <script src="<?= base_url('assets/Script/TimeTable.js?v=' . filemtime(FCPATH . 'assets/Script/TimeTable.js')) ?>"></script>