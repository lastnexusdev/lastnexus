<?php $currentPage = 'music'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LastNexus - Music</title>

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

        @keyframes particleFloat1 {
            0%, 100% { transform: translate(0, 0); }
            25% { transform: translate(30px, -40px); }
            50% { transform: translate(-20px, -80px); }
            75% { transform: translate(-40px, -40px); }
        }
        
        @keyframes particleFloat2 {
            0%, 100% { transform: translate(0, 0); }
            25% { transform: translate(-35px, 45px); }
            50% { transform: translate(25px, 70px); }
            75% { transform: translate(40px, 30px); }
        }
        
        @keyframes particleFloat3 {
            0%, 100% { transform: translate(0, 0); }
            33% { transform: translate(50px, 20px); }
            66% { transform: translate(-30px, 60px); }
        }
        
        @keyframes particleFloat4 {
            0%, 100% { transform: translate(0, 0); }
            25% { transform: translate(-25px, -50px); }
            50% { transform: translate(35px, -30px); }
            75% { transform: translate(15px, 40px); }
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }

        @keyframes spin {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: rgba(10, 14, 39, 0.5); }
        ::-webkit-scrollbar-thumb { background: rgba(79, 195, 247, 0.3); border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: rgba(79, 195, 247, 0.5); }
    </style>
</head>
<body>
<?php include 'header.php'; ?>

<div id="root"></div>

<script type="text/babel">
const { useState, useEffect, useRef } = React;

