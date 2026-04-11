<?php
// ============================================================
//  SKILL BRIDGE – register.php
//  PART C – Task C1: Apply String Functions in Registration Module
//  PART D – Output functions: echo, print, die()
// ============================================================

// ---------- Database Connection ----------
$conn = mysqli_connect("localhost", "root", "", "skill_bridge");

if (!$conn) {
    // PART D – die() for database errors
    die("<h3 style='color:red;font-family:sans-serif;'>❌ Database connection failed: " . mysqli_connect_error() . "</h3>");
}

// ---------- Retrieve raw POST data ----------
$rawUsername = $_POST['username'];
$rawEmail    = $_POST['email'];
$rawPassword = $_POST['password'];

// ══════════════════════════════════════════════════════════════
//  STEP 1 – CLEAN INPUT using string functions
//  trim()       → remove leading/trailing whitespace
//  htmlspecialchars() → prevent XSS injection
//  addslashes() → escape special characters
// ══════════════════════════════════════════════════════════════
$username = trim($rawUsername);
$username = htmlspecialchars($username);

$email    = trim($rawEmail);
$email    = strtolower($email);          // normalise email to lowercase
$email    = htmlspecialchars($email);

$password = trim($rawPassword);
$password = addslashes($password);

// ══════════════════════════════════════════════════════════════
//  STEP 2 – VALIDATE INPUT LENGTH using strlen()
// ══════════════════════════════════════════════════════════════
if (strlen($username) < 3) {
    // PART D – die() stops execution if validation fails
    die("<script>alert('Username must be at least 3 characters long.'); window.location.href='register.html';</script>");
}

if (strlen($username) > 50) {
    die("<script>alert('Username cannot exceed 50 characters.'); window.location.href='register.html';</script>");
}

if (strlen($password) < 6) {
    die("<script>alert('Password must be at least 6 characters.'); window.location.href='register.html';</script>");
}

// ══════════════════════════════════════════════════════════════
//  STEP 3 – FORMAT USERNAME & NAME properly
//  ucwords() → capitalise each word (for display names)
//  strtolower() → store username in lowercase for consistency
// ══════════════════════════════════════════════════════════════
$formattedDisplay = ucwords(str_replace("_", " ", $username));  // "john_doe" → "John Doe"
$username         = strtolower($username);                       // store as lowercase

// ══════════════════════════════════════════════════════════════
//  STEP 4 – INSERT INTO DATABASE
// ══════════════════════════════════════════════════════════════
$sql = "INSERT INTO users (username, email, password)
        VALUES ('$username', '$email', '$password')";

if (mysqli_query($conn, $sql)) {
    // PART D – echo for success message
    echo "<script>
            alert('Registration successful! Welcome, " . addslashes($formattedDisplay) . "');
            window.location.href='login.html';
          </script>";
} else {
    // PART D – print for error (alternative output function)
    print("<script>
             alert('Registration failed: " . addslashes(mysqli_error($conn)) . "');
             window.location.href='register.html';
           </script>");
}

mysqli_close($conn);
?>
