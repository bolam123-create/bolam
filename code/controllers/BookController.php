<?php
class BookController{
    public $book;
    public $author;

    public function __construct(){
        $this->book = new Book();
        $this->author = new Author();
    }

    public function list(){
        $data = $this->book->all();
      
        require_once "./views/list.php";
        
    }

    public function create(){
        $authors = $this->author->all();

        if (!empty($_POST)) {
            $dest = 'image/' .basename($_FILES['cover_image']['name']);
            $temp = $_FILES['cover_image']['tmp_name'];
            move_uploaded_file($temp, $dest);
            $cover_image = $dest;
            $this->book->insert($_POST['title'],$cover_image,$_POST['author_id'],$_POST['publisher'] , $_POST['publish_date'] );
            header('Location: '.BASE_URL . '?act=list-book');
        }
        require_once "./views/create.php";
    }


    public function delete($id){
        $this->book->delete($id);

        header("location". BASE_URL ."?act=list-book");
        exit();

    }





    
}

?>