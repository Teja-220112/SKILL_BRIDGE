<?php
// ============================================================
//  SKILL BRIDGE – Lab Task: PHP Variables, Scope & String Functions
//  FILE : string_functions.php
//  PART B – String Functions (All Mandatory)
// ============================================================

// ---- Hardcoded & simulated form-input strings ----
$str1      = "  Skill Bridge Learning Platform  ";   // has leading/trailing spaces
$str2      = "hello world php programming";
$str3      = "PHP is a great server-side scripting language";
$username  = "john_doe";            // simulated registration input
$fullName  = "john michael doe";    // simulated name from form
$email     = "John.Doe@Example.COM"; // simulated login email (mixed-case)
$search    = "great";
$replace   = "powerful";
$str_a     = "Hello";
$str_b     = "hello";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>String Functions | Skill Bridge</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&family=Fira+Code:wght@400;500&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #0a0a1a, #1a1040, #0d1a2e);
            min-height: 100vh;
            color: #e2e8f0;
            padding: 2rem;
        }
        h1 {
            text-align: center;
            font-size: 2rem;
            font-weight: 700;
            background: linear-gradient(90deg, #34d399, #60a5fa);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 2rem;
        }
        h2 {
            font-size: 1.1rem;
            font-weight: 600;
            color: #34d399;
            margin-bottom: 1rem;
            border-left: 4px solid #059669;
            padding-left: 0.75rem;
        }
        .section-title {
            font-size: 1.4rem;
            font-weight: 700;
            color: #60a5fa;
            margin: 2rem 0 1rem;
            padding-bottom: 0.5rem;
            border-bottom: 2px solid rgba(96,165,250,0.3);
        }
        .card {
            background: rgba(255,255,255,0.04);
            border: 1px solid rgba(52,211,153,0.15);
            border-radius: 14px;
            padding: 1.5rem;
            margin-bottom: 1.25rem;
            backdrop-filter: blur(8px);
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .card:hover { transform: translateY(-2px); box-shadow: 0 6px 24px rgba(52,211,153,0.12); }
        .fn-name {
            font-family: 'Fira Code', monospace;
            background: rgba(52,211,153,0.15);
            color: #6ee7b7;
            padding: 2px 10px;
            border-radius: 6px;
            font-size: 0.9rem;
            font-weight: 500;
        }
        .output-row {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
            margin-top: 0.75rem;
            align-items: baseline;
        }
        .label { color: #94a3b8; font-size: 0.85rem; white-space: nowrap; }
        .value {
            font-family: 'Fira Code', monospace;
            background: rgba(0,0,0,0.3);
            border: 1px solid rgba(255,255,255,0.07);
            border-radius: 6px;
            padding: 2px 10px;
            font-size: 0.88rem;
            color: #fbbf24;
        }
        .result {
            font-family: 'Fira Code', monospace;
            background: rgba(0,0,0,0.4);
            border: 1px solid rgba(52,211,153,0.25);
            border-radius: 8px;
            padding: 0.6rem 1rem;
            font-size: 0.9rem;
            color: #a7f3d0;
            margin-top: 0.6rem;
            word-break: break-all;
        }
        .nav-links { text-align: center; margin-top: 2rem; }
        .nav-links a {
            display: inline-block;
            margin: 0 0.4rem;
            padding: 0.55rem 1.3rem;
            background: linear-gradient(135deg,#059669,#0d9488);
            color: #fff;
            border-radius: 8px;
            text-decoration: none;
            font-size: 0.88rem;
            transition: opacity 0.2s;
        }
        .nav-links a:hover { opacity: 0.85; }
    </style>
</head>
<body>

<h1>🔤 Part B – PHP String Functions</h1>

<!-- ═══════════════════════════════════════════════════════
     BASIC STRING FUNCTIONS
════════════════════════════════════════════════════════ -->
<p class="section-title">📏 Basic String Functions</p>

<!-- strlen() -->
<div class="card">
    <h2><span class="fn-name">strlen()</span> – String Length</h2>
    <div class="output-row">
        <span class="label">Input:</span>
        <span class="value">"<?php echo htmlspecialchars($str2); ?>"</span>
    </div>
    <div class="result">
        <?php echo 'strlen($str2) = ' . strlen($str2); ?>
    </div>
</div>

<!-- str_word_count() -->
<div class="card">
    <h2><span class="fn-name">str_word_count()</span> – Word Count</h2>
    <div class="output-row">
        <span class="label">Input:</span>
        <span class="value">"<?php echo htmlspecialchars($str3); ?>"</span>
    </div>
    <div class="result">
        <?php echo 'str_word_count($str3) = ' . str_word_count($str3); ?>
    </div>
</div>

<!-- strrev() -->
<div class="card">
    <h2><span class="fn-name">strrev()</span> – Reverse a String</h2>
    <div class="output-row">
        <span class="label">Input:</span>
        <span class="value">"<?php echo htmlspecialchars($str2); ?>"</span>
    </div>
    <div class="result">
        <?php echo 'strrev($str2) = "' . strrev($str2) . '"'; ?>
    </div>
</div>

<!-- ═══════════════════════════════════════════════════════
     CASE CONVERSION
════════════════════════════════════════════════════════ -->
<p class="section-title">🔡 Case Conversion</p>

<!-- strtoupper() -->
<div class="card">
    <h2><span class="fn-name">strtoupper()</span> – To Uppercase</h2>
    <div class="result"><?php echo 'strtoupper($email) = "' . strtoupper($email) . '"'; ?></div>
</div>

<!-- strtolower() -->
<div class="card">
    <h2><span class="fn-name">strtolower()</span> – To Lowercase</h2>
    <div class="result"><?php echo 'strtolower($email) = "' . strtolower($email) . '"'; ?></div>
</div>

<!-- ucfirst() -->
<div class="card">
    <h2><span class="fn-name">ucfirst()</span> – Capitalize First Letter</h2>
    <div class="output-row">
        <span class="label">Input:</span>
        <span class="value">"<?php echo htmlspecialchars($username); ?>"</span>
    </div>
    <div class="result"><?php echo 'ucfirst($username) = "' . ucfirst($username) . '"'; ?></div>
</div>

<!-- ucwords() -->
<div class="card">
    <h2><span class="fn-name">ucwords()</span> – Capitalize Each Word</h2>
    <div class="output-row">
        <span class="label">Input:</span>
        <span class="value">"<?php echo htmlspecialchars($fullName); ?>"</span>
    </div>
    <div class="result"><?php echo 'ucwords($fullName) = "' . ucwords($fullName) . '"'; ?></div>
</div>

<!-- ═══════════════════════════════════════════════════════
     SEARCH & REPLACE
════════════════════════════════════════════════════════ -->
<p class="section-title">🔍 Search &amp; Replace</p>

<!-- strpos() -->
<div class="card">
    <h2><span class="fn-name">strpos()</span> – Find Position of Substring</h2>
    <div class="output-row">
        <span class="label">Searching for</span>
        <span class="value">"<?php echo $search; ?>"</span>
        <span class="label">in</span>
        <span class="value">"<?php echo htmlspecialchars($str3); ?>"</span>
    </div>
    <?php $pos = strpos($str3, $search); ?>
    <div class="result">
        <?php
        if ($pos !== false) {
            echo 'strpos($str3, "' . $search . '") = ' . $pos . '  (found at index ' . $pos . ')';
        } else {
            echo '"' . $search . '" not found.';
        }
        ?>
    </div>
</div>

<!-- str_replace() -->
<div class="card">
    <h2><span class="fn-name">str_replace()</span> – Replace Substring</h2>
    <div class="output-row">
        <span class="label">Replace</span>
        <span class="value">"<?php echo $search; ?>"</span>
        <span class="label">→</span>
        <span class="value">"<?php echo $replace; ?>"</span>
    </div>
    <div class="result">
        <?php
        $replaced = str_replace($search, $replace, $str3);
        echo 'str_replace result = "' . htmlspecialchars($replaced) . '"';
        ?>
    </div>
</div>

<!-- ═══════════════════════════════════════════════════════
     SUBSTRING & TRIMMING
════════════════════════════════════════════════════════ -->
<p class="section-title">✂️ Substring &amp; Trimming</p>

<!-- substr() -->
<div class="card">
    <h2><span class="fn-name">substr()</span> – Extract Substring</h2>
    <div class="output-row">
        <span class="label">Input:</span>
        <span class="value">"<?php echo htmlspecialchars($str3); ?>"</span>
    </div>
    <div class="result">
        <?php echo 'substr($str3, 0, 6) = "' . substr($str3, 0, 6) . '"'; ?>
    </div>
</div>

<!-- trim() -->
<div class="card">
    <h2><span class="fn-name">trim()</span> – Remove Both-Side Whitespace</h2>
    <div class="output-row">
        <span class="label">Input (with spaces):</span>
        <span class="value">"<?php echo htmlspecialchars($str1); ?>"</span>
    </div>
    <div class="result">
        <?php echo 'trim($str1) = "' . trim($str1) . '"'; ?>
    </div>
</div>

<!-- ltrim() -->
<div class="card">
    <h2><span class="fn-name">ltrim()</span> – Remove Left Whitespace</h2>
    <div class="result">
        <?php echo 'ltrim($str1) = "' . ltrim($str1) . '"'; ?>
    </div>
</div>

<!-- rtrim() -->
<div class="card">
    <h2><span class="fn-name">rtrim()</span> – Remove Right Whitespace</h2>
    <div class="result">
        <?php echo 'rtrim($str1) = "' . rtrim($str1) . '"'; ?>
    </div>
</div>

<!-- ═══════════════════════════════════════════════════════
     STRING COMPARISON
════════════════════════════════════════════════════════ -->
<p class="section-title">⚖️ String Comparison</p>

<!-- strcmp() -->
<div class="card">
    <h2><span class="fn-name">strcmp()</span> – Case-Sensitive Comparison</h2>
    <div class="output-row">
        <span class="value">"<?php echo $str_a; ?>"</span>
        <span class="label">vs</span>
        <span class="value">"<?php echo $str_b; ?>"</span>
    </div>
    <?php $cmp = strcmp($str_a, $str_b); ?>
    <div class="result">
        <?php
        echo 'strcmp("' . $str_a . '", "' . $str_b . '") = ' . $cmp;
        echo '<br>';
        if ($cmp == 0) echo 'Result: Strings are equal.';
        elseif ($cmp < 0) echo 'Result: "' . $str_a . '" comes before "' . $str_b . '" (case-sensitive).';
        else echo 'Result: "' . $str_a . '" comes after "' . $str_b . '" (case-sensitive).';
        ?>
    </div>
</div>

<!-- strcasecmp() -->
<div class="card">
    <h2><span class="fn-name">strcasecmp()</span> – Case-Insensitive Comparison</h2>
    <div class="output-row">
        <span class="value">"<?php echo $str_a; ?>"</span>
        <span class="label">vs</span>
        <span class="value">"<?php echo $str_b; ?>"</span>
    </div>
    <?php $icmp = strcasecmp($str_a, $str_b); ?>
    <div class="result">
        <?php
        echo 'strcasecmp("' . $str_a . '", "' . $str_b . '") = ' . $icmp;
        echo '<br>';
        if ($icmp == 0) echo 'Result: Strings are equal (case-insensitive).';
        else echo 'Result: Strings differ.';
        ?>
    </div>
</div>

<!-- ═══════════════════════════════════════════════════════
     SPECIAL CHARACTERS & SECURITY
════════════════════════════════════════════════════════ -->
<p class="section-title">🔒 Special Characters &amp; Security</p>

<!-- htmlspecialchars() -->
<div class="card">
    <h2><span class="fn-name">htmlspecialchars()</span> – Prevent XSS</h2>
    <?php $xssInput = '<script>alert("XSS Attack!")</script> & "quotes"'; ?>
    <div class="output-row">
        <span class="label">Raw input:</span>
        <span class="value"><?php echo htmlspecialchars($xssInput); ?></span>
    </div>
    <div class="result">
        <?php echo 'htmlspecialchars() = "' . htmlspecialchars($xssInput) . '"'; ?>
        <br><small style="color:#94a3b8;">Special characters converted – safe to display</small>
    </div>
</div>

<!-- addslashes() -->
<div class="card">
    <h2><span class="fn-name">addslashes()</span> – Escape Special Characters</h2>
    <?php $sqlInput = "O'Reilly's \"PHP\" book"; ?>
    <div class="output-row">
        <span class="label">Input:</span>
        <span class="value"><?php echo htmlspecialchars($sqlInput); ?></span>
    </div>
    <div class="result">
        <?php echo 'addslashes() = "' . htmlspecialchars(addslashes($sqlInput)) . '"'; ?>
        <br><small style="color:#94a3b8;">Quotes and backslashes are escaped</small>
    </div>
</div>

<div class="nav-links">
    <a href="variables_scope.php">⬅ Variable Scope</a>
    <a href="index.html">🏠 Home</a>
    <a href="login.html">🔐 Login</a>
    <a href="register.html">📝 Register</a>
</div>

</body>
</html>
