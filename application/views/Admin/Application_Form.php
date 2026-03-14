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


    #Faculty_Attendance_Table tbody tr:hover {
        background-color: #fafafa !important;

    }



    .modal-header {
        position: relative;
    }

    .clean-close {
        position: absolute;
        top: 14px;
        right: 18px;
        background: none !important;
        border: none !important;
        box-shadow: none !important;
        font-size: 36px;
        font-weight: 300;
        color: #ffffff !important;
        cursor: pointer;
        padding: 0;
        line-height: 1;
    }

    .clean-close:focus {
        outline: none;
        box-shadow: none;
    }

    .clean-close:hover {
        opacity: 0.8;
    }



    .modal-dialog {
        display: flex;
        align-items: center;
        min-height: 100vh;
    }


    .custom-modal-size {
        max-width: 1050px;
        width: 100%;
    }


    .modal-content {
        border-radius: 12px;
        overflow: hidden;
    }


    .modal-body {
        padding: 45px !important;
    }




    .modal-body .form-control,
    .modal-body .form-select,
    .select2-container .select2-selection--single {
        height: 44px !important;
    }


    .modal-header {
        background: linear-gradient(90deg, #2a00ff, #3e00ff);
    }


    .modal-footer {
        border-top: none !important;
    }

    .select2-container {
        width: 100% !important;
    }

    .select2-container .select2-selection--single {
        display: flex;
        align-items: center;
    }


    .custom-tooltip-box {
        position: absolute;
        background: #5f5f5f;
        color: #ffffff;
        padding: 10px 14px;
        border-radius: 6px;
        font-size: 13px;
        line-height: 1.6;
        box-shadow: 0 6px 18px rgba(0, 0, 0, 0.25);
        z-index: 9999;
        white-space: nowrap;
    }
</style>

<div class="main-container">
    <div class="pd-ltr-20">

        <input type="hidden" id="Page_Name" value="Faculty_Daily_Attendance_Page">

        <div class="card-box mb-30">

            <div class="card-header bg-primary py-2 px-3 d-flex justify-content-between align-items-center">
                <h6 class="mb-0" style="color: white">
                    Application Form
                </h6>

                <div class="add-user-btn" id="Add_Person" style="Color: white">
                    <i class="fa fa-user-plus"></i>
                </div>
            </div>


            <form>
                <div class="container-fluid py-2">
                    <div class="row align-items-end">
                        <div class="form-group col-md-3">
                            <label>Year</label>
                            <select class="form-control custom-select2" name="Year" id="Year">
                            </select>
                        </div>
                    </div>
                </div>
            </form>


            <div class="container-fluid py-4" id="Faculty_Attendance_Container">
                <div class="table-responsive">
                    <table class="table hover multiple-select-row nowrap" id="Application_Table">
                        <thead>
                            <tr>
                                <th class="datatable-nosort">S.NO</th>
                                <th>Application No</th>
                                <th>Student Name</th>
                                <th>Mobile No</th>
                                <th>Alternative Mobile NO</th>
                                <th>Course Type</th>
                                <th>Department Name</th>
                                <th>Course</th>
                                <th>Remark</th>
                                <th>Status</th>
                                <th class="text-center bg-light" style="width:100px;">
                                    <i class="fa fa-cogs mr-1"></i> Action
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- <tr>
                                <td colspan="7" class="text-center">
                                    Select date and click View
                                </td>
                            </tr> -->
                        </tbody>
                    </table>
                </div>
            </div>

        </div>

    </div>
</div>

<div class="modal fade" id="ApplicationModal" tabindex="-1">
    <div class="modal-dialog modal-xl modal-dialog-centered custom-modal-size">
        <div class="modal-content">

            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" style="color: white">New Student Application Form</h5>
                <button type="button" class="clean-close" data-dismiss="modal" aria-label="Close">
                    &times;
                </button>
            </div>

            <div class="modal-body px-4">

                <!-- FIRST ROW -->
                <div class="row mb-5">
                    <div class="col-md-3">
                        <label class="form-label">Application No</label>
                        <input type="text" class="form-control" id="Application_No">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Student Name</label>
                        <input type="text" class="form-control" id="Student_Name">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Mobile No</label>
                        <input type="text" class="form-control" id="Student_Mobile">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Alt Mobile No</label>
                        <input type="text" class="form-control" id="Alt_Mobile_No">
                    </div>
                </div>

                <div class="col-md-3 mt-4" id="Status_Group" style="display:none;">
                    <label class="form-label">Status</label>
                    <select class="form-select custom-select2" id="Status">
                        <option value="">Select Status</option>
                        <option value="Joined">Joined</option>
                        <option value="Not Joined">Not Joined</option>
                    </select>
                </div>

                <!-- SECOND ROW -->
                <div class="row">
                    <div class="col-md-3">
                        <label class="form-label">Department</label>
                        <select class="form-select custom-select2" id="Department"></select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Course Type</label>
                        <select class="form-select custom-select2" id="Course_Type"></select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Course</label>
                        <select class="form-select custom-select2" id="Course"></select>
                    </div>
                </div>

            </div>
            <div class="modal-footer justify-content-end">
                <button type="button" id="Add_Application" class="btn btn-success">
                    Save
                </button>
            </div>
        </div>
    </div>

</div>



<script src="<?= base_url('assets/Script/Admin.js?v=' . filemtime(FCPATH . 'assets/Script/Admin.js')) ?>"></script>
<script src="<?= base_url('assets/Script/Default.js?v=' . filemtime(FCPATH . 'assets/Script/Default.js')) ?>"></script>


<!-- <div id="toastBox" style="display:none; position:fixed; top:20px; right:20px; padding:14px 20px;
                background:#fff; color:#c0392b; border:1px solid #c0392b; border-radius:6px;
                box-shadow:0 4px 12px rgba(0,0,0,0.15); z-index:9999; font-weight:600;">
</div> -->
<script>

    $(document).ready(function () {


        $("#Add_Person").on("click", function () {
            $("#ApplicationModal").modal("show");
        });


        $('.custom-select2').select2({
            dropdownParent: $('#ApplicationModal'),
            width: '100%'
        });

    });

    function showToastList(messages) {
        let audio = new Audio('<?= base_url("assets/Sounds/Errors/Missing_Feilds.mp3") ?>');
        audio.play();

        let box = document.getElementById("toastBox");
        let html = "<strong>Please fill the following fields:</strong><ul>";
        messages.forEach(m => html += `<li>${m}</li>`);
        html += "</ul>";

        box.innerHTML = html;
        box.style.display = "block";
        box.style.right = "20px";

        setTimeout(() => {
            box.style.right = "-350px";
        }, 4000);
    }
</script>

<script>
    $(document).on("mouseenter", ".custom-tooltip-trigger", function (e) {

        let entryBy = $(this).data("entryby");
        let entryDate = $(this).data("entrydate");
        let modifiedBy = $(this).data("modifiedby");
        let modifiedDate = $(this).data("modifieddate");

        let tooltip = `
        <div class="custom-tooltip-box">
            Entry By: ${entryBy}<br>
            Entry Date: ${entryDate}<br>
            Modified By: ${modifiedBy}<br>
            Modified Date: ${modifiedDate}
        </div>
    `;

        $("body").append(tooltip);

        let tooltipWidth = $(".custom-tooltip-box").outerWidth();
        let iconOffset = $(this).offset();

        $(".custom-tooltip-box").css({
            top: iconOffset.top - 10,
            left: iconOffset.left - tooltipWidth - 15
        });

    }).on("mouseleave", ".custom-tooltip-trigger", function () {

        $(".custom-tooltip-box").remove();

    });
</script>


<script>
    $(document).ready(function () {

        let currentYear = new Date().getFullYear();
        let yearSelect = $("#Year");


        if (yearSelect.hasClass("select2-hidden-accessible")) {
            yearSelect.select2('destroy');
        }

        yearSelect.empty();

        for (let i = 0; i < 6; i++) {
            let year = currentYear - i;
            yearSelect.append(`<option value="${year}">${year}</option>`);
        }

        yearSelect.val(currentYear);
        yearSelect.select2();
    });
</script>