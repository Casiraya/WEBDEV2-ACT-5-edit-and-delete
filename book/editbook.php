<?php
require_once "../classes/book.php";
$bookObj = new Books();

$book = [];
$errors = [];

if (isset($_GET["id"])) {
    $id = (int)$_GET["id"];
    $book = $bookObj->fetchbook($id);
    if (!$book) {
        echo "<a href='viewbook.php'>Back to list</a>";
        exit(" Book not found");
    }
} else {
    header("Location: viewbook.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $book["title"] = trim($_POST["title"] ?? "");
    $book["author"] = trim($_POST["author"] ?? "");
    $book["genre"] = trim($_POST["genre"] ?? "");
    $book["publicationyear"] = trim($_POST["publicationyear"] ?? "");

 
    if ($book["title"] === "") $errors["title"] = "Title is required";
    if ($book["author"] === "") $errors["author"] = "Author is required";
    if ($book["genre"] === "") $errors["genre"] = "Please select a genre";

    if ($book["publicationyear"] === "") {
        $errors["publicationyear"] = "Publication year is required";
    } elseif (!ctype_digit($book["publicationyear"])) {
        $errors["publicationyear"] = "Publication year must be a number";
    } elseif ((int)$book["publicationyear"] < 1000 || (int)$book["publicationyear"] > (int)date("Y")) {
        $errors["publicationyear"] = "Enter a valid year between 1000 and " . date("Y");
    }


    if (empty($errors)) {
        $bookObj->title = $book["title"];
        $bookObj->author = $book["author"];
        $bookObj->genre = $book["genre"];
        $bookObj->publicationyear = $book["publicationyear"];

        if ($bookObj->editbook($id)) {
            header("Location: viewbook.php?msg=updated");
            exit;
        } else {
            echo " Failed to update book";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Edit Book</title>
<style>
  label { display:block; margin-top:8px; }
  .error { color:red; font-size:0.9em; }
</style>
</head>
<body>
  <h1>Edit Book</h1>
  <form method="post">
    <label for="title">Book Title *</label>
    <input type="text" name="title" id="title" value="<?= htmlspecialchars($book["title"] ?? "") ?>">
    <p class="error"><?= $errors["title"] ?? "" ?></p>

    <label for="author">Author *</label>
    <input type="text" name="author" id="author" value="<?= htmlspecialchars($book["author"] ?? "") ?>">
    <p class="error"><?= $errors["author"] ?? "" ?></p>

    <label for="genre">Genre *</label>
    <select name="genre" id="genre">
      <option value="">--SELECT--</option>
      <option value="history" <?= (($book["genre"] ?? "") === "history") ? "selected" : "" ?>>History</option>
      <option value="science" <?= (($book["genre"] ?? "") === "science") ? "selected" : "" ?>>Science</option>
      <option value="fiction" <?= (($book["genre"] ?? "") === "fiction") ? "selected" : "" ?>>Fiction</option>
    </select>
    <p class="error"><?= $errors["genre"] ?? "" ?></p>

    <label for="publicationyear">Publication Year *</label>
    <?php
      $currentYear = (int)date("Y");
      $earliestYear = 1900;
    ?>
    <select name="publicationyear" id="publicationyear">
      <option value="">--SELECT YEAR--</option>
      <?php for ($y = $currentYear; $y >= $earliestYear; $y--): ?>
        <option value="<?= $y ?>" <?= (($book["publicationyear"] ?? "") == (string)$y) ? "selected" : "" ?>><?= $y ?></option>
      <?php endfor; ?>
    </select>
    <p class="error"><?= $errors["publicationyear"] ?? "" ?></p>

    <br><br>
    <input type="submit" value="Update Book">
  </form>
</body>
</html>
