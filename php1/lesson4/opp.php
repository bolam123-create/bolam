<?php 
class TaiKhoanNganHang{
    private $soDu;

    public function __construct($soDuBanDau){
        $this-> soDu = $soDuBanDau;
    }

    public function guitien($soTien){
        if ($soTien > 0 ) {
            $this-> soDu += $soTien;
        }
    }
    public function laySoDu(){
        return $this -> soDu;
    }
}

$taiKhoan = new TaiKhoanNganHang(soDuBanDau: 10000);
$taiKhoan -> guitien(soTien:50000);
echo $taiKhoan -> laySoDu();

?>