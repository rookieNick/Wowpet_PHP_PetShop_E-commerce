<?php
require_once(__DIR__ . '/config.php');
require_once(__DIR__ . '/../utilities/generateOrderId.php');
class OrderDA
{
    private $conn;         // Database connection
    private $tableName = "orders"; // Table name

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
     * Fetches all orders.
     * 
     * @return array
     */
    public function getTotalOrder($searchBy = null)
    {
        $query = "SELECT COUNT(*) AS total FROM {$this->tableName}";
        $conditions = [];
        $params = [];

        if ($searchBy) {
            $conditions[] = "LOWER(NAME) LIKE :searchBy";
            $params[':searchBy'] = '%' . strtolower($searchBy) . '%';
        }

        if (!empty($conditions)) {
            $query .= " WHERE " . implode(" AND ", $conditions);
        }

        try {
            $stmt = $this->conn->prepare($query);
            foreach ($params as $key => $value) {
                $stmt->bindValue($key, $value, is_numeric($value) ? PDO::PARAM_INT : PDO::PARAM_STR);
            }
            $stmt->execute();

            $result = $stmt->fetch(PDO::FETCH_ASSOC);

            return $result['total'];
        } catch (PDOException $ex) {
            error_log("Database Error: " . $ex->getMessage());
            return 0; // Return 0 if there is a database error
        }
    }



    public function getAllOrder($searchBy = null, $sortBy = 'ORDERID', $sortOrder = 'ASC', $page = 1, $itemsPerPage = 10)
    {
        $query = "SELECT * FROM {$this->tableName}";
        $conditions = [];
        $params = [];

        // Add search conditions for each field
        if ($searchBy) {
            $fields = ['ORDERID', 'SHIPPINGADDRESS', 'STATUS', 'ACCOUNTID', 'ORDERDATE', 'COMPLETIONDATE', 'TOTALAMOUNT'];
            $searchConditions = [];
            foreach ($fields as $field) {
                $searchConditions[] = "LOWER($field) LIKE :searchBy";
            }
            $conditions[] = '(' . implode(' OR ', $searchConditions) . ')';
            $params[':searchBy'] = '%' . strtolower($searchBy) . '%';
        }

        if (!empty($conditions)) {
            $query .= " WHERE " . implode(" AND ", $conditions);
        }

        $query .= " ORDER BY $sortBy $sortOrder";

        // Calculate the offset and append it directly to the query
        $offset = ($page - 1) * $itemsPerPage;
        $query .= " LIMIT $itemsPerPage OFFSET $offset";

        try {
            $stmt = $this->conn->prepare($query);
            foreach ($params as $key => $value) {
                $stmt->bindValue($key, $value);
            }
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $ex) {
            error_log("Database Error: " . $ex->getMessage());
            return [];
        }
    }






    /** use in orderDetails.php
     * Fetches orders by a specific order ID.
     * 
     * @param string $orderId
     * @return array
     */
    public function getOrdersByOrderId($orderId)
    {
        // Query to fetch order details along with product and user information
        $query = "
            SELECT * FROM 
                {$this->tableName} 
            WHERE ORDERID = :id
        ";

        try {
            $stmt = $this->conn->prepare($query);
            // Use PDO::PARAM_STR for string-type ORDERID
            $stmt->bindParam(':id', $orderId, PDO::PARAM_STR);
            $stmt->execute();
            // Fetch the rows as an associative array
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $ex) {
            throw new Exception("Error fetching order by order ID: " . $ex->getMessage());
        }
    }


