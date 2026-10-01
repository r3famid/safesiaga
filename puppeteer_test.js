const puppeteer = require('puppeteer');

(async () => {
  const browser = await puppeteer.launch({
    executablePath: 'C:\\Users\\Yuma Eka\\.cache\\puppeteer\\chrome\\win64-153.0.8010.36\\chrome-win64\\chrome.exe'
  });
  const page = await browser.newPage();
  
  page.on('console', msg => console.log('PAGE LOG:', msg.text()));
  page.on('pageerror', error => console.log('PAGE ERROR:', error.message));

  await page.goto('http://localhost/safesiaga/index.php', { waitUntil: 'networkidle2' });

  console.log('Clicking the button...');
  await page.evaluate(() => {
    const btn = document.querySelector('button[onclick*="openHistoryModal(\\\'aceh\\\')"]');
    if (btn) {
      console.log('Button found! Clicking it.');
      btn.click();
    } else {
      console.log('Button NOT found!');
    }
  });

  await new Promise(r => setTimeout(r, 2000));
  await browser.close();
})();
