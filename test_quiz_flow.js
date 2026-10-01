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
    page.on('dialog', async dialog => {
      console.log('DIALOG DETECTED:', dialog.message());
      await dialog.accept();
    });

    console.log('Navigating to quiz.php...');
    await page.goto('http://localhost/safesiaga/quiz.php', { waitUntil: 'networkidle2', timeout: 30000 });

    // 1. Enter Name & Click Start
    console.log('Typing participant name...');
    await page.type('#participantName', 'Muhammad Yuma Eka');
    await page.click('#btnStartQuiz');

    // 2. Wait for Quiz Arena (questions loaded)
    console.log('Waiting for Quiz Arena screen...');
    await page.waitForFunction(() => {
      const arena = document.getElementById('quizArenaScreen');
      return arena && !arena.classList.contains('hidden');
    }, { timeout: 25000 });

    console.log('Quiz Arena visible!');
    await new Promise(r => setTimeout(r, 1000));
    await page.screenshot({ path: 'C:\\Users\\Yuma Eka\\.gemini\\antigravity-ide\\brain\\1bce5dc1-da33-4e49-a1bd-89e9731b4969\\quiz_arena.png' });

    // 3. Answer all 10 questions correctly
    console.log('Answering 10 questions...');
    for (let i = 0; i < 10; i++) {
      await page.evaluate(() => {
        const qIndex = QuizApp.currentIndex;
        const q = QuizApp.questions[qIndex];
        QuizApp.selectOption(qIndex, q.kunci); // Pilih jawaban yang benar
      });
      await new Promise(r => setTimeout(r, 300));

      if (i < 9) {
        await page.click('#btnNextQuestion');
        await new Promise(r => setTimeout(r, 300));
      }
    }

    // 4. Click Submit
    console.log('Submitting Quiz...');
    await page.click('#btnSubmitQuiz');

    // 5. Wait for Result Screen
    await page.waitForFunction(() => {
      const res = document.getElementById('quizResultScreen');
      return res && !res.classList.contains('hidden');
    }, { timeout: 10000 });

    await new Promise(r => setTimeout(r, 1500));
    await page.screenshot({ path: 'C:\\Users\\Yuma Eka\\.gemini\\antigravity-ide\\brain\\1bce5dc1-da33-4e49-a1bd-89e9731b4969\\quiz_result.png' });
    console.log('Result screen screenshot saved!');

    // 6. Open Certificate Modal
    console.log('Opening Certificate Modal...');
    await page.click('#btnOpenCertModal');
    await new Promise(r => setTimeout(r, 1000));

    await page.screenshot({ path: 'C:\\Users\\Yuma Eka\\.gemini\\antigravity-ide\\brain\\1bce5dc1-da33-4e49-a1bd-89e9731b4969\\quiz_certificate.png' });
    console.log('Certificate screenshot saved!');

    await browser.close();
    console.log('TEST COMPLETE: SUCCESS!');
  } catch (err) {
    console.error('Test failed:', err);
    process.exit(1);
  }
})();
