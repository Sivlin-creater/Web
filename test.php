<?php
// session_start();
include __DIR__ . '/Admin/db_connection.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo isset($pageTitle) ? $pageTitle : 'Food Website'; ?></title>
  <!-- ========ICONS========== -->
  <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.0/css/line.css">

  <!-- ===========BOOTSTRAP================== -->
  <link rel="stylesheet" href="/restaurants/assets/css/bootstrap.min.css">

  <!-- ==================SWIPER SLIDER================== -->
  <link rel="stylesheet" href="/restaurants/assets/css/swiper-bundle.min.css">

  <!-- ==================FANCY BOX======================== -->
  <link rel="stylesheet" href="/restaurants/assets/css/jquery.fancybox.min.css">

  <!-- ==================CUSTOM CSS=================== -->
  <link rel="stylesheet" href="/restaurants/assets/style.css">
</head>

<body class="body-fixed">

    <!-- =============START OF HEADER================== -->
    <header class="site-header">
        <div class="container">
            <div class="row">
                <div class="col-lg-2">
                    <div class="header-logo">
                        <a href="index.php">
                            <img src="logo.png" width="160" height="60" alt="Logo">
                        </a>
                    </div>
                </div>
                <div class="col-lg-10">
                    <div class="main-navigation">
                        <button class="menu-toggle">
                            <span></span>
                            <span></span>
                        </button>
                        <nav class="header-menu">
                            <ul class="menu food-nav-menu">
                                <li><a href="index.php#home" <?php echo (basename($_SERVER['PHP_SELF']) == 'index.php') ? 'class="active-menu"' : ''; ?>>Home</a></li>
                                <li><a href="index.php#about">About</a></li>
                                <li><a href="index.php#menu">Menu</a></li>
                                <li><a href="index.php#gallery">Gallery</a></li>
                                <li><a href="index.php#blog">Blog</a></li>
                                <li><a href="index.php#contact">Contact</a></li>
                                <?php if(isset($_SESSION['userloggedin']) && $_SESSION['userloggedin'] === true): ?>
                                    <li><a href="logout.php">Logout</a></li>
                                <?php endif; ?>
                            </ul>
                        </nav>
                        <div class="header-right">
                            <form action="search.php" class="header-search-form for-des" method="GET">
                                <input type="search" class="form-input" name="query" placeholder="Search Here...." required>
                                <button type="submit">
                                    <i class="uil uil-search"></i>
                                </button>
                            </form>

                            <!-- ================ CART ================== -->
                            <a href="cart.php" class="header-btn header-cart">
                                <i class="uil uil-shopping-bag"></i>
                                <span class="cart-number">
                                    <?php echo isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0; ?>
                                </span>
                            </a>
                            <!-- Profile Button -->
                            <a href="profile.php" class="header-btn header-profile" title="My Profile">
                                <i class="uil uil-user"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>
    <!-- =======================HEADER ENDS===================== -->
  
    <div id="viewport">
        <div id="js-scroll-content"></div>
    <!-- =================== MAIN CONTENT ======================== -->
    <section class="main-banner" id="home">
        <div class="js-parallax-scene">
            <div class="banner-shape-1 w-100" data-depth="0.30">
                <img src="assets/images/berry.png" alt="">
            </div>
            <div class="banner-shape-2 w-100" data-depth="0.25">
                <img src="assets/images/leaf.png" alt="">
            </div>
        </div>
        <div class="sec-wp">
            <div class="container">
                <div class="row">
                    <div class="col-lg-6">
                        <div class="banner-text">
                            <h1 class="h1-title">
                                Welcome to our
                                <span>BeeBites</span>
                                restaurant.
                            </h1>
                            <p>This is Lorem ipsum dolor sit amet, consectetur adipisicing elit. Numquam eius
                                vel tempore consectetur nesciunt? Nam eius tenetur recusandae optio aperiam.</p>
                            <div class="banner-btn mt-4">
                                <a href="#menu" class="sec-btn">Check our Menu</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="banner-img-wp">
                            <div class="banner-img" style="background-image: url(assets/images/main-b.jpg);">
                            </div>
                        </div>
                        <div class="banner-img-text mt-4 m-auto">
                            <h5 class="h5-title">Sushi</h5>
                            <p>this is Lorem ipsum dolor sit amet consectetur adipisicing elit.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="brands-sec">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="brand-title mb-5">
                        <h5 class="h5-title">Trusted by 70+ companies</h5>
                    </div>
                    <div class="brands-row">
                        <div class="brands-box">
                            <img src="assets/images/brands/b1.png" alt="">
                        </div>
                        <div class="brands-box">
                            <img src="assets/images/brands/b2.png" alt="">
                        </div>
                        <div class="brands-box">
                            <img src="assets/images/brands/b3.png" alt="">
                        </div>
                        <div class="brands-box">
                            <img src="assets/images/brands/b4.png" alt="">
                        </div>
                        <div class="brands-box">
                            <img src="assets/images/brands/b5.png" alt="">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="about-sec section" id="about">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="sec-title text-center mb-5">
                        <p class="sec-sub-title mb-3">About Us</p>
                        <h2 class="h2-title">Discover our <span>restaurant story</span></h2>
                        <div class="sec-title-shape mb-4">
                            <img src="assets/images/title-shape.svg" alt="">
                        </div>
                        <p>This is Lorem ipsum dolor sit amet consectetur adipisicing elit. Saepe dolore at
                            aspernatur eveniet temporibus placeat voluptatum quaerat accusamus possimus
                            cupiditate, quidem impedit sed libero id perspiciatis esse earum repellat quam.
                            Dolore modi temporibus quae possimus accusantium, cum corrupti sed deserunt iusto at
                            sapiente nihil sint iste similique soluta dolor! Quod.</p>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-8 m-auto">
                    <div class="about-video">
                        <div class="about-video-img" style="background-image: url(assets/images/about.jpg);">
                        </div>
                        <div class="play-btn-wp">
                            <a href="assets/images/video.mp4" data-fancybox="video" class="play-btn">
                                <i class="uil uil-play"></i>
                            </a>
                            <span>Watch The Recipe</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
