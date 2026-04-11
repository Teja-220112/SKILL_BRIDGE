<?php
// ============================================================
//  SKILL BRIDGE – Lab Task: PHP Variables, Scope & String Functions
//  FILE : variables_scope.php
//  PART A – Variables & Variable Scope
// ============================================================
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Variables &amp; Scope | Skill Bridge</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #0f0c29, #302b63, #24243e);
            min-height: 100vh;
            color: #e2e8f0;
            padding: 2rem;
        }
        h1 {
            text-align: center;
            font-size: 2rem;
            font-weight: 700;
            background: linear-gradient(90deg, #a78bfa, #60a5fa);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 2rem;
            letter-spacing: 1px;
        }
        h2 {
            font-size: 1.25rem;
            font-weight: 600;
            color: #a78bfa;
            margin-bottom: 1rem;
            border-left: 4px solid #7c3aed;
            padding-left: 0.75rem;
        }
        .card {
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(167,139,250,0.2);
            border-radius: 16px;
            padding: 1.75rem;
            margin-bottom: 2rem;
            backdrop-filter: blur(10px);
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .card:hover { transform: translateY(-3px); box-shadow: 0 8px 30px rgba(124,58,237,0.25); }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.92rem;
            margin-top: 0.5rem;
        }
        th {
            background: rgba(124,58,237,0.4);
            color: #c4b5fd;
            padding: 0.65rem 1rem;
            text-align: left;
            font-weight: 600;
        }
        td {
            padding: 0.6rem 1rem;
            border-bottom: 1px solid rgba(255,255,255,0.06);
            vertical-align: top;
        }
        tr:hover td { background: rgba(124,58,237,0.08); }
        .badge {
            display: inline-block;
            padding: 2px 10px;
            border-radius: 999px;
            font-size: 0.78rem;
            font-weight: 600;
        }
        .badge-string  { background:#1e3a5f; color:#60a5fa; }
        .badge-int     { background:#1e4038; color:#34d399; }
        .badge-float   { background:#3b2f00; color:#fbbf24; }
        .badge-bool    { background:#3b1e2e; color:#f472b6; }
        .badge-array   { background:#2a1e3b; color:#a78bfa; }
        .badge-local   { background:#1e3a5f; color:#93c5fd; }
        .badge-global  { background:#1e4038; color:#6ee7b7; }
        .badge-static  { background:#3b2f00; color:#fcd34d; }
        .output-box {
            background: rgba(0,0,0,0.35);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 10px;
            padding: 1rem 1.25rem;
            font-size: 0.9rem;
            line-height: 1.8;
            margin-top: 0.75rem;
        }
        .nav-links {
            text-align: center;
            margin-top: 2rem;
        }
        .nav-links a {
            display: inline-block;
            margin: 0 0.5rem;
            padding: 0.6rem 1.4rem;
            background: linear-gradient(135deg,#7c3aed,#4f46e5);
            color: #fff;
            border-radius: 8px;
            text-decoration: none;
            font-size: 0.9rem;
            transition: opacity 0.2s;
        }
        .nav-links a:hover { opacity: 0.85; }
    </style>
</head>
<body>

<h1>🔬 Part A – PHP Variables &amp; Scope</h1>

<?php
// ============================================================
//  TASK A2 – DATATYPES
// ============================================================
$siteName   = "Skill Bridge";          // string
$userCount  = 1024;                    // integer
$courseRating = 4.85;                  // float
$isActive   = true;                    // boolean
$skills     = ["PHP", "MySQL", "HTML", "CSS", "JavaScript"]; // array
?>

<div class="card">
    <h2>📦 Task A2 – PHP Datatypes</h2>
    <table>
        <thead>
            <tr><th>Variable</th><th>Datatype</th><th>Value</th></tr>
        </thead>
        <tbody>
            <tr>
                <td><code>$siteName</code></td>
                <td><span class="badge badge-string">string</span></td>
                <td><?php echo htmlspecialchars($siteName); ?></td>
            </tr>
            <tr>
                <td><code>$userCount</code></td>
                <td><span class="badge badge-int">integer</span></td>
                <td><?php echo $userCount; ?></td>
            </tr>
            <tr>
                <td><code>$courseRating</code></td>
                <td><span class="badge badge-float">float</span></td>
                <td><?php echo $courseRating; ?></td>
            </tr>
            <tr>
                <td><code>$isActive</code></td>
                <td><span class="badge badge-bool">boolean</span></td>
                <td><?php echo $isActive ? "true" : "false"; ?></td>
            </tr>
            <tr>
                <td><code>$skills</code></td>
                <td><span class="badge badge-array">array</span></td>
                <td><?php echo implode(", ", $skills); ?></td>
            </tr>
        </tbody>
    </table>
</div>

<?php
// ============================================================
//  TASK A3 – VARIABLE SCOPE
// ============================================================

// ---------- 1. LOCAL SCOPE ----------
function showLocalScope() {
    $localUser = "Alice";          // local variable – only exists inside this function
    $localCourse = "PHP Basics";
    echo "<strong>Inside function:</strong><br>";
    echo "Local \$localUser  = " . $localUser . "<br>";
    echo "Local \$localCourse = " . $localCourse . "<br>";
}

// ---------- 2. GLOBAL SCOPE ----------
$globalPlatform = "SKILL BRIDGE";   // declared outside any function
$globalVersion  = "v2.0";

function showGlobalScope() {
    global $globalPlatform, $globalVersion;  // access using 'global' keyword
    echo "<strong>Inside function (using global):</strong><br>";
    echo "Global \$globalPlatform = " . $globalPlatform . "<br>";
    echo "Global \$globalVersion  = " . $globalVersion . "<br>";
}

// ---------- 3. STATIC SCOPE ----------
function showStaticScope() {
    static $visitCount = 0;   // retains value across calls
    $visitCount++;
    echo "Static \$visitCount = <strong>" . $visitCount . "</strong><br>";
}
?>

<!-- LOCAL SCOPE -->
<div class="card">
    <h2>🔵 Task A3.1 – Local Scope</h2>
    <p style="margin-bottom:0.75rem;font-size:0.88rem;color:#94a3b8;">
        Variables declared <em>inside</em> a function. They are inaccessible from outside.
    </p>
    <div class="output-box">
        <?php showLocalScope(); ?>
        <br>
        <strong>Outside function (no access):</strong><br>
        $localUser = <?php echo isset($localUser) ? htmlspecialchars($localUser) : "<em style='color:#f87171'>undefined – not accessible outside function</em>"; ?>
    </div>
</div>

<!-- GLOBAL SCOPE -->
<div class="card">
    <h2>🟢 Task A3.2 – Global Scope</h2>
    <p style="margin-bottom:0.75rem;font-size:0.88rem;color:#94a3b8;">
        Variables declared <em>outside</em> functions, accessed inside using the <code>global</code> keyword.
    </p>
    <div class="output-box">
        <strong>Outside function (direct access):</strong><br>
        $globalPlatform = <?php echo $globalPlatform; ?><br>
        $globalVersion  = <?php echo $globalVersion; ?><br><br>
        <?php showGlobalScope(); ?>
    </div>
</div>

<!-- STATIC SCOPE -->
<div class="card">
    <h2>🟡 Task A3.3 – Static Scope</h2>
    <p style="margin-bottom:0.75rem;font-size:0.88rem;color:#94a3b8;">
        A <code>static</code> variable retains its value across multiple calls within the same page request.
        Refresh this page to reset the PHP execution and observe the counter restarting.
    </p>
    <div class="output-box">
        <?php
        // Call the function 5 times to demonstrate static behaviour
        echo "Calling showStaticScope() five times:<br><br>";
        for ($i = 1; $i <= 5; $i++) {
            echo "Call $i → ";
            showStaticScope();
        }
        ?>
    </div>
</div>

<div class="nav-links">
    <a href="index.html">🏠 Home</a>
    <a href="string_functions.php">➡ String Functions</a>
    <a href="login.html">🔐 Login</a>
    <a href="register.html">📝 Register</a>
</div>

</body>
</html>
