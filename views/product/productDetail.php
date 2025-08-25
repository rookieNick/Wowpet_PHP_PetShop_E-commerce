<?php
require_once(__DIR__ . '/../../includes/database/userDA.php');
require_once(__DIR__ . '/../../includes/database/productDA.php');
require_once(__DIR__ . '/../../includes/database/categoryDA.php');
require_once(__DIR__ . '/../../includes/database/productImgDA.php');
require_once(__DIR__ . '/../../includes/database/ReviewDA.php');
require_once(__DIR__ . '/../../includes/database/ReviewImgDA.php');
require_once(__DIR__ . '/../../includes/database/orderDA.php');
require_once(__DIR__ . '/../../includes/database/orderLineDA.php');
require_once(__DIR__ . '/../../includes/database/productYtDA.php');
require_once(__DIR__ . '/../../includes/database/promotionDA.php');

$userDA = new UserDA();
$productDA = new productDA();
$categoryDA = new CategoryDA();
$productImgDA = new ProductImgDA();
$reviewDA = new ReviewDA();
$reviewImgDA = new ReviewImgDA();
$orderDA = new orderDA();
$orderLineDA = new orderLineDA();
$productYtDA = new productYtDA();
$promoDA = new PromotionDA();


$productID = $_GET['id'] ?? '';
$product = $productDA->getProductById($productID);
$images = $productImgDA->getImagesByProductId($productID);

// Assign product data to variables with fallback defaults
$id = $product['productID'] ?? '';
$name = $product['NAME'] ?? '';
$description = $product['DESCRIPTION'] ?? '';
$price = $product['UNITPRICE'] ?? '';
$categoryID = $product['CATEGORYID'] ?? '';
$stock = $product['STOCKQTY'] ?? '';
$status = $product['ISACTIVE'] ?? '';
$created_by = $product['CREATEDBY'] ?? '';
$updated_by = $product['UPDATEDBY'] ?? '';
$created_date = $product['CREATEDDATE'] ?? '';
$updated_date = $product['UPDATEDDATE'] ?? '';

$category = $categoryDA->getSuppliesAndPetTypeByCategoryId($categoryID);
$petType = $category['pet_type'] ?? '';
$suppliesType = $category['supplies_type'] ?? '';





// Get search, sort, and page parameters from the form submission or set defaults
$searchBy = $categoryID ?? '';
$sortBy = $_GET['sortBy'] ?? 'productID';
$sortOrder = $_GET['sortOrder'] ?? 'ASC';
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$itemsPerPage = 4; // Change as needed


// Call the function to get all products based on parameters
$products = $productDA->getAllActiveProducts($searchBy, $sortBy, $sortOrder, $page, $itemsPerPage);


$productYt = $productYtDA->getProductYtLinksByProductId($id);
$yt_link = $productYt[0]['prod_yt_link'] ?? '';



// Retrieve the promotion
date_default_timezone_set('Asia/Kuala_Lumpur'); // Set the timezone
$todayDate = date('Y-m-d');  //today date
$promo = $promoDA->getPromotionByDate($todayDate);