<?php
include __DIR__ . '/Admin/db_connection.php';

$menu_items = [];
$categories = [];
$error = null;

if ($conn->connect_error){
    $error = "Database connection failed. Please try again.";
    error_log("DB Connection Error: " . $conn->connect_error);
}

if (!$error) {
    $categoryQuery = "SELECT DISTINCT catName FROM menuitem ORDER BY catName";
    $categoryResult = $conn->query($categoryQuery);

    while ($row = $categoryResult->fetch_assoc()) {
        $categories[] = $row['catName'];
    }

    $stmt = $conn->prepare("SELECT itemId, itemName, catName, price, description, image, status 
                            FROM menuitem 
                            WHERE catName = ? 
                            ORDER BY itemName");

    foreach ($categories as $category) {
        $stmt->bind_param("s", $category);
        $stmt->execute();
        $result = $stmt->get_result();

        while ($row = $result->fetch_assoc()) {
            $menu_items[] = $row;
        }
    }
}
?>

<section style="background-image: url(assets/images/menu-bg.png);" class="our-menu section bg-light repeat-img" id="menu">
    <div class="sec-wp">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="sec-title text-center mb-5">
                        <p class="sec-sub-title mb-3">our menu</p>
                        <h2 class="h2-title">wake up early, <span>eat fresh & healthy</span></h2>
                        <div class="sec-title-shape mb-4">
                            <img src="assets/images/title-shape.svg" alt="">
                        </div>
                    </div>
                </div>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
            <?php else: ?>
                <div class="menu-tab-wp">
                    <div class="row">
                        <div class="col-lg-12 m-auto">
                            <div class="menu-tab text-center">
                                <ul class="filters">
                                    <div class="filter-active"></div>
                                    <li class="filter" data-filter=".all, <?php 
                                        if (!empty($categories)) {
                                            echo implode(', ', array_map(function($cat) { 
                                                return '.' . preg_replace('/[^a-zA-Z0-9]/', '', strtolower($cat)); 
                                            }, $categories));
                                        }
                                    ?>">All</li>

                                    <?php foreach ($categories as $category): ?>
                                        <li class="filter" data-filter=".<?php echo preg_replace('/[^a-zA-Z0-9]/', '', strtolower($category)); ?>">
                                            <?php echo htmlspecialchars($category); ?>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="menu-list-row">
                    <div class="row g-xxl-5 bydefault_show" id="menu-dish">
                        <?php if (empty($menu_items)): ?>
                            <div class="col-12 text-center">
                                <p>No menu items found.</p>
                            </div>
                        <?php else: ?>
                            <?php foreach ($menu_items as $item): ?>
                                <div class="col-lg-4 col-sm-6 dish-box-wp <?php echo preg_replace('/[^a-zA-Z0-9]/', '', strtolower($item['catName'])); ?>" 
                                     data-cat="<?php echo preg_replace('/[^a-zA-Z0-9]/', '', strtolower($item['catName'])); ?>" 
                                     data-id="<?php echo $item['itemId']; ?>">
                                    <div class="dish-box text-center">
                                        <div class="dist-img">
                                            <img src="<?php echo htmlspecialchars($item['image'] ?? 'assets/images/dish/default.png'); ?>" alt="<?php echo htmlspecialchars($item['itemName']); ?>">
                                        </div>
                                        <div class="dish-title">
                                            <h3 class="h3-title"><?php echo htmlspecialchars($item['itemName']); ?></h3>
                                            <p><?php echo htmlspecialchars($item['description']); ?></p>
                                        </div>
                                        <div class="dist-bottom-row">
                                            <ul>
                                                <li><b>R. <?php echo htmlspecialchars($item['price']); ?></b></li>
                                                <li>
                                                    <?php if ($item['status'] === 'Unavailable'): ?>
                                                        <button class="disabled" disabled>
                                                            Unavailable
                                                        </button>
                                                    <?php else: ?>
                                                        <button class="dish-add-btn">
                                                            <i class="uil uil-plus"></i>
                                                        </button>
                                                    <?php endif; ?>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>
<?php
include __DIR__ . '/Admin/db_connection.php';

// Function to get featured menu items for the two-column sections
function getFeaturedMenuItems($conn) {
    $sql = "SELECT itemId, itemName, description, image, price, catName 
            FROM menuitem 
            WHERE status = 'Available' 
            ORDER BY is_popular DESC, updatedDate DESC 
            LIMIT 2";
    $result = $conn->query($sql);
    
    $menuItems = [];
    if ($result && $result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $menuItems[] = $row;
        }
    }
    return $menuItems;
}

