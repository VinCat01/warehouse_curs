        </main>
        
        <!-- Подвал -->
        <footer style="margin-top: 3rem; padding: 2rem 0; border-top: 1px solid var(--border); text-align: center; background: white;">
            <div class="container">
                <p style="color: #64748b; font-size: 0.9rem; margin-bottom: 0.5rem;">
                    &copy; <?= date('Y') ?> Курсовой проект: Складской учет с резервированием
                </p>
                <div style="display: flex; justify-content: center; gap: 1.5rem; font-size: 0.9rem;">
                    <a href="/warehouse/feedback.php" style="color: var(--primary); text-decoration: none; font-weight: 500;">✉️ Обратная связь</a>
                    
                    <?php if (!isset($_SESSION['user_id'])): ?>
                        <a href="/warehouse/login.php" style="color: #64748b; text-decoration: none;">🔐 Вход для сотрудников</a>
                    <?php endif; ?>
                </div>
            </div>
        </footer>
    </body>
</html>