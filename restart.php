<?php
/* restart.php - tir session-ka oo dib u bilow. */
require_once __DIR__ . "/includes/functions.php";

$_SESSION = [];
session_destroy();
redirect("index.php");
