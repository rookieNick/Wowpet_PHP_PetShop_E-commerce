<?php
require_once(__DIR__ . '/config.php');

class RefundImgDA {
    private $conn;
    private $tableName = "refund_img";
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

    public function addRefundImage($refundImg) {
        try {
            // SQL query for inserting an image record
            $sql = "INSERT INTO refund_img (REFUNDIMAGEID, IMAGEPATH, REFUNDID) 
                    VALUES (:refundImageID, :imagePath, :refundID)";
    
            // Prepare the SQL statement
            $stmt = $this->conn->prepare($sql);
    
            // Bind the parameters from the provided $refundImg array
            $stmt->bindParam(':refundImageID', $refundImg['refundImageID'], PDO::PARAM_STR);
            $stmt->bindParam(':imagePath', $refundImg['imagePath'], PDO::PARAM_STR);
            $stmt->bindParam(':refundID', $refundImg['refundID'], PDO::PARAM_STR);
    
            // Execute the query
            return $stmt->execute(); // Returns true on success, false on failure
        } catch (PDOException $e) {
            // Handle database errors
            echo "Error: " . $e->getMessage();
            return false;
        }
    }
    

    public function getLatestRefundImageId() {
        try {
            // SQL query to get the latest refund image ID
            $sql = "SELECT REFUNDIMAGEID FROM refund_img ORDER BY REFUNDIMAGEID DESC LIMIT 1";
            
            // Prepare the SQL statement
            $stmt = $this->conn->prepare($sql);
            
            // Execute the query
            $stmt->execute();
            
            // Fetch the result
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($row) {
                // Get the REFUNDIMAGEID
                $latestRefundImageId = $row['REFUNDIMAGEID'];
                
                // Check if the ID follows the expected format (e.g., REFIMG2023120001)
                if (preg_match('/^REFIMG(\d{4})(\d{2})(\d{4})$/', $latestRefundImageId, $matches)) {
                    return $latestRefundImageId; // Return the ID if it matches the expected format
                } else {
                    // Return null if the ID does not match the expected format
                    return null;
                }
            } else {
                // If no records are found, return null (no previous IDs to increment)
                return null;
            }
        } catch (PDOException $e) {
            // Handle any database connection issues
            echo "Error: " . $e->getMessage();
            return null;
        }
    }

    public function getImagesByRefundID($refundID)
    {
        $query = "SELECT * FROM {$this->tableName} WHERE REFUNDID = :refundID";
        try {
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':refundID', $refundID, PDO::PARAM_STR);  // Corrected variable here
            $stmt->execute();
    
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $ex) {
            error_log("Database Error: " . $ex->getMessage());
            return [];
        }
    }
    
    
}

?>