    </div>
</main>

<footer class="reuse-footer">
    <div class="footer-container">

        <div class="footer-column footer-about">
            <a href="layout.php?page=home" class="footer-logo">Re<span>Use</span></a>
            <p><?php _e('footer.about'); ?></p>
        </div>

        <div class="footer-column">
            <h3><?php _e('footer.explore'); ?></h3>
            <a href="layout.php?page=home"><?php _e('nav.home'); ?></a>
            <a href="layout.php?page=create-product"><?php _e('footer.sell'); ?></a>
            <a href="layout.php?page=my-orders&amp;filter=listings"><?php _e('footer.my_listings'); ?></a>
        </div>

        <div class="footer-column">
            <h3><?php _e('footer.support'); ?></h3>
            <a href="layout.php?page=help"><?php _e('footer.buy_guide'); ?></a>
            <a href="layout.php?page=help"><?php _e('footer.sell_guide'); ?></a>
            <a href="layout.php?page=help"><?php _e('footer.privacy'); ?></a>
        </div>

        <div class="footer-column">
            <h3><?php _e('footer.contact'); ?></h3>
            <p><?php _e('footer.email'); ?></p>
            <p><?php _e('footer.website'); ?></p>
        </div>

    </div>

    <hr class="footer-divider">

    <div class="footer-bottom">
        <p><?php _e('footer.copyright'); ?></p>
        <p><?php _e('footer.slogan'); ?></p>
    </div>
</footer>

<link rel="stylesheet" href="./assets/css/ai-chat.css?v=2">
<?php require __DIR__ . "/includes/ai-chat-widget.php"; ?>
<script src="./assets/js/ai-chat.js?v=2" defer></script>
<script src="./assets/js/main.js"></script>

</body>
</html>