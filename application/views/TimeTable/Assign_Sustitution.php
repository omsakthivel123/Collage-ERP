<div class="main-container">
    <div class="pd-ltr-20">
        <div class="card-box mb-30">
            <!-- <div class="card-header  text-center py-2 text-white">
                <h5 class="mb-0">Assign Substitution</h5>
            </div> -->

            <div class="container-fluid py-3">
                <form id="AssignForm">
                   <!-- <h5 class="mb-0 text-center">Assign Substitution</h5> -->
                    <h5 class="h5 pd-20" style="text-align:center;">Assign Substitution</h5>
                    <!-- ROW 1 -->
                    <div class="row g-3 mb-3 mt-4"> <!-- g-3 adds gutter spacing -->
                        <div class="col-12 col-sm-6 col-md-2">
                            <label for="Class">Class</label>
                            <select class="custom-select2 form-control" id="Class"></select>
                        </div>
                        <div class="col-12 col-sm-6 col-md-2">
                            <label for="Batch">Batch</label>
                            <select class="custom-select2 form-control" id="Batch"></select>
                        </div>
                        <div class="col-12 col-sm-6 col-md-2">
                            <label for="Section">Section</label>
                            <select class="custom-select2 form-control" id="Section"></select>
                        </div>
                        <div class="col-12 col-sm-6 col-md-2">
                            <label for="Date">Date</label>
                            <input type="date" class="form-control" id="Date">
                        </div>
                        <div class="col-12 col-sm-6 col-md-2">
                            <label for="Day_Order">Day Order</label>
                            <select class="custom-select2 form-control" id="Day_Order">
                                <option>Select</option>
                                <option value="Day-1">DAY 1</option>
                                <option value="Day-2">DAY 2</option>
                                <option value="Day-3">DAY 3</option>
                                <option value="Day-4">DAY 4</option>
                                <option value="Day-5">DAY 5</option>
                                <option value="Day-6">DAY 6</option>
                            </select>
                        </div>

                        <div class="col-12 col-sm-6 col-md-2">
                            <label for="Hour">Hour</label>
                            <select class="custom-select2 form-control" id="Hour">
                                <option>Select</option>
                                <option value="Hour_1">Hour 1</option>
                                <option value="Hour_2">Hour 2</option>
                                <option value="Hour_3">Hour 3</option>
                                <option value="Hour_4">Hour 4</option>
                                <option value="Hour_5">Hour 5</option>
                                <option value="Hour_6">Hour 6</option>
                                <option value="Hour_7">Hour 7</option>
                                <option value="Hour_8">Hour 8</option>
                            </select>
                        </div>
                        
                    </div>

                    <!-- ROW 2 -->
                    <div class="row g-3 mb-3">
                    
                        <div class="col-12 col-sm-6 col-md-2">
                            <label for="Faculty_Name">Faculty Name</label>
                            <input type="text" class="form-control" id="Faculty_Name" readonly>
                        </div>
                        <div class="col-12 col-sm-6 col-md-2">
                            <label for="Subject">Subject</label>
                            <input type="text" class="form-control" id="Subject" readonly>
                        </div>
                        <div class="col-12 col-sm-6 col-md-2">
                            <label for="Mentor_Dept">Mentor Dept</label>
                            <select class="custom-select2 form-control" id="Mentor_Dept">
                                <option value="">Select</option>
                            </select>
                        </div>
                        <div class="col-12 col-sm-6 col-md-2">
                            <label for="Mentor_Name">Mentor</label>
                            <select class="custom-select2 form-control" id="Mentor_Name">
                                <option value="">Select</option>
                            </select>
                        </div>
                        <div class="col-12 col-sm-6 col-md-2 d-flex align-items-end" style="margin-left:20px">
                            <button type="button" class="btn btn-secondary btn-block" id="Assign_Substitution">
                                Assign
                            </button>
                        </div>
                    </div>

                </form>
            </div>
        </div>
    
    <script>
$(document).ready(function() {
    $('.custom-select2').select2({
        width: '100%'  
    });
});
    </script>
