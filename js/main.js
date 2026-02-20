// ==================== PARTICLE SYSTEM ====================
const canvas = document.getElementById('particles');
const ctx = canvas.getContext('2d');

canvas.width = window.innerWidth;
canvas.height = window.innerHeight;

const particles = [];
const particleCount = 80;

class Particle {
  constructor() {
    this.reset();
    this.y = Math.random() * canvas.height;
  }

  reset() {
    this.x = Math.random() * canvas.width;
    this.y = 0;
    this.size = Math.random() * 2 + 1;
    this.speedY = Math.random() * 0.5 + 0.2;
    this.speedX = Math.random() * 0.5 - 0.25;
    this.opacity = Math.random() * 0.5 + 0.2;
  }

  update() {
    this.y += this.speedY;
    this.x += this.speedX;

    if (this.y > canvas.height) {
      this.reset();
    }

    if (this.x > canvas.width || this.x < 0) {
      this.x = Math.random() * canvas.width;
    }
  }

  draw() {
    ctx.fillStyle = `rgba(34, 211, 238, ${this.opacity})`;
    ctx.beginPath();
    ctx.arc(this.x, this.y, this.size, 0, Math.PI * 2);
    ctx.fill();
  }
}

// Initialize particles
for (let i = 0; i < particleCount; i++) {
  particles.push(new Particle());
}

// Animation loop
function animateParticles() {
  ctx.clearRect(0, 0, canvas.width, canvas.height);
  
  particles.forEach(particle => {
    particle.update();
    particle.draw();
  });

  // Draw connections
  particles.forEach((p1, i) => {
    particles.slice(i + 1).forEach(p2 => {
      const dx = p1.x - p2.x;
      const dy = p1.y - p2.y;
      const distance = Math.sqrt(dx * dx + dy * dy);

      if (distance < 100) {
        ctx.strokeStyle = `rgba(59, 130, 246, ${0.2 * (1 - distance / 100)})`;
        ctx.lineWidth = 0.5;
        ctx.beginPath();
        ctx.moveTo(p1.x, p1.y);
        ctx.lineTo(p2.x, p2.y);
        ctx.stroke();
      }
    });
  });

  requestAnimationFrame(animateParticles);
}

animateParticles();

// Resize handler
window.addEventListener('resize', () => {
  canvas.width = window.innerWidth;
  canvas.height = window.innerHeight;
});

// ==================== LIVE COUNTER ====================
const counter = document.getElementById("onlineCount");
let value = 1284;

function updateCounter() {
  const change = Math.floor(Math.random() * 7 - 3);
  value += change;
  if (value < 1200) value = 1200;
  if (value > 1400) value = 1400;
  
  // Animate the number change
  counter.style.transform = 'scale(1.1)';
  counter.textContent = value;
  setTimeout(() => {
    counter.style.transform = 'scale(1)';
  }, 200);
}

setInterval(updateCounter, 3000);

// ==================== 3D TILT EFFECT FOR CARDS ====================
const cards = document.querySelectorAll('[data-tilt]');

cards.forEach(card => {
  card.addEventListener('mousemove', handleTilt);
  card.addEventListener('mouseleave', resetTilt);
});

function handleTilt(e) {
  const card = e.currentTarget;
  const rect = card.getBoundingClientRect();
  const x = e.clientX - rect.left;
  const y = e.clientY - rect.top;

  const centerX = rect.width / 2;
  const centerY = rect.height / 2;

  const rotateX = (y - centerY) / 10;
  const rotateY = (centerX - x) / 10;

  card.style.transform = `perspective(1000px) rotateX(${rotateX}deg) rotateY(${rotateY}deg) translateY(-10px) scale(1.02)`;
}

function resetTilt(e) {
  const card = e.currentTarget;
  card.style.transform = 'perspective(1000px) rotateX(0) rotateY(0) translateY(0) scale(1)';
}

// ==================== SMOOTH SCROLLING ====================
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
  anchor.addEventListener('click', function (e) {
    e.preventDefault();
    const target = document.querySelector(this.getAttribute('href'));
    if (target) {
      target.scrollIntoView({
        behavior: 'smooth',
        block: 'start'
      });
    }
  });
});

// ==================== SCROLL ANIMATIONS ====================
const observerOptions = {
  threshold: 0.1,
  rootMargin: '0px 0px -100px 0px'
};

const observer = new IntersectionObserver((entries) => {
  entries.forEach(entry => {
    if (entry.isIntersecting) {
      entry.target.style.opacity = '1';
      entry.target.style.transform = 'translateY(0)';
    }
  });
}, observerOptions);

// Observe all cards and sections
document.querySelectorAll('.card, .section').forEach(el => {
  el.style.opacity = '0';
  el.style.transform = 'translateY(50px)';
  el.style.transition = 'opacity 0.6s ease-out, transform 0.6s ease-out';
  observer.observe(el);
});

// ==================== NAVBAR SCROLL EFFECT ====================
let lastScroll = 0;
const navbar = document.querySelector('.navbar');

window.addEventListener('scroll', () => {
  const currentScroll = window.pageYOffset;

  if (currentScroll <= 0) {
    navbar.style.background = 'rgba(11,16,32,0.8)';
  } else {
    navbar.style.background = 'rgba(11,16,32,0.95)';
  }

  if (currentScroll > lastScroll && currentScroll > 80) {
    navbar.style.transform = 'translateY(-100%)';
  } else {
    navbar.style.transform = 'translateY(0)';
  }

  lastScroll = currentScroll;
});

