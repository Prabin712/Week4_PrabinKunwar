<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$errors = [];
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $password = $_POST["password"];
    $confirm_password = $_POST["confirm_password"];

    // VALIDATION
    if (empty($name)) {
        $errors[] = "Name is required.";
    }

    if (empty($email)) {
        $errors[] = "Email is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format.";
    }

    if (empty($password)) {
        $errors[] = "Password is required.";
    } elseif (strlen($password) < 6) {
        $errors[] = "Password must be at least 6 characters.";
    }

    if ($password !== $confirm_password) {
        $errors[] = "Passwords do not match.";
    }

    // If no errors → Save data
    if (empty($errors)) {

        $file = "users.json";

        if (!file_exists($file)) {
            file_put_contents($file, "[]");
        }

        $json_data = file_get_contents($file);
        $users = json_decode($json_data, true);

        if (!is_array($users)) {
            $users = [];
        }

        // Hash password for security
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // Create user array
        $new_user = [
            "name" => $name,
            "email" => $email,
            "password" => $hashed_password
        ];

        // Add to array
        $users[] = $new_user;

        // Save to JSON file
        file_put_contents($file, json_encode($users, JSON_PRETTY_PRINT));

        $success = "Registration Successful!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Registration Result</title>
</head>
<body>

<h2>Registration Result</h2>

<?php if (!empty($success)): ?>
    <p style="color: green;"><?= $success ?></p>
<?php endif; ?>

<?php if (!empty($errors)): ?>
    <h3>Errors:</h3>
    <ul>
        <?php foreach ($errors as $e): ?>
            <li style="color: red;"><?= $e ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<br>
<a href="index.html">Go Back</a>

</body>
</html>