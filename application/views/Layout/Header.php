<!DOCTYPE html>
<html>

<head>
	<!-- Basic Page Info -->
	<meta charset="utf-8">
	<!-- <title> <?php echo $Page_Title; ?> </title> -->
	<title> Annai Veilankannis Groups</title>


	<!-- Site favicon -->
	<link rel="icon" type="image/png" href="<?php echo base_url('assets/Images/Background/Login/favicon.png') ?>" sizes="64x64">

	<!-- Mobile Specific Metas -->
	<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">

	<!-- Google Font -->
	<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
	<!-- CSS -->
	<link rel="stylesheet" type="text/css" href="<?Php echo base_url('assets/vendors/styles/core.css') ?>">
	<link rel="stylesheet" type="text/css" href="<?Php echo base_url('assets/vendors/styles/icon-font.min.css') ?>">
	<link rel="stylesheet" type="text/css" href="<?Php echo base_url('assets/src/plugins/datatables/css/dataTables.bootstrap4.min.css') ?>">
	<link rel="stylesheet" type="text/css" href="<?Php echo base_url('assets/src/plugins/datatables/css/responsive.bootstrap4.min.css') ?>">
	<link rel="stylesheet" type="text/css" href="<?Php echo base_url('assets/vendors/styles/style.css') ?>">
	<link rel="stylesheet" type="text/css" href="<?Php echo base_url('assets/src/plugins/sweetalert2/sweetalert2.css') ?>">
	<link rel="stylesheet" type="text/css" href="<?Php echo base_url('assets/src/plugins/fullcalendar/fullcalendar.css') ?>">


	<!-- Global site tag (gtag.js) - Google Analytics -->
	<script async src="https://www.googletagmanager.com/gtag/js?id=UA-119386393-1"></script>
	<script>
		window.dataLayer = window.dataLayer || [];

		function gtag() {
			dataLayer.push(arguments);
		}
		gtag('js', new Date());

		gtag('config', 'UA-119386393-1');
	</script>

	<script>
		var baseurl = '<?php echo base_url() ?>';
	</script>






</head>

<body>
	<!-- <div class="pre-loader">
		<div class="pre-loader-box">
			<div class="loader-logo"><img src="vendors/images/deskapp-logo.svg" alt=""></div>
			<div class='loader-progress' id="progress_div">
				<div class='bar' id='bar1'></div>
			</div>
			<div class='percent' id='percent1'>0%</div>
			<div class="loading-text">
				Loading...
			</div>
		</div>
	</div> -->

	<div class="header">
		<div class="header-left">
			<div class="menu-icon dw dw-menu"></div>
			<div class="search-toggle-icon dw dw-search2" data-toggle="header_search"></div>



		</div>
		<div class="header-right">

			<div class="col-md-8" style="margin-top: 10px;">
				<div class="row">

					<?php
					$Session = $this->session->userdata('sess_array');
					$Lcode   = !empty($Session['Lcode']) ? $Session['Lcode'] : "";
					$Role    = !empty($Session['UserRole']) ? $Session['UserRole'] : "";
					?>


					<?php if (in_array($Role, ['Admin', 'Cashier'])) : ?>
						<div class="mr-3 mt-2">
							<a href="<?= site_url('Sso/LoginToPackage') ?>"
								target="_blank"
								rel="noopener noreferrer"
								class="btn btn-primary btn-sm">
								Online Application List
							</a>
						</div>
					<?php endif; ?>

					<?php if ($Role == "Scoto"): ?>

						<div class="form-group d-flex align-items-center gap-3">

							<select class="custom-select2 form-control" name="Campus_ID" id="Campus_ID" style="width:250px;">

								<?php if ($Lcode == ""): ?>
									<option value="" selected></option>
								<?php endif; ?>

								<?php foreach ($Campus_Details as $campus): ?>
									<option value="<?= $campus->Lcode ?>"
										<?= ($campus->Lcode == $Lcode) ? 'selected' : '' ?>>
										<?= $campus->Lcode ?>
									</option>
								<?php endforeach; ?>

							</select>

							&nbsp;

							<button type="button"
								class="btn btn-warning btn-sm d-flex align-items-center gap-2"
								id="Update_Location_Btn">
								Update
							</button>

						</div>

					<?php endif; ?> <!-- END SCOTO CHECK -->

				</div>
			</div>








			<div class="user-info-dropdown">
				<div class="dropdown">
					<a class="dropdown-toggle" href="#" role="button" data-toggle="dropdown">
						<?php
						$Session = $this->session->userdata('sess_array');


						$Full_Name  = $Session['Name'] . " " . $Session['Initial'];
						$UserRole   = $Session['UserRole'];
						$Faculty_ID = isset($Session['Faculty_ID']) ? $Session['Faculty_ID'] : null;
						$Student_ID = isset($Session['Student_ID']) ? $Session['Student_ID'] : null;

						$user_image = base_url('assets/Images/default_profile.png');

						$extensions = ['jpg', 'jpeg', 'png', 'gif'];

						if (in_array($UserRole, ['Admin', 'Faculty', 'Class Incharge', 'Hod','Cashier']) && $Faculty_ID) {
							foreach ($extensions as $ext) {
								$file_path = FCPATH . "assets/Images/Faculty/Faculty_Profile/{$Faculty_ID}.{$ext}";
								if (file_exists($file_path)) {
									$user_image = base_url("assets/Images/Faculty/Faculty_Profile/{$Faculty_ID}.{$ext}");
									break;
								}
							}
						} elseif ($UserRole == 'Student' && $Student_ID) {
							foreach ($extensions as $ext) {
								$file_path = FCPATH . "assets/Images/Student/Student_Profile/{$Student_ID}.{$ext}";
								if (file_exists($file_path)) {
									$user_image = base_url("assets/Images/Student/Student_Profile/{$Student_ID}.{$ext}");
									break;
								}
							}
						}

						if (empty($user_image)) {
							$user_image = base_url('assets/Images/default_profile.png');
						}
						?>

						<span style="font-weight: bold;"><?php echo $Full_Name; ?></span>
						&nbsp;&nbsp;
						<span class="user-icon">
							<img src="<?php echo $user_image; ?>" alt="Profile" style="width:50px; height:50px; border-radius:50%; object-fit:cover;">
						</span>
					</a>



					    <!-- ✅ DROPDOWN MENU -->
        <div class="dropdown-menu dropdown-menu-right dropdown-menu-icon-list">

            <!-- ALWAYS SHOW -->
            <a class="dropdown-item" href="<?php echo base_url('Authentication/Logout'); ?>">
                <i class="dw dw-logout"></i> Log Out
            </a>

            <!-- ✅ SHOW ONLY FOR CASHIER -->
            <?php if ($UserRole === 'Cashier') : ?>
                <a class="dropdown-item" href="<?php echo base_url('Authentication/Change_Institution'); ?>">
                    <i class="dw dw-exchange"></i> Change Institution
                </a>
            <?php endif; ?>

        </div>
				</div>
			</div>

		</div>
	</div>