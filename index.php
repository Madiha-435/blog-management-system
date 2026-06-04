<?php
include("db.php");

$result = mysqli_query($conn, "SELECT * FROM blogs");
?>

<!DOCTYPE html>
<html>
<head>
    <title>All Blogs</title>

    <style>

    body{
        font-family: Arial, sans-serif;
        max-width: 1000px;
        margin: auto;
        padding: 20px;
        background: #f5f5f5;
    }

    h1{
        text-align: center;
    }

    #search,
    #category,
    #dateFilter{
        width: 100%;
        padding: 12px;
        margin-bottom: 15px;
        border: 1px solid #ccc;
        border-radius: 5px;
    }

    .blog-card{
        background: white;
        padding: 15px;
        margin-bottom: 20px;
        border-radius: 10px;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }

    .blog-card img{
        width: 100%;
        max-width: 400px;
        height: auto;
        border-radius: 5px;
    }

    .read-more{
        display: inline-block;
        margin-top: 10px;
        background: blue;
        color: white;
        text-decoration: none;
        padding: 8px 15px;
        border-radius: 5px;
    }

    @media(max-width:768px){

        body{
            padding:10px;
        }

        h1{
            font-size:24px;
        }

    }

    </style>

</head>
<body>

<h1>All Blogs</h1>

<input type="text" id="search" placeholder="Search blogs...">

<label><b>Filter By Date</b></label>
<input type="date" id="dateFilter">

<label><b>Filter By Category</b></label>

<select id="category">
    <option value="All">All</option>
    <option value="Admit Card">Admit Card</option>
    <option value="Result">Result</option>
    <option value="Latest Jobs">Latest Jobs</option>
</select>

<div id="blogs">

<?php while($row = mysqli_fetch_assoc($result)) { ?>

<div class="blog-card">

<h2><?php echo $row['title']; ?></h2>

<img src="<?php echo $row['image']; ?>" alt="Blog Image">

<p>
<?php echo $row['short_desc']; ?>
</p>

<p>
<b>Category:</b>
<?php echo $row['category']; ?>
</p>

<p>
<b>Date:</b>
<?php echo date("d-m-Y", strtotime($row['created_at'])); ?>
</p>

<a class="read-more"
href="blog.php?id=<?php echo $row['id']; ?>">
Read More
</a>

</div>

<?php } ?>

</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script>

$(document).ready(function(){

    $("#category").change(function(){

        var category = $(this).val();

        $.ajax({
            url:"ajax-filter.php",
            type:"POST",
            data:{category:category},

            success:function(data){
                $("#blogs").html(data);
            }
        });

    });

    $("#search").keyup(function(){

        var search = $(this).val();

        $.ajax({
            url:"search.php",
            type:"POST",
            data:{search:search},

            success:function(data){
                $("#blogs").html(data);
            }
        });

    });

    $("#dateFilter").change(function(){

        var date = $(this).val();

        $.ajax({
            url:"date-filter.php",
            type:"POST",
            data:{date:date},

            success:function(data){
                $("#blogs").html(data);
            }
        });

    });

});

</script>

</body>
</html>