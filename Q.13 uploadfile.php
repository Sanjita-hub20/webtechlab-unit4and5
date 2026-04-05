<?php
if(isset($_POST['upload']))
{
    $filename = $_FILES['myfile']['name'];
    $tempname = $_FILES['myfile']['tmp_name'];
    $folder = "uploads/" . $filename;

    // create uploads folder if not exists
    if(!is_dir("uploads")){
        mkdir("uploads");
    }

    if(move_uploaded_file($tempname, $folder))
    {
        echo "<h3 style='color:green;'>File uploaded successfully!</h3>";
    }
    else
    {
        echo "<h3 style='color:red;'>File upload failed!</h3>";
    }
}
?>
<!DOCTYPE html>
<html>
<body>

<h2>Upload File</h2>

<form action="" method="post" enctype="multipart/form-data">
    Select file:
    <input type="file" name="myfile"><br><br>

    <input type="submit" name="upload" value="Upload">
</form>

</body>
</html>