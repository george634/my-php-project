<?php
include 'navbar.footer.php';
include 'db_connection.php';
$con = OpenCon(); // Open database connection

$username = $_SESSION['Username'];

// Query to get the user's ID from the users table
$userQuery = "SELECT id FROM users WHERE username = '$username'";
$userResult = mysqli_query($con, $userQuery);

if (mysqli_num_rows($userResult) > 0) {
    $userData = mysqli_fetch_assoc($userResult);
    $userId = $userData['id'];

    // Check if the user's ID exists in the manager table
    $managerQuery = "SELECT * FROM manager WHERE manager_id = '$userId'";
    $managerResult = mysqli_query($con, $managerQuery);

    if (mysqli_num_rows($managerResult) > 0) {
        // User is a manager
        echo "<div class='manager-panel'>";
        echo "<h2>Manager Panel</h2>";
        echo "<div>";
        echo "<h3>User Management</h3>";
        echo "<form action='whatmangmentcando.php' method='post'>";
        echo "<input type='submit' name='submit' value='Add User'>";
        echo "</form>";
        echo "<form action='whatmangmentcando.php' method='post'>";
        echo "<input type='submit' name='submit' value='Remove User'>";
        echo "</form>";

        echo "<form action='whatmangmentcando.php' method='post'>";
        echo "<input type='submit' name='submit' value='Show all users'>";
        echo "</form>";

                echo "<h3>Product Management</h3>";
        echo "<form action='whatmangmentcando.php' method='post'>";
        echo "<input type='submit' name='submit' value='Add Product'>";
        echo "</form>";
        echo "<form action='whatmangmentcando.php' method='post'>";
        echo "<input type='submit' name='submit' value='Remove Product'>";
        echo "</form>";

        echo "<form action='whatmangmentcando.php' method='post'>";
        echo "<input type='submit' name='submit' value='Show all product'>";
        echo "</form>";

        echo "<form action='whatmangmentcando.php' method='post'>";
        echo "<input type='submit' name='submit' value='Show Additional Options'>";
        echo "</form>";
        echo "<form action='whatmangmentcando.php' method='post'>";
        echo "<input type='submit' name='submit' value='add to inventory'>";
        echo "</form>";
        echo "</div>";

        // Show manager's data with inputs
        echo "<h2>Manager Information</h2>";
        $managerDataQuery = "SELECT * FROM users WHERE id='$userId'";
        $managerDataResult = mysqli_query($con, $managerDataQuery);

        if (mysqli_num_rows($managerDataResult) > 0) {
            echo "<table border='1' id='managerData'>
                <tr>
                    <th>Username</th>
                    <th>Password</th>
                    <th>First Name</th>
                    <th>Last Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Birthday</th>
                    <th>ID</th>
                    <th>Looked</th>
                    <th>Login Attempts</th>
                </tr>";

                while($row = mysqli_fetch_assoc($managerDataResult)) {
                    echo "<tr>";
                    echo "<td>{$row['username']}</td>";
                    echo "<td>{$row['password']}</td>";
                    echo "<td>{$row['firstname']}</td>";
                    echo "<td>{$row['lastname']}</td>";
                    echo "<td>{$row['email']}</td>";
                    echo "<td>{$row['phone']}</td>";
                    echo "<td>{$row['birthday']}</td>";
                    echo "<td>{$row['id']}</td>";
                    echo "<td>{$row['looked']}</td>";
                    echo "<td>{$row['login_attempts']}</td>";
                    echo "</tr>";
                }

            echo "</table>";
            echo "<button onclick='toggleManagerData()'>Show Manager Data</button>";
            echo "<br>";echo "<br>";echo "<br>";echo "<br>";echo "<br>";

        } else {
            echo "Manager information not found.";
        }
        echo "</div>";
    } else {
        echo "User is not a manager.";
        echo "<form action='whatmangmentcando.php' method='post'>";
        echo "<input type='submit' name='submit' value='Show Order' class='show-order-button'>";
        echo "</form>";

        $memberDataQuery = "SELECT * FROM users WHERE id='$userId'";
        $memberDataResult = mysqli_query($con, $memberDataQuery);
        if (mysqli_num_rows($memberDataResult) > 0) {
            echo "<table border='1' id='memberData'>
                <tr>
                    <th>Username</th>
                    <th>Password</th>
                    <th>First Name</th>
                    <th>Last Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Birthday</th>
                    <th>ID</th>
                    <th>Looked</th>
                    <th>Login Attempts</th>
                </tr>";

                while($row = mysqli_fetch_assoc($memberDataResult)) {
                    echo "<tr>";
                    echo "<td>{$row['username']}</td>";
                    echo "<td>{$row['password']}</td>";
                    echo "<td>{$row['firstname']}</td>";
                    echo "<td>{$row['lastname']}</td>";
                    echo "<td>{$row['email']}</td>";
                    echo "<td>{$row['phone']}</td>";
                    echo "<td>{$row['birthday']}</td>";
                    echo "<td>{$row['id']}</td>";
                    echo "<td>{$row['looked']}</td>";
                    echo "<td>{$row['login_attempts']}</td>";
                    echo "</tr>";
                }
            }


        echo "<div class='member-panel'>";
    echo "<h2>Member Panel</h2>";
    echo "<button onclick='toggleMemberData()'>Show Member Data</button>";
    echo "</div>";


    echo '<button onclick="showGenderForm()" class="action-button">make your exercise schedule</button>';

    // JavaScript function to display the exercise schedule code
   
    
    }

    
} else {
    // User not found
    echo "User not found.";
}

