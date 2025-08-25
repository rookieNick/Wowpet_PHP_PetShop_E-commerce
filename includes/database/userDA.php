<?php

require_once(__DIR__ . '/config.php');

class UserDA
{
    private $conn;         // Database connection
    private $tableName = "user"; // Table name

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

    public function updateProfilePicture($userId, $filePath)
    {
        $sql = "UPDATE {$this->tableName} SET profile_file_path = ? WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$filePath, $userId]);
    }

    public function loginValidation($username, $password)
    {
        // Query to fetch the user by username and status (without password in the query)
        $query = "SELECT * FROM {$this->tableName} WHERE username = :username AND status = 'Active'";

        try {
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':username', $username);
            $stmt->execute();

            // Fetch the user record
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user) {
                // Now compare the hashed password from the database with the entered password
                if (password_verify($password, $user['password'])) {
                    return $user; // Return user details if password verification is successful
                } else {
                    return false; // Return false if the password doesn't match
                }
            }

            return false; // Return false if user not found
        } catch (PDOException $ex) {
            error_log("Database Error: " . $ex->getMessage()); // Log the exception
            return null;
        }
    }

    public function loginUnsetStaffValidation($id, $password) {
        // Query to fetch the user by id and status (Unset) without including the password in the query
        $query = "SELECT * FROM {$this->tableName} WHERE id = :id AND status = 'Unset' AND position = 'Staff'";

        try {
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':id', $id);
            $stmt->execute();

            // Fetch the user record
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user) {
                // Compare the hashed password from the database with the entered password
                if (password_verify($password, $user['password'])) {
                    return $user; // Return user details if password verification is successful
                } else {
                    return false; // Return false if the password doesn't match
                }
            }

            return false; // Return false if user not found
        } catch (PDOException $ex) {
            error_log("Database Error: " . $ex->getMessage()); // Log the exception
            return null;
        }
    }



    public function newStaffLoginValidation($staffId, $password)
    {
        $query = "SELECT * FROM {$this->tableName} WHERE id = :staffId AND password = :password AND status = 'Unset'";
        try {
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':staffId', $staffId);
            $stmt->bindParam(':password', $password);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC); // Fetch as associative array
        } catch (PDOException $ex) {
            return null;
        }
    }

    public function getRecord($id)
    {
        $query = "SELECT * FROM {$this->tableName} WHERE id = :id";
        try {
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':id', $id);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $ex) {
            return null;
        }
    }

    public function getAllCertainRecords($position)
    {
        $query = "SELECT * FROM {$this->tableName}";
        if (!empty($position)) {
            $query .= " WHERE position = :position";
        }
        $query .= " ORDER BY id ASC";
        try {
            $stmt = $this->conn->prepare($query);
            if (!empty($position)) {
                $stmt->bindParam(':position', $position);
            }
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC); // Fetch all as associative arrays
        } catch (PDOException $ex) {
            return [];
        }
    }

    public function getAllUsers($searchBy = null, $sortBy = 'productID', $sortOrder = 'ASC', $page = 1, $itemsPerPage = 10, $position = null)
    {
        $query = "SELECT * FROM {$this->tableName}";
        $conditions = [];
        $params = [];

        // Add search conditions for each field
        if ($searchBy) {
            $fields = ['id', 'firstName', 'lastName', 'ic', 'gmail', 'phoneNumber', 'address', 'gender', 'username'];
            $searchConditions = [];
            foreach ($fields as $field) {
                $searchConditions[] = "LOWER($field) LIKE :searchBy";
            }
            $conditions[] = '(' . implode(' OR ', $searchConditions) . ')';
            $params[':searchBy'] = '%' . strtolower($searchBy) . '%';
        }

        if (!is_null($position)) {
            $conditions[] = "position = :position";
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
            if (!is_null($position)) {
                $stmt->bindParam(':position', $position);
            }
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

    public function getTotalUsers($searchBy = null, $position = null)
    {
        $query = "SELECT COUNT(*) AS total FROM {$this->tableName}";
        $conditions = [];
        $params = [];

        if ($searchBy) {
            $conditions[] = "LOWER(NAME) LIKE :searchBy";
            $params[':searchBy'] = '%' . strtolower($searchBy) . '%';
        }


        if (!is_null($position)) {
            $conditions[] = "position = :position";
        }

        if (!empty($conditions)) {
            $query .= " WHERE " . implode(" AND ", $conditions);
        }


        try {
            $stmt = $this->conn->prepare($query);
            if (!is_null($position)) {
                $stmt->bindParam(':position', $position);
            }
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

    public function getAllAccountFromStatus($status)
    {
        $query = "SELECT * FROM {$this->tableName} WHERE status = :status";
        try {
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':status', $status);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $ex) {
            return [];
        }
    }

    public function findAccountFromGmail($gmail)
    {
        $query = "SELECT * FROM {$this->tableName} WHERE gmail = :gmail";
        try {
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':gmail', $gmail);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $ex) {
            return null;
        }
    }

    public function getLatestUserId()
    {
        $currentDate = new DateTime();
        $year = $currentDate->format('Y');
        $month = $currentDate->format('m');

        // Query to get the latest ID (assuming user IDs are stored in 'users' table)
        $sql = "SELECT MAX(id) AS latest_id FROM {$this->tableName} WHERE id LIKE :id_prefix";
        $stmt = $this->conn->prepare($sql);
        $idPrefix = "M{$year}{$month}%";
        $stmt->bindParam(':id_prefix', $idPrefix, PDO::PARAM_STR);
        $stmt->execute();

        $latestId = null;
        if ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $latestId = $row['latest_id'];
        }

        return $latestId;
    }




    public function addRecord($user)
    {
        $id = $user['id'];
        $firstName = $user['firstName'];
        $lastName = $user['lastName'];
        $password = $user['password'];
        $gmail = $user['gmail'];
        $phoneNumber = $user['phoneNumber'];
        $gender = $user['gender'];
        $address = $user['address'];
        $ic = $user['ic'];
        $username = $user['username'];
        $birthday = $user['birthday'];
        $position = $user['position'];
        $status = $user['status'];
        $wallet = $user['wallet'];
        $created_by = $user['created_by'];
        $updated_by = $user['updated_by'];
        $created_date = $user['created_date'];
        $updated_date = $user['updated_date'];
        $memberPoint = $user['memberPoint'];

        // SQL query using placeholders
        $query = "INSERT INTO {$this->tableName} 
            (id, firstName, lastName, password, gmail, phoneNumber, gender, address, ic, username, birthday, position, status, wallet, created_by, updated_by, created_date, updated_date, memberPoint)
            VALUES 
            (:id, :firstName, :lastName, :password, :gmail, :phoneNumber, :gender, :address, :ic, :username, :birthday, :position, :status, :wallet, :created_by, :updated_by, :created_date, :updated_date, :memberPoint)";

        try {
            $stmt = $this->conn->prepare($query);

            // Bind parameters
            $stmt->bindParam(':id', $id, PDO::PARAM_STR);
            $stmt->bindParam(':firstName', $firstName, PDO::PARAM_STR);
            $stmt->bindParam(':lastName', $lastName, PDO::PARAM_STR);
            $stmt->bindParam(':password', $password, PDO::PARAM_STR);
            $stmt->bindParam(':gmail', $gmail, PDO::PARAM_STR);
            $stmt->bindParam(':phoneNumber', $phoneNumber, PDO::PARAM_STR);
            $stmt->bindParam(':gender', $gender, PDO::PARAM_STR);
            $stmt->bindParam(':address', $address, PDO::PARAM_STR);
            $stmt->bindParam(':ic', $ic, PDO::PARAM_STR);
            $stmt->bindParam(':username', $username, PDO::PARAM_STR);
            $stmt->bindParam(':birthday', $birthday, PDO::PARAM_STR);
            $stmt->bindParam(':position', $position, PDO::PARAM_STR);
            $stmt->bindParam(':status', $status, PDO::PARAM_STR);
            $stmt->bindParam(':wallet', $wallet, PDO::PARAM_STR);
            $stmt->bindParam(':created_by', $created_by, PDO::PARAM_STR);
            $stmt->bindParam(':updated_by', $updated_by, PDO::PARAM_STR);
            $stmt->bindParam(':created_date', $created_date, PDO::PARAM_STR);
            $stmt->bindParam(':updated_date', $updated_date, PDO::PARAM_STR);
            $stmt->bindParam(':memberPoint', $memberPoint, PDO::PARAM_INT);

            // Execute the statement
            $stmt->execute();

            return true; // Success
        } catch (PDOException $ex) {
            // Log or handle the error as needed
            error_log("Database Error: " . $ex->getMessage()); // Logs to PHP's error log

            // Optionally, you can return or store the error message for further use
            // return "Database Error: " . $ex->getMessage(); // Return the error message
            return false; // Failure
        }
    }

    public function addNewStaff($user)
    {
        $id = $user['id'];
        $password = $user['password'];
        $gmail = $user['gmail'];
        $position = $user['position'];
        $status = $user['status'];
        $created_by = $user['created_by'];
        $updated_by = $user['updated_by'];
        $created_date = $user['created_date'];
        $updated_date = $user['updated_date'];

        // SQL query using placeholders
        $query = "INSERT INTO {$this->tableName} 
            (id, password, gmail, position, status, created_by, updated_by, created_date, updated_date)
            VALUES 
            (:id, :password, :gmail, :position, :status, :created_by, :updated_by, :created_date, :updated_date)";

        try {
            $stmt = $this->conn->prepare($query);

            // Bind parameters
            $stmt->bindParam(':id', $id, PDO::PARAM_STR);
            $stmt->bindParam(':password', $password, PDO::PARAM_STR);
            $stmt->bindParam(':gmail', $gmail, PDO::PARAM_STR);
            $stmt->bindParam(':position', $position, PDO::PARAM_STR);
            $stmt->bindParam(':status', $status, PDO::PARAM_STR);
            $stmt->bindParam(':created_by', $created_by, PDO::PARAM_STR);
            $stmt->bindParam(':updated_by', $updated_by, PDO::PARAM_STR);
            $stmt->bindParam(':created_date', $created_date, PDO::PARAM_STR);
            $stmt->bindParam(':updated_date', $updated_date, PDO::PARAM_STR);

            // Execute the statement
            $stmt->execute();

            return true; // Success
        } catch (PDOException $ex) {
            // Log or handle the error as needed
            error_log("Database Error: " . $ex->getMessage()); // Logs to PHP's error log

            // Optionally, you can return or store the error message for further use
            // return "Database Error: " . $ex->getMessage(); // Return the error message
            return false; // Failure
        }
    }


    public function editRecord($user)
    {
        $query = "UPDATE {$this->tableName} SET 
            firstName = :firstName, lastName = :lastName, password = :password, gmail = :gmail, 
            phoneNumber = :phoneNumber, gender = :gender, address = :address, ic = :ic, username = :username, 
            birthday = :birthday, position = :position, status = :status, wallet = :wallet, updated_date = :updated_date, 
            updated_by = :updated_by , memberPoint = :memberPoint
            WHERE id = :id";

        $currentDateTime = date("Y-m-d H:i:s");

        try {
            $stmt = $this->conn->prepare($query);
            $stmt->execute([
                ':firstName' => $user['firstName'],
                ':lastName' => $user['lastName'],
                ':password' => $user['password'],
                ':gmail' => $user['gmail'],
                ':phoneNumber' => $user['phoneNumber'],
                ':gender' => $user['gender'],
                ':address' => $user['address'],
                ':ic' => $user['ic'],
                ':username' => $user['username'],
                ':birthday' => $user['birthday'],
                ':position' => $user['position'],
                ':status' => $user['status'],
                ':wallet' => $user['wallet'],
                ':updated_date' => $currentDateTime,
                ':updated_by' => $user['updated_by'],
                ':memberPoint' => $user['memberPoint'],
                ':id' => $user['id'],
            ]);
        } catch (PDOException $ex) {
            return false;
        }
        return true;
    }

    public function staffEditRecord($user)
    {
        // The SQL query to update the user record
        $query = "UPDATE {$this->tableName} SET 
        firstName = :firstName, lastName = :lastName, gmail = :gmail, 
        phoneNumber = :phoneNumber, gender = :gender, address = :address, ic = :ic, username = :username, 
        birthday = :birthday, updated_date = :updated_date, 
        updated_by = :updated_by
        WHERE id = :id";


        try {
            // Prepare the statement for execution
            $stmt = $this->conn->prepare($query);

            // Execute the query with the parameters from the provided user array
            $stmt->execute([
                ':firstName' => $user['firstName'],
                ':lastName' => $user['lastName'],
                ':gmail' => $user['gmail'],
                ':phoneNumber' => $user['phoneNumber'],
                ':gender' => $user['gender'],
                ':address' => $user['address'],
                ':ic' => $user['ic'],
                ':username' => $user['username'],
                ':birthday' => $user['birthday'],
                ':updated_date' => $user['updated_date'],
                ':updated_by' => $user['updated_by'], // Who updated the profile
                ':id' => $user['id'], // User ID
            ]);
        } catch (PDOException $ex) {
            // Handle exception if the query fails
            return false;
        }

        // If everything is successful, return true
        return true;
    }

    public function staffEditStaffRecord($user)
    {
        // The SQL query to update the user record
        $query = "UPDATE {$this->tableName} SET 
        firstName = :firstName, lastName = :lastName, gmail = :gmail, 
        phoneNumber = :phoneNumber, gender = :gender, address = :address, ic = :ic, username = :username, 
        birthday = :birthday, updated_date = :updated_date, 
        updated_by = :updated_by, status = :status
        WHERE id = :id";


        try {
            // Prepare the statement for execution
            $stmt = $this->conn->prepare($query);

            // Execute the query with the parameters from the provided user array
            $stmt->execute([
                ':firstName' => $user['firstName'],
                ':lastName' => $user['lastName'],
                ':gmail' => $user['gmail'],
                ':phoneNumber' => $user['phoneNumber'],
                ':gender' => $user['gender'],
                ':address' => $user['address'],
                ':ic' => $user['ic'],
                ':username' => $user['username'],
                ':birthday' => $user['birthday'],
                ':updated_date' => $user['updated_date'],
                ':updated_by' => $user['updated_by'], // Who updated the profile
                ':id' => $user['id'], // User ID
                ':status' => $user['status'], // User ID
            ]);
        } catch (PDOException $ex) {
            // Handle exception if the query fails
            error_log("Database Error: " . $ex->getMessage());
            return false;
        }

        // If everything is successful, return true
        return true;
    }


    public function deleteRecord($id, $deletedBy, $deletedDate)
    {
        $query = "UPDATE {$this->tableName} 
              SET status = 'Deleted', updated_by = :deleted_by, updated_date = :deleted_date 
              WHERE id = :id";
        try {
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':id', $id);
            $stmt->bindParam(':deleted_by', $deletedBy);
            $stmt->bindParam(':deleted_date', $deletedDate);
            $stmt->execute();
        } catch (PDOException $ex) {
            return false;
        }
        return true;
    }


    public function isDuplicateGmail($gmail)
    {
        $query = "SELECT COUNT(*) as count FROM {$this->tableName} WHERE gmail = :gmail AND status IN ('Active', 'Unset')";

        try {
            $stmt = $this->conn->prepare($query);
            $stmt->execute([':gmail' => $gmail]);

            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return $result['count'] > 0;
        } catch (PDOException $ex) {
            // Log the error or handle as necessary
            return false;
        }
    }

    public function isDuplicateIC($ic)
    {
        $query = "SELECT COUNT(*) as count FROM {$this->tableName} WHERE ic = :ic AND status IN ('Active', 'Unset')";

        try {
            $stmt = $this->conn->prepare($query);
            $stmt->execute([':ic' => $ic]);

            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return $result['count'] > 0;
        } catch (PDOException $ex) {
            // Log the error or handle as necessary
            return false;
        }
    }

    public function isDuplicatePhoneNumber($phoneNumber)
    {
        $query = "SELECT COUNT(*) as count FROM {$this->tableName} WHERE phoneNumber = :phoneNumber AND status IN ('Active', 'Unset')";

        try {
            $stmt = $this->conn->prepare($query);
            $stmt->execute([':phoneNumber' => $phoneNumber]);

            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return $result['count'] > 0;
        } catch (PDOException $ex) {
            // Log the error or handle as necessary
            return false;
        }
    }

    public function isDuplicateUsername($username)
    {
        $query = "SELECT COUNT(*) as count FROM {$this->tableName} WHERE username = :username AND status IN ('Active', 'Unset')";

        try {
            $stmt = $this->conn->prepare($query);
            $stmt->execute([':username' => $username]);

            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return $result['count'] > 0;
        } catch (PDOException $ex) {
            // Log the error or handle as necessary
            return false;
        }
    }

    public function isDuplicateGmailById($gmail, $id)
    {
        $query = "SELECT COUNT(*) as count FROM {$this->tableName} WHERE gmail = :gmail AND id != :id AND status IN ('Active', 'Unset')";

        try {
            $stmt = $this->conn->prepare($query);
            $stmt->execute([':gmail' => $gmail, ':id' => $id]);

            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return $result['count'] > 0;
        } catch (PDOException $ex) {
            return false;
        }
    }

    public function isDuplicateUsernameById($username, $id)
    {
        $query = "SELECT COUNT(*) as count FROM {$this->tableName} WHERE username = :username AND id != :id AND status IN ('Active', 'Unset')";

        try {
            $stmt = $this->conn->prepare($query);
            $stmt->execute([':username' => $username, ':id' => $id]);

            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return $result['count'] > 0;
        } catch (PDOException $ex) {
            return false;
        }
    }

    public function isDuplicatePhoneNumberById($phoneNumber, $id)
    {
        $query = "SELECT COUNT(*) as count FROM {$this->tableName} WHERE phoneNumber = :phoneNumber AND id != :id AND status IN ('Active', 'Unset')";

        try {
            $stmt = $this->conn->prepare($query);
            $stmt->execute([':phoneNumber' => $phoneNumber, ':id' => $id]);

            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return $result['count'] > 0;
        } catch (PDOException $ex) {
            return false;
        }
    }

    public function isDuplicateIcById($ic, $id)
    {
        $query = "SELECT COUNT(*) as count FROM {$this->tableName} WHERE ic = :ic AND id != :id AND status IN ('Active', 'Unset')";

        try {
            $stmt = $this->conn->prepare($query);
            $stmt->execute([':ic' => $ic, ':id' => $id]);

            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return $result['count'] > 0;
        } catch (PDOException $ex) {
            return false;
        }
    }

    // Method to update the user's balance
    public function updateUserBalance($userId, $newBalance)
    {
        $query = "UPDATE {$this->tableName} SET wallet = :newBalance WHERE id = :userId AND status = 'Active'";

        try {
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':newBalance', $newBalance, PDO::PARAM_STR);
            $stmt->bindParam(':userId', $userId, PDO::PARAM_STR);

            // Execute the query
            $stmt->execute();

            // Check if the update was successful
            if ($stmt->rowCount() > 0) {
                return true;  // Balance updated successfully
            } else {
                return false;  // No rows affected (possibly invalid userId or already updated)
            }
        } catch (PDOException $ex) {
            // Log the error or handle it as necessary
            // Optionally, you could log the error to a file or a logging service
            error_log("Database error: " . $ex->getMessage());
            return false;  // Return false in case of error
        }
    }

    public function getUserByEmail($gmail)
    {
        // SQL query to fetch user by email
        $query = "SELECT * FROM {$this->tableName} WHERE gmail = :gmail AND status IN ('Active', 'Unset')";

        try {
            $stmt = $this->conn->prepare($query);
            $stmt->execute([':gmail' => $gmail]);

            // Fetch user data
            $result = $stmt->fetch(PDO::FETCH_ASSOC);

            // Return user data or false if no user found
            return $result ? $result : false;
        } catch (PDOException $ex) {
            // Log the error or handle it as needed
            error_log("Database Error: " . $ex->getMessage());
            return false;
        }
    }

    public function resetPassword($gmail, $newPassword)
    {
        // SQL query to update user's password
        $query = "UPDATE {$this->tableName} SET password = :newPassword WHERE gmail = :gmail AND status IN ('Active', 'Unset')";

        try {


            $stmt = $this->conn->prepare($query);

            // Bind parameters
            $stmt->bindParam(':gmail', $gmail, PDO::PARAM_STR);
            $stmt->bindParam(':newPassword', $newPassword, PDO::PARAM_STR);

            // Execute the statement
            $stmt->execute();

            // Return true if the password was successfully reset
            return $stmt->rowCount() > 0;
        } catch (PDOException $ex) {
            // Log the error or handle it as needed
            error_log("Database Error: " . $ex->getMessage());
            return false;
        }
    }

    public function activateUser($userId, $activatedBy, $activatedDate)
    {
        $query = "UPDATE {$this->tableName} SET status = 'Active', updated_by = :updated_by, updated_date = :updated_date WHERE id = :id";

        try {
            $stmt = $this->conn->prepare($query);
            $stmt->execute([
                ':updated_by' => $activatedBy,
                ':updated_date' => $activatedDate,
                ':id' => $userId
            ]);
        } catch (PDOException $ex) {
            return false;
        }

        return true;
    }

    public function updateUserPoints($userId, $pointsAfterDeduct) {
        // SQL query to update user's points
        $query = "UPDATE {$this->tableName} SET memberPoint = :pointsAfterDeduct WHERE id = :userId";

        try {
            $stmt = $this->conn->prepare($query);

            // Bind parameters
            $stmt->bindParam(':userId', $userId, PDO::PARAM_STR);
            $stmt->bindParam(':pointsAfterDeduct', $pointsAfterDeduct, PDO::PARAM_INT);

            // Execute the statement
            $stmt->execute();

            // Return true if the user's points were successfully updated
            return $stmt->rowCount() > 0;
        } catch (PDOException $ex) {
            // Log the error or handle it as needed
            error_log("Database Error: " . $ex->getMessage());
            return false;
        }
    }

    // Method to update the user's balance
    public function updateUserMemberPoint($userId, $newBalance)
    {
        $query = "UPDATE {$this->tableName} SET memberPoint = :memberPoint WHERE id = :userId AND status = 'Active'";

        try {
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':memberPoint', $newBalance, PDO::PARAM_INT);
            $stmt->bindParam(':userId', $userId, PDO::PARAM_STR);

            // Execute the query
            $stmt->execute();

            // Check if the update was successful
            if ($stmt->rowCount() > 0) {
                return true;  // Balance updated successfully
            } else {
                return false;  // No rows affected (possibly invalid userId or already updated)
            }
        } catch (PDOException $ex) {
            // Log the error or handle it as necessary
            // Optionally, you could log the error to a file or a logging service
            error_log("update member point failed: " . $ex->getMessage());
            return false;  // Return false in case of error
        }
    }
}
