<?php $currentPage = 'home'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LastNexus - Home</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700;900&family=Exo+2:wght@300;400;600&display=swap" rel="stylesheet">
    
    <script crossorigin src="https://unpkg.com/react@18/umd/react.production.min.js"></script>
    <script crossorigin src="https://unpkg.com/react-dom@18/umd/react-dom.production.min.js"></script>
    <script src="https://unpkg.com/@babel/standalone/babel.min.js"></script>
    
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        html, body { height: 100%; overflow: hidden; }
        body { font-family: 'Exo 2', sans-serif; background: #0a0e27; color: #e2e8f0; }
        
        @keyframes float { 0%, 100% { transform: translateY(0px); } 50% { transform: translateY(-20px); } }
        @keyframes pulse { 0%, 100% { opacity: 0.5; transform: scale(1); } 50% { opacity: 0.8; transform: scale(1.2); } }
        @keyframes particleFloat { 0% { transform: translateY(0) translateX(0); opacity: 0; } 50% { opacity: 1; } 100% { transform: translateY(-100vh) translateX(50px); opacity: 0; } }
        
        @media (max-width: 768px) { 
            h1 { font-size: 3rem !important; }
        }
        @media (max-width: 480px) { 
            h1 { font-size: 2.5rem !important; }
        }
    </style>
</head>
<body>
    <?php include 'header.php'; ?>
    
    <div id="root"></div>

    <script type="text/babel">
        const { useState, useEffect } = React;

        const HomePage = () => {
            const [mousePosition, setMousePosition] = useState({ x: 0, y: 0 });
            useEffect(() => {
                const handleMouseMove = (e) => setMousePosition({ x: e.clientX, y: e.clientY });
                window.addEventListener('mousemove', handleMouseMove);
                return () => window.removeEventListener('mousemove', handleMouseMove);
            }, []);

            return (
                <div style={styles.container}>
                    <BackgroundEffects mousePosition={mousePosition} />
                    <ParticleField />
                    <HeroSection />
                </div>
            );
        };

        const BackgroundEffects = ({ mousePosition }) => (
            <>
                <div style={styles.gridPattern} />
                <div style={{ ...styles.mouseGlow, left: mousePosition.x - 300, top: mousePosition.y - 300 }} />
            </>
        );

        const ParticleField = () => {
            const particles = Array.from({ length: 30 }, (_, i) => ({
                id: i, left: `${Math.random() * 100}%`,
                animationDelay: `${Math.random() * 5}s`,
                animationDuration: `${15 + Math.random() * 10}s`,
            }));

            return (
                <div style={styles.particleContainer}>
                    {particles.map((p) => (
                        <div key={p.id} style={{ ...styles.particle, left: p.left, animationDelay: p.animationDelay, animationDuration: p.animationDuration }} />
                    ))}
                </div>
            );
        };

        const HeroSection = () => (
            <section style={styles.hero}>
                <div style={styles.heroGlow} />
                <div style={styles.heroContent}>
                    <h1 style={styles.heroTitle}>WELCOME TO LASTNEXUS</h1>
                    <p style={styles.heroSubtitle}>A collective of friends, gamers, and creators. Explore our private server Worlds, discover games crafted by our studio, and join our growing community.</p>
                    <div style={styles.heroButtons}>
                        <a
  href="https://discord.gg/wwFs8XuxFR"
  target="_blank"
  rel="noopener noreferrer"
  style={{ textDecoration: 'none' }}
>
  <button style={styles.buttonPrimary}>
    Join Our Discord
  </button>
</a>

                        <a href="worlds.php" style={{ textDecoration: 'none' }}><button style={styles.buttonSecondary}>Explore Worlds</button></a>
                    </div>
                </div>
            </section>
        );

        const styles = {
            container: { position: 'relative', height: '100vh', background: '#0a0e27', color: '#e2e8f0', overflow: 'hidden' },
            gridPattern: { position: 'fixed', top: 0, left: 0, right: 0, bottom: 0, backgroundImage: 'linear-gradient(#4FC3F7 1px, transparent 1px), linear-gradient(90deg, #4FC3F7 1px, transparent 1px)', backgroundSize: '50px 50px', opacity: 0.03, pointerEvents: 'none', zIndex: 0 },
            mouseGlow: { position: 'fixed', width: '600px', height: '600px', borderRadius: '50%', background: 'radial-gradient(circle, rgba(79, 195, 247, 0.15), transparent 70%)', pointerEvents: 'none', transition: 'left 0.3s, top 0.3s', zIndex: 0 },
            particleContainer: { position: 'fixed', top: 0, left: 0, right: 0, bottom: 0, pointerEvents: 'none', overflow: 'hidden', zIndex: 0 },
            particle: { position: 'absolute', bottom: 0, width: '2px', height: '2px', background: '#4FC3F7', borderRadius: '50%', animation: 'particleFloat linear infinite' },
            hero: { position: 'relative', minHeight: '100vh', display: 'flex', alignItems: 'center', justifyContent: 'center', textAlign: 'center', padding: '6rem 2rem 2rem', zIndex: 1 },
            heroGlow: { position: 'absolute', top: '50%', left: '50%', transform: 'translate(-50%, -50%)', width: '800px', height: '800px', background: 'radial-gradient(circle, rgba(79, 195, 247, 0.15), transparent 70%)', animation: 'pulse 4s ease-in-out infinite' },
            heroContent: { position: 'relative', zIndex: 10, maxWidth: '900px' },
            heroTitle: { fontSize: '4rem', fontWeight: 900, fontFamily: "'Orbitron', sans-serif", background: 'linear-gradient(135deg, #4FC3F7, #1E88E5)', WebkitBackgroundClip: 'text', WebkitTextFillColor: 'transparent', backgroundClip: 'text', marginBottom: '1.5rem', letterSpacing: '0.2em' },
            heroSubtitle: { fontSize: '1.2rem', color: '#94a3b8', marginBottom: '2.5rem', lineHeight: 1.6 },
            heroButtons: { display: 'flex', gap: '1.5rem', justifyContent: 'center', flexWrap: 'wrap' },
            buttonPrimary: { padding: '1.2rem 3rem', fontFamily: "'Orbitron', sans-serif", fontWeight: 700, textTransform: 'uppercase', border: 'none', cursor: 'pointer', background: 'linear-gradient(135deg, #4FC3F7, #1E88E5)', color: 'white', fontSize: '1rem', letterSpacing: '0.1em', borderRadius: '4px', boxShadow: '0 0 40px rgba(79, 195, 247, 0.4)', transition: 'all 0.3s' },
            buttonSecondary: { padding: '1.2rem 3rem', fontFamily: "'Orbitron', sans-serif", fontWeight: 700, textTransform: 'uppercase', border: '2px solid #4FC3F7', cursor: 'pointer', background: 'transparent', color: '#4FC3F7', fontSize: '1rem', letterSpacing: '0.1em', borderRadius: '4px', transition: 'all 0.3s' },
        };

        ReactDOM.createRoot(document.getElementById('root')).render(<HomePage />);
    </script>
</body>
</html>