// ==================== BUTTON RIPPLE EFFECT ====================
const buttons = document.querySelectorAll('.btn');

buttons.forEach(button => {
  button.addEventListener('click', function(e) {
    const ripple = document.createElement('span');
    const rect = this.getBoundingClientRect();
    const size = Math.max(rect.width, rect.height);
    const x = e.clientX - rect.left - size / 2;
    const y = e.clientY - rect.top - size / 2;

    ripple.style.width = ripple.style.height = size + 'px';
    ripple.style.left = x + 'px';
    ripple.style.top = y + 'px';
    ripple.classList.add('ripple');

    this.appendChild(ripple);

    setTimeout(() => {
      ripple.remove();
    }, 600);
  });
});

// Add ripple styles dynamically
const style = document.createElement('style');
style.textContent = `
  .ripple {
    position: absolute;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.6);
    transform: scale(0);
    animation: ripple-animation 0.6s ease-out;
    pointer-events: none;
  }

  @keyframes ripple-animation {
    to {
      transform: scale(2);
      opacity: 0;
    }
  }
`;
document.head.appendChild(style);

// ==================== CURSOR TRAIL EFFECT ====================
const cursorDot = document.createElement('div');
cursorDot.style.cssText = `
  position: fixed;
  width: 8px;
  height: 8px;
  background: rgba(34, 211, 238, 0.8);
  border-radius: 50%;
  pointer-events: none;
  z-index: 10000;
  mix-blend-mode: screen;
  transition: transform 0.1s ease;
`;
document.body.appendChild(cursorDot);

const cursorGlow = document.createElement('div');
cursorGlow.style.cssText = `
  position: fixed;
  width: 30px;
  height: 30px;
  border: 2px solid rgba(34, 211, 238, 0.3);
  border-radius: 50%;
  pointer-events: none;
  z-index: 9999;
  transition: transform 0.15s ease;
`;
document.body.appendChild(cursorGlow);

let mouseX = 0;
let mouseY = 0;
let cursorX = 0;
let cursorY = 0;

document.addEventListener('mousemove', (e) => {
  mouseX = e.clientX;
  mouseY = e.clientY;
});

function animateCursor() {
  cursorX += (mouseX - cursorX) * 0.2;
  cursorY += (mouseY - cursorY) * 0.2;

  cursorDot.style.left = cursorX - 4 + 'px';
  cursorDot.style.top = cursorY - 4 + 'px';
  cursorGlow.style.left = cursorX - 15 + 'px';
  cursorGlow.style.top = cursorY - 15 + 'px';

  requestAnimationFrame(animateCursor);
}

animateCursor();

// Cursor interaction with interactive elements
const interactiveElements = document.querySelectorAll('a, button, .card');

interactiveElements.forEach(el => {
  el.addEventListener('mouseenter', () => {
    cursorDot.style.transform = 'scale(2)';
    cursorGlow.style.transform = 'scale(1.5)';
  });

  el.addEventListener('mouseleave', () => {
    cursorDot.style.transform = 'scale(1)';
    cursorGlow.style.transform = 'scale(1)';
  });
});

// ==================== TYPING EFFECT FOR HERO TEXT ====================
const heroText = document.querySelector('.hero p');
const originalText = heroText.textContent;
heroText.textContent = '';

let charIndex = 0;

function typeText() {
  if (charIndex < originalText.length) {
    heroText.textContent += originalText.charAt(charIndex);
    charIndex++;
    setTimeout(typeText, 50);
  }
}

// Start typing after a delay
setTimeout(typeText, 1000);

// ==================== RANDOM STATS UPDATES ====================
const statElements = document.querySelectorAll('.stat span:first-child');

statElements.forEach(stat => {
  setInterval(() => {
    const currentValue = parseInt(stat.textContent);
    const change = Math.floor(Math.random() * 10 - 5);
    const newValue = Math.max(100, currentValue + change);
    stat.textContent = newValue + ' online';
  }, 5000);
});

// ==================== GLITCH EFFECT TRIGGER ====================
const glitchElement = document.querySelector('.glitch');
let glitchInterval;

function triggerGlitch() {
  glitchElement.style.animation = 'none';
  setTimeout(() => {
    glitchElement.style.animation = '';
  }, 10);
}

// Random glitch effect
setInterval(triggerGlitch, 8000);

// ==================== PERFORMANCE OPTIMIZATION ====================
// Reduce animations on low-performance devices
if (navigator.hardwareConcurrency && navigator.hardwareConcurrency < 4) {
  document.body.classList.add('reduce-motion');
  const reduceMotionStyle = document.createElement('style');
  reduceMotionStyle.textContent = `
    .reduce-motion * {
      animation-duration: 0.01ms !important;
      animation-iteration-count: 1 !important;
      transition-duration: 0.01ms !important;
    }
  `;
  document.head.appendChild(reduceMotionStyle);
}

console.log('%c🎮 LAST NEXUS 🎮', 'font-size: 20px; color: #22D3EE; font-weight: bold;');
console.log('%cWelcome to the Nexus. Your journey begins now.', 'font-size: 14px; color: #3B82F6;');