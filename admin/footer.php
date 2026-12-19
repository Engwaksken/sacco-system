      <!-- Footer -->
      <footer class="sticky-footer bg-white">
        <div class="container my-auto">
          <div class="copyright text-center my-auto">
            <span><?php echo $swiftbank_sysfooter; ?>
            </span>
          </div>
        </div>
      </footer>
      <!-- Footer -->
    </div>
  </div>

  <!-- Scroll to top -->
  <a class="scroll-to-top rounded" href="#page-top">
    <i class="fas fa-angle-up"></i>
  </a>

  <script src="vendor/jquery/jquery.min.js"></script>
  <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="vendor/jquery-easing/jquery.easing.min.js"></script>
  <script src="js/ruang-admin.min.js"></script>
  <!-- Page level plugins -->
  <script src="vendor/datatables/jquery.dataTables.min.js"></script>
  <script src="vendor/datatables/dataTables.bootstrap4.min.js"></script>
  <!---- custom scripts ----->
  <script src="jss/custom_script.js"></script>
  <script  src='js/loan.js'></script>
  
  <!-- Page level custom scripts -->
  <script>
    $(document).ready(function () {
      $('#dataTable').DataTable(); // ID From dataTable
      $('#dataTableHover').DataTable(); // ID From dataTable with Hover
    });
  </script>

  <!-- Toast messages + live updates (new accounts, deposits, withdrawals) -->
  <div id="swiftToasts" style="position:fixed;top:80px;right:20px;z-index:100000;max-width:360px;"></div>
  <?php
    $swift_flash = isset($_SESSION['swift_flash']) ? $_SESSION['swift_flash'] : null;
    unset($_SESSION['swift_flash']);
  ?>
  <script>
  (function () {
    function toast(text, type) {
      var box = document.getElementById('swiftToasts');
      var el = document.createElement('div');
      el.className = 'alert alert-' + (type || 'success') + ' shadow alert-dismissible fade show';
      el.setAttribute('role', 'alert');
      el.innerHTML = '<button type="button" class="close" data-dismiss="alert">&times;</button>';
      el.appendChild(document.createTextNode(text));
      box.appendChild(el);
      setTimeout(function () { $(el).alert('close'); }, 8000);
    }
    window.swiftToast = toast;

    <?php if ($swift_flash): ?>
    toast(<?php echo json_encode($swift_flash['msg']); ?>, <?php echo json_encode($swift_flash['type']); ?>);
    <?php endif; ?>

    // Messages queued just before an automatic refresh.
    try {
      var queued = JSON.parse(sessionStorage.getItem('swiftQueued') || '[]');
      sessionStorage.removeItem('swiftQueued');
      queued.forEach(function (m) { toast(m, 'info'); });
    } catch (e) {}

    // Pages whose content should refresh when something new happens.
    var page = (location.pathname.split('/').pop() || 'dashboard').replace(/\.php$/, '');
    var livePages = ['dashboard', 'customers', 'transact', 'depositr', 'withdrawalr', 'savings',
                     'sah', 'fdmanage', 'fdaccount', 'fdptstatus', 'suspendedAccounts'];
    var isLive = livePages.indexOf(page) !== -1;
    var state = null;

    function userIsBusy() {
      if ($('.modal.show').length) return true;
      var a = document.activeElement;
      if (a && /INPUT|TEXTAREA|SELECT/.test(a.tagName) && a.type !== 'search') return true;
      return false;
    }

    function updateTodayCards(t) {
      $('[data-live]').each(function () {
        var key = $(this).data('live');
        if (t[key] === undefined) return;
        var v = t[key];
        $(this).text($(this).data('money') !== undefined
          ? Number(v).toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2})
          : v);
      });
    }

    function poll() {
      var q = state ? ('?u=' + state.u + '&t=' + state.t + '&f=' + state.f) : '';
      $.getJSON('live_feed' + q).done(function (d) {
        if (!d || d.error) return;
        updateTodayCards(d.today);
        var changed = state && (d.u > state.u || d.t > state.t || d.f > state.f);
        state = {u: d.u, t: d.t, f: d.f};
        if (!changed || !d.events.length) return;
        var msgs = d.events.map(function (e) { return e.text; });
        if (isLive && !userIsBusy()) {
          sessionStorage.setItem('swiftQueued', JSON.stringify(msgs));
          location.reload();
        } else {
          msgs.forEach(function (m) { toast(m, 'info'); });
        }
      });
    }
    poll();
    setInterval(poll, 15000);
  })();
  </script>

</body>

</html>