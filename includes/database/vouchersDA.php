<?php

require_once(__DIR__ . '/config.php');

class VoucherDA {
    private $conn;         // Database connection
    private $tableName = "vouchers"; // Table name 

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
     * Fetches all vouchers.
     * 
     * @return array
     */
    public function getAllVouchers() {
        $query = "SELECT * FROM {$this->tableName}";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAllVouchersFiltered($searchBy = null, $sortBy = 'VOUCHER_ID', $sortOrder = 'ASC', $page = 1, $itemsPerPage = 10)
    {
        $query = "SELECT * FROM {$this->tableName}";
        $conditions = [];
        $params = [];

        // Add search conditions for each field
        if ($searchBy) {
            $fields = ['VOUCHER_ID', 'DISCOUNTPERCENT', 'DESCRIPTION', 'LIMITEDPRICE', 'POINTS_REQUIRED', 'CREATED_BY', 'CREATED_DATE'];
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

    public function getAllActiveVouchersFiltered($searchBy = null, $sortBy = 'VOUCHER_ID', $sortOrder = 'ASC', $page = 1, $itemsPerPage = 10)
    {
        $query = "SELECT * FROM {$this->tableName}";
        $conditions = [];
        $params = [];

        $conditions[] = 'status = 1';

        // Add search conditions for each field
        if ($searchBy) {
            $fields = ['VOUCHER_ID', 'DISCOUNTPERCENT', 'DESCRIPTION', 'LIMITEDPRICE', 'POINTS_REQUIRED', 'CREATED_BY', 'CREATED_DATE'];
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

    public function getTotalVouchers($searchBy = null)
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

    /**
     * Retrieve all vouchers or vouchers with a specific status.
     * 
     * @param mixed $status Filter by status (true/false) or fetch all if null.
     * @return array List of vouchers.
     */
    public function getAllVouchersByStatus($status = null)
    {
        $query = "SELECT * FROM {$this->tableName}";
        if (!is_null($status)) {
            $query .= " WHERE status = :status";
        }
        $query .= " ORDER BY voucher_id ASC";

        try {
            $stmt = $this->conn->prepare($query);
            if (!is_null($status)) {
                $stmt->bindParam(':status', $status, PDO::PARAM_BOOL);
            }
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC); // Fetch all as associative arrays
        } catch (PDOException $ex) {
            error_log("Database Error: " . $ex->getMessage());
            return [];
        }
    }

        /**
     * Retrieve all vouchers or vouchers with a id.
     * 
     * @return array List of vouchers.
     */
    public function getVoucherById($voucher_id = null) {
        $query = "SELECT * FROM {$this->tableName} WHERE voucher_id = :voucher_id";

        try {
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':voucher_id', $voucher_id, PDO::PARAM_STR);
            $stmt->execute();

            $results = $stmt->fetch(PDO::FETCH_ASSOC); // Fetch a single result as an associative array

            return $results;
        } catch (PDOException $ex) {
            error_log("Database Error: " . $ex->getMessage());
            return null;
        }
    }

    public function getVoucherByDate($date = null)
    {
        // Query to fetch voucher by date
        $query = "SELECT * FROM {$this->tableName} WHERE VALIDDATE = :date";

        try {
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':date', $date, PDO::PARAM_STR); // Use PDO::PARAM_STR for date
            $stmt->execute();

            // Fetch a single result as an associative array
            $results = $stmt->fetch(PDO::FETCH_ASSOC);

            return $results;
        } catch (PDOException $ex) {
            error_log("Database Error: " . $ex->getMessage());
            return null;
        }
    }

    /**
     * Add a new voucher.
     * 
     * @param array $data Associative array with voucher details.
     * @return bool True on success, false on failure.
     */
    public function addVoucher($data)
    {
        $query = "INSERT INTO {$this->tableName} (voucher_id, discountPercent, description, limitedPrice, points_Required, created_date, created_by, status)
                  VALUES (:voucher_id, :discountPercent, :description, :limitedPrice, :points_Required, :created_date, :created_by, :status)";
        try {
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':voucher_id', $data['voucher_id'], PDO::PARAM_STR);
            $stmt->bindParam(':discountPercent', $data['discountPercent'], PDO::PARAM_STR);
            $stmt->bindParam(':description', $data['description'], PDO::PARAM_STR);
            $stmt->bindParam(':limitedPrice', $data['limitedPrice'], PDO::PARAM_STR);
            $stmt->bindParam(':points_Required', $data['points_required'], PDO::PARAM_INT);
            $currentDate = date('Y-m-d H:i:s');
            $stmt->bindParam(':created_date', $currentDate, PDO::PARAM_STR);
            $stmt->bindParam(':created_by', $data['created_by'], PDO::PARAM_STR);
            $stmt->bindParam(':status', $data['status'], PDO::PARAM_BOOL);
            return $stmt->execute();
        } catch (PDOException $ex) {
            error_log("Database Error: " . $ex->getMessage());
            return false;
        }
    }

    /**
     * Update an existing voucher by ID.
     * 
     * @param int $id Voucher ID.
     * @param array $data Associative array with updated voucher details.
     * @return bool True on success, false on failure.
     */
    public function updateVoucher($id, $data)
    {
        $query = "UPDATE {$this->tableName}
                  SET discountPercent = :discountPercent, description = :description, limitedPrice = :limitedPrice, points_Required = :points_Required, created_date = :created_date, created_by = :created_by, status = :status
                  WHERE voucher_id = :voucher_id";
        try {
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':voucher_id', $id, PDO::PARAM_STR);
            $stmt->bindParam(':discountPercent', $data['discountPercent'], PDO::PARAM_STR);
            $stmt->bindParam(':description', $data['description'], PDO::PARAM_STR);
            $stmt->bindParam(':limitedPrice', $data['limitedPrice'], PDO::PARAM_STR);
            $stmt->bindParam(':points_Required', $data['pointsRequired'], PDO::PARAM_INT);
            date_default_timezone_set('Asia/Kuala_Lumpur');
            $currentDate = date('Y-m-d H:i:s');
            $stmt->bindParam(':created_date', $currentDate, PDO::PARAM_STR);
            $stmt->bindParam(':created_by', $data['created_by'], PDO::PARAM_STR);
            $stmt->bindParam(':status', $data['status'], PDO::PARAM_BOOL);
            return $stmt->execute();
        } catch (PDOException $ex) {
            error_log("Database Error: " . $ex->getMessage());
            return false;
        }
    }

