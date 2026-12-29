(function() {
    // إذا كانت الصفحة تملك نظام تحديث خاص بها (مثل صفحة المهام)، نترك لها التحكم
    if (typeof window.refreshTasksPage === 'function') {
        return;
    }

    var POLL_INTERVAL_MS = 6000;
    var activeController = null;
    var isMutating = false;

    function isEditingPage() {
        var path = window.location.pathname.toLowerCase();
        return (
            path.indexOf('/create') !== -1 ||
            path.indexOf('/edit') !== -1 ||
            path === '/profile' ||
            path.indexOf('/profile/') === 0
        );
    }

    function isUserBusy() {
        if (document.hidden || isMutating) return true;

        // إذا كان المستخدم يحدد نصاً للنسخ
        var sel = window.getSelection ? window.getSelection().toString() : '';
        if (sel && sel.trim() !== '') return true;

        // إذا كان المستخدم يكتب أو يختار داخل أي حقل
        var activeEl = document.activeElement;
        if (activeEl) {
            var tag = activeEl.tagName;
            if (tag === 'INPUT' || tag === 'TEXTAREA' || tag === 'SELECT') {
                return true;
            }
        }

        // إذا كانت هناك نافذة Modal أو قائمة منسدلة مفتوحة
        var openOverlays = document.querySelectorAll(
            '.modal-overlay:not(.hidden), [role="dialog"]:not(.hidden), .status-menu:not(.hidden), #notif-dropdown:not(.hidden)'
        );
        for (var i = 0; i < openOverlays.length; i++) {
            if (window.getComputedStyle(openOverlays[i]).display !== 'none') {
                return true;
            }
        }

        return false;
    }

    function captureLocalState() {
        var state = { scrollY: window.scrollY, inputs: {} };
        var ids = ['talent-search', 'status-filter', 'directorate-filter'];
        for (var i = 0; i < ids.length; i++) {
            var el = document.getElementById(ids[i]);
            if (el) {
                state.inputs[ids[i]] = el.value;
            }
        }
        return state;
    }

    function restoreLocalState(state) {
        if (!state) return;
        var hasRestoredFilter = false;

        Object.keys(state.inputs).forEach(function(id) {
            var el = document.getElementById(id);
            if (el && state.inputs[id] !== '') {
                el.value = state.inputs[id];
                hasRestoredFilter = true;
            }
        });

        if (hasRestoredFilter && typeof window.filterTalents === 'function') {
            window.filterTalents();
        }
    }

    function swapFromHtml(html) {
        var doc = new DOMParser().parseFromString(html, 'text/html');
        var state = captureLocalState();

        // 1. تحديث محتوى <main> فقط إذا حصل تغيير فعلي
        var currentMain = document.querySelector('main');
        var incomingMain = doc.querySelector('main');
        if (currentMain && incomingMain && currentMain.innerHTML !== incomingMain.innerHTML) {
            currentMain.innerHTML = incomingMain.innerHTML;
            restoreLocalState(state);
        }

        // 2. تحديث قائمة الإشعارات بالهيدر إن وجدت وكانت مغلقة
        var currentNotif = document.getElementById('notif-dropdown');
        var incomingNotif = doc.getElementById('notif-dropdown');
        if (currentNotif && incomingNotif && currentNotif.classList.contains('hidden')) {
            if (currentNotif.innerHTML !== incomingNotif.innerHTML) {
                currentNotif.innerHTML = incomingNotif.innerHTML;
            }
        }
    }

    async function liveRefreshPage(options) {
        options = options || {};
        var isBackground = !!options.background;

        if (isBackground && (isEditingPage() || isUserBusy())) {
            return;
        }

        if (activeController) {
            activeController.abort();
        }
        activeController = new AbortController();

        var targetUrl = options.url || window.location.href;

        try {
            var res = await fetch(targetUrl, {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'text/html'
                },
                signal: activeController.signal
            });

            if (!res.ok) return;

            // إذا انتهت الجلسة وحوّلنا السيرفر لصفحة تسجيل الدخول
            if (res.redirected && res.url.indexOf('/login') !== -1) {
                window.location.href = res.url;
                return;
            }

            var html = await res.text();
            swapFromHtml(html);
        } catch (err) {
            if (err && err.name !== 'AbortError') {
                console.error('Live sync error:', err);
            }
        }
    }

    function shouldInterceptForm(form) {
        if (!form || form.hasAttribute('data-no-live')) return false;

        var action = (form.getAttribute('action') || '').toLowerCase();
        if (
            action.indexOf('/logout') !== -1 ||
            action.indexOf('/login') !== -1 ||
            action.indexOf('/export') !== -1
        ) {
            return false;
        }

        // تفعيل صريح عبر السمة data-live-form لأي نموذج (مثل نماذج المودال)
        if (form.hasAttribute('data-live-form')) {
            return true;
        }

        // تفعيل تلقائي لأزرار التعديل السريع والحذف والأرشفة والقبول والرفض داخل <main>
        var mainEl = document.querySelector('main');
        if (!mainEl || !mainEl.contains(form)) return false;

        var methodInput = form.querySelector('input[name="_method"]');
        var spoofed = methodInput ? methodInput.value.toUpperCase() : '';
        if (spoofed === 'PATCH' || spoofed === 'DELETE') {
            return true;
        }

        return false;
    }

    document.addEventListener('submit', async function(e) {
        if (e.defaultPrevented) return; // يحترم confirm() إذا ضغط المستخدم إلغاء

        var form = e.target;
        if (!shouldInterceptForm(form)) return;

        e.preventDefault();
        isMutating = true;

        var submitBtn = form.querySelector('button[type="submit"], input[type="submit"]');
        if (submitBtn) submitBtn.disabled = true;

        try {
            var res = await fetch(form.getAttribute('action') || window.location.href, {
                method: 'POST',
                body: new FormData(form),
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'text/html, application/json'
                }
            });

            // إذا أعاد التوجيه لصفحة مختلفة تماماً، ننتقل لها بشكل طبيعي
            if (res.redirected) {
                var nextUrl = new URL(res.url, window.location.origin);
                if (nextUrl.pathname !== window.location.pathname) {
                    window.location.href = res.url;
                    return;
                }
            }

            if (!res.ok) {
                window.location.reload();
                return;
            }

            var contentType = res.headers.get('content-type') || '';
            if (contentType.indexOf('text/html') !== -1) {
                var html = await res.text();
                swapFromHtml(html);

                // إغلاق المودال المفتوح إذا كان النموذج داخل مودال ولم توجد أخطاء تحقق
                var parentModal = form.closest('.modal-overlay');
                if (parentModal && html.indexOf('field-error') === -1 && html.indexOf('alert-error') === -1) {
                    parentModal.classList.add('hidden');
                    form.reset();
                }
            } else {
                await liveRefreshPage({ background: false });
            }
        } catch (err) {
            console.error('Live form submit failed:', err);
            window.location.reload();
        } finally {
            isMutating = false;
            if (submitBtn) submitBtn.disabled = false;
        }
    });

    document.addEventListener('DOMContentLoaded', function() {
        if (!isEditingPage()) {
            setInterval(function() {
                liveRefreshPage({ background: true });
            }, POLL_INTERVAL_MS);

            document.addEventListener('visibilitychange', function() {
                if (!document.hidden) {
                    liveRefreshPage({ background: true });
                }
            });
        }
    });

    window.liveRefreshPage = liveRefreshPage;
})();