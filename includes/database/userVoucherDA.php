<?php

require_once(__DIR__ . '/config.php');
require_once(__DIR__ . '/../../includes/utilities/generateUserVoucherId.php');


class UserVoucherDA {
    private $conn;         // Database connection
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

    /**
     * Fetches all vouchers.
     * 
     * @return array
     */
    public function getAllUserVouchers() {
        $query = "SELECT * FROM {$this->tableName}";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    //0 for haven't redeem, 1 for already redeem
    public function getAllUserVouchersFiltered($is_redeemed = null, $searchBy = null, $sortBy = 'expiry_date', $sortOrder = 'DESC', $page = 1, $itemsPerPage = 5, $user_id = null)
    {
        $query = "
            SELECT 
                uv.user_voucher_id, 
                uv.user_id, 
                uv.voucher_id, 
                uv.expiry_date, 
                uv.is_redeemed, 
                uv.redeemed_date,
                uv.orderID, 
                v.discountPercent, 
                v.description, 
                v.limitedPrice, 
                v.points_required, 
                v.created_by, 
                v.created_date
            FROM 
                user_vouchers uv
            JOIN 
                vouchers v ON uv.voucher_id = v.voucher_id
        ";
    
        $conditions = [];
        $params = [];
    
        // Add search conditions for fields from both tables
        if ($searchBy) {
            $fields = [
                'uv.expiry_date', // From user_vouchers
                'v.discountPercent', // From vouchers
                'v.description', // From vouchers
                'v.limitedPrice' // From vouchers
            ];
    
            $searchConditions = [];
            foreach ($fields as $field) {
                $searchConditions[] = "LOWER($field) LIKE :searchBy";
            }
    
            $conditions[] = '(' . implode(' OR ', $searchConditions) . ')';
            $params[':searchBy'] = '%' . strtolower($searchBy) . '%';
        }

        if(!empty($user_id)) {
            $conditions[] = "uv.user_id = :user_id";
            $params[':user_id'] = $user_id;
        }

        //0 also consider as empty
        if($is_redeemed !== null) {
            $conditions[] = "uv.is_redeemed = :is_redeemed";
            $params[':is_redeemed'] = $is_redeemed;
        }

        // Add conditions to the query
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

    public function getAllAvailableUserVouchersFiltered($is_redeemed = null, $searchBy = null, $sortBy = 'expiry_date', $sortOrder = 'DESC', $page = 1, $itemsPerPage = 5, $user_id = null) {
        $query = "
            SELECT 
                uv.user_voucher_id, 
                uv.user_id, 
                uv.voucher_id, 
                uv.expiry_date, 
                uv.is_redeemed, 
                uv.redeemed_date,
                uv.orderID, 
                v.discountPercent, 
                v.description, 
                v.limitedPrice, 
                v.points_required, 
                v.created_by, 
                v.created_date
            FROM 
                user_vouchers uv
            JOIN 
                vouchers v ON uv.voucher_id = v.voucher_id
        ";

        $conditions = [];
        $params = [];

        // Add search conditions for fields from both tables
        if ($searchBy) {
            $fields = [
                'uv.expiry_date', // From user_vouchers
                'v.discountPercent', // From vouchers
                'v.description', // From vouchers
                'v.limitedPrice' // From vouchers
            ];

            $searchConditions = [];
            foreach ($fields as $field) {
                $searchConditions[] = "LOWER($field) LIKE :searchBy";
            }

            $conditions[] = '(' . implode(' OR ', $searchConditions) . ')';
            $params[':searchBy'] = '%' . strtolower($searchBy) . '%';
        }

        if (!empty($user_id)) {
            $conditions[] = "uv.user_id = :user_id";
            $params[':user_id'] = $user_id;
        }

        // 0 also considered as empty
        if ($is_redeemed !== null) {
            $conditions[] = "uv.is_redeemed = :is_redeemed";
            $params[':is_redeemed'] = $is_redeemed;
        }

        // Filter for expired vouchers
        $conditions[] = "uv.expiry_date >= :today";
        $params[':today'] = date('Y-m-d'); // Get today's date in 'Y-m-d' format

        // Add conditions to the query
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

    
    public function getVoucherInfoByUVId($user_voucher_id, $is_redeemed = null) {
        $query = "
            SELECT 
                uv.user_voucher_id, 
                uv.user_id, 
                uv.voucher_id, 
                uv.expiry_date, 
                uv.is_redeemed, 
                uv.redeemed_date,
                uv.orderID, 
                v.discountPercent, 
                v.description, 
                v.limitedPrice, 
                v.points_required, 
                v.created_by, 
                v.created_date
            FROM 
                user_vouchers uv
            JOIN 
                vouchers v ON uv.voucher_id = v.voucher_id
            WHERE 
                uv.user_voucher_id = :user_voucher_id
        ";

        $params = [
            ':user_voucher_id' => $user_voucher_id
        ];

        if ($is_redeemed !== null) {
            $query .= " AND uv.is_redeemed = :is_redeemed";
            $params[':is_redeemed'] = $is_redeemed;
        }

        try {
            $stmt = $this->conn->prepare($query);
            foreach ($params as $key => $value) {
                $stmt->bindValue($key, $value);
            }
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC); // Fetch a single voucher
        } catch (PDOException $ex) {
            error_log("Database Error: " . $ex->getMessage());
            return null;
        }
    }

    public function getVouchersByOrderId($orderID) {
        $query = "
            SELECT 
                uv.user_voucher_id, 
                uv.user_id, 
                uv.voucher_id, 
                uv.expiry_date, 
                uv.is_redeemed, 
                uv.redeemed_date, 
                uv.orderID, 
                v.discountPercent, 
                v.description, 
                v.limitedPrice, 
                v.points_required, 
                v.created_by, 
                v.created_date
            FROM 
                user_vouchers uv
            JOIN 
                vouchers v ON uv.voucher_id = v.voucher_id
            WHERE 
                uv.orderID = :orderID
        ";

        $params = [
            ':orderID' => $orderID
        ];

        try {
            $stmt = $this->conn->prepare($query);
            foreach ($params as $key => $value) {
                $stmt->bindValue($key, $value);
            }
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC); // Fetch all vouchers associated with the order
        } catch (PDOException $ex) {
            error_log("Database Error: " . $ex->getMessage());
            return [];
        }
    }



    public function getTotalUserVouchers($searchBy = null, $user_id = null, $is_redeemed = null) {
        $query = "SELECT COUNT(*) AS total FROM {$this->tableName}";
        $conditions = [];
        $params = [];

        if ($searchBy) {
            $conditions[] = "LOWER(NAME) LIKE :searchBy";
            $params[':searchBy'] = '%' . strtolower($searchBy) . '%';
        }

        if (!is_null($user_id)) {
            $conditions[] = "user_id = :user_id";
            $params[':user_id'] = $user_id;
        }

        if ($is_redeemed !== null) {
            $conditions[] = "is_redeemed = :is_redeemed";
            $params[':is_redeemed'] = $is_redeemed;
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
    public function getAllVouchersByIsRedeemed($isRedeemed = null)
    {
        $query = "SELECT * FROM {$this->tableName}";
        if (!is_null($isRedeemed)) {
            $query .= " WHERE is_Redeemed = :isRedeemed";
        }
        $query .= " ORDER BY user_voucher_id ASC";

        try {
            $stmt = $this->conn->prepare($query);
            if (!is_null($isRedeemed)) {
                //stored as integer 0 or 1
                $stmt->bindParam(':isRedeemed', (int)$isRedeemed, PDO::PARAM_INT);
            }
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC); // Fetch all as associative arrays
        } catch (PDOException $ex) {
            return [];
        }
    }

        /**
     * Retrieve all vouchers or vouchers with a id.
     * 
     * @return array List of vouchers.
     */
    public function getUserVoucherById($user_voucher_id = null)
    {
        $query = "SELECT * FROM {$this->tableName} WHERE user_voucher_id = :user_voucher_id";

        try {
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':user_voucher_id', $user_voucher_id);
            $stmt->execute();

            $results = $stmt->fetch(PDO::FETCH_ASSOC); // Fetch a single result as an associative array

            return $results;
        } catch (PDOException $ex) {
            return null;
        }
    }

    public function getUserVoucherByUserIdandVoucherId($user_id,$voucher_id)
    {
        $query = "SELECT * FROM {$this->tableName} WHERE user_id = :user_id AND voucher_id = :voucher_id";

        try {
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':user_id', $user_id);
            $stmt->bindParam(':voucher_id', $voucher_id);
            $stmt->execute();

            $results = $stmt->fetch(PDO::FETCH_ASSOC); // Fetch a single result as an associative array

            return $results;
        } catch (PDOException $ex) {
            return null;
        }
    }

