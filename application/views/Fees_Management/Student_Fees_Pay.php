<style>
    /* Custom popover styling */
    .custom-popover {
        color: #fff;
        border: 1px solid #0056b3;
    }

    .custom-popover .popover-header {
        background: #0056b3;
        color: #ffffff;
        font-weight: bold;
    }

    strong {
        color: black;
    }

    .nowrap {
        white-space: nowrap;
        /* Keep content in a single line */
        overflow: hidden;
        /* Hide overflow */
        text-overflow: ellipsis;
       
    }
</style>

<div class="main-container">
    <div class="pd-ltr-20">

        <input type="hidden" id="Page_Name" value="Student_Fees_List_Page">

        <div class="card-box mb-30">

            <div class="card-header bg-primary text-center py-2">
                <h6 class="mb-0" style="color: white">Fees List</h6>
            </div>
            <form>
                <div class="container-fluid py-2">
                    <div class="row">

                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Fees Type</label>
                                <select class="custom-select2 form-control" id="Fees_Type"></select>
                            </div>
                        </div>
                    </div>
                </div>
            </form>

            <div class="container-fluid py-4">
                <div class="table-responsive">
                    <table class="table hover  nowrap" id="your_table_id">
                        <thead>
                            <tr>
                                <th>S.No</th>
                                <th>Fees Type</th>
                                <th>Semester</th>
                                <th>Total</th>
                                <th>Concession</th>
                                <th>Balance</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>

                </div>
                <div class="d-flex justify-content-end mt-3">
                    <button type="button" class="btn btn-outline-success btn-sm" id="rzp-button">Pay Now</button>
                </div>
            </div>


            <!-- Razorpay Form -->
            <form id="razorpay-form" method="post" class="form-horizontal" role="form" action="<?php echo base_url('Fees/callback') ?>">
                <input type="hidden" id="order_id" name="order_id">
                <input type="hidden" id="payment_id" name="payment_id">
                <input type="hidden" id="selectedSemesters" name="selectedSemesters">
                <input type="hidden" id="totalAmount" name="totalAmount">
                <input type="hidden" id="signature_value" name="signature_value">
            </form>

        </div>



        <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
        <script src="<?= base_url('assets/Script/Fees_Management.js?v=' . filemtime(FCPATH . 'assets/Script/Fees_Management.js')) ?>"></script>