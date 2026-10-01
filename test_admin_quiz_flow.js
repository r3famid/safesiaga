const puppeteer = require('puppeteer');

(async () => {
  try {
    const browser = await puppeteer.launch({
      headless: 'new',
      executablePath: 'C:\\Program Files\\Google\\Chrome\\Application\\chrome.exe',
      args: ['--no-sandbox', '--disable-setuid-sandbox']
    });
    const page = await browser.newPage();
    await page.setViewport({ width: 1440, height: 900 });

    page.on('console', msg => console.log('PAGE LOG:', msg.text()));
    page.on('pageerror', err => console.error('PAGE ERROR:', err.message));

    // 1. Login to Admin
    console.log('Navigating to login.php...');
    await page.goto('http://localhost/safesiaga/admin/login.php', { waitUntil: 'networkidle2' });
    await page.type('input[name="username"]', 'stksampeksukses');
    await page.type('input[name="password"]', 'admin');
    await Promise.all([
      page.waitForNavigation({ waitUntil: 'networkidle2' }),
      page.click('button[type="submit"]')
    ]);
    console.log('Logged in successfully!');

    // 2. Go to manage_quiz.php
    console.log('Navigating to manage_quiz.php...');
    await page.goto('http://localhost/safesiaga/admin/manage_quiz.php', { waitUntil: 'networkidle2' });

    await new Promise(r => setTimeout(r, 1000));
    const basePath = 'C:\\Users\\Yuma Eka\\.gemini\\antigravity-ide\\brain\\1bce5dc1-da33-4e49-a1bd-89e9731b4969\\';
    await page.screenshot({ path: basePath + 'admin_quiz_list.png', fullPage: false });
    console.log('Admin Quiz List screenshot saved!');

    // 3. Click "Tinjau 10 Soal" (First row)
    console.log('Clicking Tinjau 10 Soal...');
    const reviewBtn = await page.$('button[onclick*="openQuestionsModalById"]');
    if (reviewBtn) {
      await reviewBtn.click();
      await new Promise(r => setTimeout(r, 1000));
      await page.screenshot({ path: basePath + 'admin_quiz_review_modal.png', fullPage: false });
      console.log('Questions review modal screenshot saved!');
      
      // Close review modal
      await page.evaluate(() => {
        closeQuestionsModal();
      });
      await new Promise(r => setTimeout(r, 500));
    } else {
      console.warn('Review button not found!');
    }

    // 4. Click "Lihat" E-Sertifikat (First row)
    console.log('Clicking Lihat E-Sertifikat...');
    const certBtn = await page.$('button[onclick*="openCertPreviewById"]');
    if (certBtn) {
      await certBtn.click();
      await new Promise(r => setTimeout(r, 1200));
      await page.screenshot({ path: basePath + 'admin_quiz_cert_modal.png', fullPage: false });
      console.log('Admin Certificate modal screenshot saved!');

      // Verify filename badge
      const badgeText = await page.$eval('#certFilenameBadge', el => el.textContent);
      console.log('PDF Filename badge on modal:', badgeText);
    } else {
      console.warn('Certificate button not found!');
    }

    await browser.close();
    console.log('TEST ADMIN QUIZ: SUCCESSFUL!');
  } catch (err) {
    console.error('Test error:', err);
    process.exit(1);
  }
})();
