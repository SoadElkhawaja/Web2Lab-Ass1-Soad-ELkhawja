<?php
//Ass1 - Part1
//Associated Array of at least 5 students
$students = array(


    ["name" => "Ahmed Ali", "grade" => 95, "age" => 20],
    ["name" => "Sara Mohammed", "grade" => 82, "age" => 21],
    ["name" => "Omar Hassan", "grade" => 74, "age" => 22],
    ["name" => "Lina Khalil", "grade" => 63, "age" => 19],
    ["name" => "Yousef Nasser", "grade" => 45, "age" => 23]
);

//calculateStatus function
function calculateStatus($grade)
{
    if ($grade >= 90) {
        return "Excellent";
    } elseif ($grade >= 80) {
        return "Very Good";
    } elseif ($grade >= 70) {
        return "Good";
    } elseif ($grade >= 60) {
        return "Accepted";
    } else {
        return "Failed";
    }
}
/**--------------------------------------------------------------------------------------- */
//Ass1 - Part2

$highestGrade = $students[0]["grade"];
$lowestGrade  = $students[0]["grade"];
$total = 0;
$passingCount = 0;

for ($i = 0; $i < count($students); $i++) {

    $grade = $students[$i]["grade"];

    // total for average
    $total += $grade;

    // highest
    if ($grade > $highestGrade) {
        $highestGrade = $grade;
    }

    // lowest
    if ($grade < $lowestGrade) {
        $lowestGrade = $grade;
    }

    // passing students
    if ($grade >= 60) {
        $passingCount++;
    }
}

$averageGrade = $total / count($students);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Students Grades</title>

    <style>
        body {
            font-family: Arial;
            padding: 20px;
            background: #f5f5f5;
        }

        h1 {
            text-align: center;
        }

        table {
            width: 100%;
            background: white;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: center;
        }

        th {
            background: #333;
            color: white;
        }

        .box {
            margin-top: 20px;
            padding: 10px;
            background: white;
        }
    </style>
</head>

<body>

<h1>Students Grades Table</h1>

<table>
    <tr>
        <th>#</th>
        <th>Name</th>
        <th>Age</th>
        <th>Grade</th>
        <th>Status</th>
    </tr>

    <?php for ($i = 0; $i < count($students); $i++): ?>

        <?php
            $student = $students[$i];
            $status = calculateStatus($student["grade"]);
        ?>

        <tr>
            <td><?= $i + 1 ?></td>
            <td><?= $student["name"] ?></td>
            <td><?= $student["age"] ?></td>
            <td><?= $student["grade"] ?></td>
            <td><?= $status ?></td>
        </tr>

    <?php endfor; ?>

</table>

<div class="box">
    <p><b>Highest Grade:</b> <?= $highestGrade ?></p>
    <p><b>Lowest Grade:</b> <?= $lowestGrade ?></p>
    <p><b>Average Grade:</b> <?= $averageGrade ?></p>
    <p><b>Passing Students:</b> <?= $passingCount ?> / <?= count($students) ?></p>
</div>

</body>
</html>