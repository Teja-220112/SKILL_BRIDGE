<?php
// ============================================================
//  SKILL BRIDGE – login.php
//  PART C – Task C2: Apply String Functions in Login Module
//  PART D – Output functions: echo, print, die()
// ============================================================

// ---------- Database Connection ----------
$conn = mysqli_connect("localhost", "root", "", "skill_bridge");

if (!$conn) {
    // PART D – die() for database errors stops execution immediately
    die("<h3 style='color:red;font-family:sans-serif;'>❌ Database connection failed: " . mysqli_connect_error() . "</h3>");
}

// ---------- Retrieve raw POST data ----------
$rawEmail    = $_POST['email'];
$rawPassword = $_POST['password'];

// ══════════════════════════════════════════════════════════════
//  STEP 1 – CLEAN & NORMALISE INPUT
//  trim()       → remove accidental whitespace
//  strtolower() → handle case sensitivity (email is case-insensitive)
//  htmlspecialchars() → prevent XSS
// ══════════════════════════════════════════════════════════════
$email    = trim($rawEmail);
$email    = strtolower($email);        // normalise: "USER@Example.COM" → "user@example.com"
$email    = htmlspecialchars($email);

$password = trim($rawPassword);
$password = addslashes($password);     // escape special chars before DB query

// ══════════════════════════════════════════════════════════════
//  STEP 2 – BASIC VALIDATION
// ══════════════════════════════════════════════════════════════
if (strlen($email) === 0) {
    // PART D – die() if email is empty
    die("<script>alert('Email cannot be empty.'); window.location.href='login.html';</script>");
}

if (strlen($password) === 0) {
    die("<script>alert('Password cannot be empty.'); window.location.href='login.html';</script>");
}

// ══════════════════════════════════════════════════════════════
//  STEP 3 – RETRIEVE USER FROM DATABASE
// ══════════════════════════════════════════════════════════════
$sql    = "SELECT * FROM users WHERE email='$email'";
$result = mysqli_query($conn, $sql);

if (!$result) {
    // PART D – die() on query error
    die("<script>alert('Database query error: " . addslashes(mysqli_error($conn)) . "'); window.location.href='login.html';</script>");
}

if (mysqli_num_rows($result) == 1) {

    $row = mysqli_fetch_assoc($result);

    // ══════════════════════════════════════════════════════
    //  STEP 4 – COMPARE PASSWORDS
    //  strcmp()     → case-sensitive exact match
    //  strcasecmp() → used for username-style comparison demo
    // ══════════════════════════════════════════════════════
    $storedPassword = $row['password'];

    // Primary check: case-sensitive password comparison using strcmp()
    if (strcmp($password, $storedPassword) === 0) {

        // Format the username for display
        $displayName = ucwords(str_replace("_", " ", $row['username']));

        // PART D – echo for success output
        echo "<script>
                alert('Login successful! Welcome back, " . addslashes($displayName) . "');
                window.location.href='index.html';
              </script>";

    } else {
        // PART D – print as alternative output function
        print("<script>
                 alert('Incorrect password. Please try again.');
                 window.location.href='login.html';
               </script>");
    }

} else {
    // USER NOT FOUND – strcasecmp demo note: email was already lowercased above
    // PART D – echo for not-found message
    echo "<script>
            alert('No account found for: " . addslashes($email) . "');
            window.location.href='login.html';
          </script>";
}

mysqli_close($conn);
?>