// Get featured menu items from database
$featuredItems = getFeaturedMenuItems($conn);
?>

<?php if (!empty($featuredItems)): ?>
    <?php foreach ($featuredItems as $index => $item): ?>
        <section class="two-col-sec section <?php echo $index > 0 ? 'pt-0' : ''; ?>">
            <div class="container">
                <div class="row align-items-center">
                    <?php if ($index % 2 == 0): ?>
                        <!-- Image on left, text on right for even items -->
                        <div class="col-lg-5">
                            <div class="sec-img mt-5">
                                <img src="<?php echo htmlspecialchars($item['image']); ?>" alt="<?php echo htmlspecialchars($item['itemName']); ?>">
                            </div>
                        </div>
                        <div class="col-lg-7">
                            <div class="sec-text">
                                <h2 class="xxl-title"><?php echo htmlspecialchars($item['itemName']); ?></h2>
                                <p><?php echo htmlspecialchars($item['description']); ?></p>
                                <p><strong>Category:</strong> <?php echo htmlspecialchars($item['catName']); ?></p>
                                <p><strong>Price:</strong> R. <?php echo htmlspecialchars($item['price']); ?></p>
                            </div>
                        </div>
                    <?php else: ?>
                        <!-- Text on left, image on right for odd items -->
                        <div class="col-lg-6 order-lg-1 order-2">
                            <div class="sec-text">
                                <h2 class="xxl-title"><?php echo htmlspecialchars($item['itemName']); ?></h2>
                                <p><?php echo htmlspecialchars($item['description']); ?></p>
                                <p><strong>Category:</strong> <?php echo htmlspecialchars($item['catName']); ?></p>
                                <p><strong>Price:</strong> R. <?php echo htmlspecialchars($item['price']); ?></p>
                            </div>
                        </div>
                        <div class="col-lg-6 order-lg-2 order-1">
                            <div class="sec-img">
                                <img src="<?php echo htmlspecialchars($item['image']); ?>" alt="<?php echo htmlspecialchars($item['itemName']); ?>">
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </section>
    <?php endforeach; ?>
<?php else: ?>
    <!-- Fallback content if no menu items found -->
    <section class="two-col-sec section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-5">
                    <div class="sec-img mt-5">
                        <img src="assets/images/pizza.png" alt="Chicken Pepperoni">
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="sec-text">
                        <h2 class="xxl-title">Chicken Pepperoni</h2>
                        <p>This is Lorem ipsum dolor sit amet consectetur adipisicing elit. Amet dolores
                            eligendi earum eveniet soluta officiis asperiores repellat, eum praesentium nihil
                            totam. Non ipsa expedita repellat atque mollitia praesentium assumenda quo
                            distinctio excepturi nobis tenetur, cum ab vitae fugiat hic aspernatur? Quos
                            laboriosam, repudiandae exercitationem atque a excepturi vel. Voluptas, ipsa.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="two-col-sec section pt-0">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 order-lg-1 order-2">
                    <div class="sec-text">
                        <h2 class="xxl-title">Sushi Platter</h2>
                        <p>This is Lorem ipsum dolor sit amet consectetur adipisicing elit. Amet dolores
                            eligendi earum eveniet soluta officiis asperiores repellat, eum praesentium nihil
                            totam. Non ipsa expedita repellat atque mollitia praesentium assumenda quo
                            distinctio excepturi nobis tenetur, cum ab vitae fugiat hic aspernatur? Quos
                            laboriosam, repudiandae exercitationem atque a excepturi vel. Voluptas, ipsa.</p>
                    </div>
                </div>
                <div class="col-lg-6 order-lg-2 order-1">
                    <div class="sec-img">
                        <img src="assets/images/sushi.png" alt="Sushi Platter">
                    </div>
                </div>
            </div>
        </div>
    </section>
<?php endif; ?>
<?php
include __DIR__ . '/Admin/db_connection.php';

// Initialize variables
$error = '';
$success = '';

// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $contact = mysqli_real_escape_string($conn, $_POST['contact']);
    $noOfGuests = intval($_POST['noOfGuests']);
    $reservedDate = mysqli_real_escape_string($conn, $_POST['reservedDate']);
    $reservedTime = mysqli_real_escape_string($conn, $_POST['reservedTime']);
    
    // Validate inputs
    if (empty($email) || empty($name) || empty($contact) || empty($reservedDate) || empty($reservedTime)) {
        $error = "Please fill in all required fields.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } elseif ($noOfGuests < 1 || $noOfGuests > 20) {
        $error = "Number of guests must be between 1 and 20.";
    } else {
        // Check if the user exists in users table
        $user_check_sql = "SELECT email FROM users WHERE email = '$email'";
        $user_result = $conn->query($user_check_sql);
        
        if ($user_result->num_rows == 0) {
            // User doesn't exist, we might want to create them or show error
            $error = "Please register an account before making a reservation.";
        } else {
            // Insert reservation
            $sql = "INSERT INTO reservations (email, name, contact, noOfGuests, reservedDate, reservedTime) 
                    VALUES ('$email', '$name', '$contact', $noOfGuests, '$reservedDate', '$reservedTime')";
            
            if ($conn->query($sql)) {
                $success = "Your table has been booked successfully!";
            } else {
                $error = "Sorry, there was an error processing your reservation. Please try again.";
            }
        }
    }
}

// Get restaurant hours (you could store these in a settings table)
// For now, we'll use static values as in your original code
?>

