<?php

require_once(__DIR__ . '/config.php');

class PromotionDA {
    private $conn;         // Database connection
    private $tableName = "promotion"; // Table name 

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
     * Fetches all promotions.
     * 
     * @return array
     */
    public function getAllPromotions() {
        $query = "SELECT * FROM {$this->tableName}";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAllPromotionsFiltered($searchBy = null, $sortBy = 'PROMOTIONID', $sortOrder = 'ASC', $page = 1, $itemsPerPage = 10)
    {
        $query = "SELECT * FROM {$this->tableName}";
        $conditions = [];
        $params = [];

        // Add search conditions for each field
        if ($searchBy) {
            $fields = ['PROMOTIONID', 'DISCOUNT', 'STATUS', 'DESCRIPTION', 'STARTDATE', 'ENDDATE'];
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

    public function getTotalPromotions($searchBy = null)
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
     * Retrieve all promotions or promotions with a specific status.
     * 
     * @param mixed $status Filter by status (true/false) or fetch all if null.
     * @return array List of promotions.
     */
    public function getAllPromotionsByStatus($status = null)
    {
        $query = "SELECT * FROM {$this->tableName}";
        if (!is_null($status)) {
            $query .= " WHERE status = :status";
        }
        $query .= " ORDER BY promotionid ASC";

        try {
            $stmt = $this->conn->prepare($query);
            if (!is_null($status)) {
                $stmt->bindParam(':status', $status, PDO::PARAM_BOOL);
            }
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC); // Fetch all as associative arrays
        } catch (PDOException $ex) {
            return [];
        }
    }

        /**
     * Retrieve all promotions or promotions with a id.
     * 
     * @return array List of promotions.
     */
    public function getPromotionById($promoId = null)
    {
        $query = "SELECT * FROM {$this->tableName} WHERE PROMOTIONID = :promoId";

        try {
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':promoId', $promoId, PDO::PARAM_STR);
            $stmt->execute();

            $results = $stmt->fetch(PDO::FETCH_ASSOC); // Fetch a single result as an associative array

            return $results;
        } catch (PDOException $ex) {
            return null;
        }
    }

    public function getPromotionByDate($date = null) {

        // Default to today's date if no date is provided
        if ($date === null) {
            $date = date('Y-m-d'); // Format the date as 'YYYY-MM-DD'
        }

        // Query to fetch a promotion where today's date falls between start date and end date
        $query = "SELECT * FROM {$this->tableName} WHERE :date BETWEEN STARTDATE AND ENDDATE";

        try {
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':date', $date, PDO::PARAM_STR); // Bind the date parameter as a string
            $stmt->execute();

            // Fetch a single result as an associative array
            $result = $stmt->fetch(PDO::FETCH_ASSOC);

            return $result; // Return the promotion or null if not found
        } catch (PDOException $ex) {
            error_log("Database Error: " . $ex->getMessage()); // Log the error for debugging
            return null; // Return null on error
        }
    }


    // public function getPromotionsByDateRange($startDate = null, $endDate = null) {
    //     // Start building the query
    //     $query = "SELECT * FROM {$this->tableName} WHERE 1 = 1"; // "1 = 1" to simplify appending conditions

    //     $params = [];

    //     // Add conditions based on the provided dates
    //     if ($startDate) {
    //         $query .= " AND VALIDDATE >= :startDate";
    //         $params[':startDate'] = $startDate;
    //     }

    //     if ($endDate) {
    //         $query .= " AND VALIDDATE <= :endDate";
    //         $params[':endDate'] = $endDate;
    //     }

    //     try {
    //         $stmt = $this->conn->prepare($query);

    //         // Bind the parameters
    //         foreach ($params as $key => $value) {
    //             $stmt->bindValue($key, $value, PDO::PARAM_STR); // Use PDO::PARAM_STR for dates
    //         }

    //         $stmt->execute();

    //         // Fetch all results as an associative array
    //         return $stmt->fetchAll(PDO::FETCH_ASSOC);
    //     } catch (PDOException $ex) {
    //         error_log("Database Error: " . $ex->getMessage()); // Log the error for debugging
    //         return null;
    //     }
    // }


