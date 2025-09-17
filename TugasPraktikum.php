<?php

// Class induk
class Employee {
    public $nama;
    public $gaji;
    public $lamaKerja;

    public function __construct($nama, $gaji, $lamaKerja) {
        $this->nama = $nama;
        $this->gaji = $gaji;
        $this->lamaKerja = $lamaKerja;
    }

    public function hitungGaji() {
        //ini hanya menghitung gaji biasa tanpa bonus
        return $this->gaji;
    }

    public function info() {
        echo "Nama: $this->nama, Gaji: Rp " . $this->hitungGaji() . "<br>";
    }
}

// Programmer - inheritance + overriding
class Programmer extends Employee {

    public function hitungGaji() {
        $bonus = 0;

        if ($this->lamaKerja >= 1 && $this->lamaKerja <= 10) {
            $bonus = 0.01 * $this->lamaKerja;
        } elseif ($this->lamaKerja > 10) {
            $bonus = 0.02 * $this->lamaKerja;
        }

        return $this->gaji + ($this->gaji * $bonus);
    }
}

// Direktur - inheritance + overriding
class Direktur extends Employee {

    public function hitungGaji() {
        $bonus = 0.5 * $this->lamaKerja;
        $tunjangan = 0.1 * $this->lamaKerja;

        return $this->gaji + ($this->gaji * $bonus) + ($this->gaji * $tunjangan);
    }
}

// Pegawai Mingguan - inheritance + tambahan logika
class PegawaiMingguan extends Employee {
    public $hargaBarang;
    public $stock;
    public $terjual;

    public function __construct($nama, $gaji, $lamaKerja, $hargaBarang, $stock, $terjual) {
        parent::__construct($nama, $gaji, $lamaKerja);
        $this->hargaBarang = $hargaBarang;
        $this->stock = $stock;
        $this->terjual = $terjual;
    }

    public function hitungGaji() {
        if ($this->terjual >= 0.7 * $this->stock) {
            $bonus = 0.10 * $this->hargaBarang * $this->terjual;
        } else {
            $bonus = 0.03 * $this->hargaBarang * $this->terjual;
        }

        return $this->gaji + $bonus;
    }
}



$employee1 = new Employee("Irwan", 5000000, 0.5);
$employee1->info();

$programmer1 = new Programmer("Andi", 6000000, 5);
$programmer1->info();

$programmer2 = new Programmer("Budi", 6000000, 12);
$programmer2->info();

$dir1 = new Direktur("Santi", 10000000, 5);
$dir1->info();

$pm1 = new PegawaiMingguan("Dewi", 2000000, 2, 50000, 100, 80);
$pm1->info();

$pm2 = new PegawaiMingguan("Wawan", 2000000, 2, 50000, 100, 50);
$pm2->info();
?>