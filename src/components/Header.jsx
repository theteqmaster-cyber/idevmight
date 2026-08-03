import React from 'react';
import { PlaySquare, LayoutDashboard, Search, Sparkles, CheckCircle2, Code2 } from 'lucide-react';

export default function Header({ activePortal, setActivePortal, searchQuery, setSearchQuery, completedCount, totalProjects }) {
  return (
    <header style={{
      position: 'sticky',
      top: 0,
      zIndex: 50,
      background: 'rgba(5, 9, 20, 0.85)',
      backdropFilter: 'blur(16px)',
      WebkitBackdropFilter: 'blur(16px)',
      borderBottom: '1px solid var(--gk-glass-border)',
      padding: '16px 24px'
    }}>
      <div style={{
        maxWidth: '1300px',
        margin: '0 auto',
        display: 'flex',
        alignItems: 'center',
        justifyContent: 'space-between',
        flexWrap: 'wrap',
        gap: '16px'
      }}>
        {/* Brand Logo */}
        <div style={{ display: 'flex', alignItems: 'center', gap: '12px' }}>
          <div style={{
            width: '42px',
            height: '42px',
            borderRadius: 'var(--gk-radius-md)',
            background: 'linear-gradient(135deg, var(--gk-accent-primary) 0%, var(--gk-accent-secondary) 100%)',
            display: 'flex',
            alignItems: 'center',
            justifyContent: 'center',
            boxShadow: 'var(--gk-shadow-glow-primary)'
          }}>
            <Code2 size={24} color="#ffffff" />
          </div>
          <div>
            <div style={{ display: 'flex', alignItems: 'center', gap: '8px' }}>
              <h1 style={{ fontSize: '1.4rem', fontWeight: 800, margin: 0 }}>
                idev<span className="gk-gradient-text">might</span>
              </h1>
              <span className="gk-badge gk-badge-cyan">v1.0</span>
            </div>
            <p style={{ fontSize: '0.75rem', color: 'var(--gk-text-muted)', margin: 0 }}>
              Project Breakdowns & Tutorial Hub
            </p>
          </div>
        </div>

        {/* Search Bar (Client View) */}
        {activePortal === 'client' && (
          <div style={{ position: 'relative', flex: '1', maxWidth: '380px', minWidth: '240px' }}>
            <Search size={18} color="var(--gk-text-muted)" style={{ position: 'absolute', left: '12px', top: '50%', transform: 'translateY(-50%)' }} />
            <input
              type="text"
              placeholder="Search projects, stacks (e.g. PHP, AI, R2)..."
              value={searchQuery}
              onChange={(e) => setSearchQuery(e.target.value)}
              className="gk-input"
              style={{ paddingLeft: '38px', borderRadius: 'var(--gk-radius-full)', fontSize: '0.85rem' }}
            />
          </div>
        )}

        {/* Portal Switcher & Progress */}
        <div style={{ display: 'flex', alignItems: 'center', gap: '16px' }}>
          {/* Progress Tracker Pill */}
          <div style={{
            display: 'flex',
            alignItems: 'center',
            gap: '8px',
            padding: '6px 14px',
            background: 'rgba(16, 185, 129, 0.1)',
            border: '1px solid rgba(16, 185, 129, 0.25)',
            borderRadius: 'var(--gk-radius-full)',
            fontSize: '0.8rem',
            color: '#10b981'
          }}>
            <CheckCircle2 size={16} />
            <span><strong>{completedCount}</strong> / {totalProjects} Watched</span>
          </div>

          {/* Nav Tabs */}
          <div style={{
            display: 'flex',
            background: 'rgba(15, 23, 42, 0.8)',
            padding: '4px',
            borderRadius: 'var(--gk-radius-md)',
            border: '1px solid var(--gk-glass-border)'
          }}>
            <button
              onClick={() => setActivePortal('client')}
              className="gk-btn gk-btn-sm"
              style={{
                background: activePortal === 'client' ? 'linear-gradient(135deg, var(--gk-accent-primary), var(--gk-accent-secondary))' : 'transparent',
                color: activePortal === 'client' ? '#ffffff' : 'var(--gk-text-muted)',
                boxShadow: activePortal === 'client' ? 'var(--gk-shadow-glow-primary)' : 'none',
                borderRadius: 'var(--gk-radius-sm)'
              }}
            >
              <PlaySquare size={16} />
              <span>Learner Hub</span>
            </button>

            <button
              onClick={() => setActivePortal('admin')}
              className="gk-btn gk-btn-sm"
              style={{
                background: activePortal === 'admin' ? 'linear-gradient(135deg, var(--gk-accent-primary), var(--gk-accent-secondary))' : 'transparent',
                color: activePortal === 'admin' ? '#ffffff' : 'var(--gk-text-muted)',
                boxShadow: activePortal === 'admin' ? 'var(--gk-shadow-glow-primary)' : 'none',
                borderRadius: 'var(--gk-radius-sm)'
              }}
            >
              <LayoutDashboard size={16} />
              <span>Creator Admin</span>
            </button>
          </div>
        </div>
      </div>
    </header>
  );
}
