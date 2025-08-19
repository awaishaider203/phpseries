<!DOCTYPE html>
<html>
<head>
    <title>Students List</title>
</head>
<body>
    <h1>Students</h1>
    <ul>
        <?php foreach ($students as $student): ?>
            <li>
                <?= htmlspecialchars($student['name']); ?> (<?= (int)$student['age']; ?> years old)
            </li>
        <?php endforeach; ?>
    </ul>
</body>
</html>
