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
        html, body { height: 100%; }
        body { font-family: 'Exo 2', sans-serif; background: #0a0e27; color: #e2e8f0; overflow-x: hidden; }

        @keyframes float { 0%, 100% { transform: translateY(0px); } 50% { transform: translateY(-20px); } }
        @keyframes pulse { 0%, 100% { opacity: 0.5; transform: scale(1); } 50% { opacity: 0.8; transform: scale(1.2); } }
        @keyframes particleFloat { 0% { transform: translateY(0) translateX(0); opacity: 0; } 50% { opacity: 1; } 100% { transform: translateY(-100vh) translateX(50px); opacity: 0; } }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }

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
            const [news, setNews] = useState([]);
            const [newsLoading, setNewsLoading] = useState(true);

            useEffect(() => {
                const handleMouseMove = (e) => setMousePosition({ x: e.clientX, y: e.clientY });
                window.addEventListener('mousemove', handleMouseMove);
                return () => window.removeEventListener('mousemove', handleMouseMove);
            }, []);

            useEffect(() => {
                fetch('/api/news.php?limit=5')
                    .then(r => r.json())
                    .then(data => {
                        if (data.success) setNews(data.articles);
                    })
                    .catch(() => {})
                    .finally(() => setNewsLoading(false));
            }, []);

            return (
                <div style={styles.container}>
                    <BackgroundEffects mousePosition={mousePosition} />
                    <ParticleField />
                    <HeroSection />
                    <NewsSection articles={news} loading={newsLoading} />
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
                        <a href="https://discord.gg/wwFs8XuxFR" target="_blank" rel="noopener noreferrer" style={{ textDecoration: 'none' }}>
                            <button style={styles.buttonPrimary}>Join Our Discord</button>
                        </a>
                        <a href="worlds.php" style={{ textDecoration: 'none' }}>
                            <button style={styles.buttonSecondary}>Explore Worlds</button>
                        </a>
                        <a href="#news" style={{ textDecoration: 'none' }}>
                            <button style={styles.buttonSecondary}>Latest News</button>
                        </a>
                    </div>
                </div>
            </section>
        );

        const NewsSection = ({ articles, loading }) => {
            if (loading) return (
                <section id="news" style={styles.newsSection}>
                    <div style={styles.newsSectionInner}>
                        <h2 style={styles.sectionTitle}>LATEST NEWS</h2>
                        <p style={{ textAlign: 'center', color: '#64748b' }}>Loading...</p>
                    </div>
                </section>
            );

            if (articles.length === 0) return null;

            return (
                <section id="news" style={styles.newsSection}>
                    <div style={styles.newsSectionInner}>
                        <h2 style={styles.sectionTitle}>LATEST NEWS</h2>
                        <p style={styles.sectionSubtitle}>Stay up to date with everything happening at LastNexus.</p>
                        <div style={styles.newsGrid}>
                            {articles.map((a, idx) => (
                                <NewsCard key={a.id} article={a} featured={idx === 0} />
                            ))}
                        </div>
                    </div>
                </section>
            );
        };

        const NewsCard = ({ article, featured }) => {
            const [expanded, setExpanded] = useState(false);
            const [hovered, setHovered] = useState(false);

            const date = article.published_at
                ? new Date(article.published_at).toLocaleDateString('en-US', { year: 'numeric', month: 'long', day: 'numeric' })
                : '';

            return (
                <div
                    style={{
                        ...styles.newsCard,
                        ...(featured ? styles.newsCardFeatured : {}),
                        borderColor: hovered ? '#4FC3F7' : 'rgba(79,195,247,0.2)',
                        boxShadow: hovered ? '0 8px 40px rgba(79,195,247,0.2)' : 'none',
                        transform: hovered ? 'translateY(-4px)' : 'none',
                    }}
                    onMouseEnter={() => setHovered(true)}
                    onMouseLeave={() => setHovered(false)}
                >
                    {article.featured_image && (
                        <div style={{ ...styles.newsImg, backgroundImage: `url(${article.featured_image})` }} />
                    )}
                    <div style={styles.newsBody}>
                        {date && <div style={styles.newsDate}>{date}</div>}
                        <h3 style={styles.newsTitle}>{article.title}</h3>
                        {!expanded && article.excerpt && (
                            <p style={styles.newsExcerpt}>{article.excerpt}</p>
                        )}
                        {expanded && (
                            <div style={styles.newsContent} dangerouslySetInnerHTML={{ __html: article.content }} />
                        )}
                        <button
                            style={styles.readMore}
                            onClick={() => setExpanded(!expanded)}
                        >
                            {expanded ? 'Show Less ▲' : 'Read More ▼'}
                        </button>
                    </div>
                </div>
            );
        };

        const styles = {
            container: { position: 'relative', minHeight: '100vh', background: '#0a0e27', color: '#e2e8f0' },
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
            // News section
            newsSection: { position: 'relative', zIndex: 1, padding: '6rem 2rem 8rem', borderTop: '1px solid rgba(79,195,247,0.1)' },
            newsSectionInner: { maxWidth: '1200px', margin: '0 auto' },
            sectionTitle: { fontFamily: "'Orbitron', sans-serif", fontSize: '2.5rem', fontWeight: 900, textAlign: 'center', background: 'linear-gradient(135deg, #4FC3F7, #1E88E5)', WebkitBackgroundClip: 'text', WebkitTextFillColor: 'transparent', backgroundClip: 'text', marginBottom: '1rem', letterSpacing: '0.15em' },
            sectionSubtitle: { textAlign: 'center', color: '#64748b', marginBottom: '3rem', fontSize: '1rem' },
            newsGrid: { display: 'grid', gridTemplateColumns: 'repeat(auto-fill, minmax(340px, 1fr))', gap: '1.5rem' },
            newsCard: { background: 'rgba(19,27,58,0.7)', border: '1px solid rgba(79,195,247,0.2)', borderRadius: '8px', overflow: 'hidden', backdropFilter: 'blur(10px)', transition: 'all 0.3s', cursor: 'default' },
            newsCardFeatured: { gridColumn: 'span 2' },
            newsImg: { width: '100%', height: '200px', backgroundSize: 'cover', backgroundPosition: 'center', backgroundRepeat: 'no-repeat' },
            newsBody: { padding: '1.5rem' },
            newsDate: { color: '#4FC3F7', fontSize: '0.8rem', letterSpacing: '0.08em', textTransform: 'uppercase', marginBottom: '0.5rem' },
            newsTitle: { fontFamily: "'Orbitron', sans-serif", fontSize: '1.1rem', color: '#e2e8f0', marginBottom: '0.75rem', letterSpacing: '0.05em', lineHeight: 1.4 },
            newsExcerpt: { color: '#94a3b8', fontSize: '0.95rem', lineHeight: 1.7, marginBottom: '1rem' },
            newsContent: { color: '#94a3b8', fontSize: '0.95rem', lineHeight: 1.7, marginBottom: '1rem' },
            readMore: { background: 'none', border: 'none', color: '#4FC3F7', cursor: 'pointer', fontSize: '0.85rem', letterSpacing: '0.05em', padding: 0 },
        };

        ReactDOM.createRoot(document.getElementById('root')).render(<HomePage />);
    </script>
</body>
</html>
