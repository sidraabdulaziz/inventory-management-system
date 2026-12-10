from playwright.sync_api import sync_playwright
from pathlib import Path
p=Path(__file__).resolve().parents[1]; html=(p/'preview.html').read_text()
with sync_playwright() as pw:
 b=pw.chromium.launch(executable_path='/usr/bin/chromium',args=['--no-sandbox'])
 page=b.new_page(viewport={'width':1440,'height':1000},accept_downloads=True)
 errors=[];page.on('pageerror',lambda e:errors.append(str(e)))
 page.set_content(html,wait_until='load');page.screenshot(path=str(p/'screenshots/dashboard.png'),full_page=True)
 page.locator('[data-series="received"]').click();assert page.locator('.issued.faded').count()==7
 page.locator('.received').first.click();assert 'received' in page.locator('#chart-note').inner_text()
 page.locator('[data-nav="stock"]').click();page.locator('[data-page="stock"]').wait_for(state="visible");assert page.locator('#stock-table tbody tr:visible').count()==24
 page.locator('#warehouse').select_option('2');assert page.locator('#stock-table tbody tr:visible').count()==8
 page.locator('#low-only').check();assert page.locator('#stock-table tbody tr:visible').count()==2
 with page.expect_download() as d:page.locator('[data-export="stock-table"]').click()
 assert d.value.suggested_filename=='stock-table.csv';page.screenshot(path=str(p/'screenshots/stock.png'),full_page=True)
 for name in ['operations','purchases','history','catalog']:
  page.locator('[data-nav="'+name+'"]').click();page.locator('[data-page="'+name+'"]').wait_for(state="visible")
  if name=='operations':page.screenshot(path=str(p/'screenshots/operations.png'),full_page=True)
  if name=='purchases':page.screenshot(path=str(p/'screenshots/purchases.png'),full_page=True)
 page.locator('[data-nav="history"]').click();page.locator('#kind').select_option('issue');assert page.locator('#history-table tbody tr:visible').count()==1
 for w in [320,390,768,1024,1440]:
  page.set_viewport_size({'width':w,'height':900});page.evaluate("location.hash='overview'");page.wait_for_timeout(80)
  assert page.evaluate('document.documentElement.scrollWidth<=innerWidth'),w
  if w==390:page.screenshot(path=str(p/'screenshots/mobile.png'),full_page=True);page.locator('#menu').click();page.locator('[data-nav="stock"]').click();page.locator('[data-page="stock"]').wait_for(state="visible")
 assert not errors,errors
 print('Browser checks passed: navigation, filters, chart, CSV and 5 viewport widths.')
 b.close()
