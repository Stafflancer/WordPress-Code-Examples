from pathlib import Path
from html import escape
from http.server import ThreadingHTTPServer, SimpleHTTPRequestHandler
from functools import partial
from threading import Thread
from playwright.sync_api import sync_playwright
root=Path(__file__).resolve().parents[1]
samples={'php':'<?php echo "Hello"; ?>\n<?php $value = 1; ?>', 'json':'{"title": "Example", "enabled": true}', 'css':'.card { color: #fff; }', 'javascript':'const example = 42;', 'html':'<script>window.__unsafe = true;</script>', 'text':'directory/'+'long-file-name-'*20}
fixture=root/'tests'/'fixture.html'
fixture.write_text('<!doctype html><meta name="viewport" content="width=device-width,initial-scale=1"><link rel="stylesheet" href="../assets/code.css"><main style="max-width:800px;margin:auto">'+''.join('<pre class="wp-block-code sl-tutorial-code language-'+lang+'"><code>'+escape(text)+'</code></pre>' for lang,text in samples.items())+'<pre id="unmarked" class="wp-block-code"><code>untouched</code></pre></main><script src="../assets/prism-bundle.js"></script><script src="../assets/code.js"></script>')
server=ThreadingHTTPServer(('127.0.0.1',0),partial(SimpleHTTPRequestHandler,directory=str(root)));Thread(target=server.serve_forever,daemon=True).start()
url='https://fixture.test/tests/fixture.html'
try:
 with sync_playwright() as p:
  browser=p.chromium.launch(executable_path='/usr/bin/chromium',args=['--no-sandbox'])
  context=browser.new_context(viewport={'width':390,'height':844},permissions=['clipboard-read','clipboard-write']);page=context.new_page();errors=[];page.on('pageerror',lambda e: errors.append(str(e)))
  
  page.set_content(fixture.read_text().split('<script src=')[0].replace('<link rel="stylesheet" href="../assets/code.css">',''))
  page.add_style_tag(path=str(root/'assets'/'code.css'))
  page.evaluate("Object.defineProperty(navigator,'clipboard',{configurable:true,value:{writeText:text=>{window.__copied=text;return Promise.resolve();}}})")
  page.evaluate('window.Prism = { sentinel: true };')
  page.add_script_tag(path=str(root/'assets'/'prism-bundle.js'))
  assert page.evaluate('window.Prism.sentinel === true && !window.Prism.languages && !!window.StafflancerCodePrism.languages.php');print('PASS existing Prism global preserved')
  page.add_script_tag(path=str(root/'assets'/'code.js'))
  page.wait_for_selector('.sl-code-copy',timeout=4000);assert page.locator('.sl-code-frame').count()==6;print('PASS six marked blocks enhanced')
  assert page.locator('#unmarked').evaluate("e=>!e.closest('.sl-code-frame') && e.textContent==='untouched'");print('PASS unmarked block unchanged')
  for i,(lang,source) in enumerate(samples.items()):
   code=page.locator('.sl-code-frame code').nth(i);assert code.text_content()==source,(lang,code.text_content());
   if lang!='text': assert code.locator('.token').count()>0,lang
  print('PASS five languages highlighted; all six original strings unchanged')
  assert not page.evaluate('window.__unsafe === true');assert page.locator('pre code script').count()==0;print('PASS escaped HTML displayed, not executed')
  page.locator('.sl-code-copy').first.click();assert page.evaluate('window.__copied')==samples['php'];assert page.locator('.sl-code-copy').first.text_content()=='Copied';print('PASS mocked clipboard receives exact PHP text')
  assert page.locator('pre.language-text').evaluate('e=>e.scrollWidth>e.clientWidth');assert page.evaluate('document.documentElement.scrollWidth <= innerWidth');print('PASS horizontal scroll inside mobile code block; no page overflow')
  assert not errors,errors;print('PASS no browser JavaScript errors')
  page.evaluate("Object.defineProperty(navigator,'clipboard',{configurable:true,value:{writeText:()=>Promise.reject(new Error('denied'))}})");page.locator('.sl-code-copy').nth(1).click();assert page.locator('.sl-code-status').nth(1).text_content().startswith('Clipboard unavailable');assert page.evaluate('getSelection().toString()')==samples['json'];print('PASS clipboard failure provides manual-copy fallback')
  browser.close()
finally:
 server.shutdown();fixture.unlink(missing_ok=True)
