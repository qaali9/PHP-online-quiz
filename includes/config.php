<?php


define("APP_NAME", "PHP Online Quiz");
define("QUIZ_QUESTIONS", 10);     
define("QUIZ_TIME", 300);         
define("PASS_MARK", 50);          
define("DATA_DIR", dirname(__DIR__) . "/data");
define("SCORES_FILE", DATA_DIR . "/scores.txt");

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
