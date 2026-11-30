<<<<<<< HEAD
# PHP Online Quiz System

Pure PHP project (no JavaScript, no database) built from Chapters 1-4.

## How to run (XAMPP)
1. Copy the `online-quiz` folder into `C:/xampp/htdocs/`.
2. Start **Apache** in the XAMPP Control Panel (MySQL is not needed).
3. Open `http://localhost/online-quiz/` (use `localhost:8080/online-quiz/` if you changed the port).
4. The `data/` folder must be writable - `scores.txt` is created there automatically.

## Features
- Multiple choice questions (14 in the bank, 10 picked randomly each time)
- Server-side timer (5 minutes, stored in the session; auto-finish when time is up)
- Score calculation, percentage, grade, pass/fail, time used
- Answer review (correct / wrong / skipped)
- Leaderboard saved in `data/scores.txt`
- Form validation (name) and answer validation

## Files
| File | Purpose |
|---|---|
| `index.php` | Name form + rules + validation |
| `quiz.php` | One question per page, timer, answer handling |
| `result.php` | Score calculation and review |
| `leaderboard.php` | Top 10 scores |
| `restart.php` | Clears the session and starts over |
| `includes/config.php` | Constants (`define`) and `session_start()` |
| `includes/questions.php` | Question bank (multi-dimensional array) |
| `includes/functions.php` | All reusable functions |
| `includes/header.php`, `footer.php` | Shared layout (`require_once`) |
| `assets/style.css` | Styling |

## Chapter mapping
- **Ch.1** XAMPP, `htdocs`, Apache, mixing HTML with PHP
- **Ch.2** `define()` constants, variables, operators, `if/elseif/else`, ternary `?:`, `foreach`/`for` loops
- **Ch.3** functions (parameters, `return`, default values), indexed/associative/multi-dimensional arrays, `shuffle`, `count`, `array_slice`, `array_keys`, `explode`, `include`/`require_once`
- **Ch.4** `<form>`, POST, radio buttons, text input, `$_POST`, validation, redisplaying the form with errors

## Add a question
Copy a block in `includes/questions.php`, give it a new number, and set `"answer"` to the index (0-3) of the correct option.
=======
# PHP-online-quiz
its only for fun
>>>>>>> ef8c917eff7f29a2ecec036fd2f885426defe6e9
