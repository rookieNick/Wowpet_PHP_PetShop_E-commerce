<?php
require_once(__DIR__ . '/config.php');

class refundDA {
    private $conn; // Database connection
    private $tableName = "refunds"; // Table name

    public function __construct() {
        $this->conn = $this->getDatabaseConnection();
    }

    /**
     * Use getDatabaseConnection from config.php to establish the connection.
     */
    private function getDatabaseConnection() {
        return getDatabaseConnection(); // Call the function from config.php
    }

    /**
     * Add a new refund record to the database.
     */
    public function addRefund($data) {
        try {
            // SQL query for inserting a refund record
            $sql = "INSERT INTO refunds     
                    (REFUNDID, ORDERID, REFUNDAMOUNT, REFUNDDATE, REASONFORREFUND, ACTIONMADEBY, REASONDESC)
                    VALUES 
                    (:refundID, :orderID, :refundAmount, CURRENT_TIMESTAMP, :reasonForRefund, :actionMadeBy, :reasonDesc)";
            
            // Prepare the SQL statement
            $stmt = $this->conn->prepare($sql);
            
            // Bind the parameters to the query using the array keys
            $stmt->bindParam(':refundID', $data['refundID'], PDO::PARAM_STR);
            $stmt->bindParam(':orderID', $data['orderID'], PDO::PARAM_STR);
            $stmt->bindParam(':refundAmount', $data['refundAmount'], PDO::PARAM_STR);
            $stmt->bindParam(':reasonForRefund', $data['reasonForRefund'], PDO::PARAM_STR);
            $stmt->bindParam(':actionMadeBy', $data['actionMadeBy'], PDO::PARAM_STR);
            $stmt->bindParam(':reasonDesc', $data['reasonDesc'], PDO::PARAM_STR);
            
            // Execute the query
            return $stmt->execute(); // Returns true on success, false on failure
        } catch (PDOException $e) {
            // Handle database errors
            echo "Error: " . $e->getMessage();
            return false;
        }
    }

    /**
     * Get the latest refund ID from the database.
     */
    public function getLatestRefundId() {
        try {
            $query = "SELECT REFUNDID FROM refunds ORDER BY REFUNDDATE DESC LIMIT 1";
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            $result = $stmt->fetch(PDO::FETCH_ASSOC);

            return $result ? $result['REFUNDID'] : null;
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
            return null;
        }
    }

    /**
     * Fetch all refunds from the database.
     */
    public function getAllRefunds() {
        try {
            $query = "SELECT * FROM refunds ORDER BY REFUNDDATE DESC";
            $stmt = $this->conn->prepare($query);
            $stmt->execute();

            return $stmt->fetchAll(PDO::FETCH_ASSOC); // Return all refunds
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
            return [];
        }
    }

    /**
     * Fetch refunds by a specific order ID.
     */
    public function getRefundsByOrderId($orderID) {
        try {
            $query = "SELECT * FROM refunds WHERE ORDERID = :orderID ORDER BY REFUNDDATE DESC";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':orderID', $orderID, PDO::PARAM_STR);
            $stmt->execute();

            return $stmt->fetchAll(PDO::FETCH_ASSOC); // Return refunds for the specific order ID
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
            return [];
        }
    }
}
?>
