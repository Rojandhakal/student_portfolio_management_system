<h2>Add Students Info</h2>
<form method="post">
    Name: <input type="text" name="name" required><br><br>
    Email: <input type="email" name="email" required><br><br>
    Skills: <input type="text" name="skills" required><br><br>
    <button type="submit">Submit</button>
</form>
<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try{
    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $skills = trim($_POST["skills"]);

    if(empty($name) || empty($email) || empty($skills)) {
        throw new Exception("All fields are required.");
    }
    if(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        throw new Exception("Invalid email format.");
    }
    $skillsArray = explode(",", $skills);
    $skillsArray = array_map("trim", $skillsArray);

    $data=$name . "|" . $email . "|" . implode(",", $skillsArray) . "\n";
    file_put_contents("students.txt", $data, FILE_APPEND);
    echo "<h3>Student Information Submitted:</h3>";
    echo "Name: $name <br>";
    echo "Email: $email <br>";
    echo "Skills as Array:";
    echo "<pre>";
    print_r($skillsArray);
    echo "</pre>";
    echo "Student information saved successfully.";
    } catch (Exception $e) {
        echo "Error: " . $e->getMessage();
}
}
?>