    public function getOrdersByAccountId($accountId)
    {
        $query = "
        SELECT* FROM 
            {$this->tableName} 
        WHERE 
            ACCOUNTID = :accountId
    ";

        try {
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':accountId', $accountId, PDO::PARAM_STR);
            $stmt->execute();
            $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

            // Debug output
            error_log(print_r($result, true));
            return $result;
        } catch (PDOException $e) {
            error_log("Database error: " . $e->getMessage());
            return [];
        }
    }

    public function getLatestOrderId()
    {
        $query = "SELECT ORDERID FROM {$this->tableName} ORDER BY ORDERID DESC LIMIT 1";

        try {
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            $result = $stmt->fetch(PDO::FETCH_ASSOC);

            return $result['ORDERID'] ?? null; // Return the latest order ID or null if not found
        } catch (PDOException $e) {
            error_log("Database error: " . $e->getMessage());
            return null;
        }
    }


    /**
     * Fetches orders by status.
     * 
     * @param string $status
     * @return array
     */
    public function getOrderStatus($orderID)
    {
        // SQL query to fetch the current status of the order
        $query = "SELECT status FROM {$this->tableName} WHERE orderid = ?";

        // Prepare the statement
        $stmt = $this->conn->prepare($query);

        // Bind the order ID parameter to the query
        $stmt->bindParam(1, $orderID, PDO::PARAM_STR);

        // Execute the query
        $stmt->execute();

        // Fetch the result
        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        // Check if we found the order
        if ($result) {
            return $result['status'];  // Return the current status
        } else {
            return null;  // Order not found
        }
    }

    /**
     * Adds a new order.
     * 
     * @param array $order
     * @throws PDOException
     */



    public function addOrder($order)
    {
        // Generate the Order ID
        $orderId = generateOrderId();

        // Insert into the `orders` table
        $queryOrders = "INSERT INTO {$this->tableName} 
                     (ORDERID, SHIPPINGADDRESS, STATUS, ACCOUNTID, ORDERDATE, COMPLETIONDATE, TOTALAMOUNT) 
                     VALUES (:ORDERID, :SHIPPINGADDRESS, :STATUS, :ACCOUNTID, :ORDERDATE, :COMPLETIONDATE, :TOTALAMOUNT)";

        try {
            // Prepare the query
            $stmt = $this->conn->prepare($queryOrders);

            // Bind parameters
            $stmt->bindParam(':ORDERID', $orderId, PDO::PARAM_STR);
            $stmt->bindParam(':SHIPPINGADDRESS', $order['SHIPPINGADDRESS'], PDO::PARAM_STR);
            $stmt->bindParam(':STATUS', $order['STATUS'], PDO::PARAM_STR);
            $stmt->bindParam(':ACCOUNTID', $order['ACCOUNTID'], PDO::PARAM_STR);
            $stmt->bindParam(':ORDERDATE', $order['ORDERDATE'], PDO::PARAM_STR);
            $stmt->bindParam(':COMPLETIONDATE', $order['COMPLETIONDATE'], PDO::PARAM_STR);
            $stmt->bindParam(':TOTALAMOUNT', $order['TOTALAMOUNT'], PDO::PARAM_STR); // Use PDO::PARAM_STR for decimal type

            // Execute the statement
            $stmt->execute();

            // Return the generated Order ID
            return $orderId;
        } catch (PDOException $e) {
            // Log the error and return false
            error_log("Error adding order: " . $e->getMessage());
            return false;  // Indicate failure in order addition
        }
    }




    /**
     * Updates an existing order.
     * 
     * @param array $order
     * @throws PDOException
     */
    public function updateOrderStatus($order)
    {
        if (empty($order['ORDERID']) || empty($order['STATUS'])) {
            echo "Invalid order data.";
            return false;
        }

        // SQL query to update the status of the order
        $query = "UPDATE {$this->tableName} 
                  SET STATUS = ? 
                  WHERE ORDERID = ?";

        // Prepare the query and bind the parameters
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $order['STATUS'], PDO::PARAM_STR);
        $stmt->bindParam(2, $order['ORDERID'], PDO::PARAM_STR); // Ensure ORDERID is a string if it's a varchar

        // Execute the query and return success/failure
        $result = $stmt->execute();

        if ($result) {
            echo "Order status updated successfully.";
            return true;
        } else {
            echo "Failed to update order status.";
            return false;
        }
    }


    public function makeOrderPayment($order)
    {
        if (empty($order['ORDERID']) || empty($order['STATUS'])) {
            echo "Invalid order data.";
            return false;
        }

        // Check if COMPLETIONDATE is provided, else use the current date/time
        $completionDate = isset($order['COMPLETIONDATE']) ? $order['COMPLETIONDATE'] : date('Y-m-d H:i:s');

        // SQL query to update the status of the order and set the completion date
        $query = "UPDATE {$this->tableName} 
              SET STATUS = ?, COMPLETIONDATE = ?, TOTALAMOUNT = ? 
              WHERE ORDERID = ?";

        // Prepare the query and bind the parameters
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $order['STATUS'], PDO::PARAM_STR);
        $stmt->bindParam(2, $completionDate, PDO::PARAM_STR); // Bind the completion date
        $stmt->bindParam(3, $order['TOTALAMOUNT'], PDO::PARAM_STR);
        $stmt->bindParam(4, $order['ORDERID'], PDO::PARAM_STR); // Ensure ORDERID is a string if it's a varchar

        // Execute the query and return success/failure
        $result = $stmt->execute();

        if ($result) {
            echo "Order status and completion date updated successfully.";
            return true;
        } else {
            echo "Failed to update order status and completion date.";
            return false;
        }
    }




    /**
     * Deletes an order by ID.
     * 
     * @param string $orderId
     * @throws PDOException
     */
    public function deleteOrderProducts($orderID, $productIDs)
    {
        try {
            // Begin transaction to ensure atomic operation
            $this->conn->beginTransaction();

            // Step 1: Delete specific products associated with the order
            $placeholders = implode(',', array_fill(0, count($productIDs), '?'));
            $deleteProductsQuery = "
            DELETE FROM order_products 
            WHERE orderID = :orderID 
            AND productID IN ($placeholders)"; // Use placeholders directly in the query

            $stmt = $this->conn->prepare($deleteProductsQuery);

            // Bind parameters: orderID first
            $stmt->bindParam(1, $orderID, PDO::PARAM_STR);

            // Bind the productIDs
            foreach ($productIDs as $index => $productID) {
                $stmt->bindValue($index + 2, $productID, PDO::PARAM_STR); // Bind productIDs dynamically
            }

            // Execute the query to delete specific products
            $stmt->execute();

            // Step 2: Check if any rows remain for the given orderID (based on order_products table)
            $checkRemainingQuery = "
            SELECT COUNT(*) as remainingCount 
            FROM order_products 
            WHERE orderID = :orderID"; // Check from order_products table

            $checkStmt = $this->conn->prepare($checkRemainingQuery);
            $checkStmt->bindParam(':orderID', $orderID, PDO::PARAM_STR);
            $checkStmt->execute();

            $result = $checkStmt->fetch(PDO::FETCH_ASSOC);

            // Step 3: If no products remain for the orderID, delete the order entry
            if ($result['remainingCount'] == 0) {
                $deleteOrderQuery = "DELETE FROM orders WHERE orderID = :orderID";
                $deleteOrderStmt = $this->conn->prepare($deleteOrderQuery);
                $deleteOrderStmt->bindParam(':orderID', $orderID, PDO::PARAM_STR);
                $deleteOrderStmt->execute();
            }

            // Commit the transaction
            $this->conn->commit();
            return true;
        } catch (PDOException $e) {
            // Rollback in case of error
            $this->conn->rollBack();
            error_log("Delete order products failed: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Calculates the total price of a list of orders.
     * 
     * @param array $orders
     * @param callable $getProductPrice
     * @return float
     */
    public function calculateTotalPrice($qty, $price)
    {
        $totalPrice = 0;
        $totalPrice += (float)$qty * (float)$price; // Add to the subtotal

        return $totalPrice;
    }

    /**
     * Executes a query within a transaction.
     * 
     * @param string $query
     * @param array $params
     * @throws PDOException
     */
    private function executeTransaction($query, array $params)
    {
        try {
            $this->conn->beginTransaction();
            $stmt = $this->conn->prepare($query);
            $stmt->execute($params);
            $this->conn->commit();
        } catch (PDOException $e) {
            $this->conn->rollBack();
            throw $e;
        }
    }

    /**
     * Destructor to close the database connection.
     */
    public function __destruct()
    {
        $this->conn = null;
    }

    public function getMonthlySales($year) {
        $query = "SELECT MONTH(STR_TO_DATE(ORDERDATE, '%d-%m-%Y %H:%i:%s')) AS month, 
                         SUM(IFNULL(TOTALAMOUNT, 0)) AS total_sales
                  FROM {$this->tableName}
                  WHERE YEAR(STR_TO_DATE(ORDERDATE, '%d-%m-%Y %H:%i:%s')) = :year
                  GROUP BY MONTH(STR_TO_DATE(ORDERDATE, '%d-%m-%Y %H:%i:%s'))
                  ORDER BY month";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindValue(':year', $year);
    
        try {
            $stmt->execute();
            $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            error_log("Fetched Results: " . print_r($results, true)); // Debug log for data
    
            // If no data is returned, initialize the result with zero sales for each month
            if (empty($results)) {
                return array_fill(0, 12, ['month' => 0, 'total_sales' => 0]);
            }
    
            return $results;
            
        } catch (PDOException $ex) {
            error_log("Database Error: " . $ex->getMessage());
            return [];
        }
    }
}
