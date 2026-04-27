<?php

function calculateStatus($grade) {
    if ($grade >= 90) return "ممتاز";
    elseif ($grade >= 80) return "جيد جداً";
    elseif ($grade >= 70) return "جيد";
    elseif ($grade >= 60) return "مقبول";
    else return "راسب";
}

$students = [
    ["name" => "Ahmad", "grade" => 95, "age" => 20],
    ["name" => "Lina", "grade" => 85, "age" => 21],
    ["name" => "Omar", "grade" => 72, "age" => 19],
    ["name" => "Sara", "grade" => 60, "age" => 22],
    ["name" => "Ali", "grade" => 50, "age" => 20]
];

$total = 0;
$max = $students[0]['grade'];
$min = $students[0]['grade'];
$passed = 0;

?>

<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<title>بيانات الطلاب</title>

<style>
body {
    font-family: Arial;
    text-align: center;
    transition: 0.3s;
}

.light {
    background: #f5f7fa;
    color: #222;
}

.dark {
    background: #121212;
    color: #eee;
}

table {
    border-collapse: collapse;
    width: 70%;
    margin: 20px auto;
    border-radius: 10px;
    overflow: hidden;
}

th, td {
    padding: 12px;
}

th {
    background: #4a90e2;
    color: white;
}

tr:nth-child(even) {
    background: rgba(0,0,0,0.05);
}

.dark tr:nth-child(even) {
    background: rgba(255,255,255,0.05);
}

.status {
    font-weight: bold;
    padding: 5px 10px;
    border-radius: 20px;
}

.excellent { background: #2ecc71; color: white; }
.verygood { background: #3498db; color: white; }
.good { background: #f1c40f; color: black; }
.pass { background: #e67e22; color: white; }
.fail { background: #e74c3c; color: white; }

button {
    padding: 10px 15px;
    border: none;
    border-radius: 8px;
    background: #4a90e2;
    color: white;
    cursor: pointer;
    margin-top: 20px;
}
</style>

</head>

<body class="light">

<h2>بيانات الطلاب</h2>

<button onclick="toggleMode()"> THE MOOD</button>
<table style="width: 85%; margin: 30px auto; min-height: 400px; box-shadow: 0 8px 25px rgba(0,0,0,0.3); border-radius:15px;">
<tr>
<th>الاسم</th>
<th>العمر</th>
<th>الدرجة</th>
<th>الحالة</th>
</tr>

<?php foreach ($students as $student): 
    $status = calculateStatus($student['grade']);
    $total += $student['grade'];

    if ($student['grade'] > $max) $max = $student['grade'];
    if ($student['grade'] < $min) $min = $student['grade'];

    if ($student['grade'] >= 60) $passed++;

    $class = "";
    if ($status == "ممتاز") $class = "excellent";
    elseif ($status == "جيد جداً") $class = "verygood";
    elseif ($status == "جيد") $class = "good";
    elseif ($status == "مقبول") $class = "pass";
    else $class = "fail";
?>

<tr>
<td><?php echo $student['name']; ?></td>
<td><?php echo $student['age']; ?></td>
<td><?php echo $student['grade']; ?></td>
<td><span class="status <?php echo $class; ?>"><?php echo $status; ?></span></td>
</tr>

<?php endforeach; ?>

</table>

<?php $average = $total / count($students); ?>

<h3>الإحصائيات</h3>
<p>أعلى درجة: <?php echo $max; ?></p>
<p>أقل درجة: <?php echo $min; ?></p>
<p>المعدل: <?php echo round($average,2); ?></p>
<p>عدد الناجحين: <?php echo $passed; ?></p>

<script>
function toggleMode() {
    let body = document.body;
    if (body.classList.contains("light")) {
        body.classList.remove("light");
        body.classList.add("dark");
    } else {
        body.classList.remove("dark");
        body.classList.add("light");
    }
}
</script>

</body>
</html>
