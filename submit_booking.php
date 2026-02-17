<?php
// includes/submit_booking.php
require_once '../config/database.php';
require_once 'functions.php';

header('Content-Type: application/json');

// Get JSON input
$input = json_decode(file_get_contents('php://input'), true);

if (!$input) {
    echo json_encode(['success' => false, 'message' => 'Invalid input']);
    exit();
}

// Sanitize input
$name = sanitize($input['name'] ?? '');
$phone = sanitize($input['phone'] ?? '');
$email = sanitize($input['email'] ?? '');
$service_id = intval($input['service'] ?? 0);
$service_text = sanitize($input['service_text'] ?? '');
$appointment_date = sanitize($input['date'] ?? '');
$appointment_time = sanitize($input['time'] ?? '');
$notes = sanitize($input['notes'] ?? '');

// Validate required fields
if (empty($name) || empty($phone) || empty($email) || empty($service_id) || empty($appointment_date) || empty($appointment_time)) {
    echo json_encode(['success' => false, 'message' => 'All fields are required']);
    exit();
}

try {
    $db = getDB();
    
    // Check if client already exists in clients table
    $client_query = "SELECT client_id FROM clients WHERE phone = :phone OR email = :email";
    $client_stmt = $db->prepare($client_query);
    $client_stmt->bindParam(':phone', $phone);
    $client_stmt->bindParam(':email', $email);
    $client_stmt->execute();
    
    $client_id = null;
    
    if ($client_stmt->rowCount() > 0) {
        // Client exists, get their ID
        $client = $client_stmt->fetch(PDO::FETCH_ASSOC);
        $client_id = $client['client_id'];
        
        // Update client's info if needed
        $update_client = "UPDATE clients SET full_name = :name, last_service = :service WHERE client_id = :id";
        $update_stmt = $db->prepare($update_client);
        $update_stmt->bindParam(':name', $name);
        $update_stmt->bindParam(':service', $service_text);
        $update_stmt->bindParam(':id', $client_id);
        $update_stmt->execute();
        
    } else {
        // Create new client
        $insert_client = "INSERT INTO clients (full_name, phone, email, notes, last_service) 
                          VALUES (:name, :phone, :email, :notes, :service)";
        $insert_stmt = $db->prepare($insert_client);
        $insert_stmt->bindParam(':name', $name);
        $insert_stmt->bindParam(':phone', $phone);
        $insert_stmt->bindParam(':email', $email);
        $insert_stmt->bindParam(':notes', $notes);
        $insert_stmt->bindParam(':service', $service_text);
        $insert_stmt->execute();
        $client_id = $db->lastInsertId();
    }
    
    // Check if appointment time is available (not already booked)
    $check_query = "SELECT COUNT(*) as count FROM appointments 
                    WHERE appointment_date = :date AND appointment_time = :time 
                    AND status IN ('pending', 'confirmed')";
    $check_stmt = $db->prepare($check_query);
    $check_stmt->bindParam(':date', $appointment_date);
    $check_stmt->bindParam(':time', $appointment_time);
    $check_stmt->execute();
    $existing = $check_stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($existing['count'] > 0) {
        echo json_encode(['success' => false, 'message' => 'This time slot is already booked. Please choose another time.']);
        exit();
    }
    
    // Create appointment
    $appointment_query = "INSERT INTO appointments 
                          (client_id, service_id, appointment_date, appointment_time, client_name, client_phone, client_email, notes, status) 
                          VALUES 
                          (:client_id, :service_id, :date, :time, :name, :phone, :email, :notes, 'pending')";
    
    $appointment_stmt = $db->prepare($appointment_query);
    $appointment_stmt->bindParam(':client_id', $client_id);
    $appointment_stmt->bindParam(':service_id', $service_id);
    $appointment_stmt->bindParam(':date', $appointment_date);
    $appointment_stmt->bindParam(':time', $appointment_time);
    $appointment_stmt->bindParam(':name', $name);
    $appointment_stmt->bindParam(':phone', $phone);
    $appointment_stmt->bindParam(':email', $email);
    $appointment_stmt->bindParam(':notes', $notes);
    
    if ($appointment_stmt->execute()) {
        // Get appointment ID for reference
        $appointment_id = $db->lastInsertId();
        
        // Return success
        echo json_encode([
            'success' => true, 
            'message' => 'Booking successful! We will contact you within 24 hours.',
            'appointment_id' => $appointment_id
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to create appointment']);
    }
    
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}
?>