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

    .mark-input.is-invalid {
        border: 2px solid #dc3545 !important;
        background-color: #fff5f5;
    }

    .mark-input.is-valid {
        border: 2px solid #28a745 !important;
        background-color: #f6fff8;
    }

    .row-success {
        background-color: #d4edda !important;
        transition: 0.3s;
    }

    .rating-group {
        display: flex;
        align-items: center;
        gap: 20px;
        /* spacing between options */
        flex-wrap: nowrap;
        /* prevent wrapping */
    }

    .rating-group input[type="radio"] {
        margin-right: 5px;
    }
</style>

<div class="main-container">
    <div class="pd-ltr-20">


        <div class="card-box mb-30">
            <div class="card-header bg-primary text-center py-2">
                <h6 class="mb-0" style="color: white">Student FeedBack</h6>
            </div>

            <form>
                <!-- <input type="hidden" name="Department" id="Department" value="<?php echo $Department; ?>"> -->

                <div class="container py-2">
                    <div class="row">
                        <input type="hidden" id="Page_Name" value="Student_Semester_Attendance_Report">

                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Academic Year</label>
                                <select class="custom-select2 form-control" name="Academic_Year" id="Academic_Year">
                                </select>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Semester</label>
                                <select class="custom-select2 form-control" name="Semester_Type" id="Semester_Type">
                                    <option value="">Select Semester Type</option>
                                    <option value="ODD">Odd Semester</option>
                                    <option value="EVEN">Even Semester</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-1" style="margin-top: 36px;">
                            <div>
                                <button type="button" class="btn btn-success btn-sm" id="View">View</button>
                            </div>
                        </div>

                    </div>
                </div>

                <div class="card-box mb-30" id="Feedback_Card" style="display:none;">

                    <div class="card-header bg-light py-2">
                        <h6 class="mb-0 text-danger">Feedback Analysis</h6>
                    </div>

                    <div class="pd-20 table-responsive">

                        <div class="row" id="ReportContainer">
                            <!-- Charts load here -->
                        </div>

                    </div>

                </div>


        </div>

        <div id="toastBox" style="display:none; position:fixed; top:20px; right:20px; padding:14px 20px; 
                        background:#ffffff; color:#c0392b; border:1px solid #c0392b; border-radius:6px; 
                        box-shadow:0 4px 12px rgba(0,0,0,0.15); z-index:9999; font-weight:600; 
                        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;">
        </div>

        <script
            src="<?= base_url('assets/Script/Student.js?v=' . filemtime(FCPATH . 'assets/Script/Student.js')) ?>"></script>

        <script src="https://code.highcharts.com/highcharts.js"></script>

        <script>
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

        <?php if ($this->session->flashdata('swal')):
            $swal = $this->session->flashdata('swal'); ?>

            <script>
                swal({
                    title: "<?php echo $swal['title']; ?>",
                    text: "<?php echo $swal['message']; ?>",
                    type: "<?php echo $swal['type']; ?>",
                    confirmButtonClass: "btn btn-success",
                    buttonsStyling: false
                });
            </script>

        <?php endif; ?>