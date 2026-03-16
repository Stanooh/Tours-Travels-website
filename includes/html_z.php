  <script src="js/main.js"></script>
  <script>
    // Review tabs
    document.querySelectorAll('.rev-tab').forEach(function (btn) {
      btn.addEventListener('click', function () {
        var tab = this.dataset.tab;
        // Update active button
        document.querySelectorAll('.rev-tab').forEach(function (b) { b.classList.remove('active'); });
        this.classList.add('active');
        // Update active panel
        document.querySelectorAll('.rev-panel').forEach(function (p) { p.classList.remove('active'); });
        var panel = document.getElementById('tab-' + tab);
        if (panel) panel.classList.add('active');
      });
    });
  </script>
</body>

</html>
