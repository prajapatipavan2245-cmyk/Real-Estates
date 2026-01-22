<?php
session_start();
require_once '../db_connection.php';

class AdminAuth {
    private $db;
    
    public function __construct() {
        $this->db = (new Database())->getConnection();
    }
    
    public function login($username, $password) {
        try {
            $stmt = $this->db->prepare("
                SELECT id, username, email, password_hash, full_name, role, is_active 
                FROM admin_users 
                WHERE username = ? AND is_active = TRUE
            ");
            $stmt->execute([$username]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($user && password_verify($password, $user['password_hash'])) {
                // Update last login
                $update_stmt = $this->db->prepare("
                    UPDATE admin_users SET last_login = CURRENT_TIMESTAMP WHERE id = ?
                ");
                $update_stmt->execute([$user['id']]);
                
                // Set session
                $_SESSION['admin_logged_in'] = true;
                $_SESSION['admin_id'] = $user['id'];
                $_SESSION['admin_username'] = $user['username'];
                $_SESSION['admin_role'] = $user['role'];
                $_SESSION['admin_name'] = $user['full_name'];
                
                return true;
            }
            return false;
        } catch(PDOException $e) {
            error_log("Admin login error: " . $e->getMessage());
            return false;
        }
    }
    
    public function checkAuth() {
        if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
            header('Location: index.php');
            exit;
        }
    }
    
    public function logout() {
        session_destroy();
        header('Location: index.php');
        exit;
    }
    
    public function getStats() {
        try {
            $stats = [];
            
            // Total contacts
            $stmt = $this->db->query("SELECT COUNT(*) as total FROM contacts");
            $stats['total_contacts'] = $stmt->fetchColumn();
            
            // Total bookings
            $stmt = $this->db->query("SELECT COUNT(*) as total FROM bookings");
            $stats['total_bookings'] = $stmt->fetchColumn();
            
            // Total subscribers
            $stmt = $this->db->query("SELECT COUNT(*) as total FROM newsletter_subscribers WHERE is_active = TRUE");
            $stats['total_subscribers'] = $stmt->fetchColumn();
            
            // Total projects
            $stmt = $this->db->query("SELECT COUNT(*) as total FROM projects");
            $stats['total_projects'] = $stmt->fetchColumn();
            
            // New contacts today
            $stmt = $this->db->query("SELECT COUNT(*) as total FROM contacts WHERE DATE(created_at) = CURDATE()");
            $stats['new_contacts_today'] = $stmt->fetchColumn();
            
            // Pending bookings
            $stmt = $this->db->query("SELECT COUNT(*) as total FROM bookings WHERE status = 'pending'");
            $stats['pending_bookings'] = $stmt->fetchColumn();
            
            return $stats;
        } catch(PDOException $e) {
            error_log("Stats error: " . $e->getMessage());
            return [];
        }
    }
}

$adminAuth = new AdminAuth();
?>