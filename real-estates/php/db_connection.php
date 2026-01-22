<?php
require_once 'config.php';

class Database {
    private $host = DB_HOST;
    private $dbname = DB_NAME;
    private $username = DB_USER;
    private $password = DB_PASS;
    private $conn;

    public function getConnection() {
        $this->conn = null;

        try {
            $this->conn = new PDO(
                "mysql:host=" . $this->host . ";dbname=" . $this->dbname . ";charset=utf8mb4",
                $this->username,
                $this->password,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false
                ]
            );
        } catch(PDOException $exception) {
            error_log("Connection error: " . $exception->getMessage());
            sendResponse(false, "Database connection failed. Please try again later.");
        }

        return $this->conn;
    }

    // Create tables if they don't exist
    public function createTables() {
        try {
            $conn = $this->getConnection();
            
            // Contacts table
            $conn->exec("CREATE TABLE IF NOT EXISTS contacts (
                id INT AUTO_INCREMENT PRIMARY KEY,
                name VARCHAR(100) NOT NULL,
                email VARCHAR(100) NOT NULL,
                phone VARCHAR(20) NOT NULL,
                project_type VARCHAR(50),
                message TEXT,
                ip_address VARCHAR(45),
                user_agent TEXT,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                status ENUM('new', 'contacted', 'converted') DEFAULT 'new'
            )");

            // Bookings table
            $conn->exec("CREATE TABLE IF NOT EXISTS bookings (
                id INT AUTO_INCREMENT PRIMARY KEY,
                first_name VARCHAR(50) NOT NULL,
                last_name VARCHAR(50) NOT NULL,
                email VARCHAR(100) NOT NULL,
                phone VARCHAR(20) NOT NULL,
                project_interest VARCHAR(50) NOT NULL,
                visit_date DATE NOT NULL,
                visit_time TIME NOT NULL,
                visitors INT DEFAULT 1,
                purpose VARCHAR(50),
                additional_requirements TEXT,
                newsletter_subscription BOOLEAN DEFAULT TRUE,
                ip_address VARCHAR(45),
                user_agent TEXT,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                status ENUM('pending', 'confirmed', 'completed', 'cancelled') DEFAULT 'pending'
            )");

            // Newsletter subscribers table
            $conn->exec("CREATE TABLE IF NOT EXISTS newsletter_subscribers (
                id INT AUTO_INCREMENT PRIMARY KEY,
                email VARCHAR(100) UNIQUE NOT NULL,
                name VARCHAR(100),
                subscribed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                is_active BOOLEAN DEFAULT TRUE
            )");

            // Projects table
            $conn->exec("CREATE TABLE IF NOT EXISTS projects (
                id INT AUTO_INCREMENT PRIMARY KEY,
                name VARCHAR(100) UNIQUE NOT NULL,
                title VARCHAR(200) NOT NULL,
                description TEXT,
                configuration VARCHAR(50),
                area VARCHAR(50),
                price VARCHAR(100),
                features TEXT,
                images TEXT,
                status ENUM('active', 'inactive') DEFAULT 'active',
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            )");

            // Insert sample projects
            $this->insertSampleProjects($conn);

        } catch(PDOException $exception) {
            error_log("Table creation error: " . $exception->getMessage());
        }
    }

    private function insertSampleProjects($conn) {
        $projects = [
            [
                'name' => 'heritage',
                'title' => 'Heritage Collection',
                'description' => 'Experience the perfect blend of traditional elegance and modern comfort with our Heritage Collection.',
                'configuration' => '3 BHK',
                'area' => '3500 Sq.Ft.',
                'price' => '₹4.5 Crore*',
                'features' => 'Spacious Living Room,Modular Kitchen,3 Master Bedrooms,Private Garden,2 Car Parking,Vitrified Flooring,Italian Marble,Smart Home Ready'
            ],
            [
                'name' => 'royal',
                'title' => 'Royal Collection',
                'description' => 'The Royal Collection offers unparalleled luxury with premium amenities and exquisite craftsmanship.',
                'configuration' => '4 BHK',
                'area' => '4500 Sq.Ft.',
                'price' => '₹6.2 Crore*',
                'features' => 'Private Swimming Pool,Home Automation,4 Master Bedrooms,Landscaped Garden,4 Car Parking,Jacuzzi in Master Bath,Private Theater,Smart Security'
            ],
            [
                'name' => 'grand',
                'title' => 'Grand Collection',
                'description' => 'The Grand Collection represents the pinnacle of luxury living with expansive spaces and unmatched elegance.',
                'configuration' => '5 BHK',
                'area' => '5500 Sq.Ft.',
                'price' => '₹8.5 Crore*',
                'features' => 'Olympic Size Pool,Full Home Automation,5 Master Suites,Private Gym & Spa,6 Car Parking,Home Theater,Wine Cellar,Smart Home System'
            ]
        ];

        foreach ($projects as $project) {
            $stmt = $conn->prepare("
                INSERT IGNORE INTO projects (name, title, description, configuration, area, price, features, images) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([
                $project['name'],
                $project['title'],
                $project['description'],
                $project['configuration'],
                $project['area'],
                $project['price'],
                $project['features'],
                '[]'
            ]);
        }
    }
}

// Initialize database and create tables
$database = new Database();
$db = $database->getConnection();
$database->createTables();
?>