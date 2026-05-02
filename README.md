# Gelir-Gider Takip Uygulamasi

Basit ve kullanici dostu bir gelir-gider takip uygulamasi. PHP, MySQL ve modern web teknolojileri ile gelistirilmistir.

![Gelir Gider Uygulamasi](assets/images/preview.png)

## Ozellikler

- **Kullanici Yonetimi** - Kayit olma, giris yapma, profil yonetimi
- **Gelir/Gider Takibi** - Islemleri ekleme, duzenleme, silme
- **Kategoriler** - Hazir gelir ve gider kategorileri
- **Dashboard** - Aylik ozet, grafikler ve istatistikler
- **Notlar** - Kisisel notlar tutma
- **Soft Delete** - Guvenli silme (geri alinabilir)
- **Responsive** - Mobil uyumlu tasarim

## Kurulum

### 1. Gereksinimler

- XAMPP / WAMP / MAMP (PHP 7.4+)
- MySQL / MariaDB
- Modern bir web tarayici

### 2. Dosyalari Yukleme

Proje klasorunu XAMPP'nin `htdocs` klasorune kopyalayin:

```
c:\xampp\htdocs\gelir gider\
```

### 3. Veritabani Kurulumu

Tarayicinizda asagidaki URL'yi acin:

```
http://localhost/gelir%20gider/install.php
```

**"Veritabanini Kur"** butonuna tiklayin. Kurulum otomatik olarak:
- `gelir_gider` veritabanini olusturur
- Gerekli tablolari hazirlar
- Varsayilan kategorileri ekler

### 4. Uygulamaya Giris

Kurulum tamamlandiktan sonra:

```
http://localhost/gelir%20gider/
```

## Proje Yapisi

```
gelir gider/
├── assets/                 # CSS, JS, resimler
│   ├── css/
│   ├── js/
│   └── images/
├── includes/              # PHP modulleri
│   ├── db.php            # Veritabani baglantisi
│   ├── auth.php          # Kimlik dogrulama
│   ├── functions.php     # Yardimci fonksiyonlar
│   ├── transaction.php   # Islem yonetimi
│   ├── note.php          # Not yonetimi
│   └── profile.php       # Profil yonetimi
├── pages/                 # Sayfa bilesenleri
├── database.sql          # Veritabani semasi
├── install.php           # Kurulum scripti
└── index.php             # Ana sayfa (dashboard)
```

## Veritabani Yapisi

### Tablolar

| Tablo | Aciklama |
|-------|----------|
| `users` | Kullanici bilgileri |
| `transactions` | Gelir/gider islemleri |
| `notes` | Kullanici notlari |
| `categories` | Gelir/gider kategorileri |

### Varsayilan Kategoriler

**Gelir:** Maas, Freelance, Yatirim, Hediye, Diger Gelir

**Gider:** Yemek, Fatura, Ulasim, Alisveris, Saglik, Eglence, Egitim, Diger Gider

## Kullanim

1. **Kayit Ol** - Yeni hesap olusturun
2. **Giris Yap** - Hesabiniza giris yapin
3. **Islem Ekle** - Gelir veya gider ekleyin
4. **Dashboard** - Finansal ozetinizi gorun
5. **Notlar** - Kisisel notlarinizi tutun

## Guvenlik

- PDO prepared statements (SQL Injection korumasi)
- Password hashing (bcrypt)
- XSS korumasi (htmlspecialchars)
- CSRF korumasi (token bazli)
- Input validasyonu

## Teknolojiler

- **Backend:** PHP 7.4+, PDO
- **Database:** MySQL / MariaDB
- **Frontend:** HTML5, CSS3, JavaScript
- **Stil:** Font Awesome ikonlar
- **Mimari:** MVC benzeri yapida moduler kod

## Gelistirme

### Veritabani Baglantisi

`@includes/db.php:14-39`

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'gelir_gider');
define('DB_USER', 'root');
define('DB_PASS', '');
```

### Yeni Kategori Ekleme

`@database.sql:70-85`

Kategoriler tablosuna INSERT komutu ile yeni kategoriler ekleyebilirsiniz.

## Lisans

Bu proje acik kaynak ve ozgurce kullanilabilir.

## Iletisim

Sorular ve oneriler icin iletisime gecin.

---

**Hazirlayan:** Cascade AI Asistan
**Tarih:** Mayis 2026
