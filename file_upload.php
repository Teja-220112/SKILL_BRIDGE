<?php
// Task 1: Upload Processing
if (!is_dir('uploads')) {
    mkdir('uploads');
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['fileToUpload'])) {
    $targetDir = "uploads/";
    $fileName = basename($_FILES["fileToUpload"]["name"]);
    $targetFilePath = $targetDir . $fileName;

    if (move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $targetFilePath)) {
        echo "<h3>File uploaded successfully!</h3>";
        echo "<a href='download.php?file=" . urlencode($fileName) . "'><button>Download " . htmlspecialchars($fileName) . "</button></a><br><br>";
    } else {
        echo "<h3>Sorry, there was an error uploading your file.</h3><br>";
    }
}
?>

<h2>Upload File (Task 1)</h2>
<form action="file_upload.php" method="POST" enctype="multipart/form-data">
    <label>Select file to upload:</label><br><br>
    <input type="file" name="fileToUpload" required><br><br>
    <input type="submit" value="Upload File" name="submit">
</form>
