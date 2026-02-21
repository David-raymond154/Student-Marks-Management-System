<!DOCTYPE html>
<html>
<head>
    <title>Student Marks Form</title>
</head>
<body>
<h2>Student Marks Entry Form</h2>

<form action ="student_marks_app.php" method="post">
    Student Name:<br>
    <input type="text" name="name"><br><br>

    Subject 1 Marks:<br>
    <input type="text" name="sub1"><br><br>

    Subject 2 Marks:<br>
    <input type="text" name="sub2"><br><br>

    Subject 3 Marks:<br>
    <input type="text" name="sub3"><br><br>

    <button type="submit" name="submit">Submit</button>
</form>

</body>
</html>

<?php
$name = $total =$average =$grade =$status =$promotion = "";
$showResults = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $sub1 = $_POST['sub1'];
    $sub2 = $_POST['sub2'];
    $sub3 = $_POST['sub3'];


if ($name == "" || $sub1 =="" || $sub2 == "" || $sub3 == "") {
    echo "ERROR: Please fill in all fields.";
} 

elseif (!is_numeric($sub1) || !is_numeric($sub2) || !is_numeric($sub3)) {
    echo "ERROR: Marks must be numeric values.";
}

elseif ($sub1 < 0 || $sub1 > 100 || $sub2 < 0 || $sub2 > 100 || $sub3 < 0 || $sub3 > 100) {
    echo "ERROR: Marks must be between 0 and 100.";
}

else {
    $showResults = true;
    $total = $sub1 + $sub2 + $sub3;
    $average = $total / 3;

   if ($average >= 70 && $average <= 100) {
        $grade = "A";
   }  elseif ($average >= 60 && $average < 70) {
        $grade = "B";
   } elseif ($average >=50 && $average < 60) {
        $grade = "C";
   } elseif ($average >=40 && $average < 50) {
        $grade = "D";
   } else {
    $grade = "F";
   }


if ($average >= 40) {
    $status = "PASS";
} else {
    $status = "FAIL";
}

if ($average >= 50 && $sub1 >= 40 && $sub2 >= 40 && $sub3 >=40) {
    $promotion = "PROMOTED";
} else {
    $promotion = "NOT PROMOTED";
}
}
}
if ($showResults) {
        echo "<hr>";
        echo "<h3>Results</h3>";
        echo "Student Name: $name <br>";
        echo "Total Marks: $total <br>";
        echo "Average Marks: " . number_format($average, 2) . "<br>";
        echo "Grade: $grade <br>";
        echo "Status: $status <br>";
        echo "Promotion Status: $promotion <br>";
        echo "<hr>";

}
?>