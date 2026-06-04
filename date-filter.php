<?php

include("db.php");

$date = $_POST['date'];

$query = "SELECT * FROM blogs
WHERE DATE(created_at)='$date'";

$result = mysqli_query($conn,$query);

while($row=mysqli_fetch_assoc($result))
{
?>

<div class="blog-card">

<h2><?php echo $row['title']; ?></h2>

<img src="<?php echo $row['image']; ?>" width="250">

<p><?php echo $row['short_desc']; ?></p>

<p>
<b>Category:</b>
<?php echo $row['category']; ?>
</p>

<a class="read-more"
href="blog.php?id=<?php echo $row['id']; ?>">
Read More
</a>

</div>

<?php
}
?>