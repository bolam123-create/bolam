<?php
class book{
    public $sach;

    public $gia;

    public $tacGia;

    public function __construct($sach,$gia,$tacGia){
        $this-> sach = $sach;
        $this-> gia = $gia;
        $this-> tacGia = $tacGia;
    }

    public function getDetail(){
        return "sach:  ($this->sach),Tác Giả: ($this->tacGia), Giá: ($this->gia)";
    }
}





















?>