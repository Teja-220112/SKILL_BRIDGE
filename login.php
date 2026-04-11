<?php
$conn = mysqli_connect("localhost", "root", "", "skill_bridge");

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

$email = trim($_POST['email']);
$email = strtolower($email); // Handle case sensitivity for emails
$email = addslashes($email);

$password = $_POST['password'];

/* Retrieve user */
$sql = "SELECT * FROM users WHERE email='$email'";
$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Database error: " . mysqli_error($conn));
}

if (mysqli_num_rows($result) == 1) {

    $row = mysqli_fetch_assoc($result);

    /* Compare strings properly using strcmp for case-sensitive equality */
    if (strcmp($row['password'], $password) === 0) {
        
        // SUCCESS
        echo "Login successful! Welcome " . ucfirst($row['username']) . "<br>";
        echo "<script>
                setTimeout(function() { window.location.href='index.html'; }, 2000);
              </script>";

    } else {
        // WRONG PASSWORD
        print("Incorrect password. <a href='login.html'>Go back</a>");
    }

} else {
    // USER NOT FOUND
    echo "User not found. <a href='login.html'>Go back</a>";
}

mysqli_close($conn);
?>
