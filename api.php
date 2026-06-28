<?php
header('Content-Type: application/json');
require_once 'config.php';

$action = $_GET['action'] ?? '';
$conn = getDBConnection();

switch ($action) {
    case 'generate':
        // Generate new temporary email
        $email = generateTempEmail();
        $expiresAt = date('Y-m-d H:i:s', strtotime('+1 hour'));
        
        $sql = "INSERT INTO email_addresses (email_address, expires_at) VALUES (?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ss", $email, $expiresAt);
        
        if ($stmt->execute()) {
            echo json_encode([
                'success' => true,
                'email' => $email,
                'expires_at' => $expiresAt
            ]);
        } else {
            echo json_encode(['success' => false, 'error' => $stmt->error]);
        }
        $stmt->close();
        break;
        
    case 'check':
        // Check if email exists and is valid
        $email = $_GET['email'] ?? '';
        $sql = "SELECT expires_at FROM email_addresses WHERE email_address = ? AND expires_at > NOW()";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($row = $result->fetch_assoc()) {
            echo json_encode([
                'success' => true,
                'valid' => true,
                'expires_at' => $row['expires_at']
            ]);
        } else {
            echo json_encode(['success' => true, 'valid' => false]);
        }
        $stmt->close();
        break;
        
    case 'emails':
        // Get emails for a specific address
        $email = $_GET['email'] ?? '';
        $sql = "SELECT * FROM emails WHERE email_address = ? ORDER BY received_at DESC";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $emails = [];
        while ($row = $result->fetch_assoc()) {
            $emails[] = $row;
        }
        
        echo json_encode(['success' => true, 'emails' => $emails]);
        $stmt->close();
        break;
        
    case 'receive':
        // Simulate receiving an email (for testing)
        $email = $_POST['email'] ?? '';
        $sender = $_POST['sender'] ?? 'test@example.com';
        $subject = $_POST['subject'] ?? 'Test Email';
        $body = $_POST['body'] ?? 'This is a test email body.';
        
        $sql = "INSERT INTO emails (email_address, sender, subject, body) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssss", $email, $sender, $subject, $body);
        
        if ($stmt->execute()) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'error' => $stmt->error]);
        }
        $stmt->close();
        break;
        
    case 'delete':
        // Delete an email
        $id = $_POST['id'] ?? '';
        $sql = "DELETE FROM emails WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);
        
        if ($stmt->execute()) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'error' => $stmt->error]);
        }
        $stmt->close();
        break;
        
    default:
        echo json_encode(['success' => false, 'error' => 'Invalid action']);
}

$conn->close();
?>
