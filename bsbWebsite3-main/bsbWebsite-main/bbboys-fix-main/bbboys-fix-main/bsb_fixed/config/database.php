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
                error_log("Database connection error: " . $this->conn->connect_error);
                http_response_code(500);
                echo json_encode(["success" => false, "message" => "A database error occurred. Please try again later."]);
                exit();
            }
            
            $this->conn->set_charset("utf8");
        } catch(Exception $exception) {
            error_log("Database connection error: " . $exception->getMessage());
            http_response_code(500);
            echo json_encode(["success" => false, "message" => "A database error occurred. Please try again later."]);
            exit();
        }

        return $this->conn;
    }
}
?>
