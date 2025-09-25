<?php

require_once "../classes/book.php";
$bookObj = new Book();

$search ="";
$genre="";
if($_SERVER["REQUEST_METHOD"]=="GET"){
    $search = isset($_GET["search"])? trim(htmlspecialchars($_GET["search"])) : "";
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        a{
            text-decoration: none;
            color: white;
            margin: 5px;
            padding: 1px;
        }
        body {
            font-family: Arial, Helvetica, sans-serif;
            margin: 0;
            padding: 0;
            background: #f8f8f8;
            flex-direction: column;
        }
        h1 {
            color: #601a6cff;
            text-align: center;
            margin-top: 30px;
        }
        table{
            margin:30px auto;
        } 
        th, td {
            border: 1px solid black;
            padding: 8px;
            text-align: left;
        }button {
            background-color: #a343b7ff;
            color: white;
            padding: 10px 10px;
            margin: 50px auto;
            display: block;
            border: 1px solid black;
            border-radius: 30px;
        }
        form {
            text-align: center;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <form method="GET">
    <h1>Book List</h1>
    <br>
    <label for="search_Book">Search Book</label>
    <input type="search" name="search" id="search" value="<?= $search ?>">
    <input type="submit" value="Search", style="background-color: #a343b7ff; color: white; border: 1px solid black; padding: 5px 10px; border-radius: 30px; cursor: pointer;">
    <br>
    <form>
    <table border="1", style="border-collapse: collapse; width: 40%;">
        <tr>
            <td>Book No.</td>
            <td>Book Title</td>
            <td>Author</td>
            <td>Genre</td>
            <td>Publication Year</td>
            <td>Action</td>
        </tr>
        <?php 
        $no =1;
        foreach($bookObj->viewBook($search) as $book){
            $message = "Confirm deleting book" .$book["title"]. "?";
        ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= $book["title"] ?></td>
            <td><?= $book["author"] ?></td>
            <td><?= $book["genre"] ?></td>
            <td><?= $book["publication_year"]?></td>
            <td>
             <a href="editBook.php?id=<?=$book['id']?>"style="color:green;">Edit</a>
             <a href="deleteBook.php?id=<?=$book['id']?>" onclick="return confirm('<?= $message ?>')" style="color: red;">Delete</a>
            </td>
        </tr>
        <?php
        }
        ?>
    </table>
     <br><br>
        <button><a href="addBook.php">Add Product</a></button>
</body>
</html>