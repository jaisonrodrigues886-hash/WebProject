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
                    <li>Events</li>
                </ul>
                <h1>Events</h1>
            </div>
        </div>
    </div>
    <!-- Breadcrumb Section End -->

    <!-- Home2 Room And Suites Section Start -->
    <div class="home2-room-and-suites-section room-top-filter mb-130">
        <div class="container">
           
            <div class="tab-content mb-100" id="pills-tabContent">
                <div class="tab-pane fade show active" id="pills-villa-house" role="tabpanel"
                    aria-labelledby="pills-villa-house-tab">
                    <div class="row gy-5 justify-content-center">
                        <?php 
                        $stmt = $admin->ret("SELECT * FROM events WHERE e_status='Active'");
                        while($row = $stmt->fetch(PDO::FETCH_ASSOC)){
                        ?>
                        <div class="col-lg-4 col-md-6 wow animate fadeInDown" data-wow-delay="200ms"
                            data-wow-duration="1500ms">
                            <div class="room-suite-card" style="box-shadow: 0 15px 35px rgba(0,0,0,0.12); border-radius: 20px; overflow: hidden; background: #fff; margin-bottom: 30px; transition: transform 0.3s ease;">
                                <div class="room-and-suites-card-img" style="padding: 15px; background: #f9f9f9;">
                                    <a class="img-area" href="event-detail.php?id=<?php echo $row['e_id']; ?>" style="border-radius: 15px; overflow: hidden; display: block; border: 1px solid #eee;">
                                        <img src="admin/controller/uploads/<?php echo $row['e_pic']; ?>" alt="<?php echo $row['e_name']; ?>" style="height: 250px; object-fit: cover; width: 100%;">
                                    </a>
                                </div>
                                <div class="room-and-suites-content two" style="padding: 25px;">
                                    <div class="price-tag mb-3" style="background: linear-gradient(45deg, #ff0050, #ff5e62); display: inline-block; padding: 6px 20px; border-radius: 50px; box-shadow: 0 4px 15px rgba(255, 0, 80, 0.3);">
                                        <h4 style="color: #fff; margin: 0; font-size: 1.1rem; font-weight: 700;">₹<?php echo $row['e_price']; ?></h4>
                                    </div>
                                    <h2 style="font-size: 1.6rem; font-weight: 800; margin-bottom: 12px;"><a href="event-detail.php?id=<?php echo $row['e_id']; ?>" style="color: #222;"><?php echo $row['e_name']; ?></a></h2>
                                    <p class="mb-4" style="color: #666; font-size: 15px; line-height: 1.6;">
                                        <i class="bi bi-music-note-beamed" style="color: #ff0050; margin-right: 8px;"></i>
                                        <?php 
                                        $words = explode(' ', $row['e_caption']);
                                        echo implode(' ', array_slice($words, 0, 10)) . (count($words) > 10 ? '...' : ''); 
                                        ?>
                                    </p>
                                    <div class="guests-and-hotel-room d-flex justify-content-between align-items-center" style="border-top: 1px solid #eee; padding-top: 20px;">
                                        <span style="font-weight: 600; color: #2ecc71; font-size: 14px;">
                                            <i class="bi bi-patch-check-fill" style="margin-right: 5px;"></i>
                                            Verified DJ
                                        </span>
                                        <a href="event-detail.php?id=<?php echo $row['e_id']; ?>" class="primary-btn1 btn-hover" style="padding: 12px 25px; font-size: 14px; border-radius: 10px;">
                                            View Details
                                            <span></span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php } ?>
                       
                    </div>
                </div>
               
            </div>
          
        </div>
    </div>
    <!-- Home2 Room Suites Section End -->

  <?php include 'footer.php';?>
