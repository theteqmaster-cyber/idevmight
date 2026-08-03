import React, { useState, useEffect } from 'react';
import { X, Play, CheckCircle2, Github, Clock, BookOpen, Sparkles, Share2, Layers } from 'lucide-react';

export default function VideoModal({ project, onClose, isCompleted, onToggleComplete }) {
  const [activeChapterIndex, setActiveChapterIndex] = useState(0);
  const [activeTab, setActiveTab] = useState('chapters'); // 'chapters', 'takeaways', 'stack'
  const [userNote, setUserNote] = useState('');
  const [isCopied, setIsCopied] = useState(false);

  useEffect(() => {
    const handleKeyDown = (e) => {
      if (e.key === 'Escape') onClose();
    };
    window.addEventListener('keydown', handleKeyDown);
    return () => window.removeEventListener('keydown', handleKeyDown);
  }, [onClose]);

  if (!project) return null;

  const handleShare = () => {
    navigator.clipboard?.writeText(window.location.href);
    setIsCopied(true);
    setTimeout(() => setIsCopied(false), 2000);
  };

  return (
    <div className="gk-modal-backdrop" onClick={onClose}>
      <div
        className="gk-card"
        onClick={(e) => e.stopPropagation()}
        style={{
          width: '100%',
          maxWidth: '1100px',
          maxHeight: '90vh',
          display: 'grid',
          gridTemplateColumns: '1fr 380px',
          overflow: 'hidden',
          borderRadius: 'var(--gk-radius-lg)',
          border: '1px solid var(--gk-glass-border-hover)',
          boxShadow: 'var(--gk-shadow-lg), var(--gk-shadow-glow-primary)'
        }}
      >
        {/* Left Video Player & Main Details Column */}
        <div style={{
          display: 'flex',
          flexDirection: 'column',
          overflowY: 'auto',
          background: 'rgba(10, 15, 30, 0.95)'
        }}>
          {/* Video Container Aspect Ratio 16:9 */}
          <div style={{
            position: 'relative',
            paddingTop: '56.25%',
            background: '#000',
            width: '100%'
          }}>
            <iframe
              src={`https://www.youtube.com/embed/${project.youtubeVideoId}?autoplay=1`}
              title={project.title}
              style={{
                position: 'absolute',
                top: 0,
                left: 0,
                width: '100%',
                height: '100%',
                border: 'none'
              }}
              allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
              allowFullScreen
            />
          </div>

          {/* Video Metadata & Controls */}
          <div style={{ padding: '24px' }}>
            <div style={{ display: 'flex', alignItems: 'center', justifyContent: 'space-between', gap: '16px', flexWrap: 'wrap', marginBottom: '12px' }}>
              <div style={{ display: 'flex', alignItems: 'center', gap: '8px' }}>
                <span className="gk-badge gk-badge-cyan">{project.category}</span>
                <span style={{ fontSize: '0.8rem', color: 'var(--gk-text-muted)', display: 'flex', alignItems: 'center', gap: '4px' }}>
                  <Clock size={14} /> {project.duration} Total Runtime
                </span>
              </div>

              {/* Top Action Toolbar */}
              <div style={{ display: 'flex', alignItems: 'center', gap: '10px' }}>
                <button
                  onClick={() => onToggleComplete(project.id)}
                  className="gk-btn gk-btn-sm"
                  style={{
                    background: isCompleted ? 'rgba(16, 185, 129, 0.2)' : 'rgba(255, 255, 255, 0.08)',
                    color: isCompleted ? '#10b981' : 'var(--gk-text-primary)',
                    border: isCompleted ? '1px solid rgba(16, 185, 129, 0.4)' : '1px solid var(--gk-glass-border)'
                  }}
                >
                  <CheckCircle2 size={16} />
                  <span>{isCompleted ? 'Completed' : 'Mark as Watched'}</span>
                </button>

                <button
                  onClick={handleShare}
                  className="gk-btn gk-btn-secondary gk-btn-sm"
                  title="Share Tutorial Link"
                >
                  <Share2 size={15} />
                  <span>{isCopied ? 'Link Copied!' : 'Share'}</span>
                </button>
              </div>
            </div>

            <h2 style={{ fontSize: '1.75rem', fontWeight: 800, marginBottom: '6px' }}>
              {project.title} — <span className="gk-gradient-text">{project.subtitle}</span>
            </h2>

            <p style={{ color: 'var(--gk-text-secondary)', fontSize: '0.95rem', lineHeight: 1.6, marginBottom: '20px' }}>
              {project.description}
            </p>

            {/* Quick Actions & Repository Link */}
            <div style={{
              display: 'flex',
              alignItems: 'center',
              justifyContent: 'space-between',
              padding: '14px 18px',
              background: 'rgba(255, 255, 255, 0.03)',
              borderRadius: 'var(--gk-radius-sm)',
              border: '1px solid var(--gk-glass-border)'
            }}>
              <div style={{ display: 'flex', alignItems: 'center', gap: '10px' }}>
                <Github size={20} color="var(--gk-accent-primary)" />
                <div>
                  <div style={{ fontSize: '0.85rem', fontWeight: 600 }}>GitHub Source Repository</div>
                  <div style={{ fontSize: '0.75rem', color: 'var(--gk-text-muted)' }}>Explore full source code and documentation</div>
                </div>
              </div>
              <a
                href={project.githubUrl}
                target="_blank"
                rel="noreferrer"
                className="gk-btn gk-btn-secondary gk-btn-sm"
              >
                View Repository
              </a>
            </div>
          </div>
        </div>

        {/* Right Playlist & Chapters Sidebar */}
        <div style={{
          display: 'flex',
          flexDirection: 'column',
          background: 'rgba(15, 23, 42, 0.98)',
          borderLeft: '1px solid var(--gk-glass-border)'
        }}>
          {/* Header Close */}
          <div style={{
            padding: '16px 20px',
            borderBottom: '1px solid var(--gk-glass-border)',
            display: 'flex',
            alignItems: 'center',
            justifyContent: 'space-between'
          }}>
            <div style={{ fontWeight: 700, fontSize: '0.95rem', display: 'flex', alignItems: 'center', gap: '8px' }}>
              <Layers size={16} color="var(--gk-accent-primary)" />
              <span>Tutorial Playlist</span>
            </div>
            <button
              onClick={onClose}
              style={{
                background: 'transparent',
                border: 'none',
                color: 'var(--gk-text-muted)',
                cursor: 'pointer',
                padding: '4px',
                borderRadius: '4px'
              }}
            >
              <X size={20} />
            </button>
          </div>

          {/* Sidebar Inspector Tabs */}
          <div style={{
            display: 'flex',
            borderBottom: '1px solid var(--gk-glass-border)',
            background: 'rgba(5, 9, 20, 0.5)'
          }}>
            {[
              { id: 'chapters', label: 'Chapters' },
              { id: 'takeaways', label: 'Key Notes' },
              { id: 'stack', label: 'Tech Stack' }
            ].map(tab => (
              <button
                key={tab.id}
                onClick={() => setActiveTab(tab.id)}
                style={{
                  flex: 1,
                  padding: '10px 8px',
                  background: 'transparent',
                  border: 'none',
                  borderBottom: activeTab === tab.id ? '2px solid var(--gk-accent-primary)' : '2px solid transparent',
                  color: activeTab === tab.id ? 'var(--gk-accent-primary)' : 'var(--gk-text-muted)',
                  fontSize: '0.8rem',
                  fontWeight: 600,
                  cursor: 'pointer'
                }}
              >
                {tab.label}
              </button>
            ))}
          </div>

          {/* Tab Content Body */}
          <div style={{ flex: 1, overflowY: 'auto', padding: '16px' }}>
            {activeTab === 'chapters' && (
              <div style={{ display: 'flex', flexDirection: 'column', gap: '8px' }}>
                <div style={{ fontSize: '0.75rem', color: 'var(--gk-text-muted)', marginBottom: '4px' }}>
                  Click a chapter to navigate timestamps:
                </div>
                {project.chapters.map((chap, idx) => (
                  <button
                    key={idx}
                    onClick={() => setActiveChapterIndex(idx)}
                    style={{
                      display: 'flex',
                      alignItems: 'center',
                      gap: '12px',
                      padding: '10px 12px',
                      borderRadius: 'var(--gk-radius-sm)',
                      background: activeChapterIndex === idx ? 'rgba(6, 182, 212, 0.15)' : 'rgba(255, 255, 255, 0.03)',
                      border: activeChapterIndex === idx ? '1px solid rgba(6, 182, 212, 0.3)' : '1px solid transparent',
                      color: activeChapterIndex === idx ? 'var(--gk-accent-primary)' : 'var(--gk-text-secondary)',
                      cursor: 'pointer',
                      textAlign: 'left',
                      transition: 'all var(--gk-transition-fast)'
                    }}
                  >
                    <span style={{
                      fontFamily: 'var(--gk-font-mono)',
                      fontSize: '0.75rem',
                      padding: '2px 6px',
                      borderRadius: '4px',
                      background: 'rgba(0, 0, 0, 0.4)',
                      color: 'var(--gk-text-muted)'
                    }}>
                      {chap.time}
                    </span>
                    <span style={{ fontSize: '0.85rem', fontWeight: activeChapterIndex === idx ? 600 : 400 }}>
                      {chap.title}
                    </span>
                  </button>
                ))}
              </div>
            )}

            {activeTab === 'takeaways' && (
              <div>
                <h4 style={{ fontSize: '0.85rem', color: 'var(--gk-accent-secondary)', marginBottom: '10px' }}>
                  Architectural Takeaways
                </h4>
                <ul style={{ paddingLeft: '16px', display: 'flex', flexDirection: 'column', gap: '8px' }}>
                  {project.takeaways.map((note, idx) => (
                    <li key={idx} style={{ fontSize: '0.82rem', color: 'var(--gk-text-secondary)', lineHeight: 1.5 }}>
                      {note}
                    </li>
                  ))}
                </ul>

                <div style={{ marginTop: '20px' }}>
                  <label style={{ fontSize: '0.75rem', color: 'var(--gk-text-muted)', display: 'block', marginBottom: '6px' }}>
                    Personal Learning Notes:
                  </label>
                  <textarea
                    rows={4}
                    placeholder="Write your study notes or questions for this project tutorial..."
                    value={userNote}
                    onChange={(e) => setUserNote(e.target.value)}
                    className="gk-input"
                    style={{ fontSize: '0.8rem', resize: 'vertical' }}
                  />
                </div>
              </div>
            )}

            {activeTab === 'stack' && (
              <div>
                <h4 style={{ fontSize: '0.85rem', color: 'var(--gk-accent-primary)', marginBottom: '10px' }}>
                  Technologies & Frameworks
                </h4>
                <div style={{ display: 'flex', flexWrap: 'wrap', gap: '8px' }}>
                  {project.techStack.map(t => (
                    <span
                      key={t}
                      style={{
                        padding: '6px 12px',
                        borderRadius: 'var(--gk-radius-sm)',
                        background: 'rgba(6, 182, 212, 0.1)',
                        border: '1px solid rgba(6, 182, 212, 0.25)',
                        color: 'var(--gk-accent-primary)',
                        fontFamily: 'var(--gk-font-mono)',
                        fontSize: '0.8rem'
                      }}
                    >
                      {t}
                    </span>
                  ))}
                </div>
              </div>
            )}
          </div>
        </div>
      </div>
    </div>
  );
}
