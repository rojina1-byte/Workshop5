<?php include "header.php"; ?>

<h3>Student List</h3>

<?php
if (file_exists("students.txt")) {
    $students = file("students.txt");

    foreach ($students as $student) {
        list($name, $email, $skills) = explode("|", $student);
        $skillsArray = explode(",", $skills);

        echo "<strong>Name:</strong> $name<br>";
        echo "<strong>Email:</strong> $email<br>";
        echo "<strong>Skills:</strong>";
        echo "<pre>";
        print_r($skillsArray);
        echo "</pre><hr>";
    }
} else {
    echo "No students found.";
}
?>

<?php include "footer.php"; ?>