    /**
     * Delete a voucher by ID.
     * 
     * @param int $id Voucher ID.
     * @return bool True on success, false on failure.
     */
    public function deleteVoucher($id)
    {
        $query = "DELETE FROM {$this->tableName} WHERE voucher_id = :voucher_id";
        try {
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':voucher_id', $id, PDO::PARAM_STR);
            return $stmt->execute();
        } catch (PDOException $ex) {
            error_log("Database Error: " . $ex->getMessage());
            return false;
        }
    }

    public function getLatestVoucherId() {
        $query = "SELECT voucher_id FROM {$this->tableName} ORDER BY voucher_id DESC LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['voucher_id'] ?? null;
    }

    public function setStatus($voucherId, $status) {
        $query = "UPDATE {$this->tableName} SET status = :status WHERE voucher_id = :voucher_id";

        try {
            // Prepare the query
            $stmt = $this->conn->prepare($query);
            
            // Bind the parameters
            $stmt->bindParam(':status', $status, PDO::PARAM_INT);
            $stmt->bindParam(':voucher_id', $voucherId, PDO::PARAM_STR);

            // Execute the statement
            $stmt->execute();

            // Check if any rows were affected (meaning the update was successful)
            if ($stmt->rowCount() > 0) {
                return true; // Successful update
            }

            return false; // No rows were affected (voucher was not updated)
        } catch (PDOException $ex) {
            // Log any database error
            error_log("Database Error: " . $ex->getMessage());
            return false; // Return false if there was an error
        }
    }
}
?>
