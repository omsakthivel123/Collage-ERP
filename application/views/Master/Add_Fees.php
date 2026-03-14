
<div class="main-container">
	<div class="pd-ltr-20">

		<div class="card-header bg-primary text-center py-2">
			<h6 class="mb-0 text-white">Fees Type</h6>
		</div>

		<div class="card-box mb-30 p-3">

			<div class="row">
				<div class="col-md-4">
					<label>Fees Type *</label>
					<input type="text" id="Fees_Type" class="form-control">
				</div>

				<div class="col-md-2" style="margin-top:32px;">
					<button class="btn btn-success btn-sm" id="Save_Fees_Type">Save</button>
				</div>
			</div>

		</div>

		<div class="card-box mb-30 p-3">
			 <div class="table-responsive">   
        <table class="table table-striped table-bordered w-100"
               id="Fees_Type_Table">

            <thead>
                <tr>
                    <th>S.No</th>
                    <th>Fees Type</th>
                    <th>Entry Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody></tbody>

        </table>
    </div>
		</div>

	


<script src="<?= base_url('assets/Script/Master.js?v=' . filemtime(FCPATH . 'assets/Script/Master.js')) ?>"></script>
			<script src="<?= base_url('assets/Script/IT.js?v=' . filemtime(FCPATH . 'assets/Script/IT.js')) ?>"></script>