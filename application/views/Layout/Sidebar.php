<style>
	.left-side-bar {

		background-color: #36007eff;
		/* background-color: #1b00ff; */
	}

	.brand-logo {
		padding: 12px 15px;
		text-align: center;
		border-bottom: 2px solid rgba(0, 0, 0, 0.3);
		display: flex;
		justify-content: center;
		align-items: center;
		flex-direction: column;
	}

	.brand-logo img {
		max-width: 180px;
		height: auto;
		display: block;
		margin: 0 auto;
		border-radius: 6px;
	}

	/* Section Titles (HOD / Admin) */
	.submenu-title {
		padding: 10px 18px 6px;
		font-size: 11px;
		font-weight: 700;
		color: #e74c3c;
		/* Clean red */
		text-transform: uppercase;
		letter-spacing: 0.5px;
		cursor: default;
		pointer-events: none;
	}

	/* Better spacing for submenu items */
	.submenu li a {
		padding-left: 22px;
	}

	/* Optional: subtle divider under title */
	.submenu-title::after {
		content: '';
		display: block;
		margin-top: 4px;
		border-bottom: 1px solid rgba(231, 76, 60, 0.2);
	}
</style>


<?php 
$Session = $this->session->userdata('sess_array');
$Lcode = isset($Session['Lcode']) ? $Session['Lcode'] : '';
?>
<?php

$logo = '';

switch($Lcode){

    case 'AVCAS':
        $logo = base_url('assets/Images/Background/Login/AVC-college-of-arts-&-science (1).png');
        break;

    case 'AVCE':
        $logo = base_url('assets/Images/Background/Login/AVC-college-of-Education.png');
        break;

    case 'AVPC':
        $logo = base_url('assets/Images/Background/Login/AVC-Pharmacy-College.png');
        break;

    case 'AVCN':
        $logo = base_url('assets/Images/Background/Login/AVC-College-of-Nursing.png');
        break;

    default:
        $logo = base_url('assets/Images/Background/Login/AVC-college-of-arts-&-science (1).png');
}

?>

<div class="left-side-bar" style="width: 265px;">
	<div class="brand-logo">
	<a href="#">
		<img src="<?= $logo ?>" alt="College Logo" class="light-logo" width="200px">
	</a>
	<div class="close-sidebar" data-toggle="left-sidebar-close">
		<i class="ion-close-round"></i>
	</div>
