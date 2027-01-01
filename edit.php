<?php
require __DIR__ . '/functions.php';

$student_id    = (string) ($_GET['id'] ?? '');
$all_students  = load_students();
$student_index = find_student_index($all_students, $student_id);
$errors        = [];

if ($student_index === null) {
    http_response_code(404);
    page_header('Student not found');
    echo '<a href="./">Home</a>' . "\n";
    echo "<p style='color: red'> Such student does not exist! </p>";
    page_footer();
    exit;
}

$values = $all_students[$student_index];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    [$new_values, $errors] = validate_student($_POST);
    $values = array_merge($values, $new_values);

    if (!$errors) {
        $all_students[$student_index] = array_merge($all_students[$student_index], $new_values);

        if (save_students($all_students)) {
            header('Location: ./edit.php?id=' . urlencode($student_id) . '&updated=1');
            exit;
        }

        $errors[] = 'Error editing student!';
    }
}

page_header('Edit Student');
?>
<a href="./">Home</a>

<?php if (isset($_GET['updated']) && $_SERVER['REQUEST_METHOD'] !== 'POST') : ?>
    <p style='color: green'> Student updated successfully! </p>
<?php endif ?>
<?php foreach ($errors as $error) : ?>
    <p style='color: red'> <?= e($error) ?> </p>
<?php endforeach ?>

<form action="./edit.php?id=<?= urlencode($student_id) ?>" method="post">
    <input type="text" name="first_name" placeholder="First Name" value="<?= e($values['first_name'] ?? '') ?>">
    <input type="text" name="last_name" placeholder="Last Name" value="<?= e($values['last_name'] ?? '') ?>">
    <input type="text" name="age" inputmode="numeric" placeholder="Age" value="<?= e($values['age'] ?? '') ?>">
    <select name="major">
        <?php major_options((string) ($values['major'] ?? '')) ?>
    </select>
    <button type="submit">Edit</button>
</form>
<?php page_footer(); ?>
