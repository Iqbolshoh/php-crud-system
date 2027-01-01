<?php
require __DIR__ . '/functions.php';

// Deleting only works through the form's POST request.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ./');
    exit;
}

$all_students  = load_students();
$student_index = find_student_index($all_students, $_POST['id'] ?? '');

if ($student_index !== null) {
    unset($all_students[$student_index]);

    if (!save_students($all_students)) {
        http_response_code(500);
        echo "<p style='color: red'> Error deleting student! </p>";
        exit;
    }
}

header('Location: ./');
exit;
