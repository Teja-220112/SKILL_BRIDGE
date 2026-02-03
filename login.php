<?php
$conn = mysqli_connect("localhost", "root", "", "skill_bridge");

if (!$conn) {
    die("Database connection failed");
}

$email = $_POST['email'];
$password = $_POST['password'];

/* Retrieve user */
$sql = "SELECT * FROM users WHERE email='$email'";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) == 1) {

    $row = mysqli_fetch_assoc($result);

    /* Validate password */
    if ($row['password'] == $password) {

        // SUCCESS → redirect to index.html
        echo "<script>
                alert('Login successful');
                window.location.href='index.html';
              </script>";

    } else {
        // WRONG PASSWORD
        echo "<script>
                alert('Incorrect password');
                window.location.href='login.html';
              </script>";
    }

} else {
    // USER NOT FOUND
    echo "<script>
            alert('User not found');
            window.location.href='login.html';
          </script>";
}

mysqli_close($conn);
?>
