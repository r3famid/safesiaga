/**
 * SafeSiaga AI Quiz Engine & Certificate Generator
 * Powered by Puter.js AI SDK (https://docs.puter.com/llms.txt)
 */

// Bank Soal Cadangan (Fallback jika koneksi AI offline / limit kredit Puter tercapai)
const FALLBACK_QUESTION_BANK = [
  {
    bencana: "Gempa Bumi",
    kategori: "Ciri & Gejala Awal",
    pertanyaan: "Manakah perilaku hewan yang sering teramati sebagai tanda alamiah sebelum terjadinya gempa bumi kuat?",
    pilihan: [
      "Hewan ternak dan unggas tampak panik, gelisah, serta bertingkah liar tanpa sebab",
      "Kucing dan anjing tidur lebih lelap dari biasanya sepanjang hari",
      "Burung terbang berbaris lurus menuju arah utara secara teratur",
      "Ikan air tawar melompat ke darat untuk mencari makan"
    ],
    kunci: 0,
    penjelasan: "Hewan memiliki kepekaan sensorik terhadap getaran gelombang primer (P-wave) dan pelepasan gas radon sebelum gempa terasa oleh manusia."
  },
  {
    bencana: "Tsunami",
    kategori: "Ciri & Gejala Awal",
    pertanyaan: "Tanda alamiah paling fatal dan jelas yang menandakan datangnya gelombang tsunami di tepi pantai setelah gempa bumi adalah...",
    pilihan: [
      "Air laut mendadak surut drastis hingga karang laut dan ikan terdampar terlihat jelas",
      "Air laut berubah warna menjadi biru kehijauan yang sangat jernih",
      "Angin pantai bertiup sepoi-sepoi dan ombak menghilang total selamanya",
      "Muncul buih putih tebal di permukaan air tanpa ada ombak"
    ],
    kunci: 0,
    penjelasan: "Penurunan muka air laut mendadak merupakan fase tarikan air akibat patahan megathrust sebelum gelombang raksasa menerjang daratan."
  },
  {
    bencana: "Gunung Meletus",
    kategori: "Faktor & Gejala",
    pertanyaan: "Fenomena 'Wedhus Gembel' pada erupsi Gunung Merapi sebenarnya merupakan istilah lokal untuk fenomena apa?",
    pilihan: [
      "Hujan abu vulkanik halus yang turun di malam hari",
      "Awan panas guguran berupa campuran gas pijar dan batuan bersuhu hingga 800°C yang meluncur berkecepatan tinggi",
      "Lahar dingin yang mengalir di sepanjang bantaran sungai berhulu gunung",
      "Gempa tremor terus menerus di bawah kawah aktif"
    ],
    kunci: 1,
    penjelasan: "Wedhus gembel adalah awan panas piroklastik (pyroclastic flow) mematikan yang meluncur menuruni lereng hingga ratusan kilometer per jam."
  },
  {
    bencana: "Banjir Bandang",
    kategori: "Faktor & Ciri",
    pertanyaan: "Jika Anda berada di dekat hulu sungai dan mendapati air sungai tiba-tiba mengecil drastis lalu berwarna cokelat pekat disertai ranting, apa artinya?",
    pilihan: [
      "Sungai sedang surut alami karena cuaca panas di atas gunung",
      "Telah terbentuk bendung alam yang tersumbat longsor di hulu dan rawan jebol menjadi banjir bandang",
      "Ikan sungai sedang berkembang biak di hulu",
      "Warga sedang memanen hasil hutan di tebing sungai"
    ],
    kunci: 1,
    penjelasan: "Sumbatan material longsor di hulu menahan air sementara (bendung alam); ketika tekanan air melampaui ambang batas, bendungan akan jebol mendadak menjadi banjir bandang raksasa."
  },
  {
    bencana: "Gempa Bumi",
    kategori: "Solusi & Evakuasi",
    pertanyaan: "Protokol keselamatan mandiri standar internasional yang wajib dilakukan saat merasakan guncangan gempa kuat di dalam ruangan adalah...",
    pilihan: [
      "Drop (Merunduk), Cover (Berlindung di bawah meja kuat), Hold On (Berpegangan)",
      "Berlari secepat mungkin menuju tangga darurat sambil membawa koper",
      "Segera menaiki lift untuk turun ke lantai dasar",
      "Berdiri diam di samping jendela kaca besar untuk melihat situasi luar"
    ],
    kunci: 0,
    penjelasan: "Prinsip 'Drop, Cover, and Hold On' melindungi kepala dan organ vital dari puing runtuhan plafon atau benda jatuh."
  },
  {
    bencana: "Kesiapsiagaan Mandiri",
    kategori: "Penanggulangan",
    pertanyaan: "Dalam konsep Tas Siaga Bencana (72 Hours Survival Kit), mengapa bekal yang disiapkan harus mencukupi kebutuhan selama minimal 72 jam (3 hari)?",
    pilihan: [
      "Karena 72 jam adalah masa kedaluwarsa dokumen penting",
      "Karena masa kritis penanganan darurat dan kedatangan tim SAR/bantuan logistik umumnya membutuhkan waktu 72 jam pertama",
      "Karena setelah 72 jam bencana otomatis dinyatakan selesai oleh pemerintah",
      "Karena ransel darurat hanya dirancang menampung makanan untuk 3 hari saja"
    ],
    kunci: 1,
    penjelasan: "72 jam adalah 'Golden Time' penyelamatan mandiri sebelum jalur distribusi logistik dan evakuasi tim penyelamat tiba di lokasi terdampak."
  },
  {
    bencana: "Tanah Longsor",
    kategori: "Ciri & Faktor",
    pertanyaan: "Tanda-tanda tanah di lereng atau bukit mulai tidak stabil dan berpotensi longsor saat musim hujan adalah...",
    pilihan: [
      "Muncul retakan melengkung tapal kuda di permukaan lereng serta tiang listrik/pohon tampak mulai miring",
      "Tanah lereng ditumbuhi lumut hijau yang tebal",
      "Mata air di kaki lereng mengalir sangat jernih dan tenang",
      "Udara di sekitar tebing terasa semakin hangat dan kering"
    ],
    kunci: 0,
    penjelasan: "Retakan lereng dan kemiringan tiang menunjukkan tarikan gravitasi tanah yang mulai jenuh air dan siap bergeser."
  },
  {
    bencana: "Angin Puting Beliung",
    kategori: "Ciri & Mitigasi",
    pertanyaan: "Awan jenis apakah yang biasanya menjadi tanda utama akan timbulnya angin puting beliung atau cuaca ekstrem mendadak?",
    pilihan: [
      "Awan Cirrus tipis yang menyerupai serat sutra putih",
      "Awan Cumulonimbus (Cb) pekat, gelap vertikal menjulang menyerupai bunga kol atau landasan",
      "Awan Stratus rendah abu-abu berkabut",
      "Awan Altocumulus bergumpal kecil di langit sore"
    ],
    kunci: 1,
    penjelasan: "Awan Cumulonimbus (Cb) menyimpan energi konveksi raksasa, menghasilkan arus turbulensi kuat pemicu puting beliung, petir, dan hujan es."
  },
  {
    bencana: "Likuifaksi",
    kategori: "Akibat & Sains",
    pertanyaan: "Fenomena hilangnya kekuatan lapisan tanah berpasir jenuh air saat diguncang gempa hingga tanah berubah berperilaku seperti cairan lumpur hisap disebut...",
    pilihan: [
      "Likuifaksi (Liquefaction)",
      "Subsiden Tanah (Land Subsidence)",
      "Intrusi Air Laut",
      "Erosi Glasial"
    ],
    kunci: 0,
    penjelasan: "Likuifaksi terjadi ketika tekanan air pori meningkat drastis akibat siklus gempa hebat, meruntuhkan kontak antar-butir pasir padat menjadi bubur cair."
  },
  {
    bencana: "Tsunami",
    kategori: "Solusi & Mitigasi",
    pertanyaan: "Rumus evakuasi mandiri tsunami '20 - 20 - 20' yang disosialisasikan oleh para ahli kebencanaan di wilayah pantai memiliki arti...",
    pilihan: [
      "Jika gempa terasa selama 20 detik, Anda punya waktu 20 menit evakuasi ke tempat berketinggian minimal 20 meter",
      "Membeli perahu karet berukuran 20 meter untuk menampung 20 orang selama 20 hari",
      "Berenang menjauhi pantai sejauh 20 kilometer dalam waktu 20 jam",
      "Menunggu sirene berbunyi 20 kali sebelum lari sejauh 20 meter"
    ],
    kunci: 0,
    penjelasan: "Rumus 20-20-20: Gempa >20 detik, Anda punya sekitar 20 menit untuk lari ke tempat tinggi >20 meter (atau gedung evakuasi tsunami)."
  },
  {
    bencana: "Gunung Meletus",
    kategori: "Mitigasi",
    pertanyaan: "Alat perlindungan diri yang paling krusial digunakan warga saat terjadi hujan abu vulkanik lebat untuk mencegah Infeksi Saluran Pernapasan Akut (ISPA) adalah...",
    pilihan: [
      "Masker penutup hidung & mulut (min. N95 atau masker medis rapat) serta kacamata pelindung (goggles)",
      "Topi rimba tebal dan sarung tangan wol",
      "Kaus kaki tebal dan jaket parasut anti angin",
      "Syal leher dan penutup telinga karet"
    ],
    kunci: 0,
    penjelasan: "Abu vulkanik mengandung partikel silika mikroskopis tajam yang dapat mengikis saluran pernapasan dan merusak kornea mata jika tidak terlindungi."
  },
  {
    bencana: "Banjir",
    kategori: "Penanggulangan",
    pertanyaan: "Sebelum mengungsi meninggalkan rumah yang mulai tergenang air banjir, tindakan keamanan pertama yang wajib dipastikan adalah...",
    pilihan: [
      "Mematikan saklar utama listrik (MCB meteran) dan mencabut regulator gas",
      "Membuka semua pintu kamar agar air bebas mengalir masuk",
      "Menyalakan lampu luar rumah agar rumah tetap terang di malam hari",
      "Menaruh barang berat di lantai bawah agar tidak terseret arus"
    ],
    kunci: 0,
    penjelasan: "Mematikan listrik dan gas mencegah sengatan arus listrik (arus pendek dalam air banjir) dan bahaya kebakaran atau kebocoran gas."
  }
];

