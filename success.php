<?php
require_once 'includes/header.php';

$order_id = isset($_GET['order_id']) ? (int)$_GET['order_id'] : 0;
?>

<section class="success-section" style="padding: 100px 0; text-align: center; background-color: var(--bg-color);">
    <div class="container" style="max-width: 600px; background-color: var(--white); border: 1px solid var(--border-color); padding: 50px 40px; border-radius: 24px; box-shadow: var(--shadow-md);">
        <div class="success-icon" style="font-size: 4.5rem; color: #2E7D32; margin-bottom: 25px; animation: scaleUp 0.5s ease-out;">
            <i class="fas fa-check-circle"></i>
        </div>
        <h1 style="color: var(--text-color); font-size: 1.8rem; font-weight: 800; margin-bottom: 15px;">شكراً لطلبكِ من Velora!</h1>
        <p style="color: var(--text-muted); font-size: 1rem; line-height: 1.8; margin-bottom: 35px;">
            تم استلام طلبكِ بنجاح وجاري مراجعته الآن وتجهيزه للشحن. سيتواصل معكِ مندوب الشحن هاتفياً قريباً لتسليم المنتجات.
        </p>
        <div style="display: flex; gap: 15px; justify-content: center;">
            <a href="index.php" class="btn btn-primary">العودة للرئيسية <i class="fas fa-home"></i></a>
        </div>
    </div>
</section>

<?php
require_once 'includes/footer.php';
?>