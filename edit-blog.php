<?php
include("db.php");

$id = $_GET['id'];

$result = mysqli_query($conn,
"SELECT * FROM blogs WHERE id=$id");

$row = mysqli_fetch_assoc($result);

if(isset($_POST['update']))
{
    $title = $_POST['title'];
    $category = $_POST['category'];
    $image = $_POST['image'];
    $short_desc = $_POST['short_desc'];
    $content = $_POST['content'];

    mysqli_query($conn,
    "UPDATE blogs SET
    title='$title',
    category='$category',
    image='$image',
    short_desc='$short_desc',
    content='$content'
    WHERE id=$id");

    header("Location: dashboard.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Blog</title>
</head>
<body>

<h2>Edit Blog</h2>

<form method="post">

<p>Title</p>
<input type="text"
name="title"
value="<?php echo $row['title']; ?>">

<p>Category</p>

<select name="category">

<option <?php if($row['category']=="Admit Card") echo "selected"; ?>>
Admit Card
</option>

<option <?php if($row['category']=="Result") echo "selected"; ?>>
Result
</option>

<option <?php if($row['category']=="Latest Jobs") echo "selected"; ?>>
Latest Jobs
</option>

</select>

<p>Image URL</p>

<input type="text"
name="image"
value="<?php echo $row['image']; ?>">

<p>Short Description</p>

<textarea name="short_desc"><?php echo $row['short_desc']; ?></textarea>

<p>Content</p>

<textarea name="content"><?php echo $row['content']; ?></textarea>

<br><br>

<button type="submit" name="update">
Update Blog
</button>

</form>

</body>
</html>