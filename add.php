<title>Add Student | PHP CRUD System</title>
<a href="./">Home</a>

<?php if (isset($_GET['success']) && $_GET['success'] == 1) : ?>
    <p style='color: green'> Student saved successfully! </p>
    <a href="./add.php">
        <button>Add new student</button>
    </a>
<?php else : ?>
    <form action="" method="post">
        <input type="text" name="first_name" placeholder="First Name">
        <input type="text" name="last_name" placeholder="Last Name">
        <input type="text" name="age" placeholder="Age">
        <select name="major">
            <option value="" disabled selected>--Select--</option>
            <option value="IT">Information Technology</option>
            <option value="SE">Software Engineering</option>
            <option value="AI">Artificial Intelligence</option>
        </select>
        <button type="submit">Add</button>
    </form>
<?php endif;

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

    // Load existing students
    if (file_exists('student.json')) {
        $all_students = json_decode(file_get_contents('student.json'), true) ?? [];
    } else {
        $all_students = [];
    }

    // Append new student
    $all_students[] = [
        'id'         => uniqid(),
        'first_name' => $first_name,
        'last_name'  => $last_name,
        'age'        => $age,
        'major'      => $major,
    ];

    // Save to JSON
    if (file_put_contents('student.json', json_encode($all_students))) {
        header("Location: ./add.php?success=1");
        exit;
    } else {
        echo "<p style='color: red'> Error saving student! </p>";
        exit;
    }
}