</div>


	<?php
	$Session = $this->session->userdata('sess_array');

	$IsAdmin = isset($Session['IsAdmin']) ? $Session['IsAdmin'] : 0;
	$IsCashier = isset($Session['IsCashier']) ? $Session['IsCashier'] : 0;

	$Ccode = $Session['Ccode'];
	$Lcode = $Session['Lcode'];
	$UserRole = $Session['UserRole'];

	if ($UserRole == 'Student') { ?>

		<div class="menu-block customscroll">
			<div class="sidebar-menu">
				<ul id="accordion-menu">
					<li>
						<a href="<?php echo base_url('Home') ?>" class="dropdown-toggle no-arrow">
							<span class="micon dw dw-home"></span><span class="mtext">Home</span>
						</a>
					</li>
					<li class="dropdown">
						<a href="javascript:;" class="dropdown-toggle">
							<span class="micon dw dw-money-1"></span>
							</span><span class="mtext">Fees Management</span>
						</a>
						<ul class="submenu">
							<li><a href="<?php echo base_url('Fees/Student_Fees_Pay') ?>">Fees Details</a>
							<li><a href="<?php echo base_url('Fees/Student_Payment_Details') ?>">Student Payment Details</a>
						</ul>
					</li>

<li class="dropdown">
						<a href="javascript:;" class="dropdown-toggle">
							<span class="micon dw dw-user-1"></span>
							</span><span class="mtext">Student</span>
						</a>
								<ul class="submenu">
							<li><a href="<?php echo base_url('Student_Attendance/View_Student_Attendance') ?>">Student Attendance</a>
						</ul> 
		 <ul class="submenu">
							<li><a href="<?php echo base_url('Student') ?>">Student FeedBack</a>
						</ul>

					</li>

					<li class="dropdown">
						<a href="javascript:;" class="dropdown-toggle">
							<span class="micon dw dw-open-book"></span>
							</span><span class="mtext">Subject</span>
						</a>
						<ul class="submenu">
							<li><a href="<?php echo base_url('Stu_Mark/View_Stu_Mark') ?>">Internal Mark</a>
							<li><a href="<?php echo base_url('TimeTable/View_Stu_TimeTable') ?>">Time Table</a>
						</ul>
					</li>

				</ul>
			</div>
		</div>


		<?php } else {


		$User_ID = $Session['User_ID'];

		$Sql_Admin_UserRole = "SELECT * FROM Admin_User_Mst WHERE Ccode = '$Ccode' AND Lcode = '$Lcode' AND UserID = '$User_ID' AND Status = 'Yes'";
		$Admin_Access_Row = $this->db->query($Sql_Admin_UserRole)->num_rows();

		$Sql_HOD_UserRole = "SELECT * FROM HOD_Mst WHERE Ccode = '$Ccode' AND Lcode = '$Lcode' AND UserName = '$User_ID' AND Status = 'Active'";
		$HOD_Access_Row = $this->db->query($Sql_HOD_UserRole)->num_rows();

		$Sql_Class_Incharge_UserRole = "SELECT * FROM Class_Incharge_Mst WHERE Ccode = '$Ccode' AND Lcode = '$Lcode' AND UserName = '$User_ID' AND IsActive = 'Yes'";
		$Class_Incharge_Access_Row = $this->db->query($Sql_Class_Incharge_UserRole)->num_rows();

		$Sql_Staff_UserRole = "SELECT * FROM Faculty_Login_Mst WHERE Ccode = '$Ccode' AND Lcode = '$Lcode' AND UserID = '$User_ID' AND Status = 'Yes'";
		$Sql_Staff_UserRole_Access_Row = $this->db->query($Sql_Staff_UserRole)->num_rows();
	$Sql_Cashier_UserRole = "SELECT * FROM Cashier_Mst WHERE Ccode = '$Ccode' AND Lcode = '$Lcode' AND UserName = '$User_ID' AND Status = 'Active'";
		$Sql_Cashier_UserRole = $this->db->query($Sql_Cashier_UserRole)->num_rows();
	$AttendanceConfig = $this->db
			->select('Attendance_Entered_By')
			->where('Ccode', $Ccode)
			->where('Lcode', $Lcode)
			->get('User_Rights_Settings')
			->row();

		$Attendance_Entered_By = $AttendanceConfig->Attendance_Entered_By ?? 'Class Incharge';
			if ($Session['IsAdmin'] == 1 && $Session['IsCashier'] == 1) { ?>



			<div class="menu-block customscroll">
				<div class="sidebar-menu">
					<ul id="accordion-menu">
						<li>
							<a href="<?php echo base_url('Home') ?>" class="dropdown-toggle no-arrow">
								<span class="micon dw dw-home"></span><span class="mtext">Home</span>
							</a>
						</li>
						<li class="dropdown">
							<a href="javascript:;" class="dropdown-toggle">
								<span class="micon dw dw-building"></span>
								<span class="mtext">Management</span>
							</a>
							<ul class="submenu">
								<li><a href="<?php echo base_url('Management') ?>">College Information</a></li>
								<li><a href="<?php echo base_url('Management/Department') ?>">Department Information</a></li>

								<li><a href="<?php echo base_url('Management/Add_Course') ?>">Course</a></li>
								<li><a href="<?php echo base_url('Management/Add_Batch') ?>">Batch</a></li>
								<li><a href="<?php echo base_url('Management/Holiday') ?>">Holiday Workingday</a></li>

							</ul>
						</li>
						<li class="dropdown">
							<a href="javascript:;" class="dropdown-toggle" data-menu="Student">
								<span class="micon dw dw-user"></span>
								<span class="mtext">Student</span>
							</a>
							<ul class="submenu">
								<li><a href="<?= site_url('Admin/Application_Form') ?>">Application Form</a></li>
								<li><a href="<?= site_url('Master/Quick_Admission') ?>">Quick Admission</a></li>
								<li><a href="<?= site_url('Master/Student') ?>">Student</a></li>
							</ul>
						</li>


						<li class="dropdown">
							<a href="javascript:;" class="dropdown-toggle" data-menu="Faculty">
								<span class="micon dw dw-id-card"></span>
								<span class="mtext">Faculty</span>
							</a>
							<ul class="submenu">
								<li><a href="<?= site_url('Master/Faculty') ?>">Faculty</a></li>
								<li><a href="<?= site_url('Master/New_Faculty') ?>">Add Faculty</a></li>
							</ul>
						</li>

						<li class="dropdown">
							<a href="javascript:;" class="dropdown-toggle">
								<span class="micon dw dw-credit-card"></span>
								<span class="mtext">Fees Setup</span>
							</a>
							<ul class="submenu">
								<li><a href="<?php echo base_url('Master/View_Add_Fees') ?>">Add Fee Structure</a></li>
							</ul>
						</li>

						<li class="dropdown">
							<a href="javascript:;" class="dropdown-toggle">
								<span class="micon dw dw-money-1"></span>
								<span class="mtext">Fees Transactions</span>
							</a>
							<ul class="submenu">
								<li><a href="<?php echo base_url('Fees') ?>">Fees Collection</a></li>
							</ul>
						</li>
						<li class="dropdown">
							<a href="javascript:;" class="dropdown-toggle">
								<span class="micon dw dw-money-1"></span>

								<span class="mtext">Income And Expenses</span>
							</a>
							<ul class="submenu">
								<li><a href="<?php echo base_url('Reports/Transfer_Group') ?>">Add Transation Group</a></li>
								<li><a href="<?php echo base_url('Reports/Add_Transation') ?>">Date & Month Payments</a></li>


							</ul>
						</li>


						<li class="dropdown">
	<a href="javascript:;" class="dropdown-toggle">
		<span class="micon dw dw-money-1"></span>
		<span class="mtext">Fees Reports</span>
	</a>


							<ul class="submenu">
								<li>
									<a href="<?php echo base_url('Master/Transfer_Certificate'); ?>">
										Transfer Certificate
									</a>
								</li>

								<li>
									<a href="<?php echo base_url('Reports/Days_Fees'); ?>">
										Datewise Fees Details
									</a>
								</li>

								<li>
									<a href="<?php echo base_url('Reports/BatchWise'); ?>">
										BatchWise Fees Details
									</a>
								</li>

								<li>
									<a href="<?php echo base_url('Reports/Fees_Balance'); ?>">
										Balance Fees Details
									</a>
								</li>
								<li>
									<a href="<?php echo base_url('Reports/Fees_Type_Balance'); ?>">
										Fees Balance By Fees Type
									</a>
								</li>
								<li>
									<a href="<?php echo base_url('Reports/Concession_Amount_Report'); ?>">
										Concession Amount Details
									</a>
								</li>
							</ul>
						</li>

<li class="dropdown">
	<a href="javascript:;" class="dropdown-toggle">
		<span class="micon dw dw-analytics"></span>
		<span class="mtext">Academic Reports</span>
	</a>

							<ul class="submenu">
								<li><a href="<?= base_url('Admin/Student_Details_Export') ?>">Student Details Export</a></li>
								<li><a href="<?= base_url('Reports/Student_Status_Report') ?>">Student Status Report</a></li>
								<li><a href="<?= base_url('Reports/Student_Admission_Report') ?>">Student Admission Report</a>
								</li>
								<li><a href="<?= base_url('Reports/Hostel_Report') ?>">Student Hostel Report</a>
								</li>
								<li><a href="<?= base_url('Reports/Student_Concession_Report') ?>">Student Concession Report</a>
								</li>
								<li><a href="<?= base_url('Reports/Student_Scholarship_Report') ?>">Student Scholarship
										Report</a></li>
								<li><a href="<?= base_url('Reports/Staff_Details_Export') ?>">Staff Details
										Export</a></li>
								<li><a href="<?= base_url('Reports/Staff_Status_Report') ?>">Staff Status
										Report</a></li>
								<li>
									<a href="<?php echo base_url('Master/Transfer_Certificate'); ?>">
										Transfer Certificate
									</a>
								</li>


						</li>

				</div>
			</div>


		<?php } else if ($Admin_Access_Row >= 1 && $HOD_Access_Row >= 1 && $Class_Incharge_Access_Row >= 1) { ?>

			<div class="menu-block customscroll">
				<div class="sidebar-menu">
					<ul id="accordion-menu">

						<li>
							<a href="<?php echo base_url('Home') ?>" class="dropdown-toggle no-arrow" data-menu="Home">
								<span class="micon dw dw-house-1"></span>
								<span class="mtext">Home</span>
							</a>
						</li>

						<li class="dropdown">
							<a href="javascript:;" class="dropdown-toggle" data-menu="Management">
								<span class="micon dw dw-building"></span>
								<span class="mtext">Management</span>
							</a>
							<ul class="submenu">
								<li><a href="<?php echo base_url('Management') ?>">College Information</a></li>
								<li><a href="<?php echo base_url('Management/Department') ?>">Department Information</a></li>
								
								<li><a href="<?php echo base_url('Master/Quick_Admission') ?>">Quick Admission</a></li>
								<li><a href="<?php echo base_url('Master/Student') ?>">Student</a></li>
								<li><a href="<?php echo base_url('Master/Faculty') ?>">Faculty</a></li>
								<li><a href="<?php echo base_url('Master/New_Faculty') ?>">Add Faculty</a></li>
							</ul>
						</li>

						<li class="dropdown">
							<a href="javascript:;" class="dropdown-toggle" data-menu="Admin">
								<span class="micon dw dw-settings"></span>
								<span class="mtext">Admin</span>
							</a>
							<ul class="submenu">
								<li><a href="<?php echo base_url('Management/Admin_Users') ?>">Create Admin User</a></li>
								<li><a href="<?php echo base_url('Admin/Assign_Cashier') ?>">Assign Cashier</a></li>
								<li><a href="<?php echo base_url('Admin/Assign_HOD') ?>">Assign HOD</a></li>
							</ul>
						</li>

						<li class="dropdown">
							<a href="javascript:;" class="dropdown-toggle" data-menu="Department">
								<span class="micon dw dw-apartment"></span>
								<span class="mtext">Department</span>
							</a>
							<ul class="submenu">
								<li><a href="<?php echo base_url('Approve/Assign_Class_Incharge') ?>">Add Class Incharge</a></li>
								<li><a href="#">Fees Defaulters</a></li>
								<li><a href="<?php echo base_url('Management/Issue_TC') ?>">Issue TC</a></li>
							</ul>
						</li>

						<li class="dropdown">
							<a href="javascript:;" class="dropdown-toggle" data-menu="ClassIncharge">
								<span class="micon dw dw-user1"></span>
								<span class="mtext">Class Incharge</span>
							</a>
							<ul class="submenu">
								<li><a href="<?php echo base_url('Exam_Schedule') ?>">Exam Schedule</a></li>
								<li><a href="<?php echo base_url('Exam_Schedule/Student_Mark_Entry') ?>">Student Mark Entry</a></li>
								<li><a href="<?php echo base_url('Approve/Add_Course_Instructor') ?>">Add Course Instructor</a></li>
								<li><a href="<?php echo base_url('Hod/Student_TimeTable') ?>">Student Time Table</a></li>
								<li><a href="<?php echo base_url('Hod/Substitution_TimeTable') ?>">Substitution</a></li>
							</ul>
						</li>

						<li class="dropdown">
							<a href="javascript:;" class="dropdown-toggle" data-menu="Attendance">
								<span class="micon dw dw-calendar1"></span>
								<span class="mtext">Attendance Module</span>
							</a>
							<ul class="submenu">
								<li><a href="<?php echo base_url('Class_Incharge/Student_Attendance_Entry') ?>">Student Attendance Entry</a></li>
								<li><a href="<?php echo base_url('Class_Incharge/Daily_Attendance_Report') ?>">Daily Attendance Report</a></li>
								<li><a href="<?php echo base_url('Class_Incharge/Month_Attendance_Report') ?>">Monthly Attendance Report</a></li>
								<li><a href="<?php echo base_url('Class_Incharge/Semester_Attendance_Report') ?>">Semester Attendance Report</a></li>
								<li><a href="<?php echo base_url('Attendance/Attendance_Complition_Report') ?>">Attendance Completion Report</a></li>
							</ul>
						</li>
						<li class="dropdown">
							<a href="javascript:;" class="dropdown-toggle" data-menu="FacultyAttendance">
								<span class="micon dw dw-id-card"></span>
								<span class="mtext">Faculty Attendance Module</span>
							</a>
							<ul class="submenu">
								<li><a href="<?= base_url('Faculty_Attendance') ?>">Faculty Attendance Entry</a></li>
								<li><a href="<?= base_url('Reports/Faculty_Daily_Attendance') ?>">Daily Attendance Report</a></li>
							</ul>
						</li>

						<li class="dropdown">
							<a href="javascript:;" class="dropdown-toggle" data-menu="ExamSchedule">
								<span class="micon dw dw-calendar1"></span>
								<span class="mtext">Exam Schedule</span>
							</a>
							<ul class="submenu">
								<li><a href="<?php echo base_url('Exam_Schedule') ?>">Exam Schedule</a></li>
							</ul>
						</li>

						<li class="dropdown">
							<a href="javascript:;" class="dropdown-toggle" data-menu="SMS">
								<span class="micon dw dw-message"></span>
								<span class="mtext">SMS</span>
							</a>
							<ul class="submenu">
								<li><a href="<?php echo base_url('SMS/Send') ?>">Send Message To Absentees</a></li>
								<li><a href="<?php echo base_url('SMS/Send_Report') ?>">SMS Send Report</a></li>
							</ul>
						</li>
						<!-- <li class="dropdown">
							<a href="javascript:;" class="dropdown-toggle">
								<span class="micon dw dw-chat-3"></span>
								<span class="mtext">FeedBack</span>
							</a>
							<ul class="submenu">

								<li class="submenu-title">Class Incharge</li>
								<li><a href="<?php echo base_url('Student/Subject_FeedBack_CI') ?>">Subject FeedBack</a>
								</li>
<li><a href="<?php echo base_url('Student/Pending_FeedBack') ?>">Student Pending
															FeedBack</a></li>
							</ul>

							<ul class="submenu">

								<li class="submenu-title">Admin</li>
								<li><a href="<?php echo base_url('Student/Subject_FeedBack_Admin') ?>">Student Subject
										FeedBack</a>
								</li>
<li><a href="<?php echo base_url('Student/FeedBack_Chart') ?>">Academic Year
											FeedBack</a></li>
							</ul>

						</li> -->



					</ul>
				</div>
			</div>

		<?php } else if ($Admin_Access_Row == 1) { ?>

			<div class="menu-block customscroll">
				<div class="sidebar-menu">
					<ul id="accordion-menu">

						<!-- HOME -->
						<li>
							<a href="<?php echo base_url('Home') ?>" class="dropdown-toggle no-arrow">
								<span class="micon dw dw-house-1"></span>
								<span class="mtext">Home</span>
							</a>
						</li>

						<!-- MANAGEMENT -->
						<li class="dropdown">
							<a href="javascript:;" class="dropdown-toggle">
								<span class="micon dw dw-building"></span>
								<span class="mtext">Management</span>
							</a>
							<ul class="submenu">
								<li><a href="<?php echo base_url('Management') ?>">College Information</a></li>
								<li><a href="<?php echo base_url('Management/Department') ?>">Department Information</a></li>
								
  <li><a href="<?php echo base_url('Management/Add_Course') ?>">Course</a></li>
<li><a href="<?php echo base_url('Management/Add_Batch') ?>">Batch</a></li>
 <li><a href="<?php echo base_url('Management/Holiday') ?>">Holiday Workingday</a></li>

							</ul>
						</li>

						<!-- ADMIN -->
						<li class="dropdown">
							<a href="javascript:;" class="dropdown-toggle" data-menu="Admin">
								<span class="micon dw dw-settings"></span>
								<span class="mtext">Admin</span>
							</a>
							<ul class="submenu">
								<li><a href="<?php echo base_url('Management/Admin_Users') ?>">Create Admin User</a></li>
								<li><a href="<?php echo base_url('Admin/Assign_Cashier') ?>">Assign Cashier</a></li>
								<li><a href="<?php echo base_url('Admin/Assign_HOD') ?>">Assign HOD</a></li>
<li><a href="<?php echo base_url('Admin/Application_Settings') ?>">Application Settings</a></li>
							</ul>
						</li>


						<li class="dropdown">
							<a href="javascript:;" class="dropdown-toggle" data-menu="Student">
								<span class="micon dw dw-user"></span>
								<span class="mtext">Student</span>
							</a>
							<ul class="submenu">
								<li><a href="<?= site_url('Admin/Application_Form') ?>">Application Form</a></li>
								<li><a href="<?= site_url('Master/Quick_Admission') ?>">Quick Admission</a></li>
								<li><a href="<?= site_url('Master/Student') ?>">Student</a></li>
							</ul>
						</li>


						<li class="dropdown">
							<a href="javascript:;" class="dropdown-toggle" data-menu="Faculty">
								<span class="micon dw dw-id-card"></span>
								<span class="mtext">Faculty</span>
							</a>
							<ul class="submenu">
								<li><a href="<?= site_url('Master/Faculty') ?>">Faculty</a></li>
								<li><a href="<?= site_url('Master/New_Faculty') ?>">Add Faculty</a></li>
							</ul>
						</li>


						<!-- CLASS INCHARGE / HOD -->
						<li class="dropdown">
							<a href="javascript:;" class="dropdown-toggle">
								<span class="micon dw dw-analytics"></span>
								<span class="mtext">Mark Analysis</span>
							</a>
							<ul class="submenu">
								<li>
									<a href="<?php echo base_url('Admin/Student_Mark_Analysis') ?>">
										Student Mark Analysis
									</a>
								</li>
							</ul>
						</li>


						<!-- STUDENT ATTENDANCE -->
						<li class="dropdown">
							<a href="javascript:;" class="dropdown-toggle">
								<span class="micon dw dw-calendar1"></span>
								<span class="mtext">Student Attendance Module</span>
							</a>
							<ul class="submenu">
								<li><a href="<?php echo base_url('Reports/Student_Daily_Attendance') ?>">Daily Attendance Report</a></li>
								<li><a href="<?php echo base_url('Reports/Student_Monthly_Attendance') ?>">Monthly Attendance Report</a></li>
								<li><a href="<?php echo base_url('Reports/Student_Semester_Attendance') ?>">Semester Attendance Report</a></li>
								<li><a href="<?php echo base_url('Attendance/Attendance_Complition_Report') ?>">Attendance Completion Report</a></li>
								<li><a href="<?php echo base_url('Reports/Student_Daily_Absent') ?>">Student Absent Report</a></li>
							</ul>
						</li>

						<!-- FACULTY ATTENDANCE -->
						<li class="dropdown">
								<a href="javascript:;" class="dropdown-toggle">
									<span class="micon dw dw-id-card"></span>
									<span class="mtext">Faculty Attendance Module</span>
								</a>
								<ul class="submenu">
									<!-- <li><a href="<?= base_url('Faculty_Attendance') ?>">Faculty Attendance Entry</a></li> -->
									<li><a href="<?= base_url('Faculty_Attendance/Faculty_Hours') ?>">Faculty Attendance Entry</a>
									<li><a href="<?= base_url('Reports/Faculty_Daily_Attendance') ?>">Daily Attendance Report</a>
									<li><a href="<?= base_url('Faculty_Attendance/Faculty_Monthly_Attendance') ?>">Month Attendance
											Report</a>

									</li>
								</ul>
							</li>
						<!-- SMS -->
						<li class="dropdown">
							<a href="javascript:;" class="dropdown-toggle">
								<span class="micon dw dw-message"></span>
								<span class="mtext">SMS</span>
							</a>
							<ul class="submenu">
								<li><a href="<?php echo base_url('SMS/Send') ?>">Send Message To Absentees</a></li>
								<li><a href="<?php echo base_url('SMS/Send_Report') ?>">SMS Send Report</a></li>
							</ul>
						</li>
<li class="dropdown">
								<a href="javascript:;" class="dropdown-toggle">
									<span class="micon dw dw-calendar-1"></span>
									<span class="mtext">MIS</span>
								</a>
								<ul class="submenu">
									<li><a href="<?= base_url('Admin/Add_Event') ?>">Add Event</a></li>
									<li><a href="<?= base_url('Admin/View_Event') ?>">View Event</a>
									</li>
								</ul>
							</li>
						<li class="dropdown">
								<a href="javascript:;" class="dropdown-toggle">
									<span class="micon dw dw-analytics-1"></span>
									<span class="mtext">Reports</span>
								</a>
								<ul class="submenu">
									<li><a href="<?= base_url('Admin/Student_Details_Export') ?>">Student Details Export</a></li>
									<li><a href="<?= base_url('Reports/Student_Status_Report') ?>">Student Status Report</a></li>
									<li><a href="<?= base_url('Reports/Student_Admission_Report') ?>">Student Admission Report</a>
									</li>
									<li><a href="<?= base_url('Reports/Hostel_Report') ?>">Student Hostel Report</a>
									</li>
									<li><a href="<?= base_url('Reports/Student_Concession_Report') ?>">Student Concession Report</a>
									</li>
									<li><a href="<?= base_url('Reports/Student_Scholarship_Report') ?>">Student Scholarship
											Report</a></li>
									<li><a href="<?= base_url('Reports/Staff_Details_Export') ?>">Staff Details
											Export</a></li>
									<li><a href="<?= base_url('Reports/Staff_Status_Report') ?>">Staff Status
											Report</a></li>
									<li>
										<a href="<?php echo base_url('Master/Transfer_Certificate'); ?>">
											Transfer Certificate
										</a>
									</li>


							</li>
							<li class="dropdown">
								<a href="javascript:;" class="dropdown-toggle">
									<span class="micon dw dw-calendar-1"></span>
									<span class="mtext">View Faculty Attendance</span>
								</a>

								<ul class="submenu">
									<li>
										<a href="<?php echo base_url('Faculty_Attendance/View_Attendance'); ?>">
											Attendance Details
										</a>
									</li>
								</ul>
							</li>



					</ul>

				</div>
			</div>

		<?php } else if ($HOD_Access_Row >= 1 && $Class_Incharge_Access_Row >= 1) { ?>

			<div class="menu-block customscroll">
				<div class="sidebar-menu">
					<ul id="accordion-menu">

						<li>
							<a href="<?php echo base_url('Home') ?>" class="dropdown-toggle no-arrow" data-menu="Home">
								<span class="micon dw dw-house-1"></span>
								<span class="mtext">Home</span>
							</a>
						</li>

						<li class="dropdown">
							<a href="javascript:;" class="dropdown-toggle" data-menu="Department">
								<span class="micon dw dw-apartment"></span>
								<span class="mtext">Department</span>
							</a>
							<ul class="submenu">
								<li><a href="<?php echo base_url('Approve/Assign_Class_Incharge') ?>">Add Class Incharge</a></li>
								<li><a href="<?php echo base_url('Hod/Fees_Defaulter') ?>">Fees Defaulters</a></li>
								<li><a href="<?php echo base_url('Hod/Issue_TC') ?>">Issue TC</a></li>
							</ul>
						</li>


						<li class="dropdown">
							<a href="javascript:;" class="dropdown-toggle" data-menu="Subject">
								<span class="micon dw dw-book"></span>
								<span class="mtext">Subject</span>
							</a>
							<ul class="submenu">
								<li class="submenu-title">HOD</li>
								<li><a href="<?php echo base_url('Approve/Add_Subject') ?>">Add Subject</a></li>
								<li><a href="<?php echo base_url('Approve/Add_Course_Instructor') ?>">Add Course Instructor</a></li>
								<li><a href="<?php echo base_url('Exam_Schedule') ?>">Exam Schedule</a></li>
							</ul>
						</li>


						<!-- CLASS INCHARGE / HOD -->
						<li class="dropdown">
							<a href="javascript:;" class="dropdown-toggle">
								<span class="micon dw dw-user1"></span>
								<span class="mtext">Class Incharge / HOD</span>
							</a>
							<ul class="submenu">
								<li class="submenu-title">Class Incharge</li>
								<li><a href="<?php echo base_url('Exam_Schedule/Student_Mark_Entry') ?>">Student Mark Entry</a></li>
								<li><a href="<?php echo base_url('Exam_Schedule/Student_Mark_Analysis') ?>">Student Mark Analysis</a></li>
								<li><a href="<?php echo base_url('Exam_Schedule/Student_Mark_Report') ?>">Student Mark Report</a></li>


								<li class="submenu-title">HOD</li>
								<li><a href="<?php echo base_url('Exam_Schedule/Mark_Analysis') ?>">Student Mark Analysis</a></li>
								<li><a href="<?php echo base_url('Hod/Student_TimeTable') ?>">Student Time Table</a></li>
								<li><a href="<?php echo base_url('Hod/Substitution_TimeTable') ?>">Substitution</a></li>
							</ul>
						</li>


					<!-- STUDENT ATTENDANCE -->
						<li class="dropdown">
							<a href="javascript:;" class="dropdown-toggle" data-menu="Attendance">
								<span class="micon dw dw-calendar1"></span>
								<span class="mtext">Student Attendance Module</span>
							</a>

							<ul class="submenu">

								<?php if ($Attendance_Entered_By == 'Class Incharge') { ?>

									<li class="submenu-title">Class Incharge</li>
									<li><a href="<?= base_url('Class_Incharge/Student_Attendance_Entry') ?>">Student Attendance Entry</a></li>
									<li><a href="<?= base_url('Class_Incharge/Daily_Attendance_Report') ?>">Daily Attendance Report</a></li>
									<li><a href="<?= base_url('Class_Incharge/Month_Attendance_Report') ?>">Monthly Attendance Report</a></li>
									<li><a href="<?= base_url('Class_Incharge/Semester_Attendance_Report') ?>">Semester Attendance Report</a></li>

								<?php } elseif ($Attendance_Entered_By == 'Course Instructor') { ?>

									<li class="submenu-title">Course Instructor</li>
									<li><a href="<?= base_url('Course_Instructor/Student_Attendance_Entry') ?>">Student Attendance Entry</a></li>
									<li><a href="<?= base_url('Class_Incharge/Daily_Attendance_Report') ?>">Daily Attendance Report</a></li>
									<li><a href="<?= base_url('Class_Incharge/Month_Attendance_Report') ?>">Monthly Attendance Report</a></li>
									<li><a href="<?= base_url('Class_Incharge/Semester_Attendance_Report') ?>">Semester Attendance Report</a></li>

								<?php } ?>

							</ul>
						</li>

						<li class="dropdown">
							<a href="javascript:;" class="dropdown-toggle" data-menu="StudentRool">
								<span class="micon dw dw-id-card"></span> <!-- ✅ FIXED -->
								<span class="mtext">Student</span>
							</a>
							<ul class="submenu">
								<li class="submenu-title">Class Incharge</li>
								<li>
									<a href="<?php echo base_url('Management/Update_RollNumber'); ?>">
										Update Roll Number
									</a>
								</li>
							</ul>
						</li>

						<li class="dropdown">
							<a href="javascript:;" class="dropdown-toggle">
								<span class="micon dw dw-analytics-1"></span>
								<span class="mtext">Reports</span>
							</a>

							<ul class="submenu">
								<li class="submenu-title">Class Incharge</li>
								<li>
									<a href="<?php echo base_url('Reports/Export_Student_Details'); ?>">
										Export Student Details
									</a>
								</li>
								<li>
									<a href="<?php echo base_url('Reports/Department_TimeTable'); ?>">
										Time Table Reports
									</a>
								</li>

							</ul>
						</li>
						<li class="dropdown">
								<a href="javascript:;" class="dropdown-toggle">
									<span class="micon dw dw-calendar-1"></span>
									<span class="mtext">View Faculty Attendance</span>
								</a>

								<ul class="submenu">
									<li>
										<a href="<?php echo base_url('Faculty_Attendance/View_Attendance'); ?>">
											Attendance Details
										</a>
									</li>
								</ul>
							</li>
					</ul>
				</div>
			</div>

		<?php } else if ($Session['IsCashier'] == 1 && $Session['IsAdmin'] == 0) { ?>


			<div class="menu-block customscroll">
				<div class="sidebar-menu">
					<ul id="accordion-menu">
						<li>
							<a href="<?php echo base_url('Home') ?>" class="dropdown-toggle no-arrow">
								<span class="micon dw dw-home"></span><span class="mtext">Home</span>
							</a>
						</li>
						<li class="dropdown">
							<a href="javascript:;" class="dropdown-toggle">
								<span class="micon dw dw-building"></span>
								</span><span class="mtext">Management</span>
							</a>
							<ul class="submenu">
								<li><a href="<?php echo base_url('Master/Student') ?>">Student</a></li>
								<li><a href="<?php echo base_url('Master/Faculty') ?>">Faculty</a></li>
								<li><a href="<?php echo base_url('Master/New_Faculty') ?>">Add Faculty</a></li>

							</ul>
						</li>

                          <li class="dropdown">
    <a href="javascript:;" class="dropdown-toggle">
        <span class="micon dw dw-credit-card"></span>
        <span class="mtext">Fees Setup</span>
    </a>
    <ul class="submenu">
        <li><a href="<?php echo base_url('Master/View_Add_Fees') ?>">Add Fee Structure</a></li>
    </ul>
</li>

<li class="dropdown">
    <a href="javascript:;" class="dropdown-toggle">
        <span class="micon dw dw-money-1"></span>
        <span class="mtext">Fees Transactions</span>
    </a>
    <ul class="submenu">
        <li><a href="<?php echo base_url('Fees') ?>">Fees Collection</a></li>
    </ul>
</li>
<li class="dropdown">
										<a href="javascript:;" class="dropdown-toggle">
											<span class="micon dw dw-money-1"></span>

											<span class="mtext">Income And Expenses</span>
										</a>
										<ul class="submenu">
											<li><a href="<?php echo base_url('Reports/Transfer_Group') ?>">Add Transation Group</a></li>
											<li><a href="<?php echo base_url('Reports/Add_Transation') ?>">Date & Month Payments</a></li>


										</ul>
									</li>


						<li class="dropdown">
							<a href="javascript:;" class="dropdown-toggle">
								<span class="micon dw dw-analytics-1"></span>
								<span class="mtext">Reports</span>
							</a>

							<ul class="submenu">
								<li>
									<a href="<?php echo base_url('Master/Transfer_Certificate'); ?>">
										Transfer Certificate
									</a>
								</li>

								<li>
									<a href="<?php echo base_url('Reports/Days_Fees'); ?>">
										Datewise Fees Details
									</a>
								</li>

								<li>
									<a href="<?php echo base_url('Reports/BatchWise'); ?>">
										BatchWise Fees Details
									</a>
								</li>

								<li>
									<a href="<?php echo base_url('Reports/Fees_Balance'); ?>">
										Balance Fees Details
									</a>
								</li>
								<li>
									<a href="<?php echo base_url('Reports/Fees_Type_Balance'); ?>">
										Fees Balance By Fees Type
									</a>
								</li>
								<li>
									<a href="<?php echo base_url('Reports/Concession_Amount_Report'); ?>">
										Concession Amount Details
									</a>
								</li>
							</ul>
						</li>
				<li class="dropdown">
								<a href="javascript:;" class="dropdown-toggle">
									<span class="micon dw dw-calendar-1"></span>
									<span class="mtext">View Faculty Attendance</span>
								</a>

								<ul class="submenu">
									<li>
										<a href="<?php echo base_url('Faculty_Attendance/View_Attendance'); ?>">
											Attendance Details
										</a>
									</li>
								</ul>
							</li>



				</div>
			</div>


		<?php } else if ($HOD_Access_Row == 1) { ?>

			<div class="menu-block customscroll">
				<div class="sidebar-menu">
					<ul id="accordion-menu">

						<li>
							<a href="<?php echo base_url('Home') ?>" class="dropdown-toggle no-arrow" data-menu="Home">
								<span class="micon dw dw-house-1"></span>
								<span class="mtext">Home</span>
							</a>
						</li>
						<li class="dropdown">
							<a href="javascript:;" class="dropdown-toggle" data-menu="Department">
								<span class="micon dw dw-apartment"></span>
								<span class="mtext">Department</span>
							</a>
							<ul class="submenu">
								<li><a href="<?php echo base_url('Approve/Assign_Class_Incharge') ?>">Add Class Incharge</a></li>
								<li><a href="<?php echo base_url('Hod/Fees_Defaulter') ?>">Fees Defaulters</a></li>
								<li><a href="<?php echo base_url('Hod/Issue_TC') ?>">Issue TC</a></li>
							</ul>
						</li>

						<li class="dropdown">
							<a href="javascript:;" class="dropdown-toggle" data-menu="Subject">
								<span class="micon dw dw-book"></span>
								<span class="mtext">Subject</span>
							</a>
							<ul class="submenu">
								<li><a href="<?php echo base_url('Approve/Add_Subject') ?>">Add Subject</a></li>
								<li><a href="<?php echo base_url('Approve/Add_Course_Instructor') ?>">Add Course Instructor</a></li>
								<li><a href="<?php echo base_url('Exam_Schedule') ?>">Exam Schedule</a></li>
								<li><a href="<?php echo base_url('Exam_Schedule/Mark_Analysis') ?>">Student Mark Analysis</a></li>
								<li><a href="<?php echo base_url('Hod/Student_TimeTable') ?>">Student Time Table</a></li>
								<li><a href="<?php echo base_url('Hod/Substitution_TimeTable') ?>">Substitution</a></li>
							</ul>
						</li>

						<li class="dropdown">
							<a href="javascript:;" class="dropdown-toggle">
								<span class="micon dw dw-analytics-1"></span>
								<span class="mtext">Reports</span>
							</a>

							<ul class="submenu">
								<li class="submenu-title">Class Incharge</li>
								<li>
									<a href="<?php echo base_url('Reports/Export_Student_Details'); ?>">
										Export Student Details
									</a>
								</li>
								<li>
									<a href="<?php echo base_url('Reports/Department_TimeTable'); ?>">
										Time Table Reports
									</a>
								</li>

							</ul>
						</li>
						<li class="dropdown">
								<a href="javascript:;" class="dropdown-toggle">
									<span class="micon dw dw-calendar-1"></span>
									<span class="mtext">View Faculty Attendance</span>
								</a>

								<ul class="submenu">
									<li>
										<a href="<?php echo base_url('Faculty_Attendance/View_Attendance'); ?>">
											Attendance Details
										</a>
									</li>
								</ul>
							</li>
					</ul>
				</div>
			</div>

		<?php } else if ($Class_Incharge_Access_Row >= 1) { ?>

			<div class="menu-block customscroll">
				<div class="sidebar-menu">
					<ul id="accordion-menu">

						<li>
							<a href="<?php echo base_url('Home') ?>" class="dropdown-toggle no-arrow" data-menu="Home">
								<span class="micon dw dw-home"></span>
								<span class="mtext">Home</span>
							</a>
						</li>

						<li class="dropdown">
							<a href="javascript:;" class="dropdown-toggle" data-menu="Management">
								<span class="micon dw dw-building"></span>
								<span class="mtext">Management</span>
							</a>
							<ul class="submenu">
								<li><a href="<?php echo base_url('Master/Upload_Leave_Details') ?>">Upload Leave Details</a></li>
							</ul>
						</li>

					<li class="dropdown">
							<a href="javascript:;" class="dropdown-toggle" data-menu="Attendance">
								<span class="micon dw dw-calendar1"></span>
								<span class="mtext">Student Attendance Module</span>
							</a>

							<ul class="submenu">

								<?php if ($Attendance_Entered_By == 'Class Incharge') { ?>

									<li class="submenu-title">Class Incharge</li>
									<li><a href="<?= base_url('Class_Incharge/Student_Attendance_Entry') ?>">Student Attendance Entry</a></li>
									<li><a href="<?= base_url('Class_Incharge/Daily_Attendance_Report') ?>">Daily Attendance Report</a></li>
									<li><a href="<?= base_url('Class_Incharge/Month_Attendance_Report') ?>">Monthly Attendance Report</a></li>
									<li><a href="<?= base_url('Class_Incharge/Semester_Attendance_Report') ?>">Semester Attendance Report</a></li>

								<?php } elseif ($Attendance_Entered_By == 'Course Instructor') { ?>

									<li class="submenu-title">Course Instructor</li>
									<li><a href="<?= base_url('Course_Instructor/Student_Attendance_Entry') ?>">Student Attendance Entry</a></li>
									<li><a href="<?= base_url('Class_Incharge/Daily_Attendance_Report') ?>">Daily Attendance Report</a></li>
									<li><a href="<?= base_url('Class_Incharge/Month_Attendance_Report') ?>">Monthly Attendance Report</a></li>
									<li><a href="<?= base_url('Class_Incharge/Semester_Attendance_Report') ?>">Semester Attendance Report</a></li>

								<?php } ?>

							</ul>
						</li>

						<li class="dropdown">
							<a href="javascript:;" class="dropdown-toggle" data-menu="StudentMark">
								<span class="micon dw dw-book"></span>
								<span class="mtext">Student Mark Module</span>
							</a>
							<ul class="submenu">
								<li><a href="<?php echo base_url('Exam_Schedule/Student_Mark_Entry') ?>">Student Mark Entry</a></li>
								<li><a href="<?php echo base_url('Exam_Schedule/Student_Mark_Analysis') ?>">Student Mark Analysis</a></li>
								<li><a href="<?php echo base_url('Exam_Schedule/Student_Mark_Report') ?>">Student Mark Report</a></li>
							</ul>
						</li>
						<li class="dropdown">
							<a href="javascript:;" class="dropdown-toggle" data-menu="StudentRool">
								<span class="micon dw dw-id-card"></span> <!-- ✅ FIXED -->
								<span class="mtext">Student</span>
							</a>
							<ul class="submenu">
								<li class="submenu-title">Class Incharge</li>
								<li>
									<a href="<?php echo base_url('Management/Update_RollNumber'); ?>">
										Update Roll Number
									</a>
								</li>
							</ul>
						</li>




						<li class="dropdown">
							<a href="javascript:;" class="dropdown-toggle">
								<span class="micon dw dw-analytics-1"></span>
								<span class="mtext">Reports</span>
							</a>

							<ul class="submenu">
								<li>
									<a href="<?php echo base_url('Reports/Export_Student_Details'); ?>">
										Export Student Details
									</a>
								</li>
								<li>
									<a href="<?php echo base_url('Reports/Department_TimeTable'); ?>">
										Time Table Reports
									</a>
								</li>

							</ul>
						</li>
						<li class="dropdown">
								<a href="javascript:;" class="dropdown-toggle">
									<span class="micon dw dw-calendar-1"></span>
									<span class="mtext">View Faculty Attendance</span>
								</a>

								<ul class="submenu">
									<li>
										<a href="<?php echo base_url('Faculty_Attendance/View_Attendance'); ?>">
											Attendance Details
										</a>
									</li>
								</ul>
							</li>
						<!-- <li class="dropdown">
												<a href="javascript:;" class="dropdown-toggle" data-menu="Department">
													<span class="micon dw dw-chat-3"></span>
													<span class="mtext">FeedBack</span>
												</a>
												<ul class="submenu">
													<li><a href="<?php echo base_url('Student/Subject_FeedBack_CI') ?>">Subject FeedBack</a>
													</li>
													<li><a href="<?php echo base_url('Student/Pending_FeedBack') ?>">Student Pending
															FeedBack</a></li>
												</ul>
											</li> -->

					</ul>
				</div>
			</div>
		<?php } else if ($Sql_Staff_UserRole_Access_Row >= 1) { ?>

			<div class="menu-block customscroll">
				<div class="sidebar-menu">
					<ul id="accordion-menu">

						<li>
							<a href="<?php echo base_url('Home') ?>" class="dropdown-toggle no-arrow" data-menu="Home">
								<span class="micon dw dw-home"></span>
								<span class="mtext">Home</span>
							</a>
						</li>


					</ul>


					<li class="dropdown">
						<a href="javascript:;" class="dropdown-toggle" data-menu="Attendance">
							<span class="micon dw dw-calendar1"></span>
							<span class="mtext">Student Attendance Module</span>
						</a>
						<ul class="submenu">
							<li><a href="<?= base_url('Course_Instructor/Student_Attendance_Entry') ?>">Student Attendance Entry</a></li>
						</ul>
					</li>
					<li class="dropdown">
								<a href="javascript:;" class="dropdown-toggle">
									<span class="micon dw dw-calendar-1"></span>
									<span class="mtext">View Faculty Attendance</span>
								</a>

								<ul class="submenu">
									<li>
										<a href="<?php echo base_url('Faculty_Attendance/View_Attendance'); ?>">
											Attendance Details
										</a>
									</li>
								</ul>
							</li>
				</div>
			</div>


	<?php }
	} ?>










