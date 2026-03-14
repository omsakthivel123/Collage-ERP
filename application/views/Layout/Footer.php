<div class="footer-wrap pd-20 mb-20 card-box">
	Design & Developed by Scoto Systec Pvt Ltd <a href="https://scoto.in" target="_blank">Scoto.in</a>
</div>
</div>
</div>


<!-- Projects Page JS -->
<!-- <script src="<?php echo base_url('assets/Script/IT.js') ?>"></script>
<script src="<?php echo base_url('assets/Script/Master.js') ?>"></script>
<script src="<?php echo base_url('assets/Script/Admission.js') ?>"></script>
<script src="<?php echo base_url('assets/Script/Route.js') ?>"></script>
<script src="<?php echo base_url('assets/Script/Attendance.js') ?>"></script>
<script src="<?php echo base_url('assets/Script/Transfer.js') ?>"></script> -->

<!-- <script src="<?php echo base_url('assets/Script/Department.js') ?>"></script>
<script src="<?php echo base_url('assets/Script/Student_Attendance.js') ?>"></script>
<script src="<?php echo base_url('assets/Script/Fees.js') ?>"></script>
<script src="<?php echo base_url('assets/Script/Subject.js') ?>"></script>
<script src="<?php echo base_url('assets/Script/TimeTable.js') ?>"></script>
<script src="<?php echo base_url('assets/Script/Exam.js') ?>"></script>
<script src="<?php echo base_url('assets/Script/Stu_Mark.js') ?>"></script> -->


<script>
$(document).on("click", ".close-sidebar", function(e){
    e.preventDefault();
    $("body").addClass("sidebar-hide");
});

$(document).on("click", ".dw-menu", function(e){
    e.preventDefault();
    $("body").removeClass("sidebar-hide");
});

 $(document).ready(function() {
                $('.custom-select2').select2({
                    width: '100%' // bootstrap col width full
                });
            });
</script>


</body>

</html>