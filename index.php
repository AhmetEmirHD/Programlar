<?php
/**
 * ============================================
 * Ana Sayfa (Landing Page)
 * ============================================
 */

require_once 'includes/functions.php';

// Zaten giris yapilmissa dashboard'a yonlendir
if (isset($_SESSION['user_id'])) {
    header('Location: pages/dashboard.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0, user-scalable=yes">
    <title>FinansApp - Gelir ve Giderlerinizi Kolayca Yonetin</title>
    <meta name="description" content="Gelir ve giderlerinizi takip edin, finansal hedeflerinize ulasin. Ucretsiz gelir-gider takip uygulamasi.">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="container">
            <a href="index.php" class="logo">
                <i class="fas fa-wallet"></i>
                <span>FinansApp</span>
            </a>
            
            <div class="nav-menu" id="navMenu">
                <a href="#features" class="nav-link">Ozellikler</a>
                <a href="#how-it-works" class="nav-link">Nasil Calisir?</a>
                <a href="#about" class="nav-link">Hakkimizda</a>
                <a href="pages/login.php" class="btn btn-outline">Giris Yap</a>
                <a href="pages/register.php" class="btn btn-primary">Kayit Ol</a>
            </div>
            
            <button class="nav-toggle" id="navToggle">
                <i class="fas fa-bars"></i>
            </button>
        </div>
    </nav>
    
    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <div class="hero-content">
                <h1 class="hero-title">
                    Gelir ve Giderlerinizi
                    <span class="gradient-text">Kolayca Yonetin</span>
                </h1>
                <p class="hero-description">
                    Finansal hayatinizi kontrol altina alin. Gelir ve giderlerinizi takip edin, 
                    harcamalarinizi analiz edin ve birikim hedeflerinize ulasin.
                </p>
                <div class="hero-buttons">
                    <a href="pages/register.php" class="btn btn-primary btn-lg">
                        <i class="fas fa-rocket"></i>
                        Hemen Baslayin
                    </a>
                    <a href="#features" class="btn btn-secondary btn-lg">
                        <i class="fas fa-play-circle"></i>
                        Daha Fazla Bilgi
                    </a>
                </div>
                <div class="hero-stats">
                    <div class="stat">
                        <span class="stat-number">10K+</span>
                        <span class="stat-label">Aktif Kullanici</span>
                    </div>
                    <div class="stat">
                        <span class="stat-number">1M+</span>
                        <span class="stat-label">Islem Kaydi</span>
                    </div>
                    <div class="stat">
                        <span class="stat-number">99%</span>
                        <span class="stat-label">Memnuniyet</span>
                    </div>
                </div>
            </div>
            <div class="hero-image">
                <div class="dashboard-preview">
                    <div class="preview-header">
                        <div class="preview-dots">
                            <span></span>
                            <span></span>
                            <span></span>
                        </div>
                        <span class="preview-title">Dashboard</span>
                    </div>
                    <div class="preview-content">
                        <div class="preview-stats">
                            <div class="preview-stat">
                                <span class="label">Toplam Gelir</span>
                                <span class="value income">+15,250 TL</span>
                            </div>
                            <div class="preview-stat">
                                <span class="label">Toplam Gider</span>
                                <span class="value expense">-8,450 TL</span>
                            </div>
                            <div class="preview-stat">
                                <span class="label">Net Bakiye</span>
                                <span class="value balance">6,800 TL</span>
                            </div>
                        </div>
                        <div class="preview-chart">
                            <div class="chart-bar" style="height: 60%"></div>
                            <div class="chart-bar" style="height: 80%"></div>
                            <div class="chart-bar" style="height: 45%"></div>
                            <div class="chart-bar" style="height: 90%"></div>
                            <div class="chart-bar" style="height: 70%"></div>
                            <div class="chart-bar" style="height: 55%"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="hero-shape"></div>
    </section>
    
    <!-- Features Section -->
    <section class="features" id="features">
        <div class="container">
            <div class="section-header">
                <span class="section-badge">Ozellikler</span>
                <h2 class="section-title">Neler Sunuyoruz?</h2>
                <p class="section-description">
                    Finansal yonetiminizi kolaylastiran tum araclar tek bir platformda
                </p>
            </div>
            
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-exchange-alt"></i>
                    </div>
                    <h3>Gelir & Gider Takibi</h3>
                    <p>Tum gelir ve giderlerinizi kolayca kaydedin ve kategorilere ayirin.</p>
                </div>
                
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-chart-pie"></i>
                    </div>
                    <h3>Grafik Analizi</h3>
                    <p>Gorsel grafiklerle harcama aliskanliklarinizi analiz edin.</p>
                </div>
                
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-tags"></i>
                    </div>
                    <h3>Kategori Sistemi</h3>
                    <p>Hazir kategoriler veya kendi olusturdugunuz kategorilerle organize edin.</p>
                </div>
                
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-sticky-note"></i>
                    </div>
                    <h3>Not Alma</h3>
                    <p>Islemlerinizle ilgili notlar alin, hatirlatmalar olusturun.</p>
                </div>
                
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h3>Guvenli Giris Sistemi</h3>
                    <p>Sifreleriniz guvenli bir sekilde saklanir, verileriniz korunur.</p>
                </div>
                
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-mobile-alt"></i>
                    </div>
                    <h3>Mobil Uyumlu</h3>
                    <p>Telefon, tablet veya bilgisayardan her yerden erisim.</p>
                </div>
            </div>
        </div>
    </section>
    
    <!-- How It Works -->
    <section class="how-it-works" id="how-it-works">
        <div class="container">
            <div class="section-header">
                <span class="section-badge">Nasil Calisir?</span>
                <h2 class="section-title">3 Adimda Baslayin</h2>
            </div>
            
            <div class="steps">
                <div class="step">
                    <div class="step-number">1</div>
                    <div class="step-content">
                        <h3>Hesap Olusturun</h3>
                        <p>Ucretsiz hesap olusturun ve uygulamaya erisim saglayin.</p>
                    </div>
                </div>
                
                <div class="step">
                    <div class="step-number">2</div>
                    <div class="step-content">
                        <h3>Islemlerinizi Ekleyin</h3>
                        <p>Gelir ve giderlerinizi kategorilere ayirarak kaydedin.</p>
                    </div>
                </div>
                
                <div class="step">
                    <div class="step-number">3</div>
                    <div class="step-content">
                        <h3>Analiz Edin</h3>
                        <p>Grafikler ve raporlarla finansal durumunuzu izleyin.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- CTA Section -->
    <section class="cta">
        <div class="container">
            <div class="cta-content">
                <h2>Finansal Ozgurluge Adim Atin</h2>
                <p>Hemen ucretsiz hesap olusturun ve gelir-giderlerinizi takip etmeye baslayin.</p>
                <a href="pages/register.php" class="btn btn-white btn-lg">
                    <i class="fas fa-user-plus"></i>
                    Ucretsiz Kayit Ol
                </a>
            </div>
        </div>
    </section>
    
    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-brand">
                    <a href="index.php" class="logo">
                        <i class="fas fa-wallet"></i>
                        <span>FinansApp</span>
                    </a>
                    <p>Gelir ve giderlerinizi kolayca yonetin, finansal hedeflerinize ulasin.</p>
                    <div class="social-links">
                        <a href="#" class="social-link"><i class="fab fa-facebook"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-linkedin"></i></a>
                    </div>
                </div>
                
                <div class="footer-links">
                    <h4>Hizli Baglantilar</h4>
                    <a href="pages/login.php">Giris Yap</a>
                    <a href="pages/register.php">Kayit Ol</a>
                    <a href="#features">Ozellikler</a>
                </div>
                
                <div class="footer-links">
                    <h4>Yasal</h4>
                    <a href="#">Kullanim Kosullari</a>
                    <a href="#">Gizlilik Politikasi</a>
                    <a href="#">KVKK</a>
                </div>
                
                <div class="footer-contact">
                    <h4>Iletisim</h4>
                    <p><i class="fas fa-envelope"></i> info@finansapp.com</p>
                    <p><i class="fas fa-phone"></i> +90 555 123 45 67</p>
                </div>
            </div>
            
            <div class="footer-bottom">
                <p>&copy; <?php echo date('Y'); ?> FinansApp. Tum haklari saklidir.</p>
            </div>
        </div>
    </footer>
    
    <script>
        // Mobil menu toggle
        document.getElementById('navToggle').addEventListener('click', () => {
            document.getElementById('navMenu').classList.toggle('active');
        });
        
        // Smooth scroll
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                    // Mobil menüyü kapat
                    document.getElementById('navMenu').classList.remove('active');
                }
            });
        });
        
        // Navbar scroll effect
        window.addEventListener('scroll', () => {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });
    </script>
</body>
</html>
