<?php

// Kelas Induk
abstract class BangunDatar {
    abstract public function luas();
    abstract public function keliling();
}

// Kelas Persegi
class Persegi extends BangunDatar {
    private $sisi;

    public function __construct($sisi) {
        $this->sisi = $sisi;
    }

    public function luas() {
        return $this->sisi * $this->sisi;
    }

    public function keliling() {
        return 4 * $this->sisi;
    }
}

// Kelas Lingkaran
class Lingkaran extends BangunDatar {
    private $r;

    public function __construct($r) {
        $this->r = $r;
    }

    public function luas() {
        return pi() * pow($this->r, 2);
    }

    public function keliling() {
        return 2 * pi() * $this->r;
    }
}

// Kelas Persegi Panjang
class PersegiPanjang extends BangunDatar {
    private $panjang;
    private $lebar;

    public function __construct($panjang, $lebar) {
        $this->panjang = $panjang;
        $this->lebar = $lebar;
    }

    public function luas() {
        return $this->panjang * $this->lebar;
    }

    public function keliling() {
        return 2 * ($this->panjang + $this->lebar);
    }
}

// Kelas Segitiga
class Segitiga extends BangunDatar {
    private $alas;
    private $tinggi;

    public function __construct($alas, $tinggi) {
        $this->alas = $alas;
        $this->tinggi = $tinggi;
    }

    public function luas() {
        return 0.5 * $this->alas * $this->tinggi;
    }

    public function keliling() {
        $sisiMiring = sqrt(pow($this->tinggi, 2) + pow($this->alas / 2, 2));
        return $this->alas + 2 * $sisiMiring;
    }
}

// Kelas Main (diletakkan paling bawah)
class Main {
    public function main() {
        echo "=== HITUNG BANGUN DATAR ===<br><br>";

        $persegi = new Persegi(5);
        echo "Persegi:<br>";
        echo "Luas     : " . $persegi->luas() . "<br>";
        echo "Keliling : " . $persegi->keliling() . "<br><br>";

        $lingkaran = new Lingkaran(7);
        echo "Lingkaran:<br>";
        echo "Luas     : " . number_format($lingkaran->luas(), 2) . "<br>";
        echo "Keliling : " . number_format($lingkaran->keliling(), 2) . "<br><br>";

        $persegiPanjang = new PersegiPanjang(10, 4);
        echo "Persegi Panjang:<br>";
        echo "Luas     : " . $persegiPanjang->luas() . "<br>";
        echo "Keliling : " . $persegiPanjang->keliling() . "<br><br>";

        $segitiga = new Segitiga(6, 4);
        echo "Segitiga:<br>";
        echo "Luas     : " . $segitiga->luas() . "<br>";
        echo "Keliling : " . number_format($segitiga->keliling(), 2) . "<br>";
    }
}

// Jalankan program
$program = new Main();
$program->main();

?>
