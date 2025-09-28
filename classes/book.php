<?php
require_once "database.php";

class Books extends Database {
    public $title;
    public $author;
    public $genre;
    public $publicationyear;

   
    public function addBook() {
        $sql = "INSERT INTO books (title, author, genre, publicationyear) 
                VALUES (:title, :author, :genre, :publicationyear)";
        $stmt = $this->connect()->prepare($sql);
        return $stmt->execute([
            ":title" => $this->title,
            ":author" => $this->author,
            ":genre" => $this->genre,
            ":publicationyear" => $this->publicationyear
        ]);
    }


    public function viewBooks() {
        $sql = "SELECT * FROM books ORDER BY id DESC";
        $stmt = $this->connect()->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

  
    public function fetchBook($id) {
        $sql = "SELECT * FROM books WHERE id = :id";
        $stmt = $this->connect()->prepare($sql);
        $stmt->execute([":id" => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

  
    public function editBook($id) {
        $sql = "UPDATE books 
                SET title = :title, author = :author, genre = :genre, publicationyear = :publicationyear 
                WHERE id = :id";
        $stmt = $this->connect()->prepare($sql);
        return $stmt->execute([
            ":title" => $this->title,
            ":author" => $this->author,
            ":genre" => $this->genre,
            ":publicationyear" => $this->publicationyear,
            ":id" => $id
        ]);
    }


    public function deleteBook($id) {
        $sql = "DELETE FROM books WHERE id = :id";
        $stmt = $this->connect()->prepare($sql);
        return $stmt->execute([":id" => $id]);
    }


    public function searchBooks($keyword) {
        $sql = "SELECT * FROM books 
                WHERE title LIKE :kw OR author LIKE :kw OR genre LIKE :kw 
                ORDER BY title ASC";
        $stmt = $this->connect()->prepare($sql);
        $stmt->execute([":kw" => "%$keyword%"]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function filterByGenre($genre) {
        $sql = "SELECT * FROM books WHERE genre = :genre ORDER BY title ASC";
        $stmt = $this->connect()->prepare($sql);
        $stmt->execute([":genre" => $genre]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
