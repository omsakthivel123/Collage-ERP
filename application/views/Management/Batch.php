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

    td {
        color: #474747ff;
    }

    .switch {
        position: relative;
        display: inline-block;
        width: 42px;
        height: 22px;
    }

    .switch input {
        display: none;
    }

    .switch {
        position: relative;
        display: inline-flex;
        /* 🔥 KEY FIX */
        align-items: center;
        /* 🔥 Vertical align fix */
        width: 42px;
        height: 22px;
        margin: 0;
    }

    .slider {
        position: absolute;
        cursor: pointer;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: #dc3545;
        transition: .3s;
        border-radius: 34px;
    }

    .slider:before {
        position: absolute;
        content: "";
        height: 16px;
        width: 16px;
        left: 3px;
        bottom: 3px;
        background-color: white;
        transition: .3s;
        border-radius: 50%;
    }

    input:checked+.slider {
        background-color: #28a745;
    }

    input:checked+.slider:before {
        transform: translateX(20px);
    }
</style>

<div class="main-container">
    <div class="pd-ltr-20">


        <div class="card-box mb-30">
            <div class="card-header bg-primary text-center py-2">
                <h6 class="mb-0 text-white">Add Batch Details</h6>
            </div>

            <div class="container-fluid py-2">
                <div class="row">
                    <input type="hidden" id="Page_Name" value="Course_Add_Page">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Batch Start and End *</label>

                            <!-- Date Range Picker -->
                            <input type="text"
                                class="form-control"
                                id="Batch_Date_Range"
                                placeholder="Select Date Range"
                                autocomplete="off">
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Batch</label>

                            <!-- Auto Generated -->
                            <input type="text"
                                class="form-control"
                                id="Batch"
                                placeholder="Auto Generated"
                                readonly>
                        </div>
                    </div>

                    <div class="col-md-2">
                        <div class="form-group">
                            <label>Course Type</label>
                            <select class="custom-select2 form-control" id="Course_Type">
                            </select>
                        </div>
                    </div>

                    <div class="col-md-2" style="margin-top: 35px;">
                        <button type="button" class="btn btn-success btn-sm" id="Add_Batch">
                            Add Batch
                        </button>
                    </div>
                </div>
            </div>

            <?php
            $semesters = [
                'Semester I',
                'Semester II',
                'Semester III',
                'Semester IV',
                'Semester V',
                'Semester VI'
            ];
            ?>

            <div class="container-fluid py-4">
                <div class="table-responsive">
                    <table class="table hover nowrap">

                        <thead>
                            <tr>
                                <th>S.NO</th>
                                <th>Course Type</th>
                                <th>Batch</th>
                                <th>From Date</th>
                                <th>To Date</th>
                                <th>Semester</th>
                                <th>Batch Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php
                            $I = 1;

                            if (!empty($Batch_List)) {
                                foreach ($Batch_List as $Row) {

                                    $badge_class = ($Row->Status == 'Active')
                                        ? 'badge-success'
                                        : 'badge-secondary';
                            ?>
                                    <tr>

                                        <td><?= $I ?></td>

                                        <td>
                                            <span class="badge badge-primary">
                                                <?= $Row->Course_Type ?>
                                            </span>
                                        </td>

                                        <td><?= $Row->Batch ?></td>

                                        <td><?= $Row->From_Date ?: '-' ?></td>

                                         <td><?= $Row->To_Date ?: '-' ?></td>

                                        <!-- ✅ Semester -->
                                        <td>
                                            <select class="form-control SemesterDropdown"
                                                data-batch="<?= $Row->Batch ?>"
                                                data-type="<?= $Row->Course_Type ?>">

                                                <?php foreach ($semesters as $sem) { ?>
                                                    <option value="<?= $sem ?>"
                                                        <?= ($Row->Current_Semester == $sem ? 'selected' : '') ?>>
                                                        <?= $sem ?>
                                                    </option>
                                                <?php } ?>

                                            </select>
                                        </td>

                                        <!-- ✅ Batch Status Dropdown -->
                                        <td>
                                            <select class="form-control BatchStatusDropdown"
                                                data-batch="<?= $Row->Batch ?>"
                                                data-type="<?= $Row->Course_Type ?>">

                                                <option value="Active"
                                                    <?= ($Row->Status == 'Active' ? 'selected' : '') ?>>
                                                    Active
                                                </option>

                                                <option value="Completed"
                                                    <?= ($Row->Status == 'Completed' ? 'selected' : '') ?>>
                                                    Completed
                                                </option>

                                            </select>
                                        </td>

                                        <!-- ✅ Action -->
                                        <td class="align-middle">

                                            <div class="d-flex align-items-center justify-content-center">

                                                <!-- Info Icon -->
                                                <i class="fa fa-info-circle text-info BatchInfoBtn"
                                                    style="cursor:pointer; font-size:18px; margin-right:10px;"
                                                    data-toggle="popover"
                                                    data-html="true"
                                                    data-trigger="hover"
                                                    data-content='
                <strong>Created By:</strong> <?= $Row->CreatedBy ?><br>
                <strong>Created Time:</strong> <?= $Row->CreatedTime ?: "N/A" ?><br>
                <strong>Updated By:</strong> <?= $Row->UpdatedBy ?: "N/A" ?><br>
                <strong>Updated Time:</strong> <?= $Row->UpdatedTime ?: "N/A" ?><br>
           '>
                                                </i>

                                                <!-- Toggle Switch -->
                                                <label class="switch m-0">
                                                    <input type="checkbox"
                                                        class="BatchToggle"
                                                        data-batch="<?= $Row->Batch ?>"
                                                        data-type="<?= $Row->Course_Type ?>"
                                                        <?= ($Row->Status == 'Active' ? 'checked' : '') ?>>
                                                    <span class="slider round"></span>
                                                </label>

                                            </div>

                                        </td>


                                    </tr>
                                <?php
                                    $I++;
                                }
                            } else {
                                ?>
                                <tr>
                                    <td colspan="8" class="text-center text-danger">
                                        No Batch Records Found
                                    </td>
                                </tr>
                            <?php } ?>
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


        <script src="<?= base_url('assets/Script/Default.js?v=' . filemtime(FCPATH . 'assets/Script/Default.js')) ?>"></script>
        <script src="<?= base_url('assets/Script/Management.js?v=' . filemtime(FCPATH . 'assets/Script/Management.js')) ?>"></script>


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

            $(function() {
                $('[data-toggle="popover"]').popover();
            });


 $(function() {

    $('#Batch_Date_Range').daterangepicker({

        autoUpdateInput: false,
        autoApply: true,   // 🔥 smoother UX
        locale: {
            cancelLabel: 'Clear',
            format: 'DD/MM/YYYY'
        }

    });

    $('#Batch_Date_Range').on('apply.daterangepicker', function(ev, picker) {

        // ✅ Prevent accidental same-date selection
        if (!picker.startDate || !picker.endDate) return;

        let startYear = picker.startDate.format('YYYY');
        let endYear   = picker.endDate.format('YYYY');

        $(this).val(
            picker.startDate.format('DD/MM/YYYY') +
            ' - ' +
            picker.endDate.format('DD/MM/YYYY')
        );

        // ✅ Auto batch
        $('#Batch').val(startYear + '-' + endYear);

    });

    $('#Batch_Date_Range').on('cancel.daterangepicker', function() {
        $(this).val('');
        $('#Batch').val('');
    });

if (picker.startDate.isSame(picker.endDate, 'day')) {
    alert("Start date and End date cannot be same");
    $(this).val('');
    $('#Batch').val('');
    return;
}



            });
        </script>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
        <script src="https://cdn.jsdelivr.net/npm/moment/min/moment.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>