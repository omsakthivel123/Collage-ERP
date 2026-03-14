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
</style>

<div class="main-container">
    <div class="pd-ltr-20">

        <input type="hidden" id="Page_Name" value="Student_Fees_List_Page">

        <div class="card-box mb-30">


            <div class="card-header bg-primary text-center py-2">
                <h6 class="mb-0" style="color: white">Event Entry</h6>
            </div>

            <form>
                <div class="container-fluid py-2">
                    <div class="row">

                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Category *</label>
                                <select class="custom-select2 form-control" id="Category"></select>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Sub Category *</label>
                                <select class="custom-select2 form-control" id="Sub_Category"></select>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Programme Type *</label>
                                <select class="custom-select2 form-control" id="Programme_Type">
                                    <option value="">Select Programme Type</option>
                                    <option value="Attended">Attended</option>
                                    <option value="Organized">Organized</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Participation *</label>
                                <select class="custom-select2 form-control" id="Participation">
                                    <option value="">Select Participation</option>
                                    <option value="Staff">Staff</option>
                                    <option value="Students">Students</option>
                                    <option value="Staff & Students">Staff & Students</option>
                                </select>
                            </div>
                        </div>


                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Event From Date <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="Event_From_Date" name="Event_From_Date"
                                    value="<?= date('Y-m-d'); ?>">
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Event To Date <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="Event_To_Date" name="Event_To_Date"
                                    value="<?= date('Y-m-d'); ?>">
                            </div>
                        </div>


                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Venue *</label>
                                <input type="text" class="form-control" id="Venue">
                            </div>
                        </div>

                        <div class="col-md-6" id="ChiefGuest_Div" style="display:none;">
                            <div class="form-group">
                                <label>Chief Guest / Resource Person *</label>
                                <input type="text" class="form-control" id="Chief_Guest"
                                    placeholder="Enter Chief Guest / Resource Person Name">
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Name of the Event *</label>
                                <input type="text" class="form-control" id="Name_Of_Event">
                            </div>
                        </div>


                        <!-- BOOKS AUTHORED FIELDS -->
                        <div class="col-12 p-0" id="Books_Div" style="display:none;">

                            <div class="row">

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Title Of The Book *</label>
                                        <input type="text" class="form-control" id="Title_Of_The_Book">
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>ISSN / ISBN No *</label>
                                        <input type="text" class="form-control" id="ISSN_ISBN_No">
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Year Of Edition *</label>
                                        <input type="date" class="form-control" id="Year_Of_Edition">
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Publisher Name *</label>
                                        <input type="text" class="form-control" id="Publisher_Name">
                                    </div>
                                </div>

                            </div>

                        </div>

                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Topic *</label>
                                <input type="text" class="form-control" id="Topic">
                            </div>
                        </div>

                        <div class="col-md-2">
                            <div class="form-group">
                                <label>Report *</label>
                                <select class="custom-select2 form-control" id="Report" multiple>
                                    <option value="">Select Report</option>
                                    <option value="Invitation">Invitation</option>
                                    <option value="Program Sheet">Program Sheet</option>
                                    <option value="Account">Account</option>
                                </select>
                            </div>
                        </div>


                        <div class="col-md-2">
                            <div class="form-group">
                                <label>Criteria *</label>
                                <select class="custom-select2 form-control" id="Criteria" multiple>
                                    <option value="">Select Criteria</option>
                                    <option value="I">I</option>
                                    <option value="II">II</option>
                                    <option value="III">III</option>
                                    <option value="IV">IV</option>
                                    <option value="V">V</option>
                                    <option value="VI">VI</option>
                                    <option value="VII">VII</option>
                                    <option value="VIII">VIII</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4" id="Level_Div" style="display:none;">
                            <div class="form-group">
                                <label>Level *</label>
                                <select class="custom-select2 form-control" id="Level">
                                    <option value="">Select Level</option>
                                    <option value="State">State</option>
                                    <option value="National">National</option>
                                    <option value="International">International</option>
                                    <option value="Inter college">Inter college</option>
                                    <option value="Intra college">Intra college</option>
                                    <option value="Intra Department">Intra Department</option>
                                </select>
                            </div>

                             
                        </div>
                        <div class="col-12 col-md-1 d-flex align-items-end" style="margin-bottom:20px;">
                                <button type="button" id="Save_Event" class="btn btn-success btn-sm">Save</button>
                            </div>

                   

                    </div>
                </div>
            </form>
            <script
                src="<?= base_url('assets/Script/Admin.js?v=' . filemtime(FCPATH . 'assets/Script/Admin.js')) ?>"></script>

        </div>
        <script>
            $(document).ready(function () {

                let today = new Date().toISOString().split('T')[0];

                $("#Event_From_Date").attr("max", today);
                $("#Event_To_Date").attr("max", today);

                $("#Event_From_Date").on("change", function () {
                    $("#Event_To_Date").attr("min", $(this).val());
                });

            });
        </script>