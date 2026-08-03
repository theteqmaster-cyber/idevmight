import React, { useState } from 'react';
import { Plus, BarChart3, Eye, Clock, Video, Trash2, Edit3, CheckCircle, ExternalLink, Sparkles, TrendingUp, Layers } from 'lucide-react';

export default function AdminPortal({ projects, onAddProject, onDeleteProject }) {
  const [showAddForm, setShowAddForm] = useState(false);
  const [formData, setFormData] = useState({
    title: '',
    subtitle: '',
    category: 'AI & Tools',
    description: '',
    techStack: '',
    githubUrl: '',
    youtubeVideoId: '',
    duration: '12:00',
    chaptersText: '00:00 - Introduction\n03:00 - Architecture Overview\n07:00 - Code Deep Dive\n10:00 - Deployment'
  });

  // Calculate totals for analytics counters
  const totalViews = projects.reduce((acc, p) => acc + (p.views || 0), 0);
  const totalHours = (projects.length * 15 / 60).toFixed(1);

  const handleSubmit = (e) => {
    e.preventDefault();
    if (!formData.title || !formData.youtubeVideoId) return;

    // Parse chapters text lines
    const parsedChapters = formData.chaptersText
      .split('\n')
      .filter(line => line.trim())
      .map(line => {
        const parts = line.split('-');
        return {
          time: parts[0] ? parts[0].trim() : '00:00',
          title: parts[1] ? parts[1].trim() : 'Chapter'
        };
      });

    const newProject = {
      id: formData.title.toLowerCase().replace(/[^a-z0-9]/g, '-'),
      title: formData.title,
      subtitle: formData.subtitle || 'Developer Project Breakdown',
      category: formData.category,
      description: formData.description || 'Detailed video walkthrough and source breakdown.',
      techStack: formData.techStack ? formData.techStack.split(',').map(s => s.trim()) : ['React', 'Node.js'],
      githubUrl: formData.githubUrl || 'https://github.com/theteqmaster-cyber',
      youtubeVideoId: formData.youtubeVideoId.includes('v=') 
        ? formData.youtubeVideoId.split('v=')[1].split('&')[0] 
        : formData.youtubeVideoId,
      youtubeUrl: `https://www.youtube.com/watch?v=${formData.youtubeVideoId}`,
      duration: formData.duration || '10:00',
      views: 120,
      featured: false,
      chapters: parsedChapters.length > 0 ? parsedChapters : [{ time: '00:00', title: 'Full Walkthrough' }],
      takeaways: [
        'Complete system architecture walk-through.',
        'High-performance production deployment guidelines.'
      ]
    };

    onAddProject(newProject);
    setShowAddForm(false);
    setFormData({
      title: '',
      subtitle: '',
      category: 'AI & Tools',
      description: '',
      techStack: '',
      githubUrl: '',
      youtubeVideoId: '',
      duration: '12:00',
      chaptersText: '00:00 - Introduction\n03:00 - Architecture Overview'
    });
  };

  return (
    <div style={{ maxWidth: '1300px', margin: '0 auto', padding: '32px 24px' }}>
      
      {/* Top Banner & Title */}
      <div style={{ display: 'flex', alignItems: 'center', justifyContent: 'space-between', flexWrap: 'wrap', gap: '16px', marginBottom: '32px' }}>
        <div>
          <div style={{ display: 'inline-flex', alignItems: 'center', gap: '8px', marginBottom: '8px' }} className="gk-badge gk-badge-cyan">
            <Sparkles size={14} />
            <span>Admin Creator Portal</span>
          </div>
          <h2 style={{ fontSize: '2rem', fontWeight: 800 }}>
            Video Tutorials & <span className="gk-gradient-text">Analytics Dashboard</span>
          </h2>
          <p style={{ color: 'var(--gk-text-secondary)', fontSize: '0.95rem' }}>
            Post tutorial links, manage playlist breakdowns, and monitor learner analytics.
          </p>
        </div>

        <button
          onClick={() => setShowAddForm(!showAddForm)}
          className="gk-btn gk-btn-primary"
        >
          <Plus size={18} />
          <span>{showAddForm ? 'Close Form' : 'Post New Video Link'}</span>
        </button>
      </div>

      {/* Analytics Counter Grid */}
      <div style={{
        display: 'grid',
        gridTemplateColumns: 'repeat(auto-fit, minmax(240px, 1fr))',
        gap: '20px',
        marginBottom: '36px'
      }}>
        <div className="gk-card" style={{ padding: '20px' }}>
          <div style={{ display: 'flex', alignItems: 'center', justifyContent: 'space-between', marginBottom: '10px' }}>
            <span style={{ color: 'var(--gk-text-muted)', fontSize: '0.85rem' }}>Total Active Tutorials</span>
            <div style={{ padding: '6px', background: 'rgba(6, 182, 212, 0.15)', borderRadius: '6px', color: 'var(--gk-accent-primary)' }}>
              <Video size={18} />
            </div>
          </div>
          <div style={{ fontSize: '1.8rem', fontWeight: 800 }}>{projects.length}</div>
          <div style={{ fontSize: '0.75rem', color: '#10b981', display: 'flex', alignItems: 'center', gap: '4px', marginTop: '4px' }}>
            <TrendingUp size={12} /> 100% Published on Vercel
          </div>
        </div>

        <div className="gk-card" style={{ padding: '20px' }}>
          <div style={{ display: 'flex', alignItems: 'center', justifyContent: 'space-between', marginBottom: '10px' }}>
            <span style={{ color: 'var(--gk-text-muted)', fontSize: '0.85rem' }}>Total Video Views</span>
            <div style={{ padding: '6px', background: 'rgba(139, 92, 246, 0.15)', borderRadius: '6px', color: 'var(--gk-accent-secondary)' }}>
              <Eye size={18} />
            </div>
          </div>
          <div style={{ fontSize: '1.8rem', fontWeight: 800 }}>{totalViews.toLocaleString()}</div>
          <div style={{ fontSize: '0.75rem', color: '#10b981', display: 'flex', alignItems: 'center', gap: '4px', marginTop: '4px' }}>
            <TrendingUp size={12} /> +24% this week
          </div>
        </div>

        <div className="gk-card" style={{ padding: '20px' }}>
          <div style={{ display: 'flex', alignItems: 'center', justifyContent: 'space-between', marginBottom: '10px' }}>
            <span style={{ color: 'var(--gk-text-muted)', fontSize: '0.85rem' }}>Total Content Duration</span>
            <div style={{ padding: '6px', background: 'rgba(245, 158, 11, 0.15)', borderRadius: '6px', color: '#f59e0b' }}>
              <Clock size={18} />
            </div>
          </div>
          <div style={{ fontSize: '1.8rem', fontWeight: 800 }}>{totalHours} hrs</div>
          <div style={{ fontSize: '0.75rem', color: 'var(--gk-text-muted)', marginTop: '4px' }}>
            Across 9 projects
          </div>
        </div>

        <div className="gk-card" style={{ padding: '20px' }}>
          <div style={{ display: 'flex', alignItems: 'center', justifyContent: 'space-between', marginBottom: '10px' }}>
            <span style={{ color: 'var(--gk-text-muted)', fontSize: '0.85rem' }}>Completion Rate</span>
            <div style={{ padding: '6px', background: 'rgba(16, 185, 129, 0.15)', borderRadius: '6px', color: '#10b981' }}>
              <CheckCircle size={18} />
            </div>
          </div>
          <div style={{ fontSize: '1.8rem', fontWeight: 800 }}>88.4%</div>
          <div style={{ fontSize: '0.75rem', color: '#10b981', marginTop: '4px' }}>
            High audience retention
          </div>
        </div>
      </div>

      {/* SVG Analytics Charts Section */}
      <div style={{
        display: 'grid',
        gridTemplateColumns: 'repeat(auto-fit, minmax(400px, 1fr))',
        gap: '24px',
        marginBottom: '36px'
      }}>
        {/* Weekly Views Bar Chart */}
        <div className="gk-card" style={{ padding: '24px' }}>
          <div style={{ display: 'flex', alignItems: 'center', justifyContent: 'space-between', marginBottom: '20px' }}>
            <div>
              <h3 style={{ fontSize: '1.1rem' }}>Weekly Tutorial View Trends</h3>
              <p style={{ fontSize: '0.78rem', color: 'var(--gk-text-muted)' }}>Daily watch activity across all video embeds</p>
            </div>
            <BarChart3 size={20} color="var(--gk-accent-primary)" />
          </div>

          <svg viewBox="0 0 400 150" style={{ width: '100%', height: 'auto', overflow: 'visible' }}>
            <line x1="0" y1="120" x2="400" y2="120" stroke="rgba(255,255,255,0.1)" strokeWidth="1" />
            <line x1="0" y1="70" x2="400" y2="70" stroke="rgba(255,255,255,0.05)" strokeDasharray="4 4" />
            
            {/* Days Bars */}
            {[
              { day: 'Mon', height: 60, count: '340' },
              { day: 'Tue', height: 85, count: '510' },
              { day: 'Wed', height: 110, count: '780' },
              { day: 'Thu', height: 75, count: '450' },
              { day: 'Fri', height: 95, count: '620' },
              { day: 'Sat', height: 105, count: '710' },
              { day: 'Sun', height: 80, count: '490' }
            ].map((bar, i) => (
              <g key={bar.day} transform={`translate(${i * 56 + 15}, 0)`}>
                <rect
                  x="0"
                  y={120 - bar.height}
                  width="28"
                  height={bar.height}
                  rx="4"
                  fill="url(#barGradient)"
                  style={{ filter: 'drop-shadow(0 0 6px rgba(6, 182, 212, 0.4))' }}
                />
                <text x="14" y="140" fill="var(--gk-text-muted)" fontSize="11" textAnchor="middle">{bar.day}</text>
              </g>
            ))}

            <defs>
              <linearGradient id="barGradient" x1="0" y1="0" x2="0" y2="1">
                <stop offset="0%" stopColor="var(--gk-accent-primary)" />
                <stop offset="100%" stopColor="var(--gk-accent-secondary)" />
              </linearGradient>
            </defs>
          </svg>
        </div>

        {/* Category Breakdown Donut / Stats */}
        <div className="gk-card" style={{ padding: '24px' }}>
          <div style={{ display: 'flex', alignItems: 'center', justifyContent: 'space-between', marginBottom: '20px' }}>
            <div>
              <h3 style={{ fontSize: '1.1rem' }}>Category Distribution</h3>
              <p style={{ fontSize: '0.78rem', color: 'var(--gk-text-muted)' }}>Project tutorials grouped by domain</p>
            </div>
            <Layers size={20} color="var(--gk-accent-secondary)" />
          </div>

          <div style={{ display: 'flex', alignItems: 'center', gap: '24px' }}>
            <svg viewBox="0 0 100 100" style={{ width: '120px', height: '120px' }}>
              <circle cx="50" cy="50" r="38" fill="none" stroke="rgba(6, 182, 212, 0.8)" strokeWidth="14" strokeDasharray="60 180" />
              <circle cx="50" cy="50" r="38" fill="none" stroke="rgba(139, 92, 246, 0.8)" strokeWidth="14" strokeDasharray="50 190" strokeDashoffset="-60" />
              <circle cx="50" cy="50" r="38" fill="none" stroke="rgba(245, 158, 11, 0.8)" strokeWidth="14" strokeDasharray="45 195" strokeDashoffset="-110" />
              <circle cx="50" cy="50" r="38" fill="none" stroke="rgba(16, 185, 129, 0.8)" strokeWidth="14" strokeDasharray="40 200" strokeDashoffset="-155" />
            </svg>

            <div style={{ display: 'flex', flexDirection: 'column', gap: '8px', fontSize: '0.82rem' }}>
              <div style={{ display: 'flex', alignItems: 'center', gap: '8px' }}>
                <span style={{ width: '10px', height: '10px', borderRadius: '50%', background: 'var(--gk-accent-primary)' }} />
                <span>Audio & Media (2)</span>
              </div>
              <div style={{ display: 'flex', alignItems: 'center', gap: '8px' }}>
                <span style={{ width: '10px', height: '10px', borderRadius: '50%', background: 'var(--gk-accent-secondary)' }} />
                <span>AI & Tools (4)</span>
              </div>
              <div style={{ display: 'flex', alignItems: 'center', gap: '8px' }}>
                <span style={{ width: '10px', height: '10px', borderRadius: '50%', background: '#f59e0b' }} />
                <span>FinTech & EdTech (2)</span>
              </div>
              <div style={{ display: 'flex', alignItems: 'center', gap: '8px' }}>
                <span style={{ width: '10px', height: '10px', borderRadius: '50%', background: '#10b981' }} />
                <span>HealthTech (1)</span>
              </div>
            </div>
          </div>
        </div>
      </div>

      {/* Add New Video Form Modal / Collapsible */}
      {showAddForm && (
        <form onSubmit={handleSubmit} className="gk-card" style={{ padding: '28px', marginBottom: '36px', borderColor: 'var(--gk-accent-primary)' }}>
          <h3 style={{ fontSize: '1.25rem', marginBottom: '16px' }}>Post New Project Video Link</h3>

          <div style={{ display: 'grid', gridTemplateColumns: 'repeat(auto-fit, minmax(260px, 1fr))', gap: '16px', marginBottom: '16px' }}>
            <div>
              <label style={{ fontSize: '0.8rem', color: 'var(--gk-text-muted)', display: 'block', marginBottom: '4px' }}>Project Name *</label>
              <input
                type="text"
                required
                placeholder="e.g. MyAwesomeApp"
                value={formData.title}
                onChange={e => setFormData({ ...formData, title: e.target.value })}
                className="gk-input"
              />
            </div>

            <div>
              <label style={{ fontSize: '0.8rem', color: 'var(--gk-text-muted)', display: 'block', marginBottom: '4px' }}>Subtitle / Tagline</label>
              <input
                type="text"
                placeholder="e.g. High Performance Audio Streamer"
                value={formData.subtitle}
                onChange={e => setFormData({ ...formData, subtitle: e.target.value })}
                className="gk-input"
              />
            </div>

            <div>
              <label style={{ fontSize: '0.8rem', color: 'var(--gk-text-muted)', display: 'block', marginBottom: '4px' }}>Category</label>
              <select
                value={formData.category}
                onChange={e => setFormData({ ...formData, category: e.target.value })}
                className="gk-input"
                style={{ background: 'rgba(15, 23, 42, 0.95)' }}
              >
                <option value="Audio & Media">Audio & Media</option>
                <option value="HealthTech">HealthTech</option>
                <option value="AI & Tools">AI & Tools</option>
                <option value="FinTech & EdTech">FinTech & EdTech</option>
              </select>
            </div>

            <div>
              <label style={{ fontSize: '0.8rem', color: 'var(--gk-text-muted)', display: 'block', marginBottom: '4px' }}>YouTube Video ID or Link *</label>
              <input
                type="text"
                required
                placeholder="e.g. dQw4w9WgXcQ or https://youtube.com/watch?v=..."
                value={formData.youtubeVideoId}
                onChange={e => setFormData({ ...formData, youtubeVideoId: e.target.value })}
                className="gk-input"
              />
            </div>

            <div>
              <label style={{ fontSize: '0.8rem', color: 'var(--gk-text-muted)', display: 'block', marginBottom: '4px' }}>GitHub Repo URL</label>
              <input
                type="url"
                placeholder="https://github.com/theteqmaster-cyber/myrepo"
                value={formData.githubUrl}
                onChange={e => setFormData({ ...formData, githubUrl: e.target.value })}
                className="gk-input"
              />
            </div>

            <div>
              <label style={{ fontSize: '0.8rem', color: 'var(--gk-text-muted)', display: 'block', marginBottom: '4px' }}>Tech Stack (comma separated)</label>
              <input
                type="text"
                placeholder="PHP, SQLite, Docker, Render"
                value={formData.techStack}
                onChange={e => setFormData({ ...formData, techStack: e.target.value })}
                className="gk-input"
              />
            </div>
          </div>

          <div style={{ marginBottom: '20px' }}>
            <label style={{ fontSize: '0.8rem', color: 'var(--gk-text-muted)', display: 'block', marginBottom: '4px' }}>Chapters List (format: 00:00 - Title)</label>
            <textarea
              rows={3}
              value={formData.chaptersText}
              onChange={e => setFormData({ ...formData, chaptersText: e.target.value })}
              className="gk-input"
              style={{ fontFamily: 'var(--gk-font-mono)', fontSize: '0.85rem' }}
            />
          </div>

          <div style={{ display: 'flex', gap: '12px', justifyContent: 'flex-end' }}>
            <button type="button" onClick={() => setShowAddForm(false)} className="gk-btn gk-btn-secondary">
              Cancel
            </button>
            <button type="submit" className="gk-btn gk-btn-primary">
              Save & Publish Tutorial
            </button>
          </div>
        </form>
      )}

      {/* Projects Table Manager */}
      <div className="gk-card" style={{ padding: '24px' }}>
        <h3 style={{ fontSize: '1.2rem', marginBottom: '16px' }}>Manage Published Projects & Video Links</h3>

        <div style={{ overflowX: 'auto' }}>
          <table style={{ width: '100%', borderCollapse: 'collapse', textAlign: 'left', fontSize: '0.88rem' }}>
            <thead>
              <tr style={{ borderBottom: '1px solid var(--gk-glass-border)', color: 'var(--gk-text-muted)', fontSize: '0.8rem' }}>
                <th style={{ padding: '12px 16px' }}>Project</th>
                <th style={{ padding: '12px 16px' }}>Category</th>
                <th style={{ padding: '12px 16px' }}>Video ID</th>
                <th style={{ padding: '12px 16px' }}>Views</th>
                <th style={{ padding: '12px 16px' }}>Duration</th>
                <th style={{ padding: '12px 16px', textAlign: 'right' }}>Actions</th>
              </tr>
            </thead>
            <tbody>
              {projects.map(p => (
                <tr key={p.id} style={{ borderBottom: '1px solid rgba(255, 255, 255, 0.05)' }}>
                  <td style={{ padding: '14px 16px', fontWeight: 600 }}>
                    <div>{p.title}</div>
                    <div style={{ fontSize: '0.75rem', color: 'var(--gk-text-muted)', fontWeight: 400 }}>{p.subtitle}</div>
                  </td>
                  <td style={{ padding: '14px 16px' }}>
                    <span className="gk-badge gk-badge-cyan">{p.category}</span>
                  </td>
                  <td style={{ padding: '14px 16px', fontFamily: 'var(--gk-font-mono)', fontSize: '0.8rem', color: 'var(--gk-text-secondary)' }}>
                    {p.youtubeVideoId}
                  </td>
                  <td style={{ padding: '14px 16px', color: 'var(--gk-accent-primary)', fontWeight: 600 }}>
                    {p.views.toLocaleString()}
                  </td>
                  <td style={{ padding: '14px 16px', color: 'var(--gk-text-muted)' }}>
                    {p.duration}
                  </td>
                  <td style={{ padding: '14px 16px', textAlign: 'right' }}>
                    <div style={{ display: 'inline-flex', gap: '8px' }}>
                      <a
                        href={p.githubUrl}
                        target="_blank"
                        rel="noreferrer"
                        className="gk-btn gk-btn-secondary gk-btn-sm"
                        style={{ padding: '6px 8px' }}
                      >
                        <ExternalLink size={14} />
                      </a>
                      <button
                        onClick={() => onDeleteProject(p.id)}
                        className="gk-btn gk-btn-secondary gk-btn-sm"
                        style={{ padding: '6px 8px', color: '#ef4444', borderColor: 'rgba(239, 68, 68, 0.3)' }}
                        title="Delete Tutorial"
                      >
                        <Trash2 size={14} />
                      </button>
                    </div>
                  </td>
                </tr>
              ))}
            </tbody>
          </table>
        </div>
      </div>

    </div>
  );
}
