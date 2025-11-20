        </main>
    </div>

    <script>
        // Animations et interactions modernes
        document.addEventListener('DOMContentLoaded', function() {
            // Animation d'entrée des cartes
            const animateCards = () => {
                const cards = document.querySelectorAll('.card, .stat-card');
                cards.forEach((card, index) => {
                    card.style.opacity = '0';
                    card.style.transform = 'translateY(20px)';
                    
                    setTimeout(() => {
                        card.style.transition = 'all 0.6s cubic-bezier(0.25, 0.46, 0.45, 0.94)';
                        card.style.opacity = '1';
                        card.style.transform = 'translateY(0)';
                    }, index * 100);
                });
            };

            // Gestion des messages flash
            const initMessages = () => {
                const messages = document.querySelectorAll('.message');
                messages.forEach((message, index) => {
                    setTimeout(() => {
                        message.style.transition = 'all 0.5s ease';
                        message.style.opacity = '0';
                        message.style.transform = 'translateX(-100%)';
                        setTimeout(() => message.remove(), 500);
                    }, 4000 + (index * 500));
                });
            };

            // Amélioration des formulaires
            const enhanceForms = () => {
                const forms = document.querySelectorAll('form');
                forms.forEach(form => {
                    form.addEventListener('submit', function(e) {
                        const btn = this.querySelector('button[type="submit"]');
                        if (btn && !btn.disabled) {
                            const originalText = btn.innerHTML;
                            btn.innerHTML = `
                                <div class="loading"></div>
                                Traitement...
                            `;
                            btn.disabled = true;
                            
                            // Réinitialiser après 5s max (au cas où)
                            setTimeout(() => {
                                btn.innerHTML = originalText;
                                btn.disabled = false;
                            }, 5000);
                        }
                    });
                });
            };

            // Interactions des cartes de stats
            const initStatsCards = () => {
                const statCards = document.querySelectorAll('.stat-card');
                statCards.forEach(card => {
                    card.addEventListener('click', function() {
                        this.style.transform = 'scale(0.95)';
                        setTimeout(() => {
                            this.style.transform = 'scale(1)';
                        }, 150);
                    });
                });
            };

            // Initialiser toutes les fonctionnalités
            animateCards();
            initMessages();
            enhanceForms();
            initStatsCards();

            // Effet de profondeur au survol des cartes
            const cards = document.querySelectorAll('.card');
            cards.forEach(card => {
                card.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-8px) scale(1.02)';
                });
                
                card.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0) scale(1)';
                });
            });
        });

        // Fonctions utilitaires globales
        function showLoading(button) {
            if (button) {
                const original = button.innerHTML;
                button.innerHTML = '<div class="loading"></div> Chargement...';
                button.disabled = true;
                return original;
            }
        }

        function hideLoading(button, originalText) {
            if (button && originalText) {
                button.innerHTML = originalText;
                button.disabled = false;
            }
        }

        function showNotification(message, type = 'success') {
            const notification = document.createElement('div');
            notification.className = `message ${type}`;
            notification.innerHTML = `
                <i class="bx bx-${type === 'success' ? 'check-circle' : 'error-circle'}"></i>
                ${message}
            `;
            
            document.querySelector('.main-content').prepend(notification);
            setTimeout(() => {
                notification.remove();
            }, 5000);
        }
    </script>
</body>
</html>