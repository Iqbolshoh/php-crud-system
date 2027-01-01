<title>Students | PHP CRUD System</title>
<a href="./add.php">Add Student</a>

<?php
// Load existing students
if (file_exists('student.json')) {
    $all_students = json_decode(file_get_contents('student.json'), true) ?? [];
} else {
    $all_students = [];
}
?>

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

<table>
    <tr>
        <th>
            #
        </th>
        <th>
            First Name
        </th>
        <th>
            Last Name
        </th>
        <th>
            Age
        </th>
        <th>
            Major
        </th>
        <th>
            Actions
        </th>
    </tr>

    <?php foreach ($all_students as $i => $student) : ?>
        <tr>
            <td><?= $i + 1 ?></td>
            <td><?= $student['first_name'] ?></td>
            <td><?= $student['last_name'] ?></td>
            <td><?= $student['age'] ?></td>
            <td><?= $student['major'] ?></td>
            <td>
                <a href="./edit.php?id=<?= $student['id'] ?>">
                    <button>Edit</button>
                </a>
                <form action="./delete.php" method="POST" style="display:inline;">
                    <input type="hidden" name="id" value="<?= $student['id'] ?>">
                    <button type="submit">Delete</button>
                </form>
            </td>
        </tr>
    <?php endforeach ?>
</table>