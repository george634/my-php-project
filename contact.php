<?php 
include 'navbar.footer.php'; 
include 'db_connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["name"];
    $date = $_POST["date"];
    $content = $_POST["content"];
    $Lname=$_POST['lname'];
    $email=$_POST['email'];

    $con = OpenCon(); // Open the database connection
    $query = "INSERT INTO contact (firstname, lastname, email, date, content) 
    VALUES ('$name', '$Lname', '$email', '$date', '$content')";
    if (mysqli_query($con, $query)) {
        echo "<script>alert('your content sent successfully.')</script>";
    } else {
        echo "<script>alert('Error sending content. Please try again.')</script>";
        // Log detailed error for debugging
        error_log("Error adding user: " . mysqli_error($con));
    }
    echo "<h1 style='color: antiquewhite;'>The form has been sent successfully</h1>";
    echo "<br><br><br><br><br>";
    echo "<h2 style='color: antiquewhite;'>Name: $name</h2>";
    echo "<h2 style='color: antiquewhite;'>Date: $date</h2>";
    echo "<h2 style='color: antiquewhite;'>Inserted content: $content</h2>";
} else {
    echo "<p>Form submission error</p>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Email and Name Form</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            padding: 0;
            background-color:black;
        }
        form {
            max-width: 200px;
            margin: auto;
        }
        label {
            display: block;
            margin-bottom: 8px;
            color:antiquewhite;
        }
        input {
            width: 100%;
            padding: 8px;
            margin-bottom: 16px;
        }
        
        .error-message {
            color: red;
        }
        h2{
            text-align: center;
        }
    </style>
    <script>
        function validateEmailAndName() {
            var emailInput = document.getElementById('email');
            var nameInput = document.getElementById('name');
            var emailErrorDiv = document.getElementById('email-error-message');
            var nameErrorDiv = document.getElementById('name-error-message');

            var emailPattern = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;

            // Email validation
            if (!emailPattern.test(emailInput.value)) {
                emailErrorDiv.innerHTML = 'email must have 1 "@" ';
                return false;
            } else {
                emailErrorDiv.innerHTML = '';
            }

            // Name validation
            if (nameInput.value.length < 5 || nameInput.value.length > 20) {
                nameErrorDiv.innerHTML = 'Name must have between 5 and 20 characters';
                return false;
            } else {
                nameErrorDiv.innerHTML = '';
            }

            return true;
        }
    </script>
</head>
<body>

    <h2>CONTACT US</h2>

    <form action="" method="post" onsubmit="return validateEmailAndName()">
        <label for="name">Name:</label>
        <input type="text" id="name" name="name" placeholder="Enter your name" required>
       
        <label for="lname">Last name:</label>
        <input type="text" id="lname" name="lname" placeholder="Enter your last name" required>

        <label for="email">Email:</label>
        <input type="text" id="email" name="email" placeholder="Enter your email" required>

        <label for="date">date:</label>
        <input type="datetime-local" id="date" name="date" placeholder="Enter the date" required>

        <label for="content">Content:</label>
        <input type="text" id="content" name="content" placeholder="Enter your intersted content" required>

        
        <div id="email-error-message" class="error-message"></div>
        <div id="name-error-message" class="error-message"></div>
        
        <button type="submit">Submit</button>
    </form>
<br><br><br>
</body>
</html>
