(function () {
    'use strict';

    if (typeof window.SSA_CONFIG === 'undefined') {
        return;
    }

    var cfg = window.SSA_CONFIG;
    var root = document.getElementById('ssa-chat-root');
    if (!root) {
        return;
    }

    var isOpen = false;
    var visitorContext = { name: '', email: '', phone: '', interestedCourse: '', awaiting: '', lastQuestion: '' };
    var chatHistory = [];
    var initialChar = (cfg.botName || 'R').trim().charAt(0).toUpperCase();

    try {
        var savedCtx = sessionStorage.getItem('ssa_visitor_ctx');
        if (savedCtx) {
            visitorContext = JSON.parse(savedCtx);
        }
        var savedHist = sessionStorage.getItem('ssa_chat_history');
        if (savedHist) {
            var parsed = JSON.parse(savedHist);
            if (Array.isArray(parsed)) {
                chatHistory = parsed;
            }
        }
    } catch (e) {}

    function saveHistory() {
        try {
            sessionStorage.setItem('ssa_chat_history', JSON.stringify(chatHistory.slice(-40)));
        } catch (e) {}
    }

    function saveContext(ctx) {
        if (ctx && typeof ctx === 'object') {
            visitorContext = ctx;
            try {
                sessionStorage.setItem('ssa_visitor_ctx', JSON.stringify(visitorContext));
            } catch (e) {}
        }
    }

    function escapeHtml(str) {
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function formatBotText(text) {
        var safe = escapeHtml(text);
        safe = safe.replace(/\[([^\]]+)\]\(((?:https?:\/\/|\/)[^\s)]+)\)/g, function (_, label, url) {
            return '<a href="' + url + '">' + label + '</a>';
        });
        safe = safe.replace(/\*\*(.+?)\*\*/g, '<strong>$1</strong>');
        safe = safe.replace(/\b([A-Z0-9._%+-]+@[A-Z0-9.-]+\.[A-Z]{2,})\b/gi, '<a href="mailto:$1">$1</a>');
        safe = safe.replace(/(^|[\s(>])(\+?\d[\d\s\-]{7,13}\d)(?=$|[\s.,)<])/gm, function (_, pre, num) {
            var clean = num.replace(/[\s\-]/g, '');
            return pre + '<a href="tel:' + clean + '">' + num + '</a>';
        });
        var paragraphs = safe.split(/\n\s*\n/);
        return paragraphs
            .map(function (p) {
                return '<p>' + p.replace(/\n/g, '<br>') + '</p>';
            })
            .join('');
    }

    // Build Widget Shell (Angel Web Group Ria Screenshot Style)
    root.innerHTML =
        '<button type="button" class="ssa-launcher" aria-label="Ask ' + escapeHtml(cfg.botName) + '">' +
            '<span class="ssa-avatar-badge">' + escapeHtml(initialChar) + '</span>' +
            '<span>Ask ' + escapeHtml(cfg.botName) + '</span>' +
        '</button>' +
        '<div class="ssa-window" role="dialog" aria-label="' + escapeHtml(cfg.botName) + ' AI Assistant">' +
            '<div class="ssa-header">' +
                '<div class="ssa-header-left">' +
                    '<span class="ssa-avatar-badge">' + escapeHtml(initialChar) + '</span>' +
                    '<div class="ssa-header-title">' +
                        '<strong>' + escapeHtml(cfg.botName) + ' &bull; AI Assistant</strong>' +
                        '<span>' + escapeHtml(cfg.disclaimer || 'Course & Student Support') + '</span>' +
                    '</div>' +
                '</div>' +
                '<div class="ssa-header-actions">' +
                    '<button type="button" class="ssa-icon-btn ssa-reset-btn" title="New chat" aria-label="New chat">' +
                        '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">' +
                            '<path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 1 1 3 3L7 19l-4 1 1-4Z"/>' +
                        '</svg>' +
                    '</button>' +
                    '<button type="button" class="ssa-icon-btn ssa-close-btn" title="Close chat" aria-label="Close chat">&times;</button>' +
                '</div>' +
            '</div>' +
            '<div class="ssa-body"></div>' +
            '<div class="ssa-footer">' +
                '<form class="ssa-input-pill">' +
                    '<input type="text" class="ssa-input" placeholder="' + escapeHtml(cfg.inputPlaceholder) + '" autocomplete="off" />' +
                    '<button type="submit" class="ssa-send-btn">Send</button>' +
                '</form>' +
            '</div>' +
        '</div>';

    var launcher = root.querySelector('.ssa-launcher');
    var win = root.querySelector('.ssa-window');
    var bodyEl = root.querySelector('.ssa-body');
    var form = root.querySelector('.ssa-input-pill');
    var input = root.querySelector('.ssa-input');
    var resetBtn = root.querySelector('.ssa-reset-btn');
    var closeBtn = root.querySelector('.ssa-close-btn');

    function renderInitialChat() {
        var quickHtml = '';
        if (Array.isArray(cfg.quickTopics)) {
            cfg.quickTopics.forEach(function (t) {
                quickHtml += '<button type="button" class="ssa-quick-btn" data-query="' + escapeHtml(t.query) + '">' + escapeHtml(t.label) + '</button>';
            });
        }

        bodyEl.innerHTML =
            '<div class="ssa-msg-bot-wrap">' +
                '<div class="ssa-msg-bot">' +
                    'Hi! I\'m <strong>' + escapeHtml(cfg.botName) + '</strong>. ' + escapeHtml(cfg.welcomeTitle || 'Ask me about our courses, fees, duration, student login, or certificates!') +
                '</div>' +
            '</div>' +
            '<div class="ssa-quick-replies">' + quickHtml + '</div>';

        bodyEl.querySelectorAll('.ssa-quick-btn').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var q = btn.getAttribute('data-query');
                if (q) {
                    sendMessage(q, '');
                }
            });
        });
    }

    function appendUserBubble(text, skipSave) {
        var wrap = document.createElement('div');
        wrap.className = 'ssa-msg-user-wrap';
        wrap.innerHTML = '<div class="ssa-msg-user">' + escapeHtml(text) + '</div>';
        bodyEl.appendChild(wrap);
        bodyEl.scrollTop = bodyEl.scrollHeight;
        if (!skipSave) {
            chatHistory.push({ role: 'user', text: text });
            saveHistory();
        }
    }

    function appendTyping() {
        var wrap = document.createElement('div');
        wrap.className = 'ssa-typing';
        wrap.innerHTML = '<span></span><span></span><span></span>';
        bodyEl.appendChild(wrap);
        bodyEl.scrollTop = bodyEl.scrollHeight;
        return wrap;
    }

    function appendBotResponse(data, skipSave) {
        var wrap = document.createElement('div');
        wrap.className = 'ssa-msg-bot-wrap';

        var html = '<div class="ssa-msg-bot">' + formatBotText(data.reply || '') + '</div>';

        if (!skipSave) {
            chatHistory.push({
                role: 'bot',
                reply: data.reply || '',
                leadCard: data.leadCard || null,
                sources: data.sources || []
            });
            saveHistory();
        }

        if (data.leadCard) {
            var courseField = '';
            if (Array.isArray(data.leadCard.courses) && data.leadCard.courses.length > 0) {
                courseField = '<select class="ssa-lead-input ssa-lead-course"><option value="">Select Interested Course...</option>';
                data.leadCard.courses.forEach(function (cName) {
                    var sel = (data.leadCard.course === cName) ? ' selected' : '';
                    courseField += '<option value="' + escapeHtml(cName) + '"' + sel + '>' + escapeHtml(cName) + '</option>';
                });
                courseField += '</select>';
            }

            html +=
                '<form class="ssa-lead-card">' +
                    '<div class="ssa-lead-title">' + escapeHtml(data.leadCard.title || 'Get Course Details') + '</div>' +
                    '<input type="text" class="ssa-lead-input ssa-lead-name" placeholder="Your Name *" required value="' + escapeHtml(data.leadCard.name || '') + '" />' +
                    '<input type="email" class="ssa-lead-input ssa-lead-email" placeholder="Email Address *" required value="' + escapeHtml(data.leadCard.email || '') + '" />' +
                    '<input type="tel" class="ssa-lead-input ssa-lead-phone" placeholder="Phone Number" value="' + escapeHtml(data.leadCard.phone || '') + '" />' +
                    courseField +
                    '<button type="submit" class="ssa-lead-submit">Request Details &rarr;</button>' +
                '</form>';
        }

        if (Array.isArray(data.sources) && data.sources.length > 0) {
            html += '<div class="ssa-sources">';
            data.sources.forEach(function (src) {
                if (src && src.url && src.title) {
                    html +=
                        '<a class="ssa-source-link" href="' + escapeHtml(src.url) + '">' +
                            '<span>' + escapeHtml(src.title) + '</span>' +
                            '<span class="ssa-source-arrow">&#8599;</span>' +
                        '</a>';
                }
            });
            html += '</div>';
        }

        wrap.innerHTML = html;
        bodyEl.appendChild(wrap);

        var leadForm = wrap.querySelector('.ssa-lead-card');
        if (leadForm) {
            leadForm.addEventListener('submit', function (e) {
                e.preventDefault();
                var n = leadForm.querySelector('.ssa-lead-name').value.trim();
                var em = leadForm.querySelector('.ssa-lead-email').value.trim();
                var ph = leadForm.querySelector('.ssa-lead-phone').value.trim();
                var crEl = leadForm.querySelector('.ssa-lead-course');
                var cr = crEl ? crEl.value.trim() : '';
                if (!n && !em) {
                    return;
                }
                visitorContext.name = n || visitorContext.name;
                visitorContext.email = em || visitorContext.email;
                visitorContext.phone = ph || visitorContext.phone;
                visitorContext.interestedCourse = cr || visitorContext.interestedCourse;
                saveContext(visitorContext);
                leadForm.remove();
                sendMessage('', 'submit_lead');
            });
        }

        bodyEl.scrollTop = bodyEl.scrollHeight;
    }

    function sendMessage(text, action) {
        var trimmed = String(text || '').trim();
        if (!trimmed && !action) {
            return;
        }

        var qr = bodyEl.querySelector('.ssa-quick-replies');
        if (qr) qr.remove();

        if (trimmed) {
            appendUserBubble(trimmed);
        }
        input.value = '';

        var typingEl = appendTyping();
        var startTime = Date.now();

        function finish(data) {
            if (data && data.visitor) {
                saveContext(data.visitor);
            }
            var elapsed = Date.now() - startTime;
            var wait = Math.max(0, 160 - elapsed);
            setTimeout(function () {
                if (typingEl && typingEl.parentNode) {
                    typingEl.parentNode.removeChild(typingEl);
                }
                appendBotResponse(data);
            }, wait);
        }

        var headers = { 'Content-Type': 'application/json' };
        if (cfg.nonce) {
            headers['X-WP-Nonce'] = cfg.nonce;
        }

        fetch(cfg.restUrl, {
            method: 'POST',
            headers: headers,
            body: JSON.stringify({ message: trimmed, action: action || '', context: visitorContext })
        })
            .then(function (res) {
                if (!res.ok) throw new Error('REST failed');
                return res.json();
            })
            .then(function (data) {
                finish(data);
            })
            .catch(function () {
                fetch(cfg.ajaxUrl, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ message: trimmed, action: action || '', context: visitorContext })
                })
                    .then(function (res) { return res.json(); })
                    .then(function (payload) {
                        finish(payload && payload.data ? payload.data : { reply: 'Sorry, please try again.' });
                    })
                    .catch(function () {
                        finish({ reply: 'Connection issue — please reach out via our Contact page.' });
                    });
            });
    }

    function toggleOpen(open) {
        isOpen = open;
        try {
            sessionStorage.setItem('ssa_is_open', isOpen ? '1' : '0');
        } catch (e) {}
        if (isOpen) {
            win.classList.add('ssa-open');
            launcher.style.display = 'none';
            setTimeout(function () { input.focus(); }, 120);
        } else {
            win.classList.remove('ssa-open');
            launcher.style.display = 'inline-flex';
        }
    }

    launcher.addEventListener('click', function () { toggleOpen(true); });
    closeBtn.addEventListener('click', function () { toggleOpen(false); });
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && isOpen) toggleOpen(false);
    });

    resetBtn.addEventListener('click', function () {
        chatHistory = [];
        saveHistory();
        saveContext({ name: '', email: '', phone: '', interestedCourse: '', awaiting: '', lastQuestion: '' });
        renderInitialChat();
        input.focus();
    });

    form.addEventListener('submit', function (e) {
        e.preventDefault();
        sendMessage(input.value, '');
    });

    if (chatHistory.length > 0) {
        bodyEl.innerHTML = '';
        chatHistory.forEach(function (item) {
            if (item.role === 'user') {
                appendUserBubble(item.text, true);
            } else {
                appendBotResponse(item, true);
            }
        });
    } else {
        renderInitialChat();
    }

    try {
        if (sessionStorage.getItem('ssa_is_open') === '1') {
            toggleOpen(true);
        }
    } catch (e) {}
})();
