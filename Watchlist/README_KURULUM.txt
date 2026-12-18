WATCHLIST - PHP + MYSQL
========================

GEREKSİNİMLER
- PHP 8.0+ (XAMPP PHP 8.3 uygundur)
- MySQL 8.0
- PHP eklentileri: PDO, pdo_mysql, curl, fileinfo

1) VERİTABANI
MySQL Workbench'te database.sql dosyasını root bağlantısıyla açıp tamamını çalıştırın. Eski watchlist veritabanınız silinmez; yeni watchlist_app veritabanı oluşturulur.
Bu dosya watchlist_app veritabanını ve 4 tabloyu oluşturur, 200 katalog kaydını ekler.

2) BAĞLANTI
config.php içinde:
$dbHost = '127.0.0.1';
$dbName = 'watchlist';
$dbUser = 'watchlist_user';
$dbPass = 'Watchlist2026!';
Satırlarını kendi MySQL kullanıcınıza göre ayarlayın.
TMDB Read Access Token değerini $tmdbToken satırına yazın. Tokeni GitHub'a yüklemeyin.

3) ÇALIŞTIRMA
VS Code terminalinde proje klasöründeyken:
C:\xampp\php\php.exe -S localhost:8000
Tarayıcıda:
http://localhost:8000

4) İLK ADMIN
Siteyi açtıktan sonra http://localhost:8000/setup_admin.php adresine gidin.
Kendi admin kullanıcı adınızı, e-postanızı ve güçlü şifrenizi belirleyin.
Admin oluşturulunca setup_admin.php dosyasını projeden SİLİN.

5) ÖZELLİKLER
- Üye kayıt/giriş/çıkış; password_hash/password_verify ve session
- Üye/admin rolleri; admin sayfası sunucu tarafında korunur
- İzleme listesi CRUD ve aynı içeriğin aynı kullanıcı tarafından ikinci kez eklenmesini engelleyen UNIQUE(user_id,content_id)
- Arama/film-dizi filtresi
- Yorum ekleme/güncelleme
- Profil düzenleme ve 1 MB MIME doğrulamalı avatar yükleme
- TMDB araması için api/tmdb_search.php

NOT
Bu paket yerel geliştirme içindir. Canlı hosting aşamasında config.php içindeki veritabanı bilgileri hosting panelindeki değerlerle değiştirilmelidir.
