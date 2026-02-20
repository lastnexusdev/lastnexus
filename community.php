<?php $currentPage = 'community'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LastNexus - Community</title>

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

<script type="text/babel">
const { useState, useEffect } = React;

const CommunityPage = () => {
    const [mousePosition, setMousePosition] = useState({ x: 0, y: 0 });
    const [discordMembers, setDiscordMembers] = useState('—');

    useEffect(() => {
        const handleMouseMove = (e) => {
            setMousePosition({ x: e.clientX, y: e.clientY });
        };
        window.addEventListener('mousemove', handleMouseMove);
        return () => window.removeEventListener('mousemove', handleMouseMove);
    }, []);

    useEffect(() => {
        fetch('/api/discord_stats.php')
            .then(res => res.json())
            .then(data => {
                if (data.success && data.members) {
                    setDiscordMembers(data.members + '+');
                } else {
                    setDiscordMembers('—');
                }
            })
            .catch(() => setDiscordMembers('—'));
    }, []);

    const stats = [
        { number: discordMembers, label: 'Online Members' },
        { number: '1', label: 'Active Worlds' },
        { number: '2', label: 'Games in Development' },
        { number: '2017', label: 'Founded' },
    ];

    return (
        <div style={styles.container}>
            <div style={styles.gridPattern} />
            <div
                style={{
                    ...styles.mouseGlow,
                    left: mousePosition.x - 300,
                    top: mousePosition.y - 300
                }}
            />
            <div style={styles.particleContainer}>
                {Array.from({ length: 30 }, (_, i) => ({
                    id: i,
                    left: `${Math.random() * 100}%`,
                    animationDelay: `${Math.random() * 5}s`,
                    animationDuration: `${15 + Math.random() * 10}s`,
                })).map(p => (
                    <div
                        key={p.id}
                        style={{
                            ...styles.particle,
                            left: p.left,
                            animationDelay: p.animationDelay,
                            animationDuration: p.animationDuration
                        }}
                    />
                ))}
            </div>

            <section style={styles.section}>
                <div style={styles.sectionContainer}>
                    <h2 style={styles.sectionTitle}>OUR COMMUNITY</h2>

                    <div style={styles.statsGrid}>
                        {stats.map(stat => (
                            <div key={stat.label} style={styles.statItem}>
                                <div style={styles.statNumber}>{stat.number}</div>
                                <div style={styles.statLabel}>{stat.label}</div>
                            </div>
                        ))}
                    </div>

                    <div style={styles.communityJoin}>
                        <h3 style={styles.joinTitle}>Join the Nexus</h3>
                        <p style={styles.joinText}>
                            We're a close-knit community of friends who love gaming, creating,
                            and building together. Whether you want to explore our worlds,
                            playtest our games, or just hang out you're welcome here.
                        </p>
                        <div style={styles.joinButtons}>
                            <button style={styles.buttonPrimary}>Join Discord</button>
                            <button style={styles.buttonSecondary}>Apply to Join</button>
                        </div>
                    </div>

                    <div style={styles.footer}>
                        <div style={styles.footerContent}>
                            <div style={styles.footerSection}>
                                <h4 style={styles.footerTitle}>About LastNexus</h4>
                                <p style={styles.footerText}>
                                    A collective of friends who love gaming and creating together.
                                    We run private servers and develop indie games for the community.
                                </p>
                            </div>

                            <div style={styles.footerSection}>
                                <h4 style={styles.footerTitle}>Our Worlds</h4>
                                <div style={styles.footerLinks}>
                                    {['Wilderness Realm','PvP Arena',"Builder's Paradise",'Roleplay Haven'].map(w => (
                                        <a key={w} href="worlds.php" style={styles.footerLink}>{w}</a>
                                    ))}
                                </div>
                            </div>

                            <div style={styles.footerSection}>
                                <h4 style={styles.footerTitle}>Game Studio</h4>
                                <div style={styles.footerLinks}>
                                    {['Nexus Legends','Starbound Chronicles','Survival Archipelago','Developer Blog'].map(g => (
                                        <a key={g} href="game-studio.php" style={styles.footerLink}>{g}</a>
                                    ))}
                                </div>
                            </div>

                            <div style={styles.footerSection}>
                                <h4 style={styles.footerTitle}>Community</h4>
                                <div style={styles.footerLinks}>
                                    {['Join Discord','Server Status','Wiki & Guides','Support'].map(c => (
                                        <a key={c} href="#" style={styles.footerLink}>{c}</a>
                                    ))}
                                </div>
                            </div>
                        </div>

                        <div style={styles.footerBottom}>
                            <p>&copy; 2026 LastNexus Game Studio. Built by gamers, for gamers.</p>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    );
};

