<?php
// منع الوصول المباشر للملف لزيادة الأمان
if (basename($_SERVER['PHP_SELF']) == 'footer.php') {
    die('غير مسموح بالوصول المباشر لهذا الملف.');
}
?>

<footer class="main-footer-section">
    <div class="container footer-grid">
        <div class="footer-column brand-column">
            <h3 class="footer-logo"><?php echo htmlspecialchars($settings['site_name'] ?? 'Velora Beauty'); ?></h3>
            <p class="footer-desc">نقدم لكِ أفضل منتجات العناية بالبشرة المصنوعة بعناية فائقة لتبرز جمالك الطبيعي وتمنحك بشرة نضرة وصحية كل يوم.</p>
        </div>

        <div class="footer-column">
            <h4>روابط سريعة</h4>
            <ul class="footer-links">
                <li><a href="#hero"><i class="fas fa-chevron-left"></i> الرئيسية</a></li>
                <li><a href="#tips"><i class="fas fa-chevron-left"></i> نصائح العناية</a></li>
                <li><a href="#products"><i class="fas fa-chevron-left"></i> منتجاتنا</a></li>
                <li><a href="#quiz"><i class="fas fa-chevron-left"></i> اختبار نوع البشرة</a></li>
            </ul>
        </div>

        <div class="footer-column">
            <h4>تواصل معنا</h4>
            <ul class="footer-contact">
                <?php if (!empty($settings['phone'])): ?>
                    <li><a href="tel:<?php echo htmlspecialchars($settings['phone']); ?>"><i class="fas fa-phone"></i> <?php echo htmlspecialchars($settings['phone']); ?></a></li>
                <?php endif; ?>
                <?php if (!empty($settings['email'])): ?>
                    <li><a href="mailto:<?php echo htmlspecialchars($settings['email']); ?>"><i class="fas fa-envelope"></i> <?php echo htmlspecialchars($settings['email']); ?></a></li>
                <?php endif; ?>
                <li><i class="fas fa-map-marker-alt"></i> شحن سريع لجميع محافظات مصر</li>
            </ul>
        </div>

        <div class="footer-column">
            <h4>تابعونا على</h4>
            <div class="social-icons">
                <?php if (!empty($settings['facebook_url'])): ?>
                    <a href="<?php echo htmlspecialchars($settings['facebook_url']); ?>" target="_blank" title="فيسبوك"><i class="fab fa-facebook-f"></i></a>
                <?php endif; ?>
                <?php if (!empty($settings['instagram_url'])): ?>
                    <a href="<?php echo htmlspecialchars($settings['instagram_url']); ?>" target="_blank" title="إنستغرام"><i class="fab fa-instagram"></i></a>
                <?php endif; ?>
                <?php if (!empty($settings['whatsapp_number'])): ?>
                    <a href="https://wa.me/<?php echo htmlspecialchars($settings['whatsapp_number']); ?>" target="_blank" title="واتساب"><i class="fab fa-whatsapp"></i></a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="footer-bottom">
        <div class="container bottom-wrapper">
            <p><?php echo htmlspecialchars($settings['footer_text'] ?? '© 2026 Velora Beauty. جميع الحقوق محفوظة.'); ?></p>
        </div>
    </div>
</footer>

<button id="backToTop" class="back-to-top" title="الرجوع للأعلى">
    <i class="fas fa-arrow-up"></i>
</button>

<script src="assets/js/main.js"></script>
</body>
</html>