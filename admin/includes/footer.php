        </main>
    </div>
    
    <script>
        // Bestätigungsdialoge für Löschaktionen
        document.querySelectorAll('.delete-confirm').forEach(btn => {
            btn.addEventListener('click', function(e) {
                if (!confirm('Möchten Sie diesen Eintrag wirklich löschen?')) {
                    e.preventDefault();
                }
            });
        });
        
        // Auto-hide für Alerts
        setTimeout(() => {
            document.querySelectorAll('.alert').forEach(alert => {
                alert.style.transition = 'opacity 0.5s';
                alert.style.opacity = '0';
                setTimeout(() => alert.remove(), 500);
            });
        }, 5000);
    </script>
</body>
</html>
