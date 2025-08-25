<?php

require_once(__DIR__ . '/config.php');

class ProductImgDA
{
    private $conn;         // Database connection
    private $tableName = "product_img"; // Table name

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

    public function getLatestProductImgId()
    {
        $currentDate = new DateTime();
        $year = $currentDate->format('Y');
        $month = $currentDate->format('m');

        // Query to get the latest product ID (assuming product IDs are stored in the 'Product' table)
        $sql = "SELECT MAX(productImageId) AS latest_id FROM {$this->tableName} WHERE productImageId LIKE :id_prefix";
        $stmt = $this->conn->prepare($sql);
        $idPrefix = "PIMG{$year}{$month}%";
        $stmt->bindParam(':id_prefix', $idPrefix, PDO::PARAM_STR);
        $stmt->execute();

        $latestId = null;
        if ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $latestId = $row['latest_id'];
        }

        return $latestId;
    }

    public function addImage($imageData)
    {
        $query = "INSERT INTO {$this->tableName} (productImageId, imagePath, productId) VALUES (:productImageId, :imagePath, :productId)";
        try {
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':productImageId', $imageData['productImageId'], PDO::PARAM_STR);
            $stmt->bindParam(':imagePath', $imageData['imagePath'], PDO::PARAM_STR);
            $stmt->bindParam(':productId', $imageData['productId'], PDO::PARAM_STR);

            return $stmt->execute();
        } catch (PDOException $ex) {
            error_log("Database Error: " . $ex->getMessage());
            return false;
        }
    }

    public function getImagesByProductImgId($productImgId)
    {
        $query = "SELECT * FROM {$this->tableName} WHERE productImageId = :productImageId";
        try {
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':productImageId', $productImgId, PDO::PARAM_STR);
            $stmt->execute();

            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $ex) {
            error_log("Database Error: " . $ex->getMessage());
            return [];
        }
    }

    public function getImagesByProductId($productId)
    {
        $query = "SELECT * FROM {$this->tableName} WHERE productId = :productId";
        try {
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':productId', $productId, PDO::PARAM_STR);
            $stmt->execute();

            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $ex) {
            error_log("Database Error: " . $ex->getMessage());
            return [];
        }
    }

    public function deleteImageById($productImageID)
    {

        $query = "DELETE FROM {$this->tableName} WHERE productImageId = :productImageId";
        try {
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':productImageId', $productImageID, PDO::PARAM_STR);
            // Execute and check success
            $result = $stmt->execute();

            return $result;
        } catch (PDOException $ex) {
            error_log("Database Error: " . $ex->getMessage());
            return [];
        }
    }
}
