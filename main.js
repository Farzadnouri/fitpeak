/* ===== HAMBURGER NAV TOGGLE ===== */
function toggleMenu() {
  const menu = document.getElementById('nav-menu');
  const btn   = document.getElementById('hamburger-btn');
  const open  = menu.classList.toggle('open');
  btn.setAttribute('aria-expanded', open);
}

/* Close nav when a link is clicked on mobile */
document.addEventListener('DOMContentLoaded', function () {
  const links = document.querySelectorAll('.nav-links a');
  links.forEach(function (link) {
    link.addEventListener('click', function () {
      document.getElementById('nav-menu').classList.remove('open');
    });
  });

  /* ===== ACTIVE LINK HIGHLIGHT ===== */
  const page = window.location.pathname.split('/').pop() || 'index.html';
  document.querySelectorAll('.nav-links a').forEach(function (a) {
    const href = a.getAttribute('href');
    if (href && href.includes(page)) {
      a.classList.add('active-link');
    }
  });

  /* ===== TEXT-TO-SPEECH (click event + logic) ===== */
  const ttsBtn = document.getElementById('tts-btn');
  if (ttsBtn) {
    ttsBtn.addEventListener('click', function () {
      if (window.speechSynthesis.speaking) {
        window.speechSynthesis.cancel();
        ttsBtn.textContent = '🔊 Read Aloud';
        return;
      }
      const mainContent = document.querySelector('main') ||
                          document.querySelector('.our-story-section') ||
                          document.querySelector('.contact-section') ||
                          document.body;
      const text = mainContent.innerText.substring(0, 3000);
      const utterance = new SpeechSynthesisUtterance(text);
      utterance.rate = 0.95;
      utterance.onend = function () { ttsBtn.textContent = '🔊 Read Aloud'; };
      window.speechSynthesis.speak(utterance);
      ttsBtn.textContent = '⏹ Stop Reading';
    });
  }

  /* ===== FONT SIZE TOGGLE (click events + logic rule) ===== */
  const fontIncBtn = document.getElementById('font-inc');
  const fontDecBtn = document.getElementById('font-dec');
  if (fontIncBtn) {
    fontIncBtn.addEventListener('click', function () {
      document.body.classList.add('large-text');
    });
  }
  if (fontDecBtn) {
    fontDecBtn.addEventListener('click', function () {
      document.body.classList.remove('large-text');
    });
  }

  /* ===== HIGH CONTRAST TOGGLE (click event + logic rule) ===== */
  const contrastBtn = document.getElementById('contrast-btn');
  if (contrastBtn) {
    contrastBtn.addEventListener('click', function () {
      document.body.classList.toggle('high-contrast');
      const on = document.body.classList.contains('high-contrast');
      contrastBtn.textContent = on ? '🌗 Normal Mode' : '⚫ High Contrast';
    });
  }

  /* ===== SIGNUP / LOGIN TAB SWITCHING (click event) ===== */
  const tabBtns = document.querySelectorAll('.tab-btn');
  tabBtns.forEach(function (btn) {
    btn.addEventListener('click', function () {
      const target = btn.getAttribute('data-tab');
      tabBtns.forEach(function (b) { b.classList.remove('active'); });
      document.querySelectorAll('.tab-panel').forEach(function (p) { p.classList.remove('active'); });
      btn.classList.add('active');
      document.getElementById(target).classList.add('active');
    });
  });

  /* ===== SIGNUP FORM VALIDATION (submit + keydown events) ===== */
  const signupForm = document.getElementById('signup-form');
  if (signupForm) {
    signupForm.addEventListener('submit', function (e) {
      e.preventDefault();
      let valid = true;

      const name     = document.getElementById('signup-name');
      const email    = document.getElementById('signup-email');
      const password = document.getElementById('signup-password');
      const confirm  = document.getElementById('signup-confirm');

      clearErrors();

      if (name.value.trim().length < 2) {
        showError('name-error', 'Please enter your full name (min 2 characters).'); name.classList.add('error'); valid = false;
      }
      if (!validateEmail(email.value)) {
        showError('email-error', 'Please enter a valid email address.'); email.classList.add('error'); valid = false;
      }
      if (password.value.length < 8) {
        showError('password-error', 'Password must be at least 8 characters.'); password.classList.add('error'); valid = false;
      }
      if (confirm.value !== password.value) {
        showError('confirm-error', 'Passwords do not match.'); confirm.classList.add('error'); valid = false;
      }
      const terms = document.getElementById('signup-terms');
      if (terms && !terms.checked) {
        showError('terms-error', 'You must agree to the Terms of Service to continue.'); valid = false;
      }

      if (valid) {
        const banner = document.getElementById('signup-success');
        if (banner) { banner.classList.add('show'); }
        signupForm.reset();
      }
    });

    /* keydown: real-time password strength hint */
    const passInput = document.getElementById('signup-password');
    if (passInput) {
      passInput.addEventListener('keyup', function () {
        const hint = document.getElementById('password-hint');
        if (!hint) return;
        const v = passInput.value;
        if (v.length === 0) { hint.textContent = ''; return; }
        if (v.length < 8)  { hint.textContent = 'Too short'; hint.style.color = '#ff4444'; }
        else if (v.length < 12) { hint.textContent = 'Good password'; hint.style.color = '#e8ff00'; }
        else { hint.textContent = 'Strong password!'; hint.style.color = '#4caf50'; }
      });
    }
  }

  /* ===== LOGIN FORM VALIDATION (submit event) ===== */
  const loginForm = document.getElementById('login-form');
  if (loginForm) {
    loginForm.addEventListener('submit', function (e) {
      e.preventDefault();
      clearErrors();
      const email    = document.getElementById('login-email');
      const password = document.getElementById('login-password');
      let valid = true;

      if (!validateEmail(email.value)) {
        showError('login-email-error', 'Please enter a valid email.'); email.classList.add('error'); valid = false;
      }
      if (password.value.length < 1) {
        showError('login-password-error', 'Please enter your password.'); password.classList.add('error'); valid = false;
      }
      if (valid) {
        const banner = document.getElementById('login-success');
        if (banner) { banner.classList.add('show'); }
        loginForm.reset();
      }
    });
  }

  /* ===== CONTACT FORM VALIDATION (submit event) ===== */
  const contactForm = document.getElementById('contact-form');
  if (contactForm) {
    contactForm.addEventListener('submit', function (e) {
      e.preventDefault();
      clearErrors();
      let valid = true;

      const name    = document.getElementById('c-name');
      const email   = document.getElementById('c-email');
      const subject = document.getElementById('c-subject');
      const msg     = document.getElementById('c-message');

      if (name.value.trim().length < 2) {
        showError('c-name-error', 'Name must be at least 2 characters.'); name.classList.add('error'); valid = false;
      }
      if (!validateEmail(email.value)) {
        showError('c-email-error', 'Please enter a valid email.'); email.classList.add('error'); valid = false;
      }
      if (subject.value.trim().length < 3) {
        showError('c-subject-error', 'Please enter a subject.'); subject.classList.add('error'); valid = false;
      }
      if (msg.value.trim().length < 10) {
        showError('c-message-error', 'Message must be at least 10 characters.'); msg.classList.add('error'); valid = false;
      }
      const privacy = document.getElementById('c-privacy');
      if (privacy && !privacy.checked) {
        showError('c-privacy-error', 'Please agree to the Privacy Policy to send your message.'); valid = false;
      }
      if (valid) {
        const banner = document.getElementById('contact-success');
        if (banner) { banner.classList.add('show'); }
        contactForm.reset();
        const counter = document.getElementById('msg-counter');
        if (counter) counter.textContent = '0 / 500';
      }
    });

    /* keydown: character counter on textarea */
    const msgArea = document.getElementById('c-message');
    if (msgArea) {
      msgArea.addEventListener('keyup', function () {
        const counter = document.getElementById('msg-counter');
        if (counter) counter.textContent = msgArea.value.length + ' / 500';
      });
    }
  }

  /* ===== BMI CALCULATOR (click + logic rules) ===== */
  const bmiBtn = document.getElementById('calc-bmi');
  if (bmiBtn) {
    bmiBtn.addEventListener('click', function () {
      const weight = parseFloat(document.getElementById('bmi-weight').value);
      const height = parseFloat(document.getElementById('bmi-height').value) / 100;
      const result = document.getElementById('bmi-result');
      if (!weight || !height || height <= 0) {
        result.textContent = 'Please enter valid weight and height.';
        result.style.color = '#ff4444';
        return;
      }
      const bmi = (weight / (height * height)).toFixed(1);
      let category;
      if (bmi < 18.5)       category = 'Underweight';
      else if (bmi < 25)    category = 'Healthy Weight';
      else if (bmi < 30)    category = 'Overweight';
      else                  category = 'Obese';

      result.innerHTML = 'Your BMI: <strong>' + bmi + '</strong> — ' + category;
      result.style.color = bmi >= 18.5 && bmi < 25 ? '#4caf50' : '#e8ff00';
    });
  }
});

/* ===== HELPERS ===== */
function validateEmail(email) {
  return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
}

function showError(id, msg) {
  const el = document.getElementById(id);
  if (el) { el.textContent = msg; el.classList.add('show'); }
}

function clearErrors() {
  document.querySelectorAll('.error-msg').forEach(function (el) {
    el.classList.remove('show');
  });
  document.querySelectorAll('.form-input.error').forEach(function (el) {
    el.classList.remove('error');
  });
}
