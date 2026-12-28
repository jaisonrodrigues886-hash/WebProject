<?php include 'navbar.php';?>
<br><br><br>
    <!-- Breadcrumb Section Start -->
    <div class="breadcrumb-section mb-130">
        <div class="container">
            <div class="breadcrumb-content">
                <ul class="breadcrumb-list">
                    <li>
                        <a href="index.php">Home</a>
                        <svg width="6" height="6" viewBox="0 0 6 6" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M1.81067 0.637445C2.0736 -0.213409 3.27796 -0.213409 3.54089 0.637445C3.65813 1.01685 4.01252 1.27558 4.40963 1.27558C5.29981 1.27558 5.6969 2.40535 4.98951 2.94575L4.91589 3.00199C4.60271 3.24123 4.47194 3.65038 4.58829 4.02691L4.62643 4.15031C4.88488 4.98667 3.91722 5.66165 3.22159 5.13024C2.89935 4.88407 2.45221 4.88407 2.12997 5.13024C1.43435 5.66165 0.466687 4.98667 0.725136 4.15031L0.763269 4.02691C0.879624 3.65038 0.74885 3.24123 0.435675 3.00199L0.362053 2.94575C-0.345333 2.40535 0.0517563 1.27558 0.941936 1.27558C1.33904 1.27558 1.69343 1.01685 1.81067 0.637445Z" />
                        </svg>
                    </li>
                    <li>Products</li>
                </ul>
                <h1>Products</h1>
            </div>
        </div>
    </div>
    <!-- Breadcrumb Section End -->

    <!-- Products Listing Section Start -->
    <div class="home2-room-and-suites-section room-top-filter mb-130">
        <div class="container">
           
            <div class="tab-content mb-100" id="pills-tabContent">
                <div class="tab-pane fade show active" id="pills-villa-house" role="tabpanel"
                    aria-labelledby="pills-villa-house-tab">
                    
                    <?php 
                    $b_id = isset($_GET['b_id']) ? (int)$_GET['b_id'] : 0;
                    $parent_e_id = 0;
                    $parent_event_date = '';
                    $parent_event_time = '';
                    $u_id = isset($_SESSION['u_id']) ? $_SESSION['u_id'] : 0;

                    if($b_id > 0) {
                        echo "<div class='alert alert-info text-center fw-bold mb-5' style='border-radius: 15px;'>
                                <i class='bi bi-info-circle me-2'></i> Select products to add to your Booking #$b_id
                              </div>";
                              
                        $parent_booking_res = $admin->ret("SELECT e_id, event_date, event_time FROM bookings WHERE b_id='$b_id'");
                        if($parent_booking_res->rowCount() > 0) {
                            $pb = $parent_booking_res->fetch(PDO::FETCH_ASSOC);
                            $parent_e_id = $pb['e_id'];
                            $parent_event_date = $pb['event_date'];
                            $parent_event_time = $pb['event_time'];
                        }
                    }
                    ?>

                    <div class="row gy-5 justify-content-center">
                        <?php 
                        // Fetch dynamic products from the DB
                        $stmt = $admin->ret("SELECT * FROM products WHERE p_status='available'");
                        
                        if($stmt->rowCount() > 0) {
                            while($row = $stmt->fetch(PDO::FETCH_ASSOC)){
                        ?>
                        <div class="col-lg-4 col-md-6 wow animate fadeInDown" data-wow-delay="200ms"
                            data-wow-duration="1500ms">
                            <div class="room-suite-card" style="box-shadow: 0 15px 35px rgba(0,0,0,0.12); border-radius: 20px; overflow: hidden; background: #fff; margin-bottom: 30px; transition: transform 0.3s ease;">
                                <div class="room-and-suites-card-img" style="padding: 15px; background: #f9f9f9;">
                                    <div class="img-area" style="border-radius: 15px; overflow: hidden; display: block; border: 1px solid #eee;">
                                        <img src="admin/controller/uploads/<?php echo $row['p_pic']; ?>" alt="<?php echo $row['p_name']; ?>" style="height: 350px; object-fit: cover; width: 100%;">
                                    </div>
                                </div>
                                <div class="room-and-suites-content two" style="padding: 25px;">
                                    <div class="price-tag mb-3" style="background: linear-gradient(45deg, #17a2b8, #0dcaf0); display: inline-block; padding: 6px 20px; border-radius: 50px; box-shadow: 0 4px 15px rgba(23, 162, 184, 0.3);">
                                        <h4 style="color: #fff; margin: 0; font-size: 1.1rem; font-weight: 700;">₹<?php echo number_format($row['p_price'], 2); ?></h4>
                                    </div>
                                    <h2 style="font-size: 1.6rem; font-weight: 800; margin-bottom: 12px; color: #222;"><?php echo $row['p_name']; ?></h2>
                                    
                                    <p class="mb-4" style="color: #666; font-size: 15px; line-height: 1.6;">
                                        <i class="bi bi-box-seam" style="color: #17a2b8; margin-right: 8px;"></i>
                                        <?php echo htmlspecialchars($row['p_caption']); ?>
                                    </p>
                                    
                                    <div class="guests-and-hotel-room text-center" style="border-top: 1px solid #eee; padding-top: 20px;">
                                        <?php 
                                        $is_booked = false;
                                        if($b_id > 0 && $parent_e_id > 0 && $u_id > 0) {
                                            $check_prod = $admin->ret("SELECT b_id FROM bookings WHERE p_id='".$row['p_id']."' AND e_id='$parent_e_id' AND event_date='$parent_event_date' AND event_time='$parent_event_time' AND u_id='$u_id' AND b_status != 'cancelled'");
                                            if($check_prod->rowCount() > 0) {
                                                $is_booked = true;
                                            }
                                        }
                                        
                                        if($b_id > 0): 
                                            if($is_booked):
                                        ?>
                                            <button type="button" class="btn w-100 d-block" style="padding: 15px; font-size: 16px; border-radius: 10px; background: #6c757d; border: none; color: white; font-weight: bold; cursor: not-allowed;" disabled>
                                                <i class="bi bi-check-circle me-1"></i> Already Booked
                                            </button>
                                        <?php else: ?>
                                            <button type="button" class="primary-btn1 btn-hover w-100 d-block book-pay-btn" style="padding: 15px; font-size: 16px; border-radius: 10px; background: #17a2b8; border: none; color: white; font-weight: bold;"
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#productPaymentModal"
                                                    data-pid="<?php echo $row['p_id']; ?>"
                                                    data-price="<?php echo $row['p_price']; ?>">
                                                Book and Pay
                                                <span></span>
                                            </button>
                                        <?php 
                                            endif;
                                        else: 
                                        ?>
                                            <span class="text-muted small">Select via bookings to add products</span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php 
                            }
                        } else {
                            echo "<div class='col-12 text-center py-5'><h4 class='text-muted'>No active products available.</h4></div>";
                        }
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Products Section End -->

    <?php 
    // Fetch user details for the modal
    if(isset($_SESSION['u_id'])) {
        $u_id = $_SESSION['u_id'];
        $user_stmt = $admin->ret("SELECT * FROM user WHERE u_id='$u_id'");
        $user = $user_stmt->fetch(PDO::FETCH_ASSOC);
    }
    ?>

    <!-- Product Payment Modal -->
    <div class="modal fade" id="productPaymentModal" tabindex="-1" aria-labelledby="productPaymentModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-radius: 15px; border: none; overflow: hidden; box-shadow: 0 15px 35px rgba(0,0,0,0.2);">
                <div class="modal-header" style="background: linear-gradient(45deg, #17a2b8, #0dcaf0); color: #fff; border-bottom: none; padding: 20px;">
                    <h5 class="modal-title fw-bold" id="productPaymentModalLabel"><i class="bi bi-shield-check me-2"></i>Complete Product Payment</h5>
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
                            <h5 class="text-muted mb-1" style="font-size: 15px;">Total Amount: <span class="fw-bold text-dark" id="displayProdTotalAmount">₹0.00</span></h5>
                            <h3 style="color: #17a2b8; font-weight: 800; margin: 0;" id="displayProdAdvanceAmount">₹0.00</h3>
                        </div>
                        <span class="badge bg-secondary mt-2 border">Advance Amount to Pay (30%)</span>
                    </div>

                    <form action="controller/product_payment_process.php" method="POST">
                        <input type="hidden" name="b_id" value="<?php echo $b_id; ?>">
                        <input type="hidden" name="p_id" id="modal_p_id" value="">
                        <input type="hidden" name="total_amount" id="modal_total" value="">
                        
                        <?php if(isset($user)): ?>
                        <!-- User Details -->
                        <div class="mb-4">
                            <label class="form-label text-muted small fw-bold text-uppercase"><i class="bi bi-person-lines-fill me-1"></i> User Details</label>
                            <div class="p-3 bg-light rounded border" style="font-size: 14px;">
                                <div class="mb-1"><strong>Name:</strong> <?php echo htmlspecialchars($user['u_name']); ?></div>
                                <div class="mb-1"><strong>Email:</strong> <?php echo htmlspecialchars($user['u_email']); ?></div>
                                <div><strong>Phone:</strong> +91 <?php echo htmlspecialchars($user['u_phone']); ?></div>
                            </div>
                        </div>
                        <?php endif; ?>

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

                        <button type="submit" class="primary-btn1 btn-hover w-100 py-3 mt-2" style="border:none; border-radius: 10px; font-weight: 700; font-size: 16px; background: #17a2b8;">
                            Confirm Payment
                            <span></span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const payBtns = document.querySelectorAll('.book-pay-btn');
            
            payBtns.forEach(btn => {
                btn.addEventListener('click', function() {
                    const pid = this.getAttribute('data-pid');
                    const price = parseFloat(this.getAttribute('data-price'));
                    const advance = price * 0.3; // 30% advance
                    
                    document.getElementById('modal_p_id').value = pid;
                    document.getElementById('modal_total').value = price;
                    
                    document.getElementById('displayProdTotalAmount').textContent = '₹' + price.toLocaleString('en-IN', {minimumFractionDigits: 2, maximumFractionDigits: 2});
                    document.getElementById('displayProdAdvanceAmount').textContent = '₹' + advance.toLocaleString('en-IN', {minimumFractionDigits: 2, maximumFractionDigits: 2});
                });
            });
        });
    </script>

<?php include 'footer.php';?>