<!DOCTYPE html>
<html>
<body>
<form action="#" method="POST" enctype="multipart/form-data">
    <input type="file" name="image">
    <input type="submit" value="Upload">
</form>
</body>
</html>

<?php
if (isset($_FILES['image'])) {
    $errors = array();
    $file_size = $_FILES['image']['size'];
    $file_temp = $_FILES['image']['tmp_name'];

    // Check file size (greater than 2MB)
    if ($file_size > 2097152) {
        $errors[] = "File size must be less than 2MB.";
    }

    // Check the real content, not the name or type sent by the browser
    $allowed = array(IMAGETYPE_JPEG => "jpg", IMAGETYPE_PNG => "png", IMAGETYPE_GIF => "gif");
    $info = is_uploaded_file($file_temp) ? @getimagesize($file_temp) : false;
    if (!$info || !isset($allowed[$info[2]])) {
        $errors[] = "Only JPG, PNG and GIF images are allowed.";
    }

    if (empty($errors) == true) {
        // A new name stops uploads like shell.php and overwriting of other files
        $file_name = bin2hex(random_bytes(16)) . "." . $allowed[$info[2]];
        move_uploaded_file($file_temp, "images/" . $file_name);
        echo "Successfully uploaded file.";
    } else {
        print_r($errors);
    }
}
?>
