
<div class="main-container">
    <div class="pd-ltr-20">

        <div class="card-box mb-30">
            <h5 class="h5 pd-20" style="text-align:center;">Upload Leave Records</h5>

            <div class="container py-4">
                <div class="row justify-content-center">

                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Upload Excel File</label>
                            <input type="file" class="form-control" id="leave_excel_file" accept=".xlsx, .xls">
                        </div>
                    </div>

                    <div class="col-md-3" style="margin-top: 32px;">
                        <button class="btn btn-primary w-100" id="upload_excel_btn">
                            Upload
                        </button>
                    </div>

                </div>
            </div>

        </div>

       


        <div class="card-box mb-30">
            <div class="container py-4">
                <div style="overflow-x:auto; width:100%;">
                    <table class="table hover multiple-select-row data-table nowrap" id="leave_table">
                        <thead style="background-color: #302c63; color: white;">
                            <tr>
                                <th>Sl No</th>
                                <th>Holiday Name</th>
                                <th>Holiday Type</th>
                                <th>Holiday Date</th>
                                <th>Year</th>
                                <th>Description</th>
                                <th>Uploaded By</th>
                                <th>Uploaded On</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Data will be injected here via JS -->
                        </tbody>

                    </table>
                </div>
            </div>
        </div>


    </div>
</div>

