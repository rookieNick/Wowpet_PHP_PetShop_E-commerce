<?php

class GenerateUserVoucherId {
    private $conn;
    private $tableName = "user_vouchers"; // Table name 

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

    // Function to generate a unique user_voucher_id
    public function generateUserVoucherId($userId)
    {
        // Query to get the latest user_voucher_id for the given userId
        $query = "
            SELECT user_voucher_id 
            FROM {$this->tableName}
            WHERE user_id = :userId 
            ORDER BY user_voucher_id DESC 
            LIMIT 1
        ";

        try {
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':userId', $userId, PDO::PARAM_INT);
            $stmt->execute();
            $latestId = $stmt->fetchColumn();

            // Extract the numeric part and increment it
            if ($latestId) {
                $lastNumber = (int)substr($latestId, strlen($userId) + 1);
                $newNumber = str_pad($lastNumber + 1, 3, '0', STR_PAD_LEFT);
            } else {
                $newNumber = '001'; // First voucher for the user
            }

            // Combine userId and new number
            return $userId . 'V' . $newNumber;
        } catch (PDOException $ex) {
            // Log the error or handle it as needed
            error_log("Database Error: " . $ex->getMessage());
            return $userId . 'V001'; // Default fallback ID
        }
    }
}
?>