$promotionPrice = -1;
if ($promo && $promo['STATUS'] == 1) {
    $promotionPrice = $price - ($price * $promo['DISCOUNT'] / 100);
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Details</title>
    <link href="/assets/css/productDetail.css" rel="stylesheet" />
    <script src="/assets/js/clickShow.js" type="text/javascript" defer></script>
    <script src="/assets/js/changeProductPreviewImages.js" type="text/javascript" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- Add jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <script src="/assets/js/blockInspect.js"></script>
</head>

<?php include "../../templates/header.php"; ?>

<body>






    <section class="productDetailSection">
        <div class="top_section">
            <div class="preview">
                <img src="<?= $images[0]['imagePath'] ?>" id="image_preview" />

                <?php if (!empty($yt_link)) { ?>
                    <!-- Show YouTube Video if the link is provided -->
                    <iframe id="video_preview" style="display: none;"
                        src="<?= $yt_link ?>"
                        frameborder="0" allowfullscreen></iframe>
                <?php } ?>

                <div class="more_images_preview">
                    <?php foreach ($images as $image) { ?>
                        <img src="<?= $image['imagePath'] ?>" class="thumbnail" id="image_thumbnail">
                    <?php } ?>

                    <?php if (!empty($yt_link)) { ?>
                        <!-- Show a thumbnail for the video as the first item -->
                        <img src="/assets/images/youtube-icon.png" alt="video_thumbnail"
                            class="yt_thumbnail" id="video_thumbnail">
                    <?php } ?>
                </div>

            </div>

            <div class="details">
                <h1 class="name" id="name"><?= $name ?></h1>
                <h2 class="price" id="price">
                    <?php if ($promotionPrice > 0): ?>
                        <span class="original_price">RM <?= number_format($price, 2) ?></span><span class="promotion-price">RM <?= number_format($promotionPrice, 2) ?></span><span class="promotion_percentage"><?= $promo['DISCOUNT'] ?> %</span>


                    <?php else: ?>
                        RM <?= number_format($price, 2) ?>
                    <?php endif; ?>
                </h2>



                <form action="/controllers/createCartController.php" method="post">
                    <!-- <h3>Size</h3>
                    <div class="chooseSize" id="chooseSize4">
                        <label for="size4-S">S</label>
                        <input type="radio" name="size4" id="size4-S" value="S" checked="checked"/>
                        <label for="size4-M">M</label>
                        <input type="radio" name="size4" id="size4-M" value="M"/>
                        <label for="size4-L">L</label>
                        <input type="radio" name="size4" id="size4-L" value="L"/>
                        <label for="size4-XL">XL</label>
                        <input type="radio" name="size4" id="size4-XL" value="XL"/>
                    </div> -->
                    <input type="hidden" name="productID" id="productID" value="<?= $id ?>">

                    <h3>Quantity</h3>
                    <div class="chooseQuantity">
                        <input type="number" min="1" step="1" value="1" max="<?= $stock ?>" name="quantity" id="quantity" />
                    </div>
                    <div id="stockLeft">Stock Left: <?= $stock ?></div>
                    <?php if ($stock >= 1 && isset($_SESSION['user'])) { ?>
                        <button type="submit" class="submitBtn" name="addToCartBtn" id="addToCartBtn">Add To Cart</button>
                    <?php } else if ($stock >= 1 && !isset($_SESSION['user'])) { ?>
                        <button type="submit" class="submitBtn" name="addToCartBtn">Add To Cart</button>
                    <?php } else { ?>
                        <button disabled class="submitBtn" name="outOfStockBtn" id="outOfStockBtn">Out of Stock, Sorry!</button>
                    <?php } ?>

                </form>
            </div>
        </div>



        <div class="mid_section">
            <div class="description">
                <h2>DESCRIPTION</h2>
                <p><?= $description ?></p>
                <div class="subtopic">
                    <h3>Other Details</h3>
                    <p>Product ID: <?= $id ?></p>
                    <p>Created Date: <?= $created_date ?></p>
                    <p>Updated Date: <?= $updated_date ?></p>

                </div>

            </div>

            <div class="rate_review_container">
                <h2>Rate & Reviews</h2>


                <div class="review_form_container">

                    <?php
                    // Extract user data from the session
                    $user = $_SESSION['user'] ?? [];
                    $userID = $user['id'] ?? '';
                    $firstName = $user['firstName'] ?? '';
                    $lastName = $user['lastName'] ?? '';
                    $profile_file_path = $user['profile_file_path'] ?? null;



                    $bought = False;
                    $writtenReview = False;

                    $thisCustomerOrders = $orderDA->getOrdersByAccountId($userID);

                    foreach ($thisCustomerOrders as $thisCustomerOrder) {
                        if ($thisCustomerOrder['STATUS'] == 'PAID') {
                            $thiscustomerOrderLines = $orderLineDA->getOrderLineByOrderId($thisCustomerOrder['ORDERID']);

                            foreach ($thiscustomerOrderLines as $thiscustomerOrderLine) {
                                if ($thiscustomerOrderLine['PRODUCTID'] == $id)
                                    $bought = True;
                                break;
                            }
                        }
                    }

                    if ($bought == True) {
                        $thisCustomerReview = $reviewDA->getReviewByAccountIdAndProductId($userID, $id);
                        if ($thisCustomerReview != null) {
                            $writtenReview = True;
                        }
                    }
                    ?>


                    <!--  if the account already have exising order on the product, then can write review (only one review) -->
                    <?php if ($writtenReview == False && $bought == True) { ?>


                        <form action="/controllers/addReviewController.php" id="submitReviewForm" method="post" enctype="multipart/form-data">

                            <input type="hidden" name="productId" id="productId" value="<?= $id ?>">


                            <div class="reviewer_container">
                                <img src="<?= $profile_file_path ?? "/assets/images/empty-profile.png" ?>" class="reviewer_profile">
                                <span class="reviewer_name">
                                    <?= $firstName . " " . $lastName ?>
                                </span>
                            </div>


                            <!-- Star Rating Section -->
                            <div class="star_rating_container">
                                <label for="star1">
                                    <input type="radio" name="rating" id="star1" value="1" class="star_input" required>
                                    <img src="/assets/images/empty_star.png" alt="1 star" class="star_img" data-star="1">
                                </label>
                                <label for="star2">
                                    <input type="radio" name="rating" id="star2" value="2" class="star_input" required>
                                    <img src="/assets/images/empty_star.png" alt="2 stars" class="star_img" data-star="2">
                                </label>
                                <label for="star3">
                                    <input type="radio" name="rating" id="star3" value="3" class="star_input" required>
                                    <img src="/assets/images/empty_star.png" alt="3 stars" class="star_img" data-star="3">
                                </label>
                                <label for="star4">
                                    <input type="radio" name="rating" id="star4" value="4" class="star_input" required>
                                    <img src="/assets/images/empty_star.png" alt="4 stars" class="star_img" data-star="4">
                                </label>
                                <label for="star5">
                                    <input type="radio" name="rating" id="star5" value="5" class="star_input" required>
                                    <img src="/assets/images/empty_star.png" alt="5 stars" class="star_img" data-star="5">
                                </label>
                            </div>

                            <div class="write_review_container">
                                <textarea class="custom_textarea" name="review_content" rows="10" wrap="soft" placeholder="Write your review here..."></textarea>
                            </div>

                            <div class="form_input_container">
                                <div class="upload_img_container">
                                    <input class="upload_img_input" type="file" name="review_img[]" multiple accept="image/*">

                                </div>
                                <div class="reviewBtnContainer">
                                    <input class="review_submitBtn" type="submit" id="reviewSubmitBtn" name="reviewSubmitBtn" value="Submit">

                                </div>

                            </div>

                        </form>

                    <?php
                        // if bought and write review alr, show what you write
                    } else if ($writtenReview == True && $bought == True) {
                        $thisCustomerReview = $reviewDA->getReviewByAccountIdAndProductId($userID, $id);
                    ?>

                        <div class="review_container own_review">
                            <img src="/assets/images/edit_icon.png" class="editReviewIcon">

                            <div class="reviewer_container">
                                <img src="<?= $profile_file_path ?? "/assets/images/empty-profile.png" ?>" class="reviewer_profile"> &nbsp;
                                <span class="reviewer_name">
                                    <?= $firstName . " " . $lastName ?>
                                </span>
                            </div>

                            <div class="review_star">
                                <?php
                                // Loop to show stars based on the rating
                                for ($i = 1; $i <= 5; $i++) {
                                    // Check if current iteration is less than or equal to the rating
                                    $starImage = $i <= $thisCustomerReview['RATING_STAR'] ? '/assets/images/star.png' : '/assets/images/empty_star.png';
                                ?>
                                    <img src="<?= $starImage ?>">
                                <?php
                                }
                                ?>
                            </div>

                            <div class="review_desc">
                                <p>
                                    <?= $thisCustomerReview['CONTENT'] ?>
                                </p>
                            </div>

                            <div class="review_img">
                                <div class="review_img_wrapper">
                                    <?php
                                    $thisCustomerReviewImages = $reviewImgDA->getImagesByReviewId($thisCustomerReview['REVIEWID']);

                                    foreach ($thisCustomerReviewImages as $thisCustomerReviewImages) {
                                    ?>
                                        <!-- Display each review image here -->
                                        <img src="<?= $thisCustomerReviewImages['review_img_path'] ?>">
                                    <?php
                                    }
                                    ?>
                                </div>
                            </div>

                            <div class="review_date">
                                <p>Date: <?= $thisCustomerReview['CREATEDDATE'] ?></p>
                            </div>

                        </div>

                        <form action="/controllers/updateReviewController.php" id="updateReviewForm" method="post" style="display: none" enctype="multipart/form-data">

                            <input type="hidden" name="reviewId" value="<?= $thisCustomerReview['REVIEWID'] ?>">
                            <input type="hidden" name="productId" id="productId" value="<?= $id ?>">

                            <div class="reviewer_container">
                                <img src="<?= $profile_file_path ?? "/assets/images/empty-profile.png" ?>" class="reviewer_profile">
                                <span class="reviewer_name">
                                    <?= $firstName . " " . $lastName ?>
                                </span>
                            </div>


                            <!-- Star Rating Section -->
                            <div class="star_rating_container">
                                <?php for ($i = 1; $i <= 5; $i++) { ?>
                                    <label for="star<?= $i ?>">
                                        <input
                                            type="radio"
                                            name="rating"
                                            id="star<?= $i ?>"
                                            value="<?= $i ?>"
                                            class="star_input"
                                            <?= $thisCustomerReview['RATING_STAR'] == $i ? 'checked' : '' ?>
                                            required>
                                        <img
                                            src="/assets/images/<?= $thisCustomerReview['RATING_STAR'] >= $i ? 'star.png' : 'empty_star.png' ?>"
                                            alt="<?= $i ?> star"
                                            class="star_img"
                                            data-star="<?= $i ?>">
                                    </label>
                                <?php } ?>
                            </div>

                            <div class="write_review_container">
                                <textarea
                                    class="custom_textarea"
                                    name="review_content"
                                    rows="10"
                                    wrap="soft"
                                    placeholder="Write your review here..."><?= htmlspecialchars($thisCustomerReview['CONTENT']) ?></textarea>
                            </div>

                            <!-- Existing Review Images -->
                            <div class="existing_review_images">
                                <?php
                                $thisCustomerReviewImages = $reviewImgDA->getImagesByReviewId($thisCustomerReview['REVIEWID']);
                                foreach ($thisCustomerReviewImages as $thisCustomerReviewImage) {

                                ?>
                                    <div class="existing_image_wrapper">
                                        <button name="deleteReviewPic" class="delete-button" data-image-id="<?= $thisCustomerReviewImage['review_img_id'] ?>">x</button>
                                        <img src="<?= $thisCustomerReviewImage['review_img_path'] ?>" alt="Review Image">
                                    </div>
                                <?php } ?>
                            </div>

                            <div class="form_input_container">

                                <div class="upload_img_container">
                                    <!-- File Input for New Images -->
                                    <input class="upload_img_input" type="file" name="review_img[]" multiple accept="image/*">

                                </div>



                                <div class="reviewBtnContainer">
                                    <input class="review_submitBtn" type="submit" name="reviewSubmitBtn" value="Update">
                                    <input class="review_deleteBtn" type="submit" name="reviewDeleteBtn" value="Delete">
                                    <button type="button" class="review_cancelBtn">Cancel</button>
                                </div>

                            </div>

                        </form>
                    <?php } else if ($bought == False) {

                    ?>
                        <!-- no buy, disable review form -->
                        <form>

                            <div class="reviewer_container">
                                <img src="<?= $profile_file_path ?? "/assets/images/empty-profile.png" ?>" class="reviewer_profile">
                                <span class="reviewer_name">
                                    <?= $firstName . " " . $lastName ?>
                                </span>
                            </div>


                            <!-- Star Rating Section -->
                            <div class="star_rating_container">
                                <!-- <label for="star1">
                                    <input type="radio" name="rating" id="star1" value="1" class="star_input" disabled>
                                    <img src="/assets/images/empty_star.png" alt="1 star" class="star_img" data-star="1">
                                </label>
                                <label for="star2">
                                    <input type="radio" name="rating" id="star2" value="2" class="star_input" disabled>
                                    <img src="/assets/images/empty_star.png" alt="2 stars" class="star_img" data-star="2">
                                </label>
                                <label for="star3">
                                    <input type="radio" name="rating" id="star3" value="3" class="star_input" disabled>
                                    <img src="/assets/images/empty_star.png" alt="3 stars" class="star_img" data-star="3">
                                </label>
                                <label for="star4">
                                    <input type="radio" name="rating" id="star4" value="4" class="star_input" disabled>
                                    <img src="/assets/images/empty_star.png" alt="4 stars" class="star_img" data-star="4">
                                </label>
                                <label for="star5">
                                    <input type="radio" name="rating" id="star5" value="5" class="star_input" disabled>
                                    <img src="/assets/images/empty_star.png" alt="5 stars" class="star_img" data-star="5">
                                </label> -->
                            </div>

                            <div class="write_review_container">
                                <textarea disabled class="custom_textarea" name="review_content" rows="10" wrap="soft" placeholder="You haven't bought this item!" required></textarea>
                            </div>

                            <!-- <div class="form_input_container">
                                <div class="upload_img_container">
                                    <input class="upload_img_input" type="file" name="review_img" multiple accept="image/*">

                                </div>
                                <div class="reviewBtnContainer">
                                    <input class="review_submitBtn" type="submit" name="reviewSubmitBtn" value="Submit">

                                </div>

                            </div> -->

                        </form>


                    <?php } ?>

                </div>


                <div class="review_filter">

                </div>

                <div class="all_reviews_container">



                    <?php
                    $reviews = $reviewDA->getAllActiveReviewsByProductIdExceptOwnReview($id, $userID);

                    if ($reviews) {
                    ?>


                        <?php
                        foreach ($reviews as $review) {

                            $reviewer = $userDA->getRecord($review['ACCOUNTID']);

                        ?>
                            <div class="review_container">


                                <div class="reviewer_container">
                                    <img src="<?= $reviewer['profile_file_path'] ?? "/assets/images/empty-profile.png" ?>" class="reviewer_profile"> &nbsp;
                                    <span class="reviewer_name">
                                        <?= $reviewer['firstName'] . " " . $reviewer['lastName'] ?>
                                    </span>
                                </div>

                                <div class="review_star">
                                    <?php
                                    // Loop to show stars based on the rating
                                    for ($i = 1; $i <= 5; $i++) {
                                        // Check if current iteration is less than or equal to the rating
                                        $starImage = $i <= $review['RATING_STAR'] ? '/assets/images/star.png' : '/assets/images/empty_star.png';
                                    ?>
                                        <img src="<?= $starImage ?>">
                                    <?php
                                    }
                                    ?>
                                </div>

                                <div class="review_desc">
                                    <p>
                                        <?= $review['CONTENT'] ?>
                                    </p>
                                </div>

                                <div class="review_img">
                                    <div class="review_img_wrapper">
                                        <?php
                                        $reviewImages = $reviewImgDA->getImagesByReviewId($review['REVIEWID']);

                                        foreach ($reviewImages as $reviewImage) {
                                        ?>
                                            <!-- Display each review image here -->
                                            <img src="<?= $reviewImage['review_img_path'] ?>">
                                        <?php
                                        }
                                        ?>
                                    </div>
                                </div>

                                <div class="review_date">
                                    <p>Date: <?= $review['CREATEDDATE'] ?></p>
                                </div>
                            </div>
                        <?php
                        }
                        ?>
                    <?php } else { ?>
                        <span>There is no other reviews yet</span>
                    <?php } ?>
                </div>


            </div>
        </div>

        <div class="bottom_section">
            <h2>Other Related Products</h2>
            <div class="others">
                <?php
                foreach ($products as $product) {
                    $images = $productImgDA->getImagesByProductId($product['productID']);
                ?>
                    <a class="otherProduct" href="productDetail.php?id=<?= $product['productID'] ?>">
                        <img src="<?= $images[0]['imagePath'] ?>">
                        <p><?= $product['NAME'] ?></p>
                    </a>
                <?php
                }
                ?>
            </div>
        </div>
    </section>







</body>

</html>


<script>
    // JavaScript for interactive star rating
    document.querySelectorAll('.star_img').forEach((star) => {
        star.addEventListener('click', function() {
            const starValue = parseInt(this.dataset.star);

            // Update all stars up to the selected one
            document.querySelectorAll('.star_img').forEach((img, index) => {
                img.src = index < starValue ? '/assets/images/star.png' : '/assets/images/empty_star.png';
            });
        });
    });
</script>


<script>
    // When the document is ready (DOM is fully loaded)
    document.addEventListener('DOMContentLoaded', function() {
        // Select the edit icon and review containers
        const cancelBtn = document.querySelector('.review_cancelBtn');
        const editIcon = document.querySelector('.editReviewIcon');
        const reviewContainer = document.querySelector('.review_container');
        const reviewForm = document.querySelector('#updateReviewForm');

        // Add an event listener for the edit icon click
        editIcon.addEventListener('click', function() {

            // Hide the review container
            reviewContainer.style.display = 'none';

            // Show the review form
            reviewForm.style.display = 'block';
        });

        // Add an event listener for the edit icon click
        cancelBtn.addEventListener('click', function() {

            // Hide the review container
            reviewForm.style.display = 'none';

            // Show the review form
            reviewContainer.style.display = 'block';

        });
    });
</script>


<script>
    document.addEventListener("DOMContentLoaded", function() {
        const deleteButtons = document.querySelectorAll(".delete-button");

        deleteButtons.forEach(button => {
            button.addEventListener("click", function(e) {
                e.preventDefault(); // Prevent form submission or page reload

                const imageId = this.getAttribute("data-image-id"); // Get the review_img_id
                const parentWrapper = this.closest(".existing_image_wrapper"); // Get the image wrapper

                if (imageId) {
                    fetch("/controllers/deleteReviewImageController.php", {
                            method: "POST",
                            headers: {
                                "Content-Type": "application/json"
                            },
                            body: JSON.stringify({
                                review_img_id: imageId
                            })
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                // Remove the image wrapper from the DOM
                                parentWrapper.remove();
                            } else {
                                alert("Failed to delete image: " + data.message);
                            }
                        })
                        .catch(error => {
                            console.error("Error deleting image:", error);
                            alert("An error occurred while deleting the image.");
                        });
                }
            });
        });
    });
</script>


<script>
    document.getElementById('reviewSubmitBtn').addEventListener('click', function(e) {
        const selectedRating = document.querySelector('input[name="rating"]:checked');
        if (!selectedRating) {
            // Alert user if no rating is selected
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Please select a star rating before submitting.'
            });
            e.preventDefault(); // Prevent any form submission or action
        }
    });
</script>


<script>
    $(document).ready(function () {
        $('#addToCartBtn').on('click', function (event) {
            // Prevent the form from submitting immediately
            event.preventDefault();

            // Display the alert
            Swal.fire({
                title: 'Added to Cart!',
                text: 'The item has been successfully added to your cart.',
                icon: 'success',
                confirmButtonText: 'OK'
            }).then(() => {
                // Submit the form after the alert is closed
                $(this).closest('form').submit();
            });
        });
    });
</script>

