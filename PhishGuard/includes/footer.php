    </div>
    <footer class="app-footer"><span>© <?= date('Y') ?> PhishGuard</span><span>Security awareness, made practical.</span></footer>
  </main>
</div>
<script>
document.addEventListener('click', function (event) {
  const sidebar = document.getElementById('sidebar');
  if (sidebar && sidebar.classList.contains('sidebar-open') && !event.target.closest('#sidebar') && !event.target.closest('.mobile-menu')) sidebar.classList.remove('sidebar-open');
});
</script>
</body>
</html>