const styles = {
    container: { position: 'relative', minHeight: '100vh' },
    gridPattern: {
        position: 'fixed',
        inset: 0,
        backgroundImage:
            'linear-gradient(#4FC3F7 1px, transparent 1px), linear-gradient(90deg, #4FC3F7 1px, transparent 1px)',
        backgroundSize: '50px 50px',
        opacity: 0.03,
        pointerEvents: 'none'
    },
    mouseGlow: {
        position: 'fixed',
        width: '600px',
        height: '600px',
        borderRadius: '50%',
        background: 'radial-gradient(circle, rgba(79,195,247,.15), transparent 70%)',
        pointerEvents: 'none',
        transition: 'left .3s, top .3s'
    },
    particleContainer: { position: 'fixed', inset: 0, pointerEvents: 'none' },
    particle: {
        position: 'absolute',
        bottom: 0,
        width: '2px',
        height: '2px',
        background: '#4FC3F7',
        borderRadius: '50%',
        animation: 'particleFloat linear infinite'
    },
    section: { padding: '10rem 2rem 6rem', position: 'relative', zIndex: 1 },
    sectionContainer: { maxWidth: '1400px', margin: '0 auto' },
    sectionTitle: {
        fontSize: '3rem',
        fontFamily: 'Orbitron',
        textAlign: 'center',
        marginBottom: '4rem',
        background: 'linear-gradient(135deg,#4FC3F7,#1E88E5)',
        WebkitBackgroundClip: 'text',
        WebkitTextFillColor: 'transparent',
        letterSpacing: '.15em'
    },
    statsGrid: {
        display: 'grid',
        gridTemplateColumns: 'repeat(auto-fit,minmax(200px,1fr))',
        gap: '3rem',
        marginBottom: '6rem',
        textAlign: 'center'
    },
    statItem: { padding: '2rem' },
    statNumber: {
        fontSize: '4rem',
        fontFamily: 'Orbitron',
        fontWeight: 900,
        background: 'linear-gradient(135deg,#4FC3F7,#1E88E5)',
        WebkitBackgroundClip: 'text',
        WebkitTextFillColor: 'transparent'
    },
    statLabel: {
        color: '#94a3b8',
        textTransform: 'uppercase',
        letterSpacing: '.1em'
    },
    communityJoin: { textAlign: 'center', maxWidth: '800px', margin: '0 auto 6rem' },
    joinTitle: { fontFamily: 'Orbitron', color: '#4FC3F7', fontSize: '2rem' },
    joinText: { color: '#94a3b8', lineHeight: 1.8, margin: '1.5rem 0 2rem' },
    joinButtons: { display: 'flex', gap: '1.5rem', justifyContent: 'center', flexWrap: 'wrap' },
    buttonPrimary: {
        padding: '1.2rem 3rem',
        fontFamily: 'Orbitron',
        border: 'none',
        cursor: 'pointer',
        background: 'linear-gradient(135deg,#4FC3F7,#1E88E5)',
        color: '#fff',
        boxShadow: '0 0 40px rgba(79,195,247,.4)'
    },
    buttonSecondary: {
        padding: '1.2rem 3rem',
        fontFamily: 'Orbitron',
        border: '2px solid #4FC3F7',
        background: 'transparent',
        color: '#4FC3F7',
        cursor: 'pointer'
    },
    footer: {
        background: 'rgba(10,14,39,.6)',
        borderTop: '1px solid rgba(79,195,247,.2)',
        padding: '4rem 0 2rem',
        borderRadius: '8px'
    },
    footerContent: {
        maxWidth: '1200px',
        margin: '0 auto',
        display: 'grid',
        gridTemplateColumns: 'repeat(auto-fit,minmax(250px,1fr))',
        gap: '3rem',
        padding: '0 2rem'
    },
    footerSection: { display: 'flex', flexDirection: 'column', gap: '1rem' },
    footerTitle: { fontFamily: 'Orbitron', color: '#4FC3F7' },
    footerText: { color: '#94a3b8', lineHeight: 1.6 },
    footerLinks: { display: 'flex', flexDirection: 'column', gap: '.8rem' },
    footerLink: { color: '#94a3b8', textDecoration: 'none' },
    footerBottom: {
        paddingTop: '2rem',
        borderTop: '1px solid rgba(79,195,247,.1)',
        textAlign: 'center',
        color: '#94a3b8'
    }
};

ReactDOM.createRoot(document.getElementById('root')).render(<CommunityPage />);
</script>
</body>
</html>
