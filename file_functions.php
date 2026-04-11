<?php
echo "<h1>PHP File Functions Demonstration</h1>";

// 1. File Read/Write
echo "<h2>1. File Read/Write</h2>";
$testFile = "test_data.txt";

// file_put_contents (create and write)
file_put_contents($testFile, "Line 1: Hello World.\nLine 2: PHP is great.\n");

// fopen, fwrite, fclose
$handle = fopen($testFile, "a"); // append
fwrite($handle, "Line 3: Added using fwrite.\n");
fclose($handle);

// fopen, fread, fclose
$handle = fopen($testFile, "r");
$content = fread($handle, filesize($testFile));
fclose($handle);
echo "<strong>Using fread:</strong><br>" . nl2br($content) . "<br>";

// file_get_contents
echo "<strong>Using file_get_contents:</strong><br>";
echo nl2br(file_get_contents($testFile)) . "<br>";

// file()
echo "<strong>Using file (array format):</strong><br>";
$lines = file($testFile);
foreach ($lines as $i => $line) {
    echo "Index $i: " . $line . "<br>";
}

// 2. File Information
echo "<h2>2. File Information</h2>";
echo "File Exists (file_exists): " . (file_exists($testFile) ? "True" : "False") . "<br>";
echo "File Size (filesize): " . filesize($testFile) . " bytes<br>";
echo "File Type (filetype): " . filetype($testFile) . "<br>";
echo "Last Accessed (fileatime): " . date("Y-m-d H:i:s", fileatime($testFile)) . "<br>";
echo "Last Modified (filemtime): " . date("Y-m-d H:i:s", filemtime($testFile)) . "<br>";
echo "Created Time (filectime): " . date("Y-m-d H:i:s", filectime($testFile)) . "<br>";
echo "Permissions (fileperms): " . substr(sprintf('%o', fileperms($testFile)), -4) . "<br>";
echo "Owner ID (fileowner): " . fileowner($testFile) . "<br>";
echo "Group ID (filegroup): " . filegroup($testFile) . "<br>";
echo "Inode (fileinode): " . fileinode($testFile) . "<br>";

// 3. File & Folder Management
echo "<h2>3. File & Folder Management</h2>";
// copy
copy($testFile, "copy.txt");
echo "Copied test_data.txt to copy.txt<br>";

// rename
rename("copy.txt", "renamed.txt");
echo "Renamed copy.txt to renamed.txt<br>";

// unlink (delete)
unlink("renamed.txt");
echo "Deleted renamed.txt using unlink()<br>";

// mkdir, rmdir
if (!is_dir("my_folder")) {
    mkdir("my_folder");
    echo "Created directory 'my_folder'<br>";
}
rmdir("my_folder");
echo "Deleted directory 'my_folder'<br>";

// is_file, is_dir
echo "Is test_data.txt a file? (is_file): " . (is_file($testFile) ? "Yes" : "No") . "<br>";
echo "Is test_data.txt a dir? (is_dir): " . (is_dir($testFile) ? "Yes" : "No") . "<br>";

// 4. Directory Handling
echo "<h2>4. Directory Handling (Parsing Directories)</h2>";
echo "Current Working Directory (getcwd): " . getcwd() . "<br>";

echo "<strong>Using scandir():</strong><br>";
$files = scandir(".");
foreach ($files as $f) {
    echo $f . "<br>";
}

echo "<strong>Using opendir, readdir, closedir:</strong><br>";
if ($dirHandle = opendir(".")) {
    while (($entry = readdir($dirHandle)) !== false) {
        echo $entry . ", ";
    }
    closedir($dirHandle);
    echo "<br>";
}

mkdir("temp_dir");
chdir("temp_dir"); // change directory
echo "Directory changed. New cwd: " . getcwd() . "<br>";
chdir("..");
rmdir("temp_dir");

// 5. File Locking
echo "<h2>5. File Locking</h2>";
$lockHandle = fopen($testFile, "r+");
if (flock($lockHandle, LOCK_EX)) { // Exclusive lock
    echo "File locked successfully for writing.<br>";
    fwrite($lockHandle, "Line 4: Locked write.\n");
    flock($lockHandle, LOCK_UN); // Unlock
    echo "File unlocked.<br>";
} else {
    echo "Could not lock file.<br>";
}
fclose($lockHandle);

?>
