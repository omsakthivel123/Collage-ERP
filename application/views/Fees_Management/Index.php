            <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">

            <style>
                .report-box {
                    display: flex;
                    align-items: center;
                    background: #ffffff;
                    border-radius: 6px;
                    margin-bottom: 20px;
                    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
                    transition: 0.3s ease;
                    overflow: hidden;
                }

                .report-box:hover {
                    transform: translateY(-4px);
                    box-shadow: 0 4px 14px rgba(0, 0, 0, 0.15);
                }

                .report-icon {
                    width: 80px;
                    height: 80px;
                    display: flex;
                    justify-content: center;
                    align-items: center;
                    font-size: 38px;
                    color: #fff;
                }

                .report-text {
                    font-size: 18px;
                    font-weight: 600;
                    color: #004085;
                    padding-left: 18px;
                }

                a {
                    text-decoration: none;
                }
            </style>





            <div class="main-container">
                <div class="pd-ltr-20">
                    <div class="card-header bg-primary text-center py-2">
                        <h6 class="mb-0" style="color: white">Fees Management System</h6>
                    </div>
                    <div class="card-box mb-30">

                        <div class="container py-5">
                            <div class="row">

                                <!-- Admission Student List -->
                                <div class="col-12 col-md-4">
                                    <a href="<?= base_url('Admission') ?>" class="feature-card">
                                        <div class="report-box">
                                            <div class="report-icon" style="background:#1abc9c;">
                                                <i class="bx bx-user-plus"></i>
                                            </div>
                                            <div class="report-text">Admission Student Fees List</div>
                                        </div>
                                    </a>
                                </div>

                                <!-- Student Fees List -->
                                <div class="col-12 col-md-4">
                                    <a href="<?= base_url('Fees/Student_Fees_List') ?>" class="feature-card">
                                        <div class="report-box">
                                            <div class="report-icon" style="background:#3498db;">
                                                <i class="bx bx-file"></i>
                                            </div>
                                            <div class="report-text">Student Fees List</div>
                                        </div>
                                    </a>
                                </div>

                                <!-- Student Fees Mapping -->
                                <div class="col-12 col-md-4">
                                    <a href="<?= base_url('Fees/Update_Student') ?>" class="feature-card">
                                        <div class="report-box">
                                            <div class="report-icon" style="background:#e67e22;">
                                                <i class="bx bx-map"></i>
                                            </div>
                                            <div class="report-text">Student Fees Update</div>
                                        </div>
                                    </a>
                                </div>

                              <!-- Create Fees -->
<div class="col-12 col-md-4">
    <a href="<?= base_url('Fees/Create') ?>" class="feature-card">
        <div class="report-box">
            <div class="report-icon" style="background:#16a085;">
                <i class="bx bx-receipt"></i>
            </div>
            <div class="report-text">Create Fees</div>
        </div>
    </a>
</div>

<!-- Student Concession Fees -->
<div class="col-12 col-md-4">
    <a href="<?= base_url('Fees/Consession_Fees_Assign') ?>" class="feature-card">
        <div class="report-box">
            <div class="report-icon" style="background:#f39c12;">
                <i class="bx bx-badge-check"></i>
            </div>
            <div class="report-text">Student Concession Fees</div>
        </div>
    </a>
</div>

<!-- Collect Fees -->
<div class="col-12 col-md-4">
    <a href="<?= base_url('Fees/Collect_Fees') ?>" class="feature-card">
        <div class="report-box">
            <div class="report-icon" style="background:#2980b9;">
                <i class="bx bx-wallet"></i>
            </div>
            <div class="report-text">Collect Fees</div>
        </div>
    </a>
</div>


                            </div>

                        </div>
                    </div>



                    <script>
                        // Initialize stats (you can replace with actual AJAX calls)
                        document.addEventListener('DOMContentLoaded', function() {
                            // Mock data - replace with actual API calls
                            const stats = {
                                totalStudents: 1250,
                                paidFees: 1250000,
                                pendingFees: 250000,
                                dueToday: 15
                            };

                            document.getElementById('total-students').textContent = stats.totalStudents.toLocaleString();
                            document.getElementById('paid-fees').textContent = '₹' + stats.paidFees.toLocaleString('en-IN');
                            document.getElementById('pending-fees').textContent = '₹' + stats.pendingFees.toLocaleString('en-IN');
                            document.getElementById('due-today').textContent = stats.dueToday;

                            // Update current date
                            const now = new Date();
                            const options = {
                                weekday: 'long',
                                year: 'numeric',
                                month: 'long',
                                day: 'numeric'
                            };
                            document.getElementById('current-date').textContent = now.toLocaleDateString('en-US', options);

                            // Add hover effects
                            const cards = document.querySelectorAll('.feature-card');
                            cards.forEach(card => {
                                card.addEventListener('mouseenter', function() {
                                    this.style.zIndex = '10';
                                });

                                card.addEventListener('mouseleave', function() {
                                    this.style.zIndex = '1';
                                });
                            });
                        });
                    </script>