// State Kuis Global
const QuizApp = {
  userName: '',
  questions: [],
  currentIndex: 0,
  userAnswers: {},
  score: 0,
  timerSeconds: 0,
  timerInterval: null,
  isSubmitting: false,

  // Inisialisasi
  init() {
    this.bindEvents();
    console.log("SafeSiaga AI Quiz Engine Initialized with Puter.js");
  },

  bindEvents() {
    const startBtn = document.getElementById('btnStartQuiz');
    if (startBtn) {
      startBtn.addEventListener('click', () => this.handleStartQuiz());
    }

    const nameInput = document.getElementById('participantName');
    if (nameInput) {
      nameInput.addEventListener('keypress', (e) => {
        if (e.key === 'Enter') this.handleStartQuiz();
      });
    }

    const prevBtn = document.getElementById('btnPrevQuestion');
    if (prevBtn) {
      prevBtn.addEventListener('click', () => this.prevQuestion());
    }

    const nextBtn = document.getElementById('btnNextQuestion');
    if (nextBtn) {
      nextBtn.addEventListener('click', () => this.nextQuestion());
    }

    const submitBtn = document.getElementById('btnSubmitQuiz');
    if (submitBtn) {
      submitBtn.addEventListener('click', () => this.confirmSubmitQuiz());
    }

    const retryBtn = document.getElementById('btnRetryQuiz');
    if (retryBtn) {
      retryBtn.addEventListener('click', () => this.resetQuiz());
    }

    const openCertBtn = document.getElementById('btnOpenCertModal');
    if (openCertBtn) {
      openCertBtn.addEventListener('click', () => this.openCertificateModal());
    }

    const closeCertBtn = document.getElementById('btnCloseCertModal');
    if (closeCertBtn) {
      closeCertBtn.addEventListener('click', () => this.closeCertificateModal());
    }

    const downloadPdfBtn = document.getElementById('btnDownloadPdf');
    if (downloadPdfBtn) {
      downloadPdfBtn.addEventListener('click', () => this.downloadCertificatePdf());
    }

    const downloadPngBtn = document.getElementById('btnDownloadPng');
    if (downloadPngBtn) {
      downloadPngBtn.addEventListener('click', () => this.downloadCertificatePng());
    }
  },

  // Mulai Kuis
  async handleStartQuiz() {
    const nameInput = document.getElementById('participantName');
    const name = nameInput ? nameInput.value.trim() : '';

    if (!name || name.length < 3) {
      alert('Silakan masukkan nama lengkap Anda (minimal 3 karakter) untuk dicetak pada e-sertifikat.');
      if (nameInput) nameInput.focus();
      return;
    }

    this.userName = name;
    this.switchScreen('quizLoadingScreen');
    this.startLoadingTips();

    try {
      this.questions = await this.fetchQuestionsWithPuterAI();
    } catch (err) {
      console.warn("Gagal mengambil soal dari Puter AI, beralih ke Bank Soal Cadangan terverifikasi:", err);
      this.questions = this.getRandomFallbackQuestions(10);
    }

    this.stopLoadingTips();
    this.currentIndex = 0;
    this.userAnswers = {};
    this.score = 0;
    this.timerSeconds = 0;

    this.switchScreen('quizArenaScreen');
    this.renderQuestion(0);
    this.startTimer();
  },

  // Komunikasi dengan Puter.js AI
  async fetchQuestionsWithPuterAI() {
    // Cek apakah puter.ai tersedia
    if (typeof puter === 'undefined' || !puter.ai || !puter.ai.chat) {
      console.warn("Puter.js SDK tidak terdeteksi atau offline. Menggunakan bank soal terverifikasi.");
      return this.getRandomFallbackQuestions(10);
    }

    const prompt = `Anda adalah ahli edukasi mitigasi kebencanaan nasional (BNPB & BMKG). 
Buatlah tepat 10 butir soal kuis pilihan ganda yang acak, variatif, dan mendalam seputar bencana alam di Indonesia (Gempa Bumi, Tsunami, Letusan Gunung Meletus, Banjir Bandang, Tanah Longsor, Puting Beliung, Likuifaksi, Tas Siaga Bencana).
Topik harus mencakup: ciri-ciri alamiah awal, faktor pemicu/risiko, akibat/dampak, protokol evakuasi, dan mitigasi keselamatan.

WAJIB FORMAT JSON MURNI:
Keluarkan HANYA array JSON valid (tanpa teks penjelasan pembuka/penutup, tanpa tag \`\`\`json):
[
  {
    "bencana": "Nama Bencana",
    "kategori": "Ciri / Faktor / Akibat / Solusi",
    "pertanyaan": "Teks pertanyaan yang jelas dan edukatif...",
    "pilihan": [
      "A. Opsi pertama",
      "B. Opsi kedua",
      "C. Opsi ketiga",
      "D. Opsi keempat"
    ],
    "kunci": 0,
    "penjelasan": "Penjelasan ilmiah dan edukatif kenapa opsi tersebut benar."
  }
]
Catatan: "kunci" adalah indeks 0, 1, 2, atau 3 yang menunjukkan jawaban yang benar. Buat tepat 10 butir.`;

    const aiPromise = puter.ai.chat(prompt, {
      model: 'gpt-4o-mini',
      temperature: 0.85
    });

    const timeoutPromise = new Promise((_, reject) => 
      setTimeout(() => reject(new Error("Puter AI timeout (10s)")), 10000)
    );

    try {
      const response = await Promise.race([aiPromise, timeoutPromise]);
      let content = typeof response === 'string' ? response : (response.message?.content || response.text || '');
      
      // Sanitasi response JSON
      content = content.replace(/```json/gi, '').replace(/```/g, '').trim();
      const firstBracket = content.indexOf('[');
      const lastBracket = content.lastIndexOf(']');
      
      if (firstBracket !== -1 && lastBracket !== -1) {
        content = content.substring(firstBracket, lastBracket + 1);
      }

      const parsed = JSON.parse(content);
      if (Array.isArray(parsed) && parsed.length >= 8) {
        console.log("Berhasil memuat 10 soal acak langsung dari Puter AI:", parsed);
        return parsed.slice(0, 10);
      } else {
        throw new Error("Format JSON dari AI tidak sesuai struktur array.");
      }
    } catch (e) {
      console.warn("Puter AI:", e.message, "- Beralih ke bank soal terverifikasi.");
      return this.getRandomFallbackQuestions(10);
    }
  },

  // Mengambil soal acak dari bank cadangan
  getRandomFallbackQuestions(count = 10) {
    const shuffled = [...FALLBACK_QUESTION_BANK].sort(() => 0.5 - Math.random());
    return shuffled.slice(0, count);
  },

  // Render Soal Aktif
  renderQuestion(index) {
    const q = this.questions[index];
    if (!q) return;

    this.currentIndex = index;

    // Update Counter & Progress
    const counterEl = document.getElementById('qCounter');
    if (counterEl) counterEl.textContent = `Soal ${index + 1} dari ${this.questions.length}`;

    const progressBar = document.getElementById('qProgressBar');
    if (progressBar) {
      const pct = ((index + 1) / this.questions.length) * 100;
      progressBar.style.width = `${pct}%`;
    }

    // Badge Bencana & Kategori
    const badgeEl = document.getElementById('qBadge');
    if (badgeEl) {
      badgeEl.innerHTML = `<span class="material-symbols-outlined text-sm">shield</span> <span>${q.bencana || 'Kebencanaan'} • ${q.kategori || 'Mitigasi'}</span>`;
    }

    // Pertanyaan
    const textEl = document.getElementById('qText');
    if (textEl) textEl.textContent = q.pertanyaan;

    // Opsi Pilihan
    const optionsContainer = document.getElementById('qOptionsContainer');
    if (optionsContainer) {
      optionsContainer.innerHTML = '';
      const letters = ['A', 'B', 'C', 'D'];

      q.pilihan.forEach((optText, optIdx) => {
        const isSelected = this.userAnswers[index] === optIdx;
        const cleanOpt = optText.replace(/^[A-D]\.\s*/i, '');

        const optDiv = document.createElement('div');
        optDiv.className = `p-4 rounded-xl border transition-all duration-150 cursor-pointer flex items-center gap-3.5 select-none ${
          isSelected 
            ? 'border-primary bg-blue-50/80 ring-1 ring-primary' 
            : 'border-slate-200 hover:border-slate-400 bg-white hover:bg-slate-50/80'
        }`;
        optDiv.onclick = () => this.selectOption(index, optIdx);

        optDiv.innerHTML = `
          <div class="w-8 h-8 rounded-lg flex items-center justify-center font-bold text-sm shrink-0 transition-colors ${
            isSelected ? 'bg-primary text-white' : 'bg-slate-100 text-slate-700'
          }">${letters[optIdx]}</div>
          <div class="flex-1 text-sm sm:text-base text-slate-800 font-medium leading-relaxed">${cleanOpt}</div>
          <div class="w-5 h-5 rounded-full border-2 flex items-center justify-center shrink-0 ${
            isSelected ? 'border-primary' : 'border-slate-300'
          }">
            <div class="w-2.5 h-2.5 rounded-full ${isSelected ? 'bg-primary' : 'transparent'}"></div>
          </div>
        `;

        optionsContainer.appendChild(optDiv);
      });
    }

    // Tombol Navigasi
    const prevBtn = document.getElementById('btnPrevQuestion');
    if (prevBtn) {
      prevBtn.style.visibility = index === 0 ? 'hidden' : 'visible';
    }

    const nextBtn = document.getElementById('btnNextQuestion');
    const submitBtn = document.getElementById('btnSubmitQuiz');
    const isLast = index === this.questions.length - 1;

    if (nextBtn) nextBtn.classList.toggle('hidden', isLast);
    if (submitBtn) submitBtn.classList.toggle('hidden', !isLast);

    // Update status answered dots
    this.renderQuestionNavDots();
  },

  selectOption(qIndex, optIndex) {
    this.userAnswers[qIndex] = optIndex;
    this.renderQuestion(qIndex);
  },

  nextQuestion() {
    if (this.currentIndex < this.questions.length - 1) {
      this.renderQuestion(this.currentIndex + 1);
    }
  },

  prevQuestion() {
    if (this.currentIndex > 0) {
      this.renderQuestion(this.currentIndex - 1);
    }
  },

  renderQuestionNavDots() {
    const dotsContainer = document.getElementById('qNavDots');
    if (!dotsContainer) return;
    dotsContainer.innerHTML = '';

    this.questions.forEach((_, idx) => {
      const isAnswered = this.userAnswers[idx] !== undefined;
      const isCurrent = this.currentIndex === idx;

      const btn = document.createElement('button');
      btn.type = 'button';
      btn.className = `w-7 h-7 sm:w-8 sm:h-8 rounded-lg text-xs font-bold transition-all flex items-center justify-center ${
        isCurrent
          ? 'bg-primary text-white ring-2 ring-primary ring-offset-2'
          : isAnswered
          ? 'bg-slate-700 text-white'
          : 'bg-slate-100 text-slate-600 hover:bg-slate-200'
      }`;
      btn.textContent = idx + 1;
      btn.onclick = () => this.renderQuestion(idx);
      dotsContainer.appendChild(btn);
    });
  },

  // Konfirmasi & Penilaian Akhir
  confirmSubmitQuiz() {
    const answeredCount = Object.keys(this.userAnswers).length;
    const total = this.questions.length;

    if (answeredCount < total) {
      const confirmed = confirm(`Anda baru menjawab ${answeredCount} dari ${total} soal. Yakin ingin mengakhiri dan melihat nilai sekarang?`);
      if (!confirmed) return;
    }

    this.evaluateResults();
  },

  evaluateResults() {
    this.stopTimer();

    let correctCount = 0;
    this.questions.forEach((q, idx) => {
      if (this.userAnswers[idx] === q.kunci) {
        correctCount++;
      }
    });

    this.score = Math.round((correctCount / this.questions.length) * 100);
    const isPassed = this.score > 80; // Sesuai syarat: nilai > 80

    // Generate No. SS Peserta
    const randomHex = Math.floor(1000 + Math.random() * 9000);
    this.certCode = `SS-${new Date().getFullYear()}-${randomHex}`;

    // Simpan otomatis ke Database Admin SafeSiaga
    const detailedQuestions = this.questions.map((q, idx) => ({
      bencana: q.bencana,
      kategori: q.kategori,
      pertanyaan: q.pertanyaan,
      pilihan: q.pilihan,
      jawaban_user: this.userAnswers[idx] !== undefined ? this.userAnswers[idx] : null,
      kunci: q.kunci,
      is_benar: this.userAnswers[idx] === q.kunci,
      penjelasan: q.penjelasan
    }));

    fetch('api_simpan_quiz.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({
        nama: this.userName,
        no_ss: this.certCode,
        skor: this.score,
        total_soal: this.questions.length,
        jumlah_benar: correctCount,
        jumlah_salah: this.questions.length - correctCount,
        soal: detailedQuestions
      })
    })
    .then(r => r.json())
    .then(res => {
      console.log('SafeSiaga DB response:', res);
      if (res && res.pdf_filename) {
        this.pdfFilename = res.pdf_filename;
      }
    })
    .catch(err => console.warn('Peringatan: Gagal sync hasil kuis ke server:', err));

    this.switchScreen('quizResultScreen');

    // Tampilkan Score Ring
    const scoreValEl = document.getElementById('resultScoreValue');
    if (scoreValEl) scoreValEl.textContent = this.score;

    const resultStatusEl = document.getElementById('resultStatusTitle');
    const resultMsgEl = document.getElementById('resultStatusDesc');
    const certActionCard = document.getElementById('resultCertCard');
    const remedialCard = document.getElementById('resultRemedialCard');

    if (isPassed) {
      if (resultStatusEl) resultStatusEl.textContent = 'LULUS UJI KOMPETENSI! 🎉';
      if (resultMsgEl) resultMsgEl.textContent = `Luar biasa, ${this.userName}! Anda telah menunjukkan pemahaman mitigasi bencana yang sangat matang dengan skor ${this.score}/100. Anda berhak mendapatkan E-Sertifikat Resmi SafeSiaga.`;
      if (certActionCard) certActionCard.classList.remove('hidden');
      if (remedialCard) remedialCard.classList.add('hidden');

      // Pemicu Animasi Konfeti Kemenangan
      this.triggerConfetti();
    } else {
      if (resultStatusEl) resultStatusEl.textContent = 'BELUM LULUS (Minimal Skor >80)';
      if (resultMsgEl) resultMsgEl.textContent = `Skor Anda ${this.score}/100. Untuk mengklaim E-Sertifikat, diperlukan pemahaman mendalam dengan skor di atas 80. Silakan review pembahasan di bawah dan coba lagi!`;
      if (certActionCard) certActionCard.classList.add('hidden');
      if (remedialCard) remedialCard.classList.remove('hidden');
    }

    // Render Review Pembahasan Soal
    this.renderReviewList();
  },

  renderReviewList() {
    const listContainer = document.getElementById('reviewListContainer');
    if (!listContainer) return;
    listContainer.innerHTML = '';

    const letters = ['A', 'B', 'C', 'D'];

    this.questions.forEach((q, idx) => {
      const userAns = this.userAnswers[idx];
      const isCorrect = userAns === q.kunci;

      const itemDiv = document.createElement('div');
      itemDiv.className = `p-4 sm:p-5 rounded-xl border ${
        isCorrect ? 'border-emerald-200 bg-emerald-50/50' : 'border-rose-200 bg-rose-50/40'
      } flex flex-col gap-2`;

      const userAnsText = userAns !== undefined ? `${letters[userAns]}. ${q.pilihan[userAns].replace(/^[A-D]\.\s*/i, '')}` : '(Tidak Dijawab)';
      const correctAnsText = `${letters[q.kunci]}. ${q.pilihan[q.kunci].replace(/^[A-D]\.\s*/i, '')}`;

      itemDiv.innerHTML = `
        <div class="flex items-center justify-between gap-2">
          <span class="text-xs font-bold uppercase tracking-wider px-2.5 py-0.5 rounded-md ${
            isCorrect ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800'
          }">
            ${isCorrect ? '✓ Benar' : '✕ Kurang Tepat'} • Soal ${idx + 1}
          </span>
          <span class="text-xs text-slate-500 font-medium">${q.bencana}</span>
        </div>
        <p class="text-sm font-bold text-slate-900">${q.pertanyaan}</p>
        <div class="text-xs flex flex-col gap-1 mt-1">
          <div class="${isCorrect ? 'text-emerald-700 font-semibold' : 'text-rose-700 line-through'}">
            Jawaban Anda: ${userAnsText}
          </div>
          ${!isCorrect ? `<div class="text-emerald-800 font-semibold">Kunci Jawaban yang Benar: ${correctAnsText}</div>` : ''}
        </div>
        <div class="text-xs text-slate-600 bg-white p-3 rounded-lg border border-slate-200 mt-1">
          <strong class="text-slate-900">Pembahasan Materi:</strong> ${q.penjelasan || 'Pahami tanda awal dan mitigasi mandiri untuk meminimalisasi risiko.'}
        </div>
      `;

      listContainer.appendChild(itemDiv);
    });
  },

  // Manajemen Tampilan Sertifikat
  openCertificateModal() {
    const modal = document.getElementById('certificateModal');
    if (!modal) return;

    // Format Tanggal Indonesia (contoh: 25 September 2026)
    const months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    const now = new Date();
    const dateFormatted = `${now.getDate()} ${months[now.getMonth()]} ${now.getFullYear()}`;

    // Gunakan ID yang sama dari evaluasi, atau buat baru jika belum ada
    if (!this.certCode) {
      const randomHex = Math.floor(1000 + Math.random() * 9000);
      this.certCode = `SS-${now.getFullYear()}-${randomHex}`;
    }
    const certCode = this.certCode;

    // Update Placeholder di Template Sertifikat
    const certNameEl = document.getElementById('certName');
    if (certNameEl) certNameEl.textContent = this.userName.toUpperCase();

    const certScoreEl = document.getElementById('certScore');
    if (certScoreEl) certScoreEl.textContent = `${this.score}/100`;

    const certDateEl = document.getElementById('certDate');
    if (certDateEl) certDateEl.textContent = dateFormatted;

    const certIdEl = document.getElementById('certId');
    if (certIdEl) certIdEl.textContent = certCode;

    // Simpan ke localStorage untuk e-sertifikat.html
    try {
      localStorage.setItem('safesiaga_last_cert', JSON.stringify({
        name: this.userName,
        score: this.score,
        date: dateFormatted,
        id: certCode
      }));
    } catch (e) {
      console.warn("Could not save cert to localStorage:", e);
    }

    // Set Link Tab Baru ke e-sertifikat.html mandiri
    const btnOpenStandalone = document.getElementById('btnOpenStandaloneCert');
    if (btnOpenStandalone) {
      btnOpenStandalone.href = `e-sertifikat.html?name=${encodeURIComponent(this.userName)}&score=${this.score}&date=${encodeURIComponent(dateFormatted)}&id=${encodeURIComponent(certCode)}`;
    }

    modal.classList.remove('hidden');
    modal.classList.add('flex');
    document.body.style.overflow = 'hidden';
  },

  closeCertificateModal() {
    const modal = document.getElementById('certificateModal');
    if (modal) {
      modal.classList.add('hidden');
      modal.classList.remove('flex');
      document.body.style.overflow = '';
    }
  },

  async downloadCertificatePdf() {
    const certElement = document.getElementById('certificatePaper');
    if (!certElement) return;

    // Format penamaan PDF: namauser_no.ss (contoh: Muhammad_Yuma_Eka_SS-2026-4939.pdf)
    const cleanName = (this.userName || 'Peserta').trim().replace(/\s+/g, '_').replace(/[^a-zA-Z0-9_\-]/g, '');
    const cleanNoSS = (this.certCode || 'SS-2026-001').trim().replace(/\s+/g, '_').replace(/[^a-zA-Z0-9_\-]/g, '');
    const pdfFilename = `${cleanName}_${cleanNoSS}.pdf`;

    const downloadBtn = document.getElementById('btnDownloadPdf');
    const origHtml = downloadBtn ? downloadBtn.innerHTML : '';
    if (downloadBtn) {
      downloadBtn.innerHTML = '<span class="material-symbols-outlined text-sm animate-spin">refresh</span><span>Membuat PDF...</span>';
      downloadBtn.disabled = true;
    }

    try {
      if (typeof html2canvas === 'undefined') {
        throw new Error('Modul html2canvas belum siap');
      }

      const canvas = await html2canvas(certElement, {
        scale: 2,
        useCORS: true,
        logging: false,
        backgroundColor: '#0b1930',
        scrollX: 0,
        scrollY: 0
      });

      const imgData = canvas.toDataURL('image/jpeg', 0.98);

      if (window.jspdf && window.jspdf.jsPDF) {
        const { jsPDF } = window.jspdf;
        const pdf = new jsPDF({
          orientation: 'landscape',
          unit: 'mm',
          format: 'a4'
        });
        pdf.addImage(imgData, 'JPEG', 0, 0, 297, 210);
        pdf.save(pdfFilename);
      } else if (typeof html2pdf !== 'undefined') {
        const opt = {
          margin: 0,
          filename: pdfFilename,
          image: { type: 'jpeg', quality: 0.98 },
          html2canvas: { scale: 2, useCORS: true, scrollX: 0, scrollY: 0 },
          jsPDF: { unit: 'mm', format: 'a4', orientation: 'landscape' }
        };
        await html2pdf().set(opt).from(certElement).save();
      } else {
        window.print();
      }
    } catch (err) {
      console.error('Error generating certificate PDF:', err);
      window.print();
    } finally {
      if (downloadBtn) {
        downloadBtn.innerHTML = origHtml;
        downloadBtn.disabled = false;
      }
    }
  },

  downloadCertificatePng() {
    const certElement = document.getElementById('certificatePaper');
    if (!certElement || typeof html2canvas === 'undefined') {
      alert('Fitur download gambar siap dalam beberapa detik.');
      return;
    }

    html2canvas(certElement, { scale: 2, useCORS: true }).then(canvas => {
      const link = document.createElement('a');
      link.download = `Sertifikat-SafeSiaga-${this.userName.replace(/\s+/g, '_')}.png`;
      link.href = canvas.toDataURL('image/png');
      link.click();
    });
  },

  // Timer Kuis
  startTimer() {
    this.timerSeconds = 0;
    const timerEl = document.getElementById('qTimer');
    this.timerInterval = setInterval(() => {
      this.timerSeconds++;
      if (timerEl) {
        const mins = Math.floor(this.timerSeconds / 60).toString().padStart(2, '0');
        const secs = (this.timerSeconds % 60).toString().padStart(2, '0');
        timerEl.textContent = `${mins}:${secs}`;
      }
    }, 1000);
  },

  stopTimer() {
    if (this.timerInterval) {
      clearInterval(this.timerInterval);
      this.timerInterval = null;
    }
  },

  // Loading Tips Ticker
  startLoadingTips() {
    const tips = [
      "Mengontak AI Puter.js untuk memilih soal acak...",
      "Menyusun skenario mitigasi gempa & tsunami...",
      "Mengatalogkan protokol evakuasi mandiri 72 jam...",
      "Menghasilkan kunci jawaban & analisis ilmiah..."
    ];
    let tipIdx = 0;
    const tipEl = document.getElementById('loadingTipText');
    if (tipEl) tipEl.textContent = tips[0];

    this.loadingTipInterval = setInterval(() => {
      tipIdx = (tipIdx + 1) % tips.length;
      if (tipEl) tipEl.textContent = tips[tipIdx];
    }, 1800);
  },

  stopLoadingTips() {
    if (this.loadingTipInterval) {
      clearInterval(this.loadingTipInterval);
      this.loadingTipInterval = null;
    }
  },

  // Reset Kuis
  resetQuiz() {
    this.stopTimer();
    this.currentIndex = 0;
    this.userAnswers = {};
    this.score = 0;
    this.switchScreen('quizIntroScreen');
  },

  switchScreen(screenId) {
    const screens = ['quizIntroScreen', 'quizLoadingScreen', 'quizArenaScreen', 'quizResultScreen'];
    screens.forEach(id => {
      const el = document.getElementById(id);
      if (el) el.classList.toggle('hidden', id !== screenId);
    });
    window.scrollTo({ top: 0, behavior: 'smooth' });
  },

  triggerConfetti() {
    if (typeof confetti === 'function') {
      confetti({
        particleCount: 100,
        spread: 70,
        origin: { y: 0.6 }
      });
      setTimeout(() => {
        confetti({
          particleCount: 50,
          angle: 60,
          spread: 55,
          origin: { x: 0 }
        });
        confetti({
          particleCount: 50,
          angle: 120,
          spread: 55,
          origin: { x: 1 }
        });
      }, 300);
    }
  }
};

document.addEventListener('DOMContentLoaded', () => {
  QuizApp.init();
});
