<?php
require_once(__DIR__ . '/config.php');
require_once(__DIR__ . '/../utilities/generateCartId.php');

class CartDA
{
    private $conn; // Database connection
    private $db;
    private $tableName = 'cart'; // Table name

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

    /**
     * Fetches all cart records for a specific account ID.
     * 
     * @param int $accountId
     * @return array
     */
    public function getAllCarts($accountId)
    {
        $query = "
        SELECT 
            c.cart_id AS CARTID,
            c.product_id AS PRODUCTID,
            c.product_qty AS PRODUCTQTY,
            c.account_id AS ACCOUNTID,
            c.created_by AS CREATEDBY,
            c.created_time AS CREATEDTIME,
            c.updated_by AS UPDATEDBY,
            c.updated_time AS UPDATEDTIME,
            c.is_active AS ISACTIVE,
            p.NAME AS PRODUCTNAME,
            p.UNITPRICE AS UNITPRICE,
            p.DESCRIPTION AS PRODUCTDESCRIPTION,
            p.STOCKQTY AS STOCKQTY
        FROM 
            {$this->tableName} c
        INNER JOIN 
            product p 
        ON 
            c.product_id = p.productID
        WHERE 
            c.account_id = :accountId AND c.is_active = 1
        ORDER BY 
            c.cart_id DESC
        ";

        try {
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':accountId', $accountId, PDO::PARAM_STR);  // Use PDO::PARAM_STR for varchar fields
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $ex) {
            throw new Exception("Error fetching all carts: " . $ex->getMessage());
        }
    }

    /**
     * Fetches a cart record by cart ID.
     * 
     * @param int $cartId
     * @return array|null
     */
    public function getCartById($cartId)
    {
        $query = "
            SELECT 
                *
            FROM 
                {$this->tableName} c
            WHERE 
                cart_id = :cartId
        ";

        try {
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':cartId', $cartId, PDO::PARAM_STR);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $ex) {
            throw new Exception("Error fetching cart by ID: " . $ex->getMessage());
        }
    }
    /**
     * Fetches the active cart record for a specific account ID.
     * 
     * @param int $accountId
     * @return array|null
     */
    public function getCartByAccountId($accountId)
    {
        $query = "
        SELECT 
            *
        FROM 
            {$this->tableName}
        WHERE 
            account_id = :accountId
    ";

        try {
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':accountId', $accountId, PDO::PARAM_STR); // Assuming account_id is a string
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC); // Returns a single record or null
        } catch (PDOException $ex) {
            throw new Exception("Error fetching active cart by account ID: " . $ex->getMessage());
        }
    }


    /**
     * Fetches a cart record by account ID and product ID.
     * 
     * @param int $accountId
     * @param int $productId
     * @return array|null
     */
    public function getCartByAccountIdAndProductId($accountId, $productId)
    {
        $query = "
            SELECT 
                c.cart_id AS CARTID,
                c.product_id AS PRODUCTID,
                c.product_qty AS PRODUCTQTY,
                c.account_id AS ACCOUNTID,
                c.created_by AS CREATEDBY,
                c.created_time AS CREATEDTIME,
                c.updated_by AS UPDATEDBY,
                c.updated_time AS UPDATEDTIME,
                c.is_active AS ISACTIVE,
                p.NAME AS PRODUCTNAME,
                p.UNITPRICE AS UNITPRICE,
                p.DESCRIPTION AS PRODUCTDESCRIPTION,
                p.STOCKQTY AS STOCKQTY
            FROM 
                {$this->tableName} c
            INNER JOIN 
                product p 
            ON 
                c.product_id = p.productID
            WHERE 
                c.account_id = :accountId 
            AND 
                c.product_id = :productId
            AND 
                c.is_active = 1
        ";

        try {
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':accountId', $accountId, PDO::PARAM_INT);  // Use PDO::PARAM_INT for numeric fields
            $stmt->bindParam(':productId', $productId, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC);  // Returns a single record or null
        } catch (PDOException $ex) {
            throw new Exception("Error fetching cart by account ID and product ID: " . $ex->getMessage());
        }
    }

    /**
     * Fetches all cart records for a specific account ID.
     * 
     * @param int $accountId
     * @return array
     */
    public function getCartsByAccountId($accountId)
    {
        $query = "
        SELECT
            c.cart_id AS CARTID,
            c.product_id AS PRODUCTID,
            c.product_qty AS PRODUCTQTY,
            c.account_id AS ACCOUNTID,
            c.created_by AS CREATEDBY,
            c.created_time AS CREATEDTIME,
            c.updated_by AS UPDATEDBY,
            c.updated_time AS UPDATEDTIME,
            c.is_active AS ISACTIVE,
            p.NAME AS PRODUCTNAME,
            p.UNITPRICE AS UNITPRICE,
            p.DESCRIPTION AS PRODUCTDESCRIPTION,
            p.STOCKQTY AS STOCKQTY
        FROM 
            {$this->tableName} c
        INNER JOIN 
            product p 
        ON 
            c.product_id = p.productID
        WHERE 
            c.account_id = :accountId
        ORDER BY 
            c.cart_id DESC
        ";

        try {
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':accountId', $accountId, PDO::PARAM_STR);  // Use PDO::PARAM_STR for varchar fields
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $ex) {
            throw new Exception("Error fetching carts by account ID: " . $ex->getMessage());
        }
    }


    //get the last order id number in the db
    public function getLatestCartId()
    {
        $currentDate = new DateTime();
        $year = $currentDate->format('Y');
        $month = $currentDate->format('m');

        // Query to get the latest cart ID (assuming cart IDs are stored in the 'cart' table)
        $sql = "SELECT MAX(cart_id) AS latest_id FROM cart WHERE cart_id LIKE :id_prefix";
        $stmt = $this->conn->prepare($sql);
        $idPrefix = "CR{$year}{$month}%";
        $stmt->bindParam(':id_prefix', $idPrefix, PDO::PARAM_STR);
        $stmt->execute();

        $latestId = null;
        if ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $latestId = $row['latest_id'];
        }

        return $latestId;
    }


    public function addCart($cartData)
    {
        // SQL Query to Insert Data
        $query = "
        INSERT INTO {$this->tableName} 
        (cart_id, account_id, created_time, updated_time) 
        VALUES 
        (:cart_id, :account_id, :created_time, :updated_time)
    ";

        try {
            $stmt = $this->conn->prepare($query);

            // Bind parameters
            $stmt->bindParam(':cart_id', $cartData['CARTID'], PDO::PARAM_STR);
            $stmt->bindParam(':account_id', $cartData['ACCOUNTID'], PDO::PARAM_STR);
            $stmt->bindParam(':created_time', $cartData['CREATEDTIME'], PDO::PARAM_STR);
            $stmt->bindParam(':updated_time', $cartData['UPDATEDTIME'], PDO::PARAM_STR);

            $stmt->execute();
        } catch (PDOException $e) {
            error_log("Error adding cart: " . $e->getMessage());
            throw new Exception("Unable to add cart. Please try again later.");
        }
    }



    public function updateCart($cartData)
    {
        // SQL Query to Update Data
        $query = "
        UPDATE {$this->tableName} 
        SET 
            account_id = :account_id, 
            created_time = :created_time, 
            updated_time = :updated_time 
        WHERE 
            cart_id = :cart_id
    ";

        try {
            $stmt = $this->conn->prepare($query);

            // Bind parameters
            $stmt->bindParam(':cart_id', $cartData['CARTID'], PDO::PARAM_STR);
            $stmt->bindParam(':account_id', $cartData['ACCOUNTID'], PDO::PARAM_STR);
            $stmt->bindParam(':created_time', $cartData['CREATEDTIME'], PDO::PARAM_STR);
            $stmt->bindParam(':updated_time', $cartData['UPDATEDTIME'], PDO::PARAM_STR);

            // Execute the query
            $stmt->execute();
        } catch (PDOException $e) {
            error_log("Error updating cart: " . $e->getMessage());
            throw new Exception("Unable to update cart. Please try again later.");
        }
    }




    /**
     * Deletes a cart record by cart ID.
     * 
     * @param int $cartId
     */
    public function deleteCart($cartId)
    {
        $query = "DELETE FROM {$this->tableName} WHERE cart_id = ?";
        $this->executeTransaction($query, [$cartId]);
    }

    /**
     * Deletes a cart record by cart ID.
     * 
     * @param int $cartId
     */
    public function removeCart($cartId)
    {
        $query = "DELETE FROM {$this->tableName} WHERE cart_id = ?";

        try {
            $this->executeTransaction($query, [$cartId]);
        } catch (Exception $e) {
            error_log("Error deleting cart: " . $e->getMessage());
            throw new Exception("Unable to delete the cart. Please try again later.");
        }
    }


    /**
     * Calculates the total price for a cart.
     * 
     * @param array $cartList
     * @param callable $getProductPrice
     * @return float
     */
    public function calculateTotalPrice($cartList, callable $getProductPrice)
    {
        $totalPrice = 0;
        foreach ($cartList as $cart) {
            $price = $getProductPrice($cart['PRODUCTID']);
            if ($price !== null) {
                $totalPrice += $price * $cart['PRODUCTQTY'];
            }
        }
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
     * Fetches a cart record by product ID.
     * 
     * @param int $productId
     * @return array|null
     */
    public function getCartByProductId($productId)
    {
        $query = "
            SELECT 
                c.cart_id AS CARTID,
                c.product_id AS PRODUCTID,
                c.product_qty AS PRODUCTQTY,
                c.account_id AS ACCOUNTID,
                c.created_by AS CREATEDBY,
                c.created_time AS CREATEDTIME,
                c.updated_by AS UPDATEDBY,
                c.updated_time AS UPDATEDTIME,
                c.is_active AS ISACTIVE,
                p.NAME AS PRODUCTNAME,
                p.UNITPRICE AS UNITPRICE,
                p.DESCRIPTION AS PRODUCTDESCRIPTION,
                p.STOCKQTY AS STOCKQTY
            FROM 
                {$this->tableName} c
            INNER JOIN 
                product p 
            ON 
                c.product_id = p.productID
            WHERE 
                c.product_id = :productId
            AND 
                c.is_active = 1
        ";

        try {
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':productId', $productId, PDO::PARAM_INT);  // Use PDO::PARAM_INT for numeric fields
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC);  // Returns a single record or null
        } catch (PDOException $ex) {
            throw new Exception("Error fetching cart by product ID: " . $ex->getMessage());
        }
    }

    /**
     * Fetches a specific cart item by cart ID and product ID.
     * 
     * @param int $cartId
     * @param int $productId
     * @return array|null
     */
    public function getCartItem($cartId, $productId)
    {
        $query = "
        SELECT 
            cart_id AS CARTID,
            product_id AS PRODUCTID,
            product_qty AS PRODUCTQTY,
            account_id AS ACCOUNTID,
            created_by AS CREATEDBY,
            created_time AS CREATEDTIME,
            updated_by AS UPDATEDBY,
            updated_time AS UPDATEDTIME,
            is_active AS ISACTIVE
        FROM 
            {$this->tableName}
        WHERE 
            cart_id = :cartId AND product_id = :productId
    ";

        try {
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':cartId', $cartId, PDO::PARAM_INT);
            $stmt->bindParam(':productId', $productId, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC); // Returns the cart item or null if not found
        } catch (PDOException $e) {
            throw new Exception("Error fetching cart item: " . $e->getMessage());
        }
    }
    /**
     * Updates the quantity of a specific cart item.
     * 
     * @param int $cartId
     * @param int $productId
     * @param int $updatedQuantity
     * @throws Exception If the update fails.
     */
    public function updateCartItemQuantity($cartId, $productId, $updatedQuantity)
    {
        $query = "
        UPDATE {$this->tableName}
        SET 
            product_qty = :updatedQuantity,
            updated_time = NOW()
        WHERE 
            cart_id = :cartId AND product_id = :productId
    ";

        try {
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':cartId', $cartId, PDO::PARAM_INT);
            $stmt->bindParam(':productId', $productId, PDO::PARAM_INT);
            $stmt->bindParam(':updatedQuantity', $updatedQuantity, PDO::PARAM_INT);
            $stmt->execute();

            if ($stmt->rowCount() === 0) {
                throw new Exception("No rows updated. Check if the cart item exists.");
            }
        } catch (PDOException $e) {
            throw new Exception("Error updating cart item quantity: " . $e->getMessage());
        }
    }

    /**
     * Adds a new cart item to the cart.
     * 
     * @param array $cartItemData Array containing the cart item details.
     * @throws Exception If the insert operation fails.
     */
    public function addCartItem($cartItemData)
    {
        // Extract individual values from the $cartItemData array
        $cartId = $cartItemData['CARTID'];
        $productId = $cartItemData['PRODUCTID'];
        $productQty = $cartItemData['PRODUCTQTY'];
        $accountId = $cartItemData['ACCOUNTID'];
        $createdBy = $cartItemData['CREATEDBY'];
        $createdTime = $cartItemData['CREATEDTIME'];
        $updatedBy = $cartItemData['UPDATEDBY'];
        $updatedTime = $cartItemData['UPDATEDTIME'];
        $isActive = $cartItemData['ISACTIVE'];
        $deletedBy = $cartItemData['DELETEDBY'];
        $deletedTime = $cartItemData['DELETEDBY'];

        // SQL query using placeholders
        $query = "INSERT INTO {$this->tableName} 
            (cart_id, product_id, product_qty, account_id, created_by, created_time, updated_by, updated_time, is_active, deleted_by, deleted_time) 
            VALUES 
            (:cartId, :productId, :productQty, :accountId, :createdBy, :createdTime, :updatedBy, :updatedTime, :isActive, :deletedBy, :deletedTime)
        ";

        try {
            // Prepare the query
            $stmt = $this->conn->prepare($query);

            // Bind parameters
            $stmt->bindParam(':cartId', $cartId, PDO::PARAM_STR);
            $stmt->bindParam(':productId', $productId, PDO::PARAM_STR);
            $stmt->bindParam(':productQty', $productQty, PDO::PARAM_INT);
            $stmt->bindParam(':accountId', $accountId, PDO::PARAM_STR);
            $stmt->bindParam(':createdBy', $createdBy, PDO::PARAM_STR);
            $stmt->bindParam(':createdTime', $createdTime, PDO::PARAM_STR);
            $stmt->bindParam(':updatedBy', $updatedBy, PDO::PARAM_STR);
            $stmt->bindParam(':updatedTime', $updatedTime, PDO::PARAM_STR);
            $stmt->bindParam(':isActive', $isActive, PDO::PARAM_INT);
            $stmt->bindParam(':deletedBy', $deletedBy, PDO::PARAM_STR);
            $stmt->bindParam(':deletedTime', $deletedTime, PDO::PARAM_STR);

            // Execute the statement
            $stmt->execute();

            return true; // Success
        } catch (PDOException $ex) {
            // Log the error for debugging
            error_log("Error adding cart item: " . $ex->getMessage());

            // Optionally, return or handle the error message
            // return "Error: " . $ex->getMessage();
            return false; // Failure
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
