        </main>
    </div>

    <div class="sidebar-backdrop" id="sidebarBackdrop" hidden></div>
    <script>
        const toggle = document.getElementById('menuToggle');
        const sidebar = document.getElementById('sidebar');
        const backdrop = document.getElementById('sidebarBackdrop');
        const setSidebar = (open) => {
            if (!sidebar) return;
            sidebar.classList.toggle('open', open);
            if (backdrop) {
                backdrop.classList.toggle('show', open);
                backdrop.hidden = !open;
            }
            document.body.style.overflow = open ? 'hidden' : '';
        };
        if (toggle && sidebar) {
            toggle.addEventListener('click', () => {
                setSidebar(!sidebar.classList.contains('open'));
            });
        }
        if (backdrop) {
            backdrop.addEventListener('click', () => setSidebar(false));
        }

        document.querySelectorAll('.accordion-toggle').forEach((head) => {
            const panel = head.closest('.accordion-panel');
            if (!panel) return;

            const setState = (open) => {
                panel.classList.toggle('is-open', open);
                head.setAttribute('aria-expanded', open ? 'true' : 'false');
            };

            head.addEventListener('click', (event) => {
                if (event.target.closest('a, button, input, select, textarea, label')) {
                    return;
                }
                setState(!panel.classList.contains('is-open'));
            });

            head.addEventListener('keydown', (event) => {
                if (event.key === 'Enter' || event.key === ' ') {
                    event.preventDefault();
                    setState(!panel.classList.contains('is-open'));
                }
            });
        });

        document.querySelectorAll('.admin-dropdown').forEach((dropdown) => {
            const btn = dropdown.querySelector('.admin-dropdown-toggle');
            if (!btn) return;

            btn.addEventListener('click', (event) => {
                event.stopPropagation();
                const isOpen = dropdown.classList.contains('open');
                document.querySelectorAll('.admin-dropdown.open').forEach((item) => item.classList.remove('open'));
                dropdown.classList.toggle('open', !isOpen);
                btn.setAttribute('aria-expanded', (!isOpen).toString());
            });
        });

        document.addEventListener('click', () => {
            document.querySelectorAll('.admin-dropdown.open').forEach((item) => {
                item.classList.remove('open');
                const btn = item.querySelector('.admin-dropdown-toggle');
                if (btn) btn.setAttribute('aria-expanded', 'false');
            });
        });
    </script>
</body>
</html>
