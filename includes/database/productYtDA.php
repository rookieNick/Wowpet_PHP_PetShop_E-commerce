<?php

require_once(__DIR__ . '/config.php');

class ProductYtDA
{
    private $conn;         // Database connection
    private $tableName = "product_yt"; // Updated table name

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

    /**
     * Get the latest YouTube product link by ID, with a prefix based on the current date.
     */
    public function getLatestProductYtId()
    {
        $currentDate = new DateTime();
        $year = $currentDate->format('Y');
        $month = $currentDate->format('m');

        // Query to get the latest product_yt_id (assuming product_yt_id is stored in the 'productyt' table)
        $sql = "SELECT MAX(product_yt_id) AS latest_id FROM {$this->tableName} WHERE product_yt_id LIKE :id_prefix";
        $stmt = $this->conn->prepare($sql);
        $idPrefix = "PYT{$year}{$month}%";
        $stmt->bindParam(':id_prefix', $idPrefix, PDO::PARAM_STR);
        $stmt->execute();

        $latestId = null;
        if ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $latestId = $row['latest_id'];
        }

        return $latestId;
    }

    /**
     * Add a new YouTube product link record.
     */
    public function addProductYtLink($productData)
    {
        $query = "INSERT INTO {$this->tableName} (product_yt_id, prod_yt_link, product_id) VALUES (:product_yt_id, :prod_yt_link, :product_id)";
        try {
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':product_yt_id', $productData['product_yt_id'], PDO::PARAM_STR);
            $stmt->bindParam(':prod_yt_link', $productData['prod_yt_link'], PDO::PARAM_STR);
            $stmt->bindParam(':product_id', $productData['product_id'], PDO::PARAM_STR);

            return $stmt->execute();
        } catch (PDOException $ex) {
            error_log("Database Error: " . $ex->getMessage());
            return false;
        }
    }


    public function updateProductYtLink($productData)
    {
        // SQL query to update the YouTube link for a given productyt_id
        $query = "UPDATE {$this->tableName} 
              SET prod_yt_link = :prod_yt_link, product_id = :product_id 
              WHERE product_yt_id = :product_yt_id";

        try {
            // Prepare the statement
            $stmt = $this->conn->prepare($query);

            // Bind parameters to the SQL query
            $stmt->bindParam(':product_yt_id', $productData['product_yt_id'], PDO::PARAM_STR);
            $stmt->bindParam(':prod_yt_link', $productData['prod_yt_link'], PDO::PARAM_STR);
            $stmt->bindParam(':product_id', $productData['product_id'], PDO::PARAM_STR);

            // Execute the query and return the result (true/false)
            return $stmt->execute();
        } catch (PDOException $ex) {
            // Log error in case of an exception
            error_log("Database Error: " . $ex->getMessage());
            return false;
        }
    }


    /**
     * Get a YouTube link by product_yt_id.
     */
    public function getProductYtLinkById($productytId)
    {
        $query = "SELECT * FROM {$this->tableName} WHERE product_yt_id = :product_yt_id";
        try {
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':product_yt_id', $productytId, PDO::PARAM_STR);
            $stmt->execute();

            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $ex) {
            error_log("Database Error: " . $ex->getMessage());
            return [];
        }
    }

    /**
     * Get all YouTube links associated with a specific product_id.
     */
    public function getProductYtLinksByProductId($productId)
    {
        $query = "SELECT * FROM {$this->tableName} WHERE product_id = :product_id";
        try {
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':product_id', $productId, PDO::PARAM_STR);
            $stmt->execute();

            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $ex) {
            error_log("Database Error: " . $ex->getMessage());
            return [];
        }
    }

    /**
     * Delete a YouTube link by product_yt_id.
     */
    public function deleteProductYtLinkById($productytId)
    {
        $query = "DELETE FROM {$this->tableName} WHERE product_yt_id = :product_yt_id";
        try {
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':product_yt_id', $productytId, PDO::PARAM_STR);
            $result = $stmt->execute();

            return $result;
        } catch (PDOException $ex) {
            error_log("Database Error: " . $ex->getMessage());
            return false;
        }
    }
}
