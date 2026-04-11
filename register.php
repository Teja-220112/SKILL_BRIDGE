<?php
$conn = mysqli_connect("localhost", "root", "", "skill_bridge");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Clean input using string functions
$username = trim($_POST['username']);
$username = htmlspecialchars($username);
$username = addslashes($username);

$email = trim($_POST['email']);
$email = strtolower($email);
$email = htmlspecialchars($email);
$email = addslashes($email);

$password = $_POST['password'];

// Validate input length
if (strlen($username) < 3) {
    die("Username must be at least 3 characters long. <a href='register.html'>Go back</a>");
}

if (strlen($password) < 6) {
    die("Password must be at least 6 characters long. <a href='register.html'>Go back</a>");
}

// Format username properly
$username = str_replace(" ", "_", $username); // Replace spaces with underscores
$username = strtolower($username);

$sql = "INSERT INTO users (username, email, password)
        VALUES ('$username', '$email', '$password')";

if (mysqli_query($conn, $sql)) {
    echo "Registration successful. Welcome " . ucwords(str_replace("_", " ", $username)) . "! <br>";
    echo "<a href='login.html'>Login</a>";
} else {
    print("Registration failed: " . mysqli_error($conn));
}

mysqli_close($conn);
?>
