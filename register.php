<?php
$conn = mysqli_connect("localhost", "root", "", "skill_bridge");

if (!$conn) {
    die("Connection failed");
}

$username = $_POST['username'];
$email = $_POST['email'];
$password = $_POST['password'];

$sql = "INSERT INTO users (username, email, password)
        VALUES ('$username', '$email', '$password')";

if (mysqli_query($conn, $sql)) {
    echo "<script>
            alert('Registration successful');
            window.location.href='login.html';
          </script>";
} else {
    echo "<script>
            alert('Registration failed');
            window.location.href='register.html';
          </script>";
}

mysqli_close($conn);
?>
