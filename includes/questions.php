<?php

return [
    1 => [
        "question" => "Which opening tag starts a block of PHP code?",
        "options"  => ["<php>", "<?php", "<script php>", "<% %>"],
        "answer"   => 1,
    ],
    2 => [
        "question" => "What is the default port of the XAMPP Apache server?",
        "options"  => ["21", "80", "3306", "8080"],
        "answer"   => 1,
    ],
    3 => [
        "question" => "Where must your PHP files be placed so XAMPP can run them?",
        "options"  => ["C:/xampp/tmp", "C:/xampp/php", "C:/xampp/htdocs", "C:/Windows/www"],
        "answer"   => 2,
    ],
    4 => [
        "question" => "Which symbol must start every PHP variable name?",
        "options"  => ["@", "$", "#", "&"],
        "answer"   => 1,
    ],
    5 => [
        "question" => "Which of these is a valid PHP variable name?",
        "options"  => ['$2name', '$user-name', '$user_name', '$user name'],
        "answer"   => 2,
    ],
    6 => [
        "question" => "Which function is used to define a constant?",
        "options"  => ["const_set()", "define()", "constant_make()", "set()"],
        "answer"   => 1,
    ],
    7 => [
        "question" => "Which output construct can take several comma-separated parameters?",
        "options"  => ["print", "echo", "both of them", "neither of them"],
        "answer"   => 1,
    ],
    8 => [
        "question" => "Which loop always runs at least once, even if the condition is false?",
        "options"  => ["for", "while", "do...while", "foreach"],
        "answer"   => 2,
    ],
    9 => [
        "question" => "Which operator connects a key to its value in an associative array?",
        "options"  => ["=>", "->", "::", "=="],
        "answer"   => 0,
    ],
    10 => [
        "question" => "Which function returns the number of elements in an array?",
        "options"  => ["size()", "count()", "length()", "total()"],
        "answer"   => 1,
    ],
    11 => [
        "question" => "What happens when a file used with require is NOT found?",
        "options"  => [
            "A warning is shown and the script continues",
            "Nothing happens",
            "A fatal error stops the script",
            "PHP creates an empty file",
        ],
        "answer"   => 2,
    ],
    12 => [
        "question" => "Which superglobal collects data from a form that uses method=\"post\"?",
        "options"  => ['$_GET', '$_FILES', '$_POST', '$_SERVER'],
        "answer"   => 2,
    ],
    13 => [
        "question" => "Which form attribute is required for uploading files?",
        "options"  => [
            'enctype="multipart/form-data"',
            'method="get"',
            'type="upload"',
            'action="file"',
        ],
        "answer"   => 0,
    ],
    14 => [
        "question" => "Which function moves an uploaded file from the temporary folder to its final folder?",
        "options"  => ["copy_file()", "save_uploaded_file()", "move_uploaded_file()", "upload_move()"],
        "answer"   => 2,
    ],
];
