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

    /* Remove container left padding only for download button */
    .left-fixed-btn {
        margin-left: -15px;
        /* cancels bootstrap container padding */
    }

    .nowrap {
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    #FeesType_Balance_Fees_downloadExcel {
        min-width: 130px;
    }

    .dataTables_filter {
        display: none !important;
    }
</style>

<div class="main-container">
    <div class="pd-ltr-20">

        <input type="hidden" id="Page_Name" value="Student_Fees_List_Page">

        <div class="card-box mb-30">


            <div class="card-header bg-primary text-center py-2">
                <h6 class="mb-0" style="color: white">Student Fees Balance By Fees Type List</h6>
            </div>

            <form>
                <div class="container-fluid py-2">
                    <div class="row">

                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Department</label>
                                <select class="custom-select2 form-control" name="Department" id="Department">
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2">
                            <div class="form-group">
                                <label>Course Type</label>
                                <select class="custom-select2 form-control" name="Course_Type" id="Course_Type">
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2">
                            <div class="form-group">
                                <label>Batch</label>
                                <select class="custom-select2 form-control" name="Batch" id="Batch">
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label>Course</label>
                                <select class="custom-select2 form-control" name="Course" id="Course">
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2">
                            <div class="form-group">
                                <label>Section</label>
                                <select class="custom-select2 form-control" name="Section" id="Section">
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label>Semester</label>
                                <select class="custom-select2 form-control" name="Semester" id="Semester">
                                </select>
                            </div>
                        </div>

                        <div class="row justify-content-end" style="margin-top: 35px;">
                            <div class="col-auto">
                                <button type="button" class="btn btn-outline-success btn-sm submit" id="Fees_Paid_Students">View</button>
                            </div>
                        </div>

                    </div>
                </div>
            </form>


            <div class="container-fluid py-4" id="Student_List_Container">
                <div class="d-flex justify-content-end mb-2">
                    <input type="text"
                        id="CollectFees_Search"
                        class="form-control form-control-sm"
                        placeholder="Enter Roll No / Student ID / Name"
                        style="width: 280px;">
                </div>

                <div class="table-responsive">
                    <table class="table  nowrap"
                        id="Student_Payments_Table"
                        style="width:100%">

                        <thead>
                            <tr>
                                <th>S.No</th>
                                <th>Roll No</th>
                                <th>Student ID</th>
                                <th>Student Name</th>
                                <th>Department</th>
                                <th>Course</th>
                                <th>Semester</th>
                                <th>Fees Type</th>
                                <th class="text-right">Fees Amount</th>
                                <th class="text-right">Concession Amount</th>
                                <th class="text-right">Paid Amount</th>
                                <th class="text-right">Pending Amount</th>
                            </tr>
                        </thead>

                        <tbody></tbody>

                        <tfoot>
                            <tr style="font-weight:bold; background:#f2f2f2;">
                                <th colspan="8" class="text-right">Total</th>
                                <th class="text-right" id="Total_Fees">0.00</th>
                                <th class="text-right" id="Total_Concession">0.00</th>
                                <th class="text-right" id="Total_Paid">0.00</th>
                                <th class="text-right" id="Total_Pending">0.00</th>
                            </tr>
                        </tfoot>

                    </table>
                </div>

            </div>


        </div>

        <script src="<?= base_url('assets/Script/Fees_Management.js?v=' . filemtime(FCPATH . 'assets/Script/Fees_Management.js')) ?>"></script>
        <script src="<?= base_url('assets/Script/Reports.js?v=' . filemtime(FCPATH . 'assets/Script/Reports.js')) ?>"></script>

        <div id="toastBox"
            style="display:none; position:fixed; top:20px; right:20px; padding:14px 20px; 
                        background:#ffffff; color:#c0392b; border:1px solid #c0392b; border-radius:6px; 
                        box-shadow:0 4px 12px rgba(0,0,0,0.15); z-index:9999; font-weight:600; 
                        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;">
        </div>

        <script>
            $(document).ready(function() {
                $('.custom-select2').select2();
                $('[data-toggle="popover"]').popover();

                $(document).on('click', function(e) {
                    $('[data-toggle="popover"]').each(function() {
                        if (!$(this).is(e.target) && $(this).has(e.target).length === 0 && $('.popover').has(e.target).length === 0) {
                            $(this).popover('hide');
                        }
                    });
                });
            });

            function showToastList(messages) {
                let audio = new Audio('<?php echo base_url("assets/Sounds/Errors/Missing_Feilds.mp3") ?>');
                audio.play();
                let box = document.getElementById("toastBox");
                let html = "<strong>Please fill the following fields:</strong><ul>";
                messages.forEach(msg => html += "<li>" + msg + "</li>");
                html += "</ul>";
                box.innerHTML = html;
                box.style.display = "block";
                box.style.right = "20px";
                setTimeout(() => {
                    box.style.right = "-350px";
                }, 4000);
            }
        </script>