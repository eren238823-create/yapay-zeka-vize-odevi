import sys

# Windows'un Türkçe karakterleri ve Emojileri (📌, 🟢) hata vermeden okuyabilmesi için UTF-8 ayarı yapıyoruz
sys.stdout.reconfigure(encoding='utf-8')

# WAMP sunucusunun kilitli paketleri görebilmesi için ona özel yol
sys.path.append(r"C:\Users\EXCALIBUR\AppData\Roaming\Python\Python314\site-packages")

import pandas as pd
import joblib

try:
    dosya_yolu = sys.argv[1]
    
    model = joblib.load('ids_modeli.pkl')
    
    veri = pd.read_csv(dosya_yolu, header=None)
    toplam_satir = len(veri)
    
    print(f"<div class='alert alert-info'><strong>Analiz Edilen Ağ Paketi Sayısı:</strong> {toplam_satir}</div>")
    
    print("<h5>📌 Sistem Analiz Raporu:</h5>")
    print("<ul class='list-group mb-3'>")
    
    if 41 in veri.columns:
        saldiri_sayisi = len(veri[veri[41] != 'normal'])
        normal_sayisi = len(veri[veri[41] == 'normal'])
        
        print(f"<li class='list-group-item list-group-item-success'>🟢 Güvenli (Normal) Ağ Trafiği: <b>{normal_sayisi}</b></li>")
        print(f"<li class='list-group-item list-group-item-danger'>🔴 Tespit Edilen Siber Saldırı (Anomali): <b>{saldiri_sayisi}</b></li>")
        
        if saldiri_sayisi > 0:
            print("<div class='alert alert-danger mt-3'><b>🛡️ SİSTEM UYARISI:</b> Ağ trafiğinde zararlı aktivite ve saldırı girişimi tespit edildi! Güvenlik protokollerini devreye alın.</div>")
        else:
            print("<div class='alert alert-success mt-3'><b>✅ SİSTEM UYARISI:</b> Ağ trafiğiniz tamamen güvenli. Herhangi bir sızma girişimi tespit edilmedi.</div>")
    else:
        print("<li class='list-group-item list-group-item-warning'>Yüklenen dosya desteklenen IDS ağ trafiği formatında değil.</li>")
        
    print("</ul>")

except Exception as e:
    print(f"<div class='alert alert-danger'>Analiz sırasında bir hata oluştu: {str(e)}</div>")