const MusicPlayer = () => {
    const [library, setLibrary] = useState({});
    const [loading, setLoading] = useState(true);
    const [selectedFolder, setSelectedFolder] = useState(null);
    const [currentTrack, setCurrentTrack] = useState(null);
    const [isPlaying, setIsPlaying] = useState(false);
    const [progress, setProgress] = useState(0);
    const [duration, setDuration] = useState(0);
    const [volume, setVolume] = useState(0.7);
    const [audioData, setAudioData] = useState({ bass: 0, mid: 0, treble: 0, overall: 0 });
    const audioRef = useRef(null);
    const audioContextRef = useRef(null);
    const analyserRef = useRef(null);
    const sourceRef = useRef(null);
    const animationFrameRef = useRef(null);

    useEffect(() => {
        fetchMusicLibrary();
    }, []);

    const initAudioContext = () => {
        if (!audioContextRef.current && audioRef.current) {
            const audioContext = new (window.AudioContext || window.webkitAudioContext)();
            const analyser = audioContext.createAnalyser();
            analyser.fftSize = 256;
            
            const source = audioContext.createMediaElementSource(audioRef.current);
            source.connect(analyser);
            analyser.connect(audioContext.destination);
            
            audioContextRef.current = audioContext;
            analyserRef.current = analyser;
            sourceRef.current = source;
            
            startVisualization();
        }
    };

    const startVisualization = () => {
        const analyser = analyserRef.current;
        if (!analyser) return;

        const bufferLength = analyser.frequencyBinCount;
        const dataArray = new Uint8Array(bufferLength);

        const animate = () => {
            if (!isPlaying) return;
            
            analyser.getByteFrequencyData(dataArray);

            const bassEnd = Math.floor(bufferLength * 0.2);
            const midEnd = Math.floor(bufferLength * 0.6);
            
            const bass = dataArray.slice(0, bassEnd).reduce((a, b) => a + b, 0) / bassEnd / 255;
            const mid = dataArray.slice(bassEnd, midEnd).reduce((a, b) => a + b, 0) / (midEnd - bassEnd) / 255;
            const treble = dataArray.slice(midEnd).reduce((a, b) => a + b, 0) / (bufferLength - midEnd) / 255;
            const overall = dataArray.reduce((a, b) => a + b, 0) / bufferLength / 255;

            setAudioData({ bass, mid, treble, overall });
            
            animationFrameRef.current = requestAnimationFrame(animate);
        };

        animate();
    };

    useEffect(() => {
        if (isPlaying) {
            startVisualization();
        } else {
            if (animationFrameRef.current) {
                cancelAnimationFrame(animationFrameRef.current);
            }
        }
        
        return () => {
            if (animationFrameRef.current) {
                cancelAnimationFrame(animationFrameRef.current);
            }
        };
    }, [isPlaying]);

    const fetchMusicLibrary = async () => {
        try {
            const response = await fetch('/api/music_library.php');
            const data = await response.json();
            if (data.success) {
                setLibrary(data.library);
                const folders = Object.keys(data.library);
                if (folders.length > 0) setSelectedFolder(folders[0]);
            }
        } catch (error) {
            console.error('Error loading music library:', error);
        } finally {
            setLoading(false);
        }
    };

    useEffect(() => {
        if (audioRef.current) audioRef.current.volume = volume;
    }, [volume]);

    const playTrack = (track) => {
        setCurrentTrack(track);
        setIsPlaying(true);
        if (audioRef.current) {
            audioRef.current.src = track.path;
            audioRef.current.play();
            
            if (!audioContextRef.current) {
                initAudioContext();
            } else if (audioContextRef.current.state === 'suspended') {
                audioContextRef.current.resume();
            }
        }
    };

    const togglePlayPause = () => {
        if (audioRef.current) {
            if (isPlaying) {
                audioRef.current.pause();
            } else {
                audioRef.current.play();
            }
            setIsPlaying(!isPlaying);
        }
    };

    const handleTimeUpdate = () => {
        if (audioRef.current) setProgress(audioRef.current.currentTime);
    };

    const handleLoadedMetadata = () => {
        if (audioRef.current) setDuration(audioRef.current.duration);
    };

    const handleSeek = (e) => {
        const bounds = e.currentTarget.getBoundingClientRect();
        const percent = (e.clientX - bounds.left) / bounds.width;
        const newTime = percent * duration;
        if (audioRef.current) {
            audioRef.current.currentTime = newTime;
            setProgress(newTime);
        }
    };

    const formatTime = (seconds) => {
        if (!seconds || isNaN(seconds)) return '0:00';
        const mins = Math.floor(seconds / 60);
        const secs = Math.floor(seconds % 60);
        return `${mins}:${secs.toString().padStart(2, '0')}`;
    };

    const particles = Array.from({ length: 25 }, (_, i) => ({
        id: i,
        left: `${5 + (Math.random() * 90)}%`,
        top: `${5 + (Math.random() * 90)}%`,
        animationName: `particleFloat${(i % 4) + 1}`,
        animationDelay: `${Math.random() * 10}s`,
        animationDuration: `${40 + Math.random() * 30}s`,
        hueOffset: (i * 14.4) % 360 // Better color distribution
    }));

    return (
        <div style={styles.container}>
            <div style={{...styles.gridPattern, opacity: 0.03 + (audioData.mid * 0.05)}} />
            
            {/* Centered audio-reactive glow (no mouse tracking) */}
            <div style={{
                ...styles.audioGlow,
                opacity: 0.3 + (audioData.overall * 0.7),
                transform: `scale(${1 + audioData.bass * 0.3})`
            }} />
            
            <div style={{
                ...styles.audioGradient,
                opacity: audioData.bass * 0.4,
                transform: `scale(${1 + audioData.bass * 0.3})`,
                background: `radial-gradient(circle, 
                    hsla(${190 + audioData.mid * 60}, 70%, 60%, 0.3), 
                    hsla(${210 + audioData.treble * 40}, 65%, 55%, 0.2), 
                    transparent 60%)`
            }} />
            
            <div style={styles.particleContainer}>
                {particles.map(p => {
                    const bassInfluence = audioData.bass * 60;
                    const midInfluence = audioData.mid * 40;
                    const hue = (180 + p.hueOffset + bassInfluence + midInfluence) % 360;
                    const saturation = 70 + (audioData.overall * 30);
                    const lightness = 50 + (audioData.mid * 20);
                    const baseSize = 10;
                    const size = baseSize + (audioData.treble * 8);
                    const glowIntensity = 0.6 + (audioData.overall * 0.4);
                    const glowSize = 20 + (audioData.overall * 40);
                    
                    return (
                        <div
                            key={p.id}
                            style={{
                                ...styles.particle,
                                left: p.left,
                                top: p.top,
                                animation: `${p.animationName} ${p.animationDuration} linear ${p.animationDelay} infinite`,
                                width: `${size}px`,
                                height: `${size}px`,
                                borderRadius: '50%',
                                background: `radial-gradient(circle at center, 
                                    hsl(${hue}, ${saturation + 10}%, ${lightness + 20}%), 
                                    hsl(${hue}, ${saturation}%, ${lightness}%))`,
                                opacity: 0.7 + (audioData.mid * 0.3),
                                boxShadow: `
                                    0 0 ${glowSize * 0.5}px ${glowSize * 0.2}px hsla(${hue}, ${saturation}%, ${lightness + 10}%, ${glowIntensity}),
                                    0 0 ${glowSize}px ${glowSize * 0.4}px hsla(${hue}, ${saturation}%, ${lightness}%, ${glowIntensity * 0.7}),
                                    0 0 ${glowSize * 1.5}px hsla(${hue}, ${saturation}%, ${lightness}%, ${glowIntensity * 0.4}),
                                    inset 0 0 ${size * 0.5}px hsla(${hue}, ${saturation + 20}%, ${lightness + 30}%, 0.8)
                                `
                            }}
                        />
                    );
                })}
            </div>

            {isPlaying && (
                <div style={styles.frequencyBars}>
                    {Array.from({ length: 32 }, (_, i) => {
                        const frequency = i / 32;
                        let intensity = 0;
                        
                        if (frequency < 0.2) intensity = audioData.bass;
                        else if (frequency < 0.6) intensity = audioData.mid;
                        else intensity = audioData.treble;
                        
                        const hue = 180 + (i * 8);
                        const saturation = 60 + (intensity * 40);
                        const lightness = 40 + (intensity * 30);
                        
                        return (
                            <div
                                key={i}
                                style={{
                                    ...styles.frequencyBar,
                                    height: `${10 + intensity * 200}px`,
                                    background: `linear-gradient(180deg, 
                                        hsla(${hue}, ${saturation}%, ${lightness + 20}%, ${0.8 * intensity}), 
                                        hsla(${hue}, ${saturation}%, ${lightness}%, ${0.3 * intensity}))`,
                                    boxShadow: `0 0 ${10 + intensity * 20}px hsla(${hue}, ${saturation}%, ${lightness}%, ${0.5 * intensity})`
                                }}
                            />
                        );
                    })}
                </div>
            )}

            <section style={styles.section}>
                <div style={styles.playerContainer}>
                    <h2 style={{
                        ...styles.pageTitle,
                        textShadow: isPlaying ? `0 0 ${20 + audioData.bass * 40}px rgba(79, 195, 247, ${0.5 + audioData.bass * 0.5})` : 'none',
                        transform: `scale(${1 + audioData.bass * 0.05})`
                    }}>MUSIC LIBRARY</h2>

                    <div style={styles.playerWrapper}>
                        <div style={{
                            ...styles.sidebar,
                            boxShadow: isPlaying ? `0 0 ${20 + audioData.mid * 30}px rgba(79,195,247,${0.1 + audioData.mid * 0.2})` : 'none'
                        }}>
                            <h3 style={styles.sidebarTitle}>📁 Collections</h3>
                            {loading ? (
                                <div style={styles.loadingText}>Loading library...</div>
                            ) : Object.keys(library).length === 0 ? (
                                <div style={styles.loadingText}>No music found</div>
                            ) : (
                                <div style={styles.folderList}>
                                    {Object.keys(library).map(folder => (
                                        <div
                                            key={folder}
                                            style={{
                                                ...styles.folderItem,
                                                background: selectedFolder === folder ? 'rgba(79, 195, 247, 0.2)' : 'transparent',
                                                borderLeft: selectedFolder === folder ? '3px solid #4FC3F7' : '3px solid transparent'
                                            }}
                                            onClick={() => setSelectedFolder(folder)}
                                        >
                                            <div style={styles.folderName}>🎵 {folder}</div>
                                            <div style={styles.trackCount}>{library[folder].length} tracks</div>
                                        </div>
                                    ))}
                                </div>
                            )}
                        </div>

                        <div style={{
                            ...styles.trackListContainer,
                            boxShadow: isPlaying ? `0 0 ${20 + audioData.treble * 30}px rgba(79,195,247,${0.1 + audioData.treble * 0.2})` : 'none'
                        }}>
                            {selectedFolder && library[selectedFolder] && (
                                <>
                                    <div style={styles.trackListHeader}>
                                        <h3 style={styles.trackListTitle}>{selectedFolder}</h3>
                                        <div style={styles.trackListCount}>{library[selectedFolder].length} tracks</div>
                                    </div>
                                    <div style={styles.trackList}>
                                        {library[selectedFolder].map((track, index) => (
                                            <div
                                                key={index}
                                                style={{
                                                    ...styles.trackItem,
                                                    background: currentTrack?.path === track.path ? 'rgba(79, 195, 247, 0.15)' : 'transparent'
                                                }}
                                                onClick={() => playTrack(track)}
                                            >
                                                <div style={styles.trackNumber}>
                                                    {currentTrack?.path === track.path && isPlaying ? (
                                                        <span style={styles.playingIcon}>▶</span>
                                                    ) : (
                                                        <span>{index + 1}</span>
                                                    )}
                                                </div>
                                                <div style={styles.trackInfo}>
                                                    <div style={styles.trackName}>{track.name}</div>
                                                </div>
                                                <div style={styles.trackDuration}>
                                                    {currentTrack?.path === track.path && isPlaying && (
                                                        <div style={styles.visualizer}>
                                                            <div style={styles.bar}></div>
                                                            <div style={styles.bar}></div>
                                                            <div style={styles.bar}></div>
                                                        </div>
                                                    )}
                                                </div>
                                            </div>
                                        ))}
                                    </div>
                                </>
                            )}
                        </div>
                    </div>

                    {currentTrack && (
                        <div style={{
                            ...styles.playerControls,
                            boxShadow: isPlaying ? `0 10px ${40 + audioData.bass * 60}px rgba(79,195,247,${0.2 + audioData.bass * 0.3})` : '0 10px 40px rgba(79,195,247,.2)'
                        }}>
                            <div style={styles.nowPlaying}>
                                <div style={{
                                    ...styles.albumArt,
                                    boxShadow: isPlaying ? `0 0 ${20 + audioData.overall * 40}px rgba(79,195,247,${0.5 + audioData.overall * 0.5})` : 'none',
                                    transform: `scale(${1 + audioData.bass * 0.15})`
                                }}>
                                    <div style={{...styles.albumIcon, animation: isPlaying ? 'spin 3s linear infinite' : 'none'}}>🎵</div>
                                </div>
                                <div style={styles.trackDetails}>
                                    <div style={styles.currentTrackName}>{currentTrack.name}</div>
                                    <div style={styles.currentFolder}>{selectedFolder}</div>
                                </div>
                            </div>

                            <div style={styles.controlsCenter}>
                                <button style={{
                                    ...styles.controlButton,
                                    transform: isPlaying ? `scale(${1 + audioData.bass * 0.2})` : 'scale(1)',
                                    boxShadow: isPlaying ? `0 0 ${20 + audioData.overall * 40}px rgba(79,195,247,${0.4 + audioData.overall * 0.6})` : '0 0 20px rgba(79,195,247,.4)'
                                }} onClick={togglePlayPause}>
                                    {isPlaying ? '⏸' : '▶'}
                                </button>
                                
                                <div style={styles.progressContainer}>
                                    <span style={styles.timeLabel}>{formatTime(progress)}</span>
                                    <div style={styles.progressBar} onClick={handleSeek}>
                                        <div style={{...styles.progressFill, width: `${(progress / duration) * 100}%`}} />
                                    </div>
                                    <span style={styles.timeLabel}>{formatTime(duration)}</span>
                                </div>
                            </div>

                            <div style={styles.volumeControl}>
                                <span style={styles.volumeIcon}>🔊</span>
                                <input
                                    type="range"
                                    min="0"
                                    max="1"
                                    step="0.01"
                                    value={volume}
                                    onChange={(e) => setVolume(parseFloat(e.target.value))}
                                    style={styles.volumeSlider}
                                />
                            </div>
                        </div>
                    )}

                    <audio
                        ref={audioRef}
                        onTimeUpdate={handleTimeUpdate}
                        onLoadedMetadata={handleLoadedMetadata}
                        onEnded={() => setIsPlaying(false)}
                    />
                </div>
            </section>
        </div>
    );
};

