<?php

// مصفوفة الطلاب
$students = [
    ["name" => "أحمد محمد", "grade" => 95, "age" => 20],
    ["name" => "سارة علي", "grade" => 83, "age" => 22],
    ["name" => "يوسف خالد", "grade" => 74, "age" => 21],
    ["name" => "منى حسن", "grade" => 62, "age" => 23],
    ["name" => "عمر سعيد", "grade" => 45, "age" => 20],
    ["name" => "ريم ناصر", "grade" => 88, "age" => 22],
];

// دالة لتحديد الحالة
function getStatus($grade) {
    if ($grade >= 90) return "ممتاز";
    if ($grade >= 80) return "جيد جداً";
    if ($grade >= 70) return "جيد";
    if ($grade >= 60) return "مقبول";
    return "راسب";
}

// حساب الإحصائيات
$grades = array_column($students, "grade");
$maxGrade = max($grades);
$minGrade = min($grades);
$avgGrade = array_sum($grades) / count($grades);
$passCount = 0;
foreach ($grades as $g) {
    if ($g >= 60) $passCount++;
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>نظام إدارة الطلاب</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background: #f0f0f0;
        }
        h1 {
            background: #333;
            color: white;
            padding: 15px;
            text-align: center;
        }
        table {
            width: 100%;
            background: white;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: center;
        }
        th {
            background: #555;
            color: white;
        }
        .stats {
            margin-top: 20px;
            background: white;
            padding: 15px;
            border: 1px solid #ccc;
        }
        .stats div {
            margin: 10px 0;
            padding: 8px;
            background: #f9f9f9;
        }
        .pass { color: green; font-weight: bold; }
        .fail { color: red; font-weight: bold; }
    </style>
</head>
<body>

<h1>نظام إدارة الطلاب</h1>

<!-- جدول الطلاب -->
<table>
    <tr>
        <th>#</th>
        <th>اسم الطالب</th>
        <th>العمر</th>
        <th>الدرجة</th>
        <th>الحالة</th>
    </tr>
    <?php foreach ($students as $i => $s): ?>
    <tr>
        <td><?php echo $i + 1; ?></td>
        <td><?php echo $s["name"]; ?></td>
        <td><?php echo $s["age"]; ?></td>
        <td><?php echo $s["grade"]; ?></td>
        <td class="<?php echo getStatus($s["grade"]) == "راسب" ? "fail" : "pass"; ?>">
            <?php echo getStatus($s["grade"]); ?>
        </td>
    </tr>
    <?php endforeach; ?>
</table>

<!-- الإحصائيات -->
<div class="stats">
    <h3>الإحصائيات</h3>
    <div>أعلى درجة: <?php echo $maxGrade; ?></div>
    <div>أقل درجة: <?php echo $minGrade; ?></div>
    <div>متوسط الدرجات: <?php echo round($avgGrade, 1); ?></div>
    <div>عدد الناجحين: <?php echo $passCount; ?></div>
    <div>عدد الراسبين: <?php echo count($students) - $passCount; ?></div>
</div>

</body>
</html>