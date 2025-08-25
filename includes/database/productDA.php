<?php

require_once(__DIR__ . '/config.php');

class ProductDA
{
    private $conn;         // Database connection
    private $tableName = "product"; // Table name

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

    public function getLatestProductId()
    {
        $currentDate = new DateTime();
        $year = $currentDate->format('Y');
        $month = $currentDate->format('m');

        // Query to get the latest product ID (assuming product IDs are stored in the 'Product' table)
        $sql = "SELECT MAX(productID) AS latest_id FROM {$this->tableName} WHERE productID LIKE :id_prefix";
        $stmt = $this->conn->prepare($sql);
        $idPrefix = "P{$year}{$month}%";
        $stmt->bindParam(':id_prefix', $idPrefix, PDO::PARAM_STR);
        $stmt->execute();

        $latestId = null;
        if ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $latestId = $row['latest_id'];
        }

        return $latestId;
    }


    public function getProductById($productId)
    {
        $query = "SELECT * FROM {$this->tableName} WHERE productID = :productId";
        try {
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':productId', $productId, PDO::PARAM_STR);
            $stmt->execute();

            $product = $stmt->fetch(PDO::FETCH_ASSOC);
            return $product ?: null;
        } catch (PDOException $ex) {
            error_log("Database Error: " . $ex->getMessage());
            return null;
        }
    }

    // public function getAllProducts($searchBy = null, $categ = null, $active = null)
    // {
    //     $query = "SELECT * FROM {$this->tableName}";
    //     $conditions = [];
    //     $params = [];

    //     if ($searchBy) {
    //         $conditions[] = "LOWER(NAME) LIKE :searchBy";
    //         $params[':searchBy'] = '%' . strtolower($searchBy) . '%';
    //     }

    //     if ($categ) {
    //         $conditions[] = "CATEGORY = :categ";
    //         $params[':categ'] = $categ;
    //     }

    //     if ($active !== null) {
    //         $conditions[] = "ISACTIVE = :active";
    //         $params[':active'] = (bool)$active;
    //     }

    //     if (!empty($conditions)) {
    //         $query .= " WHERE " . implode(" AND ", $conditions);
    //     }

    //     $query .= " ORDER BY productID ASC";

    //     try {
    //         $stmt = $this->conn->prepare($query);
    //         foreach ($params as $key => $value) {
    //             $stmt->bindValue($key, $value);
    //         }
    //         $stmt->execute();

    //         return $stmt->fetchAll(PDO::FETCH_ASSOC);
    //     } catch (PDOException $ex) {
    //         error_log("Database Error: " . $ex->getMessage());
    //         return [];
    //     }
    // }

    // public function getAllProducts($searchBy = null, $sortBy = 'productID', $sortOrder = 'ASC', $page = 1, $itemsPerPage = 10)
    // {
    //     $query = "SELECT * FROM {$this->tableName}";
    //     $conditions = [];
    //     $params = [];

    //     if ($searchBy) {
    //         $conditions[] = "LOWER(NAME) LIKE :searchBy";
    //         $params[':searchBy'] = '%' . strtolower($searchBy) . '%';
    //     }

    //     if (!empty($conditions)) {
    //         $query .= " WHERE " . implode(" AND ", $conditions);
    //     }

    //     // Add sorting and pagination
    //     $query .= " ORDER BY {$sortBy} {$sortOrder}";
    //     $offset = ($page - 1) * $itemsPerPage;
    //     $query .= " LIMIT :offset, :itemsPerPage";
    //     $params[':offset'] = $offset;
    //     $params[':itemsPerPage'] = $itemsPerPage;

    //     try {
    //         $stmt = $this->conn->prepare($query);
    //         foreach ($params as $key => $value) {
    //             $stmt->bindValue($key, $value, is_numeric($value) ? PDO::PARAM_INT : PDO::PARAM_STR);
    //         }
    //         $stmt->execute();

    //         return $stmt->fetchAll(PDO::FETCH_ASSOC);
    //     } catch (PDOException $ex) {
    //         error_log("Database Error: " . $ex->getMessage());
    //         return [];
    //     }
    // }

    public function getAllProducts($searchBy = null, $sortBy = 'productID', $sortOrder = 'ASC', $page = 1, $itemsPerPage = 10)
    {
        $query = "SELECT * FROM {$this->tableName}";
        $conditions = [];
        $params = [];

        // Add search conditions for each field
        if ($searchBy) {
            $fields = ['PRODUCTID', 'NAME', 'DESCRIPTION', 'CATEGORYID', 'UNITPRICE', 'STOCKQTY', 'ISACTIVE'];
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

    public function getAllActiveProducts($searchBy = null, $sortBy = 'productID', $sortOrder = 'ASC', $page = 1, $itemsPerPage = 10)
    {
        $query = "SELECT * FROM {$this->tableName} WHERE ISACTIVE = 'Active'"; // Add condition to fetch only active products
        $conditions = [];
        $params = [];

        // Add search conditions for each field
        if ($searchBy) {
            $fields = ['PRODUCTID', 'NAME', 'DESCRIPTION', 'CATEGORYID', 'UNITPRICE', 'STOCKQTY'];
            $searchConditions = [];
            foreach ($fields as $field) {
                $searchConditions[] = "LOWER($field) LIKE :searchBy";
            }
            $conditions[] = '(' . implode(' OR ', $searchConditions) . ')';
            $params[':searchBy'] = '%' . strtolower($searchBy) . '%';
        }

        if (!empty($conditions)) {
            $query .= " AND " . implode(" AND ", $conditions); // Append search conditions with 'AND'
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




    public function getTotalProducts($searchBy = null)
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

    public function updateStock($productID, $stockQty)
    {
        $query = "UPDATE {$this->tableName} SET STOCKQTY = :stockQty WHERE productID = :productID";

        try {
            $stmt = $this->conn->prepare($query);

            // Bind the parameters
            $stmt->bindParam(':stockQty', $stockQty, PDO::PARAM_INT);
            $stmt->bindParam(':productID', $productID, PDO::PARAM_STR);

            // Execute the query
            $stmt->execute();

            // Check if any row was affected
            if ($stmt->rowCount() > 0) {
                return true; // Stock updated successfully
            } else {
                return false; // No rows were updated, possibly because the productID doesn't exist
            }
        } catch (PDOException $ex) {
            error_log("Database Error: " . $ex->getMessage());
            return false; // If there is an error, return false
        }
    }


    public function addProduct($product)
    {
        $query = "INSERT INTO {$this->tableName} (productID, NAME, DESCRIPTION, UNITPRICE, CREATEDDATE, CREATEDBY, ISACTIVE, CATEGORYID, STOCKQTY) 
                  VALUES (:productId, :name, :description, :unitPrice, :createdDate, :createdBy, :isActive, :categoryID, :stockQty)";

        try {
            $stmt = $this->conn->prepare($query);

            $stmt->bindParam(':productId', $product['productId']);
            $stmt->bindParam(':name', $product['productName']);
            $stmt->bindParam(':description', $product['description']);
            $stmt->bindParam(':unitPrice', $product['price']);
            $stmt->bindParam(':createdDate', $product['created_date']);
            $stmt->bindParam(':createdBy', $product['created_by']);
            $stmt->bindParam(':isActive', $product['isActive']);
            $stmt->bindParam(':categoryID', $product['categoryID']);
            $stmt->bindParam(':stockQty', $product['stock'], PDO::PARAM_INT);

            return $stmt->execute();
        } catch (PDOException $ex) {
            error_log("Database Error: " . $ex->getMessage());
            return false;
        }
    }

    public function updateProduct($product)
    {
        $query = "UPDATE {$this->tableName} SET 
                  NAME = :name, 
                  DESCRIPTION = :description, 
                  UNITPRICE = :unitPrice, 
                  UPDATEDDATE = :updatedDate, 
                  UPDATEDBY = :updatedBy, 
                  ISACTIVE = :isActive, 
                  CATEGORYID = :categoryID, 
                  STOCKQTY = :stockQty 
                  WHERE productID = :productId";

        try {
            $stmt = $this->conn->prepare($query);

            $stmt->bindParam(':name', $product['NAME']);
            $stmt->bindParam(':description', $product['DESCRIPTION']);
            $stmt->bindParam(':unitPrice', $product['UNITPRICE']);
            $stmt->bindParam(':updatedDate', $product['UPDATEDDATE']);
            $stmt->bindParam(':updatedBy', $product['UPDATEDBY']);
            $stmt->bindParam(':isActive', $product['ISACTIVE'], PDO::PARAM_STR);
            $stmt->bindParam(':categoryID', $product['CATEGORYID']);
            $stmt->bindParam(':stockQty', $product['STOCKQTY'], PDO::PARAM_INT);
            $stmt->bindParam(':productId', $product['productID'], PDO::PARAM_STR);

            return $stmt->execute();
        } catch (PDOException $ex) {
            error_log("Database Error: " . $ex->getMessage());
            return false;
        }
    }

    public function activateProduct($productID, $activatedBy, $activatedDate)
    {
        $query = "UPDATE {$this->tableName} SET ISACTIVE = 'Active', UPDATEDBY = :updated_by, UPDATEDDATE = :updated_date WHERE productID = :id";

        try {
            $stmt = $this->conn->prepare($query);
            $stmt->execute([
                ':updated_by' => $activatedBy,
                ':updated_date' => $activatedDate,
                ':id' => $productID
            ]);
        } catch (PDOException $ex) {
            return false;
        }

        return true;
    }

    public function deactivateProduct($productID, $deactivatedBy, $deactivatedDate)
    {
        $query = "UPDATE {$this->tableName} SET ISACTIVE = 'Inactive', UPDATEDBY = :updated_by, UPDATEDDATE = :updated_date WHERE productID = :id";

        try {
            $stmt = $this->conn->prepare($query);
            $stmt->execute([
                ':updated_by' => $deactivatedBy,
                ':updated_date' => $deactivatedDate,
                ':id' => $productID
            ]);
        } catch (PDOException $ex) {
            return false;
        }

        return true;
    }
}
