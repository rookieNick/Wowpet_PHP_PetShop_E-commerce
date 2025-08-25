<?php

require_once(__DIR__ . '/config.php');

class CategoryDA
{
    private $conn;         // Database connection
    private $tableName = "category"; // Table name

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

    public function getLatestCategoryId()
    {
        $currentDate = new DateTime();
        $year = $currentDate->format('Y');
        $month = $currentDate->format('m');

        // Query to get the latest product ID (assuming product IDs are stored in the 'Product' table)
        $sql = "SELECT MAX(categoryID) AS latest_id FROM {$this->tableName} WHERE categoryID LIKE :id_prefix";
        $stmt = $this->conn->prepare($sql);
        $idPrefix = "CAT{$year}{$month}%";
        $stmt->bindParam(':id_prefix', $idPrefix, PDO::PARAM_STR);
        $stmt->execute();

        $latestId = null;
        if ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $latestId = $row['latest_id'];
        }

        return $latestId;
    }

    public function getAllCategoriesWithoutParameter()
    {
        $sql = "SELECT * FROM category";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    public function getAllCategories($searchBy = null, $sortBy = 'categoryID', $sortOrder = 'ASC', $page = 1, $itemsPerPage = 10)
    {
        $query = "SELECT * FROM {$this->tableName}";
        $conditions = [];
        $params = [];

        // Add search conditions for each field
        if ($searchBy) {
            $fields = ['categoryID', 'supplies_type', 'pet_type'];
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


    public function getTotalCategories($searchBy = null)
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
     * Get distinct values of supplies_type
     */
    public function getDistinctSuppliesTypes()
    {
        $sql = "SELECT DISTINCT supplies_type FROM {$this->tableName}";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    /**
     * Get distinct values of pet_type
     */
    public function getDistinctPetTypes()
    {
        $sql = "SELECT DISTINCT pet_type FROM {$this->tableName}";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    public function getCategoryIdBySuppliesAndPetType($suppliesType, $petType)
    {
        $sql = "SELECT categoryID FROM {$this->tableName} WHERE supplies_type = :suppliesType AND pet_type = :petType";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':suppliesType', $suppliesType, PDO::PARAM_STR);
        $stmt->bindParam(':petType', $petType, PDO::PARAM_STR);
        $stmt->execute();

        return $stmt->fetchColumn(); // Return the first matching categoryID
    }

    public function getSuppliesAndPetTypeByCategoryId($categoryID)
    {
        $sql = "SELECT supplies_type, pet_type FROM {$this->tableName} WHERE categoryID = :categoryID";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':categoryID', $categoryID, PDO::PARAM_STR);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC); // Return the matching row as an associative array
    }

    public function getCategoryByPetTypes($petType)
    {
        $sql = "SELECT * FROM {$this->tableName} WHERE pet_type = :pet_type";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':pet_type', $petType, PDO::PARAM_STR);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC); // Return the matching row as an associative array
    }


    public function getSuppliesTypesByPetType($petType)
    {
        $query = "SELECT DISTINCT supplies_type FROM {$this->tableName} WHERE pet_type = :pet_type";
        try {
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':pet_type', $petType, PDO::PARAM_STR);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_COLUMN); // Return supplies types as an array
        } catch (PDOException $ex) {
            error_log("Database Error: " . $ex->getMessage());
            return [];
        }
    }



    public function addRecord($category)
    {
        $id = $category['id'];
        $petType = $category['pet_type'];
        $suppliesType = $category['supplies_type'];
        $createdBy = $category['created_by'];
        $createdDate = $category['created_date'];
        $status = $category['status'];

        // SQL query using placeholders
        $query = "INSERT INTO {$this->tableName} 
            (categoryID, pet_type, supplies_type, created_by, created_date, status)
            VALUES 
            (:id, :pet_type, :supplies_type, :created_by, :created_date, :status)";

        try {
            $stmt = $this->conn->prepare($query);

            // Bind parameters
            $stmt->bindParam(':id', $id, PDO::PARAM_STR);
            $stmt->bindParam(':pet_type', $petType, PDO::PARAM_STR);
            $stmt->bindParam(':supplies_type', $suppliesType, PDO::PARAM_STR);
            $stmt->bindParam(':created_by', $createdBy, PDO::PARAM_STR);
            $stmt->bindParam(':created_date', $createdDate, PDO::PARAM_STR);
            $stmt->bindParam(':status', $status, PDO::PARAM_STR);

            // Execute the statement
            $stmt->execute();

            return true; // Success
        } catch (PDOException $ex) {
            // Log or handle the error as needed
            error_log("Database Error: " . $ex->getMessage());
            return false; // Failure
        }
    }

    public function isDuplicateCategory($petType, $suppliesType)
    {
        $query = "SELECT COUNT(*) as count FROM {$this->tableName} WHERE pet_type = :pet_type AND supplies_type = :supplies_type";

        try {
            $stmt = $this->conn->prepare($query);

            // Bind both parameters
            $stmt->bindParam(':pet_type', $petType, PDO::PARAM_STR);
            $stmt->bindParam(':supplies_type', $suppliesType, PDO::PARAM_STR);

            $stmt->execute();

            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return $result['count'] > 0;
        } catch (PDOException $ex) {
            // Log or handle the error as necessary
            error_log("Database Error: " . $ex->getMessage());
            return false;
        }
    }


    public function getCategoryByCategoryId($categoryID)
    {
        // SQL query to get the category by its ID
        $sql = "SELECT * FROM {$this->tableName} WHERE categoryID = :categoryID";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':categoryID', $categoryID, PDO::PARAM_STR);
        $stmt->execute();

        // Fetch and return the category as an associative array
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function updateRecord($updatedCategory)
    {
        // Prepare SQL query to update the category record
        $query = "UPDATE category SET 
                    pet_type = :pet_type, 
                    supplies_type = :supplies_type, 
                    updated_by = :updated_by, 
                    updated_date = :updated_date
                  WHERE categoryID = :id";

        try {
            // Prepare the statement
            $stmt = $this->conn->prepare($query);

            // Bind parameters to avoid SQL injection
            $stmt->bindParam(':pet_type', $updatedCategory['pet_type']);
            $stmt->bindParam(':supplies_type', $updatedCategory['supplies_type']);
            $stmt->bindParam(':updated_by', $updatedCategory['updated_by']);
            $stmt->bindParam(':updated_date', $updatedCategory['updated_date']);
            $stmt->bindParam(':id', $updatedCategory['id']);

            // Execute the query
            if ($stmt->execute()) {
                return true; // Success
            } else {
                return false; // Query failed
            }
        } catch (PDOException $ex) {
            // Log the error for debugging
            error_log("Database Error: " . $ex->getMessage());
            return false; // Error executing query
        }
    }
}
