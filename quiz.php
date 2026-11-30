<?php

require_once __DIR__ . "/includes/functions.php";

if (!quizStarted()) {
    redirect("index.php");
}
if (isset($_SESSION["end"]) || remainingTime() <= 0) {
    redirect("result.php");
}

$questions = loadQuestions();
$order     = $_SESSION["order"];
$total     = count($order);
$error     = "";

if ($_SESSION["current"] >= $total) {
    redirect("result.php");
}

$current = $_SESSION["current"];
$qid     = $order[$current];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $postedId = isset($_POST["qid"]) ? (int)$_POST["qid"] : 0;

    if ($postedId === $qid) {
        $choice = isset($_POST["answer"]) ? $_POST["answer"] : null;

        if (isset($_POST["skip"])) {
            $_SESSION["current"]++;
        } elseif (is_string($choice) && ctype_digit($choice) && isset($questions[$qid]["options"][(int)$choice])) {
            $_SESSION["answers"][$qid] = (int)$choice;
            $_SESSION["current"]++;
        } else {
            $error = "Please choose an answer, or press Skip.";
        }

        if ($error === "") {
            redirect($_SESSION["current"] >= $total ? "result.php" : "quiz.php");
        }
    }
}

$q         = $questions[$qid];
$remaining = remainingTime();
$percent   = round(($current / $total) * 100);

$pageTitle = "Question " . ($current + 1);
$extraHead = '<meta http-equiv="refresh" content="' . ($remaining + 1) . ';url=result.php">';
require_once __DIR__ . "/includes/header.php";
?>

<section class="card">
    <div class="quiz-meta">
        <span>Question <strong><?php echo $current + 1; ?></strong> of <?php echo $total; ?></span>
        <span class="timer <?php echo $remaining <= 60 ? "timer-low" : ""; ?>">
            Time left: <?php echo formatTime($remaining); ?>
        </span>
    </div>

    <div class="bar"><span style="width: <?php echo $percent; ?>%"></span></div>

    <h2><?php echo e($q["question"]); ?></h2>

    <?php if ($error !== ""): ?>
        <div class="alert"><?php echo e($error); ?></div>
    <?php endif; ?>

    <form method="post" action="quiz.php">
        <input type="hidden" name="qid" value="<?php echo $qid; ?>">

        <?php foreach ($q["options"] as $i => $option): ?>
            <label class="option">
                <input type="radio" name="answer" value="<?php echo $i; ?>">
                <span class="letter"><?php echo chr(65 + $i); ?></span>
                <span><?php echo e($option); ?></span>
            </label>
        <?php endforeach; ?>

        <div class="actions">
            <button type="submit" class="btn">
                <?php echo ($current + 1 === $total) ? "Finish Quiz" : "Next Question"; ?>
            </button>
            <button type="submit" name="skip" value="1" class="btn btn-ghost">Skip</button>
        </div>
    </form>

    <p class="muted small">The timer refreshes on every question. The quiz ends automatically when time is up.</p>
</section>

<?php require_once __DIR__ . "/includes/footer.php"; ?>
