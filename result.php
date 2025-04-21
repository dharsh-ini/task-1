<?php
session_start();
$answers = $_SESSION['quiz_answers'] ?? [];
$score = $_SESSION['score'] ?? 0;
$total = $_SESSION['total'] ?? 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Quiz Results</title>
    <link rel="stylesheet" href="styles/quiz.css">
</head>
<body>
    <header><h1>Quiz Results</h1></header>
    <main class="container">
        <h2>Your Score: <?= $score ?> / <?= $total ?></h2>
        <?php foreach ($answers as $index => $a): ?>
            <div class="question">
                <h3><?= ($index + 1) . '. ' . $a['question'] ?></h3>
                <p>Your Answer: <?= $a['selected'] ?? 'Not Answered' ?></p>
                <p>Correct Answer: <?= $a['correct'] ?></p>
            </div>
        <?php endforeach; ?>
    </main>
</body>
</html>
