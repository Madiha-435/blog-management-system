<?php

include("db.php");

$category = $_POST['category'];

if($category == "All")
{
    $query = "SELECT * FROM blogs";
}
else
{
    $query = "SELECT * FROM blogs WHERE category='$category'";
}

$result = mysqli_query($conn, $query);

while($row = mysqli_fetch_assoc($result))
{
?>

<hr>

<h2><?php echo $row['title']; ?></h2>

<img src="<?php echo $row['image']; ?>" width="250">

<p>
<?php echo $row['short_desc']; ?>
</p>

<p>
Category:
<?php echo $row['category']; ?>
</p>

<a href="blog.php?id=<?php echo $row['id']; ?>">
Read More
</a>

<?php
}
?>