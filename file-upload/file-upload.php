<!DOCTYPE html>
<html>
<head>
    <title>Image Upload</title>
</head>
<body>

<h2>Upload Image</h2>

<form action="upload.php" method="post" enctype="multipart/form-data">
    
    Select image to upload:
    <input type="file" name="fileToUpload" id="fileToUpload" required>
    
    <br><br>
    
    <input type="submit" value="Upload Image" name="submit">

</form>

</body>
</html>