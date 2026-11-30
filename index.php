<?php

require_once __DIR__ . "/includes/functions.php";

$errors = [];
$name   = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim(isset($_POST["name"]) && is_string($_POST["name"]) ? $_POST["name"] : "");

  
    if ($name === "") {
        $errors[] = "Please enter your name.";
    } elseif (mb_strlen($name) < 3) {
        $errors[] = "Your name must be at least 3 characters.";
    } elseif (mb_strlen($name) > 30) {
        $errors[] = "Your name must be 30 characters or fewer.";
    } elseif (!preg_match("/^[\p{L} .'-]+$/u", $name)) {
        $errors[] = "Your name may only contain letters, spaces, dots, apostrophes and hyphens.";
    }

    if (empty($errors)) {
        startQuiz($name);
        redirect("quiz.php");
    }
}

$pageTitle = "Start";
require_once __DIR__ . "/includes/header.php";
?>

<section class="card">
    <h1>Welcome to the PHP Quiz</h1>
    <p class="muted">Test what you learned in Chapters 1&ndash;4 of Web Application Development with PHP &amp; MySQL.</p>

    <ul class="rules">
        <li><strong><?php echo QUIZ_QUESTIONS; ?></strong> multiple choice questions, picked randomly</li>
        <li>Time limit: <strong><?php echo formatTime(QUIZ_TIME); ?></strong> minutes for the whole quiz</li>
        <li>Pass mark: <strong><?php echo PASS_MARK; ?>%</strong></li>
        <li>You can skip a question, but you cannot go back</li>
    </ul>

    <?php if (!empty($errors)): ?>
        <div class="alert">
            <?php foreach ($errors as $err): ?>
                <div><?php echo e($err); ?></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form method="post" action="index.php">
        <label for="name">Enter your full name</label>
        <input type="text" id="name" name="name" value="<?php echo e($name); ?>" placeholder="e.g. Qali Abdullahi Hassan" maxlength="30">
        <button type="submit" class="btn" name="submit">Start Quiz</button>
    </form>
</section>

<?php require_once __DIR__ . "/includes/footer.php"; ?>