const styles = {
    container: { position: 'relative', minHeight: '100vh' },
    gridPattern: { position: 'fixed', inset: 0, backgroundImage: 'linear-gradient(#4FC3F7 1px, transparent 1px), linear-gradient(90deg, #4FC3F7 1px, transparent 1px)', backgroundSize: '50px 50px', opacity: 0.03, pointerEvents: 'none', transition: 'opacity 0.1s' },
    audioGlow: { position: 'fixed', top: '30%', left: '50%', transform: 'translate(-50%, -50%)', width: '800px', height: '800px', borderRadius: '50%', background: 'radial-gradient(circle, rgba(79,195,247,.15), transparent 70%)', pointerEvents: 'none', transition: 'opacity 0.1s, transform 0.1s', zIndex: 0 },
    audioGradient: { position: 'fixed', top: '50%', left: '50%', transform: 'translate(-50%, -50%)', width: '100%', height: '100%', background: 'radial-gradient(circle, rgba(79,195,247,0.3), rgba(30,136,229,0.2), transparent 60%)', pointerEvents: 'none', transition: 'opacity 0.1s, transform 0.1s, background 0.2s', zIndex: 0 },
    frequencyBars: { position: 'fixed', bottom: 0, left: 0, right: 0, height: '300px', display: 'flex', alignItems: 'flex-end', justifyContent: 'space-evenly', gap: '4px', padding: '0 20px', pointerEvents: 'none', zIndex: 0, opacity: 0.6 },
    frequencyBar: { width: '100%', maxWidth: '20px', borderRadius: '4px 4px 0 0', transition: 'height 0.05s, background 0.05s, box-shadow 0.05s' },
    particleContainer: { position: 'fixed', inset: 0, pointerEvents: 'none' },
    particle: { 
        position: 'absolute',
        borderRadius: '50%',
        transition: 'box-shadow 0.2s ease-out, opacity 0.2s ease-out',
        willChange: 'transform',
        filter: 'blur(0.5px)'
    },
    section: { padding: '10rem 2rem 6rem', position: 'relative', zIndex: 1 },
    playerContainer: { maxWidth: '1400px', margin: '0 auto' },
    pageTitle: { fontSize: '3rem', fontFamily: 'Orbitron', textAlign: 'center', marginBottom: '3rem', background: 'linear-gradient(135deg,#4FC3F7,#1E88E5)', WebkitBackgroundClip: 'text', WebkitTextFillColor: 'transparent', letterSpacing: '.15em', transition: 'transform 0.1s, text-shadow 0.1s' },
    playerWrapper: { display: 'grid', gridTemplateColumns: '280px 1fr', gap: '2rem', marginBottom: '2rem', minHeight: '500px' },
    sidebar: { background: 'rgba(10,14,39,.8)', border: '1px solid rgba(79,195,247,.2)', borderRadius: '8px', padding: '1.5rem', backdropFilter: 'blur(10px)', transition: 'box-shadow 0.1s' },
    sidebarTitle: { fontFamily: 'Orbitron', color: '#4FC3F7', fontSize: '1.2rem', marginBottom: '1.5rem', paddingBottom: '1rem', borderBottom: '1px solid rgba(79,195,247,.2)' },
    loadingText: { color: '#94a3b8', textAlign: 'center', padding: '2rem 0' },
    folderList: { display: 'flex', flexDirection: 'column', gap: '0.5rem' },
    folderItem: { padding: '1rem', cursor: 'pointer', transition: 'all 0.3s', borderRadius: '4px', borderLeft: '3px solid transparent' },
    folderName: { fontFamily: 'Orbitron', fontSize: '0.9rem', marginBottom: '0.3rem' },
    trackCount: { fontSize: '0.75rem', color: '#94a3b8' },
    trackListContainer: { background: 'rgba(10,14,39,.6)', border: '1px solid rgba(79,195,247,.2)', borderRadius: '8px', overflow: 'hidden', backdropFilter: 'blur(10px)', transition: 'box-shadow 0.1s' },
    trackListHeader: { padding: '1.5rem 2rem', borderBottom: '1px solid rgba(79,195,247,.2)', background: 'rgba(79,195,247,.05)', display: 'flex', justifyContent: 'space-between', alignItems: 'center' },
    trackListTitle: { fontFamily: 'Orbitron', color: '#4FC3F7', fontSize: '1.5rem' },
    trackListCount: { color: '#94a3b8', fontSize: '0.9rem' },
    trackList: { maxHeight: '500px', overflowY: 'auto', padding: '1rem' },
    trackItem: { display: 'grid', gridTemplateColumns: '40px 1fr 60px', alignItems: 'center', padding: '1rem', cursor: 'pointer', transition: 'all 0.3s', borderRadius: '4px', marginBottom: '0.5rem' },
    trackNumber: { color: '#94a3b8', fontFamily: 'Orbitron', fontSize: '0.9rem' },
    playingIcon: { color: '#4FC3F7', animation: 'pulse 1s infinite' },
    trackInfo: { paddingLeft: '1rem' },
    trackName: { color: '#e2e8f0', fontSize: '1rem' },
    trackDuration: { color: '#94a3b8', fontSize: '0.85rem', textAlign: 'right' },
    visualizer: { display: 'flex', gap: '3px', justifyContent: 'flex-end', alignItems: 'flex-end', height: '20px' },
    bar: { width: '3px', background: '#4FC3F7', borderRadius: '2px', animation: 'pulse 0.8s ease-in-out infinite', boxShadow: '0 0 8px rgba(79, 195, 247, 0.6)' },
    playerControls: { background: 'rgba(10,14,39,.9)', border: '1px solid rgba(79,195,247,.3)', borderRadius: '8px', padding: '1.5rem 2rem', display: 'grid', gridTemplateColumns: '1fr 2fr 1fr', gap: '2rem', alignItems: 'center', backdropFilter: 'blur(10px)', boxShadow: '0 10px 40px rgba(79,195,247,.2)', transition: 'box-shadow 0.1s' },
    nowPlaying: { display: 'flex', gap: '1rem', alignItems: 'center' },
    albumArt: { width: '60px', height: '60px', background: 'linear-gradient(135deg,#4FC3F7,#1E88E5)', borderRadius: '8px', display: 'flex', alignItems: 'center', justifyContent: 'center', transition: 'transform 0.1s, box-shadow 0.1s' },
    albumIcon: { fontSize: '2rem' },
    trackDetails: { overflow: 'hidden' },
    currentTrackName: { fontFamily: 'Orbitron', color: '#e2e8f0', fontSize: '1rem', whiteSpace: 'nowrap', overflow: 'hidden', textOverflow: 'ellipsis' },
    currentFolder: { color: '#94a3b8', fontSize: '0.85rem', marginTop: '0.25rem' },
    controlsCenter: { display: 'flex', flexDirection: 'column', gap: '1rem', alignItems: 'center' },
    controlButton: { width: '50px', height: '50px', borderRadius: '50%', background: 'linear-gradient(135deg,#4FC3F7,#1E88E5)', border: 'none', color: 'white', fontSize: '1.5rem', cursor: 'pointer', display: 'flex', alignItems: 'center', justifyContent: 'center', transition: 'transform 0.1s, box-shadow 0.1s', boxShadow: '0 0 20px rgba(79,195,247,.4)' },
    progressContainer: { display: 'flex', alignItems: 'center', gap: '1rem', width: '100%' },
    timeLabel: { color: '#94a3b8', fontSize: '0.85rem', fontFamily: 'Orbitron', minWidth: '40px' },
    progressBar: { flex: 1, height: '6px', background: 'rgba(79,195,247,.2)', borderRadius: '3px', cursor: 'pointer', position: 'relative', overflow: 'hidden' },
    progressFill: { height: '100%', background: 'linear-gradient(90deg,#4FC3F7,#1E88E5)', borderRadius: '3px', transition: 'width 0.1s' },
    volumeControl: { display: 'flex', alignItems: 'center', gap: '1rem', justifyContent: 'flex-end' },
    volumeIcon: { fontSize: '1.2rem' },
    volumeSlider: { width: '100px', cursor: 'pointer' }
};

ReactDOM.createRoot(document.getElementById('root')).render(<MusicPlayer />);
</script>
</body>
</html>