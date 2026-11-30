<?php

require_once __DIR__ . "/includes/functions.php";

if (!quizStarted()) {
    redirect("index.php");
}

$questions = loadQuestions();
$order     = $_SESSION["order"];

if (!isset($_SESSION["end"])) {
    $allDone = $_SESSION["current"] >= count($order);
    if (!$allDone && remainingTime() > 0) {
        redirect("quiz.php");          
    }
    $_SESSION["end"] = min(time(), $_SESSION["start"] + QUIZ_TIME);
}

$timedOut = $_SESSION["current"] < count($order);
$seconds  = $_SESSION["end"] - $_SESSION["start"];
$score    = calculateScore($questions, $order, $_SESSION["answers"]);
$grade    = getGrade($score["percent"]);
$passed   = $score["percent"] >= PASS_MARK;

if (empty($_SESSION["saved"])) {
    saveScore($_SESSION["name"], $score["correct"], $score["total"], $seconds);
    $_SESSION["saved"] = true;
}

$pageTitle = "Result";
require_once __DIR__ . "/includes/header.php";
?>

<section class="card center">
    <h1>Quiz Result</h1>
    <p class="muted"><?php echo e($_SESSION["name"]); ?></p>

    <?php if ($timedOut): ?>
        <div class="alert">Time is up! Unanswered questions were counted as skipped.</div>
    <?php endif; ?>

    <div class="big-score <?php echo $passed ? "pass" : "fail"; ?>">
        <?php echo $score["correct"]; ?> / <?php echo $score["total"]; ?>
    </div>
    <p class="grade <?php echo $passed ? "pass" : "fail"; ?>">
        <?php echo $score["percent"]; ?>% &middot; <?php echo e($grade); ?>
        <?php echo $passed ? "&#10003;" : "&#10007;"; ?>
    </p>

    <div class="stats">
        <div><strong><?php echo $score["correct"]; ?></strong><span>Correct</span></div>
        <div><strong><?php echo $score["wrong"]; ?></strong><span>Wrong</span></div>
        <div><strong><?php echo $score["skipped"]; ?></strong><span>Skipped</span></div>
        <div><strong><?php echo formatTime($seconds); ?></strong><span>Time used</span></div>
    </div>

    <div class="actions center">
        <a class="btn" href="restart.php">Try Again</a>
        <a class="btn btn-ghost" href="leaderboard.php">Leaderboard</a>
    </div>
</section>

<section class="card">
    <h2>Review your answers</h2>

    <?php foreach ($order as $n => $id): ?>
        <?php
        $q      = $questions[$id];
        $given  = isset($_SESSION["answers"][$id]) ? $_SESSION["answers"][$id] : null;
        $right  = $q["answer"];
        $status = ($given === null) ? "skipped" : (($given === $right) ? "correct" : "wrong");
        ?>
        <div class="review <?php echo $status; ?>">
            <div class="review-q"><?php echo $n + 1; ?>. <?php echo e($q["question"]); ?></div>
            <div>
                Your answer:
                <strong><?php echo ($given === null) ? "Skipped" : e($q["options"][$given]); ?></strong>
            </div>
            <?php if ($status !== "correct"): ?>
                <div>Correct answer: <strong><?php echo e($q["options"][$right]); ?></strong></div>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>
</section>

<?php require_once __DIR__ . "/includes/footer.php"; ?>
