const puppeteer = require('puppeteer');
const path = require('path');

(async () => {
  try {
    const browser = await puppeteer.launch({
      headless: 'new',
      executablePath: 'C:\\Program Files\\Google\\Chrome\\Application\\chrome.exe',
      args: ['--no-sandbox', '--disable-setuid-sandbox']
    });
    const page = await browser.newPage();
    await page.setViewport({ width: 1440, height: 900 });
    await page.goto('http://localhost/safesiaga/e-sertifikat.html', { waitUntil: 'networkidle2', timeout: 30000 });

    const screenshotPath = 'C:\\Users\\Yuma Eka\\.gemini\\antigravity-ide\\brain\\1bce5dc1-da33-4e49-a1bd-89e9731b4969\\e_sertifikat_view.png';
    await page.screenshot({ path: screenshotPath, fullPage: false });
    console.log('E-Sertifikat screenshot saved to:', screenshotPath);
    await browser.close();
  } catch (err) {
    console.error('Error taking screenshot:', err);
  }
})();
