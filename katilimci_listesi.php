<?php
include("db.php");
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Tüm Tur Katılımcı Listesi</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f6f9; margin: 20px; }
        .container { max-width: 900px; margin: 0 auto; }
        .link { display: inline-block; margin-right: 15px; margin-bottom: 20px; text-decoration: none; color: #0056b3; font-weight: bold; }
        .tur-kart { background: white; border-left: 5px solid #28a745; padding: 15px; margin-bottom: 20px; border-radius: 6px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .tur-kart.iptal { border-left-color: #dc3545; }
        h3 { margin-top: 0; color: #333; }
        .durum-rozet { display: inline-block; padding: 3px 8px; border-radius: 4px; font-size: 12px; color: white; margin-left: 10px; }
        .durum-aktif { background-color: #28a745; }
        .durum-iptal { background-color: #dc3545; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #dee2e6; padding: 8px 12px; text-align: left; }
        th { background-color: #f8f9fa; }
        .no-data { color: #6c757d; font-style: italic; }
    </style>
</head>
<body>
<div class="container">
    <a href="index.php" class="link">&larr; Tur Takvimine Dön</a>
    <a href="iptal_listesi.php" class="link">Sadece İptal Edilenleri Gör</a>
    <h2>Tüm Tur Katılımcıları Listesi</h2>

    <?php
    // Veritabanındaki tüm turları getirir
    $turlar_query = $conn->query("SELECT * FROM turlar ORDER BY tarih ASC");

    while ($tur = $turlar_query->fetch_assoc()):
        $tur_id = isset($tur['ID']) ? $tur['ID'] : $tur['id'];
        $durum_sinif = ($tur['durum'] == 'Iptal') ? 'iptal' : 'aktif';
    ?>
        <div class="tur-kart <?= $durum_sinif ?>">
            <h3>
                <?= htmlspecialchars($tur['tur_adi']) ?> (Tarih: <?= $tur['tarih'] ?>)
                <span class="durum-rozet durum-<?= $durum_sinif ?>"><?= $tur['durum'] ?></span>
            </h3>
            
            <?php
            // İlgili tura ait tüm biletleri getirir
            $biletler_query = $conn->query("SELECT * FROM biletler WHERE tur_id = '$tur_id'");
            ?>

            <?php if ($biletler_query && $biletler_query->num_rows > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>Katılımcı Adı</th>
                            <th>E-posta</th>
                            <th>Bilet Adedi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($bilet = $biletler_query->fetch_assoc()): ?>
                            <tr>
                                <td><?= htmlspecialchars($bilet['musteri_ad']) ?></td>
                                <td><?= htmlspecialchars($bilet['musteri_email']) ?></td>
                                <td><?= $bilet['bilet_adedi'] ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p class="no-data">Bu tur için henüz bilet alan katılımcı bulunmuyor.</p>
            <?php endif; ?>
        </div>
    <?php endwhile; ?>
</div>
</body>
</html>