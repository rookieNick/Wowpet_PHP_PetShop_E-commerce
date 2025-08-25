<?php
require_once(__DIR__ . '/../includes/database/userDA.php');
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    header('Content-Type: application/json');

    // Ensure user session exists
    if (!isset($_SESSION['user'])) {
        echo json_encode(['error' => 'User session not found.']);
        exit;
    }

    $user = $_SESSION['user'];
    $userId = $user['id']; // Assuming session contains user data with 'id' key

    // Parse the JSON payload
    $input = json_decode(file_get_contents('php://input'), true);
    $imageData = $input['webcamImage'] ?? '';

    if (empty($imageData)) {
        echo json_encode(['success' => false, 'message' => 'No image data provided.']);
        exit;
    }

    // Validate Base64 image format
    $imageParts = explode(';base64,', $imageData);
    if (count($imageParts) !== 2) {
        die(json_encode(['error' => 'Invalid image format.']));
    }

    $imageBase64 = base64_decode($imageParts[1]);

    // Create an image resource from the decoded data
    $image = imagecreatefromstring($imageBase64);
    if (!$image) {
        die(json_encode(['error' => 'Failed to process image data.']));
    }

    // File upload directory
    $uploadDir = __DIR__ . '/../assets/uploads/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    // Delete the old profile picture
    $userProfile = $user['profile_file_path'] ?? '';
    if (!empty($userProfile)) {
        $absolutePath = __DIR__ . '/..' . $userProfile;
        if (file_exists($absolutePath)) {
            unlink($absolutePath);
        }
    }

    // error_log("test userprofile path: ".$userProfile);



    // Generate unique file name
    $newFileName = 'profile_' . $userId . '_' . uniqid() . '.' . 'png';
    $destination = $uploadDir . $newFileName;

    // Save the decoded image to the destination
    // if (file_put_contents($destination, $imageBase64)) {
    //     $relativeFilePath = '/assets/uploads/' . $newFileName;

    //     // Update the database with the new file path
    //     $userDA = new UserDA();
    //     if ($userDA->updateProfilePicture($userId, $relativeFilePath)) {
    //         // Update session for immediate reflection
    //         $_SESSION['user']['profile_file_path'] = $relativeFilePath;

    //         echo json_encode(['success' => true, 'filePath' => $relativeFilePath]);
    //         exit;
    //     } else {
    //         // Remove uploaded file if database update fails
    //         unlink($destination);
    //         echo json_encode(['error' => 'Failed to update the database.']);
    //         exit;
    //     }
    // } else {
    //     echo json_encode(['error' => 'Failed to save the image to the server.']);
    //     exit;
    // }

    // Save the image as a PNG file
    if (imagepng($image, $destination)) {
        imagedestroy($image); // Free memory used by the image resource
        $relativeFilePath = '/assets/uploads/' . $newFileName;

        // Save file path in the database using userDA
        $userDA = new UserDA();
        $isSaved = $userDA->updateProfilePicture($userId, $relativeFilePath);

        if ($isSaved) {
            // Update session data for immediate reflection
            $_SESSION['user']['profile_file_path'] = $relativeFilePath;

            echo json_encode(['success' => 1, 'filePath' => $relativeFilePath]);
            exit();
        } else {
            unlink($destination); // Remove uploaded file if database update fails
            die(json_encode(['error' => 'Failed to update the database.']));
        }
    } else {
        imagedestroy($image); // Free memory used by the image resource
        die(json_encode(['error' => 'Failed to save the image.']));
    }
}

echo json_encode(['error' => 'Invalid request method.']);
exit;
