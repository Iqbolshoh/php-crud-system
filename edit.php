<title>Edit Student | PHP CRUD System</title>
<a href="./">Home</a>

<?php

$student_id = $_GET['id'] ?? null;

// Load existing students
if (file_exists('student.json')) {
    $all_students = json_decode(file_get_contents('student.json'), true) ?? [];
} else {
    $all_students = [];
}

$current_student = null;
$student_index   = null;

// Find the specific student
foreach ($all_students as $i => $student) {
    if ($student_id == $student['id']) {
        $current_student = $student;
        $student_index   = $i;
        break;
    }
}

if ($current_student) : ?>

    <form action="" method="post">
        <input type="text" name="first_name" placeholder="First Name" value="<?= $current_student['first_name'] ?>">
        <input type="text" name="last_name" placeholder="Last Name" value="<?= $current_student['last_name'] ?>">
        <input type="text" name="age" placeholder="Age" value="<?= $current_student['age'] ?>">
        <select name="major">
            <option value="" disabled>--Select--</option>

            <option value="IT"
                <?= $current_student['major'] == 'IT' ? 'selected' : '' ?>>
                Information Technology
            </option>

            <option value="SE"
                <?= $current_student['major'] == 'SE' ? 'selected' : '' ?>>
                Software Engineering
            </option>

            <option value="AI"
                <?= $current_student['major'] == 'AI' ? 'selected' : '' ?>>
                Artificial Intelligence
            </option>
        </select>
        <button type="submit">Edit</button>
    </form>

<?php else : ?>
    <p style='color: red'> Such student does not exist! </p>
<?php endif ?>

<?php

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Validate inputs
    if (empty($_POST['first_name'])) {
        echo "<p style='color: red'> Please enter a first name! </p>";
        exit;
    }

    if (empty($_POST['last_name'])) {
        echo "<p style='color: red'> Please enter a last name! </p>";
        exit;
    }

    if (empty($_POST['age'])) {
        echo "<p style='color: red'> Please enter an age! </p>";
        exit;
    }

    if (empty($_POST['major'])) {
        echo "<p style='color: red'> Please select a major! </p>";
        exit;
    }

    $first_name = $_POST['first_name'];
    $last_name  = $_POST['last_name'];
    $age        = $_POST['age'];
    $major      = $_POST['major'];

    // Update the student details
    $all_students[$student_index]['first_name'] = $first_name;
    $all_students[$student_index]['last_name']  = $last_name;
    $all_students[$student_index]['age']        = $age;
    $all_students[$student_index]['major']      = $major;

    // Save changes to JSON
    if (file_put_contents('student.json', json_encode($all_students))) {
        header("Location: ./edit.php?id=$student_id");
        exit;
    } else {
        echo "<p style='color: red'> Error editing student! </p>";
        exit;
    }
}
