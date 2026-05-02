<?php
/**
 * ============================================
 * Veritabani Kurulum Scripti
 * ============================================
 * Bu script ile veritabanini ve tablolari otomatik olusturabilirsiniz.
 * URL: http://localhost/gelir%20gider/install.php
 */

// Hata raporlamayi ac
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Veritabani ayarlari
define('DB_HOST', 'localhost');
define('DB_NAME', 'gelir_gider');
define('DB_USER', 'root');
define('DB_PASS', '');

$message = '';
$success = false;

if (isset($_POST['install'])) {
    try {
        // Once veritabanina baglan (dbname olmadan)
        $pdo = new PDO("mysql:host=" . DB_HOST, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]);
        
        // SQL dosyasini oku
        $sql = file_get_contents(__DIR__ . '/database.sql');
        
        if ($sql === false) {
            throw new Exception("database.sql dosyasi bulunamadi!");
        }
        
        // SQL komutlarini ayir ve calistir
        $statements = array_filter(array_map('trim', explode(';', $sql)));
        
        foreach ($statements as $statement) {
            if (!empty($statement)) {
                $pdo->exec($statement);
            }
        }
        
        $success = true;
        $message = "Veritabani ve tablolar basariyla olusturuldu! <br><br>
                   <strong>Simdi uygulamaya gidebilirsiniz:</strong><br>
                   <a href='index.php' style='color: #27ae60; font-size: 18px;'>Uygulamaya Git →</a>";
        
    } catch (PDOException $e) {
        $message = "HATA: " . $e->getMessage();
    } catch (Exception $e) {
        $message = "HATA: " . $e->getMessage();
    }
}

// Mevcut durumu kontrol et
try {
    $pdo_check = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
    $db_exists = true;
} catch (PDOException $e) {
    $db_exists = false;
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Veritabani Kurulumu - Gelir Gider</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        .container {
            background: white;
            border-radius: 20px;
            padding: 40px;
            max-width: 500px;
            width: 100%;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            text-align: center;
        }
        .icon {
            font-size: 64px;
            margin-bottom: 20px;
        }
        h1 {
            color: #333;
            margin-bottom: 10px;
            font-size: 28px;
        }
        .status {
            padding: 15px;
            border-radius: 10px;
            margin: 20px 0;
            font-weight: 500;
        }
        .status.success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .status.error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .status.info {
            background: #d1ecf1;
            color: #0c5460;
            border: 1px solid #bee5eb;
        }
        .btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 15px 40px;
            font-size: 18px;
            border-radius: 50px;
            cursor: pointer;
            transition: transform 0.3s, box-shadow 0.3s;
            text-decoration: none;
            display: inline-block;
        }
        .btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.4);
        }
        .info-box {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 20px;
            margin: 20px 0;
            text-align: left;
        }
        .info-box h3 {
            color: #667eea;
            margin-bottom: 10px;
        }
        .info-box ul {
            margin-left: 20px;
            color: #555;
        }
        .info-box li {
            margin: 5px 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <?php if ($success): ?>
            <div class="icon">✅</div>
            <h1>Kurulum Tamamlandi!</h1>
            <div class="status success"><?php echo $message; ?></div>
            
        <?php elseif ($db_exists): ?>
            <div class="icon">ℹ️</div>
            <h1>Veritabani Zaten Mevcut</h1>
            <div class="status info">
                <strong>gelir_gider</strong> veritabani zaten kurulu.<br>
                Uygulamaya gitmek icin asagidaki butona tiklayin.
            </div>
            <a href="index.php" class="btn">Uygulamaya Git →</a>
            
        <?php else: ?>
            <div class="icon">🗄️</div>
            <h1>Veritabani Kurulumu</h1>
            <p style="color: #666; margin-bottom: 20px;">
                Uygulamayi kullanmak icin once veritabanini kurmaniz gerekiyor.
            </p>
            
            <div class="info-box">
                <h3>📋 Kurulum Bilgisi</h3>
                <ul>
                    <li>Veritabani: <strong>gelir_gider</strong></li>
                    <li>Tablolar: users, transactions, notes, categories</li>
                    <li>Varsayilan kategoriler eklenecek</li>
                </ul>
            </div>
            
            <?php if ($message): ?>
                <div class="status error"><?php echo $message; ?></div>
            <?php endif; ?>
            
            <form method="POST">
                <button type="submit" name="install" class="btn">
                    Veritabanini Kur 🚀
                </button>
            </form>
        <?php endif; ?>
    </div>
</body>
</html>
