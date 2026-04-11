<?php
echo "<h1>File Operation Modes using fopen()</h1>";

$filename = "modes_test.txt";
file_put_contents($filename, "Initial Text\n"); // setup base file

// Mode 'r': Read only
echo "<h3>1. 'r' → Read only</h3>";
$f = fopen($filename, "r");
echo "Read: " . fread($f, filesize($filename)) . "<br>";
fclose($f);

// Mode 'w': Write only, erases content
echo "<h3>2. 'w' → Write only (erase old data)</h3>";
$f = fopen($filename, "w");
fwrite($f, "Everything was erased. New Data here.\n");
fclose($f);
echo "File written with 'w'.<br>";

// Mode 'a': Append only
echo "<h3>3. 'a' → Append only</h3>";
$f = fopen($filename, "a");
fwrite($f, "Appended safely at the end.\n");
fclose($f);
echo "File appended with 'a'.<br>";

// Mode 'r+': Read & Write
echo "<h3>4. 'r+' → Read & Write</h3>";
$f = fopen($filename, "r+");
fwrite($f, "OVERWRITE"); // Overwrites characters at the beginning
fclose($f);
echo "Wrote 'OVERWRITE' at the beginning using 'r+'.<br>";

// Mode 'w+': Read & Write, erases data
echo "<h3>5. 'w+' → Read & Write (erase old data)</h3>";
$f = fopen($filename, "w+");
fwrite($f, "Fresh start using w+\n");
rewind($f); // Move pointer back to beginning to read
echo "Read after 'w+': " . fread($f, 100) . "<br>";
fclose($f);

// Mode 'a+': Read & Append
echo "<h3>6. 'a+' → Read & Append</h3>";
$f = fopen($filename, "a+");
fwrite($f, "Appending using a+\n");
rewind($f); // Move pointer back to beginning to read
echo "Read after 'a+': " . fread($f, 100) . "<br>";
fclose($f);

// Mode 'x': Create new file (Write only)
echo "<h3>7. 'x' → Create new file (fail if exists)</h3>";
$newFileX = "x_test.txt";
if (file_exists($newFileX)) unlink($newFileX); // Cleanup before testing
$f = fopen($newFileX, "x");
if ($f) {
    fwrite($f, "Created with x mode.\n");
    fclose($f);
    echo "Created file '$newFileX' successfully using 'x'.<br>";
}

// Mode 'x+': Create new file for Read & Write
echo "<h3>8. 'x+' → Create new file for Read & Write</h3>";
$newFileXPlus = "xplus_test.txt";
if (file_exists($newFileXPlus)) unlink($newFileXPlus);
$f = fopen($newFileXPlus, "x+");
if ($f) {
    fwrite($f, "Created with x+ mode.\n");
    rewind($f);
    echo "Read after creating with 'x+': " . fread($f, 100) . "<br>";
    fclose($f);
}

?>
