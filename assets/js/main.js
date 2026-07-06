/**
 * TalentForge — main.js
 * Lightweight vanilla JS for UI enhancements.
 * No dependencies. No build step.
 */

/* ── Auto-dismiss flash messages ───────────────────────────────────────────── */
document.querySelectorAll('.flash').forEach(el => {
    setTimeout(() => {
        el.style.transition = 'opacity 0.5s ease';
        el.style.opacity    = '0';
        setTimeout(() => el.remove(), 500);
    }, 4000);
});

/* ── Search input: highlight matching skill chips on type ──────────────────── */
const searchInput = document.getElementById('searchInput');
if (searchInput) {
    searchInput.addEventListener('input', () => {
        const val = searchInput.value.toLowerCase().trim();
        document.querySelectorAll('.chip').forEach(chip => {
            const match = val && chip.textContent.toLowerCase().includes(val);
            chip.classList.toggle('chip--active', match);
        });
    });
}

/* ── Confirm before deleting a project ─────────────────────────────────────── */
document.querySelectorAll('.delete-form').forEach(form => {
    form.addEventListener('submit', e => {
        if (!confirm('Delete this project permanently? This cannot be undone.')) {
            e.preventDefault();
        }
    });
});

/* ── Character count for textareas ────────────────────────────────────────── */
document.querySelectorAll('textarea[maxlength]').forEach(ta => {
    const max = parseInt(ta.getAttribute('maxlength'), 10);
    const hint = document.createElement('small');
    hint.style.cssText = 'display:block;text-align:right;color:#8a879e;font-size:.75rem;margin-top:2px;';
    ta.parentNode.insertBefore(hint, ta.nextSibling);
    const update = () => hint.textContent = `${ta.value.length}/${max}`;
    ta.addEventListener('input', update);
    update();
});

/* ── Password strength indicator ───────────────────────────────────────────── */
const pwField = document.getElementById('password');
if (pwField) {
    const bar = document.createElement('div');
    bar.style.cssText = 'height:3px;border-radius:3px;margin-top:4px;transition:all .3s;background:#2e2c4a;';
    const fill = document.createElement('div');
    fill.style.cssText = 'height:100%;border-radius:3px;transition:all .3s;width:0';
    bar.appendChild(fill);
    pwField.parentNode.appendChild(bar);

    pwField.addEventListener('input', () => {
        const v = pwField.value;
        let score = 0;
        if (v.length >= 8)  score++;
        if (v.length >= 12) score++;
        if (/[A-Z]/.test(v)) score++;
        if (/[0-9]/.test(v)) score++;
        if (/[^a-zA-Z0-9]/.test(v)) score++;

        const colours = ['#ff5f78','#f5c542','#2dd4a0','#2dd4a0','#5b6af5'];
        fill.style.width      = (score / 5 * 100) + '%';
        fill.style.background = colours[score - 1] || '#2e2c4a';
    });
}

/* ── Smooth scroll-to-bottom for chat (in case JS runs before DOM settles) ── */
function scrollChatToBottom() {
    const thread = document.getElementById('chatThread');
    if (thread) thread.scrollTop = thread.scrollHeight;
}
window.addEventListener('load', scrollChatToBottom);
