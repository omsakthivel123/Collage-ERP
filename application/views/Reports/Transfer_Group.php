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
        /* Show ... for long content */
    }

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

    #Fess_Pending_Transfer_downloadExcel {
        min-width: 130px;
    }

    #Student_List_Table .delete-icon {
        font-size: 18px;
        color: #e53935;
        background: rgba(229, 57, 53, 0.1);
        padding: 8px 10px;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.25s ease;
    }

    #Student_List_Table .delete-icon:hover {
        background: #e53935;
        color: #fff;
        transform: scale(1.15);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    }
</style>

<div class="main-container">
    <div class="pd-ltr-20">

        <input type="hidden" id="Page_Name" value="Transfer_Page">

        <div class="card-box mb-30">

            <div class="card-header bg-primary text-center py-2">
                <h6 class="mb-0" style="color: white">Add Transation Group</h6>
            </div>
            <form>
                <div class="container-fluid py-2">
                    <div class="row">


                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Group Name</label>
                                <input type="text" class="form-control" name="Group_Name" id="Group_Name"
                                    placeholder="Enter Department">
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Transaction Type</label>
                                <select class="custom-select2 form-control" name="Transaction_Type"
                                    id="Transaction_Type">
                                    <option value="">Select Type</option>
                                    <option value="Income">Income</option>
                                    <option value="Expenses">Expenses</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-1" style="margin-top: 35px;;">
                            <div class="d-flex justify-content-center">
                                <button type="button" class="btn btn-success btn-sm" id="Save_Group">Add</button>
                            </div>

                        </div>

                    </div>

                </div>
            </form>



            <div class="container-fluid py-4" id="Student_List_Container">

                <table class="table hover multiple-select-row nowrap" id="Student_List_Table">
                    <thead>
                        <tr>
                            <th>S.NO</th>
                            <th>Group Name</th>
                            <th>Transaction Type</th>
                            <th>Entry Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>

            </div>

        </div>

        <script>
            document.addEventListener("DOMContentLoaded", function () {
                const today = new Date().toISOString().split('T')[0];
                document.getElementById("Date").value = today;
                document.getElementById("Date_Of_Leaving").value = today;
            });
        </script>
        <script
            src="<?= base_url('assets/Script/Fees_Management.js?v=' . filemtime(FCPATH . 'assets/Script/Fees_Management.js')) ?>"></script>
        