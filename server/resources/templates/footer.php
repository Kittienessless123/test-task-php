        </div>
    </main>
    
    <footer class="footer">
        <div class="container">
            <p>&copy; <?= date('Y') ?> User Admin Panel. All rights reserved.</p>
            <p class="footer-links">
                <a href="/?action=list">Home</a>
                <?php if (isset($_SESSION['user']) && $_SESSION['user'] === 'admin'): ?>
                    <a href="/?action=logout">Logout</a>
                <?php endif; ?>
            </p>
        </div>
    </footer>

      
    <script src="/js/scripts.js"></script>
</body>
</html>