<?php
include("db.php");

$id = $_GET['id'];

$result = mysqli_query($conn, "SELECT * FROM blogs WHERE id=$id");

$row = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
    <title><?php echo $row['title']; ?></title>
</head>
<body>

<h1><?php echo $row['title']; ?></h1>

<img src="<?php echo $row['image']; ?>" width="400">

<p>
<b>Category:</b>
<?php echo $row['category']; ?>
</p>

<p>
<b>Date:</b>
<?php echo $row['created_at']; ?>
</p>

<hr>

<p>
<?php echo $row['content']; ?>
</p>

<br><br>

<a href="index.php">← Back to All Blogs</a>

</body>
</html>