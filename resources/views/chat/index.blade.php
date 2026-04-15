<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="AI Asset Management — Chat with your inventory using natural language powered by Google Gemini.">
    <title>AI Asset Manager — Chat</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">

    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --bg:           #080b11;
            --surface:      #0f1320;
            --surface-2:    #161c2e;
            --surface-3:    #1e2540;
            --border:       rgba(255,255,255,.06);
            --border-2:     rgba(255,255,255,.1);
            --accent:       #6c63ff;
            --accent-2:     #a78bfa;
            --accent-glow:  rgba(108,99,255,.2);
            --text:         #e2e8f0;
            --text-muted:   #64748b;
            --text-dim:     #94a3b8;
            --success:      #10b981;
            --warning:      #f59e0b;
            --danger:       #ef4444;
            --user-bubble:  linear-gradient(135deg, #6c63ff, #a78bfa);
            --ai-bubble:    #161c2e;
            --radius:       16px;
            --radius-sm:    10px;
            --shadow-lg:    0 20px 60px rgba(0,0,0,.5);
        }

        html, body { height: 100%; font-family: 'Inter', sans-serif; background: var(--bg); color: var(--text); }

        /* ── Layout ── */
        .app {
            display: grid;
            grid-template-columns: 280px 1fr;
            height: 100vh;
            overflow: hidden;
        }

        /* ── Sidebar ── */
        .sidebar {
            background: var(--surface);
            border-right: 1px solid var(--border);
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        .sidebar-brand {
            padding: 24px 20px 20px;
            border-bottom: 1px solid var(--border);
        }
        .brand-logo {
            display: flex; align-items: center; gap: 12px;
            text-decoration: none; margin-bottom: 16px;
        }
        .brand-icon {
            width: 42px; height: 42px; border-radius: 12px;
            background: linear-gradient(135deg, var(--accent), var(--accent-2));
            display: grid; place-items: center;
            font-size: 1.3rem;
            box-shadow: 0 4px 15px var(--accent-glow);
            flex-shrink: 0;
        }
        .brand-name { font-size: 1rem; font-weight: 700; color: var(--text); line-height: 1.2; }
        .brand-sub  { font-size: .7rem; color: var(--text-muted); letter-spacing: .05em; }

        .ai-status {
            display: flex; align-items: center; gap: 8px;
            background: rgba(16,185,129,.08);
            border: 1px solid rgba(16,185,129,.2);
            border-radius: 8px;
            padding: 8px 12px;
        }
        .status-dot { width: 8px; height: 8px; border-radius: 50%; background: var(--success); animation: pulse 2s infinite; flex-shrink: 0; }
        @keyframes pulse { 0%,100%{opacity:1;} 50%{opacity:.4;} }
        .status-text { font-size: .75rem; color: var(--success); font-weight: 500; }

        /* Quick actions */
        .quick-section { padding: 16px 20px; border-bottom: 1px solid var(--border); }
        .quick-label { font-size: .65rem; font-weight: 600; text-transform: uppercase; letter-spacing: .1em; color: var(--text-muted); margin-bottom: 10px; }
        .quick-btn {
            display: flex; align-items: center; gap: 8px;
            width: 100%; padding: 9px 12px;
            background: transparent; border: 1px solid var(--border);
            border-radius: var(--radius-sm); cursor: pointer;
            font-family: 'Inter', sans-serif; font-size: .78rem; color: var(--text-dim);
            text-align: left; transition: all .2s; margin-bottom: 6px;
        }
        .quick-btn:hover { background: var(--surface-2); color: var(--text); border-color: var(--border-2); }
        .quick-btn:last-child { margin-bottom: 0; }
        .quick-btn .q-icon { font-size: .9rem; flex-shrink: 0; }

        /* Functions reference */
        .fn-section { padding: 16px 20px; flex: 1; overflow-y: auto; }
        .fn-item {
            background: var(--surface-2);
            border: 1px solid var(--border);
            border-radius: var(--radius-sm);
            padding: 9px 12px;
            margin-bottom: 8px;
            font-size: .72rem;
        }
        .fn-name { font-family: 'JetBrains Mono', monospace; color: var(--accent-2); margin-bottom: 3px; font-size: .7rem; font-weight: 500; }
        .fn-desc { color: var(--text-muted); line-height: 1.4; }

        .sidebar-footer {
            padding: 14px 20px;
            border-top: 1px solid var(--border);
            display: flex; align-items: center; justify-content: space-between;
        }
        .sidebar-footer span { font-size: .72rem; color: var(--text-muted); }
        .nav-inv {
            font-size: .72rem; color: var(--accent-2);
            text-decoration: none; padding: 5px 10px;
            border: 1px solid rgba(108,99,255,.3);
            border-radius: 6px; transition: all .2s;
        }
        .nav-inv:hover { background: var(--accent-glow); }

        /* ── Chat panel ── */
        .chat-panel {
            display: flex;
            flex-direction: column;
            height: 100vh;
            overflow: hidden;
        }

        .chat-header {
            background: var(--surface);
            border-bottom: 1px solid var(--border);
            padding: 16px 28px;
            display: flex; align-items: center; justify-content: space-between;
            flex-shrink: 0;
        }
        .chat-header-left { display: flex; align-items: center; gap: 12px; }
        .chat-avatar {
            width: 40px; height: 40px; border-radius: 50%;
            background: linear-gradient(135deg, var(--accent), var(--accent-2));
            display: grid; place-items: center; font-size: 1.2rem;
            box-shadow: 0 4px 12px var(--accent-glow);
        }
        .chat-header-title { font-size: .95rem; font-weight: 600; }
        .chat-header-sub   { font-size: .72rem; color: var(--text-muted); margin-top: 1px; }

        .clear-btn {
            background: transparent; border: 1px solid var(--border);
            border-radius: var(--radius-sm); padding: 7px 14px;
            font-family: 'Inter', sans-serif; font-size: .78rem;
            color: var(--text-muted); cursor: pointer; transition: all .2s;
        }
        .clear-btn:hover { background: var(--surface-2); color: var(--text); }

        /* ── Messages area ── */
        .messages-area {
            flex: 1;
            overflow-y: auto;
            padding: 28px;
            display: flex;
            flex-direction: column;
            gap: 20px;
            scroll-behavior: smooth;
        }
        .messages-area::-webkit-scrollbar { width: 5px; }
        .messages-area::-webkit-scrollbar-track { background: transparent; }
        .messages-area::-webkit-scrollbar-thumb { background: var(--surface-3); border-radius: 10px; }

        /* Welcome state */
        .welcome {
            display: flex; flex-direction: column; align-items: center;
            justify-content: center; flex: 1; text-align: center;
            padding: 40px;
        }
        .welcome-icon { font-size: 4rem; margin-bottom: 16px; }
        .welcome-title { font-size: 1.6rem; font-weight: 800; margin-bottom: 8px;
            background: linear-gradient(135deg, var(--text), var(--accent-2));
            -webkit-background-clip: text; -webkit-text-fill-color: transparent;
        }
        .welcome-sub { font-size: .9rem; color: var(--text-muted); max-width: 400px; line-height: 1.6; }

        /* Message bubbles */
        .msg {
            display: flex;
            gap: 12px;
            animation: msgIn .3s ease;
        }
        @keyframes msgIn { from{opacity:0;transform:translateY(10px);} to{opacity:1;transform:translateY(0);} }

        .msg.user { flex-direction: row-reverse; }
        .msg-avatar {
            width: 34px; height: 34px; border-radius: 50%; flex-shrink: 0;
            display: grid; place-items: center; font-size: 1rem; margin-top: 4px;
        }
        .msg.user .msg-avatar {
            background: linear-gradient(135deg, var(--accent), var(--accent-2));
            box-shadow: 0 4px 10px var(--accent-glow);
        }
        .msg.ai .msg-avatar { background: var(--surface-3); border: 1px solid var(--border-2); }

        .msg-body { display: flex; flex-direction: column; gap: 6px; max-width: 75%; }
        .msg.user .msg-body { align-items: flex-end; }

        .bubble {
            padding: 12px 16px;
            border-radius: var(--radius);
            font-size: .875rem;
            line-height: 1.65;
            word-break: break-word;
        }
        .msg.user .bubble {
            background: var(--user-bubble);
            color: #fff;
            border-bottom-right-radius: 4px;
        }
        .msg.ai .bubble {
            background: var(--ai-bubble);
            border: 1px solid var(--border-2);
            color: var(--text);
            border-bottom-left-radius: 4px;
        }
        .bubble strong { font-weight: 600; }
        .msg-time { font-size: .65rem; color: var(--text-muted); padding: 0 4px; }

        /* Function call badge */
        .fn-badge {
            display: inline-flex; align-items: center; gap: 6px;
            background: rgba(108,99,255,.1); border: 1px solid rgba(108,99,255,.25);
            border-radius: 6px; padding: 3px 10px;
            font-family: 'JetBrains Mono', monospace; font-size: .68rem; color: var(--accent-2);
        }

        /* Data cards */
        .data-cards { display: flex; flex-direction: column; gap: 8px; margin-top: 8px; }
        .data-card {
            background: var(--surface-3);
            border: 1px solid var(--border-2);
            border-radius: var(--radius-sm);
            padding: 10px 14px;
            font-size: .8rem;
        }
        .data-card-row { display: flex; justify-content: space-between; align-items: center; padding: 3px 0; }
        .d-label { color: var(--text-muted); font-size: .72rem; }
        .d-val   { color: var(--text); font-weight: 500; font-size: .78rem; }
        .status-pill {
            display: inline-flex; align-items: center; gap: 4px;
            padding: 2px 8px; border-radius: 20px; font-size: .68rem; font-weight: 600;
        }
        .status-pill::before { content:''; width:5px;height:5px;border-radius:50%; }
        .pill-available { background:rgba(16,185,129,.12); color:#34d399; }
        .pill-available::before { background:var(--success); }
        .pill-assigned  { background:rgba(108,99,255,.12); color:var(--accent-2); }
        .pill-assigned::before  { background:var(--accent); }
        .pill-damaged   { background:rgba(239,68,68,.12); color:#f87171; }
        .pill-damaged::before   { background:var(--danger); }

        /* Error bubble */
        .error-bubble {
            background: rgba(239,68,68,.08);
            border: 1px solid rgba(239,68,68,.25);
            border-bottom-left-radius: 4px;
        }
        .error-bubble .err-text { color: #fca5a5; }

        /* Thinking indicator */
        .thinking { display: flex; gap: 5px; align-items: center; padding: 10px 14px; }
        .thinking span {
            width: 7px; height: 7px; border-radius: 50%; background: var(--accent-2);
            animation: bounce 1.2s infinite ease-in-out;
        }
        .thinking span:nth-child(2){ animation-delay:.2s; }
        .thinking span:nth-child(3){ animation-delay:.4s; }
        @keyframes bounce { 0%,80%,100%{transform:scale(.7);opacity:.5;} 40%{transform:scale(1);opacity:1;} }
        .thinking-status {
            font-size: .7rem; color: var(--text-muted); margin-top: 5px;
            padding: 0 14px 10px;
            animation: fadeInSoft .4s ease;
        }
        .thinking-status.retrying { color: var(--warning); }
        @keyframes fadeInSoft { from{opacity:0;} to{opacity:1;} }

        /* ── Input area ── */
        .input-area {
            background: var(--surface);
            border-top: 1px solid var(--border);
            padding: 16px 28px;
            flex-shrink: 0;
        }
        .input-row {
            display: flex; gap: 10px; align-items: flex-end;
            background: var(--surface-2);
            border: 1px solid var(--border-2);
            border-radius: 14px;
            padding: 8px 12px;
            transition: border-color .2s, box-shadow .2s;
        }
        .input-row:focus-within {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px var(--accent-glow);
        }
        #chat-input {
            flex: 1; background: transparent; border: none; outline: none;
            font-family: 'Inter', sans-serif; font-size: .875rem; color: var(--text);
            resize: none; max-height: 120px; line-height: 1.5; padding: 4px 0;
        }
        #chat-input::placeholder { color: var(--text-muted); }
        .send-btn {
            width: 38px; height: 38px; border-radius: 10px; flex-shrink: 0;
            background: linear-gradient(135deg, var(--accent), var(--accent-2));
            border: none; cursor: pointer; display: grid; place-items: center;
            font-size: 1rem; transition: all .2s;
            box-shadow: 0 4px 10px var(--accent-glow);
        }
        .send-btn:hover:not(:disabled) { transform: scale(1.05); }
        .send-btn:disabled { opacity: .4; cursor: not-allowed; transform: none; }
        .input-hint { font-size: .7rem; color: var(--text-muted); margin-top: 6px; text-align: center; }

        /* ── Responsive ── */
        @media (max-width: 768px) {
            .app { grid-template-columns: 1fr; }
            .sidebar { display: none; }
        }
    </style>
</head>
<body>
<div class="app">

    <!-- ── Sidebar ── -->
    <aside class="sidebar">
        <div class="sidebar-brand">
            <a href="#" class="brand-logo">
                <div class="brand-icon">🤖</div>
                <div>
                    <div class="brand-name">AI Asset Manager</div>
                    <div class="brand-sub">Powered by Gemini</div>
                </div>
            </a>
            <div class="ai-status">
                <div class="status-dot"></div>
                <span class="status-text">Gemini 2.0 Flash · Active</span>
            </div>
        </div>

        <div class="quick-section">
            <div class="quick-label">Quick Commands</div>
            <button class="quick-btn" onclick="sendQuick('Show all unassigned assets')">
                <span class="q-icon">📋</span> Show unassigned assets
            </button>
            <button class="quick-btn" onclick="sendQuick('Assign a laptop to John')">
                <span class="q-icon">💻</span> Assign laptop to John
            </button>
            <button class="quick-btn" onclick="sendQuick('What assets does Sarah have?')">
                <span class="q-icon">🔍</span> Assets for Sarah
            </button>
            <button class="quick-btn" onclick="sendQuick('Mark asset 1 as damaged')">
                <span class="q-icon">⚠️</span> Mark asset damaged
            </button>
        </div>

        <div class="fn-section">
            <div class="quick-label">Available Functions</div>
            <div class="fn-item">
                <div class="fn-name">assign_asset()</div>
                <div class="fn-desc">Assign an available asset to an employee</div>
            </div>
            <div class="fn-item">
                <div class="fn-name">get_unassigned_assets()</div>
                <div class="fn-desc">List all available (unassigned) assets</div>
            </div>
            <div class="fn-item">
                <div class="fn-name">mark_asset_damaged()</div>
                <div class="fn-desc">Mark an asset as damaged by ID</div>
            </div>
            <div class="fn-item">
                <div class="fn-name">get_assets_by_employee()</div>
                <div class="fn-desc">Get all assets assigned to an employee</div>
            </div>
        </div>

        <div class="sidebar-footer">
            <span>© {{ date('Y') }} AI Inventory</span>
            <a href="{{ route('inventory.index') }}" class="nav-inv">📦 Inventory</a>
        </div>
    </aside>

    <!-- ── Chat Panel ── -->
    <div class="chat-panel">
        <header class="chat-header">
            <div class="chat-header-left">
                <div class="chat-avatar">🤖</div>
                <div>
                    <div class="chat-header-title">Asset Management AI</div>
                    <div class="chat-header-sub">Type in plain English — I'll handle the rest</div>
                </div>
            </div>
            <button class="clear-btn" id="clear-btn" onclick="clearChat()">🗑 Clear Chat</button>
        </header>

        <!-- Messages -->
        <div class="messages-area" id="messages-area">
            <div class="welcome" id="welcome-screen">
                <div class="welcome-icon">🤖</div>
                <div class="welcome-title">Hello! I'm your Asset AI</div>
                <div class="welcome-sub">
                    Ask me anything about your assets in plain English. I'll understand your intent
                    and make it happen — securely, without touching the database directly.
                </div>
            </div>
        </div>

        <!-- Input -->
        <div class="input-area">
            <div class="input-row">
                <textarea id="chat-input" rows="1"
                    placeholder="e.g. Assign a laptop to Alice, or Show all unassigned assets…"
                    oninput="autoResize(this)"
                    onkeydown="handleKey(event)"></textarea>
                <button class="send-btn" id="send-btn" onclick="sendMessage()" title="Send (Enter)">➤</button>
            </div>
            <div class="input-hint">Press <kbd style="background:var(--surface-3);padding:1px 5px;border-radius:4px;font-size:.65rem;">Enter</kbd> to send · <kbd style="background:var(--surface-3);padding:1px 5px;border-radius:4px;font-size:.65rem;">Shift+Enter</kbd> for new line</div>
        </div>
    </div>
</div>

<script>
const messagesArea = document.getElementById('messages-area');
const chatInput    = document.getElementById('chat-input');
const sendBtn      = document.getElementById('send-btn');
const welcomeScreen= document.getElementById('welcome-screen');
const csrfToken    = document.querySelector('meta[name="csrf-token"]').content;

let isLoading = false;

// ── Auto-resize textarea ──
function autoResize(el) {
    el.style.height = 'auto';
    el.style.height = Math.min(el.scrollHeight, 120) + 'px';
}

// ── Keyboard handler ──
function handleKey(e) {
    if (e.key === 'Enter' && !e.shiftKey) {
        e.preventDefault();
        sendMessage();
    }
}

// ── Quick command ──
function sendQuick(text) {
    chatInput.value = text;
    sendMessage();
}

// ── Clear chat ──
function clearChat() {
    messagesArea.innerHTML = '';
    messagesArea.appendChild(welcomeScreen);
    welcomeScreen.style.display = 'flex';
}

// ── Append user bubble ──
function appendUser(text) {
    welcomeScreen.style.display = 'none';
    const time = new Date().toLocaleTimeString('en-IN', { hour: '2-digit', minute: '2-digit' });
    const el = document.createElement('div');
    el.className = 'msg user';
    el.innerHTML = `
        <div class="msg-avatar">👤</div>
        <div class="msg-body">
            <div class="bubble">${escHtml(text)}</div>
            <div class="msg-time">${time}</div>
        </div>`;
    messagesArea.appendChild(el);
    scrollBottom();
    return el;
}

// ── Append AI thinking ──
function appendThinking() {
    const el = document.createElement('div');
    el.className = 'msg ai';
    el.id = 'thinking-msg';
    el.innerHTML = `
        <div class="msg-avatar">🤖</div>
        <div class="msg-body">
            <div class="bubble ai-bubble">
                <div class="thinking"><span></span><span></span><span></span></div>
                <div class="thinking-status" id="thinking-status">Contacting Gemini AI…</div>
            </div>
        </div>`;
    messagesArea.appendChild(el);
    scrollBottom();
}

// ── Update thinking status text ──
function setThinkingStatus(text, isRetrying = false) {
    const el = document.getElementById('thinking-status');
    if (!el) return;
    el.textContent = text;
    el.className = 'thinking-status' + (isRetrying ? ' retrying' : '');
}

// ── Remove thinking indicator ──
function removeThinking() {
    document.getElementById('thinking-msg')?.remove();
}

// ── Append AI response ──
function appendAI(data) {
    const time = new Date().toLocaleTimeString('en-IN', { hour: '2-digit', minute: '2-digit' });
    const el   = document.createElement('div');
    el.className = 'msg ai';

    // Determine function call badge
    const fnBadge = data.function_call
        ? `<div style="margin-bottom:8px;"><span class="fn-badge">⚡ ${escHtml(data.function_call.name)}()</span></div>`
        : '';

    // AI error / explanatory text
    const isErr = data.status === 'error';
    const bubbleClass = isErr ? 'bubble error-bubble' : 'bubble';
    const icon = isErr ? '❌ ' : '';

    // Parse markdown bold (**text**) in message
    const msgHtml = parseMarkdown(data.message || '');

    // Build data cards if any
    const cards = buildDataCards(data.data, data.function_call);

    el.innerHTML = `
        <div class="msg-avatar">🤖</div>
        <div class="msg-body" style="max-width:80%;">
            ${fnBadge}
            <div class="${bubbleClass}">
                <div class="${isErr ? 'err-text' : ''}">${icon}${msgHtml}</div>
            </div>
            ${cards}
            <div class="msg-time">${time}</div>
        </div>`;
    messagesArea.appendChild(el);
    scrollBottom();
}

// ── Build data cards from response data ──
function buildDataCards(data, fnCall) {
    if (!data || (!data.assets && !data.asset)) return '';

    const fnName = fnCall?.name;
    let html = '<div class="data-cards">';

    const assets = data.assets || (data.asset ? [data.asset] : []);
    if (assets.length === 0) return '';

    assets.forEach(a => {
        const statusClass = {available: 'pill-available', assigned: 'pill-assigned', damaged: 'pill-damaged'}[a.status] || 'pill-available';
        const employeeRow = a.employee
            ? `<div class="data-card-row"><span class="d-label">Assigned To</span><span class="d-val">👤 ${escHtml(a.employee.name)}</span></div>`
            : '';
        const serialRow = a.serial_number
            ? `<div class="data-card-row"><span class="d-label">Serial #</span><span class="d-val" style="font-family:'JetBrains Mono',monospace;font-size:.7rem;">${escHtml(a.serial_number)}</span></div>`
            : '';
        html += `
            <div class="data-card">
                <div class="data-card-row">
                    <span class="d-val" style="font-weight:600;">📦 ${escHtml(a.name)}</span>
                    <span class="status-pill ${statusClass}">${a.status}</span>
                </div>
                <div class="data-card-row"><span class="d-label">ID / Type</span><span class="d-val">#${a.id} · ${escHtml(a.type)}</span></div>
                ${serialRow}
                ${employeeRow}
            </div>`;
    });
    html += '</div>';
    return html;
}

// ── Send message ──
async function sendMessage() {
    const text = chatInput.value.trim();
    if (!text || isLoading) return;

    isLoading = true;
    sendBtn.disabled = true;
    chatInput.value = '';
    chatInput.style.height = 'auto';

    appendUser(text);
    appendThinking();

    // After 6s without a response, show a 'retrying' hint
    // (server may be waiting between model fallbacks)
    const retryHintTimer = setTimeout(() => {
        setThinkingStatus('⏳ Rate limited — trying fallback model…', true);
    }, 6000);

    // After 20s, show a longer wait hint
    const longWaitTimer = setTimeout(() => {
        setThinkingStatus('⏳ Still working — model fallback in progress (may take ~30s)…', true);
    }, 20000);

    try {
        const res = await fetch('{{ route("chat.message") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'Accept':       'application/json',
            },
            body: JSON.stringify({ message: text }),
        });

        clearTimeout(retryHintTimer);
        clearTimeout(longWaitTimer);

        const json = await res.json();
        removeThinking();

        if (!res.ok) {
            appendAI({ status:'error', message: json.message || 'Server error ('+res.status+')' });
        } else {
            appendAI(json);
        }
    } catch (err) {
        clearTimeout(retryHintTimer);
        clearTimeout(longWaitTimer);
        removeThinking();
        appendAI({ status:'error', message: 'Network error: ' + err.message });
    } finally {
        isLoading = false;
        sendBtn.disabled = false;
        chatInput.focus();
    }
}

// ── Scroll to bottom ──
function scrollBottom() {
    requestAnimationFrame(() => {
        messagesArea.scrollTop = messagesArea.scrollHeight;
    });
}

// ── Escape HTML ──
function escHtml(str) {
    return String(str ?? '')
        .replace(/&/g,'&amp;')
        .replace(/</g,'&lt;')
        .replace(/>/g,'&gt;')
        .replace(/"/g,'&quot;');
}

// ── Parse basic markdown bold (**text**) ──
function parseMarkdown(str) {
    return escHtml(str).replace(/\*\*(.+?)\*\*/g, '<strong>$1</strong>');
}

// ── Focus on load ──
chatInput.focus();
</script>
</body>
</html>
