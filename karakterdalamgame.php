<?php
// 1. Kondisi positif
echo "1. Kondisi Positif <br>";
$hpkarakter = 90;
echo "HP Karakter : $hpkarakter <br>";
if ($hpkarakter > 80) {
    echo "Kondisi : Karakter Sangat Sehat <br>";
}

echo "<br><br>";
// 2. kondisi negatif
echo "2. Kondisi Negatif <br>";
$hpkarakter = 15;
echo "HP Karakter : $hpkarakter <br>";
if ($hpkarakter < 20) {
    echo "Kondisi : Karakter Sangat Kritis <br>";
}

echo "<br><br>"; 
// 3. dua kondisi
echo "3. Dua Kondisi <br>";
$status= "Mendekat";
echo "Status Musuh : $status <br>";
if ($status == "mendekat") {
    echo "Aksi : Karakter Menyerang <br>";
} else {
    echo "Aksi : Karakter Tetap Berjaga <br>";
}
 
echo "<br><br>";
// 4. lebih dari dua kondisi
echo "4. Lebih dari Dua Kondisi <br>";
$level = 25;
echo "Level Karakter : $level <br>";
if ($level >= 1 && $level <=10) {
    echo "Karakter Masih Pemula <br>";
} 
elseif ($level >=11 && $level <=20) {
    echo "Karakter Mulai Berkembang <br>";
}
elseif ($level >=21 && $level <=30) {
    echo "Karakter Cukup Kuat <br>";
}
elseif ($level >=31 && $level <=40) {
    echo "Karakter Sangat Kuat <br>";
}
elseif ($level >=41 && $level <=50) {
    echo "Karakter Termasuk Hero Elite <br>";
}
else {
    echo "Level Karakter Tidak dikenali <br>";
}

echo "<br><br>";
// 5. Kondisi Bersarang (Nested)
echo "5. Kondisi Bersarang  (Nested) <br>";
$jenismusuh = "Boss";
echo "Villain : $jenismusuh <br>";
$hpkarakter = 85;
echo "HP Karakter : $hpkarakter <br>";

if ($jenismusuh == "Monster") {
    if ($hpkarakter > 49) {
        echo "Karakter melawan Monster <br>";
    } else {
        echo "Karakter akan Bertahan <br>";
    }
} 
elseif ($jenismusuh == "Boss") {
    if ($hpkarakter > 79) {
        echo "Karakter Menyerang Boss dengan Skill Khusus <br>";
    } else {
        echo "Karakter Menghindar dan Menunggu Kesempatan <br>";
    }
} else {
    echo "Jenis Musuh Tidak dikenali <br>";
}

echo "<br><br>";
// 6. Kondisi dengan syarat DAN
echo "6. Kondisi dengan Syarat DAN <br>";
$hpkarakter = 50;
echo "HP Karakter : $hpkarakter <br>";
$stamina = 45;
echo "Stamina : $stamina <br>";

if ($hpkarakter > 70 && $stamina > 60) {
    echo "Karakter dapat Meggunakan Skill Ultimate <br> ";
} elseif ($hpkarakter < 70 && $stamina < 40) {
    echo "Karakter Harus Beristirahat <br>";
} elseif ($hpkarakter > 50 && $stamina < 30) {
    echo "Karakter hanya Bisa Menyerang Biasa <br>";
}
 else {
    echo "Karakter Bertarung secara Normal <br>";
}

echo "<br><br>";
// 7. Kondisi dengan syarat ATAU
echo "7. Kondisi dengan Syarat ATAU <br>";
$jumlahmusuh = 6;
echo "Jumlah Musuh : $jumlahmusuh <br>";
$hpkarakter = 25;
echo "HP Karakter : $hpkarakter <br>";

if ($hpkarakter <20  || $jumlahmusuh >5 ) {
    echo  "Karakter Harus Mundur dari Pertempuran <br>";
} elseif ($hpkarakter >80  || $jumlahmusuh == 1 ) {
    echo "Karakter akan Menyerang dengan Percaya Diri <br>";
} else {
    echo "Karakter akan Bertarung dengan Strategi Biasa <br>";
}