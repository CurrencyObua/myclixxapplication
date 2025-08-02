<?php
$target_dir = "uploads/";
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $target_file = $target_dir . basename($_FILES["imageToUpload"]["name"]);
    $uploadOk = 1;
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    // Check if image file is an actual image
    $check = getimagesize($_FILES["imageToUpload"]["tmp_name"]);
    if ($check !== false) {
        $uploadOk = 1;
    } else {
        $message .= "File is not an image.<br>";
        $uploadOk = 0;
    }

    // Check if file already exists
    if (file_exists($target_file)) {
        $message .= "Sorry, file already exists.<br>";
        $uploadOk = 0;
    }

    // Check file size (limit: 2MB)
    if ($_FILES["imageToUpload"]["size"] > 2000000) {
        $message .= "Sorry, your file is too large.<br>";
        $uploadOk = 0;
    }

    // Allow certain image file formats
    $allowedTypes = ["jpg", "jpeg", "png", "gif"];
    if (!in_array($imageFileType, $allowedTypes)) {
        $message .= "Sorry, only JPG, JPEG, PNG & GIF files are allowed.<br>";
        $uploadOk = 0;
    }

    // Try to upload file
    if ($uploadOk == 0) {
        $message .= "Sorry, your image was not uploaded.<br>";
    } else {
        if (move_uploaded_file($_FILES["imageToUpload"]["tmp_name"], $target_file)) {
            $message .= "The image ". htmlspecialchars(basename($_FILES["imageToUpload"]["name"])) . " has been uploaded.<br>";
        } else {
            $message .= "Sorry, there was an error uploading your image.<br>";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Upload Image</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        .preview-img { max-width: 300px; max-height: 300px; display: block; margin-top: 10px; }
        .message { color: #d00; margin-bottom: 20px; }
    </style>
</head>
<body>
    <h2>Upload an Image</h2>
    <?php if ($message) echo "<div class='message'>$message</div>"; ?>
    <form action="uploads.php" method="post" enctype="multipart/form-data">
        <label for="imageToUpload">Select image to upload:</label><br>
        <input type="file" name="imageToUpload" id="imageToUpload" accept="image/*" required><br>
        <img id="preview" class="preview-img" src="#" alt="Image Preview" style="display:none;"><br>
        <input type="submit" value="Upload Image" name="submit">
    </form>
    <script>
        document.getElementById('imageToUpload').onchange = function (evt) {
            const [file] = this.files;
            if (file) {
                const preview = document.getElementById('preview');
                preview.src = URL.createObjectURL(file);
                preview.style.display = 'block';
            }
        };