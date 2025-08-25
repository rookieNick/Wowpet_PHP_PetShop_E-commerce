<?php
require_once(__DIR__ . '/config.php');
require_once(__DIR__ . '/../utilities/generateOrderLineId.php');

class OrderLineDA
{
    private $conn; // Database connection
    private $tableName = "orderline"; // Table name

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
     * Fetch the latest OrderLineID for a given OrderID.
     *
     * @param string $orderId The OrderID for which to fetch the latest OrderLineID.
     * @return string|null The latest OrderLineID or null if none exist.
     */
    public function getLatestOrderLineId()
{
    $query = "SELECT ORDERLINEID 
              FROM {$this->tableName} 
              ORDER BY ORDERLINEID DESC 
              LIMIT 1";

    try {
        $stmt = $this->conn->prepare($query);
        $stmt->execute();

        // Fetch the result
        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        return $result ? $result['ORDERLINEID'] : null; // Return the latest ORDERLINEID or null
    } catch (PDOException $e) {
        error_log("Error fetching latest global OrderLineID: " . $e->getMessage());
        return null; // Return null on error
    }
}


    public function getOrderLineByOrderId($orderId)
    {
        $query = "SELECT ORDERLINEID, ORDERID, PRODUCTID, PRODUCTQTY, SUBTOTAL 
                  FROM orderline 
                  WHERE ORDERID = ?";

        try {
            $stmt = $this->conn->prepare($query);
            $stmt->execute([$orderId]);

            // Fetch all results
            $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

            return $result ?: null; // Return the array of order lines or null if none found
        } catch (PDOException $e) {
            error_log("Error fetching order lines by ORDERID: " . $e->getMessage());
            return null; // Return null on error
        }
    }

    public function addOrderLine($orderLine) {
        $sql = "INSERT INTO orderline (ORDERLINEID, ORDERID, PRODUCTID, PRODUCTQTY, SUBTOTAL)
                VALUES (:ORDERLINEID, :ORDERID, :PRODUCTID, :PRODUCTQTY, :SUBTOTAL)";

        try {
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':ORDERLINEID', $orderLine['ORDERLINEID'], PDO::PARAM_STR);
            $stmt->bindParam(':ORDERID', $orderLine['ORDERID'], PDO::PARAM_STR);
            $stmt->bindParam(':PRODUCTID', $orderLine['PRODUCTID'], PDO::PARAM_STR);
            $stmt->bindParam(':PRODUCTQTY', $orderLine['PRODUCTQTY'], PDO::PARAM_INT);
            $stmt->bindParam(':SUBTOTAL', $orderLine['SUBTOTAL'], PDO::PARAM_STR);

            if ($stmt->execute()) {
                return $orderLine['ORDERLINEID']; // Return the ID of the added order line
            }
        } catch (PDOException $e) {
            // Log or handle the error as needed
            error_log("Failed to add order line: " . $e->getMessage());
        }

        return false; // Return false if insertion fails
    }

    // sales report and home used
    public function getOrderlinesByStatusAndDateRange($orderStatus = 'Paid', $startDate = null, $endDate = null, $page = null, $itemsPerPage = null) {
        $query = "SELECT 
                    ol.ORDERLINEID, 
                    ol.ORDERID, 
                    ol.PRODUCTID, 
                    ol.PRODUCTQTY, 
                    ol.SUBTOTAL
                FROM 
                    orderline ol
                JOIN 
                    orders o ON ol.ORDERID = o.ORDERID
                WHERE 
                    o.STATUS = :orderStatus";

        $params = [':orderStatus' => $orderStatus];

        // Add date range filtering if both dates are provided
        if ($startDate && $endDate) {
            $query .= " AND (o.COMPLETIONDATE BETWEEN :startDate AND :endDate)";
            $params[':startDate'] = $startDate;
            $params[':endDate'] = $endDate;
        } elseif ($startDate) {
            // If only startDate is provided
            $query .= " AND o.COMPLETIONDATE >= :startDate";
            $params[':startDate'] = $startDate;
        } elseif ($endDate) {
            // If only endDate is provided
            $query .= " AND o.COMPLETIONDATE <= :endDate";
            $params[':endDate'] = $endDate;
        }

        // Add pagination if both $page and $itemsPerPage are provided
        if ($page !== null && $itemsPerPage !== null) {
            $offset = ($page - 1) * $itemsPerPage;
            $query .= " LIMIT :itemsPerPage OFFSET :offset";
            $params[':itemsPerPage'] = (int)$itemsPerPage;
            $params[':offset'] = (int)$offset;
        }

        try {
            $stmt = $this->conn->prepare($query);
            foreach ($params as $key => $value) {
                $stmt->bindValue($key, $value, is_int($value) ? PDO::PARAM_INT : PDO::PARAM_STR);
            }
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $ex) {
            error_log("Database Error: " . $ex->getMessage());
            return [];
        }
    }

}
?>
