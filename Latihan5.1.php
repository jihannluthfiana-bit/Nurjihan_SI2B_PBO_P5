<?php
// class induk
class manusia {
    public $nama_saya;

    function bernama($saya) {
        $this->nama_saya = $saya;
    }
}

class teman extends manusia {
    public $nama_teman;

    function bernamateman($teman) {
        $this->nama_teman = $teman;
    }
}

$objectteman = new teman;

$objectteman->bernama("Dika");
$objectteman->bernamateman("Andra");

echo "Nama Saya : " . $objectteman->nama_saya . "<br>";
echo "Nama Teman Saya : " . $objectteman->nama_teman;
?>