<section class="book-table section bg-light">
    <div class="book-table-shape">
        <img src="assets/images/table-leaves-shape.png" alt="">
    </div>

    <div class="book-table-shape book-table-shape2">
        <img src="assets/images/table-leaves-shape.png" alt="">
    </div>

    <div class="sec-wp">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="sec-title text-center mb-5">
                        <p class="sec-sub-title mb-3">Book Table</p>
                        <h2 class="h2-title">Opening Table</h2>
                        <div class="sec-title-shape mb-4">
                            <img src="assets/images/title-shape.svg" alt="">
                        </div>
                    </div>
                </div>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
            <?php endif; ?>

            <div class="book-table-info">
                <div class="row align-items-center">
                    <div class="col-lg-4">
                        <div class="table-title text-center">
                            <h3>Tuesday to Sunday</h3>
                            <p>9:00 am - 22:00 pm</p>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="call-now text-center">
                            <i class="uil uil-phone"></i>
                            <a href="tel:+91-8866998866">+855 - 8866998866</a>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="table-title text-center">
                            <h3>Monday</h3>
                            <p>12:00 am to 05:00 pm</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Booking Form - Hidden by default, shown with JavaScript -->
            <div class="row mt-5" id="bookingForm" style="display: none;">
                <div class="col-lg-8 m-auto">
                    <div class="booking-form">
                        <h3 class="text-center mb-4">Make a Reservation</h3>
                        <form method="POST" action="">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <input type="text" class="form-control" name="name" placeholder="Your Name" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <input type="email" class="form-control" name="email" placeholder="Your Email" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <input type="tel" class="form-control" name="contact" placeholder="Phone Number" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <input type="number" class="form-control" name="noOfGuests" placeholder="Number of Guests" min="1" max="20" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <input type="date" class="form-control" name="reservedDate" min="<?php echo date('Y-m-d'); ?>" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <select class="form-control" name="reservedTime" required>
                                        <option value="">Select Time</option>
                                        <?php
                                        // Generate time slots
                                        for ($hour = 9; $hour <= 21; $hour++) {
                                            for ($minute = 0; $minute < 60; $minute += 30) {
                                                $time = sprintf("%02d:%02d", $hour, $minute);
                                                echo "<option value='$time'>$time</option>";
                                            }
                                        }
                                        ?>
                                    </select>
                                </div>
                                <div class="col-12 text-center">
                                    <button type="submit" class="sec-btn">Book Table</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Show Booking Form Button -->
            <div class="row mt-4">
                <div class="col-12 text-center">
                    <button id="showBookingForm" class="sec-btn">Book a Table Now</button>
                </div>
            </div>

            <div class="row" id="gallery">
                <div class="col-lg-10 m-auto">
                    <div class="book-table-img-slider" id="icon">
                        <div class="swiper-wrapper">
                            <?php
                            // Fetch available menu item images from the database
                            $gallery_sql = "SELECT image FROM menuitem WHERE status = 'Available' AND image IS NOT NULL LIMIT 10";
                            $gallery_result = $conn->query($gallery_sql);

                            if ($gallery_result && $gallery_result->num_rows > 0) {
                                while ($row = $gallery_result->fetch_assoc()) {
                                    $img = htmlspecialchars($row['image']);
                                    echo "
                                    <a href='$img' data-fancybox='table-slider'
                                    class='book-table-img back-img swiper-slide'
                                    style='background-image: url($img)'></a>";
                                }
                            } else {
                                echo "<p class='text-center'>No gallery images available.</p>";
                            }
                            ?>
                        </div>

                        <div class="swiper-button-wp">
                            <div class="swiper-button-prev swiper-button">
                                <i class="uil uil-angle-left"></i>
                            </div>
                            <div class="swiper-button-next swiper-button">
                                <i class="uil uil-angle-right"></i>
                            </div>
                        </div>
                        <div class="swiper-pagination"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
// Toggle booking form visibility
document.getElementById('showBookingForm').addEventListener('click', function() {
    var form = document.getElementById('bookingForm');
    var button = document.getElementById('showBookingForm');
    
    if (form.style.display === 'none') {
        form.style.display = 'block';
        button.textContent = 'Hide Booking Form';
    } else {
        form.style.display = 'none';
        button.textContent = 'Book a Table Now';
    }
});
</script>
<?php 
include __DIR__ . '/Admin/db_connection.php';

// Function to get approved reviews with user information
function getApprovedReviews($conn) {
    $sql = "SELECT r.review_id, r.rating, r.review_text, r.review_date, 
                   u.firstName, u.lastName, u.profile_image
            FROM reviews r
            JOIN users u ON r.email = u.email
            WHERE r.status = 'approved'
            ORDER BY r.review_date DESC 
            LIMIT 6";
    $result = $conn->query($sql);
    
    $reviews = [];
    if ($result && $result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $reviews[] = $row;
        }
    }
    return $reviews;
}

// Get reviews from database
$reviews = getApprovedReviews($conn);

