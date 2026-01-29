<!DOCTYPE html>
<html lang="vi">
        // Panel/tooltip with focus-trap and mobile drawer (same behavior as main)
        (function(){
            const toggles = document.querySelectorAll('.js-panel-toggle');
            const panels = document.querySelectorAll('.sidebar-panel');
            const overlay = document.createElement('div');
            overlay.id = 'sidebarOverlay';
            overlay.className = 'sidebar-overlay';
            document.body.appendChild(overlay);

            let currentOpen = null;
            let lastFocused = null;
            let trapHandler = null;

            function getFocusable(el) {
                return Array.from(el.querySelectorAll('a[href], button:not([disabled]), input:not([disabled]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])'))
                    .filter(x => x.offsetParent !== null);
            }

            function trapFocus(panel) {
                const focusables = getFocusable(panel);
                if (!focusables.length) return;
                focusables[0].focus();

                trapHandler = function(e){
                    if (e.key === 'Tab') {
                        const idx = focusables.indexOf(document.activeElement);
                        if (e.shiftKey) {
                            if (idx === 0) { e.preventDefault(); focusables[focusables.length -1].focus(); }
                        } else {
                            if (idx === focusables.length -1) { e.preventDefault(); focusables[0].focus(); }
                        }
                    }
                };
                document.addEventListener('keydown', trapHandler);
            }

            function releaseFocus() {
                if (trapHandler) {
                    document.removeEventListener('keydown', trapHandler);
                    trapHandler = null;
                }
                if (lastFocused) {
                    try { lastFocused.focus(); } catch(e){}
                    lastFocused = null;
                }
            }

            function closeAllPanels() {
                panels.forEach(p => { p.classList.remove('open'); p.setAttribute('aria-hidden','true'); p.removeAttribute('role'); p.removeAttribute('aria-modal'); });
                overlay.classList.remove('open');
                releaseFocus();
                currentOpen = null;
            }

            function openPanel(panel, trigger) {
                // Attach to body and use fixed positioning to avoid parent transforms
                if (panel.parentElement !== document.body) document.body.appendChild(panel);
                panel.style.position = 'fixed';

                const rect = trigger.getBoundingClientRect();

                // Measure panel size even when hidden
                function measurePanel(p) {
                    const prev = { visibility: p.style.visibility || '', display: p.style.display || '', position: p.style.position || '', left: p.style.left || '', top: p.style.top || '' };
                    p.style.visibility = 'hidden';
                    p.style.display = 'block';
                    p.style.position = 'fixed';
                    p.style.left = '0';
                    p.style.top = '0';
                    const w = p.offsetWidth || 360;
                    const h = p.offsetHeight || 240;
                    p.style.visibility = prev.visibility;
                    p.style.display = prev.display;
                    p.style.position = prev.position;
                    p.style.left = prev.left;
                    p.style.top = prev.top;
                    return { w, h };
                }

                const measured = measurePanel(panel);
                const panelWidth = measured.w;
                const measuredHeight = measured.h;

                if (window.innerWidth <= 768) {
                    panel.style.left = '0';
                    panel.style.right = '0';
                    panel.style.top = '0';
                    panel.style.bottom = '0';
                    overlay.classList.add('open');
                } else {
                    overlay.classList.remove('open');

                    // Vertical: align panel top with icon top (horizontally aligned)
                    let topValue = Math.round(rect.top);
                    topValue = Math.max(12, Math.min(topValue, window.innerHeight - measuredHeight - 12));
                    panel.style.top = topValue + 'px';
                    panel.style.transform = 'none';
                    
                    // Horizontal: position relative to trigger for accurate icon adjacency
                    const leftPos = Math.round(rect.right + 12);
                    const flippedLeft = Math.round(rect.left - panelWidth - 12);
                    if (window.innerWidth - rect.right < panelWidth + 24) {
                        panel.style.left = Math.max(12, flippedLeft) + 'px';
                    } else {
                        panel.style.left = Math.min(Math.max(12, leftPos), window.innerWidth - panelWidth - 12) + 'px';
                    }
                }

                closeAllPanels();
                currentOpen = panel;
                panel.classList.add('open');
                panel.setAttribute('aria-hidden','false');
                panel.setAttribute('role','dialog');
                panel.setAttribute('aria-modal','true');
                lastFocused = trigger;
                trapFocus(panel);
                if (panel.id === 'panel-cart') loadCartPanel();
            }

            toggles.forEach(t => {
                t.addEventListener('mouseenter', function(){
                    const rect = t.getBoundingClientRect();
                    if (rect.top > (window.innerHeight - 120)) {
                        t.classList.add('tooltip-top');
                    } else {
                        t.classList.remove('tooltip-top');
                    }
                });
                t.addEventListener('focus', function(){
                    const rect = t.getBoundingClientRect();
                    if (rect.top > (window.innerHeight - 120)) {
                        t.classList.add('tooltip-top');
                    } else {
                        t.classList.remove('tooltip-top');
                    }
                });

                t.addEventListener('click', function(e){
                    e.preventDefault();
                    e.stopPropagation();
                    const name = t.dataset.panel;
                    const panel = document.getElementById('panel-' + name);
                    if (!panel) return;
                    if (panel.classList.contains('open')) { closeAllPanels(); } else { openPanel(panel, t); }
                });
            });

            overlay.addEventListener('click', function(){ closeAllPanels(); });

            document.addEventListener('click', function(e){
                const clickedInsideSidebar = e.target.closest('.sidebar');
                const clickedPanel = e.target.closest('.sidebar-panel');
                if (!clickedInsideSidebar && !clickedPanel) {
                    closeAllPanels();
                }
            });

            panels.forEach(p => p.addEventListener('click', function(e){ e.stopPropagation(); }));

            function loadCartPanel(){
                const container = document.getElementById('cartPanelContent');
                if (!container) return;
                container.innerHTML = 'Đang tải...';
                fetch('{{ route("cart.get") }}')
                    .then(r => r.json())
                    .then(data => {
                        if (data.success && data.html) {
                            container.innerHTML = data.html;
                            document.getElementById('cartCount') && (document.getElementById('cartCount').textContent = data.cartCount || '0');
                        } else {
                            container.innerHTML = data.html || '<div>Không có sản phẩm</div>';
                            document.getElementById('cartCount') && (document.getElementById('cartCount').textContent = data.cartCount || '0');
                        }
                    })
                    .catch(err => {
                        container.innerHTML = '<div>Lỗi khi tải giỏ hàng</div>';
                        console.error('Load cart error', err);
                    });
            }

            document.addEventListener('keydown', function(e){
                if (e.key === 'Escape') {
                    panels.forEach(p => p.classList.remove('open'));
                    return;
                }

                const active = document.activeElement;
                const sidebarMenu = active?.closest?.('.sidebar-menu');
                if (!sidebarMenu) return;
                const items = Array.from(sidebarMenu.querySelectorAll('.sidebar-menu-item'));
                const idx = items.indexOf(active);
                if (e.key === 'ArrowDown') {
                    e.preventDefault();
                    const next = items[(idx + 1) % items.length];
                    next && next.focus();
                } else if (e.key === 'ArrowUp') {
                    e.preventDefault();
                    const prev = items[(idx - 1 + items.length) % items.length];
                    prev && prev.focus();
                } else if ((e.key === 'Enter' || e.key === ' ') && idx !== -1) {
                    e.preventDefault();
                    items[idx].click();
                }
            });
        })();
            </div>
        </aside>

        <!-- Main Content -->
        <div class="main-content">
            <!-- Top Header -->
            <header class="top-header">
                <div class="header-content">
                    <button class="mobile-menu-btn" id="mobileMenuBtn">
                        <i class="bi bi-list"></i>
                    </button>

                    <div style="flex:1"></div>
                </div>
            </header>

            <!-- Page Content -->
            <main class="content-wrapper">
                @yield('content')
            </main>

            <!-- Footer -->
            @include('footer')
        </div>
    </div>

    <!-- Mobile Overlay -->
    <div class="mobile-overlay" id="mobileOverlay"></div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Mobile menu toggle
        const mobileMenuBtn = document.getElementById('mobileMenuBtn');
        const sidebar = document.getElementById('sidebar');
        const mobileOverlay = document.getElementById('mobileOverlay');

        mobileMenuBtn?.addEventListener('click', function() {
            sidebar.classList.toggle('active');
            mobileOverlay.classList.toggle('active');
            document.body.style.overflow = sidebar.classList.contains('active') ? 'hidden' : '';
        });

        mobileOverlay?.addEventListener('click', function() {
            sidebar.classList.remove('active');
            mobileOverlay.classList.remove('active');
            document.body.style.overflow = '';
        });

        // Same panel/tooltip logic as main layout
        (function(){
            const toggles = document.querySelectorAll('.js-panel-toggle');
            const panels = document.querySelectorAll('.sidebar-panel');

            function closeAllPanels() {
                panels.forEach(p => { p.classList.remove('open'); p.setAttribute('aria-hidden','true'); });
            }

            toggles.forEach(t => {
                t.addEventListener('mouseenter', function(){
                    const rect = t.getBoundingClientRect();
                    if (rect.top > (window.innerHeight - 120)) {
                        t.classList.add('tooltip-top');
                    } else {
                        t.classList.remove('tooltip-top');
                    }
                });
                t.addEventListener('focus', function(){
                    const rect = t.getBoundingClientRect();
                    if (rect.top > (window.innerHeight - 120)) {
                        t.classList.add('tooltip-top');
                    } else {
                        t.classList.remove('tooltip-top');
                    }
                });

                t.addEventListener('click', function(e){
                    e.preventDefault();
                    e.stopPropagation();
                    const name = t.dataset.panel;
                    const panel = document.getElementById('panel-' + name);
                    if (!panel) return;

                    const PANEL_DEBUG = window.location.search.includes('panel_debug=1');
                    if (panel.parentElement !== document.body) document.body.appendChild(panel);
                    panel.style.position = 'fixed';

                    const rect = t.getBoundingClientRect();

                    // measure panel size even when hidden
                    function measurePanel(p) {
                        const prev = { visibility: p.style.visibility || '', display: p.style.display || '', position: p.style.position || '', left: p.style.left || '', top: p.style.top || '' };
                        p.style.visibility = 'hidden';
                        p.style.display = 'block';
                        p.style.position = 'fixed';
                        p.style.left = '0';
                        p.style.top = '0';
                        const w = p.offsetWidth || 360;
                        const h = p.offsetHeight || 240;
                        p.style.visibility = prev.visibility;
                        p.style.display = prev.display;
                        p.style.position = prev.position;
                        p.style.left = prev.left;
                        p.style.top = prev.top;
                        return { w, h };
                    }

                    const measured = measurePanel(panel);
                    const panelWidth = measured.w;
                    const measuredHeight = measured.h;

                    if (window.innerWidth <= 768) {
                        panel.style.left = '0';
                        panel.style.right = '0';
                        panel.style.top = '0';
                        panel.style.bottom = '0';
                    } else {
                        // Vertical: align panel top with icon top
                        let topValue = Math.round(rect.top);
                        topValue = Math.max(12, Math.min(topValue, window.innerHeight - measuredHeight - 12));
                        panel.style.top = topValue + 'px';
                        panel.style.transform = 'none';

                        // Anchor horizontally to the sidebar edge for predictable adjacency
                        const sidebar = document.getElementById('sidebar');
                        const sbRect = sidebar ? sidebar.getBoundingClientRect() : { right: 70, left: 0 };
                        const leftOfSidebar = Math.round(sbRect.right + 12);
                        const flippedLeftOfSidebar = Math.round(sbRect.left - panelWidth - 12);
                        if (window.innerWidth - sbRect.right < panelWidth + 24) {
                            panel.style.left = Math.max(12, flippedLeftOfSidebar) + 'px';
                        } else {
                            panel.style.left = Math.min(Math.max(12, leftOfSidebar), window.innerWidth - panelWidth - 12) + 'px';
                        }
                        if (PANEL_DEBUG) console.log('click-open products:', {rect, measuredHeight, topValue, panelWidth});
                    }

                    const isOpen = panel.classList.contains('open');
                    closeAllPanels();
                    if (!isOpen) {
                        panel.classList.add('open');
                        panel.setAttribute('aria-hidden','false');
                        panel.setAttribute('role','dialog');
                        panel.setAttribute('aria-modal','true');
                        if (name === 'cart') loadCartPanel();
                    }
                });
            });

            document.addEventListener('click', function(e){
                const clickedInsideSidebar = e.target.closest('.sidebar');
                const clickedPanel = e.target.closest('.sidebar-panel');
                if (!clickedInsideSidebar && !clickedPanel) {
                    closeAllPanels();
                }
            });

            panels.forEach(p => p.addEventListener('click', function(e){ e.stopPropagation(); }));
            
                // keyboard accessibility: Escape to close, arrow navigation and Enter to toggle
                document.addEventListener('keydown', function(e){
                    if (e.key === 'Escape') {
                        panels.forEach(p => p.classList.remove('open'));
                        return;
                    }

                    const active = document.activeElement;
                    const sidebarMenu = active?.closest?.('.sidebar-menu');
                    if (!sidebarMenu) return;
                    const items = Array.from(sidebarMenu.querySelectorAll('.sidebar-menu-item'));
                    const idx = items.indexOf(active);
                    if (e.key === 'ArrowDown') {
                        e.preventDefault();
                        const next = items[(idx + 1) % items.length];
                        next && next.focus();
                    } else if (e.key === 'ArrowUp') {
                        e.preventDefault();
                        const prev = items[(idx - 1 + items.length) % items.length];
                        prev && prev.focus();
                    } else if ((e.key === 'Enter' || e.key === ' ') && idx !== -1) {
                        e.preventDefault();
                        items[idx].click();
                    }
                });

            function loadCartPanel(){
                const container = document.getElementById('cartPanelContent');
                if (!container) return;
                container.innerHTML = 'Đang tải...';
                fetch('{{ route("cart.get") }}')
                    .then(r => r.json())
                    .then(data => {
                        if (data.success && data.html) {
                            container.innerHTML = data.html;
                            document.getElementById('cartCount') && (document.getElementById('cartCount').textContent = data.cartCount || '0');
                        } else {
                            container.innerHTML = data.html || '<div>Không có sản phẩm</div>';
                            document.getElementById('cartCount') && (document.getElementById('cartCount').textContent = data.cartCount || '0');
                        }
                    })
                    .catch(err => {
                        container.innerHTML = '<div>Lỗi khi tải giỏ hàng</div>';
                        console.error('Load cart error', err);
                    });
            }
        })();

        // Update cart count dynamically (also used elsewhere)
        function updateCartCount() {
            fetch('{{ route("cart.get") }}')
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        document.getElementById('cartCount').textContent = data.cartCount;
                    }
                })
                .catch(error => console.error('Error updating cart:', error));
        }

        document.addEventListener('DOMContentLoaded', updateCartCount);
    </script>
    
    @stack('scripts')
</body>
</html>
