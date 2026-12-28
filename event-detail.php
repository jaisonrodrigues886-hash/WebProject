<?php 

include 'navbar.php'; 



if(!isset($_GET['id'])){
    header("Location: events.php");
    exit();
}

$e_id = $_GET['id'];
$stmt = $admin->ret("SELECT * FROM events WHERE e_id = '$e_id'");
$event = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$event){
    header("Location: events.php");
    exit();
}
?>
<br><br><br><br>

    <!-- Room Details Banner Start -->
    <div class="room-details-banner two mb-80">
        <div class="banner-slider-wrapper">
            <div class="swiper room-details-banner-slider">
                <div class="swiper-wrapper">
                    <div class="swiper-slide">
                        <div class="single-slide">
                            <img src="admin/controller/uploads/<?php echo $event['e_pic']; ?>" alt="<?php echo $event['e_name']; ?>" style="width: 100%; height: 600px; object-fit: cover;">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Room Details Banner End -->

    <!-- Room Details Area Start -->
    <div class="room-details-area mb-130">
        <div class="container">
            <div class="row gy-5">
                <div class="col-lg-8">
                    <div class="price-and-title-area">
                        <span class="price">Price: ₹<?php echo $event['e_price']; ?></span>
                        <div class="section-title">
                            <h2><?php echo $event['e_name']; ?></h2>
                        </div>
                        <div class="guests-and-hotel-room">
                            <span>
                                <i class="bi bi-calendar-check"></i>
                                Available for Booking
                            </span>
                            <span class="two">
                                <i class="bi bi-music-note-beamed"></i>
                                Professional DJ Event
                            </span>
                        </div>
                    </div>
                    <div class="description mb-35">
                        <h4 class="title">Description</h4>
                        <p><?php echo $event['e_caption']; ?></p>
                    </div>
                    <div class="feature-wrap mb-45">
                        <h4 class="title">Event Details</h4>
                        <ul>
                            <li>
                                <i class="bi bi-check-circle-fill" style="color: #ff0050; margin-right: 10px;"></i>
                                <span>High Quality Sound System</span>
                            </li>
                            <li>
                                <i class="bi bi-check-circle-fill" style="color: #ff0050; margin-right: 10px;"></i>
                                <span>Professional Lighting</span>
                            </li>
                            <li>
                                <i class="bi bi-check-circle-fill" style="color: #ff0050; margin-right: 10px;"></i>
                                <span>Interactive DJ Experience</span>
                            </li>
                            <li>
                                <i class="bi bi-check-circle-fill" style="color: #ff0050; margin-right: 10px;"></i>
                                <span>Customizable Playlist</span>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-4 mb-4">
                    <div class="booking-form-wrap d-flex flex-column" style="background: #fff; padding: 40px 30px; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.08); height: 100%;">
                        <h4 class="title mb-4" style="font-weight: 800; color: #222; border-bottom: 2px solid #eee; padding-bottom: 15px;">Book This Event</h4>
                        
                        <?php if(isset($_SESSION['u_id'])): ?>
                        <form action="controller/booking.php" method="POST" class="d-flex flex-column flex-grow-1">
                            <input type="hidden" name="e_id" value="<?php echo $event['e_id']; ?>">
                            <input type="hidden" name="total_amount" value="<?php echo $event['e_price']; ?>">
                            
                            <div class="form-inner mb-4">
                                <label style="font-weight: 600; color: #555; margin-bottom: 10px; display: block; font-size: 15px;">Select Date</label>
                                <input type="date" name="event_date" class="form-control" style="border: 1px solid #ddd; padding: 14px 15px; border-radius: 10px; width: 100%; box-shadow: inset 0 1px 3px rgba(0,0,0,0.02); background: #fafafa;" min="<?php echo date('Y-m-d'); ?>" required>
                            </div>

                            <div class="form-inner mb-5">
                                <label style="font-weight: 600; color: #555; margin-bottom: 10px; display: block; font-size: 15px;">Select Time Slot</label>
                                <select name="event_time" class="form-select form-control" style="border: 1px solid #ddd; padding: 14px 15px; border-radius: 10px; width: 100%; box-shadow: inset 0 1px 3px rgba(0,0,0,0.02); background: #fafafa; cursor: pointer;" required>
                                    <option value="" disabled selected>Choose a slot...</option>
                                    <option value="Day">Day</option>
                                    <option value="Night">Night</option>
                                </select>
                            </div>

                            <button type="submit" name="book_event" class="primary-btn1 btn-hover w-100 mt-auto" style="padding: 16px; font-size: 16px; font-weight: 700; border-radius: 10px; border: none; outline: none; box-shadow: 0 4px 15px rgba(255,0,80,0.2);">
                                <i class="bi bi-calendar-check me-2"></i>Confirm Booking
                                <span></span>
                            </button>
                        </form>
                        <?php else: ?>
                            <div class="alert alert-warning text-center" style="border-radius: 8px;">
                                <i class="bi bi-exclamation-triangle-fill mb-2" style="font-size: 24px;"></i><br>
                                <strong>Login Required!</strong><br>
                                You need to be logged in to book this event.
                            </div>
                            <a href="login.php" class="primary-btn1 btn-hover w-100 text-center mt-3" style="padding: 12px; border-radius: 8px;">
                                Login Now
                                <span></span>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

<?php include 'footer.php'; ?>