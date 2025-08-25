<?php
require_once(__DIR__ . '/../includes/database/userDA.php');
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['profilePic'])) {
    // Ensure the session has user data
    if (!isset($_SESSION['user'])) {
        die('User session not found.');
    }

    $user = $_SESSION['user'];
    $userId = $user['id']; // Assuming session contains user data with 'id' key


    // DELETE PROFILE PIC FIRST IN FOLDER
    $user_profile = $user['profile_file_path'] ?? '';

    // Check if the file exists before attempting to delete
    $absolutePath = __DIR__ . '/..' . $user_profile; // Convert relative path to absolute
    if (file_exists($absolutePath)) {
        unlink($absolutePath); // Delete the file from the folder
    }


    // File upload settings
    $uploadDir = __DIR__ . '/../assets/uploads/';
    $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif'];

    // Check if the upload directory exists, if not create it
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    // Get file information
    $file = $_FILES['profilePic'];
    $fileName = basename($file['name']);
    $fileTmpPath = $file['tmp_name'];
    $fileSize = $file['size'];
    $fileError = $file['error'];

    // Extract file extension and validate
    $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
    if (!in_array($fileExtension, $allowedExtensions)) {
        die('Invalid file type. Only JPG, JPEG, PNG, and GIF files are allowed.');
    }

    if ($fileError !== UPLOAD_ERR_OK) {
        die('File upload error. Please try again.');
    }

    // Generate a unique file name to prevent conflicts
    $newFileName = 'profile_' . $userId . '_' . uniqid() . '.' . $fileExtension;
    $destination = $uploadDir . $newFileName;

    // Move the uploaded file to the target directory
    if (move_uploaded_file($fileTmpPath, $destination)) {
        // Save the file path to the database
        $relativeFilePath = '/assets/uploads/' . $newFileName;

        // Save file path in the database using userDA
        $userDA = new UserDA();
        $isSaved = $userDA->updateProfilePicture($userId, $relativeFilePath);

        if ($isSaved) {
            // Update session data for immediate reflection
            $_SESSION['user']['profile_file_path'] = $relativeFilePath;

            // Redirect or return a success message
            header('Location: /views/user/profile.php?success=1');
            exit();
        } else {
            die('Failed to update the database. Please try again.');
        }
    } else {
        die('Failed to upload file. Please try again.');
    }
}

?>