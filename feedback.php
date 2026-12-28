<?php 
include 'navbar.php';

if (!isset($_SESSION['u_id'])) {
    echo "<script>window.location='login.php'</script>";
    exit();
}

$u_id = $_SESSION['u_id'];
?>
<br><br><br>
    <!-- Breadcrumb Section Start -->
    <div class="breadcrumb-section mb-130">
        <div class="container">
            <div class="breadcrumb-content">
                <ul class="breadcrumb-list">
                    <li>
                        <a href="index.php">Home</a>
                        <svg width="6" height="6" viewBox="0 0 6 6" xmlns="http://www.w3.org/2000/svg">
                            <path d="M1.81067 0.637445C2.0736 -0.213409 3.27796 -0.213409 3.54089 0.637445C3.65813 1.01685 4.01252 1.27558 4.40963 1.27558C5.29981 1.27558 5.6969 2.40535 4.98951 2.94575L4.91589 3.00199C4.60271 3.24123 4.47194 3.65038 4.58829 4.02691L4.62643 4.15031C4.88488 4.98667 3.91722 5.66165 3.22159 5.13024C2.89935 4.88407 2.45221 4.88407 2.12997 5.13024C1.43435 5.66165 0.466687 4.98667 0.725136 4.15031L0.763269 4.02691C0.879624 3.65038 0.74885 3.24123 0.435675 3.00199L0.362053 2.94575C-0.345333 2.40535 0.0517563 1.27558 0.941936 1.27558C1.33904 1.27558 1.69343 1.01685 1.81067 0.637445Z" />
                        </svg>
                    </li>
                    <li>My Feedbacks</li>
                </ul>
                <h1>My Feedbacks</h1>
            </div>
        </div>
    </div>
    <!-- Breadcrumb Section End -->

    <!-- Feedback Table Section Start -->
    <div class="container mb-130">
        <div class="row">
            <div class="col-lg-12">
                <div class="card shadow-sm border-0" style="border-radius: 15px;">
                    <div class="card-body p-4">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead style="background: #f8f9fa;">
                                    <tr>
                                        <th class="py-3 px-4">#</th>
                                        <th class="py-3 px-4">Event Name</th>
                                        <th class="py-3 px-4">Rating</th>
                                        <th class="py-3 px-4">Feedback Message</th>
                                        <th class="py-3 px-4 text-end">Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    $res = $admin->ret("
                                        SELECT f.*, e.e_name 
                                        FROM feedback f
                                        JOIN bookings b ON f.b_id = b.b_id
                                        JOIN events e ON b.e_id = e.e_id
                                        WHERE f.u_id = '$u_id'
                                        ORDER BY f.f_id DESC
                                    ");

                                    if($res->rowCount() > 0){
                                        $i = 1;
                                        while($row = $res->fetch(PDO::FETCH_ASSOC)){
                                    ?>
                                        <tr>
                                            <td class="px-4 fw-bold text-muted"><?php echo $i++; ?></td>
                                            <td class="px-4">
                                                <span class='badge bg-dark mb-1'>Event DJ</span><br>
                                                <span class='fw-bold text-dark'><?php echo $row['e_name']; ?></span>
                                            </td>
                                            <td class="px-4">
                                                <div class="d-flex align-items-center">
                                                    <?php 
                                                    $rating = (int)$row['rating'];
                                                    for($r = 1; $r <= 5; $r++){
                                                        if($r <= $rating){
                                                            echo '<i class="bi bi-star-fill text-warning me-1"></i>';
                                                        } else {
                                                            echo '<i class="bi bi-star text-muted me-1"></i>';
                                                        }
                                                    }
                                                    ?>
                                                    <span class="ms-2 fw-bold text-muted small">(<?php echo $rating; ?>/5)</span>
                                                </div>
                                            </td>
                                            <td class="px-4">
                                                <p class="mb-0 text-muted small" style="max-width: 400px; white-space: normal; line-height: 1.5; font-style: italic;">
                                                    "<?php echo htmlspecialchars($row['feedback']); ?>"
                                                </p>
                                            </td>
                                            <td class="px-4 text-end text-muted small fw-500">
                                                <?php echo date('d M, Y', strtotime($row['f_date'])); ?>
                                            </td>
                                        </tr>
                                    <?php 
                                        }
                                    } else {
                                        echo "<tr><td colspan='5' class='text-center py-5 text-muted'><i class='bi bi-chat-left-dots d-block h4 mb-2'></i>No Feedbacks Found</td></tr>";
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Feedback Table Section End -->

<?php include 'footer.php';?>
