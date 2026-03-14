<style>
    .custom-popover {
        color: #fff;
        border: 1px solid #0056b3;
    }

    .custom-popover .popover-header {
        background: #0056b3 !important;
        color: #ffffff;
        font-weight: bold;
    }

    strong {
        color: black;
    }
</style>


<div class="main-container">
    <div class="pd-ltr-20">

        <input type="hidden" id="Page_Name" value="Assign_Student_Exam_Schedule_Page">

        <div class="card-box mb-30">
            <div class="card-header bg-primary text-center py-2">
                <h6 class="mb-0" style="color: white">Send Message To Absentees</h6>
            </div>

            <form>

                <div class="container-fluid py-2">
                    <div class="row">

                        <div class="col-md-2">
                            <div class="form-group">
                                <label>SMS Balance</label>
                                <input type="text" class="form-control" name="SMS_Balance" id="SMS_Balance" readonly>
                            </div>
                        </div>


                        <div class="col-md-2">
                            <div class="form-group">
                                <label>Sender ID</label>
                                <select class="custom-select2 form-control" name="SMS_Sender_ID" id="SMS_Sender_ID">
                                </select>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Date</label>
                                <input type="Date" class="form-control" name="SMS_Send_Date" id="SMS_Send_Date">
                            </div>
                        </div>

                        <div class="col-md-2">
                            <div class="form-group">
                                <label>Course Type</label>
                                <select class="custom-select2 form-control" name="Course_Type" id="Course_Type">
                                </select>
                            </div>
                        </div>

                        <div class="col-md-3" style="margin-top: 36px;">
                            <button type="button" class="btn btn-secondary btn-sm" id="View_Absent_Student">View</button>
                            <button type="button" class="btn btn-success btn-sm" id="Send_SMS_Parent">Send SMS</button>

                        </div>

                    </div>
                </div>

            </form>


            <div class="container-fluid py-4" id="Absent_Student_Table_Container">
                <div class="table-responsive">
                    <table class="table table-striped w-100" id="Absent_Student_Table">
                        <thead>
                            <tr>
                                <th class="text-center">S.NO</th>
                                <th class="text-center">Student ID</th>
                                <th class="text-center">Name</th>
                                <th class="text-center">Mobile</th>
                                <th class="text-center">Course</th>
                                <th class="text-center">Staus</th>
                                <th class="text-center">Gender</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>





                        </tbody>
                    </table>
                </div>
            </div>



        </div>

        <div id="toastBox"
            style="display:none; position:fixed; top:20px; right:20px; padding:14px 20px; 
                        background:#ffffff; color:#c0392b; border:1px solid #c0392b; border-radius:6px; 
                        box-shadow:0 4px 12px rgba(0,0,0,0.15); z-index:9999; font-weight:600; 
                        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;">
        </div>


        <script src="<?= base_url('assets/Script/SMS.js?v=' . filemtime(FCPATH . 'assets/Script/SMS.js')) ?>"></script>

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

        <div id="SmsLoader" style="
    display:none;
    position:fixed;
    top:0;
    left:0;
    width:100%;
    height:100%;
    background:rgba(0,0,0,0.4);
    z-index:99999;
    text-align:center;
">
            <div style="
        position:absolute;
        top:50%;
        left:50%;
        transform:translate(-50%, -50%);
        background:#fff;
        padding:25px 35px;
        border-radius:8px;
        box-shadow:0 5px 20px rgba(0,0,0,0.2);
    ">
                <i class="fa fa-spinner fa-spin" style="font-size:28px; color:#28a745;"></i>
                <div style="margin-top:10px; font-weight:600;">
                    Sending SMS... Please wait
                </div>
            </div>
        </div>