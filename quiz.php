<?php
session_start();

// Define questions
$quizQuestions = [
    "neet" => [
        ["What is the chemical symbol of water?", ["H2O", "CO2", "O2", "NaCl"], "H2O"],
        ["Which organ is responsible for pumping blood?", ["Heart", "Liver", "Brain", "Lungs"], "Heart"],
        ["What is the atomic number of Carbon?", ["6", "12", "8", "10"], "6"],
        ["What is the chemical symbol of Sodium?", ["Na", "K", "Cl", "Ca"], "Na"],
        ["Which gas is most abundant in the Earth's atmosphere?", ["Nitrogen", "Oxygen", "Carbon Dioxide", "Hydrogen"], "Nitrogen"],
        ["What is the pH level of pure water?", ["7", "8", "6", "5"], "7"],
        ["Which part of the brain controls breathing?", ["Medulla Oblongata", "Cerebrum", "Cerebellum", "Thalamus"], "Medulla Oblongata"],
        ["What is the most abundant element in the Earth's crust?", ["Oxygen", "Silicon", "Aluminum", "Iron"], "Oxygen"],
        ["Which vitamin is produced by exposure to sunlight?", ["Vitamin D", "Vitamin A", "Vitamin C", "Vitamin B12"], "Vitamin D"],
        ["What is the unit of electric current?", ["Ampere", "Volt", "Watt", "Ohm"], "Ampere"]
    ],
    "gate" => [
        ["What is the derivative of sin(x)?", ["cos(x)", "-sin(x)", "tan(x)", "sec(x)"], "cos(x)"],
        ["What is the value of pi?", ["3.14", "3.141", "3.14159", "22/7"], "3.14159"],
        ["What is the unit of force?", ["Newton", "Joule", "Pascal", "Watt"], "Newton"],
        ["What is the derivative of cos(x)?", ["-sin(x)", "cos(x)", "tan(x)", "sec(x)"], "-sin(x)"],
        ["What is the formula for the area of a circle?", ["πr^2", "2πr", "πd", "r^2π"], "πr^2"],
        ["What is the integral of 1/x?", ["ln(x)", "x^2", "e^x", "x"], "ln(x)"],
        ["What is the gravitational constant?", ["6.674 × 10^-11", "9.8", "3 × 10^8", "8.314"], "6.674 × 10^-11"],
        ["What is the unit of pressure?", ["Pascal", "Newton", "Joule", "Watt"], "Pascal"],
        ["What is the derivative of tan(x)?", ["sec^2(x)", "cos(x)", "sin(x)", "sec(x)"], "sec^2(x)"],
        ["What is the first law of thermodynamics?", ["Energy cannot be created or destroyed", "E = mc^2", "F = ma", "PV = constant"], "Energy cannot be created or destroyed"]
    ],
    "jee" => [
        ["What is the square root of 16?", ["4", "5", "6", "8"], "4"],
        ["What is the formula for the area of a circle?", ["πr^2", "2πr", "πd", "r^2π"], "πr^2"],
        ["Who discovered the law of gravity?", ["Newton", "Einstein", "Galileo", "Tesla"], "Newton"],
        ["What is the value of acceleration due to gravity on Earth?", ["9.8 m/s²", "10 m/s²", "9.81 m/s²", "8.9 m/s²"], "9.8 m/s²"],
        ["What is the derivative of x²?", ["2x", "x", "x²", "2x²"], "2x"],
        ["What is the formula for the volume of a cylinder?", ["πr²h", "2πr²h", "πr²", "πdh"], "πr²h"],
        ["Which element is a noble gas?", ["Neon", "Oxygen", "Nitrogen", "Carbon"], "Neon"],
        ["What is the molecular formula for methane?", ["CH₄", "C₂H₆", "C₃H₈", "CH₃OH"], "CH₄"],
        ["What is the SI unit of energy?", ["Joule", "Newton", "Watt", "Pascal"], "Joule"],
        ["What is the chemical formula for sulfuric acid?", ["H₂SO₄", "HCl", "HNO₃", "CH₃COOH"], "H₂SO₄"]
    ]
];

$examType = $_POST['exam_type'] ?? 'neet';

// Handle quiz submission
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['submit_quiz'])) {
    $answers = [];
    $score = 0;
    foreach ($quizQuestions[$examType] as $index => $q) {
        $selected = $_POST["question$index"] ?? null;
        $correct = $q[2];
        $answers[] = [
            "question" => $q[0],
            "selected" => $selected,
            "correct" => $correct
        ];
        if ($selected === $correct) $score++;
    }
    $_SESSION['quiz_answers'] = $answers;
    $_SESSION['score'] = $score;
    $_SESSION['total'] = count($quizQuestions[$examType]);
    header("Location: result.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Quiz - Competitive Exam App</title>
    <link rel="stylesheet" href="styles/quiz.css">
</head>
<body>
    <header>
        <h1>Quiz</h1>
        <nav>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="about.php">About Us</a></li>
                <li><a href="courses.php">Courses</a></li>
                <li><a href="quiz.php">Quiz</a></li>
                <li><a href="login.php">Login</a></li>
            </ul>
        </nav>
    </header>

    <section class="quiz-section">
        <div class="container">
            <h2>Take the Quiz</h2>
            <form method="POST" action="quiz.php">
                <label for="exam-type">Select Exam Type:</label><br>
                <select id="exam-type" name="exam_type" onchange="this.form.submit()">
                    <option value="neet" <?= $examType === 'neet' ? 'selected' : '' ?>>NEET</option>
                    <option value="gate" <?= $examType === 'gate' ? 'selected' : '' ?>>GATE</option>
                    <option value="jee" <?= $examType === 'jee' ? 'selected' : '' ?>>JEE</option>
                </select><br><br>

                <?php foreach ($quizQuestions[$examType] as $index => $q): ?>
                    <div class="question">
                        <h3><?= ($index + 1) . '. ' . $q[0] ?></h3>
                        <?php foreach ($q[1] as $i => $opt): ?>
                            <input type="radio" name="question<?= $index ?>" value="<?= $opt ?>" id="q<?= $index ?>opt<?= $i ?>">
                            <label for="q<?= $index ?>opt<?= $i ?>"><?= $opt ?></label><br>
                        <?php endforeach; ?>
                    </div>
                <?php endforeach; ?>

                <button type="submit" name="submit_quiz">Submit Quiz</button>
            </form>
        </div>
    </section>

    <footer>
        <p>&copy; 2025 Competitive Exam App. All rights reserved.</p>
    </footer>
</body>
</html>
