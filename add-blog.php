<?php
include("db.php");

if(isset($_POST['save']))
{
    $title = $_POST['title'];
    $category = $_POST['category'];
    $image = $_POST['image'];
    $short_desc = $_POST['short_desc'];
    $content = $_POST['content'];

    $query = "INSERT INTO blogs
    (title, category, image, short_desc, content)
    VALUES
    ('$title','$category','$image','$short_desc','$content')";

    mysqli_query($conn, $query);

    echo "Blog Added Successfully";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Blog</title>
</head>
<body>

<h2>Add Blog</h2>

<form method="post">

    <p>Title</p>
    <input type="text" name="title" required>

    <p>Category</p>
    <select name="category">
        <option>Admit Card</option>
        <option>Result</option>
        <option>Latest Jobs</option>
    </select>

    <p>Image URL</p>
    <input type="text" name="image">

    <p>Short Description</p>
    <textarea name="short_desc"></textarea>

    <p>Content</p>
    <textarea name="content"></textarea>

    <br><br>

    <button type="submit" name="save">
        Save Blog
    </button>

</form>

</body>
</html>