<?php
session_start(); // Start or resume the session

// Validate and sanitize input
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validate gender
    if (isset($_POST['gender']) && ($_POST['gender'] === 'male' || $_POST['gender'] === 'female')) {
        $_SESSION['gender'] = $_POST['gender']; // Save gender in session
    } else {
        // Handle invalid input scenario
        $_SESSION['gender'] = null; // Or set default value
    }

    // Validate goal choice
    if (isset($_POST['goal']) && ($_POST['goal'] === 'Lose Weight' || $_POST['goal'] === 'Gain Muscles')) {
        $_SESSION['goal'] = $_POST['goal']; // Save goal in session
    } else {
        // Handle invalid input scenario
        $_SESSION['goal'] = null; // Or set default value
    }

    // Redirect to appropriate page based on validation
    if ($_SESSION['gender'] !== null && $_SESSION['goal'] !== null) {
        // Both gender and goal are valid, proceed to success page or further processing
        header("Location: exercise_schedule.php"); // Redirect to success page
        exit();
    } else {
        // Handle validation errors, redirect to error page or previous page
        header("Location: error_page.php"); // Redirect to error page
        exit();
    }
} 

// Display session variables (optional)
echo "Goal: " . $_SESSION['goal']; // Display goal
echo "Gender: " . $_SESSION['gender']; // Display gender
?>
