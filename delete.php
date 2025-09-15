<?php
// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$database = "noteit";

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if the ID is set in the URL
if (isset($_GET['id'])) {
    $user_id = $_GET['id'];

    // Prepare the delete query
    $sql = "DELETE FROM users WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $user_id); // 'i' is for integer data type

    if ($stmt->execute()) {
        // Redirect to the user list page after successful deletion
        header("Location: index.php"); // Redirect back to the users list page
        exit(); // Make sure no further code is executed
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
} else {
    echo "No user ID specified!";
}

$conn->close();
?>
