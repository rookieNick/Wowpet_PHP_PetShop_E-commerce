<?php
require_once(__DIR__ . '/config.php');
require_once(__DIR__ . '/../utilities/generateCartLineId.php');

class CartLineDA
{
    private $conn; // Database connection
    private $tableName = 'cart_line'; // Table name

    public function __construct()
    {
        $this->conn = $this->getDatabaseConnection();
    }

    /**
     * Establishes a database connection using config.php.
     */
    private function getDatabaseConnection()
    {
        return getDatabaseConnection();
    }


    public function getCartLineCountByCartId($cartId)
    {
        $query = "
        SELECT 
            COUNT(*) AS cart_line_count
        FROM 
            {$this->tableName}
        WHERE 
            cart_id = :cart_id
    ";

        try {
            $stmt = $this->conn->prepare($query);

            // Bind parameters
            $stmt->bindParam(':cart_id', $cartId, PDO::PARAM_STR);

            $stmt->execute();

            // Fetch the result directly as an integer
            $result = $stmt->fetchColumn();

            return $result ? (int) $result : 0; // Ensure it returns an integer, default to 0 if null
        } catch (PDOException $e) {
            throw new Exception("Error fetching cart line count: " . $e->getMessage());
        }
    }



    public function getAllCartLines($cartId)
    {
        $query = "
        SELECT 
            cl.cart_line_id AS CARTLINEID,
            cl.cart_id AS CARTID,
            cl.product_id AS PRODUCTID,
            cl.product_qty AS PRODUCTQTY,
            p.NAME AS PRODUCTNAME,
            p.UNITPRICE AS UNITPRICE,
            p.DESCRIPTION AS PRODUCTDESCRIPTION,
            p.STOCKQTY AS STOCKQTY
        FROM 
            {$this->tableName} cl
        INNER JOIN 
            product p
        ON 
            cl.product_id = p.productID
        WHERE 
            cl.cart_id = :cartId
        ";

        try {
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':cartId', $cartId, PDO::PARAM_STR);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $ex) {
            throw new Exception("Error fetching all cart lines with product details: " . $ex->getMessage());
        }
    }

    /**
     * Fetches a specific cart line by its ID.
     * 
     * @param string $cartLineId
     * @return array|null
     */
    public function getCartLineById($cartLineId)
    {
        $query = "
        SELECT 
            *
        FROM 
            {$this->tableName}
        WHERE 
            cart_line_id = :cartLineId
        ";

        try {
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':cartLineId', $cartLineId, PDO::PARAM_STR);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $ex) {
            throw new Exception("Error fetching cart line by ID: " . $ex->getMessage());
        }
    }

    /**
     * Adds a new cart line.
     * 
     * @param array $cartLine
     */
    public function addCartLine($cartLine)
    {
        $query = "
            INSERT INTO {$this->tableName} 
            (cart_line_id, cart_id, product_id, product_qty) 
            VALUES 
            (:cart_line_id, :cart_id, :product_id, :product_qty)
        ";

        try {
            $stmt = $this->conn->prepare($query);

            // Bind parameters
            $stmt->bindParam(':cart_line_id', $cartLine['CARTLINEID'], PDO::PARAM_STR);
            $stmt->bindParam(':cart_id', $cartLine['CARTID'], PDO::PARAM_STR);
            $stmt->bindParam(':product_id', $cartLine['PRODUCTID'], PDO::PARAM_STR);
            $stmt->bindParam(':product_qty', $cartLine['PRODUCTQTY'], PDO::PARAM_INT);

            $stmt->execute();
        } catch (PDOException $e) {
            throw new Exception("Error adding cart line: " . $e->getMessage());
        }
    }


    /**
     * Updates an existing cart line.
     * 
     * @param array $cartLine
     */
    public function updateCartLine($cartLine)
    {
        $query = "
        UPDATE {$this->tableName} 
        SET 
            cart_id = :cart_id, 
            product_id = :product_id, 
            product_qty = :product_qty 
        WHERE 
            cart_line_id = :cart_line_id
    ";

        try {
            $stmt = $this->conn->prepare($query);

            // Bind parameters
            $stmt->bindParam(':cart_id', $cartLine['CARTID'], PDO::PARAM_STR);
            $stmt->bindParam(':product_id', $cartLine['PRODUCTID'], PDO::PARAM_STR);
            $stmt->bindParam(':product_qty', $cartLine['PRODUCTQTY'], PDO::PARAM_INT);
            $stmt->bindParam(':cart_line_id', $cartLine['CARTLINEID'], PDO::PARAM_STR);

            $stmt->execute();
        } catch (PDOException $e) {
            throw new Exception("Error updating cart line: " . $e->getMessage());
        }
    }

    /**
     * Deletes a cart line by its ID.
     * 
     * @param string $cartLineId
     */
    public function deleteCartLine($cartLineId)
    {
        $query = "DELETE FROM {$this->tableName} WHERE cart_line_id = ?";

        try {
            $this->executeTransaction($query, [$cartLineId]);
        } catch (Exception $e) {
            throw new Exception("Error deleting cart line: " . $e->getMessage());
        }
    }

    // /**
    //  * Removes a cart line by its ID.
    //  * 
    //  * @param string $cartLineId
    //  */
    // public function removeCartLine($cartLineId)
    // {
    //     $query = "DELETE FROM {$this->tableName} WHERE cart_line_id = :cart_line_id";

    //     try {
    //         $stmt = $this->conn->prepare($query);

    //         // Bind parameter
    //         $stmt->bindParam(':cart_line_id', $cartLineId, PDO::PARAM_STR);

    //         // Execute the query
    //         $stmt->execute();
    //     } catch (PDOException $e) {
    //         throw new Exception("Error removing cart line: " . $e->getMessage());
    //     }
    // }
    /**
     * Removes a specific cart line based on its details.
     * 
     * @param array $cartLine
     * @throws Exception if the deletion fails.
     */
    public function removeCartLine($cartLine)
    {
        $query = "
    DELETE FROM {$this->tableName} 
    WHERE 
        cart_id = :cart_id AND 
        product_id = :product_id AND 
        cart_line_id = :cart_line_id
    ";

        try {
            $stmt = $this->conn->prepare($query);

            // Bind parameters
            $stmt->bindParam(':cart_id', $cartLine['CARTID'], PDO::PARAM_STR);
            $stmt->bindParam(':product_id', $cartLine['PRODUCTID'], PDO::PARAM_STR);
            $stmt->bindParam(':cart_line_id', $cartLine['CARTLINEID'], PDO::PARAM_STR);

            $stmt->execute();
        } catch (PDOException $e) {
            throw new Exception("Error removing cart line: " . $e->getMessage());
        }
    }


    /**
     * Deletes all cart lines by the given cart ID.
     * 
     * @param string $cartId
     */
    public function deleteCartLinesByCartId($cartId)
    {
        $query = "DELETE FROM {$this->tableName} WHERE cart_id = :cart_id";

        try {
            $stmt = $this->conn->prepare($query);

            // Bind parameter
            $stmt->bindParam(':cart_id', $cartId, PDO::PARAM_STR);

            // Execute the query
            $stmt->execute();
        } catch (Exception $e) {
            error_log("Error deleting cart lines: " . $e->getMessage());
            throw new Exception("Error deleting cart lines: " . $e->getMessage());
        }
    }


    public function getCartLineByAccountIdAndProductId($accountId, $productId)
    {
        $query = "SELECT * FROM {$this->tableName} WHERE account_id = :accountId AND product_id = :productId LIMIT 1";

        try {
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':accountId', $accountId, PDO::PARAM_STR);
            $stmt->bindParam(':productId', $productId, PDO::PARAM_STR);
            $stmt->execute();

            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Database Error: " . $e->getMessage());
            return null;
        }
    }



    /**
     * Fetches a specific cart line by product ID.
     * 
     * @param string $productId
     * @return array|null
     */
    public function getCartLineByProductId($productId)
    {
        $query = "
        SELECT 
            *
        FROM 
            {$this->tableName}
        WHERE 
            product_id = :productId
        ";

        try {
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':productId', $productId, PDO::PARAM_STR);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $ex) {
            throw new Exception("Error fetching cart line by product ID: " . $ex->getMessage());
        }
    }

    /**
     * Fetches all cart lines for a specific cart ID.
     * 
     * @param string $cartId
     * @return array
     */
    public function getCartLineByCartId($cartId)
    {
        $query = "
        SELECT 
            *
        FROM 
            {$this->tableName}
        WHERE 
            cart_id = :cartId
        ";

        try {
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':cartId', $cartId, PDO::PARAM_STR);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $ex) {
            throw new Exception("Error fetching cart lines by cart ID: " . $ex->getMessage());
        }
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
     * Fetches the latest cart_line_id from the cart_line table.
     * 
     * @return string|null
     */
    public function getLatestCartLineId()
    {
        $currentDate = new DateTime();
        $year = $currentDate->format('Y');
        $month = $currentDate->format('m');

        // Query to get the latest cart ID (assuming cart IDs are stored in the 'cart' table)
        $sql = "SELECT MAX(cart_line_id) AS latest_id FROM cart_line WHERE cart_line_id LIKE :id_prefix";
        $stmt = $this->conn->prepare($sql);
        $idPrefix = "CRL{$year}{$month}%";
        $stmt->bindParam(':id_prefix', $idPrefix, PDO::PARAM_STR);
        $stmt->execute();

        $latestId = null;
        if ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $latestId = $row['latest_id'];
        }

        return $latestId;
    }



    /**
     * Fetches all cart lines by product ID.
     * 
     * @param string $productId
     * @return array|null
     */
    public function getCartLinesByProductId($productId)
    {
        $query = "
        SELECT 
            cart_line_id AS CARTLINEID,
            cart_id AS CARTID,
            product_id AS PRODUCTID,
            product_qty AS PRODUCTQTY
        FROM 
            {$this->tableName}
        WHERE 
            product_id = :productId
        ";

        try {
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':productId', $productId, PDO::PARAM_STR);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $ex) {
            throw new Exception("Error fetching cart lines by product ID: " . $ex->getMessage());
        }
    }
    /**
     * Removes a cart line by its cart line ID.
     *
     * @param string $cartLineId
     * @return bool
     */
    public function removeCartLineById($cartLineId)
    {
        $query = "DELETE FROM {$this->tableName} WHERE cart_line_id = ?";

        try {
            $stmt = $this->conn->prepare($query);
            $stmt->execute([$cartLineId]); // Pass the cart line ID to the query
            return $stmt->rowCount() > 0; // Return true if a row was affected (i.e., deleted)
        } catch (PDOException $e) {
            throw new Exception("Error removing cart line by cart line ID: " . $e->getMessage());
        }
    }

    /**
     * Removes a cart line by its cart ID.
     *
     * @param string $cartId
     * @return bool
     */
    public function removeCartLineByCartId($cartId)
    {
        $query = "DELETE FROM {$this->tableName} WHERE cart_id = ?";

        try {
            $stmt = $this->conn->prepare($query);
            $stmt->execute([$cartId]); // Pass the cart ID to the query
            return $stmt->rowCount() > 0; // Return true if a row was affected (i.e., deleted)
        } catch (PDOException $e) {
            throw new Exception("Error removing cart line by cart ID: " . $e->getMessage());
        }
    }


    /**
     * Fetches a specific cart line by cart ID and product ID.
     * 
     * @param string $cartId
     * @param string $productId
     * @return array|null
     */
    public function getCartLineByCartIdAndProductId($cartId, $productId)
    {
        $query = "
    SELECT 
        *
    FROM 
        {$this->tableName}
    WHERE 
        cart_id = :cartId AND product_id = :productId
    ";

        try {
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':cartId', $cartId, PDO::PARAM_STR);
            $stmt->bindParam(':productId', $productId, PDO::PARAM_STR);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $ex) {
            throw new Exception("Error fetching cart line by cart ID and product ID: " . $ex->getMessage());
        }
    }

    /**
     * Updates the quantity of a specific cart line.
     * 
     * @param string $cartLineId
     * @param int $newQuantity
     * @return bool
     */
    public function updateCartLineQuantity($cartLineId, $newQuantity)
    {
        $query = "
    UPDATE {$this->tableName} 
    SET 
        product_qty = :newQuantity
    WHERE 
        cart_line_id = :cartLineId
    ";

        try {
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':newQuantity', $newQuantity, PDO::PARAM_INT);
            $stmt->bindParam(':cartLineId', $cartLineId, PDO::PARAM_STR);
            $stmt->execute();
            return $stmt->rowCount() > 0; // Return true if a row was affected
        } catch (PDOException $e) {
            throw new Exception("Error updating cart line quantity: " . $e->getMessage());
        }
    }



    /**
     * Destructor to close the database connection.
     */
    public function __destruct()
    {
        $this->conn = null;
    }
}
