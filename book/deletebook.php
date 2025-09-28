<?php
require_once "../classes/book.php";
$bookObj = new Books();

if ($_SERVER["REQUEST_METHOD"] === "GET") {
    if (isset($_GET["id"]) && is_numeric($_GET["id"])) {
        $pid = intval($_GET["id"]);
        $bookObj->deletebook($pid);
        header("Location: viewbook.php?msg=deleted");
        exit;
    } else {
        header("Location: viewbook.php?error=notfound");
        exit;
    }
} else {
    header("Location: viewbook.php");
    exit;
}
