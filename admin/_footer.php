<?php
declare(strict_types=1);
?>
      </main>
    </div>
  </div>
  <script>
    (() => {
      const shell = document.querySelector('[data-admin-shell]');
      const toggle = document.querySelector('[data-admin-sidebar-toggle]');
      const close = document.querySelector('[data-admin-sidebar-close]');
      const setOpen = (open) => {
        shell?.classList.toggle('is-sidebar-open', open);
        toggle?.setAttribute('aria-expanded', open ? 'true' : 'false');
      };
      toggle?.addEventListener('click', () => setOpen(!shell.classList.contains('is-sidebar-open')));
      close?.addEventListener('click', () => setOpen(false));
      document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') setOpen(false);
      });
    })();
  </script>
</body>
</html>
