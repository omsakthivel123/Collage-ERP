<div class="main-container">
    <div class="pd-ltr-20">

        <div class="card-box mb-30">
            <h5 class="h5 pd-20 text-center">Add Class Incharge</h5>

            <div class="container py-2">
                <form method="POST" id="AssignForm">

                    <div class="stage" id="stage1">

                        <div class="row">

                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>Class</label>
                                    <select class="form-control custom-select2" id="Class" name="Class"></select>
                                </div>
                            </div>

                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>Batch</label>
                                    <select class="form-control custom-select2" id="Batch" name="Batch"></select>
                                </div>
                            </div>

                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>Section</label>
                                    <select class="custom-select2 form-control" id="Section" name="Section"></select>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Department</label>
                                    <select class="form-control custom-select2" id="Dept" name="Dept"></select>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Class Teacher Name</label>
                                    <select class="form-control custom-select2" id="Class_teacher_name"
                                        name="Class_teacher_name">
                                        <option value="">Select Teacher Name</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>Class Teacher Code</label>
                                    <input type="text" class="form-control" id="Class_teacher_code"
                                        name="Class_teacher_code" readonly>
                                </div>
                            </div>

                            <div class="col-md-12 text-end mt-3">
                                <button type="button" class="btn btn-secondary btn-sm next">NEXT</button>
                            </div>


                        </div>

                    </div>

                    <!-- ===================== STAGE 2 ===================== -->
                    <div class="stage" id="stage2" style="display:none;">

                        <h4 class="text-center py-3">Create Login Details</h4>

                        <div class="container">

                            <div class="row justify-content-center mb-3">
                                <div class="col-md-3 text-end">
                                    <label>User Role:</label>
                                </div>
                                <div class="col-md-3">
                                    <input class="form-control" id="User_role" name="User_role" value="Class Teacher">
                                </div>
                            </div>

                            <div class="row justify-content-center mb-3">
                                <div class="col-md-3 text-end">
                                    <label>Username:</label>
                                </div>
                                <div class="col-md-3">
                                    <input type="text" class="form-control" name="Username" id="Username">
                                </div>
                            </div>

                            <div class="row justify-content-center mb-3">
                                <div class="col-md-3 text-end">
                                    <label>Password:</label>
                                </div>
                                <div class="col-md-3">
                                    <input type="password" class="form-control" name="Password" id="Password">
                                </div>
                            </div>

                            <div class="row justify-content-center mb-3">
                                <div class="col-md-3 text-end">
                                    <label>Confirm Password:</label>
                                </div>
                                <div class="col-md-3">
                                    <input type="password" class="form-control" name="Confirm_Password"
                                        id="Confirm_Password">
                                </div>
                            </div>

                        </div>

                        <div class="row justify-content-end">
                            <div class="col-auto">
                                <button type="button" class="btn btn-outline-danger btn-sm previous">Previous</button>
                                <button type="submit" class="btn btn-outline-success btn-sm submit">Submit</button>
                            </div>
                        </div>
                    </div>

                </form>
            </div>

        </div>

    </div>

    <div class="card-box mb-30">
        <div class="container py-4">
            <div style="overflow-x:auto; width:100%;">
                <table class="table hover multiple-select-row data-table-export nowrap">
                    <thead style="background-color: #302c63; color: white;">
                        <tr>
                            <th>S.NO</th>
                            <th>Institution Name</th>
                            <th>Department Name</th>
                            <th>Staff Id</th>
                            <th>Staff Name</th>
                            <th>Batch</th>
                            <th>Class</th>
                            <th>Section</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php
                        $i = 1;
                        foreach ($Class_teacher_data as $row) { ?>
                            <tr>
                                <td><?= $i ?></td>

                                <!-- FIXED HERE -->
                                <td><?= $row->Ccode ?></td>

                                <td><?= $row->From_Department_Name ?></td>
                                <td><?= $row->Staff_Id ?></td>
                                <td><?= $row->Staff_Name ?></td>
                                <td><?= $row->Batch ?></td>
                                <td><?= $row->Class ?></td>
                                <td><?= $row->Section ?></td>

                                <td>
                                    <?php if ($row->Approval_Status == "0") { ?>
                                        <span class="badge bg-danger">Not Approved</span>
                                    <?php } else { ?>
                                        <span class="badge bg-success">Approved</span>
                                    <?php } ?>
                                </td>
                            </tr>
                            <?php $i++;
                        } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>



    <script>
        // NEXT BUTTON
        document.querySelector('.next').addEventListener('click', function () {
            document.getElementById('stage1').style.display = 'none';
            document.getElementById('stage2').style.display = 'block';
        });

        // PREVIOUS BUTTON
        document.querySelector('.previous').addEventListener('click', function () {
            document.getElementById('stage2').style.display = 'none';
            document.getElementById('stage1').style.display = 'block';
        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        <?php if ($this->session->flashdata('success')): ?>
            Swal.fire({
                icon: "success",
                title: "Success",
                text: "<?= $this->session->flashdata('success'); ?>",
                timer: 2000,
                showConfirmButton: false
            });
        <?php endif; ?>

        <?php if ($this->session->flashdata('error')): ?>
            Swal.fire({
                icon: "error",
                title: "Error",
                text: "<?= $this->session->flashdata('error'); ?>",
                timer: 2500,
                showConfirmButton: true
            });
        <?php endif; ?>
    </script>