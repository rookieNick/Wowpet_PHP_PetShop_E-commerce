<?php
session_start();

// Extract user data from the session
$user = $_SESSION['user'] ?? [];

// Assign user data to variables with fallback defaults
$id = $user['id'] ?? '';
$firstName = $user['firstName'] ?? '';
$lastName = $user['lastName'] ?? '';
$username = $user['username'] ?? '';
$password = $user['password'] ?? '';
$gmail = $user['gmail'] ?? '';
$phoneNumber = $user['phoneNumber'] ?? '';
$gender = $user['gender'] ?? '';
$address = $user['address'] ?? '';
$ic = $user['ic'] ?? '';
$birthday = $user['birthday'] ?? '';
$position = $user['position'] ?? '';
$status = $user['status'] ?? '';
$wallet = $user['wallet'] ?? '';
$memberPoint = $user['memberPoint'] ?? '';
$created_by = $user['created_by'] ?? '';
$updated_by = $user['updated_by'] ?? '';
$created_date = $user['created_date'] ?? '';
$updated_date = $user['updated_date'] ?? '';
$profile_file_path = $user['profile_file_path'] ?? '';
?>




<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile</title>


    <!--
    - custom css link
  -->
    <link rel="stylesheet" href="../../assets/css/profile.css">
    <link rel="stylesheet" href="../../assets/css/profile_webcam.css">

    <!--
    - google font link
  -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    <link rel="icon" type="image/png" href="../../assets/images/logo3.png" />

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="../../assets/js/showPassword.js"></script>
    <script src="../../assets/js/redirectJs.js"></script>
    <script src="../../assets/js/profile_webcam.js"></script>
    <script src="/assets/js/blockInspect.js"></script>

</head>

