<?php $currentPage = 'worlds'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LastNexus - Our Worlds</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700;900&family=Exo+2:wght@300;400;600&display=swap" rel="stylesheet">
    
    <script crossorigin src="https://unpkg.com/react@18/umd/react.production.min.js"></script>
    <script crossorigin src="https://unpkg.com/react-dom@18/umd/react-dom.production.min.js"></script>
    <script src="https://unpkg.com/@babel/standalone/babel.min.js"></script>
    
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { overflow-x: hidden; font-family: 'Exo 2', sans-serif; background: #0a0e27; color: #e2e8f0; }
        
        @keyframes float { 0%, 100% { transform: translateY(0px); } 50% { transform: translateY(-20px); } }
        @keyframes shimmer { 0% { transform: translateX(-100%) skewX(-20deg); } 100% { transform: translateX(200%) skewX(-20deg); } }
        @keyframes particleFloat { 0% { transform: translateY(0) translateX(0); opacity: 0; } 50% { opacity: 1; } 100% { transform: translateY(-100vh) translateX(50px); opacity: 0; } }
        @keyframes pulse { 0%, 100% { opacity: 1; } 50% { opacity: 0.6; } }
        
        .loading-pulse { animation: pulse 1.5s ease-in-out infinite; }
        .player-list { margin-top: 1rem; padding-top: 1rem; border-top: 1px solid rgba(79, 195, 247, 0.1); }
        .player-list-header { color: #4FC3F7; font-size: 0.85rem; font-weight: 600; margin-bottom: 0.5rem; text-transform: uppercase; letter-spacing: 0.05em; }
        .player-item { color: #94a3b8; font-size: 0.9rem; padding: 0.3rem 0; display: flex; align-items: center; }
        .player-item::before { content: '●'; color: #10b981; margin-right: 0.5rem; font-size: 0.7rem; }
        .refresh-indicator { display: inline-block; margin-left: 0.5rem; color: #4FC3F7; font-size: 0.9rem; }
        .stats-overview { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.5rem; margin-bottom: 3rem; }
        .stat-card { background: rgba(19, 27, 58, 0.6); border: 1px solid rgba(79, 195, 247, 0.2); padding: 1.5rem; text-align: center; backdrop-filter: blur(10px); border-radius: 8px; }
        .stat-value { font-family: 'Orbitron', sans-serif; font-size: 2.5rem; color: #4FC3F7; margin-bottom: 0.5rem; }
        .stat-label { color: #94a3b8; font-size: 0.9rem; text-transform: uppercase; letter-spacing: 0.1em; }
    </style>
</head>
<body>
    <?php include 'header.php'; ?>
    
    <div id="root"></div>

    <script type="text/babel">
        const { useState, useEffect } = React;

        // API configuration
        const API_URL = 'https://api.lastnexus.com/API/Status';
        const UPDATE_INTERVAL = 30000; // 30 seconds

        const WorldsPage = () => {
            const [mousePosition, setMousePosition] = useState({ x: 0, y: 0 });
            const [serverData, setServerData] = useState(null);
            const [loading, setLoading] = useState(true);
            const [lastUpdate, setLastUpdate] = useState(null);
            const [error, setError] = useState(null);

            // Mouse glow effect
            useEffect(() => {
                const handleMouseMove = (e) => setMousePosition({ x: e.clientX, y: e.clientY });
                window.addEventListener('mousemove', handleMouseMove);
                return () => window.removeEventListener('mousemove', handleMouseMove);
            }, []);

            // Fetch server status
            const fetchServerStatus = async () => {
                try {
                    setLoading(true);
                    const response = await fetch(API_URL);
                    if (!response.ok) {
                        throw new Error(`HTTP ${response.status}: ${response.statusText}`);
                    }
                    const data = await response.json();
                    
                    if (data.success) {
                        setServerData(data);
                        setLastUpdate(new Date());
                        setError(null);
                    } else {
                        setError(data.error || 'API returned unsuccessful response');
                    }
                } catch (err) {
                    console.error('Fetch error:', err);
                    setError(err.message || 'Failed to connect to server status API');
                } finally {
                    setLoading(false);
                }
            };

            // Load data on mount + periodic refresh
            useEffect(() => {
                fetchServerStatus();
                const interval = setInterval(fetchServerStatus, UPDATE_INTERVAL);
                return () => clearInterval(interval);
            }, []);

            // Static configuration for icons, names, descriptions
            const serverConfig = {
                'hytale': {
                    icon: '⚔️',
                    name: 'Hytale Server',
                    desc: 'Classic survival experience with mods, quests, and a thriving economy. Perfect for adventurers.',
                    defaultStatus: 'development'
                },
                'zomboid': {
                    icon: '🧟',
                    name: 'Zomboid Server',
                    desc: 'Survive the zombie apocalypse with friends. Build, scavenge, and outlast the horde in this intense survival experience.',
                    defaultStatus: 'offline'
                },
                'minecraft': {
                    icon: '🌍',
                    name: 'McWrold',
                    desc: 'A survival-focused eco server where every action matters. Gather resources, trade with players, build sustainable towns, and shape a living world driven by a player-run economy and long-term progression.',
                    defaultStatus: 'offline'
                },
                '7days': {
                    icon: '☠️',
                    name: '7 Days to Die',
                    desc: 'A hardcore modded 7 Days to Die server built for survivalists. Face enhanced zombies, expanded crafting, custom loot, and brutal blood moons while teaming up to rebuild, fortify, and endure a world that never stops trying to kill you.',
                    defaultStatus: 'offline'
                }
            };

            // Merge API data with static config
            const getWorldsData = () => {
                if (!serverData || !serverData.servers) {
                    return Object.entries(serverConfig).map(([id, cfg]) => ({
                        id,
                        icon: cfg.icon || '🎮',
                        name: cfg.name || 'Unknown Server',
                        desc: cfg.desc || 'No description available',
                        status: cfg.defaultStatus || 'offline',
                        players: 0,
                        maxPlayers: 0,
                        version: 'N/A',
                        map: 'Unknown',
                        ping: 0,
                        playerList: []
                    }));
                }

                return serverData.servers.map(apiServer => {
                    const cfg = serverConfig[apiServer.id] || {};
                    const status = apiServer.online ? 'online' : 'offline';

                    return {
                        id: apiServer.id,
                        icon: cfg.icon || '🎮',
                        name: cfg.name || apiServer.name || 'Unnamed Server',
                        desc: cfg.desc || 'No description available',
                        status,
                        players: apiServer.players ?? 0,
                        maxPlayers: apiServer.maxPlayers ?? 0,
                        version: apiServer.version || 'Unknown',
                        map: apiServer.map || 'Unknown',
                        ping: apiServer.ping || 0,
                        playerList: apiServer.playerList || [],
                        error: apiServer.error || null
                    };
                });
            };

            const worlds = getWorldsData();

            // Stats calculation
            const totalPlayers = worlds.reduce((sum, w) => sum + w.players, 0);
            const onlineCount = worlds.filter(w => w.status === 'online').length;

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

                    <section style={styles.section}>
                        <div style={styles.sectionContainer}>
                            <h1 style={styles.sectionTitle}>OUR WORLDS</h1>
                            <p style={styles.sectionSubtitle}>
                                Explore the different servers and join the adventure. Real-time status and player counts updated every 30 seconds.
                            </p>

                            {error && (
                                <div style={styles.errorBanner}>
                                    ⚠️ {error} {lastUpdate && `(Last successful update: ${lastUpdate.toLocaleTimeString()})`}
                                </div>
                            )}

                            {loading && !serverData && (
                                <div style={{ textAlign: 'center', padding: '4rem 0' }}>
                                    <div className="loading-pulse">Loading server status...</div>
                                </div>
                            )}

                            <div className="stats-overview">
                                <div className="stat-card">
                                    <div className="stat-value">{onlineCount}</div>
                                    <div className="stat-label">Servers Online</div>
                                </div>
                                <div className="stat-card">
                                    <div className="stat-value">{totalPlayers}</div>
                                    <div className="stat-label">Players Online</div>
                                </div>
                                <div className="stat-card">
                                    <div className="stat-value">{worlds.length}</div>
                                    <div className="stat-label">Total Worlds</div>
                                </div>
                            </div>

                            <div style={styles.grid}>
                                {worlds.map((world) => (
                                    <WorldCard key={world.id} world={world} />
                                ))}
                            </div>

                            {lastUpdate && (
                                <p style={{ textAlign: 'center', color: '#64748b', marginTop: '2rem', fontSize: '0.9rem' }}>
                                    Last updated: {lastUpdate.toLocaleString()}
                                </p>
                            )}
                        </div>
                    </section>
                </div>
            );
        };

        const WorldCard = ({ world }) => {
            const [isHovered, setIsHovered] = useState(false);

            const statusColors = {
                online: { bg: 'rgba(16, 185, 129, 0.2)', border: '#10b981', text: '#10b981' },
                offline: { bg: 'rgba(239, 68, 68, 0.2)', border: '#ef4444', text: '#ef4444' },
                development: { bg: 'rgba(168, 85, 247, 0.2)', border: '#a855f7', text: '#a855f7' },
                maintenance: { bg: 'rgba(251, 191, 36, 0.2)', border: '#fbbf24', text: '#fbbf24' }
            };

            const color = statusColors[world.status] || statusColors.offline;

            return (
                <div 
                    style={{
                        ...styles.card,
                        transform: isHovered ? 'translateY(-10px)' : 'translateY(0)',
                        borderColor: isHovered ? '#4FC3F7' : color.border,
                        boxShadow: isHovered ? '0 10px 50px rgba(79, 195, 247, 0.3)' : 'none'
                    }}
                    onMouseEnter={() => setIsHovered(true)}
                    onMouseLeave={() => setIsHovered(false)}
                >
                    <div style={styles.cardIcon}>{world.icon}</div>
                    <h3 style={styles.cardTitle}>{world.name}</h3>
                    
                    <div style={{
                        ...styles.statusBadge,
                        background: color.bg,
                        border: `1px solid ${color.border}`,
                        color: color.text
                    }}>
                        ● {world.status.toUpperCase()}
                    </div>

                    {world.error && (
                        <div style={{ color: '#ef4444', fontSize: '0.85rem', margin: '0.5rem 0' }}>
                            {world.error}
                        </div>
                    )}

                    <p style={styles.cardDescription}>{world.desc}</p>
                    
                    <div style={styles.cardFooter}>
                        <span>👥 {world.players}/{world.maxPlayers} Players</span>
                        <span>📦 {world.version}</span>
                    </div>

                    {world.status === 'online' && (
                        <div style={{ ...styles.cardFooter, paddingTop: '0.5rem', borderTop: 'none' }}>
                            <span>🗺️ {world.map}</span>
                            {world.ping > 0 && <span>📶 {world.ping}ms</span>}
                        </div>
                    )}

                    {world.status === 'online' && world.playerList?.length > 0 && (
                        <div className="player-list">
                            <div className="player-list-header">Online Players:</div>
                            {world.playerList.slice(0, 5).map((player, idx) => (
                                <div key={idx} className="player-item">
                                    {player.name || 'Unknown Player'}
                                </div>
                            ))}
                            {world.playerList.length > 5 && (
                                <div style={{ color: '#64748b', fontSize: '0.85rem', marginTop: '0.3rem' }}>
                                    +{world.playerList.length - 5} more...
                                </div>
                            )}
                        </div>
                    )}

                    {isHovered && <div style={styles.shimmer} />}
                </div>
            );
        };

        const styles = {
            container: { position: 'relative', minHeight: '100vh', background: '#0a0e27', color: '#e2e8f0' },
            gridPattern: { position: 'fixed', top: 0, left: 0, right: 0, bottom: 0, backgroundImage: 'linear-gradient(#4FC3F7 1px, transparent 1px), linear-gradient(90deg, #4FC3F7 1px, transparent 1px)', backgroundSize: '50px 50px', opacity: 0.03, pointerEvents: 'none', zIndex: 0 },
            mouseGlow: { position: 'fixed', width: '600px', height: '600px', borderRadius: '50%', background: 'radial-gradient(circle, rgba(79, 195, 247, 0.15), transparent 70%)', pointerEvents: 'none', transition: 'left 0.3s, top 0.3s', zIndex: 0 },
            section: { position: 'relative', padding: '10rem 2rem 6rem', zIndex: 1 },
            sectionContainer: { maxWidth: '1400px', margin: '0 auto' },
            sectionTitle: { fontSize: '3rem', fontFamily: "'Orbitron', sans-serif", textAlign: 'center', marginBottom: '1rem', background: 'linear-gradient(135deg, #4FC3F7, #1E88E5)', WebkitBackgroundClip: 'text', WebkitTextFillColor: 'transparent', backgroundClip: 'text', letterSpacing: '0.15em' },
            sectionSubtitle: { textAlign: 'center', color: '#94a3b8', fontSize: '1.1rem', maxWidth: '800px', margin: '0 auto 4rem', lineHeight: 1.7 },
            errorBanner: { background: 'rgba(239, 68, 68, 0.1)', border: '1px solid #ef4444', color: '#ef4444', padding: '1rem', borderRadius: '8px', textAlign: 'center', marginBottom: '2rem' },
            grid: { display: 'grid', gridTemplateColumns: 'repeat(auto-fit, minmax(320px, 1fr))', gap: '2rem' },
            card: { background: 'rgba(19, 27, 58, 0.6)', border: '1px solid rgba(79, 195, 247, 0.2)', padding: '2.5rem', position: 'relative', overflow: 'hidden', transition: 'all 0.4s', backdropFilter: 'blur(10px)', borderRadius: '8px' },
            cardIcon: { fontSize: '4rem', marginBottom: '1.5rem', display: 'inline-block', filter: 'drop-shadow(0 0 10px #4FC3F7)', animation: 'float 3s ease-in-out infinite' },
            cardTitle: { fontFamily: "'Orbitron', sans-serif", fontSize: '1.5rem', marginBottom: '1rem', color: '#4FC3F7', letterSpacing: '0.1em', textTransform: 'uppercase' },
            statusBadge: { display: 'inline-block', fontSize: '0.85rem', fontWeight: 600, marginBottom: '1rem', padding: '0.3rem 0.8rem', borderRadius: '20px', textTransform: 'uppercase', letterSpacing: '0.05em' },
            cardDescription: { color: '#94a3b8', lineHeight: 1.7, marginBottom: '1.5rem' },
            cardFooter: { display: 'flex', justifyContent: 'space-between', paddingTop: '1.5rem', borderTop: '1px solid rgba(79, 195, 247, 0.1)', color: '#94a3b8', fontSize: '0.9rem' },
            shimmer: { position: 'absolute', top: 0, left: 0, right: 0, bottom: 0, background: 'linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.1), transparent)', animation: 'shimmer 2s linear infinite' },
        };

        ReactDOM.createRoot(document.getElementById('root')).render(<WorldsPage />);
    </script>
</body>
</html>