<?php

const STUDENTS_FILE = __DIR__ . '/student.json';

const MAJORS = [
    'IT' => 'Information Technology',
    'SE' => 'Software Engineering',
    'AI' => 'Artificial Intelligence',
];

/**
 * Escape a value for safe HTML output.
 */
function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

/**
 * Load all students as a list; broken or missing data gives an empty list.
 */
function load_students(): array
{
    if (!is_file(STUDENTS_FILE)) {
        return [];
    }

    $data = json_decode((string) file_get_contents(STUDENTS_FILE), true);

    if (!is_array($data)) {
        return [];
    }

    // Keep only well-formed records and re-index them as a list.
    return array_values(array_filter($data, function ($student) {
        return is_array($student) && isset($student['id']);
    }));
}

/**
 * Save the student list; returns false when the file cannot be written.
 */
function save_students(array $students): bool
{
    $json = json_encode(array_values($students), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

    return $json !== false && file_put_contents(STUDENTS_FILE, $json, LOCK_EX) !== false;
}

/**
 * Find the index of a student by ID, or null when there is none.
 */
function find_student_index(array $students, $id): ?int
{
    foreach ($students as $i => $student) {
        if ((string) $student['id'] === (string) $id) {
            return $i;
        }
    }

    return null;
}

/**
 * Read and validate the student form.
 *
 * @return array{0: array, 1: array} [clean values, error messages]
 */
function validate_student(array $input): array
{
    $values = [
        'first_name' => trim((string) ($input['first_name'] ?? '')),
        'last_name'  => trim((string) ($input['last_name'] ?? '')),
        'age'        => trim((string) ($input['age'] ?? '')),
        'major'      => (string) ($input['major'] ?? ''),
    ];

    $errors = [];

    if ($values['first_name'] === '') {
        $errors[] = 'Please enter a first name!';
    } elseif (mb_strlen($values['first_name']) > 50) {
        $errors[] = 'The first name must be at most 50 characters!';
    }

    if ($values['last_name'] === '') {
        $errors[] = 'Please enter a last name!';
    } elseif (mb_strlen($values['last_name']) > 50) {
        $errors[] = 'The last name must be at most 50 characters!';
    }

    if ($values['age'] === '') {
        $errors[] = 'Please enter an age!';
    } elseif (filter_var($values['age'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 120]]) === false) {
        $errors[] = 'The age must be a whole number from 1 to 120!';
    }

    if ($values['major'] === '') {
        $errors[] = 'Please select a major!';
    } elseif (!array_key_exists($values['major'], MAJORS)) {
        $errors[] = 'Please select a valid major!';
    }

    return [$values, $errors];
}

/**
 * Print the opening of an HTML page.
 */
function page_header(string $title): void
{
    echo '<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>' . e($title) . ' | PHP CRUD System</title>
</head>
<body>
';
}

/**
 * Print the closing of an HTML page.
 */
function page_footer(): void
{
    echo "\n</body>\n</html>\n";
}

/**
 * Print the <option> list of majors with one selected.
 */
function major_options(string $selected): void
{
    echo '<option value="" disabled' . ($selected === '' ? ' selected' : '') . '>--Select--</option>';

    foreach (MAJORS as $code => $name) {
        echo '<option value="' . e($code) . '"' . ($selected === $code ? ' selected' : '') . '>' . e($name) . '</option>';
    }
}
