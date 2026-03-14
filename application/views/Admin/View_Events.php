<div class="main-container">
    <div class="pd-ltr-20">

        <input type="hidden" id="Page_Name" value="Student_Fees_List_Page">

        <div class="card-box mb-30">


            <div class="card-header bg-primary text-center py-2">
                <h6 class="mb-0" style="color: white"> View Events</h6>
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
                                <label>Event From Date *</label>
                                <input type="date" class="form-control" id="Event_From_Date"
                                    value="<?= date('d-m-Y'); ?>">
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Event To Date *</label>
                                <input type="date" class="form-control" id="Event_To_Date"
                                    value="<?= date('d-m-Y'); ?>">
                            </div>
                        </div>

                        <div class="col-md-12 mt-3">
                            <div class="d-flex justify-content-end">
                                <button type="button" class="btn btn-success btn-sm" id="View_Event">
                                    View
                                </button>
                            </div>
                        </div>

                    </div>
                </div>
            </form>

            <div class="container-fluid py-4" id="Event_Table_Container">

                <div class="d-flex justify-content-end align-items-center mb-2">
                    <button id="Event_downloadExcel" class="btn btn-success btn-sm">
                        Download Excel
                    </button>
                </div>

                <div class="table-responsive">
                    <table class="table hover multiple-select-row nowrap" id="Event_Table">
                        <thead>
                            <tr>
                                <th>S.No</th>
                                <th>Date</th>
                                <th>Programme Type</th>
                                <th>Venue</th>
                                <th>Name Of Event</th>
                                <th>Topic</th>
                                <th>Programme Level</th>
                                <th>ISSN/ISBN</th>
                                <th>Chief Guest And Resource Person</th>
                                <th>Participation</th>
                                <th style="width:120px;">Action</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>

        <script>
            $(document).ready(function () {

                let today = new Date().toISOString().split('T')[0];

                if (!$("#Event_From_Date").val()) {
                    $("#Event_From_Date").val(today);
                }

                if (!$("#Event_To_Date").val()) {
                    $("#Event_To_Date").val(today);
                }

            });
			
        </script>
		
		<div id="toastBox"
            style="display:none; position:fixed; top:20px; right:20px; padding:14px 20px;
                background:#fff; color:#c0392b; border:1px solid #c0392b; border-radius:6px;
                box-shadow:0 4px 12px rgba(0,0,0,0.15); z-index:9999; font-weight:600;">
        </div>
		<script>
            $(document).ready(function() {
                $('.custom-select2').select2();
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


        <script
            src="<?= base_url('assets/Script/Admin.js?v=' . filemtime(FCPATH . 'assets/Script/Admin.js')) ?>">
        

        
        </script>