<?php
class chim{
    public function keu() :void{
         echo "chim keu chung chung";
    }
}
class chimse extends chim{
public function keu() :void{
    echo"chich chich ";
}
}
class vet extends chim{
    public function keu() :void{
        echo"meo meo";
    }
}
$chim = [new chimse(), new vet()];
foreach($chim as $item){
    $item -> keu();
}
?>