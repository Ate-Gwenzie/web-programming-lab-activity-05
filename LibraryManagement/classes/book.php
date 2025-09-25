<?php
require_once "database.php";

class Book extends Database {
    public $id="";
    public $title="";
    public $author="";
    public $genre="";
    public $publication_year="";

    protected $db;

    public function __construct(){
        $this->db = new Database();
    }
    public function addBook(){
        $sql ="INSERT INTO books(title, author, genre, publication_year) VALUES (:title,:author,:genre,:publication_year)";
        $query =$this->db->connect()->prepare($sql);
        $query ->bindParam(":title",$this->title);
        $query ->bindParam(":author",$this->author);
        $query ->bindParam(":genre",$this->genre);
        $query ->bindParam(":publication_year",$this->publication_year);

        return $query->execute();

    }

     public function viewBook($search="") {
        $sql = "SELECT * FROM books WHERE title LIKE CONCAT('%', :search, '%') ORDER BY title ASC";
        $query = $this->db->connect()->prepare($sql);

        $query->bindParam(":search",$search);
        
        if ($query->execute()) {
            return $query->fetchAll();
        } else {
            return null;
        }
    }

    public function fetchBook($bid) {
        $sql = "SELECT * FROM books WHERE id= :id";
        $query = $this->db->connect()->prepare($sql);
        $query->bindParam(":id", $bid);
        
        if ($query->execute()) {
            return $query->fetch();
        } else {
            return null;
        }
    }

    public function editBook($bid){
        $sql ="UPDATE books  SET title=:title, author=:author, genre=:genre, publication_year=:publication_year WHERE id=:id";
        $query =$this->db->connect()->prepare($sql);

        $query ->bindParam(":title",$this->title);
        $query ->bindParam(":author",$this->author);
        $query ->bindParam(":genre",$this->genre);
        $query ->bindParam(":publication_year",$this->publication_year);
        $query ->bindParam(":id",$bid);

        return $query->execute();

    }

    public function deleteBook($bid) {

        $sql = "DELETE FROM books WHERE id= :id";

        $query = $this->db->connect()->prepare($sql);

        $query->bindParam(":id", $bid);
        
        return $query->execute();
    }
    
}
//var_dump($obj->addBook());
//var_dump($obj->fetchBook());