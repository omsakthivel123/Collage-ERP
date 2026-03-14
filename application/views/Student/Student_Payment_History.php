<style>
    #Student_Mark_View_Table {
        width: 100% !important;
    }

    .dataTables_wrapper {
        width: 100%;
    }

    .print-receipt {
        background-color: #28a745 !important;
        border-color: #28a745 !important;
        font-size: 13px;
        padding: 4px 10px;
        border-radius: 4px;
    }

    .print-receipt i {
        font-size: 13px;
    }

    .print-receipt:hover {
        background-color: #218838 !important;
        border-color: #1e7e34 !important;
    }
</style>


<div class="main-container">
    <div class="pd-ltr-20">

        <!-- ================= FILTER SECTION ================= -->
        <div class="card-box mb-30">
  <div class="card-box mb-30">
            <div class="card-header bg-primary py-2 d-flex justify-content-between align-items-center">
                <h6 class="mb-0 text-white"> Fees Paid Details</h6>
                
            </div>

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
                        <button class="btn btn-primary" id="Student_Payment_View_Btn">
                            View
                        </button>
                    </div>

                </div>
            </div>
        </div>

        <div class="card-box mb-30 d-none" id="Student_Payment_View">
            <div class="container-fluid py-4">

                <div class="table-responsive">
                    <table class="table table-bordered table-striped" id="Student_Payment_Table" style="width:100%">
                        <thead>
                            <tr>
                                <th>S.NO</th>
                                <th>Payment Date</th>
                                <th>Amount</th>
                                <th>Payment Mode</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody id="payment_report_body">
                        </tbody>
                    </table>
                </div>

            </div>
        </div>

   </div>
   

        <script
            src="<?= base_url('assets/Script/TimeTable.js?v=' . filemtime(FCPATH . 'assets/Script/TimeTable.js')) ?>"></script>
        <script
            src="<?= base_url('assets/Script/Fees_Management.js?v=' . filemtime(FCPATH . 'assets/Script/Fees_Management.js')) ?>"></script>