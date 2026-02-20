<?php $currentPage = 'GameStudio'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>LastNexus - Game Studio</title>

<link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700;900&family=Exo+2:wght@300;400;600&display=swap" rel="stylesheet">

<script crossorigin src="https://unpkg.com/react@18/umd/react.production.min.js"></script>
<script crossorigin src="https://unpkg.com/react-dom@18/umd/react-dom.production.min.js"></script>
<script src="https://unpkg.com/@babel/standalone/babel.min.js"></script>

<style>
* { margin: 0; padding: 0; box-sizing: border-box; }
body {
    overflow-x: hidden;
    font-family: 'Exo 2', sans-serif;
    background: #0a0e27;
    color: #e2e8f0;
}

/* CSS variables for mouse glow */
:root {
    --mouse-x: 50vw;
    --mouse-y: 50vh;
}

/* Animations */
@keyframes float {
    0%,100% { transform: translateY(0); }
    50% { transform: translateY(-20px); }
}
@keyframes shimmer {
    0% { transform: translateX(-100%) skewX(-20deg); }
    100% { transform: translateX(200%) skewX(-20deg); }
}
@keyframes particleFloat {
    0% { transform: translateY(0) translateX(0); opacity: 0; }
    50% { opacity: 1; }
    100% { transform: translateY(-100vh) translateX(50px); opacity: 0; }
}
</style>
</head>
<body>

<?php include 'header.php'; ?>

<div id="root"></div>

<!-- PURE JS mouse tracking (NO REACT) -->
<script>
document.addEventListener('mousemove', e => {
  document.documentElement.style.setProperty('--mouse-x', e.clientX + 'px');
  document.documentElement.style.setProperty('--mouse-y', e.clientY + 'px');
});
</script>

<script type="text/babel">
const { useState } = React;

const games = [
  {
    icon: '🎮',
    name: 'The New Universes: ~ Eine Neue Reise Beginnt ~ Chapter 1',
    status: 'released',
    desc: 'Anime-style sci-fi kinetic visual novel set in a fractured interstellar galaxy.',
    gradient: 'linear-gradient(135deg,#4FC3F7,#1E88E5)',
    downloadUrl: 'https://store.steampowered.com/app/1073990',
    learnMoreUrl: 'https://www.tnuproject.net/visual-novels/'
  },
  {
    icon: '🌌',
    name: 'Sins Of Time',
    status: 'concept',
    desc: 'Ancient gods, forbidden artifacts, and wars that scar time itself.',
    gradient: 'linear-gradient(135deg,#a855f7,#ec4899)'
  },
  {
    icon: '🏝️',
    name: 'Tax Preparer Simulator',
    status: 'development',
    desc: 'High-risk filings, demanding clients, and decisions with consequences.',
    gradient: 'linear-gradient(135deg,#10b981,#06b6d4)'
  }
];

const GameCard = ({ game }) => {
  const [hover, setHover] = useState(false);

  const statusMap = {
    released: { label:'RELEASED', grad:'linear-gradient(135deg,#10b981,#059669)' },
    development:{ label:'IN DEVELOPMENT', grad:'linear-gradient(135deg,#4FC3F7,#1E88E5)' },
    concept:{ label:'CONCEPT', grad:'linear-gradient(135deg,#6366f1,#8b5cf6)' }
  };

  return (
    <div
      style={{
        ...styles.card,
        transform: hover ? 'translateY(-10px)' : 'translateY(0)',
        boxShadow: hover ? '0 20px 60px rgba(79,195,247,.4)' : '0 5px 20px rgba(0,0,0,.5)'
      }}
      onMouseEnter={()=>setHover(true)}
      onMouseLeave={()=>setHover(false)}
    >
      <div style={{ ...styles.image, background: game.gradient }}>
        <span style={styles.iconFloat}>{game.icon}</span>
        <div style={styles.shimmer} />
      </div>

      <div style={styles.content}>
        <div style={{ ...styles.status, background: statusMap[game.status].grad }}>
          {statusMap[game.status].label}
        </div>
        <h3 style={styles.title}>{game.name}</h3>
        <p style={styles.desc}>{game.desc}</p>

        <div style={styles.buttons}>
          {game.downloadUrl &&
            <a href={game.downloadUrl} target="_blank" rel="noopener noreferrer" style={{flex:1}}>
              <button style={styles.primary}>Download</button>
            </a>
          }
          {game.learnMoreUrl &&
            <a href={game.learnMoreUrl} target="_blank" rel="noopener noreferrer" style={{flex:1}}>
              <button style={styles.secondary}>Learn More</button>
            </a>
          }
        </div>
      </div>
    </div>
  );
};

