import React, { useState } from 'react';
import { Play, Github, Clock, Eye, CheckCircle2, Sparkles, Filter, Code, Terminal } from 'lucide-react';

export default function ClientPortal({ projects, onSelectProject, searchQuery, completedIds }) {
  const [selectedCategory, setSelectedCategory] = useState('All');

  const categories = ['All', 'Audio & Media', 'HealthTech', 'AI & Tools', 'FinTech & EdTech'];

  // Filter projects by search query and category
  const filteredProjects = projects.filter(project => {
    const matchesCategory = selectedCategory === 'All' || project.category === selectedCategory;
    const searchLower = searchQuery.toLowerCase();
    const matchesSearch = !searchQuery || 
      project.title.toLowerCase().includes(searchLower) ||
      project.description.toLowerCase().includes(searchLower) ||
      project.techStack.some(t => t.toLowerCase().includes(searchLower));
    return matchesCategory && matchesSearch;
  });

  return (
    <div style={{ maxWidth: '1300px', margin: '0 auto', padding: '32px 24px' }}>
      
      {/* Hero Section */}
      <div className="gk-card" style={{
        padding: '40px 32px',
        marginBottom: '36px',
        background: 'rgba(255, 255, 255, 0.03)',
        borderColor: 'rgba(255, 255, 255, 0.09)',
        boxShadow: 'inset 0 1px 0 rgba(255,255,255,0.06), 0 8px 32px rgba(0,0,0,0.2)'
      }}>
        <div style={{ maxWidth: '780px' }}>
          <div style={{ display: 'inline-flex', alignItems: 'center', gap: '8px', marginBottom: '12px' }} className="gk-badge gk-badge-violet">
            <Sparkles size={14} />
            <span>Developer Portfolio & Video Academy</span>
          </div>
          <h2 style={{ fontSize: '2.4rem', fontWeight: 800, marginBottom: '12px', lineHeight: 1.2 }}>
            Behind-The-Scenes Video Tutorials of <span className="gk-gradient-text">My 9 Key Projects</span>
          </h2>
          <p style={{ color: 'var(--gk-text-secondary)', fontSize: '1.05rem', lineHeight: 1.7, marginBottom: '24px' }}>
            Explore deep-dive video walkthroughs, system architecture diagrams, and GitHub source code for every software product I've built — from zero-egress audio streaming to decentralized healthcare triage.
          </p>

          <div style={{ display: 'flex', gap: '24px', flexWrap: 'wrap' }}>
            <div style={{ display: 'flex', alignItems: 'center', gap: '10px' }}>
              <div style={{ padding: '8px', background: 'rgba(6, 182, 212, 0.15)', borderRadius: '8px', color: 'var(--gk-accent-primary)' }}>
                <Code size={20} />
              </div>
              <div>
                <div style={{ fontSize: '1.2rem', fontWeight: 700 }}>9 Repos</div>
                <div style={{ fontSize: '0.75rem', color: 'var(--gk-text-muted)' }}>Desktop Projects</div>
              </div>
            </div>

            <div style={{ display: 'flex', alignItems: 'center', gap: '10px' }}>
              <div style={{ padding: '8px', background: 'rgba(139, 92, 246, 0.15)', borderRadius: '8px', color: 'var(--gk-accent-secondary)' }}>
                <Clock size={20} />
              </div>
              <div>
                <div style={{ fontSize: '1.2rem', fontWeight: 700 }}>2.5+ Hours</div>
                <div style={{ fontSize: '0.75rem', color: 'var(--gk-text-muted)' }}>Detailed Video Content</div>
              </div>
            </div>

            <div style={{ display: 'flex', alignItems: 'center', gap: '10px' }}>
              <div style={{ padding: '8px', background: 'rgba(16, 185, 129, 0.15)', borderRadius: '8px', color: '#10b981' }}>
                <Terminal size={20} />
              </div>
              <div>
                <div style={{ fontSize: '1.2rem', fontWeight: 700 }}>100% Open</div>
                <div style={{ fontSize: '0.75rem', color: 'var(--gk-text-muted)' }}>GitHub Repositories</div>
              </div>
            </div>
          </div>
        </div>
      </div>

      {/* Category Filter Pills */}
      <div style={{
        display: 'flex',
        alignItems: 'center',
        justifyContent: 'space-between',
        flexWrap: 'wrap',
        gap: '16px',
        marginBottom: '28px'
      }}>
        <div style={{ display: 'flex', alignItems: 'center', gap: '8px', overflowX: 'auto', paddingBottom: '4px' }}>
          <Filter size={16} color="var(--gk-text-muted)" style={{ marginRight: '4px' }} />
          {categories.map(cat => (
            <button
              key={cat}
              onClick={() => setSelectedCategory(cat)}
              className="gk-btn gk-btn-sm"
              style={{
                background: selectedCategory === cat ? 'rgba(6, 182, 212, 0.2)' : 'rgba(255, 255, 255, 0.04)',
                color: selectedCategory === cat ? 'var(--gk-accent-primary)' : 'var(--gk-text-secondary)',
                border: selectedCategory === cat ? '1px solid rgba(6, 182, 212, 0.4)' : '1px solid var(--gk-glass-border)',
                borderRadius: 'var(--gk-radius-full)',
                padding: '6px 16px',
                whiteSpace: 'nowrap'
              }}
            >
              {cat}
            </button>
          ))}
        </div>

        <div style={{ fontSize: '0.85rem', color: 'var(--gk-text-muted)' }}>
          Showing <strong>{filteredProjects.length}</strong> of {projects.length} Projects
        </div>
      </div>

      {/* Projects Grid */}
      <div style={{
        display: 'grid',
        gridTemplateColumns: 'repeat(auto-fill, minmax(360px, 1fr))',
        gap: '24px'
      }}>
        {filteredProjects.map((project) => {
          const isCompleted = completedIds.includes(project.id);

          return (
            <div
              key={project.id}
              className="gk-card gk-card-interactive"
              style={{
                display: 'flex',
                flexDirection: 'column',
                justifyContent: 'space-between',
                padding: '24px',
                background: isCompleted ? 'rgba(16, 185, 129, 0.04)' : 'rgba(255, 255, 255, 0.03)',
                border: isCompleted ? '1px solid rgba(16, 185, 129, 0.3)' : '1px solid rgba(255, 255, 255, 0.07)',
                boxShadow: 'inset 0 1px 0 rgba(255,255,255,0.05), 0 4px 24px rgba(0,0,0,0.15)'
              }}
            >
              <div>
                {/* Header Badge Row */}
                <div style={{ display: 'flex', alignItems: 'center', justifyContent: 'space-between', marginBottom: '14px' }}>
                  <span className="gk-badge gk-badge-cyan">{project.category}</span>
                  <div style={{ display: 'flex', alignItems: 'center', gap: '8px' }}>
                    {isCompleted && (
                      <span className="gk-badge gk-badge-emerald" style={{ display: 'flex', alignItems: 'center', gap: '4px' }}>
                        <CheckCircle2 size={12} /> Watched
                      </span>
                    )}
                    {project.featured && (
                      <span className="gk-badge gk-badge-amber">Featured</span>
                    )}
                  </div>
                </div>

                {/* Title & Subtitle */}
                <h3 style={{ fontSize: '1.35rem', marginBottom: '6px' }}>{project.title}</h3>
                <p style={{ fontSize: '0.85rem', color: 'var(--gk-accent-secondary)', fontWeight: 500, marginBottom: '12px' }}>
                  {project.subtitle}
                </p>

                {/* Description */}
                <p style={{ fontSize: '0.88rem', color: 'var(--gk-text-secondary)', lineHeight: 1.5, marginBottom: '18px' }}>
                  {project.description}
                </p>

                {/* Tech Stack Tags */}
                <div style={{ display: 'flex', flexWrap: 'wrap', gap: '6px', marginBottom: '20px' }}>
                  {project.techStack.map((tech) => (
                    <span
                      key={tech}
                      style={{
                        fontSize: '0.72rem',
                        fontFamily: 'var(--gk-font-mono)',
                        padding: '3px 8px',
                        borderRadius: '4px',
                        background: 'rgba(255, 255, 255, 0.05)',
                        border: '1px solid rgba(255, 255, 255, 0.08)',
                        color: 'var(--gk-text-muted)'
                      }}
                    >
                      {tech}
                    </span>
                  ))}
                </div>
              </div>

              {/* Card Footer Actions */}
              <div>
                {/* Video Info Row */}
                <div style={{
                  display: 'flex',
                  alignItems: 'center',
                  justifyContent: 'space-between',
                  paddingTop: '12px',
                  borderTop: '1px solid rgba(255, 255, 255, 0.06)',
                  marginBottom: '16px',
                  fontSize: '0.8rem',
                  color: 'var(--gk-text-muted)'
                }}>
                  <span style={{ display: 'flex', alignItems: 'center', gap: '4px' }}>
                    <Clock size={14} color="var(--gk-accent-primary)" /> {project.duration} tutorial
                  </span>
                  <span style={{ display: 'flex', alignItems: 'center', gap: '4px' }}>
                    <Eye size={14} /> {project.views.toLocaleString()} views
                  </span>
                </div>

                <div style={{ display: 'grid', gridTemplateColumns: '1fr auto', gap: '10px' }}>
                  <button
                    onClick={() => onSelectProject(project)}
                    className="gk-btn gk-btn-primary"
                    style={{ width: '100%' }}
                  >
                    <Play size={16} fill="currentColor" /> Watch Tutorial
                  </button>

                  <a
                    href={project.githubUrl}
                    target="_blank"
                    rel="noreferrer"
                    className="gk-btn gk-btn-secondary"
                    title="View GitHub Source Code"
                    style={{ padding: '10px 14px' }}
                  >
                    <Github size={18} />
                  </a>
                </div>
              </div>
            </div>
          );
        })}
      </div>
    </div>
  );
}
