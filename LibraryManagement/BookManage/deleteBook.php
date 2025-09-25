<?php
require_once "../classes/book.php";
$bookObj = new Book();

if ($_SERVER["REQUEST_METHOD"] == "GET") {
    $bid = isset($_GET["id"]) ? intval($_GET["id"]) : null;

    $bookObj->deleteBook($bid);
    header("Location: viewBook.php");
    exit();
}