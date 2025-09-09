<?php
session_start();


if (!isset($_SESSION['students'])) $_SESSION['students'] = [];

$students = &$_SESSION['students'];


if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    if (isset($students[$id])) unset($students[$id]);
    $_SESSION['students'] = array_values($students);
    header("Location: dashboard.php");
    exit();
}


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_id'])) {
    $id = $_POST['edit_id'];
    if (isset($students[$id])) {
        $students[$id]['firstname'] = $_POST['editFirstname'];
        $students[$id]['middlename'] = $_POST['editMiddlename'];
        $students[$id]['familyname'] = $_POST['editFamilyname'];
        $students[$id]['suffix'] = $_POST['editSuffix'];
        $students[$id]['contact'] = $_POST['editContactNum'];
        $students[$id]['section'] = $_POST['editSection'];
        $students[$id]['technology'] = $_POST['editTechnology'];
        $students[$id]['batch'] = $_POST['editBatch'];
        $students[$id]['schoolid'] = $_POST['editSchoolId'];
    }
    header("Location: dashboard.php");
    exit();
}


$escapedStudents = [];
foreach ($students as $id => $s) {
    $escapedStudents[$id] = [
        'firstname' => htmlspecialchars($s['firstname']),
        'middlename' => htmlspecialchars($s['middlename']),
        'familyname' => htmlspecialchars($s['familyname']),
        'suffix' => htmlspecialchars($s['suffix']),
        'contact' => htmlspecialchars($s['contact']),
        'section' => htmlspecialchars($s['section']),
        'technology' => htmlspecialchars($s['technology']),
        'batch' => htmlspecialchars($s['batch']),
        'schoolid' => htmlspecialchars($s['schoolid']),
    ];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="assets/css/dashboard.css">
</head>
<body>
<div class="dash-container">
    <div class="dash-title">Student's Dashboard</div>
    
    <div class="content-wrapper">
        
        <div class="profile-container">
            <img src="assets/img/empty-profile.png" alt="Default Profile Picture">
            <span id="profileName">
                <?php 
                    $firstStudent = !empty($escapedStudents) ? reset($escapedStudents) : null;
                    echo $firstStudent ? $firstStudent['firstname'].' '.$firstStudent['familyname'] : 'No Student';
                ?>
            </span>
        </div>

        
        <div class="student-data">
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Mobile No.</th>
                        <th>Section</th>
                        <th>Batch</th>
                        <th>School ID</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($escapedStudents)): ?>
                        <?php foreach($escapedStudents as $id => $s): ?>
                            <tr data-id="<?php echo $id; ?>"
                                data-firstname="<?php echo $s['firstname']; ?>"
                                data-middlename="<?php echo $s['middlename']; ?>"
                                data-familyname="<?php echo $s['familyname']; ?>"
                                data-suffix="<?php echo $s['suffix']; ?>"
                                data-contact="<?php echo $s['contact']; ?>"
                                data-section="<?php echo $s['section']; ?>"
                                data-technology="<?php echo $s['technology']; ?>"
                                data-batch="<?php echo $s['batch']; ?>"
                                data-schoolid="<?php echo $s['schoolid']; ?>">
                                <td><?php echo $s['firstname'].' '.$s['middlename'].' '.$s['familyname'].' '.$s['suffix']; ?></td>
                                <td><?php echo $s['contact']; ?></td>
                                <td><?php echo $s['section']; ?></td>
                                <td><?php echo $s['batch']; ?></td>
                                <td><?php echo $s['schoolid']; ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="5">No students yet. Add one!</td></tr>
                    <?php endif; ?>
                </tbody>x
            </table>
            <div class="action-btn">
                <a href="index.php" class="add-btn">Add</a>
                <button class="edit-btn" id="edit-btn">Edit</button>
                <button class="delete-btn">Delete</button>  
            </div>
        </div>
    </div> 
</div>


<div class="modal" id="modal">
    <div class="modal-content">
        <div class="edit-title">Edit Student</div>
        <form id="edit-form" method="post">
            <input type="hidden" name="edit_id" id="editId">
            <div class="user-details">
                <div class="input-box">
                    <label for="editFirstname">First Name</label>
                    <input type="text" name="editFirstname" id="editFirstname">
                    <div class="error"></div>
                </div>
                <div class="input-box">
                    <label for="editMiddlename">Middle Name</label>
                    <input type="text" name="editMiddlename" id="editMiddlename">
                    <div class="error"></div>
                </div>
                <div class="input-box">
                    <label for="editFamilyname">Family Name</label>
                    <input type="text" name="editFamilyname" id="editFamilyname">
                    <div class="error"></div>
                </div>
                <div class="input-box">
                    <label for="editSuffix">Suffix</label>
                    <input type="text" name="editSuffix" id="editSuffix">
                    <div class="error"></div>
                </div>
                <div class="input-box">
                    <label for="editContactNum">Mobile No.</label>
                    <input type="text" name="editContactNum" id="editContactNum">
                    <div class="error"></div>
                </div>
                <div class="input-box">
                    <label for="editSection">Section</label>
                    <input type="text" name="editSection" id="editSection">
                    <div class="error"></div>
                </div>
                <div class="input-box">
                    <label for="editTechnology">Technology</label>
                    <select name="editTechnology" id="editTechnology">
                        <option value="" disabled>Select Technology</option>
                        <option value="Computer Engineering">Computer Engineering</option>
                        <option value="Electronics Engineering">Electronics Engineering</option>
                        <option value="Mechanical Engineering">Mechanical Engineering</option>
                        <option value="Electrical Engineering">Electrical Engineering</option>
                    </select>
                </div>
                <div class="input-box">
                    <label for="editBatch">Batch</label>
                    <input type="text" name="editBatch" id="editBatch">
                    <div class="error"></div>
                </div>  
                <div class="input-box">
                    <label for="editSchoolId">School ID</label>
                    <input type="text" name="editSchoolId" id="editSchoolId">
                    <div class="error"></div>
                </div>
            </div>
            <div class="edit-action-btn">
                <button type="submit" id="save-btn">Save</button>
                <button type="button" id="cancel-btn">Cancel</button>
            </div>
        </form>
    </div>
</div>

<script src="assets/js/action.js"></script>
<script src="assets/js/dashValidation.js" ></script>
</body>
</html>
