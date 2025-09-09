<?php 
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $firstname  = htmlspecialchars($_POST["firstname"] ?? '');
    $middlename = htmlspecialchars($_POST["middlename"] ?? '');
    $familyname = htmlspecialchars($_POST["familyname"] ?? '');
    $suffix     = htmlspecialchars($_POST["suffix"] ?? '');
    $contactNum = htmlspecialchars($_POST["contactNum"] ?? '');
    $section    = htmlspecialchars($_POST["section"] ?? '');
    $technology = htmlspecialchars($_POST["technology"] ?? '');
    $batch      = htmlspecialchars($_POST["batch"] ?? '');
    $schoolId   = htmlspecialchars($_POST["schoolId"] ?? '');

    if (!isset($_SESSION['students'])) {
        $_SESSION['students'] = [];
    }

    $_SESSION['students'][] = [
        "firstname"  => $firstname,
        "middlename" => $middlename,
        "familyname" => $familyname,
        "suffix"     => $suffix,
        "contact"    => $contactNum,
        "section"    => $section,
        "technology" => $technology,
        "batch"      => $batch,
        "schoolid"   => $schoolId
    ];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Data</title>
    <link rel="stylesheet" href="assets/css/registered.css">
</head>
<body>
    <div class="container">
        <div class="title">Registration Data</div>
        <div class="user-details-data">
            <label>First Name</label>
            <span><?php echo $firstname; ?></span>
        </div>
        <div class="user-details-data">
            <label>Middle Name</label>
            <span><?php echo $middlename; ?></span>
        </div>
        <div class="user-details-data">
            <label>Family Name</label>
            <span><?php echo $familyname; ?></span>
        </div>
        <div class="user-details-data">
            <label>Suffix</label>
            <span><?php echo $suffix; ?></span>
        </div>
        <div class="user-details-data">
            <label>Mobile No.</label>
            <span><?php echo $contactNum; ?></span>
        </div>
        <div class="user-details-data">
            <label>Section</label>
            <span><?php echo $section; ?></span>
        </div>
        <div class="user-details-data">
            <label>Technology</label>
            <span><?php echo $technology; ?></span>
        </div>
        <div class="user-details-data">
            <label>Batch</label>
            <span><?php echo $batch; ?></span>
        </div>
        <div class="user-details-data">
            <label>School ID</label>
            <span><?php echo $schoolId; ?></span>
        </div>

        <div class="btn-container">
            <a href="dashboard.php" class="btn">Okay</a>
        </div>
    </div>
</body>
</html>