<?php
require_once "Student.php";
require_once "Teacher.php";

$students = [];

$s1 = new Student("Mankita", "mank@.com", "9800000001", "S01", "MD", 4);
$s1->addMarks(80);
$s1->addMarks(85);
$s1->addMarks(90);

$s2 = new Student("Nikesh", "Nik@gmail.com", "9800000002", "S02", "MBBS", 6);
$s2->addMarks(75);
$s2->addMarks(70);

$students[] = $s1;
$students[] = $s2;

$teachers = [];

$t1 = new Teacher("Mr. Bipin", "Bip@gmail.com", "9800000003", "T01", "MD");
$t1->addSubject("Physics");
$t1->addSubject("Biology");

$teachers[] = $t1;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Management System</title>
    <style>
        table { border-collapse: collapse; width: 70%; margin-bottom: 30px; }
        th, td { border: 1px solid black; padding: 8px; text-align: center; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>

<h2>Students List</h2>
<table>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Course</th>
        <th>Semester</th>
        <th>GPA</th>
    </tr>
    <?php foreach ($students as $student): ?>
    <tr>
        <?php foreach ($student->getData() as $value): ?>
            <td><?= $value ?></td>
        <?php endforeach; ?>
    </tr>
    <?php endforeach; ?>
</table>

<h2>Teachers List</h2>
<table>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Department</th>
        <th>Subjects</th>
    </tr>
    <?php foreach ($teachers as $teacher): ?>
    <tr>
        <?php foreach ($teacher->getData() as $value): ?>
            <td><?= $value ?></td>
        <?php endforeach; ?>
    </tr>
    <?php endforeach; ?>
</table>

</body>
</html>
