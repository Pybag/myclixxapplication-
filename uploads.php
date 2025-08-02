<?php
<?php
// Simple image upload backend

// Database connection (update with your credentials)
$conn = new mysqli('localhost', 'username', 'password', 'database_name');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['image'])) {
    $targetDir = "uploads/";
    $fileName = basename($_FILES["image"]["name"]);
    $targetFile = $targetDir . $fileName;
    $imageFileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));

    // Check if image file is a real image
    $check = getimagesize($_FILES["image"]["tmp_name"]);
    if ($check !== false) {
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile)) {
            // Insert image info into database
            $stmt = $conn->prepare("INSERT INTO images (filename, filepath) VALUES (?, ?)");
            $stmt->bind_param("ss", $fileName, $targetFile);
            $stmt->execute();
            echo "The file ". htmlspecialchars($fileName). " has been uploaded.";
        } else {
            echo "Sorry, there was an error uploading your file.";
        }
    } else {
        echo "File is not an image.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Image Upload</title>
</head>
<body>
    <h2>Upload Image</h2>
    <form action="uploads.php" method="post" enctype="multipart/form-data">
        Select image to upload:
        <input type="file" name="image" accept="image/*" required>
        <input type="submit" value="Upload Image">
    </form>
</body>
</html>