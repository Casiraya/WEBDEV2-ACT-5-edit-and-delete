<?php
require_once "../classes/book.php";
$bookObj = new Books();

$books = [];
if (!empty($_GET["search"])) {
    $books = $bookObj->searchBooks($_GET["search"]);
} elseif (!empty($_GET["genre"])) {
    $books = $bookObj->filterByGenre($_GET["genre"]);
} else {
    $books = $bookObj->viewBooks();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Book List</title>
</head>
<body>
    <h1>Book List</h1>
    <button><a href="addbook.php">Add Book</a></button>

  
    <?php if (!empty($_GET["msg"])): ?>
        <p style="color:green;">
            <?= htmlspecialchars($_GET["msg"]) === "added" ? " Book added successfully!" : "" ?>
            <?= htmlspecialchars($_GET["msg"]) === "updated" ? " Book updated successfully!" : "" ?>
            <?= htmlspecialchars($_GET["msg"]) === "deleted" ? " Book deleted successfully!" : "" ?>
        </p>
    <?php elseif (!empty($_GET["error"])): ?>
        <p style="color:red;"> <?= htmlspecialchars($_GET["error"]) ?></p>
    <?php endif; ?>


    <form method="get">
        <input type="text" name="search" placeholder="Search books..." 
               value="<?= htmlspecialchars($_GET["search"] ?? "") ?>">

        <select name="genre">
            <option value="">--Filter by Genre--</option>
            <option value="history" <?= (($_GET["genre"] ?? "") === "history") ? "selected" : "" ?>>History</option>
            <option value="science" <?= (($_GET["genre"] ?? "") === "science") ? "selected" : "" ?>>Science</option>
            <option value="fiction" <?= (($_GET["genre"] ?? "") === "fiction") ? "selected" : "" ?>>Fiction</option>
        </select>

        <button type="submit">Apply</button>
    </form>


    <table border="1" cellpadding="5" cellspacing="0">
        <tr>
            <th>No.</th>
            <th>Title</th>
            <th>Author</th>
            <th>Genre</th>
            <th>Publication Year</th>
            <th>Action</th>
        </tr>
        <?php if (!empty($books)): ?>
            <?php foreach ($books as $index => $book): ?>
                <tr>
                    <td><?= $index + 1 ?></td>
                    <td><?= htmlspecialchars($book["title"]) ?></td>
                    <td><?= htmlspecialchars($book["author"]) ?></td>
                    <td><?= htmlspecialchars($book["genre"]) ?></td>
                    <td><?= htmlspecialchars($book["publicationyear"]) ?></td>
                    <td>
                        <a href="editbook.php?id=<?= $book["id"] ?>">Edit</a> | 
                        <a href="deletebook.php?id=<?= $book["id"] ?>" 
                           onclick="return confirm('Are you sure you want to delete <?= htmlspecialchars($book['title']) ?>?')">
                           Delete
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="6">No books found.</td></tr>
        <?php endif; ?>
    </table>
</body>
</html>
