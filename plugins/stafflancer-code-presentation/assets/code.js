(() => {
    'use strict';
    const languages = { php: 'PHP', json: 'JSON', css: 'CSS', javascript: 'JavaScript', js: 'JavaScript', html: 'HTML', markup: 'HTML', text: 'Plain text' };
    function enhance() {
        document.querySelectorAll('pre.wp-block-code.sl-tutorial-code').forEach((pre) => {
            const code = pre.querySelector('code');
            if (!code || pre.closest('.sl-code-frame') || code.children.length) return;
            const source = code.textContent;
            const lang = Object.keys(languages).find((key) => pre.classList.contains('language-' + key)) || 'text';
            const grammar = { html: 'markup', js: 'javascript' }[lang] || lang;
            const frame = document.createElement('div');
            frame.className = 'sl-code-frame';
            const bar = document.createElement('div');
            bar.className = 'sl-code-toolbar';
            const label = document.createElement('span');
            label.textContent = languages[lang];
            const button = document.createElement('button');
            button.type = 'button';
            button.className = 'sl-code-copy';
            button.textContent = 'Copy code';
            const status = document.createElement('span');
            status.className = 'sl-code-status';
            status.setAttribute('role', 'status');
            status.setAttribute('aria-live', 'polite');
            bar.append(label, button, status);
            pre.before(frame);
            frame.append(bar, pre);
            // Prism escapes the source before inserting highlighting markup.
            // Capture original text first, and never copy generated HTML.
            if (window.StafflancerCodePrism && window.StafflancerCodePrism.languages[grammar] && source.length <= 50000) {
                code.classList.add('language-' + grammar);
                try {
                    const prism = window.StafflancerCodePrism;
                    code.innerHTML = prism.highlight(source, prism.languages[grammar], grammar);
                    if (code.textContent !== source) code.textContent = source;
                }
                catch (_) { code.textContent = source; }
            }
            pre.tabIndex = 0;
            pre.setAttribute('aria-label', languages[lang] + ' code, scrollable');
            let reset;
            button.addEventListener('click', async () => {
                clearTimeout(reset);
                try {
                    if (!navigator.clipboard || !navigator.clipboard.writeText) throw new Error('Clipboard unavailable');
                    await navigator.clipboard.writeText(source);
                    button.textContent = 'Copied';
                    status.textContent = 'Code copied to clipboard.';
                } catch (_) {
                    // No false success claim; select text for a manual copy instead.
                    const selection = window.getSelection();
                    if (selection) {
                        const range = document.createRange();
                        range.selectNodeContents(code);
                        selection.removeAllRanges();
                        selection.addRange(range);
                    }
                    status.textContent = 'Clipboard unavailable. Select and copy the code manually.';
                }
                reset = setTimeout(() => { button.textContent = 'Copy code'; status.textContent = ''; }, 3500);
            });
        });
    }
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', enhance, {once: true});
    else enhance();
})();
