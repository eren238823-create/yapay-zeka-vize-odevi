<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Analiz Sonucu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style> body { background-color: #f4f6f9; } </style>
</head>
<body>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-dark text-white">
                    <h5 class="mb-0">🔍 Yapay Zeka Analiz Durumu</h5>
                </div>
                <div class="card-body text-center p-5">

                    <?php
                    // Dosya yükleme işlemi (POST) yapıldı mı kontrol ediyoruz
                    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['ag_verisi'])) {
                        
                        $yuklenen_dosya = $_FILES['ag_verisi'];
                        $hedef_klasor = "yuklemeler/";

                        if (!file_exists($hedef_klasor)) {
                            mkdir($hedef_klasor, 0777, true);
                        }

                        $dosya_adi = basename($yuklenen_dosya['name']);
                        $hedef_yol = $hedef_klasor . $dosya_adi;

                        if (move_uploaded_file($yuklenen_dosya['tmp_name'], $hedef_yol)) {
                            echo "<h3 class='text-success mb-3'>Dosya Başarıyla Yüklendi! ✅</h3>";
                            echo "<p><strong>İncelenen Dosya:</strong> " . htmlspecialchars($dosya_adi) . "</p>";
                            echo "<hr class='my-4'>";
                            
                            // Python'ın bilgisayarındaki tam adresi
                            $python_yolu = "C:\\Users\\EXCALIBUR\\AppData\\Local\\Programs\\Python\\Python314\\python.exe";

                            // Python'ı çalıştırıyoruz (Siyah test kutusuna yarayan 2>&1 kodunu tamamen kaldırdık)
                            $komut = '"' . $python_yolu . '" tahmin.py ' . escapeshellarg($hedef_yol);
                            $analiz_sonucu = shell_exec($komut);

                            // Python'dan gelen o renkli, şık HTML raporunu doğrudan sayfanın içine basıyoruz
                            echo "<div class='text-start'>";
                            echo $analiz_sonucu;
                            echo "</div>";

                        } else {
                            echo "<h3 class='text-danger'>Dosya yüklenirken bir hata oluştu! ❌</h3>";
                        }
                    } else {
                        echo "<h3 class='text-danger'>Geçersiz işlem. Lütfen bir dosya yükleyin.</h3>";
                    }
                    ?>
                    
                    <hr class="mt-4">
                    <a href="index.php" class="btn btn-outline-secondary">Ana Sayfaya Dön</a>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>