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
                <h6 class="mb-0 text-white"> Holiday Workingday Details</h6>
            </div>
            <div class="container-fluid py-2">
                <div class="row">

                    <input type="hidden" id="Page_Name" value="Course_Add_Page">

                    <!-- DATE -->
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>Date <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" id="Date">
                        </div>
                    </div>

                    <!-- TYPE -->
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>Type <span class="text-danger">*</span></label>
                            <select class="custom-select2 form-control" id="Working_Type">
                                <option value="Working Day">Working Day</option>
                                <option value="Holiday">Holiday</option>
                            </select>
                        </div>
                    </div>

                   <div class="col-md-2">
    <div class="form-group">
        <label>Day <span class="text-danger">*</span></label>
        <select class="custom-select2 form-control" id="Day">

            <?php
            $maxDays = isset($Weekly_Working_Days) ? (int)$Weekly_Working_Days : 6;

            for ($i = 1; $i <= $maxDays; $i++):
                $dayValue = "Day " . str_pad($i, 2, "0", STR_PAD_LEFT);
            ?>
                <option value="<?= $dayValue ?>">
                    Day-<?= str_pad($i, 2, "0", STR_PAD_LEFT) ?>
                </option>
            <?php endfor; ?>

        </select>
    </div>
</div>


                    <!-- BUTTON -->
                    <div class="col-md-1  align-items-end" style="margin-top: 35px;">
                        <button type="button"
                            class="btn btn-success btn-sm w-100"
                            id="Add_Day">
                            Add Day
                        </button>
                    </div>

                </div>
            </div>


            <div class="container-fluid py-4">
                <div class="table-responsive">
                    <div class="col-md-2">
                        <div class="form-group">
                            <label>Year</label>
                            <select class="custom-select2 form-control" id="Year"></select>
                        </div>
                    </div>
                    <table class="table table-hover nowrap">

                        <thead>
                            <tr>
                                <th>S.NO</th>
                                <th>Month</th>
                                <th>Date</th>
                                <th>Status</th>
                                <th>Working Day</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php if (!empty($Holiday_List) && is_array($Holiday_List)): ?>

                                <?php $I = 1;
                                foreach ($Holiday_List as $Row): ?>

                                    <tr>

                                        <!-- S.NO -->
                                        <td><?= $I ?></td>

                                        <!-- MONTH -->
                                        <td>
                                            <span class="badge badge-primary">
                                                <?= htmlspecialchars($Row->Month) ?>
                                            </span>
                                        </td>

                                        <!-- DATE -->
                                        <td>
                                            <?= date('d-m-Y', strtotime($Row->Date)) ?>
                                        </td>

                                        <!-- STATUS -->
                                        <td>
                                            <span class="badge <?= ($Row->Status == 'Holiday') ? 'badge-danger' : 'badge-success' ?>">
                                                <?= htmlspecialchars($Row->Status) ?>
                                            </span>
                                        </td>

                                        <!-- WORKING DAY -->
                                        <td>
                                            <?= htmlspecialchars($Row->Working_Day) ?>
                                        </td>

                                        <!-- ACTION -->
                                        <td>

                                            <!-- INFO ICON -->
                                            <a href="javascript:void(0);"
                                                data-toggle="popover"
                                                data-html="true"
                                                data-trigger="click"
                                                title="Day Information"
                                                data-content="
                   <strong>Created By:</strong> <?= htmlspecialchars($Row->CreatedBy) ?><br>
                   <strong>Created Time:</strong> <?= htmlspecialchars($Row->CreatedTime) ?><br>
                   <strong>Updated By:</strong> <?= htmlspecialchars($Row->UpdatedBy ?? 'N/A') ?><br>
                   <strong>Updated Time:</strong> <?= htmlspecialchars($Row->UpdatedTime ?? 'N/A') ?>
                   "
                                                style="color:#17a2b8; font-size:20px; margin-right:12px;">

                                                <i class="fa fa-info-circle"></i>
                                            </a>

                                            <!-- DELETE ICON -->
                                            <i class="fa fa-trash text-danger DeleteHolidayBtn"
                                                style="cursor:pointer; font-size:18px;"
                                                data-date="<?= $Row->Date ?>"
                                                title="Delete Day"></i>

                                        </td>

                                    </tr>

                                <?php $I++;
                                endforeach; ?>

                            <?php else: ?>

                                <!-- EMPTY STATE -->
                                <tr>
                                    <td colspan="6" class="text-center text-danger font-weight-bold">
                                        No Holiday Records Found
                                    </td>
                                </tr>

                            <?php endif; ?>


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


            $(document).ready(function() {

                let today = new Date();

                let yyyy = today.getFullYear();
                let mm = String(today.getMonth() + 1).padStart(2, '0');
                let dd = String(today.getDate()).padStart(2, '0');

                let formattedDate = yyyy + '-' + mm + '-' + dd;

                $("#Date").val(formattedDate);

            });

      $(document).ready(function () {

    let currentYear = new Date().getFullYear();
    let yearDropdown = $("#Year");

    yearDropdown.empty();

    for (let y = currentYear - 5; y <= currentYear + 5; y++) {
        yearDropdown.append(`<option value="${y}">${y}</option>`);
    }

    yearDropdown.val(currentYear).trigger("change");
});
        </script>