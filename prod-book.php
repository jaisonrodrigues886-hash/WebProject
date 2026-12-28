<?php 
include 'navbar.php';

if (!isset($_SESSION['u_id'])) {
    echo "<script>window.location='login.php'</script>";
    exit();
}

$u_id = $_SESSION['u_id'];

// Set correct timezone for timing logic
date_default_timezone_set('Asia/Kolkata');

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
                    <li>Product Bookings</li>
                </ul>
                <h1>My Product Bookings</h1>
            </div>
        </div>
    </div>
    <!-- Breadcrumb Section End -->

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
                                        <th class="py-3 px-4">Event Details</th>
                                        <th class="py-3 px-4">Product Details</th>
                                        <th class="py-3 px-4">Amount & Txn</th>
                                        <th class="py-3 px-4 text-center">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    $res = $admin->ret("
                                        SELECT b.*, p.p_name, e.e_name, py.py_status, py.advance_amount as py_advance, py.transaction_id
                                        FROM bookings b
                                        LEFT JOIN products p ON b.p_id = p.p_id
                                        LEFT JOIN events e ON b.e_id = e.e_id
                                        LEFT JOIN payments py ON b.b_id = py.b_id
                                        WHERE b.u_id = '$u_id' AND b.p_id > 0
                                        ORDER BY b.b_id DESC
                                    ");

                                    if($res->rowCount() > 0){
                                        $i = 1;
                                        while($row = $res->fetch(PDO::FETCH_ASSOC)){
                                    ?>
                                        <tr>
                                            <td class="px-4 fw-bold text-muted"><?php echo $i++; ?></td>
                                            <td class="px-4">
                                                <span class='badge bg-dark mb-1'>Event</span><br>
                                                <span class='fw-bold'><?php echo $row['e_name']; ?></span>
                                            </td>
                                            <td class="px-4">
                                                <span class='badge bg-info mb-1'>Product</span><br>
                                                <span class='fw-bold'><?php echo $row['p_name']; ?></span>
                                            </td>
                                            <td class="px-4">
                                                <div class="fw-bold text-primary">Total: ₹<?php echo number_format($row['total_amount'], 2); ?></div>
                                                <div class="text-success small fw-bold mt-1">Paid Advance: ₹<?php echo number_format($row['py_advance'], 2); ?></div>
                                                <div class="text-muted small"><i class="bi bi-hash"></i> Txn: <?php echo $row['transaction_id']; ?></div>
                                            </td>
                                            <td class="px-4 text-center">
                                                <?php
                                                $statusClass = 'secondary';
                                                $displayStatus = ucfirst($row['b_status']);
                                                
                                                if($row['b_status'] == 'pending') $statusClass = 'warning';
                                                elseif($row['b_status'] == 'Accepted' || $row['b_status'] == 'booked') $statusClass = 'success';
                                                elseif($row['b_status'] == 'completed') $statusClass = 'info';
                                                elseif($row['b_status'] == 'Rejected' || $row['b_status'] == 'cancelled') $statusClass = 'danger';
                                                
                                                if($row['py_status'] == 'paid') {
                                                    $displayStatus = 'Paid';
                                                    $statusClass = 'success';
                                                } elseif($row['py_status'] == 'Advanced') {
                                                    $displayStatus = 'Advanced';
                                                    $statusClass = 'success';
                                                }
                                                ?>
                                                <span class="badge rounded-pill bg-<?php echo $statusClass; ?> px-3 py-2 fw-normal">
                                                    <?php echo $displayStatus; ?>
                                                </span>
                                            </td>
                                        </tr>
                                    <?php 
                                        }
                                    } else {
                                        echo "<tr><td colspan='5' class='text-center py-5 text-muted'>No Product Bookings Found</td></tr>";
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

<?php include 'footer.php';?>
