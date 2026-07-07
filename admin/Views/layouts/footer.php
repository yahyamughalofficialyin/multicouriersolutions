    </div>
  </main>
</div>

<!-- Auto-dismiss alerts after 4 seconds -->
<script>
  document.addEventListener('DOMContentLoaded', () => {
    const alerts = document.querySelectorAll('.alert-flash');
    alerts.forEach(alert => {
      setTimeout(() => {
        alert.style.opacity = '0';
        alert.style.transition = 'opacity 0.5s ease';
        setTimeout(() => alert.remove(), 500);
      }, 4000);
    });
  });
</script>

</body>
</html>