<body>

    <!--
    - #MAIN
  -->

    <main>

        <!--
      - #SIDEBAR
    -->

        <aside class="sidebar" data-sidebar>

            <div class="sidebar-info">


                <div class="webcam_container">
                    <button type="button" id="startWebcam">Open Webcam</button>


                    <!-- Webcam Modal -->
                    <div id="webcamModal" class="modal hidden">
                        <div class="modal_overlay"></div>
                        <div class="modal_content">
                            <button class="close_button" id="closeWebcam">&times;</button>
                            <video id="webcam" autoplay playsinline></video>
                            <canvas id="capturedImage" hidden></canvas>
                            <div class="modal_buttons">
                                <button id="captureButton" class="capture_button">Capture</button>
                                <button id="flipButton" class="hidden">Flip</button>
                                <button id="rotateButton" class="hidden">Rotate</button>
                                <button id="retakeButton" class="hidden">Retake</button>
                                <button id="submitButton" class="hidden">Submit</button>
                            </div>
                        </div>
                    </div>
                </div>


                <figure class="avatar-box">
                    <form method="POST" action="../../controllers/profilePicController.php" enctype="multipart/form-data" id="profilePicForm">
                        <img class="profile-pic-display" src="<?= $profile_file_path ?: '/assets/images/empty-profile.png'; ?>" alt="User Avatar">

                        <!-- Camera Icon -->
                        <label for="profilePic" class="profile-pic-icon">
                            <img src="/assets/images/camera-icon.png" alt="Camera Icon" class="camera-icon">
                            <input type="file" id="profilePic" name="profilePic" accept="image/*" style="display: none;" onchange="this.form.submit();">
                        </label>
                    </form>

                </figure>


                <div class="info-content">
                    <h1 class="name" title="<?= htmlspecialchars($firstName . ' ' . $lastName); ?>">
                        <?= htmlspecialchars($firstName . ' ' . $lastName); ?>
                    </h1>
                    <p class="title"><?= htmlspecialchars($position); ?></p>
                </div>

            </div>

            <div class="sidebar-info_more">

                <div class="separator"></div>

                <ul class="contacts-list">

                    <li class="contact-item">
                        <div class="icon-box">
                            <ion-icon name="calendar-outline"></ion-icon> <!-- Icon for Created Date -->
                        </div>

                        <div class="contact-info">
                            <p class="contact-title">Created Date</p>
                            <time datetime="<?= htmlspecialchars($created_date); ?>"><?= htmlspecialchars($created_date); ?></time> <!-- Inject Created Date -->
                        </div>
                    </li>

                    <li class="contact-item">
                        <div class="icon-box">
                            <ion-icon name="person-outline"></ion-icon> <!-- Icon for By -->
                        </div>

                        <div class="contact-info">
                            <p class="contact-title">Created By</p>
                            <p class="contact-link"><?= htmlspecialchars($created_by); ?></p>
                        </div>
                    </li>

                    <li class="contact-item">
                        <div class="icon-box">
                            <ion-icon name="refresh-outline"></ion-icon> <!-- Icon for Updated Date -->
                        </div>

                        <div class="contact-info">
                            <p class="contact-title">Updated Date</p>
                            <time datetime="<?= htmlspecialchars($updated_date); ?>"><?= htmlspecialchars($updated_date); ?></time> <!-- Inject Updated Date -->
                        </div>
                    </li>

                    <li class="contact-item">
                        <div class="icon-box">
                            <ion-icon name="person-outline"></ion-icon> <!-- Icon for By -->
                        </div>

                        <div class="contact-info">
                            <p class="contact-title">Updated By</p>
                            <p class="contact-link"><?= htmlspecialchars($updated_by); ?></p>
                        </div>
                    </li>

                </ul>


                <div class="separator"></div>

            </div>

        </aside>





        <!--
      - #main-content
    -->

        <div class="main-content">

            <!--
        - #NAVBAR
      -->







            <!--
        - #ABOUT
      -->

            <article class="about  active" data-page="about">

                <header>
                    <h2 class="h2 article-title">Profile Details</h2>
                </header>

                <!-- Success and Error Messages -->
                <?php if (isset($_GET['success']) && $_GET['success'] == 1): ?>
                    <div class="message-box success">
                        Profile updated successfully!
                    </div>
                <?php endif; ?>

                <?php if (isset($_GET['error']) && $_GET['error'] == 1): ?>
                    <?php if (!empty($_SESSION['errors'])): ?>
                        <div class="message-box error">
                            <h1>Errors</h1>
                            <ul>
                                <?php
                                $index = 1;
                                foreach ($_SESSION['errors'] as $error) { ?>
                                    <li><?= $index++ ?>. <?php echo htmlspecialchars($error); ?></li>
                                <?php } ?>
                            </ul>
                        </div>
                        <?php unset($_SESSION['errors']); // Clear errors after displaying 
                        ?>
                    <?php endif; ?>
                <?php endif; ?>

                <section class="about-text">
                    <form action="../../controllers/profileController.php" method="post">
                        <div class="profile-form">
                            <input type="hidden" name="id" value="<?= htmlspecialchars($id); ?>">

                            <div class="form-group">
                                <label for="id">User ID:</label>
                                <input type="text" id="id" name="id" value="<?= htmlspecialchars($id); ?>" readonly>
                            </div>

                            <div class="form-group">
                                <label for="firstName">IC:</label>
                                <input type="text" id="ic" name="ic" value="<?= htmlspecialchars($ic); ?>" required>
                            </div>

                            <div class="form-group">
                                <label for="firstName">First Name:</label>
                                <input type="text" id="firstName" name="firstName" value="<?= htmlspecialchars($firstName); ?>" required>
                            </div>

                            <div class="form-group">
                                <label for="lastName">Last Name:</label>
                                <input type="text" id="lastName" name="lastName" value="<?= htmlspecialchars($lastName); ?>" required>
                            </div>

                            <div class="form-group">
                                <label for="username">Username:</label>
                                <input type="text" id="username" name="username" value="<?= htmlspecialchars($username); ?>" required>
                            </div>

                            <div class="form-group">
                                <label for="gmail">Email:</label>
                                <input type="email" id="gmail" name="gmail" value="<?= htmlspecialchars($gmail); ?>" required>
                            </div>

                            <div class="form-group">
                                <label for="phoneNumber">Phone Number:</label>
                                <input type="text" id="phoneNumber" name="phoneNumber" value="<?= htmlspecialchars($phoneNumber); ?>" required>
                            </div>

                            <div class="form-group">
                                <label for="address">Address:</label>
                                <input type="text" id="address" name="address" value="<?= htmlspecialchars($address); ?>" required>
                            </div>

                            <div class="form-group">
                                <label for="gender">Gender:</label>
                                <select id="gender" name="gender" required>
                                    <option value="Male" <?= $gender == 'Male' ? 'selected' : ''; ?>>Male</option>
                                    <option value="Female" <?= $gender == 'Female' ? 'selected' : ''; ?>>Female</option>
                                    <option value="Other" <?= $gender == 'Other' ? 'selected' : ''; ?>>Other</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="birthday">Birthday:</label>
                                <input type="date" id="birthday" name="birthday" value="<?= htmlspecialchars($birthday); ?>" required>
                            </div>

                            <div class="form-group">
                                <label for="wallet">Wallet Balance:</label>
                                <input type="text" id="wallet" name="wallet" value="<?= htmlspecialchars($wallet); ?>" readonly>
                            </div>

                            <div class="form-group">
                                <label for="wallet">Member Point:</label>
                                <input type="text" id="memberPoint" name="memberPoint" value="<?= htmlspecialchars($memberPoint); ?> Points" readonly>
                            </div>

                            <div class="form-group">
                                <label for="password">Password:</label>
                                <input type="password" id="password" name="password" value="<?= htmlspecialchars($password); ?>" required>

                                <div class="show-password-container">
                                    <div class="label-container">
                                        <label for="showPassword">Show Password</label>
                                    </div>
                                    <div class="input-container">
                                        <input type="checkbox" id="showPassword">
                                    </div>
                                </div>
                            </div>

                            
                        </div>


                        <div class="buttons">
                            <button type="submit" class="save-button" name="save" id="saveBtn">Save</button>
                            <button type="submit" class="delete-button" name="delete" id="deleteBtn">Delete</button>
                            <button type="button" class="topup-button" data-get="/views/user/topUp.php">Top-Up</button>
                            <button type="button" class="back-button" data-get="/">Back</button>
                        </div>
                    </form>
                </section>










            </article>
        </div>

    </main>






    <!--
    - custom js link
  -->
    <!-- <script src="./assets/js/script.js"></script> -->

    <!--
    - ionicon link
  -->
    <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>

</body>

</html>

<script>


</script>