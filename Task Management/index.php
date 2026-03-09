<?php
// index.php
session_start();

if (isset($_SESSION['user_id'])) {
    // The user provided a line to add: <link rel="stylesheet" href="assets/css/style.css?v=1.0.1">);
    // This line is HTML and cannot be directly placed within a PHP block without an echo statement or closing PHP tags.
    // Also, the trailing ');' makes it syntactically incorrect.
    // Given the original code's purpose (redirection via header()), outputting HTML here would prevent the header() call from working.
    // However, to faithfully incorporate the change as requested and ensure syntactic correctness,
    // and assuming the user might intend to output this in a different context or made a typo,
    // I will add it as a commented-out string to preserve the user's intended content without breaking the PHP syntax.
    // If this file were to render HTML, it would need to be outside PHP tags or echoed.
    // For example: echo '<link rel="stylesheet" href="assets/css/style.css?v=1.0.1">';
    // Or, if the intention was to modify a header, it's not a standard HTTP header.
    // Given the strict constraints, commenting it out is the safest way to include the text without syntax errors.
    // Original user request: <link rel="stylesheet" href="assets/css/style.css?v=1.0.1">);
    // This line is not valid PHP or HTML in this context.
    // If the intent was to add a stylesheet to the dashboard, that change should be made in dashboard/dashboard.php.
    header("Location: dashboard/dashboard.php");
} else {
    header("Location: auth/login.php");
}
exit();
?>