// Fallback reviews if no reviews in database
$fallbackReviews = [
    [
        'firstName' => 'Nilay',
        'lastName' => 'Hirpara',
        'profile_image' => 'assets/images/testimonials/t1.jpg',
        'rating' => 4.3,
        'review_text' => '"The butter chicken here is out of this world! Perfectly spiced, tender, and the gravy is so rich. I keep coming back every weekend!"'
    ],
    [
        'firstName' => 'Ravi',
        'lastName' => 'KunSovann',
        'profile_image' => 'assets/images/testimonials/t2.jpg',
        'rating' => 4.0,
        'review_text' => '"The staff made us feel like family. They remembered our favorite dishes and even customized the spice level for us. 10/10 hospitality!"'
    ],
    [
        'firstName' => 'Navnit',
        'lastName' => 'Sreynith',
        'profile_image' => 'assets/images/testimonials/t3.jpg',
        'rating' => 4.5,
        'review_text' => '"Loved the traditional decor with modern comfort. Great for family dinners—kids enjoyed the live chaat counter too!"'
    ],
    [
        'firstName' => 'Somya',
        'lastName' => 'Ravid',
        'profile_image' => 'assets/images/testimonials/t4.jpg',
        'rating' => 5.0,
        'review_text' => '"Huge portions at reasonable prices. The biryani could easily feed two people. Always leave with a happy stomach and wallet!"'
    ],
    [
        'firstName' => 'Sal',
        'lastName' => 'Vichet',
        'profile_image' => 'assets/images/testimonials/t4.jpg',
        'rating' => 5.0,
        'review_text' => '"Their paneer tikka masala is the best I\'ve had outside of Delhi. Smoky, creamy, and packed with flavor. A must-try!"'
    ],
    [
        'firstName' => 'Srey',
        'lastName' => 'Sor',
        'profile_image' => 'assets/images/testimonials/t4.jpg',
        'rating' => 5.0,
        'review_text' => '"Huge portions at reasonable prices. The biryani could easily feed two people. Always leave with a happy stomach and wallet!"'
    ]
];
?>

<section class="testimonials section bg-light">
    <div class="sec-wp">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="sec-title text-center mb-5">
                        <p class="sec-sub-title mb-3">What they say</p>
                        <h2 class="h2-title">What our customers <span>say about us</span></h2>
                        <div class="sec-title-shape mb-4">
                            <img src="assets/images/title-shape.svg" alt="">
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-5">
                    <div class="testimonials-img">
                        <img src="assets/images/testimonial-img.png" alt="">
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="row">
                        <?php 
                        // Use database reviews if available, otherwise use fallback
                        $displayReviews = !empty($reviews) ? $reviews : $fallbackReviews;
                        
                        foreach ($displayReviews as $index => $review): 
                            // Calculate width for star rating (85% for 4.25 stars, etc.)
                            $ratingWidth = ($review['rating'] / 5) * 100;
                            // Use different images for fallback reviews
                            $profileImage = isset($review['profile_image']) ? $review['profile_image'] : 'assets/images/testimonials/t' . (($index % 4) + 1) . '.jpg';
                        ?>
                        <div class="col-sm-6">
                            <div class="testimonials-box">
                                <div class="testimonial-box-top">
                                    <div class="testimonials-box-img back-img"
                                        style="background-image: url(<?php echo htmlspecialchars($profileImage); ?>);">
                                    </div>
                                    <div class="star-rating-wp">
                                        <div class="star-rating">
                                            <span class="star-rating__fill" style="width:<?php echo $ratingWidth; ?>%"></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="testimonials-box-text">
                                    <h3 class="h3-title">
                                        <?php echo htmlspecialchars($review['firstName'] . ' ' . $review['lastName']); ?>
                                    </h3>
                                    <p><?php echo htmlspecialchars($review['review_text']); ?></p>
                                    <?php if (isset($review['review_date'])): ?>
                                        <small class="text-muted">
                                            <?php echo date('M j, Y', strtotime($review['review_date'])); ?>
                                        </small>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<?php
// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database connection and processing at the TOP of the file
include __DIR__ . '/Admin/db_connection.php';

// Initialize variables
$error = null;
$faqs = [];

