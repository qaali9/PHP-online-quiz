<?php

require_once __DIR__ . "/config.php";

function loadQuestions()
{
    return require __DIR__ . "/questions.php";
}

function e($text)
{
    return htmlspecialchars((string)$text, ENT_QUOTES, "UTF-8");
}

function redirect($page)
{
    header("Location: " . $page);
    exit;
}

function startQuiz($name)
{
    $ids = array_keys(loadQuestions());
    shuffle($ids);

    $_SESSION = [];                                   
    $_SESSION["name"]    = $name;
    $_SESSION["order"]   = array_slice($ids, 0, QUIZ_QUESTIONS);
    $_SESSION["answers"] = [];                       
    $_SESSION["current"] = 0;                         
    $_SESSION["start"]   = time();                   
}

function quizStarted()
{
    return isset($_SESSION["order"], $_SESSION["start"]);
}

function remainingTime()
{
    $left = QUIZ_TIME - (time() - $_SESSION["start"]);
    return max(0, $left);
}

function formatTime($seconds)
{
    return sprintf("%02d:%02d", intdiv($seconds, 60), $seconds % 60);
}

function calculateScore($questions, $order, $answers)
{
    $correct = 0;
    $wrong   = 0;
    $skipped = 0;

    foreach ($order as $id) {
        if (!isset($answers[$id])) {
            $skipped++;
        } elseif ($answers[$id] === $questions[$id]["answer"]) {
            $correct++;
        } else {
            $wrong++;
        }
    }

    $total   = count($order);
    $percent = $total > 0 ? round(($correct / $total) * 100) : 0;

    return [
        "correct" => $correct,
        "wrong"   => $wrong,
        "skipped" => $skipped,
        "total"   => $total,
        "percent" => $percent,
    ];
}

function getGrade($percent)
{
    if ($percent >= 90) {
        return "Excellent";
    } elseif ($percent >= 80) {
        return "Very good";
    } elseif ($percent >= PASS_MARK) {
        return "Pass";
    } else {
        return "Not pass";
    }
}

function saveScore($name, $score, $total, $seconds)
{
    if (!is_dir(DATA_DIR)) {
        mkdir(DATA_DIR, 0775, true);
    }

    $cleanName = str_replace(["|", "\r", "\n"], " ", $name);
    $line = implode("|", [$cleanName, $score, $total, $seconds, date("Y-m-d H:i")]);

    return file_put_contents(SCORES_FILE, $line . PHP_EOL, FILE_APPEND | LOCK_EX) !== false;
}

function getTopScores($limit = 10)
{
    if (!file_exists(SCORES_FILE)) {
        return [];
    }

    $lines = file(SCORES_FILE, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    $rows  = [];

    foreach ($lines as $line) {
        $parts = explode("|", $line);
        if (count($parts) !== 5) {
            continue;
        }
        $rows[] = [
            "name"    => $parts[0],
            "score"   => (int)$parts[1],
            "total"   => (int)$parts[2],
            "seconds" => (int)$parts[3],
            "date"    => $parts[4],
        ];
    }

    usort($rows, function ($a, $b) {
        return [$b["score"], $a["seconds"]] <=> [$a["score"], $b["seconds"]];
    });

    return array_slice($rows, 0, $limit);
}
