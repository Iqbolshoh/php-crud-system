<?php
require __DIR__ . '/functions.php';

$values = ['first_name' => '', 'last_name' => '', 'age' => '', 'major' => ''];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    [$values, $errors] = validate_student($_POST);

    if (!$errors) {
        $all_students   = load_students();
        $all_students[] = ['id' => uniqid()] + $values;

        if (save_students($all_students)) {
            header('Location: ./add.php?success=1');
            exit;
        }

        $errors[] = 'Error saving student!';
    }
}

page_header('Add Student');
?>
<a href="./">Home</a>

<?php if (isset($_GET['success']) && $_GET['success'] == 1 && $_SERVER['REQUEST_METHOD'] !== 'POST') : ?>
    <p style='color: green'> Student saved successfully! </p>
    <a href="./add.php">
        <button>Add new student</button>
    </a>
<?php else : ?>
    <?php foreach ($errors as $error) : ?>
        <p style='color: red'> <?= e($error) ?> </p>
    <?php endforeach ?>
    <form action="./add.php" method="post">
        <input type="text" name="first_name" placeholder="First Name" value="<?= e($values['first_name']) ?>">
        <input type="text" name="last_name" placeholder="Last Name" value="<?= e($values['last_name']) ?>">
        <input type="text" name="age" inputmode="numeric" placeholder="Age" value="<?= e($values['age']) ?>">
        <select name="major">
            <?php major_options($values['major']) ?>
        </select>
        <button type="submit">Add</button>
    </form>
<?php endif ?>
<?php page_footer(); ?>
