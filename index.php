<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $_SESSION['registration'] = [
        'firstname'   => htmlspecialchars($_POST['firstname']),
        'middlename'  => htmlspecialchars($_POST['middlename']),
        'familyname'  => htmlspecialchars($_POST['familyname']),
        'suffix'      => htmlspecialchars($_POST['suffix']),
        'mobileno'    => htmlspecialchars($_POST['contactNum']),
        'section'     => htmlspecialchars($_POST['section']),
        'technolgy'   => htmlspecialchars($_POST['technology']),
        'batch'       => htmlspecialchars($_POST['batch']),
        'schoolid'    => htmlspecialchars($_POST['schoolId'])
    ];

    header("Location: success.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/style.css">
    <title>Registration Form</title>
</head>
<body>

    <div class="container">
    <div class="title">Registration</div>
    <form id="form" action="registered.php"  method="post" >
        <div class="user-details">
            <div class="input-box">
                <label for="firstname">First Name</label>
                <input type="text" name="firstname" placeholder="e.g., John" id="firstname">
                <div class="error"></div>
            </div>

            <div class="input-box">
                <label for="middlename">Middle Name</label>
                <input type="text" name="middlename" placeholder="Leave blank if none" id="middlename">
                <div class="error"></div>
            </div>

            <div class="input-box">
                <label for="familyname">Family Name</label>
                <input type="text" name="familyname" placeholder="e.g., Smith" id="familyname" >
                <div class="error"></div>
            </div>

            <div class="input-box">
                <label for="suffix">Suffix (Optional)</label>
                <input type="text" name="suffix" placeholder="e.g., Jr., Sr., III" id="suffix">
                <div class="error"></div>
            </div>

            <div class="input-box">
                <label for="contactNum">Mobile No.</label>
                <input type="text" name="contactNum" inputmode="numeric" id="contactNum" placeholder="Contact number">
                <div class="error"></div>
            </div>

            <div class="input-box">
                <label for="section">Section</label>
                <input type="text" name="section" placeholder="e.g., 5G" id="section">
                <div class="error"></div>
            </div>

            <div class="input-box">
                <label for="technology">Technology</label>
                <select name="technology" id="technology" required>
                    <option value="" disabled selected>Select your technology</option>
                    <option value="Computer Engineering">Computer Engineering</option>
                    <option value="Electronics Engineering">Electronics Engineering</option>
                    <option value="Mechanical Engineering">Mechanical Engineering</option>
                    <option value="Electrical Engineering">Electrical Engineering</option>
                </select>
            </div>

            <div class="input-box">
                <label for="batch">Batch</label>
                <input type="text" name="batch" placeholder="e.g., 33" id="batch">
                <div class="error"></div>
            </div>

            <div class="input-box">
                <label for="schoolId">School ID</label>
                <input type="text" name="schoolId" placeholder="Format: 2023-33-166" id="schoolId" inputmode="numeric">
                <div class="error"></div>
            </div>
        </div>
       <div class="button">
        <input type="submit" value="Register">
       </div>
    </form>
   </div>
   <script src="assets/js/script.js"></script>
</body>
</html>