"""Contrast and isolation regression with simulated conflicting theme rules."""
from pathlib import Path
from html import escape
from playwright.sync_api import sync_playwright
root = Path(__file__).resolve().parents[1]
samples = {
    'php': '<?php // Comment\nfunction hello($name) { return "Hello" . $name; }',
    'json': '{"title": "Example", "enabled": true, "count": 2}',
    'css': '.card { color: #fff; }',
    'javascript': 'const x = /pattern/; console.log("hello", 1);',
    'html': '<a href="/example">Example</a>',
    'text': 'directory/' + 'long-name-' * 60,
}
# Mimic the conflicting light/dark article styles; this is not the actual Stafflancer theme.
theme = '''.entry-content pre.wp-block-code {background:#f6f8fa!important;color:#171717!important;border-radius:12px;margin:24px 0;padding:24px}
.entry-content pre.wp-block-code code {background:#f6f8fa!important;color:#171717!important}
.dark .entry-content pre.wp-block-code {background:#222!important;color:white!important}
.dark .entry-content pre.wp-block-code code {background:#222!important;color:white!important}
.entry-content a {color:purple;text-decoration:underline}.entry-content code {color:#713f12;background:#eee}'''
html = '<!doctype html><meta name="viewport" content="width=device-width,initial-scale=1"><main class="entry-content"><p id="outside">Ordinary <code id="inline">inline code</code> <a id="link" href="#">link</a></p><pre id="unmarked" class="wp-block-code"><code>ordinary code</code></pre>' + ''.join('<pre class="wp-block-code sl-tutorial-code language-'+lang+'"><code>'+escape(source)+'</code></pre>' for lang,source in samples.items())+'</main>'
probe = '''() => ['#outside','#inline','#link','#unmarked','#unmarked code'].map(s=>{const e=document.querySelector(s),c=getComputedStyle(e);return [e.outerHTML,c.color,c.backgroundColor,c.padding,c.margin,c.textDecorationLine]})'''
contrast_js = '''() => {
 const rgb = s => s.match(/[\\d.]+/g).slice(0,3).map(Number);
 const lum = c => rgb(c).map(v=>{v/=255;return v<=.04045?v/12.92:((v+.055)/1.055)**2.4}).reduce((s,v,i)=>s+v*[.2126,.7152,.0722][i],0);
 const ratio=(a,b)=>(Math.max(lum(a),lum(b))+.05)/(Math.min(lum(a),lum(b))+.05);
 return Array.from(document.querySelectorAll('.sl-code-frame > pre.wp-block-code.sl-tutorial-code')).map(pre=>{
  const bg=getComputedStyle(pre).backgroundColor,code=pre.querySelector('code');
  const nodes=[code,...code.querySelectorAll('.token')];
  return {lang:pre.className,bg,min:Math.min(...nodes.map(n=>ratio(getComputedStyle(n).color,bg))),transparent:nodes.every(n=>getComputedStyle(n).backgroundColor==='rgba(0, 0, 0, 0)')};
 });
}'''
with sync_playwright() as p:
    browser = p.chromium.launch(executable_path='/usr/bin/chromium', args=['--no-sandbox'])
    for mode in ('light','dark'):
        for width in (390,1280):
            page = browser.new_page(viewport={'width':width,'height':900})
            page.set_content(html)
            page.add_style_tag(content=theme)
            if mode=='dark': page.evaluate("document.documentElement.classList.add('dark')")
            before=page.evaluate(probe)
            page.add_style_tag(path=str(root/'assets'/'code.css'))
            page.add_script_tag(path=str(root/'assets'/'prism-bundle.js'))
            page.add_script_tag(path=str(root/'assets'/'code.js'))
            page.wait_for_selector('.sl-code-copy')
            after=page.evaluate(probe)
            assert before==after, (mode,width,'unmarked content style changed')
            results=page.evaluate(contrast_js)
            assert len(results)==6 and all(r['bg']=='rgb(246, 248, 250)' and r['min']>=4.5 and r['transparent'] for r in results), results
            assert all(page.locator('.sl-code-frame code').nth(i).text_content()==v for i,v in enumerate(samples.values()))
            assert page.evaluate('document.documentElement.scrollWidth<=innerWidth'), (mode,width,'overflow')
            print(f'PASS {mode} {width}px: six blocks, minimum contrast {min(r["min"] for r in results):.2f}:1, ordinary content unchanged, no page overflow')
            page.close()
    browser.close()
