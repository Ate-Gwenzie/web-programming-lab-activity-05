<?php
require_once "../classes/book.php";
$bookObj = new Book();

$book = [];
$errors = [];

if ($_SERVER["REQUEST_METHOD"] == "GET") {
    if (isset($_GET["id"]) && is_numeric($_GET["id"])) {
        $bid = intval($_GET["id"]);
        $book = $bookObj->fetchBook($bid);
        if (!$book) {
            echo "<a href='viewBook.php'>View Book</a>";
            exit("No book found");
        }
    } else {
        echo "<a href='viewBook.php'>View Book</a>";
        exit("No book found");
    }
} elseif ($_SERVER["REQUEST_METHOD"] == "POST") {
    $bid = isset($_POST["id"]) ? intval($_POST["id"]) : null;

    $book["title"] = trim(htmlspecialchars($_POST["title"]));
    $book["author"] = trim(htmlspecialchars($_POST["author"]));
    $book["genre"] = trim(htmlspecialchars($_POST["genre"]));
    $book["publication_year"] = trim(htmlspecialchars($_POST["publication_year"]));

    if (empty($book["title"])) {
        $errors["title"] = "Title is needed";
    }
    if (empty($book["author"])) {
        $errors["author"] = "Author name is needed";
    }
    if (empty($book["genre"])) {
        $errors["genre"] = "Please select a Genre";
    }
    if (empty($book["publication_year"])) {
        $errors["publication_year"] = "Publication Year is needed";
    } elseif (!is_numeric($book["publication_year"]) || $book["publication_year"] >= 2026) {
        $errors["publication_year"] = "Year must be in the past, not present or future";
    }

    if (empty(array_filter($errors))) {
        $bookObj->title = $book["title"];
        $bookObj->author = $book["author"];
        $bookObj->genre = $book["genre"];
        $bookObj->publication_year = $book["publication_year"];

        if ($bookObj->editBook($bid)) {
            header("Location: viewBook.php");
            exit();
        } else {
            echo "Error updating book.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Book</title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            margin: 0;
            padding: 0;
            background: #c9add8ff;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }
        h1 {
            color: #601a6cff;
            text-align: center;
            margin-top: 30px;
        }
        form {
            background: #fff;
            width: 100%;
            max-width: 450px;
            margin: 30px auto 0 auto;
            padding: 30px 30px 20px 30px;
            border-radius: 8px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.08);
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        label {
            display: block;
            width: 100%;
            margin-bottom: 5px;
            text-align: left;
        }
        span, .error {
            color: red;
            margin: 0;
        }
        .error {
            font-size: 0.9em;
            width: 100%;
            text-align: left;
            margin-bottom: 8px;
        }
        input, select {
            width: 100%;
            padding: 10px;
            margin-top: 4px;
            margin-bottom: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
            font-size: 1em;
        }
        input[type="submit"] {
            width: 30%;
            background-color: #a343b7ff;
            color: white;
            border: none;
            cursor: pointer;
            padding: 10px 0;
            border-radius: 4px;
            font-size: 1em;
            margin-top: 10px;
            transition: background 0.2s;
        }
        input[type="submit"]:hover {
            background-color: #5f1f6cff;
        }
        a {
            text-decoration: none;
            color: black;
            margin: 5px;
            padding: 1px;
        }
    </style>
</head>
<body>
    <h1>Edit Book</h1>
    <form action="" method="POST">
        <input type="hidden" name="id" value="<?= htmlspecialchars($book["id"] ?? "") ?>">
        <label>Field with <span>*</span> are required to be inputted.</label><br>

        <label for="title">Book Title <span>*</span></label>
        <input type="text" name="title" id="title" value="<?= htmlspecialchars($book["title"] ?? "") ?>">
        <p class="error"><?= $errors["title"] ?? ""; ?></p>
        <br>
        
        <label for="author">Name of Author <span>*</span></label>
        <input type="text" name="author" id="author" value="<?= htmlspecialchars($book["author"] ?? "") ?>">
        <p class="error"><?= $errors["author"] ?? ""; ?></p>
        <br>

        <label for="genre">Genre <span>*</span></label>
        <select name="genre" id="genre">
           <option value="">Select Genre</option>
           <option value="History" <?= (isset($book["genre"]) && $book["genre"]=="History")?"selected":"" ?>>History</option>
           <option value="Science" <?= (isset($book["genre"]) && $book["genre"]=="Science")?"selected":"" ?>>Science</option>
           <option value="Fiction" <?= (isset($book["genre"]) && $book["genre"]=="Fiction")?"selected":"" ?>>Fiction</option>
        </select>
        <p class="error"><?= $errors["genre"] ?? ""; ?></p><br>

        <label for="publication_year">Publication Year <span>*</span></label>
        <input type="number" name="publication_year" id="publication_year" value="<?= htmlspecialchars($book["publication_year"] ?? "") ?>">
        <p class="error"><?= $errors["publication_year"] ?? ""; ?></p>
        <br>
        <input type="submit" value="Update Book">
    </form>
</body>
</html>