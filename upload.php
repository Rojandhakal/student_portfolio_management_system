<h2>Upload Portfolio Files</h2>
<form method="Post" enctype="multipart/form-data">
    <input type="file" name="portfolio"><br><br>
    <button type="submit">Upload</button>
</form>

<?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    try {
        if (!isset($_FILES['portfolio'])) {
            throw new Exception("No file uploaded.");
        }
        $file = $_FILES['portfolio'];
        if ($file['size'] > 2 * 1024 * 1024) { 
            throw new Exception("File size exceeds 2MB.");
        }
        $allowedTypes = ['application/pdf', 'image/jpeg', 'image/png'];
        if (!in_array($file['type'], $allowedTypes)) {
            throw new Exception("Invalid file type. Only PDF, JPG, PNG allowed.");
        }
        if (!is_dir('uploads')) {
            mkdir('uploads');
        }
        $originalName = pathinfo($file['name'], PATHINFO_FILENAME);
        $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $newName = time() . "_" . strtolower(str_replace(' ', '_', $originalName)) . "." . $extension;
        move_uploaded_file($file['tmp_name'], "uploads/" . $newName);
        echo " File uploaded successfully: $newName";
    } catch (Exception $e) {
        echo " Error: " . $e->getMessage();
    }
}
?>