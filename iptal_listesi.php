 <!-- İptal edilen turlar sayfasına geçiş linki -->
    <a href="iptal_listesi.php" class="link">→ İptal Edilen Turlar ve Katılımcı Listesini Göster</a>
</body>
</html>

<?php 
// 1. Veritabanı bağlantı dosyasını dahil eder.
include 'db.php'; 
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>İptal Edilen Turlar</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; background-color: #f4f4f9; }
        .iptal-kart { background: #fff; border-left: 5px solid #dc3545; padding: 20px; margin-bottom: 20px; border-radius: 4px; }
        table { border-collapse: collapse; width: 100%; margin-top: 10px; background: #fff; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background-color: #f8f9fa; }
        .link { display: inline-block; margin-bottom: 15px; color: #0056b3; font-weight: bold; }
    </style>
</head>
<body>
    <!-- Ana tur takvimi sayfasına geri dönüş linki -->
    <a href="index.php" class="link">← Tur Takvimine Dön</a>
    
    <h1>İptal Edilen Tur Katılımcı Listesi</h1>

    <?php
    // 2. Veritabanından durumu 'Iptal' olan turları sorgular.
    $iptal_turlar = $conn->query("SELECT * FROM turlar WHERE durum = 'Iptal'");

    // 3. İptal edilen her bir tur için döngü başlatır.
    while($tur = $iptal_turlar->fetch_assoc()):
    ?>
        <div class="iptal-kart">
            <!-- İptal edilen turun adını ve tarihini başlığa basar -->
            <h2>İptal Edilen Tur: <?= $tur['tur_adi'] ?> (Tarih: <?= $tur['tarih'] ?>)</h2>
            
            <!-- Katılımcıların listeleneceği tabloyu başlatır -->
            <table>
                <tr>
                    <th>Katılımcı Adı</th>
                    <th>E-posta</th>
                    <th>Bilet Adedi</th>
                </tr>
                <?php
                // 4. O anki iptal edilen turun ID'sini alır.
                $tur_id = $tur['ID'];
                
                // 5. Biletler tablosundan bu tur ID'sine kayıtlı katılımcıları sorgular.
                $katilimcilar = $conn->query("SELECT * FROM biletler WHERE tur_id = '$tur_id'");
                
                // 6. Eğer bu tura kayıtlı en az 1 katılımcı varsa tablo satırlarını oluşturur.
                if ($katilimcilar->num_rows > 0):
                    while($k = $katilimcilar->fetch_assoc()):
                ?>
                    <tr>
                        <!-- Katılımcının ad soyad bilgisini basar -->
                        <td><?= $k['musteri_ad'] ?></td>
                        
                        <!-- Katılımcının e-posta bilgisini basar -->
                        <td><?= $k['musteri_email'] ?></td>
                        
                        <!-- Katılımcının aldığı bilet adedini basar -->
                        <td><?= $k['bilet_adedi'] ?></td>
                    </tr>
                <?php 
                    endwhile;
                else:
                // 7. İptal edilen tura henüz hiç bilet alınmamışsa gösterilecek mesaj.
                ?>
                    <tr><td colspan="3">Bu tur için bilet alan katılımcı bulunmuyor.</td></tr>
                <?php endif; ?>
            </table>
        </div>
    <?php endwhile; // İptal edilen turlar döngüsünü kapatır ?>
</body>
</html>