    public function getVoucherByExpiryDate($date = null)
    {
        // Query to fetch voucher by date
        $query = "SELECT * FROM {$this->tableName} WHERE EXPIRY_DATE = :date";

        try {
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':date', $date, PDO::PARAM_STR); // Use PDO::PARAM_STR for date
            $stmt->execute();

            // Fetch a single result as an associative array
            $results = $stmt->fetch(PDO::FETCH_ASSOC);

            return $results;
        } catch (PDOException $ex) {
            return null;
        }
    }

    public function addUserVoucher($userId, $voucherId, $expiryDays = 7) {
        $generateUserVoucherId = new GenerateUserVoucherId();
        $userVoucherId = $generateUserVoucherId->generateUserVoucherId($userId);
    
        // Define the query to insert a new voucher
        $query = "
            INSERT INTO user_vouchers (
                user_voucher_id, user_id, voucher_id, purchase_date, expiry_date, is_redeemed, redeemed_date
            ) VALUES (
                :user_voucher_id, :userId, :voucherId, :purchaseDate, :expiryDate, :isRedeemed, :redeemedDate
            )
        ";
    
        try {
            $stmt = $this->conn->prepare($query);
    
            // Calculate the dates
            $purchaseDate = date('Y-m-d H:i:s'); // Current timestamp
            $expiryDate = date('Y-m-d', strtotime("+$expiryDays days")); // Expiry date after 7 days
    
            // Bind parameters
            $stmt->bindParam(':user_voucher_id', $userVoucherId, PDO::PARAM_STR);
            $stmt->bindParam(':userId', $userId, PDO::PARAM_STR);
            $stmt->bindParam(':voucherId', $voucherId, PDO::PARAM_STR);
            $stmt->bindParam(':purchaseDate', $purchaseDate, PDO::PARAM_STR);
            $stmt->bindParam(':expiryDate', $expiryDate, PDO::PARAM_STR);
            $stmt->bindValue(':isRedeemed', 0, PDO::PARAM_INT); // Default is_redeemed = 0
            $stmt->bindValue(':redeemedDate', null, PDO::PARAM_NULL); // Default redeemed_date = NULL
    
            // Execute the statement
            $stmt->execute();
    
            // Return true if the voucher was successfully added
            return $stmt->rowCount() > 0;
        } catch (PDOException $ex) {
            // Log the error or handle it as needed
            error_log("Database Error: " . $ex->getMessage());
            return false;
        }
    }

    public function deleteUserVoucherById($userVoucherid = null, $isUsed = false) {
        if($isUsed){
            date_default_timezone_set('Asia/Kuala_Lumpur');
            $redeemedDate = date('Y-m-d H:i:s'); // Current date in timestamp format
        }
        else{
            $redeemedDate = null;
        }
        $query = "UPDATE {$this->tableName} 
                  SET is_redeemed = 1, redeemed_date = :redeemedDate 
                  WHERE user_voucher_id = :userVoucherid";
        try {
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':redeemedDate', $redeemedDate);
            $stmt->bindParam(':userVoucherid', $userVoucherid);
            $stmt->execute();
            return $stmt->rowCount() > 0;
        } catch (PDOException $ex) {
            // Log the error or handle it as needed
            error_log("Database Error: " . $ex->getMessage());
            return false;
        }
    }

    public function setOrderIdByUserVoucherId($user_voucher_id, $orderID) {
        $query = "
            UPDATE 
                user_vouchers
            SET 
                orderID = :orderID
            WHERE 
                user_voucher_id = :user_voucher_id
        ";

        try {
            $stmt = $this->conn->prepare($query);
            $stmt->bindValue(':orderID', $orderID, PDO::PARAM_STR);
            $stmt->bindValue(':user_voucher_id', $user_voucher_id, PDO::PARAM_STR);
            $stmt->execute();
            return $stmt->rowCount() > 0; // Returns true if a row was updated
        } catch (PDOException $ex) {
            error_log("Database Error: " . $ex->getMessage());
            return false;
        }
    }

}
?>
