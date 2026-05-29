<?php
/**
 * Database Configuration
 * Backstreet Boys Fan Website
 */

class Database {
    private $host = "localhost";
    private $db_name = "bsb_fan_website";
    private $username = "root";
    private $password = "";
    private $conn;

    /**
     * Get database connection
     */
    public function getConnection() {
        $this->conn = null;

        try {
            $this->conn = new mysqli(
                $this->host,
                $this->username,
                $this->password,
                $this->db_name
            );
            
            if ($this->conn->connect_error) {
                throw new Exception("Connection failed: " . $this->conn->connect_error);
            }
            
            $this->conn->set_charset("utf8");
        } catch(Exception $exception) {
            // FIX #17: Do NOT expose internal DB error details to users.
            // Log internally and return a generic message.
            error_log("Database connection error: " . $exception->getMessage());
            http_response_code(500);
            echo json_encode(["success" => false, "message" => "A database error occurred. Please try again later."]);
            exit();
        }

        return $this->conn;
    }
}
?>
