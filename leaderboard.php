<?php
require_once __DIR__ . "/includes/functions.php";

$rows      = getTopScores(10);
$pageTitle = "Leaderboard";
require_once __DIR__ . "/includes/header.php";
?>

<section class="card">
    <h1>Leaderboard</h1>

    <?php if (empty($rows)): ?>
        <p class="muted">No scores yet. Be the first to take the quiz!</p>
    <?php else: ?>
        <table>
            <thead>
                <tr><th>#</th><th>Name</th><th>Score</th><th>Time</th><th>Date</th></tr>
            </thead>
            <tbody>
            <?php foreach ($rows as $i => $r): ?>
                <tr>
                    <td><?php echo $i + 1; ?></td>
                    <td><?php echo e($r["name"]); ?></td>
                    <td><?php echo $r["score"]; ?> / <?php echo $r["total"]; ?></td>
                    <td><?php echo formatTime($r["seconds"]); ?></td>
                    <td><?php echo e($r["date"]); ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

    <div class="actions">
        <a class="btn" href="index.php">Take the Quiz</a>
    </div>
</section>

<?php require_once __DIR__ . "/includes/footer.php"; ?>