</div>
<div class="mobile-menu-overlay"></div>

<!-- Core vendor bundle (includes jQuery) -->
<script src="<?= base_url('assets/vendors/scripts/core.js') ?>"></script>
<script src="<?= base_url('assets/vendors/scripts/script.min.js') ?>"></script>
<script src="<?= base_url('assets/vendors/scripts/process.js') ?>"></script>
<script src="<?= base_url('assets/vendors/scripts/layout-settings.js') ?>"></script>

<!-- DataTables -->
<script src="<?= base_url('assets/src/plugins/datatables/js/jquery.dataTables.min.js') ?>"></script>
<script src="<?= base_url('assets/src/plugins/datatables/js/dataTables.bootstrap4.min.js') ?>"></script>
<script src="<?= base_url('assets/src/plugins/datatables/js/responsive.bootstrap4.min.js') ?>"></script>

<!-- Datatable buttons -->
<script src="<?= base_url('assets/src/plugins/datatables/js/dataTables.buttons.min.js') ?>"></script>
<script src="<?= base_url('assets/src/plugins/datatables/js/buttons.bootstrap4.min.js') ?>"></script>
<script src="<?= base_url('assets/src/plugins/datatables/js/buttons.print.min.js') ?>"></script>
<script src="<?= base_url('assets/src/plugins/datatables/js/buttons.html5.min.js') ?>"></script>
<script src="<?= base_url('assets/src/plugins/datatables/js/buttons.flash.min.js') ?>"></script>
<script src="<?= base_url('assets/src/plugins/datatables/js/pdfmake.min.js') ?>"></script>
<script src="<?= base_url('assets/src/plugins/datatables/js/vfs_fonts.js') ?>"></script>

