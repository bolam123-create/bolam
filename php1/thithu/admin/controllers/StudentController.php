<?php  
class StudentController{
    public $modelStudent;
    public function __construct(){
        $this->modelStudent = new Student();
    }
    public function list(){
        $data = $this->modelStudent-> all();

        require_once "./views/student/list.php";
    }

      public function show($id)
    {
        $product = $this->modelStudent->find($id); 
        if (empty($product)) {
            debug("404");
        }
        require_once "./views/student/show.php";

    }

    public function create()
{
    if (!empty($_POST)) {
        $image = '';
        if (!empty($_FILES['thumbnail']['name'])) {
            $dest = 'img/' . basename($_FILES['thumbnail']['name']);
            $temp = $_FILES['thumbnail']['tmp_name'];
            move_uploaded_file($temp, $dest);
            $thumbnail = $dest;
        }

        $this->modelStudent->create(
            $_POST['name'],
            $thumbnail,
            $_POST['instructor_id'],
            $_POST['duration'],
            price: $_POST['price'],
        );

        header("Location: " . BASE_URL_ADMIN . "?act=list-student");
        exit();
    }

    require_once "./views/student/create.php";
}
}
?>