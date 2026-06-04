<?php

include("db.php");

$search = $_POST['search'];

$query = "SELECT * FROM blogs
WHERE title LIKE '%$search%'
OR category LIKE '%$search%'";

$result = mysqli_query($conn,$query);

while($row=mysqli_fetch_assoc($result))
{
?>

<hr>

<h2><?php echo $row['title']; ?></h2>

<img src="<?php echo $row['image']; ?>" width="250">

<p><?php echo $row['short_desc']; ?></p>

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