<!-- SweetAlert -->
<script src="<?= base_url('assets/src/plugins/sweetalert2/sweetalert2.all.js') ?>"></script>

<!-- Calendar -->
<script src="<?= base_url('assets/src/plugins/fullcalendar/fullcalendar.min.js') ?>"></script>

<!-- Page settings -->
<script src="<?= base_url('assets/vendors/scripts/dashboard.js') ?>"></script>
<script src="<?= base_url('assets/vendors/scripts/datatable-setting.js') ?>"></script>
<script src="<?= base_url('assets/vendors/scripts/calendar-setting.js') ?>"></script>

<!-- YOUR CUSTOM LOGIC (ALWAYS LAST + VERSIONED) -->
<script src="<?= base_url('assets/Script/IT.js?v=' . filemtime(FCPATH . 'assets/Script/IT.js')) ?>"></script>


<script>
	$(document).ready(function() {
		$(".dropdown-toggle").on("click", function() {
			let menuKey = $(this).attr("data-menu");
			localStorage.setItem("activeMenu", menuKey);
		});

		$("#accordion-menu a").on("click", function() {
			let submenuKey = $(this).attr("href");
			localStorage.setItem("activeSubmenu", submenuKey);
		});

		let activeMenu = localStorage.getItem("activeMenu");
		let activeSubmenu = localStorage.getItem("activeSubmenu");

		if (activeMenu) {
			let menuToggle = $(`.dropdown-toggle[data-menu='${activeMenu}']`);
			menuToggle.addClass("active");
			menuToggle.next(".submenu").show();
		}

		if (activeSubmenu) {
			let submenuLink = $(`#accordion-menu a[href='${activeSubmenu}']`);
			submenuLink.addClass("active");
			submenuLink.parents(".submenu").show();
		}
	});
</script>