	<style>
	    .is-valid {
	        border: 2px solid #28a745;
	    }

	    .is-invalid {
	        border: 2px solid #dc3545;
	    }
	</style>

	<div class="main-container">
	    <div class="pd-ltr-20">
	        <input type="hidden" id="Page_Name" value="Student_List_Page">
	        <div class="card-box mb-30">
	            <div class="col-md-12 py-3 d-flex justify-content-end gap-2">
	                <button class="btn btn-info btn-sm">Upload Format</button> &nbsp;
	                <button class="btn btn-warning btn-sm">Upload</button>
	            </div>
	            <div class="container py-2">
	                <div class="row">

	                    <div class="col-md-4">
	                        <div class="form-group">
	                            <label>Department</label>
	                            <select class="custom-select2 form-control" id="Department">
	                            </select>
	                        </div>
	                    </div>

	                    <div class="col-md-2">
	                        <div class="form-group">
	                            <label>Course Type</label>
	                            <select class="custom-select2 form-control" id="Course_Type">
	                            </select>
	                        </div>
	                    </div>

	                    <div class="col-md-3">
	                        <div class="form-group">
	                            <label>Course</label>
	                            <select class="custom-select2 form-control" id="Course">
	                            </select>
	                        </div>
	                    </div>

	                    <div class="col-md-2">
	                        <div class="form-group">
	                            <label>Batch</label>
	                            <select class="custom-select2 form-control" id="Batch">
	                            </select>
	                        </div>
	                    </div>



	                    <div class="col-md-1" style="margin-top: 36px;">
	                        <button class="button btn btn-secondary btn-sm" id="Student_List_View_Btns">View</button>
	                    </div>

	                </div>
	            </div>

	            <?php if (!empty($Student_Details)) : ?>
	                <div class="container py-4">
	                  	<div class="table-responsive">
							<table class="table hover multiple-select-row nowrap" id="Student_List_Table">
	                            <thead>
	                                <tr>

	                                  	<th class="table-plus datatable-nosort">S.NO</th>
	                                    <th>Student Name</th>
	                                    <th>Department</th>
	                                    <th>Course</th>
	                                    <th>Roll No</th>
	                                </tr>
	                            </thead>

	                            <tbody>
	                                <?php $i = 1;
                                    foreach ($Student_Details as $row): ?>
	                                    <tr>
	                                        <td><?= $i++ ?></td>

	                                        <td><?= $row->FirstName . ' ' . $row->Last_Name ?></td>

	                                        <td><?= $row->Department ?></td>

	                                        <td><?= $row->Year . ' - ' . $row->Course_Code . ' - ' . $row->Section ?></td>

	                                        <td>
	                                            <input type="text"
	                                                class="form-control roll-input"
	                                                data-id="<?= $row->Student_ID ?>"
	                                                value="<?= $row->Roll_No ?>">
	                                        </td>
	                                    </tr>
	                                <?php endforeach; ?>
	                            </tbody>

	                        </table>
	                    </div>
	                </div>
	            <?php endif; ?>
	        </div>


<script src="<?= base_url('assets/Script/Default.js?v=' . filemtime(FCPATH.'assets/Script/Default.js')) ?>"></script>
<script src="<?= base_url('assets/Script/Management.js?v=' . filemtime(FCPATH.'assets/Script/Management.js')) ?>"></script>
