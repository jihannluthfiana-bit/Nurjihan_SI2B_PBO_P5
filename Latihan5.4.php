<?php
class Kendaraan {
    protected $merek;
    protected $harga;

    public function __construct($merek, $harga) {
        $this->merek = $merek;
        $this->harga = $harga;
    }

    public function getMerek() {
        return $this->merek;
    }

    public function getHarga() {
        return $this->harga;
    }
}

class Pesawat extends Kendaraan {
    private $tinggiMaks;
    private $kecepatanMaks;

    public function setTinggiMaks($tinggi) {
        $this->tinggiMaks = $tinggi;
    }

    public function setKecepatanMaks($kecepatan) {
        $this->kecepatanMaks = $kecepatan;
    }

    public function bacaTinggiMaks() {
        return $this->tinggiMaks;
    }

    public function bacaKecepatanMaks() {
        return $this->kecepatanMaks;
    }

    public function biayaOperasional() {
        $harga = $this->getHarga() * 1000000;
        $tinggi = $this->tinggiMaks;
        $kecepatan = $this->kecepatanMaks;

        if ($tinggi > 5000 && $kecepatan > 800) {
            return 0.30 * $harga;
        } elseif ($tinggi >= 3000 && $tinggi <= 5000 && $kecepatan >= 500 && $kecepatan <= 800) {
            return 0.20 * $harga;
        } elseif ($tinggi < 3000 && $kecepatan < 500) {
            return 0.10 * $harga;
        } else {
            return 0.05 * $harga;
        }
    }
}

// Data pesawat
$pesawat1 = new Pesawat("Boeing 737", 2000);
$pesawat1->setTinggiMaks(7500);
$pesawat1->setKecepatanMaks(650);

$pesawat2 = new Pesawat("Boeing 747", 3500);
$pesawat2->setTinggiMaks(5800);
$pesawat2->setKecepatanMaks(750);

$pesawat3 = new Pesawat("Cassa", 750);
$pesawat3->setTinggiMaks(3500);
$pesawat3->setKecepatanMaks(500);

// Output
$daftarPesawat = [$pesawat1, $pesawat2, $pesawat3];

foreach ($daftarPesawat as $p) {
    echo "Pesawat : {$p->getMerek()}<br>";
    echo "Harga   : Rp " . number_format($p->getHarga()*1000000,0,",",".") . "<br>";
    echo "Tinggi  : {$p->bacaTinggiMaks()} ft<br>";
    echo "Kecepatan : {$p->bacaKecepatanMaks()} km/jam<br>";
    echo "Biaya Operasional : Rp " . number_format($p->biayaOperasional(),0,",",".") . "<br>";
    echo "-----------------------------------<br>";
}

?>

