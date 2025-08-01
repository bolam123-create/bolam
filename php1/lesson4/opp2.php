<?php
class dongvat
{
    public function keu(): void
    {
        echo 'động vật phát ra âm thanh\n';
    }
}
class cho extends dongvat
{
    public function keu(): void
    {
        echo "gau gau!\n";
    }
}
$concho = new cho();
$concho->keu();