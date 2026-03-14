<?php $Event = $Event_Details ?? new stdClass(); ?>

<div class="main-container">
    <div class="pd-ltr-20">
        <div class="card-box mb-30">

            <div class="card-header bg-primary text-center py-2">
                <h6 class="mb-0 text-white">Edit Event Details</h6>
            </div>

            <div class="pd-20">
                <form id="Update_Form">

                    <input type="hidden" name="Event_ID" value="<?= $Event->Event_ID ?? '' ?>">

                    <div class="row">

                        <!-- ALWAYS SHOW FIELDS -->

                        <div class="col-md-3 mb-3">
                            <label>Category *</label>
                            <input type="text" class="form-control" name="Category"
                                value="<?= $Event->Category ?? '' ?>">
                        </div>

                        <div class="col-md-3 mb-3">
                            <label>Sub Category *</label>
                            <input type="text" class="form-control" name="Sub_Category"
                                value="<?= $Event->Sub_Category ?? '' ?>">
                        </div>

                        <div class="col-md-3 mb-3">
                            <label>Programme Type *</label>
                            <select class="form-control" name="Programme_Type">
                                <option value="Attended" <?= ($Event->Programme_Type ?? '') == 'Attended' ? 'selected' : '' ?>>Attended</option>
                                <option value="Organized" <?= ($Event->Programme_Type ?? '') == 'Organized' ? 'selected' : '' ?>>Organized</option>
                            </select>
                        </div>

                        <div class="col-md-3 mb-3">
                            <label>Participation *</label>
                            <select class="form-control" name="Participation">
                                <option value="Staff" <?= ($Event->Participation ?? '') == 'Staff' ? 'selected' : '' ?>>
                                    Staff</option>
                                <option value="Students" <?= ($Event->Participation ?? '') == 'Students' ? 'selected' : '' ?>>Students</option>
                                <option value="Staff & Students" <?= ($Event->Participation ?? '') == 'Staff & Students' ? 'selected' : '' ?>>Staff & Students</option>
                            </select>
                        </div>

                        <div class="col-md-3 mb-3">
                            <label>Event From Date *</label>
                            <input type="date" class="form-control" name="Event_From_Date"
                                value="<?= $Event->Event_From_Date ?? '' ?>">
                        </div>

                        <div class="col-md-3 mb-3">
                            <label>Event To Date *</label>
                            <input type="date" class="form-control" name="Event_To_Date"
                                value="<?= $Event->Event_To_Date ?? '' ?>">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Venue *</label>
                            <input type="text" class="form-control" name="Venue" value="<?= $Event->Venue ?? '' ?>">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Name Of Event *</label>
                            <input type="text" class="form-control" name="Name_Of_Event"
                                value="<?= $Event->Name_Of_Event ?? '' ?>">
                        </div>

                        <!-- OPTIONAL FIELDS (ONLY IF VALUE EXISTS) -->

                        <?php if (!empty($Event->Chief_Guest)): ?>
                            <div class="col-md-6 mb-3">
                                <label>Chief Guest / Resource Person</label>
                                <input type="text" class="form-control" name="Chief_Guest"
                                    value="<?= $Event->Chief_Guest ?>">
                            </div>
                        <?php endif; ?>

                        <?php if (!empty($Event->Topic)): ?>
                            <div class="col-md-6 mb-3">
                                <label>Topic</label>
                                <input type="text" class="form-control" name="Topic" value="<?= $Event->Topic ?>">
                            </div>
                        <?php endif; ?>

                        <!-- BOOK SECTION -->

                        <?php if (
                            !empty($Event->Title_Of_The_Book)
                            || !empty($Event->ISSN_ISBN_No)
                            || !empty($Event->Publisher_Name)
                            || !empty($Event->Year_Of_Edition)
                        ): ?>

                            <div class="col-12">
                                <hr>
                            </div>

                            <?php if (!empty($Event->Title_Of_The_Book)): ?>
                                <div class="col-md-6 mb-3">
                                    <label>Title Of The Book</label>
                                    <input type="text" class="form-control" name="Title_Of_The_Book"
                                        value="<?= $Event->Title_Of_The_Book ?>">
                                </div>
                            <?php endif; ?>

                            <?php if (!empty($Event->ISSN_ISBN_No)): ?>
                                <div class="col-md-6 mb-3">
                                    <label>ISSN / ISBN No</label>
                                    <input type="text" class="form-control" name="ISSN_ISBN_No"
                                        value="<?= $Event->ISSN_ISBN_No ?>">
                                </div>
                            <?php endif; ?>

                            <?php if (!empty($Event->Year_Of_Edition)): ?>
                                <div class="col-md-6 mb-3">
                                    <label>Year Of Edition</label>
                                    <input type="date" class="form-control" name="Year_Of_Edition"
                                        value="<?= $Event->Year_Of_Edition ?>">
                                </div>
                            <?php endif; ?>

                            <?php if (!empty($Event->Publisher_Name)): ?>
                                <div class="col-md-6 mb-3">
                                    <label>Publisher Name</label>
                                    <input type="text" class="form-control" name="Publisher_Name"
                                        value="<?= $Event->Publisher_Name ?>">
                                </div>
                            <?php endif; ?>

                        <?php endif; ?>

                        <!-- LEVEL -->

                        <?php if (!empty($Event->Level)): ?>
                            <div class="col-md-4 mb-3">
                                <label>Level</label>
                                <select class="form-control" name="Level">
                                    <?php
                                    $levels = ["State", "National", "International", "Inter college", "Intra college", "Intra Department"];
                                    foreach ($levels as $lvl) {
                                        $selected = ($Event->Level == $lvl) ? 'selected' : '';
                                        echo "<option value='$lvl' $selected>$lvl</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                        <?php endif; ?>

                        <!-- REPORT -->

                        <?php if (!empty($Event->Report)):
                            $selectedReports = explode(',', $Event->Report);
                            ?>

                            <div class="col-md-4 mb-3">
                                <div class="form-group">
                                    <label>Report *</label>
                                    <select class="custom-select2 form-control" name="Report[]" id="Report" multiple>

                                        <?php
                                        $reportOptions = ["Invitation", "Program Sheet", "Account"];

                                        foreach ($reportOptions as $option) {
                                            $selected = in_array($option, $selectedReports) ? 'selected' : '';
                                            echo "<option value='$option' $selected>$option</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>

                        <?php endif; ?>


                        <!-- CRITERIA -->

                        <?php if (!empty($Event->Criteria)):
                            $selectedCriteria = explode(',', $Event->Criteria);
                            ?>

                            <div class="col-md-4 mb-3">
                                <div class="form-group">
                                    <label>Criteria *</label>
                                    <select class="custom-select2 form-control" name="Criteria[]" id="Criteria" multiple>

                                        <?php
                                        $criteriaOptions = ["I", "II", "III", "IV", "V", "VI", "VII", "VIII"];

                                        foreach ($criteriaOptions as $option) {
                                            $selected = in_array($option, $selectedCriteria) ? 'selected' : '';
                                            echo "<option value='$option' $selected>$option</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>

                        <?php endif; ?>

                    </div>

                    <div class="text-center mt-4">
                        <button type="button" id="Update_Event" class="btn btn-success">
                            Update Event
                        </button>

                        <a href="<?= base_url('Admin/View_Event') ?>" class="btn btn-secondary">
                            Cancel
                        </a>
                    </div>

                </form>
                <div class="card mt-4">
                    <div class="card-header bg-danger text-white py-1">
                        File Upload
                    </div>

                    <div class="card-body">

                        <form id="FileUploadForm" enctype="multipart/form-data">

                            <input type="hidden" name="Event_ID" value="<?= $Event->Event_ID ?? '' ?>">

                            <div class="row align-items-end">

                                <!-- FILE TYPE -->
                                <div class="col-md-4">
                                    <div class="form-group mb-0">
                                        <label>File Type *</label>
                                        <select class="custom-select2 form-control" name="File_Type" id="File_Type"
                                            required>

                                            <option value="">Select File Type</option>

                                            <?php
                                            $fileTypes = [
                                                "Account details",
                                                "Event invite",
                                                "Event Photo",
                                                "Event Report",
                                                "Guest FeedBack",
                                                "Student FeedBack",
                                                "Full Report",
                                                "Student Attendance"
                                            ];

                                            foreach ($fileTypes as $type) {
                                                echo "<option value='$type'>$type</option>";
                                            }
                                            ?>
                                        </select>
                                    </div>
                                </div>


                                <div class="col-md-4">
                                    <div class="form-group mb-0">
                                        <label>Choose File *</label>
                                        <input type="file" name="Upload_File" id="Upload_File" class="form-control"
                                            accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                                    </div>
                                </div>


                                <div class="col-md-2 d-flex align-items-end">
                                    <button type="button" id="Add_File" class="btn btn-success w-100"
                                        style="height: 38px;">
                                        Add File
                                    </button>
                                </div>

                            </div>

                        </form>
                        <hr>

                        <div class="table-responsive mt-3">
                            <table class="table table-bordered" id="Event_File_Table">
                                <thead class="bg-light">
                                    <tr>
                                        <th>S.No</th>
                                        <th>File Type</th>
                                        <th>File Name</th>
                                        <th width="120">Action</th>
                                    </tr>
                                </thead>
                                <tbody>

                                </tbody>
                            </table>
                        </div>


                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="<?= base_url('assets/Script/Admin.js?v=' . filemtime(FCPATH . 'assets/Script/Admin.js')) ?>"></script>