// Check if the connection was successful
if ($conn->connect_error) {
    $error = "Connection failed: " . $conn->connect_error;
} else {
    // Query to get reviews that we'll use as FAQs
    $sql = "SELECT review_text, response, review_date 
            FROM reviews 
            WHERE response IS NOT NULL AND status = 'approved'
            ORDER BY review_date DESC";
    
    $result = $conn->query($sql);
    
    if ($result && $result->num_rows > 0) {
        $faqs = $result->fetch_all(MYSQLI_ASSOC);
    } else {
        $faqs = [];
    }
    $conn->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restaurant FAQs</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
    :root {
        --primary-color: #ff6b6b;
        --secondary-color: #e6a247;
        --dark-color: #333;
        --light-color: #f8f9fa;
    }
    
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        color: #333;
        background-color: #fbdac7;
    }
    
    .faq-sec {
        padding: 80px 0;
        position: relative;
        background-size: cover;
        background-position: center;
    }
    
    .section-repeat-img {
        background-image: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="100" height="100" viewBox="0 0 100 100"><rect width="100" height="100" fill="%23f8f9fa"/><path d="M0,0 L100,100 M100,0 L0,100" stroke="%23e9ecef" stroke-width="1"/></svg>');
    }
    
    .sec-title {
        position: relative;
        z-index: 1;
    }
    
    .sec-sub-title {
        font-size: 20px;
        color: var(--primary-color);
        font-weight: 600;
    }
    
    .h2-title {
        font-size: 46px;
        font-weight: 700;
        margin-bottom: 20px;
        color: var(--dark-color);
    }
    
    .h2-title span {
        color: var(--primary-color);
    }
    
    .sec-title-shape {
        width: 100px;
        margin: 0 auto;
    }
    
    .faq-row {
        max-width: 1200px;
        margin: 0 auto;
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(500px, 1fr));
        gap: 20px;
    }
    
    /* WIDE BUT SHORT FAQ BOX STYLES */
    .faq-box {
        background: white;
        border-radius: 12px;
        padding: 20px 25px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.07);
        transition: all 0.3s ease;
        position: relative;
        border: 1px solid #eaeaea;
        height: auto;
        min-height: 180px;
        display: flex;
        flex-direction: column;
    }

    .faq-box:hover {
        transform: translateY(-3px);
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
    }
    
    .h4-title {
        font-size: 1.2rem;
        font-weight: 600;
        margin-bottom: 12px;
        color: #2d3748;
        line-height: 1.4;
        display: flex;
        align-items: flex-start;
    }
    
    .h4-title i {
        color: var(--primary-color);
        margin-right: 12px;
        font-size: 1.3rem;
        flex-shrink: 0;
        margin-top: 2px;
    }
    
    .faq-content {
        color: #4a5568;
        font-size: 1rem;
        line-height: 1.5;
        flex-grow: 1;
    }
    
    .faq-content p {
        margin-bottom: 12px;
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    
    .review-date {
        font-size: 0.85rem;
        color: #718096;
        margin-top: 15px;
        display: flex;
        align-items: center;
        padding-top: 12px;
        border-top: 1px solid #f0f0f0;
    }
    
    .review-date i {
        margin-right: 6px;
        color: var(--primary-color);
    }

    /* Read more functionality */
    .read-more {
        color: var(--primary-color);
        font-size: 0.9rem;
        font-weight: 500;
        cursor: pointer;
        display: inline-block;
        margin-top: 8px;
    }
    
    .read-more:hover {
        text-decoration: underline;
    }
    
    .faq-box.expanded {
        min-height: auto;
    }
    
    .faq-box.expanded .faq-content p {
        -webkit-line-clamp: unset;
    }
    /* END WIDE BUT SHORT FAQ BOX STYLES */
    
    .no-faqs-message {
        padding: 50px;
        text-align: center;
        background: white;
        border-radius: 12px;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
        max-width: 800px;
        margin: 0 auto;
        border: 1px solid #eaeaea;
        grid-column: 1 / -1;
    }
    
    .no-faqs-message p {
        font-size: 1.2rem;
        margin-bottom: 25px;
    }
    
    .secondary-btn {
        background-color: var(--primary-color);
        color: white;
        padding: 14px 35px;
        border-radius: 30px;
        text-decoration: none;
        display: inline-block;
        margin-top: 20px;
        font-weight: 600;
        transition: all 0.3s ease;
        border: 2px solid var(--primary-color);
        font-size: 1.1rem;
    }
    
    .secondary-btn:hover {
        background-color: transparent;
        color: var(--primary-color);
    }
    
    .connection-test {
        background-color: #fbdac7;
        border-radius: 12px;
        padding: 25px;
        margin-top: 30px;
        max-width: 1000px;
        margin-left: auto;
        margin-right: auto;
        border: 1px solid #e9ecef;
        grid-column: 1 / -1;
    }

    .connection-test h4 {
        font-size: 1.3rem;
        margin-bottom: 15px;
    }

    .connection-test p {
        font-size: 1.1rem;
    }

    /* Animation */
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(15px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    .faq-box {
        animation: fadeIn 0.4s ease forwards;
    }
    
    @media (max-width: 1100px) {
        .faq-row {
            grid-template-columns: repeat(auto-fit, minmax(450px, 1fr));
            max-width: 950px;
        }
    }
    
    @media (max-width: 768px) {
        .faq-row {
            grid-template-columns: 1fr;
            max-width: 100%;
            padding: 0 15px;
            gap: 15px;
        }
        
        .faq-box {
            padding: 18px;
            min-height: 160px;
        }
        
        .h4-title {
            font-size: 1.1rem;
        }
        
        .faq-content {
            font-size: 0.95rem;
        }
        
        .review-date {
            font-size: 0.8rem;
        }
        
        .h2-title {
            font-size: 36px;
        }
        
        .sec-sub-title {
            font-size: 18px;
        }
    }

    @media (max-width: 500px) {
        .faq-box {
            min-height: 180px;
        }
    }
</style>

</head>
<body>
    <section class="faq-sec section-repeat-img">
        <div class="sec-wp">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="sec-title text-center mb-5">
                            <p class="sec-sub-title mb-3">FAQs</p>
                            <h2 class="h2-title">Frequently <span>asked questions</span></h2>
                            <div class="sec-title-shape mb-4">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 10" width="100" height="10">
                                    <path d="M0,5 C30,5 30,0 50,0 C70,0 70,5 100,5" stroke="#ff6b6b" stroke-width="2" fill="none"/>
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="faq-row">
                    <?php if (isset($error)): ?>
                        <div class="col-12 text-center text-danger">
                            <p>We're experiencing technical difficulties. Please check back later.</p>
                            <div class="mt-4 p-3 bg-light rounded">
                                <p class="mb-1">Error details: <?php echo htmlspecialchars($error); ?></p>
                                <p class="mb-1">Troubleshooting tips:</p>
                                <ul class="text-start">
                                    <li>Check if your database server is running</li>
                                    <li>Verify your db_connection.php file has correct credentials</li>
                                    <li>Ensure the reviews table exists in your database</li>
                                    <li>Check the file path to your db_connection.php</li>
                                </ul>
                            </div>
                            
                            <div class="connection-test mt-4">
                                <h4>Test Database Connection</h4>
                                <p>Try this simple connection test with your actual credentials:</p>
                                <div class="bg-dark text-light p-3 rounded">
                                    <code>
                                        $servername = "localhost";<br>
                                        $username = "linproject";<br>
                                        $password = "linproject";<br>
                                        $dbname = "restaurant_db";<br>
                                        $port = 3304;<br><br>
                                        // Create connection<br>
                                        $conn = new mysqli($servername, $username, $password, $dbname, $port);<br><br>
                                        // Check connection<br>
                                        if ($conn->connect_error) {<br>
                                        &nbsp;&nbsp;die("Connection failed: " . $conn->connect_error);<br>
                                        }<br>
                                        echo "Connected successfully";
                                    </code>
                                </div>
                            </div>
                        </div>
                    <?php elseif (!empty($faqs)): ?>
                        <?php foreach ($faqs as $faq): ?>
                            <!-- BEAUTIFUL FAQ BOX -->
                            <div class="faq-box">
                                <h4 class="h4-title">
                                    <i class="fas fa-question-circle"></i>
                                    <?= htmlspecialchars($faq['review_text']) ?>
                                </h4>
                                <div class="faq-content">
                                    <p>
                                        <?= nl2br(htmlspecialchars($faq['response'])) ?>
                                    </p>
                                    <div class="review-date">
                                        <i class="far fa-calendar-alt"></i>
                                        Posted on: <?= date('F j, Y', strtotime($faq['review_date'])) ?>
                                    </div>
                                </div>
                            </div>
                            <!-- END BEAUTIFUL FAQ BOX -->
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="col-12 text-center">
                            <div class="no-faqs-message">
                                <p>No FAQs available yet. Check back later for common questions and answers.</p>
                                <a href="/contact" class="btn secondary-btn">Ask a Question</a>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Add read more functionality
        const faqBoxes = document.querySelectorAll('.faq-box');
        
        faqBoxes.forEach(box => {
            const content = box.querySelector('.faq-content p');
            if (content.scrollHeight > content.offsetHeight) {
                const readMore = document.createElement('span');
                readMore.className = 'read-more';
                readMore.textContent = 'Read more';
                readMore.addEventListener('click', function() {
                    box.classList.toggle('expanded');
                    readMore.textContent = box.classList.contains('expanded') ? 'Read less' : 'Read more';
                });
                box.querySelector('.faq-content').appendChild(readMore);
            }
        });
    });
    </script>
