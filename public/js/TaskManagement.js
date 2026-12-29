(function() {
    var POLL_INTERVAL_MS = 5000; // تحديث تلقائي كل 5 ثوانٍ
    var DEBOUNCE_MS = 250; // انتظار خفيف أثناء الكتابة في البحث
    var debounceTimer = null;
    var activeController = null;
    var isUpdatingStatus = false;

    function getCsrfToken(form) {
        if (form) {
            var tokenInput = form.querySelector('input[name="_token"]');
            if (tokenInput && tokenInput.value) {
                return tokenInput.value;
            }
        }
        var meta = document.querySelector('meta[name="csrf-token"]');
        return meta ? meta.getAttribute('content') : '';
    }

    function buildFilterUrl() {
        var form = document.getElementById('tasks-filter-form');
        var baseUrl = (form && form.getAttribute('action')) ? form.getAttribute('action') : window.location.pathname;
        var url = new URL(baseUrl, window.location.origin);

        if (form) {
            var formData = new FormData(form);
            formData.forEach(function(value, key) {
                var cleanVal = (value || '').toString().trim();
                if (cleanVal !== '') {
                    url.searchParams.set(key, cleanVal);
                }
            });
        }

        return url.toString();
    }

    async function refreshTasksPage(options) {
        options = options || {};
        var isBackground = !!options.background;

        // لا نقاطع المستخدم أثناء فتح قائمة أو تعديل داخل كروت المهام
        if (isBackground) {
            if (document.hidden || isUpdatingStatus) return;
            var activeEl = document.activeElement;
            var listContainer = document.getElementById('tasks-list');
            if (activeEl && listContainer && listContainer.contains(activeEl)) {
                var tag = activeEl.tagName;
                if (tag === 'SELECT' || tag === 'INPUT' || tag === 'TEXTAREA') {
                    return;
                }
            }
        }

        if (activeController) {
            activeController.abort();
        }
        activeController = new AbortController();

        var url = buildFilterUrl();

        if (!isBackground && window.history && window.history.replaceState) {
            window.history.replaceState({}, '', url);
        }

        try {
            var res = await fetch(url, {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'text/html'
                },
                signal: activeController.signal
            });

            if (!res.ok) return;

            var html = await res.text();
            var doc = new DOMParser().parseFromString(html, 'text/html');

            var newKpis = doc.getElementById('tasks-kpis');
            var currentKpis = document.getElementById('tasks-kpis');
            if (newKpis && currentKpis && currentKpis.innerHTML !== newKpis.innerHTML) {
                currentKpis.innerHTML = newKpis.innerHTML;
            }

            var newList = doc.getElementById('tasks-list');
            var currentList = document.getElementById('tasks-list');
            if (newList && currentList && currentList.innerHTML !== newList.innerHTML) {
                currentList.innerHTML = newList.innerHTML;
            }
        } catch (err) {
            if (err && err.name !== 'AbortError') {
                console.error('Tasks live refresh failed:', err);
            }
        }
    }

    // 1. فلترة وبحث تلقائي بدون زر "تطبيق" وبدون رفرش
    function bindFilterForm() {
        var form = document.getElementById('tasks-filter-form');
        if (!form) return;

        form.addEventListener('submit', function(e) {
            e.preventDefault();
            refreshTasksPage({ background: false });
        });

        var inputs = form.querySelectorAll('input[type="search"], input[type="text"]');
        Array.prototype.forEach.call(inputs, function(input) {
            input.addEventListener('input', function() {
                clearTimeout(debounceTimer);
                debounceTimer = setTimeout(function() {
                    refreshTasksPage({ background: false });
                }, DEBOUNCE_MS);
            });
        });

        var selects = form.querySelectorAll('select');
        Array.prototype.forEach.call(selects, function(select) {
            select.addEventListener('change', function() {
                refreshTasksPage({ background: false });
            });
        });
    }

    // 2. تحديث حالة المهمة فورياً بدون رفرش (يعمل حتى بعد تحديث الكروت)
    document.addEventListener('change', async function(e) {
        var select = e.target;
        if (!select || !select.classList.contains('task-status-select')) return;

        var form = select.closest('form');
        var url = select.getAttribute('data-url') || (form ? form.getAttribute('action') : '');
        if (!url) return;

        var newStatus = select.value;
        isUpdatingStatus = true;
        select.disabled = true;

        try {
            var res = await fetch(url, {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': getCsrfToken(form)
                },
                body: JSON.stringify({ status: newStatus })
            });

            if (!res.ok) {
                throw new Error('HTTP ' + res.status);
            }

            // تحديث العدادات ووقت البدء والاكتمال والشارة فوراً
            isUpdatingStatus = false;
            await refreshTasksPage({ background: false });
        } catch (err) {
            console.error('Failed to update task status:', err);
            alert('تعذر تحديث حالة المهمة، حاول مرة أخرى.');
            select.disabled = false;
        } finally {
            isUpdatingStatus = false;
        }
    });

    // 3. تحديث تلقائي في الخلفية لكل الصفحة
    document.addEventListener('DOMContentLoaded', function() {
        bindFilterForm();

        setInterval(function() {
            refreshTasksPage({ background: true });
        }, POLL_INTERVAL_MS);

        document.addEventListener('visibilitychange', function() {
            if (!document.hidden) {
                refreshTasksPage({ background: true });
            }
        });
    });

    window.refreshTasksPage = refreshTasksPage;
})();
