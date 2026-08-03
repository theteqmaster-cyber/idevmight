import React, { useState, useEffect } from 'react';
import Header from './components/Header';
import ClientPortal from './components/ClientPortal';
import AdminPortal from './components/AdminPortal';
import AdminLogin from './components/AdminLogin';
import VideoModal from './components/VideoModal';
import { INITIAL_PROJECTS } from './data/projects';
import './styles/glopkit.css';

export default function App() {
  const [activePortal, setActivePortal] = useState('client'); // 'client' | 'admin'
  const [searchQuery, setSearchQuery] = useState('');
  const [adminUnlocked, setAdminUnlocked] = useState(false);

  // Projects state with LocalStorage persistence
  const [projects, setProjects] = useState(() => {
    const saved = localStorage.getItem('idevmight_projects');
    if (saved) {
      try {
        const parsed = JSON.parse(saved);
        // Filter out removed private projects in case old data is cached
        const privateIds = ['ctmedaid', 'prutus', 'uniroom'];
        return parsed.filter(p => !privateIds.includes(p.id));
      } catch (e) {}
    }
    return INITIAL_PROJECTS;
  });

  // Completed video IDs state with LocalStorage persistence
  const [completedIds, setCompletedIds] = useState(() => {
    const saved = localStorage.getItem('idevmight_completed');
    if (saved) {
      try { return JSON.parse(saved); } catch (e) {}
    }
    return ['okotunes', 'glopkit'];
  });

  // Selected project for modal player
  const [selectedProject, setSelectedProject] = useState(null);

  // Lock admin when switching away from admin tab
  const handleSetActivePortal = (portal) => {
    setActivePortal(portal);
    if (portal !== 'admin') {
      setAdminUnlocked(false);
    }
  };

  useEffect(() => {
    localStorage.setItem('idevmight_projects', JSON.stringify(projects));
  }, [projects]);

  useEffect(() => {
    localStorage.setItem('idevmight_completed', JSON.stringify(completedIds));
  }, [completedIds]);

  const handleToggleComplete = (projectId) => {
    setCompletedIds(prev =>
      prev.includes(projectId)
        ? prev.filter(id => id !== projectId)
        : [...prev, projectId]
    );
  };

  const handleAddProject = (newProject) => {
    setProjects(prev => [newProject, ...prev]);
  };

  const handleDeleteProject = (projectId) => {
    setProjects(prev => prev.filter(p => p.id !== projectId));
    setCompletedIds(prev => prev.filter(id => id !== projectId));
  };

  return (
    <div style={{ minHeight: '100vh', display: 'flex', flexDirection: 'column' }}>
      <Header
        activePortal={activePortal}
        setActivePortal={handleSetActivePortal}
        searchQuery={searchQuery}
        setSearchQuery={setSearchQuery}
        completedCount={completedIds.length}
        totalProjects={projects.length}
      />

      <main style={{ flex: 1 }}>
        {activePortal === 'client' ? (
          <ClientPortal
            projects={projects}
            onSelectProject={setSelectedProject}
            searchQuery={searchQuery}
            completedIds={completedIds}
          />
        ) : adminUnlocked ? (
          <AdminPortal
            projects={projects}
            onAddProject={handleAddProject}
            onDeleteProject={handleDeleteProject}
          />
        ) : (
          <AdminLogin onUnlock={() => setAdminUnlocked(true)} />
        )}
      </main>

      {/* Video Modal Player */}
      {selectedProject && (
        <VideoModal
          project={selectedProject}
          onClose={() => setSelectedProject(null)}
          isCompleted={completedIds.includes(selectedProject.id)}
          onToggleComplete={handleToggleComplete}
        />
      )}

      {/* Footer */}
      <footer style={{
        padding: '20px 32px',
        borderTop: '1px solid rgba(255, 255, 255, 0.06)',
        textAlign: 'center',
        fontSize: '0.85rem',
        color: 'var(--gk-text-muted)',
        background: 'rgba(5, 9, 20, 0.55)',
        backdropFilter: 'blur(16px)'
      }}>
        <div style={{ maxWidth: '1300px', margin: '0 auto', display: 'flex', alignItems: 'center', justifyContent: 'space-between', flexWrap: 'wrap', gap: '12px' }}>
          <div>
            <strong style={{ color: 'var(--gk-text-secondary)' }}>idevmight</strong> — Project Tutorials & Architectural Vault
          </div>
          <div style={{ textAlign: 'right' }}>
            <div style={{ color: 'var(--gk-text-secondary)', fontWeight: 600 }}>
              Prepared by <span className="gk-gradient-text">The Teqmaster</span>
            </div>
            <a
              href="https://www.mphathisi.com"
              target="_blank"
              rel="noreferrer"
              style={{
                color: 'var(--gk-accent-primary)',
                fontSize: '0.8rem',
                textDecoration: 'none',
                opacity: 0.8,
                transition: 'opacity var(--gk-transition-fast)'
              }}
              onMouseEnter={e => e.target.style.opacity = 1}
              onMouseLeave={e => e.target.style.opacity = 0.8}
            >
              mphathisi.com
            </a>
          </div>
        </div>
      </footer>
    </div>
  );
}