    /**
     * Add a new promotion.
     * 
     * @param array $data Associative array with promotion details.
     * @return bool True on success, false on failure.
     */
    public function addPromotion($data)
    {
        $query = "INSERT INTO {$this->tableName} (promotionid, discount, status, description, STARTDATE, ENDDATE, CREATED_BY)
                  VALUES (:promotionid, :discount, :status, :description, :startdate, :enddate, :created_by)";
        try {
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':promotionid', $data['promotionid'], PDO::PARAM_STR);
            $stmt->bindParam(':discount', $data['discount'], PDO::PARAM_INT);
            $stmt->bindParam(':status', $data['status'], PDO::PARAM_INT);
            $stmt->bindParam(':description', $data['description'], PDO::PARAM_STR);
            $stmt->bindParam(':startdate', $data['startDate'], PDO::PARAM_STR);
            $stmt->bindParam(':enddate', $data['endDate'], PDO::PARAM_STR);
            $stmt->bindParam(':created_by', $data['created_by'], PDO::PARAM_STR);
            return $stmt->execute();
        } catch (PDOException $ex) {
            return false;
        }
    }

    /**
     * Update an existing promotion by ID.
     * 
     * @param int $id Promotion ID.
     * @param array $data Associative array with updated promotion details.
     * @return bool True on success, false on failure.
     */
    public function updatePromotion($promotionid, $data)
    {
        $query = "UPDATE {$this->tableName}
                  SET discount = :discount, status = :status, description = :description, startdate = :startdate, enddate = :enddate
                  WHERE promotionid = :promotionid";
        try {
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':promotionid', $promotionid, PDO::PARAM_STR);
            $stmt->bindParam(':discount', $data['discount'], PDO::PARAM_INT);
            $stmt->bindParam(':status', $data['status'], PDO::PARAM_INT);
            $stmt->bindParam(':description', $data['description'], PDO::PARAM_STR);
            $stmt->bindParam(':startdate', $data['startDate'], PDO::PARAM_STR);
            $stmt->bindParam(':enddate', $data['endDate'], PDO::PARAM_STR);
            return $stmt->execute();
        } catch (PDOException $ex) {
            error_log("Database Error: " . $ex->getMessage());
            return false;
        }
    }

    public function setStatus($promotionId, $status) {
        $query = "UPDATE {$this->tableName} SET STATUS = :status WHERE PROMOTIONID = :promotionId";
        try {
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':status', $status, PDO::PARAM_INT);
            $stmt->bindParam(':promotionId', $promotionId, PDO::PARAM_STR);
            return $stmt->execute(); // Returns true if the update was successful
        } catch (PDOException $ex) {
            error_log("Error setting status: " . $ex->getMessage());
            return false; // Returns false if the update failed
        }
    }

    /**
     * Delete a promotion by ID.
     * 
     * @param int $id Promotion ID.
     * @return bool True on success, false on failure.
     */
    public function deletePromotion($id)
    {
        $query = "DELETE FROM {$this->tableName} WHERE promotionid = :promotionid";
        try {
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':promotionid', $id, PDO::PARAM_STR);
            return $stmt->execute();
        } catch (PDOException $ex) {
            error_log("Database Error: " . $ex->getMessage());
            return false;
        }
    }

    public function getLatestPromotionId() {
        $query = "SELECT PROMOTIONID FROM {$this->tableName} ORDER BY PROMOTIONID DESC LIMIT 1";
        try {
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return $result['PROMOTIONID'] ?? null;
        } catch (PDOException $ex) {
            error_log("Database Error: " . $ex->getMessage());
            return null;
        }
    }

    public function checkActive() {
        $query = "SELECT COUNT(*) AS activeCount FROM {$this->tableName} WHERE STATUS = 1";

        try {
            $stmt = $this->conn->prepare($query);
            $stmt->execute();

            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return $result['activeCount'] > 0; // Return true if active promotions exist
        } catch (PDOException $ex) {
            error_log("Database Error: " . $ex->getMessage());
            return false; // Default to false on error
        }
    }

    //check if have any active promotion overlapping with the new promotion
    public function promoSetActive($startDate, $endDate) {
        $query = "
            SELECT COUNT(*) AS overlappingCount 
            FROM {$this->tableName} 
            WHERE STATUS = 1 
              AND (
                  (STARTDATE <= :endDate AND ENDDATE >= :startDate)
              )
        ";

        try {
            $stmt = $this->conn->prepare($query);

            // Bind parameters
            $stmt->bindParam(':startDate', $startDate, PDO::PARAM_STR);
            $stmt->bindParam(':endDate', $endDate, PDO::PARAM_STR);

            $stmt->execute();
            $result = $stmt->fetch(PDO::FETCH_ASSOC);

            // Return true if no overlapping promotions exist, false otherwise
            return $result['overlappingCount'] == 0;
        } catch (PDOException $ex) {
            error_log("Database Error: " . $ex->getMessage());
            return false; // Default to false on error
        }
    }
}
?>
