<?php
include("db.php");

$result = mysqli_query($conn, "SELECT * FROM blogs");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>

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
        color: #333;
    }

    .add-btn{
        display: inline-block;
        background: green;
        color: white;
        padding: 10px 15px;
        text-decoration: none;
        border-radius: 5px;
        margin-bottom: 20px;
    }

    table{
        width: 100%;
        border-collapse: collapse;
        background: white;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }

    th{
        background: #333;
        color: white;
    }

    th, td{
        padding: 12px;
        border: 1px solid #ddd;
        text-align: left;
    }

    .edit{
        color: blue;
        text-decoration: none;
        font-weight: bold;
    }

    .delete{
        color: red;
        text-decoration: none;
        font-weight: bold;
    }

    .view-site{
        display: inline-block;
        margin-top: 20px;
        text-decoration: none;
        color: green;
        font-weight: bold;
    }

    @media(max-width:768px){

        body{
            padding: 10px;
        }

        table{
            font-size: 14px;
        }

        th,td{
            padding: 8px;
        }

    }

    </style>

</head>
<body>

<h1>Admin Dashboard</h1>

<a class="add-btn" href="add-blog.php">
    Add New Blog
</a>

<table>

<tr>
    <th>ID</th>
    <th>Title</th>
    <th>Category</th>
    <th>Action</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)) { ?>

<tr>

    <td><?php echo $row['id']; ?></td>

    <td><?php echo $row['title']; ?></td>

    <td><?php echo $row['category']; ?></td>

    <td>

        <a class="edit"
        href="edit-blog.php?id=<?php echo $row['id']; ?>">
        Edit
        </a>

        |

        <a class="delete"
        href="delete-blog.php?id=<?php echo $row['id']; ?>"
        onclick="return confirm('Delete this blog?');">
        Delete
        </a>

    </td>

</tr>

<?php } ?>

</table>

<a class="view-site" href="index.php">
    View Website
</a>

</body>
</html>