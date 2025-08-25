<?php

require_once(__DIR__ . '/config.php');

class ReviewDA
{
    private $conn;         // Database connection
    private $tableName = "review"; // Table name

    public function __construct()
    {
        $this->conn = $this->getDatabaseConnection();
    }

    private function getDatabaseConnection()
    {
        return getDatabaseConnection(); // Call the function from config.php
    }

    public function getLatestReviewId()
    {
        $currentDate = new DateTime();
        $year = $currentDate->format('Y');
        $month = $currentDate->format('m');

        $sql = "SELECT MAX(REVIEWID) AS latest_id FROM {$this->tableName} WHERE REVIEWID LIKE :id_prefix";
        $stmt = $this->conn->prepare($sql);
        $idPrefix = "R{$year}{$month}%";
        $stmt->bindParam(':id_prefix', $idPrefix, PDO::PARAM_STR);
        $stmt->execute();

        $latestId = null;
        if ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $latestId = $row['latest_id'];
        }

        return $latestId;
    }

    public function getReviewById($reviewId)
    {
        $query = "SELECT * FROM {$this->tableName} WHERE REVIEWID = :reviewId";
        try {
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':reviewId', $reviewId, PDO::PARAM_STR);
            $stmt->execute();

            $review = $stmt->fetch(PDO::FETCH_ASSOC);
            return $review ?: null;
        } catch (PDOException $ex) {
            error_log("Database Error: " . $ex->getMessage());
            return null;
        }
    }

    public function getAllActiveReviewsByProductIdExceptOwnReview($productId,$accountID,$searchBy = null, $sortBy = 'CREATEDDATE', $sortOrder = 'DESC', $page = 1, $itemsPerPage = 10)
{
    $query = "SELECT * FROM {$this->tableName} WHERE PRODUCTID = :productId AND ISACTIVE = :isActive AND ACCOUNTID != :accountID";
    $conditions = [];
    $params = [
        ':productId' => $productId,
        ':isActive' => "True",
        ':accountID' => $accountID
    ];

    if ($searchBy) {
        $fields = ['RATING_STAR', 'CONTENT', 'ISACTIVE'];
        $searchConditions = [];
        foreach ($fields as $field) {
            $searchConditions[] = "LOWER($field) LIKE :searchBy";
        }
        $conditions[] = '(' . implode(' OR ', $searchConditions) . ')';
        $params[':searchBy'] = '%' . strtolower($searchBy) . '%';
    }

    if (!empty($conditions)) {
        $query .= " AND (" . implode(" AND ", $conditions) . ")";
    }

    $query .= " ORDER BY $sortBy $sortOrder";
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


    public function getAllReviews($searchBy = null, $sortBy = 'REVIEWID', $sortOrder = 'ASC', $page = 1, $itemsPerPage = 10)
    {
        $query = "SELECT * FROM {$this->tableName}";
        $conditions = [];
        $params = [];

        if ($searchBy) {
            $fields = ['RATING_STAR', 'CONTENT', 'ACCOUNTID', 'PRODUCTID', 'ISACTIVE'];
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

    public function getReviewByAccountIdAndProductId($accountId, $productId)
{
    $query = "SELECT * FROM {$this->tableName} WHERE ACCOUNTID = :accountId AND PRODUCTID = :productId";

    try {
        $stmt = $this->conn->prepare($query);

        // Bind the parameters
        $stmt->bindParam(':accountId', $accountId, PDO::PARAM_STR); // Use appropriate data type (PDO::PARAM_STR for string)
        $stmt->bindParam(':productId', $productId, PDO::PARAM_STR); // Use appropriate data type (PDO::PARAM_STR for string)

        // Execute the query
        $stmt->execute();

        // Fetch the review data
        return $stmt->fetch(PDO::FETCH_ASSOC); // Fetch a single row as associative array
    } catch (PDOException $ex) {
        error_log("Database Error: " . $ex->getMessage());
        return false; // Return false in case of error
    }
}


    public function addReview($review)
    {
        $query = "INSERT INTO {$this->tableName} (REVIEWID, RATING_STAR, CONTENT, ACCOUNTID, PRODUCTID, ISACTIVE, CREATEDDATE) 
                  VALUES (:reviewId, :ratingStar, :content, :accountId, :productId, :isActive, :createdDate)";

        try {
            $stmt = $this->conn->prepare($query);

            $stmt->bindParam(':reviewId', $review['REVIEWID']);
            $stmt->bindParam(':ratingStar', $review['RATING_STAR']);
            $stmt->bindParam(':content', $review['CONTENT']);
            $stmt->bindParam(':accountId', $review['ACCOUNTID']);
            $stmt->bindParam(':productId', $review['PRODUCTID']);
            $stmt->bindParam(':isActive', $review['ISACTIVE']);
            $stmt->bindParam(':createdDate', $review['CREATEDDATE']);

            return $stmt->execute();
        } catch (PDOException $ex) {
            error_log("Database Error: " . $ex->getMessage());
            return false;
        }
    }

    public function updateReview($review)
    {
        $query = "UPDATE {$this->tableName} SET 
                  RATING_STAR = :ratingStar, 
                  CONTENT = :content, 
                  UPDATEDDATE = :updatedDate
                  WHERE REVIEWID = :reviewId";

        try {
            $stmt = $this->conn->prepare($query);

            $stmt->bindParam(':ratingStar', $review['RATING_STAR']);
            $stmt->bindParam(':content', $review['CONTENT']);
            $stmt->bindParam(':updatedDate', $review['UPDATEDDATE']);
            $stmt->bindParam(':reviewId', $review['REVIEWID']);

            return $stmt->execute();
        } catch (PDOException $ex) {
            error_log("Database Error: " . $ex->getMessage());
            return false;
        }
    }

    // public function deleteReviewById($reviewId, $deleteBy, $deleteDate)
    // {
    //     $query = "UPDATE {$this->tableName} SET ISACTIVE = 'Inactive', DELETEBY = :deleteBy, UPDATEDTIME = :deleteDate WHERE REVIEWID = :reviewId";

    //     try {
    //         $stmt = $this->conn->prepare($query);
    //         $stmt->execute([
    //             ':deleteBy' => $deleteBy,
    //             ':deleteDate' => $deleteDate,
    //             ':reviewId' => $reviewId
    //         ]);
    //     } catch (PDOException $ex) {
    //         error_log("Database Error: " . $ex->getMessage());
    //         return false;
    //     }

    //     return true;
    // }

    public function deleteReviewById($reviewId)
    {
        $query = "DELETE FROM {$this->tableName} WHERE REVIEWID = :reviewId";
    
        try {
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':reviewId', $reviewId);
            return $stmt->execute();
        } catch (PDOException $ex) {
            error_log("Database Error: " . $ex->getMessage());
            return false;
        }
    }
    

    public function getTotalReviews($searchBy = null)
    {
        $query = "SELECT COUNT(*) AS total FROM {$this->tableName}";
        $conditions = [];
        $params = [];

        if ($searchBy) {
            $fields = ['RATING_STAR', 'CONTENT', 'ACCOUNTID', 'PRODUCTID'];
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

        try {
            $stmt = $this->conn->prepare($query);
            foreach ($params as $key => $value) {
                $stmt->bindValue($key, $value);
            }
            $stmt->execute();

            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return $result['total'];
        } catch (PDOException $ex) {
            error_log("Database Error: " . $ex->getMessage());
            return 0;
        }
    }
}
