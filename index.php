<?php
// 1. Veritabanı bağlantı kodlarımızın bulunduğu db.php dosyasını bu sayfaya dahil eder.
include 'db.php';
// 2. Sayfada "Bilet Satın Al" butonuna basılıp basılmadığını (formun gönderilip gönderilmediğini) kontrol eder
if(isset($_POST['bilet_al']))
{
    // 3. Formdan gelen gizli tur_id değerini alır
    $tur_id = $_POST['tur_id'];
    $ad = $_POST['musteri_ad'];
    $email = $_POST['musteri_email'];
    $adet =$_POST['bilet_adedi'];
    // 4. Alınan bilgileri biletler tablosuna kaydetmek için SQL sorgusunu hazırlar
    $sql= "INSERT INTO biletler (tur_id,musteri_ad,musteri_email,bilet_adedi) VALUES ('$tur_id','$ad','$email','$adet')";
    // 8. SQL sorgusunu veritabanında çalıştırır
    if($conn->query($sql)){
        // 9. İşlem başarılıysa ekrana uyarı penceresi çıkarır ve sayfayı yeniler
        echo "<script>alert('Biletiniz başarıyla alındı!'); window.location.href='index.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="tr">
    <head>
        <!--Sayfa karakter kodlamasını Türçe karakterleri destekleyecek şekilde UTF-8 yapar -->
        <meta charset="UTF-8">
        <title>Cumalıkızık Turları - Tur Takvimi</title>
        <!-- Sayfanın düzenli görünmesi için temel CSS stilleri -->
         <style>
            body { font-family: Arial ,sans-serif; margin: 30px; background-color: #f4f4f9;}
            .tur-kart { background: #fff; border: 1px solid #ddd; padding: 20px; margin-bottom: 15px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
            .btn { background-color: #28a745; color: white; border: none; padding: 8px 15px; border-radius: 4px; cursor: pointer; }
            input { padding: 7px; margin-right: 5px; border: 1px solid #ccc; border-radius: 4px; }
            .link { display: inline-block; margin-top: 15px; color: #0056b3; font-weight: bold; }
        </style>
     </head>
<body>
<h1>Cumalıkızık Tur Takvimi</h1>

<?php 
// 10. Veritabanından sadece durumu 'Aktif' olan turları çeker
$result =$conn->query("SELECT * FROM turlar WHERE durum = 'Aktif'");
// 11. Aktif turlar bitene kadar her bir tur verisini tek tek döngüye alır.
while($tur = $result->fetch_assoc()):
?>
<!-- Her tur için bir kart kutusu oluşturur -->
 <div class="tur-kart">
    <!-- Turun adını basar -->
     <h3><?= $tur['tur_adi']?></h3>
    <!-- Turun tarihi, fiyatı, kontenjanını basar -->
    <p><strong>Tarih:</strong> <?= $tur['tarih'] ?> | <strong>Fiyat:</strong> <?= $tur['fiyat'] ?> TL | <strong>Kontenjan:</strong> <?= $tur['kontenjan'] ?></p>
    <!-- Bilet alımı için formu başlatır -->
            <form method="POST">
                <!-- Hangi tura bilet alındığını arka planda takip edebilmek için tur id'sini gizli input olarak gönderir -->
                <input type="hidden" name="tur_id" value="<?= $tur['ID'] ?>">
                
                <!-- Ad Soyad girdi alanı -->
                <input type="text" name="musteri_ad" placeholder="Adınız Soyadınız" required>
                
                <!-- E-posta girdi alanı -->
                <input type="email" name="musteri_email" placeholder="E-posta" required>
                
                <!-- Bilet adedi seçimi -->
                <input type="number" name="bilet_adedi" value="1" min="1" style="width: 50px;" required>
                
                <!-- Formu gönderen buton -->
                <button type="submit" name="bilet_al" class="btn">Bilet Satın Al</button>
            </form>
        </div>
    <?php endwhile; // Döngüyü kapatır ?>
    <div style="margin-top: 20px;">
    <a href="katilimci_listesi.php" class="link">Tüm Katılımcı Listesini Göster</a> | 
    <a href="iptal_listesi.php" class="link">İptal Edilen Turlar Listesini Göster</a>
</div>
</body>
</html>

   