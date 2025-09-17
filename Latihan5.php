<?php

// Materi Inheritance, Overloading, Overriding

class Warung {
    public $namaBarang;
    public $harga;

    public function __construct($namaBarang, $harga) {
        $this->namaBarang = $namaBarang;
        $this->harga = $harga;
    }

    public function informasi() {
        echo "Barang: $this->namaBarang, Harga: Rp $this->harga<br>";
    }
}

class Warung2 extends Warung {
    public $exp;

    public function __construct($namaBarang, $harga, $exp) {
        parent::__construct($namaBarang, $harga);
        $this->exp = $exp;
    }

    // Overriding
    public function informasi() {
        echo "Barang: $this->namaBarang, Harga: Rp $this->harga, Kadaluarsa: $this->exp<br>";
    }
}

// Overloading
class Warung3 {
    public function __call($namaMethod, $x){
        if ($namaMethod == "total") {
            if (count($x) == 1) {
                return $x[0]; // harga saja
            } else if (count($x) == 2) {
                return $x[0] * $x[1]; // harga * jumlah
            } else {
                return 0;
            }
        }
    }
}

$Barang1 = new Warung("Susu Kotak", 6000);
$Barang1->informasi();

$Barang2 = new Warung2("Yogurt", 12000, "15-11-2025");
$Barang2->informasi();

$Barang3 = new Warung3();
echo "Harga Indomie : Rp " . $Barang3->total(4000) . "<br>";
echo "Harga Telur : Rp " . $Barang3->total(2000, 5) . "<br>";

?>
