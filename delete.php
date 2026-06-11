<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $student_id = $_POST['id'] ?? null;

    // Load existing students
    if (file_exists('student.json')) {
        $all_students = json_decode(file_get_contents('student.json'), true) ?? [];
    } else {
        $all_students = [];
    }

    $current_student = null;

    // Find and remove the student
    foreach ($all_students as $i => $student) {
        if ($student_id == $student['id']) {
            unset($all_students[$i]);
            break;
        }
    }

    // Re-index the array
    $all_students = array_values($all_students);

    // Save changes to JSON
    if (file_put_contents('student.json', json_encode($all_students))) {
        header("Location: ./");
        exit;
    } else {
        echo "<p style='color: red'> Error deleting student! </p>";
        exit;
    }
}
