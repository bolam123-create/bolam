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
    public function delete($id){
        $this->modelStudent->delete($id);
        header("Location: " . BASE_URL_ADMIN . "?act=list-student");
        exit();
    }
    public function create()
{
    if (!empty($_POST)) {
        $image = '';
        if (!empty($_FILES['image']['name'])) {
            $dest = 'img/' . basename($_FILES['image']['name']);
            $temp = $_FILES['image']['tmp_name'];
            move_uploaded_file($temp, $dest);
            $image = $dest;
        }

        $this->modelStudent->create(
            $_POST['name'],
            $image,
            $_POST['msv'],
            $_POST['date'],
            $_POST['phone'],
            $_POST['email'],
            $_POST['job_id'],
            $_POST['home']
        );

        header("Location: " . BASE_URL_ADMIN . "?act=list-student");
        exit();
    }

    require_once "./views/student/create.php";
}

    public function edit($id)
{
    if (!empty($_POST)) {
        $student = $this->modelStudent->find($id);
        if (!$student) {
            debug("404 - Không tìm thấy học sinh");
        }

        $image = $student['image'];
        if (!empty($_FILES['image']['name'])) {
            $dest = 'img/' . basename($_FILES['image']['name']);
            $temp = $_FILES['image']['tmp_name'];
            move_uploaded_file($temp, $dest);
            $image = $dest;
        }

        $this->modelStudent->update(
            $id,
            $_POST['name'],
            $image,
            $_POST['msv'],
            $_POST['date'],
            $_POST['phone'],
            $_POST['email'],
            $_POST['job_id'],
            $_POST['home']
        );

        header("Location: " . BASE_URL_ADMIN . "?act=list-student");
        exit();
    }

    $student = $this->modelStudent->find($id);
    if (empty($student)) {
        debug("404 - Không tìm thấy học sinh");
    }

    require_once "./views/student/edit.php";
}


}

?>