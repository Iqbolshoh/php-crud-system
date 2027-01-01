<?php
require __DIR__ . '/functions.php';

$all_students = load_students();

page_header('Students');
?>
<a href="./add.php">Add Student</a>

<style>
    table {
        width: 80%;
    }

    table,
    th,
    td {
        border: 1px solid black;
        border-collapse: collapse;
    }
</style>

<?php if (!$all_students) : ?>
    <p>No students yet. <a href="./add.php">Add the first one</a>.</p>
<?php else : ?>
<table>
    <tr>
        <th>#</th>
        <th>First Name</th>
        <th>Last Name</th>
        <th>Age</th>
        <th>Major</th>
        <th>Actions</th>
    </tr>

    <?php foreach ($all_students as $i => $student) : ?>
        <tr>
            <td><?= $i + 1 ?></td>
            <td><?= e($student['first_name'] ?? '') ?></td>
            <td><?= e($student['last_name'] ?? '') ?></td>
            <td><?= e($student['age'] ?? '') ?></td>
            <td><?= e($student['major'] ?? '') ?></td>
            <td>
                <a href="./edit.php?id=<?= urlencode((string) $student['id']) ?>">
                    <button>Edit</button>
                </a>
                <form action="./delete.php" method="POST" style="display:inline;">
                    <input type="hidden" name="id" value="<?= e($student['id']) ?>">
                    <button type="submit">Delete</button>
                </form>
            </td>
        </tr>
    <?php endforeach ?>
</table>
<?php endif ?>
<?php page_footer(); ?>
