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

    .switch {
    position: relative;
    display: inline-block;
    width: 44px;
    height: 22px;
}
.switch input {
    opacity: 0;
    width: 0;
    height: 0;
}
.slider {
    position: absolute;
    cursor: pointer;
    inset: 0;
    background-color: #ccc;
    transition: .4s;
}
.slider:before {
    position: absolute;
    content: "";
    height: 18px;
    width: 18px;
    left: 2px;
    bottom: 2px;
    background-color: white;
    transition: .4s;
}
input:checked + .slider {
    background-color: #28a745;
}
input:checked + .slider:before {
    transform: translateX(22px);
}
.slider.round {
    border-radius: 30px;
}
.slider.round:before {
    border-radius: 50%;
}
</style>

<div class="main-container">
    <div class="pd-ltr-20">

        <input type="hidden" id="Page_Name" value="Assign_Student_Exam_Schedule_Page">

        <div class="card-box mb-30">
            <div class="card-header bg-primary text-center py-2">
                <h6 class="mb-0" style="color: white">Assign HOD</h6>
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


                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Faculty</label>
                                <select class="custom-select2 form-control" name="Faculty" id="Faculty">
                                </select>
                            </div>
                        </div>





                        <div class="col-md-1" style="margin-top: 36px;">
                            <button type="button" class="btn btn-secondary btn-sm" id="Assign_HOD_Btn">Assign</button>
                        </div>

                    </div>
                </div>

            </form>


            <?php if (!empty($Assign_HOD_Details)) { ?>
                <div class="container-fluid py-4" id="Assigned_HOD_Table_Container">
                    <div class="table-responsive">
                        <table class="table table-striped w-100" id="Assigned_HOD_Table">
                            <thead>
                                <tr>
                                    <th class="text-center">S.NO</th>
                                    <th class="text-center">Department</th>
                                    <th class="text-center">Faculty</th>
                                    <th class="text-center">UserName</th>
                                    <th class="text-center">Password</th>
                                    <th class="text-center">Status</th>
                                    <th class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $i = 1;
                                foreach ($Assign_HOD_Details as $row) { ?>
                                    <tr>
                                        <td class="text-center"><?= $i++; ?></td>
                                        <td class="text-center"><?= $row->Department; ?></td>
                                        <td class="text-center"><?= $row->Faculty_Name; ?></td>
                                        <td class="text-center"><?= $row->UserName; ?></td>
                                        <td class="text-center"><?= $row->Password; ?></td>
                                        <td class="text-center">
                                            <label class="switch">
                                                <input type="checkbox"
                                                    <?= ($row->Status === 'Active') ? 'checked' : '' ?>
                                                    onchange="toggleHodStatus(
                '<?= $row->Faculty_ID ?>',
                '<?= $row->Department ?>',
                '<?= $row->UserName ?>',
                this
            )">
                                                <span class="slider round"></span>
                                            </label>
                                        </td>

                                        <td class="text-center">
                                            <!-- Info -->
                                            <a href="javascript:void(0);"
                                                data-toggle="popover"
                                                data-html="true"
                                                data-trigger="click"
                                                data-template='<div class="popover custom-popover" role="tooltip">
                                                     <div class="arrow"></div>
                                                     <h3 class="popover-header"></h3>
                                                     <div class="popover-body"></div>
                                                   </div>'
                                                data-content="
                                        <strong>Created By:</strong> <?= $row->CreatedBy ?><br>
                                        <strong>Created Time:</strong> <?= $row->CreatedTime ?><br>
                                        <strong>Updated By:</strong> <?= $row->UpdatedBy ?><br>
                                        <strong>Updated Time:</strong> <?= $row->UpdatedTime ?><br>"
                                                title="Information"
                                                style="color:#17a2b8; font-size:20px; margin-right:8px;">
                                                <i class="fa fa-info-circle"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            <?php } else { ?>
                <p class="text-center text-muted">No HOD assigned yet.</p>
            <?php } ?>


        </div>

        <div id="toastBox"
            style="display:none; position:fixed; top:20px; right:20px; padding:14px 20px; 
                        background:#ffffff; color:#c0392b; border:1px solid #c0392b; border-radius:6px; 
                        box-shadow:0 4px 12px rgba(0,0,0,0.15); z-index:9999; font-weight:600; 
                        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;">
        </div>


        <script src="<?= base_url('assets/Script/Admin.js?v=' . filemtime(FCPATH . 'assets/Script/Admin.js')) ?>"></script>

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
        <script>
function toggleHodStatus(facultyID, department, UserName, el) {

    let hodStatus   = el.checked ? 'Active' : 'Inactive';
    let loginStatus = el.checked ? 'Yes' : 'No';

    fetch("<?= base_url('Management/Toggle_Hod_Status') ?>", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body:
            "Faculty_ID=" + facultyID +
            "&Department=" + encodeURIComponent(department) +
            "&UserName=" + UserName +
            "&HodStatus=" + hodStatus +
            "&LoginStatus=" + loginStatus
    })
    .then(res => res.json())
    .then(data => {
        if (!data.success) {
            alert(data.message || 'Update failed');
            el.checked = !el.checked; // rollback
        }
    });
}
</script>