const GameStudioPage = () => (
  <div style={styles.container}>
    <div style={styles.gridPattern} />
    <div style={styles.mouseGlow} />
    <div style={styles.particles}>
      {Array.from({length:30}).map((_,i)=>(
        <div key={i} style={{
          ...styles.particle,
          left:`${Math.random()*100}%`,
          animationDelay:`${Math.random()*5}s`,
          animationDuration:`${15+Math.random()*10}s`
        }} />
      ))}
    </div>

    <section style={styles.section}>
      <h2 style={styles.header}>LASTNEXUS GAME STUDIO</h2>
      <p style={styles.sub}>Games developed by our team — from concept to launch.</p>
      <div style={styles.grid}>
        {games.map(g=><GameCard key={g.name} game={g} />)}
      </div>
    </section>
  </div>
);

const styles = {
container:{ position:'relative', minHeight:'100vh' },

gridPattern:{
  position:'fixed', inset:0,
  backgroundImage:'linear-gradient(#4FC3F7 1px,transparent 1px),linear-gradient(90deg,#4FC3F7 1px,transparent 1px)',
  backgroundSize:'50px 50px', opacity:.03, pointerEvents:'none'
},

mouseGlow:{
  position:'fixed',
  width:'600px', height:'600px',
  borderRadius:'50%',
  background:'radial-gradient(circle, rgba(79,195,247,.15), transparent 70%)',
  left:'calc(var(--mouse-x) - 300px)',
  top:'calc(var(--mouse-y) - 300px)',
  pointerEvents:'none',
  transition:'left .1s linear, top .1s linear'
},

particles:{ position:'fixed', inset:0, pointerEvents:'none' },

particle:{
  position:'absolute', bottom:0,
  width:'2px', height:'2px',
  background:'#4FC3F7', borderRadius:'50%',
  animation:'particleFloat linear infinite'
},

section:{ padding:'10rem 2rem 6rem', position:'relative', zIndex:1 },

header:{
  textAlign:'center',
  fontFamily:"'Orbitron'",
  fontSize:'3rem',
  background:'linear-gradient(135deg,#4FC3F7,#1E88E5)',
  WebkitBackgroundClip:'text',
  WebkitTextFillColor:'transparent'
},

sub:{ textAlign:'center', color:'#94a3b8', margin:'1rem auto 4rem' },

grid:{ maxWidth:'1400px', margin:'0 auto', display:'grid', gap:'2rem', gridTemplateColumns:'repeat(auto-fit,minmax(320px,1fr))' },

card:{
  background:'rgba(10,14,39,.8)',
  border:'1px solid rgba(79,195,247,.2)',
  borderRadius:'8px',
  overflow:'hidden',
  transition:'transform .4s, box-shadow .4s'
},

image:{ height:'250px', display:'flex', alignItems:'center', justifyContent:'center', position:'relative' },

iconFloat:{ fontSize:'5rem', animation:'float 4s ease-in-out infinite' },

shimmer:{ position:'absolute', inset:0, background:'linear-gradient(45deg,transparent,rgba(255,255,255,.1),transparent)', animation:'shimmer 3s linear infinite' },

content:{ padding:'2rem' },
status:{ display:'inline-block', padding:'0.4rem 1rem', borderRadius:'20px', color:'#fff', marginBottom:'1rem' },
title:{ fontFamily:"'Orbitron'", fontSize:'1.5rem', marginBottom:'1rem' },
desc:{ color:'#94a3b8', marginBottom:'1.5rem' },
buttons:{ display:'flex', gap:'1rem' },
primary:{ width:'100%', padding:'0.8rem', background:'linear-gradient(135deg,#4FC3F7,#1E88E5)', border:'none', color:'#fff', fontFamily:"'Orbitron'" },
secondary:{ width:'100%', padding:'0.8rem', background:'transparent', border:'2px solid #4FC3F7', color:'#4FC3F7', fontFamily:"'Orbitron'" }
};

ReactDOM.createRoot(document.getElementById('root')).render(<GameStudioPage />);
</script>
</body>
</html>
