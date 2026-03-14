<style>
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
        overflow: hidden;
        text-overflow: ellipsis;

    }


    .left-fixed-btn {
        margin-left: -15px;

    }

    .nowrap {
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    #Balance_Fees_downloadExcel {
        min-width: 130px;
    }


    .premium-table-wrapper {
        background: #ffffff;
        border-radius: 14px;
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.06);
        overflow: hidden;
    }

    .premium-table {
        width: 100%;
        border-collapse: collapse;
        font-family: 'Segoe UI', sans-serif;
    }

    
    .premium-table thead {
        background: linear-gradient(90deg, #4e73df, #224abe);
        color: #fff;
    }

    .premium-table thead th {
        padding: 14px;
        font-weight: 600;
        font-size: 14px;
        letter-spacing: 0.5px;
        text-align: left;
    }

    .premium-table thead th:last-child {
        text-align: right;
    }

    .premium-table tbody td {
        padding: 14px;
        border-bottom: 1px solid #f1f1f1;
        font-size: 14px;
        text-align: left;
    }

    
    .premium-table tbody td:last-child {
        text-align: right;
        font-weight: 600;
        color: #16a34a;
    }

    
    .premium-table tbody tr:hover {
        background-color: #f8f9ff;
        transition: 0.2s ease-in-out;
    }

   
    .premium-table tbody tr:nth-child(even) {
        background-color: #fafafa;
    }

    
    .premium-table tbody tr:last-child {
        background: #eef2ff;
        font-weight: bold;
        font-size: 15px;
    }
</style>

<div class="main-container">
    <div class="pd-ltr-20">

        <input type="hidden" id="Page_Name" value="Transfer_Page">

        <div class="card-box mb-30">
            <div class="card-header bg-primary text-center py-2">
                <h6 class="mb-0" style="color: white">Date & Month Payments</h6>
            </div>

            <form>
                <div class="container-fluid py-3">
                    <div class="row">
                        <div class="col-md-3">
                            <label>Month</label>
                            <input type="month" id="Attendance_Month" name="Month" class="form-control"
                                value="<?= date('Y-m'); ?>">
                        </div>
                    </div>
                </div>

            </form>


            <div class="container-fluid py-4" id="Student_List_Container">

                <div class="premium-table-wrapper">
                    <table id="Credit_Table" class="premium-table">
                        <thead>
                            <tr>
                                <th style="width:70px;">S.No</th>
                                <th style="width:180px;">Entry Date</th>
                                <th>Description</th>
                                <th style="width:160px;" class="text-right">Credit (₹)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Data loads here -->
                        </tbody>
                    </table>
                </div>

            </div>


        </div>


        <script
            src="<?= base_url('assets/Script/Fees_Management.js?v=' . filemtime(FCPATH . 'assets/Script/Reports.js')) ?>"></script>


        <script>
            document.addEventListener("DOMContentLoaded", function () {
                let today = new Date().toISOString().split('T')[0];
                document.getElementById("From_Date").value = today;
                document.getElementById("To_Date").value = today;
            });
        </script>