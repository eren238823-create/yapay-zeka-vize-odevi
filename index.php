<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yapay Zeka IDS Paneli</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f4f6f9; }
        .card { border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); border: none; }
    </style>
</head>
<body>

    <nav class="navbar navbar-dark bg-dark">
        <div class="container">
            <span class="navbar-brand mb-0 h1">🛡️ Ağ Saldırısı Tespit Sistemi (IDS)</span>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Ağ Trafiği Analizi</h5>
                    </div>
                    <div class="card-body">
                        <p class="text-muted">
                            Lütfen incelemek istediğiniz ağ trafiği veri dosyasını yükleyin. 
                            Yapay zeka modelimiz bu veriyi analiz edecek ve herhangi bir saldırı (DoS, Probe vb.) olup olmadığını tespit edecektir.
                        </p>
                        
                        <form action="analiz.php" method="POST" enctype="multipart/form-data">
                            <div class="mb-4">
                                <label for="ag_verisi" class="form-label fw-bold">Test Verisi (CSV veya TXT):</label>
                                <input class="form-control" type="file" id="ag_verisi" name="ag_verisi" required>
                            </div>
                            <button type="submit" class="btn btn-success w-100 fw-bold">Veriyi Yükle ve Analizi Başlat</button>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>

</body>
</html>