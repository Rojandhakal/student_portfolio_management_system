<?php
include 'header.php';
?>
<h2>Student List</h2>

<?php
if (!file_exists("students.txt")) {
    echo "No students found.";
    include 'footer.php';
    exit;
}
$students = file("students.txt");
foreach ($students as $student) {
    list($name, $email, $skills) = explode("|", trim($student));
    $skillsArray = explode(",", $skills);
    $skillsArray = array_map("trim", $skillsArray);
    ?>
    <p>
        <strong>Name:</strong> <?php echo $name; ?><br>
        <strong>Email:</strong> <?php echo $email; ?><br>
        <strong>Skills:</strong>
        <pre><?php print_r($skillsArray); ?></pre>
    </p>
    <hr>
<?php
}
include 'footer.php';
?>
