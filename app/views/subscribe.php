<?php
// include 'db.php';

// if ($_SERVER['REQUEST_METHOD'] === 'POST') {
//     $email = $_POST['email'];

//     // Validate email
//     if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
//         echo "Invalid email format.";
//         exit;
//     }

//     // Insert email into the database
//     try {
//         $stmt = $conn->prepare("INSERT INTO subscribers (email) VALUES (:email)");
//         $stmt->bindParam(':email', $email);
//         $stmt->execute();
//         echo "Thank you for subscribing!";
//     } catch (PDOException $e) {
//         echo "Error: " . $e->getMessage();
//     }
// }
?>