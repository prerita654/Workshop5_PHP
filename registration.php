<?php
$errors = [];
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $password = $_POST["password"];
    $confirm_password = $_POST["confirm_password"];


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

    if (empty($errors)) {

        $file = "users.json";

        if (!file_exists($file)) {
            file_put_contents($file, json_encode([]));
        }

        $json_data = file_get_contents($file);

        if ($json_data === false) {
            die("Error reading users.json file.");
        }

        $users = json_decode($json_data, true);

        if (!is_array($users)) {
            $users = [];
        }

        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        $new_user = [
            "name" => $name,
            "email" => $email,
            "password" => $hashed_password
        ];

        $users[] = $new_user;

        if (file_put_contents($file, json_encode($users, JSON_PRETTY_PRINT)) === false) {
            die("Error saving data to users.json");
        }

        $success = "Registration successful!";
    }
}

?>

<!DOCTYPE html>
<html>
<head>
<title>Registration Result</title>
<style>
    .error { color: red; }
    .success { color: green; font-size: 18px; font-weight: bold; }
</style>
</head>
<body>

<h2>Registration Output</h2>

<?php
if (!empty($errors)) {
    foreach ($errors as $err) {
        echo "<p class='error'>• $err</p>";
    }
}

if (!empty($success)) {
    echo "<p class='success'>$success</p>";
}
?>

<a href="registration.html">Back to Form</a>

</body>
</html>