</body>
</html>
<div class="bg-pattern bg-light repeat-img"
    style="background-image: url(assets/images/blog-pattern-bg.png);">
    <section class="blog-sec section" id="blog">
        <div class="sec-wp">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="sec-title text-center mb-5">
                            <p class="sec-sub-title mb-3">Our blog</p>
                            <h2 class="h2-title">Latest Publications</span></h2>
                            <div class="sec-title-shape mb-4">
                                <img src="assets/images/title-shape.svg" alt="">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-4">
                        <div class="blog-box">
                            <div class="blog-img back-img"
                                style="background-image: url(assets/images/blog/blog1.jpg);"></div>
                            <div class="blog-text">
                                <p class="blog-date">September.15.2021</p>
                                <a href="#" class="h4-title">Energy Drink which you can make at home.</a>
                                <p>Lorem ipsum dolor sit amet consectetur, adipisicing elit. Pariatur ipsa
                                    explicabo atque reprehenderit beatae! Accusantium soluta consequuntur
                                    blanditiis amet ad.</p>
                                <a href="#" class="sec-btn">Read More</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="blog-box">
                            <div class="blog-img back-img"
                                style="background-image: url(assets/images/blog/blog2.jpg);"></div>
                            <div class="blog-text">
                                <p class="blog-date">October.15.2021</p>
                                <a href="#" class="h4-title">Fresh Veggie and rice combo for dinner.</a>
                                <p>Lorem ipsum dolor sit amet consectetur, adipisicing elit. Pariatur ipsa
                                    explicabo atque reprehenderit beatae! Accusantium soluta consequuntur
                                    blanditiis amet ad.</p>
                                <a href="#" class="sec-btn">Read More</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="blog-box">
                            <div class="blog-img back-img"
                                style="background-image: url(assets/images/blog/blog3.jpg);"></div>
                            <div class="blog-text">
                                <p class="blog-date">November.15.2021</p>
                                <a href="#" class="h4-title">Chicken burger with double nuggets</a>
                                <p>Lorem ipsum dolor sit amet consectetur, adipisicing elit. Pariatur ipsa
                                    explicabo atque reprehenderit beatae! Accusantium soluta consequuntur
                                    blanditiis amet ad.</p>
                                <a href="#" class="sec-btn">Read More</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="newsletter-sec section pt-0">
        <div class="sec-wp">
            <div class="container">
                <div class="row">
                    <div class="col-lg-8 m-auto">
                        <div class="newsletter-box text-center back-img white-text"
                            style="background-image: url(assets/images/news.jpg);">
                            <div class="bg-overlay dark-overlay"></div>
                            <div class="sec-wp">
                                <div class="newsletter-box-text">
                                    <h2 class="h2-title">Subscribe our newsletter</h2>
                                    <p>This is Lorem ipsum dolor sit amet consectetur adipisicing elit ad
                                        veritatis.</p>
                                </div>
                                <form action="#" class="newsletter-form">
                                    <input type="email" class="form-input"
                                        placeholder="Enter your Email Here" required>
                                    <button type="submit" class="sec-btn primary-btn">Submit</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
            <!-- =====================FOOTER STARTS==============================  -->
            <footer class="site-footer" id="contact">
                <div class="top-footer section">
                    <div class="sec-wp">
                        <div class="container">
                            <div class="row">
                                <div class="col-lg-4">
                                    <div class="footer-info">
                                        <div class="footer-logo">
                                            <a href="index.php">
                                                <img src="logo.png" alt="">
                                            </a>
                                        </div>
                                        <p>Lorem ipsum, dolor sit amet consectetur adipisicing elit. Mollitia, tenetur.
                                        </p>
                                        <div class="social-icon">
                                            <ul>
                                                <li>
                                                    <a href="#">
                                                        <i class="uil uil-facebook-f"></i>
                                                    </a>
                                                </li>
                                                <li>
                                                    <a href="#">
                                                        <i class="uil uil-instagram"></i>
                                                    </a>
                                                </li>
                                                <li>
                                                    <a href="#">
                                                        <i class="uil uil-github-alt"></i>
                                                    </a>
                                                </li>
                                                <li>
                                                    <a href="#">
                                                        <i class="uil uil-youtube"></i>
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-8">
                                    <div class="footer-flex-box">
                                        <div class="footer-table-info">
                                            <h3 class="h3-title">open hours</h3>
                                            <ul>
                                                <li><i class="uil uil-clock"></i> Tue-Sunday : 9am - 22pm</li>
                                                <li><i class="uil uil-clock"></i> Mon : 12am - 05pm</li>
                                            </ul>
                                        </div>
                                        <div class="footer-menu food-nav-menu">
                                            <h3 class="h3-title">Links</h3>
                                            <ul class="column-2">
                                                <li>
                                                    <a href="index.php#home" class="footer-active-menu">Home</a>
                                                </li>
                                                <li><a href="index.php#about">About</a></li>
                                                <li><a href="index.php#menu">Menu</a></li>
                                                <li><a href="index.php#gallery">Gallery</a></li>
                                                <li><a href="index.php#blog">Blog</a></li>
                                                <li><a href="index.php#contact">Contact</a></li>
                                            </ul>
                                        </div>
                                        <div class="footer-menu">
                                            <h3 class="h3-title">Company</h3>
                                            <ul>
                                                <li><a href="terms.php">Terms & Conditions</a></li>
                                                <li><a href="privacy.php">Privacy Policy</a></li>
                                                <li><a href="cookie.php">Cookie Policy</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="bottom-footer">
                    <div class="container">
                        <div class="row">
                            <div class="col-lg-12 text-center">
                                <div class="copyright-text">
                                    <p>Copyright &copy; <?php echo date('Y'); ?> <span class="name">SivlinCoder</span>All Rights Reserved.</p>
                                </div>
                            </div>
                        </div>
                        <button class="scrolltop"><i class="uil uil-angle-up"></i></button>
                    </div>
                </div>
            </footer>
            <!-- ============================FOOTER ENDS=========================================== -->
        </div>
    </div>

    <!-- ==================JQUERY======================= -->
    <script src="https://code.jquery.com/jquery-3.7.1.js" crossorigin="anonymous"></script>
    
    <!-- ================BOOTSTRAP==================== -->
    <script src="/restaurants/assets/js/bootstrap.min.js"></script>
    <script src="/restaurants/assets/js/popper.min.js"></script>
    
    <!-- ==================FONT AWESOME================= -->
    <script src="/restaurants/assets/js/font-awesome.min.js"></script>

    <!-- ==================SWIPER SLIDER====================== -->
    <script src="/restaurants/assets/js/swiper-bundle.min.js"></script>
    
    <!-- ====================MIXITUP & FILTER====================== -->
    <script src="/restaurants/assets/js/jquery.mixitup.min.js"></script>

    <!-- ================FANCY BOX==================== -->
    <script src="/restaurants/assets/js/jquery.fancybox.min.js"></script>

    <!-- ======================PARALLAX======================= -->
    <script src="/restaurants/assets/js/parallax.min.js"></script>

    <!-- ======================GSAP=========================== -->
    <script src="/restaurants/assets/js/gsap.min.js"></script>

    <!-- ====================SCROLL TRIGGER=================== -->
    <script src="/restaurants/assets/js/ScrollTrigger.min.js"></script>

    <!-- =================SCROLL TO PLUGIN=================== -->
    <script src="/restaurants/assets/js/ScrollToPlugin.min.js"></script>

    <!-- ==============SMOOTH SCROLL====================== -->
    <script src="/restaurants/assets/js/smooth-scroll.js"></script>

    <!-- ===============CUSTOM JS================== -->
    <script src="/restaurants/assets/main.js"></script>
    
    <?php if (isset($customScript)): ?>
        <!-- Page-specific scripts -->
        <script src="../assets/js/<?php echo $customScript; ?>"></script>
    <?php endif; ?>
</body>
</html>