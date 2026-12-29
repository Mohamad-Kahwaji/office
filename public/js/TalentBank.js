(function() {
    var csrfMeta = document.querySelector('meta[name="csrf-token"]');
    var csrfToken = csrfMeta ? csrfMeta.getAttribute('content') : '';

    var statusMeta = {
        new: { label: 'جديد', badge: 'status-badge-new' },
        under_review: { label: 'قيد الدراسة', badge: 'status-badge-under_review' },
        accept: { label: 'مقبول', badge: 'status-badge-accept' },
        reject: { label: 'مرفوض', badge: 'status-badge-reject' }
    };

    function normalize(str) {
        return (str || '').toString().trim().toLowerCase();
    }

    function hideEl(el) {
        if (!el) return;
        el.classList.add('hidden');
        el.style.display = 'none';
    }

    function showEl(el) {
        if (!el) return;
        el.classList.remove('hidden');
        el.style.display = '';
        if (window.getComputedStyle(el).display === 'none') {
            el.style.display = 'block';
        }
    }

    function filterTalents() {
        var searchInput = document.getElementById('talent-search');
        var statusSelect = document.getElementById('status-filter');
        var dirSelect = document.getElementById('directorate-filter');

        var searchVal = normalize(searchInput ? searchInput.value : '');
        var statusVal = normalize(statusSelect ? statusSelect.value : '');
        var dirVal = normalize(dirSelect ? dirSelect.value : '');

        var cards = Array.prototype.slice.call(document.querySelectorAll('#talent-grid .talent-card'));
        var visibleCount = 0;

        cards.forEach(function(card) {
            var cardStatus = normalize(card.dataset.status);
            var cardDir = normalize(card.dataset.dir);
            var cardText = normalize(card.innerText);

            var matchSearch = !searchVal || cardText.indexOf(searchVal) !== -1;
            var matchStatus = !statusVal || cardStatus === statusVal;
            var matchDir = !dirVal || cardDir === dirVal;

            var show = matchSearch && matchStatus && matchDir;
            if (show) {
                showEl(card);
                visibleCount++;
            } else {
                hideEl(card);
            }
        });

        var emptyEl = document.getElementById('talent-empty');
        if (emptyEl) {
            if (visibleCount > 0) {
                hideEl(emptyEl);
            } else {
                showEl(emptyEl);
            }
        }

        var labelEl = document.getElementById('talent-count-label');
        if (labelEl) {
            labelEl.textContent = 'عرض ' + visibleCount + ' من أصل ' + cards.length + ' مرشحاً';
        }
    }

    function recalculateKpis() {
        var cards = Array.prototype.slice.call(document.querySelectorAll('#talent-grid .talent-card'));
        var counts = { total: cards.length, new: 0, under_review: 0, accept: 0 };

        cards.forEach(function(card) {
            var st = card.dataset.status;
            if (counts[st] !== undefined) {
                counts[st]++;
            }
        });

        function setText(id, val) {
            var el = document.getElementById(id);
            if (el) el.textContent = String(val);
        }

        setText('kpi-total', counts.total);
        setText('kpi-new', counts.new);
        setText('kpi-under_review', counts.under_review);
        setText('kpi-accept', counts.accept);
    }

    function closeAllStatusMenus(exceptDropdown) {
        var menus = document.querySelectorAll('.status-dropdown .status-menu');
        Array.prototype.forEach.call(menus, function(menu) {
            var parent = menu.closest('.status-dropdown');
            if (parent !== exceptDropdown) {
                hideEl(menu);
            }
        });
    }

    function toggleStatusMenu(button) {
        if (!button) return;
        var dropdown = button.closest('.status-dropdown');
        var menu = dropdown ? dropdown.querySelector('.status-menu') : null;
        if (!dropdown || !menu) return;

        var isHidden = menu.classList.contains('hidden') || window.getComputedStyle(menu).display === 'none';
        closeAllStatusMenus(dropdown);

        if (isHidden) {
            showEl(menu);
        } else {
            hideEl(menu);
        }
    }

    async function changeTalentStatus(optionBtn, newStatus) {
        if (!optionBtn) return;
        var dropdown = optionBtn.closest('.status-dropdown');
        var card = optionBtn.closest('.talent-card');
        if (!dropdown || !card) return;

        var url = dropdown.dataset.url;
        var previousStatus = dropdown.dataset.current;
        var menu = dropdown.querySelector('.status-menu');

        hideEl(menu);
        if (!url || newStatus === previousStatus) return;

        try {
            var res = await fetch(url, {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({ status: newStatus })
            });

            if (!res.ok) {
                throw new Error('HTTP ' + res.status);
            }

            dropdown.dataset.current = newStatus;
            card.dataset.status = newStatus;

            var meta = statusMeta[newStatus] || statusMeta.new;
            var trigger = dropdown.querySelector('.status-trigger');
            if (trigger) {
                Object.keys(statusMeta).forEach(function(k) {
                    trigger.classList.remove(statusMeta[k].badge);
                });
                trigger.classList.add(meta.badge);
                var label = trigger.querySelector('.status-label');
                if (label) label.textContent = meta.label;
            }

            var options = dropdown.querySelectorAll('.status-option');
            Array.prototype.forEach.call(options, function(opt) {
                var check = opt.querySelector('.status-check');
                if (check) {
                    if (opt.dataset.value === newStatus) {
                        check.classList.remove('hidden');
                    } else {
                        check.classList.add('hidden');
                    }
                }
            });

            recalculateKpis();
            filterTalents();
        } catch (err) {
            console.error('Failed to update talent status:', err);
            alert('تعذر تحديث حالة المرشح، حاول مرة أخرى.');
        }
    }

    document.addEventListener('click', function(e) {
        if (!e.target.closest('.status-dropdown')) {
            closeAllStatusMenus(null);
        }
    });

    window.filterTalents = filterTalents;
    window.toggleStatusMenu = toggleStatusMenu;
    window.changeTalentStatus = changeTalentStatus;
})();
