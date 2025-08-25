<?php

require_once(__DIR__ . '/config.php');

class ReviewImgDA
{
    private $conn;         // Database connection
    private $tableName = "review_img"; // Table name

    public function __construct()
    {
        $this->conn = $this->getDatabaseConnection();
    }

    /**
     * Use getDatabaseConnection from config.php to establish the connection.
     */
    private function getDatabaseConnection()
    {
        return getDatabaseConnection(); // Call the function from config.php
    }

    public function getLatestReviewImgId()
    {
        $currentDate = new DateTime();
        $year = $currentDate->format('Y');
        $month = $currentDate->format('m');

        // Query to get the latest review image ID
        $sql = "SELECT MAX(review_img_id) AS latest_id FROM {$this->tableName} WHERE review_img_id LIKE :id_prefix";
        $stmt = $this->conn->prepare($sql);
        $idPrefix = "RIMG{$year}{$month}%";
        $stmt->bindParam(':id_prefix', $idPrefix, PDO::PARAM_STR);
        $stmt->execute();

        $latestId = null;
        if ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $latestId = $row['latest_id'];
        }

        return $latestId;
    }

    public function addReviewImage($imageData)
    {
        $query = "INSERT INTO {$this->tableName} (review_img_id, review_id, review_img_path) VALUES (:reviewImgId, :reviewId, :reviewImgPath)";
        try {
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':reviewImgId', $imageData['review_img_id'], PDO::PARAM_STR);
            $stmt->bindParam(':reviewId', $imageData['review_id'], PDO::PARAM_STR);
            $stmt->bindParam(':reviewImgPath', $imageData['review_img_path'], PDO::PARAM_STR);

            return $stmt->execute();
        } catch (PDOException $ex) {
            error_log("Database Error: " . $ex->getMessage());
            return false;
        }
    }

    public function getImagesByReviewImgId($reviewId)
    {
        $query = "SELECT * FROM {$this->tableName} WHERE review_img_id = :review_img_id";
        try {
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':review_img_id', $reviewId, PDO::PARAM_STR);
            $stmt->execute();

            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $ex) {
            error_log("Database Error: " . $ex->getMessage());
            return [];
        }
    }

    public function getImagesByReviewId($reviewId)
    {
        $query = "SELECT * FROM {$this->tableName} WHERE review_id = :reviewId";
        try {
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':reviewId', $reviewId, PDO::PARAM_STR);
            $stmt->execute();

            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $ex) {
            error_log("Database Error: " . $ex->getMessage());
            return [];
        }
    }

    public function deleteImageByImageId($reviewImgId)
    {
        $query = "DELETE FROM {$this->tableName} WHERE review_img_id = :reviewImgId";
        try {
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':reviewImgId', $reviewImgId, PDO::PARAM_STR);
            // Execute and check success
            return $stmt->execute();
        } catch (PDOException $ex) {
            error_log("Database Error: " . $ex->getMessage());
            return false;
        }
    }

    public function deleteImagesByReviewId($reviewId)
{
    $query = "DELETE FROM {$this->tableName} WHERE review_id = :reviewId";

    try {
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':reviewId', $reviewId);
        return $stmt->execute();
    } catch (PDOException $ex) {
        error_log("Database Error: " . $ex->getMessage());
        return false;
    }
}

}
