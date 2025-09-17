<?php
class manusia {
    public $nama;
    public $umur;
    public $gender;

    function bicara() {
        echo "Selamat Datang";
    }

    function getInfo() {
        echo "Nama = " . $this->nama . "<br/>";
        echo "Umur = " . $this->umur . "<br/>";
        echo "JK = " . $this->gender . "<br/>";
    }
}

// class ayah
class ayah extends manusia {
    function pekerjaan() {
        echo "Pegawai Negeri Sipil";
    }
}

// class ibu
class ibu extends manusia {
    function pekerjaan() {
        echo "Ibu Rumah Tangga";
    }
}

// class anak
class anak extends manusia {
    function pekerjaan() {
        echo "Pelajar";
    }
}

// objek ayah
$objeAyah = new ayah();
$objeAyah->nama = "Budi";
$objeAyah->gender = "Laki-Laki";
$objeAyah->umur = "45";
echo "<b>Info Ayah</b><br/>";
$objeAyah->getInfo();
$objeAyah->pekerjaan();

echo "<br/><br/>";

// objek ibu
$objeIbu = new ibu();
$objeIbu->nama = "Dini";
$objeIbu->gender = "Perempuan";
$objeIbu->umur = "38";
echo "<b>Info Ibu</b><br/>";
$objeIbu->getInfo();
$objeIbu->pekerjaan();

echo "<br/><br/>";

// objek anak
$objeAnak = new anak();
$objeAnak->nama = "Ardi";
$objeAnak->gender = "Laki-Laki";
$objeAnak->umur = "15";
echo "<b>Info Anak</b><br/>";
$objeAnak->getInfo();
$objeAnak->pekerjaan();
?>