CloseCon($con); // Close database connection
?>


<script>
function showGenderForm() {
  // Create HTML for gender selection modal
  var genderForm = `
    <div id="gender-form" class="modal">
      <div class="modal-content">
        <h2>Choose Your Gender:</h2>
        <form id="genderSelectForm">
          <label>
            <input type="radio" name="gender" value="male">
            Male
          </label><br>
          <label>
            <input type="radio" name="gender" value="female">
            Female
          </label><br>
          <button type="button" onclick="selectGender()">Next</button>
        </form>
      </div>
    </div>`;

  // Append gender form to the body
  document.body.insertAdjacentHTML("beforeend", genderForm);
}

function selectGender() {
  var form = document.getElementById("genderSelectForm");
  var selectedGender = form.querySelector('input[name="gender"]:checked');

  if (selectedGender) {
    var gender = selectedGender.value;

    // Create HTML for exercise schedule modal based on selected gender
    var codeSnippet = `
      <div id="exercise-schedule" class="modal">
        <div class="modal-content">
          <h2>Choose Your Goal:</h2>
          <p>You are ${gender}</p>
          <form action='exercise_schedule.php' method='post'>
            <input type='hidden' name='gender' value='${gender}'>
            <h3>${gender === 'male' ? 'Male Options:' : 'Female Options:'}</h3>
            <input type='submit' name='goal' value='Lose Weight'>
            <input type='submit' name='goal' value='Gain Muscles'>
          </form>
        </div>
      </div>`;

    // Append exercise schedule modal to the body
    document.body.insertAdjacentHTML("beforeend", codeSnippet);

    // Remove the gender selection modal
    document.getElementById("gender-form").remove();
  } else {
    alert("Please select your gender.");
  }
}


function toggleManagerData() {
    var managerData = document.getElementById("managerData");
    if (managerData.style.display === "none") {
        managerData.style.display = "block";
    } else {
        managerData.style.display = "none";
    }
}

function toggleMemberData() {
    var memberData = document.getElementById("memberData");
    if (memberData.style.display === "none") {
        memberData.style.display = "block";
    } else {
        memberData.style.display = "none";
    }
}

function showAllUsers() {
    // Redirect to a page to show all users
    window.location.href = "show_all_users.php";
}

function showAllProducts() {
    // Redirect to a page to show all products
    window.location.href = "show_all_products.php";
}
</script>

<style>
    /* Manager Panel */
    .manager-panel {
        margin-top: 20px;
        padding: 10px;
        border: 1px solid #ccc;
        border-radius: 5px;
        background-color: #f9f9f9;
    }

    .manager-panel h2 {
        font-size: 24px;
        margin-bottom: 10px;
    }

    .manager-panel h3 {
        font-size: 20px;
        margin-bottom: 5px;
    }

    .manager-panel form {
        margin-bottom: 10px;
    }

    .manager-panel input[type="submit"] {
        background-color: #4CAF50;
        color: white;
        padding: 10px 20px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        margin-right: 10px;
    }

    .manager-panel input[type="submit"]:hover {
        background-color: #45a049;
    }

    /* Manager Information */
    #managerData {
        display: none;
    }

    #managerData table {
        width: 100%;
        border-collapse: collapse;
    }

    #managerData th, #managerData td {
        border: 1px solid #ddd;
        padding: 8px;
        text-align: left;
    }

    #managerData th {
        background-color: #f2f2f2;
    }

    #managerData button {
        margin-top: 10px;
        padding: 8px 16px;
        background-color: #4CAF50;
        color: white;
        border: none;
        border-radius: 5px;
        cursor: pointer;
    }

    #managerData button:hover {
        background-color: #45a049;
    }

    /* Member Panel */
    .member-panel {
        margin-top: 20px;
    }

    .member-panel button {
        margin-top: 10px;
        padding: 8px 16px;
        background-color: #4CAF50;
        color: white;
        border: none;
        border-radius: 5px;
        cursor: pointer;
    }

    .member-panel button:hover {
        background-color: #45a049;
    }
    /* Show Order Button */
.show-order-button {
    margin-top: 10px;
    padding: 8px 16px;
    background-color: #4CAF50;
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
}

.show-order-button:hover {
    background-color: #45a049;
}
.action-button {
    display: inline-block;
    padding: 8px 16px;
    background-color: #4CAF50;
    color: white;
    text-decoration: none;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    margin-top: 15px;
    font-size: 15px; 
}


.action-button:hover {
    background-color: #45a049;
}
/* Modal container */
.modal {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background-color: rgba(0, 0, 0, 0.5); /* Semi-transparent background */
  display: flex;
  justify-content: center;
  align-items: center;
  z-index: 9999;
}

/* Modal content */
.modal-content {
  background-color: #fff; /* White background */
  padding: 20px;
  border-radius: 8px;
  box-shadow: 0 0 20px rgba(0, 0, 0, 0.2); /* Soft box shadow */
  max-width: 80%; /* Limit width for better readability */
  text-align: center;
}

.modal h2 {
  font-size: 24px;
  margin-bottom: 10px;
}

.modal p {
  font-size: 16px;
  margin-bottom: 20px;
}

.modal form {
  margin-top: 10px;
}

.modal form input[type="radio"] {
  margin-right: 10px;
}

.modal form button {
  padding: 10px 20px;
  background-color: #4CAF50;
  color: white;
  border: none;
  border-radius: 5px;
  cursor: pointer;
}

.modal form button:hover {
  background-color: #45a049;
}

.modal h3 {
  font-size: 18px;
  margin-bottom: 10px;
}


</style>
