<?php
require_once 'config/database.php';

// Initialize database
initDatabase();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get form data
    $name = trim($_POST['name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $car_types = $_POST['car_types'] ?? [];

    // Validate required fields
    $errors = [];
    
    if (empty($name)) {
        $errors[] = 'Name is required';
    }
    
    if (empty($phone) || !preg_match('/^[0-9]{10}$/', $phone)) {
        $errors[] = 'Valid 10-digit phone number is required';
    }
    
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Valid email address is required';
    }
    
    if (empty($address)) {
        $errors[] = 'Address is required';
    }
    
    if (empty($car_types)) {
        $errors[] = 'Please select at least one car type';
    }

    // If no errors, save to database
    if (empty($errors)) {
        try {
            $conn = getDBConnection();
            
            $sql = "INSERT INTO enquiries (name, phone, email, address, car_types) VALUES (:name, :phone, :email, :address, :car_types)";
            $stmt = $conn->prepare($sql);
            
            $car_types_string = implode(', ', $car_types);
            
            $stmt->bindParam(':name', $name);
            $stmt->bindParam(':phone', $phone);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':address', $address);
            $stmt->bindParam(':car_types', $car_types_string);
            
            $stmt->execute();
            
            // Redirect to success page
            header('Location: index.php?success=1');
            exit;
            
        } catch(PDOException $e) {
            $errors[] = 'Database error: ' . $e->getMessage();
        }
    }

    // If there are errors, redirect back with error message
    if (!empty($errors)) {
        $error_msg = urlencode(implode(', ', $errors));
        header('Location: index.php?error=' . $error_msg);
        exit;
    }
} else {
    // If not POST request, redirect to form
    header('Location: index.php');
    exit;
}
?>
