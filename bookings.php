<?php 
include 'navbar.php';

if (!isset($_SESSION['u_id'])) {
    echo "<script>window.location='login.php'</script>";
    exit();
}

$u_id = $_SESSION['u_id'];

// Set correct timezone for timing logic
date_default_timezone_set('Asia/Kolkata');

// Get user details for the modal
$stmt_user = $admin->ret("SELECT * FROM user WHERE u_id='$u_id'");
$user = $stmt_user->fetch(PDO::FETCH_ASSOC);

?>
<style>
/* Star Rating CSS */
.rating-css {
    display: flex;
    flex-direction: row-reverse;
    justify-content: center;
}
.rating-css input {
    display: none;
}
.rating-css label {
    font-size: 40px;
    color: #b4afaf;
    cursor: pointer;
    transition: 0.2s ease;
    padding: 0 5px;
}
.rating-css input:checked ~ label {
    color: #8B4513; /* Brown */
}
.rating-css label:hover,
.rating-css label:hover ~ label {
    color: #A0522D; /* Lighter Brown */
}
</style>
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
                    <li>Bookings</li>
                </ul>
                <h1>My Bookings</h1>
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
                                        <th class="py-3 px-4">Event / Product</th>
                                        <th class="py-3 px-4">Date & Slot</th>
                                        <th class="py-3 px-4">Amount Details</th>
                                        <th class="py-3 px-4">Status</th>
                                        <th class="py-3 px-4 text-center">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    $res = $admin->ret("
                                        SELECT b.*, p.p_name, e.e_name, py.py_status, py.advance_amount as py_advance, py.transaction_id,
                                               (SELECT COUNT(*) FROM feedback f WHERE f.b_id = b.b_id) as feedback_given
                                        FROM bookings b
                                        LEFT JOIN products p ON b.p_id = p.p_id
                                        LEFT JOIN events e ON b.e_id = e.e_id
                                        LEFT JOIN payments py ON b.b_id = py.b_id
                                        WHERE b.u_id = '$u_id' AND b.p_id = 0
                                        ORDER BY b.b_id DESC
                                    ");

                                    if($res->rowCount() > 0){
                                        $i = 1;
                                        while($row = $res->fetch(PDO::FETCH_ASSOC)){
                                            $advance = $row['total_amount'] * 0.4; // 40% advance
                                            
                                            // Check how many products are booked for this event
                                            $prod_count_res = $admin->ret("SELECT COUNT(*) as pc FROM bookings WHERE e_id='".$row['e_id']."' AND u_id='$u_id' AND p_id > 0 AND b_status != 'cancelled'");
                                            $prod_count = $prod_count_res->fetch(PDO::FETCH_ASSOC)['pc'];

                                            // Feedback Time Logic
                                            $current_timestamp = time();
                                            $can_give_feedback = false;
                                            
                                            // Check feedback availability
                                            $event_date_str = $row['event_date'];
                                            if($row['event_time'] == 'Day') {
                                                $end_time_str = $event_date_str . ' 15:00:00'; // 10 AM (Temporary for testing)
                                            } else {
                                                $end_time_str = $event_date_str . ' 22:00:00'; // 10 PM
                                            }
                                            $end_timestamp = strtotime($end_time_str);
                                            
                                            if($current_timestamp >= $end_timestamp) {
                                                $can_give_feedback = true;
                                            }
                                    ?>
                                        <tr>
                                            <td class="px-4 fw-bold text-muted"><?php echo $i++; ?></td>
                                            <td class="px-4">
                                                <?php 
                                                if($row['p_id'] == 0 && $row['e_id'] > 0){
                                                    echo "<span class='badge bg-dark mb-1'>Event DJ</span><br><span class='fw-bold'>" . $row['e_name'] . "</span>";
                                                } else {
                                                    echo "<span class='badge bg-info mb-1'>Product</span><br><span class='fw-bold'>" . $row['p_name'] . "</span>";
                                                }
                                                ?>
                                            </td>
                                            <td class="px-4">
                                                <div class="fw-500"><?php echo date('d M, Y', strtotime($row['event_date'])); ?></div>
                                                <small class="text-muted"><i class="bi bi-clock me-1"></i> 
                                                    <?php 
                                                    if($row['event_time'] == 'Day') echo "10:00 AM - 03:00 PM";
                                                    else echo "05:00 PM - 10:00 PM";
                                                    ?>
                                                </small>
                                            </td>
                                            <td class="px-4">
                                                <div class="fw-bold text-primary">Total: ₹<?php echo number_format($row['total_amount'], 2); ?></div>
                                                <?php if(!empty($row['transaction_id'])): ?>
                                                    <div class="text-success small fw-bold mt-1">Paid Advance: ₹<?php echo number_format($row['py_advance'], 2); ?></div>
                                                    <div class="text-muted small"><i class="bi bi-hash"></i> Txn: <?php echo $row['transaction_id']; ?></div>
                                                <?php endif; ?>
                                            </td>
                                            <td class="px-4">
                                                <?php
                                                $statusClass = 'secondary';
                                                $displayStatus = ucfirst($row['b_status']);
                                                
                                                if($row['b_status'] == 'pending') $statusClass = 'warning';
                                                elseif($row['b_status'] == 'Accepted' || $row['b_status'] == 'booked') $statusClass = 'success';
                                                elseif($row['b_status'] == 'completed') $statusClass = 'info';
                                                elseif($row['b_status'] == 'Rejected' || $row['b_status'] == 'cancelled') $statusClass = 'danger';
                                                
                                                if($row['py_status'] == 'Advanced') {
                                                    $displayStatus = 'Advanced';
                                                    $statusClass = 'success';
                                                }
                                                ?>
                                                <span class="badge rounded-pill bg-<?php echo $statusClass; ?> px-3 py-2 fw-normal">
                                                    <?php echo $displayStatus; ?>
                                                </span>
                                            </td>
                                            <td class="px-4 text-center">
                                                <div class="d-flex flex-row justify-content-center align-items-center gap-2">
                                                    <?php if($row['b_status'] == 'Accepted' && $row['py_status'] != 'Advanced'): ?>
                                                        <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-4 pay-btn" 
                                                                data-bs-toggle="modal" 
                                                                data-bs-target="#paymentModal"
                                                                data-bid="<?php echo $row['b_id']; ?>"
                                                                data-total="<?php echo number_format($row['total_amount'], 2); ?>"
                                                                data-advance="<?php echo number_format($advance, 2); ?>">
                                                            <i class="bi bi-credit-card me-1"></i> Pay
                                                        </button>
                                                    <?php endif; ?>

                                                    <!-- Cancel Button -->
                                                    <?php if($row['py_status'] != 'Advanced' && !in_array($row['b_status'], ['cancelled', 'Rejected', 'completed', 'booked'])): ?>
                                                        <a href="controller/cancel-booking.php?id=<?php echo $row['b_id']; ?>" 
                                                           class="btn btn-sm btn-outline-danger rounded-pill px-4"
                                                           onclick="return confirm('Are you sure you want to cancel this booking?');">
                                                           <i class="bi bi-x-circle me-1"></i> Cancel
                                                        </a>
                                                    <?php endif; ?>

                                                    <!-- Book Products Button -->
                                                    <?php if($row['b_status'] == 'booked' && $row['e_id'] > 0 && $prod_count < 3): ?>
                                                        <a href="products.php?b_id=<?php echo $row['b_id']; ?>" class="btn btn-sm btn-info text-white rounded-pill px-3 fw-bold" style="background: linear-gradient(45deg, #17a2b8, #0dcaf0); border: none;">
                                                            <i class="bi bi-box-seam me-1"></i> Book Products
                                                        </a>
                                                    <?php endif; ?>
                                                    
                                                    <!-- Feedback Button -->
                                                    <?php if(($row['b_status'] == 'booked' || $row['b_status'] == 'completed' || $row['py_status'] == 'Advanced') && $can_give_feedback): ?>
                                                        <?php if($row['feedback_given'] > 0): ?>
                                                            <button class="btn btn-sm btn-secondary rounded-pill px-3" disabled>
                                                                <i class="bi bi-star-fill me-1 text-warning"></i> Feedback Given
                                                            </button>
                                                        <?php else: ?>
                                                            <button type="button" class="btn btn-sm btn-warning rounded-pill px-3 feedback-btn text-dark fw-bold"
                                                                    data-bs-toggle="modal" 
                                                                    data-bs-target="#feedbackModal"
                                                                    data-bid="<?php echo $row['b_id']; ?>">
                                                                <i class="bi bi-star me-1"></i> Give Feedback
                                                            </button>
                                                        <?php endif; ?>
                                                    <?php endif; ?>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php 
                                        }
                                    } else {
                                        echo "<tr><td colspan='6' class='text-center py-5 text-muted'>No Bookings Found</td></tr>";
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

    <!-- Payment Modal -->
    <div class="modal fade" id="paymentModal" tabindex="-1" aria-labelledby="paymentModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-radius: 15px; border: none; overflow: hidden; box-shadow: 0 15px 35px rgba(0,0,0,0.2);">
                <div class="modal-header" style="background: linear-gradient(45deg, #ff0050, #ff5e62); color: #fff; border-bottom: none; padding: 20px;">
                    <h5 class="modal-title fw-bold" id="paymentModalLabel"><i class="bi bi-shield-check me-2"></i>Complete Your Payment</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    
                    <!-- QR Code Section -->
                    <div class="text-center mb-4">
                        <p class="text-muted mb-3 small fw-bold text-uppercase">Scan QR Code to Pay</p>
                        <div class="d-inline-block border p-2 rounded bg-light shadow-sm">
                            <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=upi://pay?pa=bookmydj@upi%26pn=BookMyDJ" alt="Scan to Pay QR Code" class="img-fluid rounded" style="width: 140px; height: 140px; object-fit: cover;">
                        </div>
                        
                        <div class="mt-3 bg-light rounded p-2 border">
                            <h5 class="text-muted mb-1" style="font-size: 15px;">Total Amount: <span class="fw-bold text-dark" id="displayTotalAmount">₹0.00</span></h5>
                            <h3 style="color: #ff0050; font-weight: 800; margin: 0;" id="displayAdvanceAmount">₹0.00</h3>
                        </div>
                        <span class="badge bg-secondary mt-2 border">Advance Amount to Pay (40%)</span>
                    </div>

                    <form action="controller/payment_process.php" method="POST">
                        <input type="hidden" name="b_id" id="modal_b_id" value="">
                        
                        <!-- User Details -->
                        <div class="mb-4">
                            <label class="form-label text-muted small fw-bold text-uppercase"><i class="bi bi-person-lines-fill me-1"></i> User Details</label>
                            <div class="p-3 bg-light rounded border" style="font-size: 14px;">
                                <div class="mb-1"><strong>Name:</strong> <?php echo $user['u_name']; ?></div>
                                <div class="mb-1"><strong>Email:</strong> <?php echo $user['u_email']; ?></div>
                                <div><strong>Phone:</strong> +91 <?php echo $user['u_phone']; ?></div>
                            </div>
                        </div>

                        <!-- Transaction Input -->
                        <div class="mb-4">
                            <label class="form-label fw-bold">Transaction ID <span class="text-danger">*</span></label>
                            <input type="text" name="transaction_id" class="form-control form-control-lg bg-light" 
                                   style="font-size: 16px; letter-spacing: 2px; border: 1px solid #ddd; border-radius: 10px;"
                                   placeholder="e.g. 12345678901234" 
                                   pattern="[0-9]{14}" 
                                   minlength="14" maxlength="14" 
                                   title="Enter exactly 14 digits" 
                                   oninput="this.value=this.value.replace(/[^0-9]/g,'')" 
                                   required>
                            <div class="form-text small text-muted"><i class="bi bi-info-circle me-1"></i>Please enter the 14-digit transaction ID provided by your UPI/Bank app.</div>
                        </div>

                        <button type="submit" class="primary-btn1 btn-hover w-100 py-3 mt-2" style="border:none; border-radius: 10px; font-weight: 700; font-size: 16px;">
                            Confirm Payment
                            <span></span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Feedback Modal -->
    <div class="modal fade" id="feedbackModal" tabindex="-1" aria-labelledby="feedbackModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-radius: 15px; border: none; overflow: hidden; box-shadow: 0 15px 35px rgba(0,0,0,0.2);">
                <div class="modal-header" style="background-color: #8B4513; border-bottom: none; padding: 20px;">
                    <h5 class="modal-title fw-bold text-white" id="feedbackModalLabel"><i class="bi bi-star-fill me-2 text-warning"></i>Rate Your Experience</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <form action="controller/submit-feedback.php" method="POST">
                        <input type="hidden" name="b_id" id="feedback_b_id" value="">
                        
                        <div class="text-center mb-4">
                            <h6 class="text-muted fw-bold">How was the DJ performance?</h6>
                            
                            <!-- Star Rating -->
                            <div class="rating-css mt-3">
                                <input type="radio" name="rating" id="rating5" value="5" required>
                                <label for="rating5" class="bi bi-star-fill"></label>
                                
                                <input type="radio" name="rating" id="rating4" value="4">
                                <label for="rating4" class="bi bi-star-fill"></label>
                                
                                <input type="radio" name="rating" id="rating3" value="3">
                                <label for="rating3" class="bi bi-star-fill"></label>
                                
                                <input type="radio" name="rating" id="rating2" value="2">
                                <label for="rating2" class="bi bi-star-fill"></label>
                                
                                <input type="radio" name="rating" id="rating1" value="1">
                                <label for="rating1" class="bi bi-star-fill"></label>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold">Leave a comment (Optional)</label>
                            <textarea name="feedback" class="form-control bg-light" rows="4" placeholder="Tell us what you loved..." style="border-radius: 10px; border: 1px solid #ddd;"></textarea>
                        </div>

                        <button type="submit" name="submit_feedback" class="btn w-100 py-3 mt-2 fw-bold text-white" style="background-color: #8B4513; border-radius: 10px; font-size: 16px;">
                            Submit Feedback
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Script to pass data to modals -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var payButtons = document.querySelectorAll('.pay-btn');
            payButtons.forEach(function(btn) {
                btn.addEventListener('click', function() {
                    var bid = this.getAttribute('data-bid');
                    var total = this.getAttribute('data-total');
                    var advance = this.getAttribute('data-advance');
                    
                    document.getElementById('modal_b_id').value = bid;
                    document.getElementById('displayTotalAmount').innerText = '₹' + total;
                    document.getElementById('displayAdvanceAmount').innerText = '₹' + advance;
                });
            });
            
            var feedbackButtons = document.querySelectorAll('.feedback-btn');
            feedbackButtons.forEach(function(btn) {
                btn.addEventListener('click', function() {
                    var bid = this.getAttribute('data-bid');
                    document.getElementById('feedback_b_id').value = bid;
                });
            });
        });
    </script>

<?php include 'footer.php';?>
