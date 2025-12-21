<form method="POST" enctype="multipart/form-data">
    <input type="file" name="portfolio">
    <button type="submit">Upload</button>
</form>
<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    try {
        if (!isset($_FILES['portfolio'])) {
            throw new Exception("No file uploaded.");
        }

        $file = $_FILES['portfolio'];

        if ($file['error'] !== 0) {
            throw new Exception("File upload error.");
        }

        if ($file['size'] > 2 * 1024 * 1024) {
            throw new Exception("File size must be under 2MB.");
        }

        $allowedTypes = ['pdf', 'jpg', 'jpeg', 'png'];
        $fileName = $file['name'];
        $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        if (!in_array($fileExt, $allowedTypes)) {
            throw new Exception("Invalid file type.");
        }

        $newName = time() . "_" . str_replace(" ", "_", strtolower($fileName));

        $uploadDir = "uploads/";
        if (!is_dir($uploadDir)) {
            if (!mkdir($uploadDir)) {
                throw new Exception("Failed to create upload directory.");
            }
        }

        $destination = $uploadDir . $newName;

        if (!move_uploaded_file($file['tmp_name'], $destination)) {
            throw new Exception("Failed to move uploaded file.");
        }

        echo "File uploaded successfully.";

    } catch (Exception $e) {
        echo "Error: " . $e->getMessage();
    }
}
?>
