import React, { useState, useRef } from 'react';
import { Lock, Eye, EyeOff, ShieldAlert, ArrowRight } from 'lucide-react';

const ADMIN_PASSWORD = import.meta.env.VITE_ADMIN_PASSWORD || 'wish2026';

export default function AdminLogin({ onUnlock }) {
  const [password, setPassword] = useState('');
  const [showPassword, setShowPassword] = useState(false);
  const [error, setError] = useState('');
  const [isShaking, setIsShaking] = useState(false);
  const [attempts, setAttempts] = useState(0);
  const inputRef = useRef(null);

  const handleSubmit = (e) => {
    e.preventDefault();
    if (password === ADMIN_PASSWORD) {
      onUnlock();
    } else {
      const newAttempts = attempts + 1;
      setAttempts(newAttempts);
      setError(
        newAttempts >= 3
          ? `Access denied. ${newAttempts} failed attempt${newAttempts !== 1 ? 's' : ''}.`
          : 'Incorrect password. Try again.'
      );
      setPassword('');
      setIsShaking(true);
      setTimeout(() => setIsShaking(false), 600);
      inputRef.current?.focus();
    }
  };

  return (
    <div style={{
      minHeight: 'calc(100vh - 80px)',
      display: 'flex',
      alignItems: 'center',
      justifyContent: 'center',
      padding: '40px 24px'
    }}>
      <div style={{ width: '100%', maxWidth: '440px', textAlign: 'center' }}>

        {/* Animated Lock Icon with Glow Ring */}
        <div style={{ marginBottom: '28px', display: 'flex', justifyContent: 'center' }}>
          <div
            className="gk-lock-ring"
            style={{
              width: '88px',
              height: '88px',
              borderRadius: '50%',
              background: 'rgba(8, 14, 30, 0.6)',
              backdropFilter: 'blur(16px)',
              border: '2px solid rgba(6, 182, 212, 0.35)',
              display: 'flex',
              alignItems: 'center',
              justifyContent: 'center'
            }}
          >
            <Lock size={36} color="var(--gk-accent-primary)" strokeWidth={1.5} />
          </div>
        </div>

        {/* Header Text */}
        <h2 style={{ fontSize: '1.85rem', fontWeight: 800, marginBottom: '8px' }}>
          Creator <span className="gk-gradient-text">Admin Portal</span>
        </h2>
        <p style={{ color: 'var(--gk-text-muted)', fontSize: '0.92rem', marginBottom: '28px' }}>
          This area is restricted. Enter the admin password to access the creator dashboard and analytics.
        </p>

        {/* Login Card */}
        <div
          className={`gk-card ${isShaking ? 'gk-shake' : ''}`}
          style={{ padding: '32px', textAlign: 'left' }}
        >
          <form onSubmit={handleSubmit}>
            {/* Password Field */}
            <div style={{ marginBottom: '20px' }}>
              <label style={{ fontSize: '0.8rem', color: 'var(--gk-text-muted)', display: 'block', marginBottom: '8px', fontWeight: 600, letterSpacing: '0.04em', textTransform: 'uppercase' }}>
                Admin Password
              </label>
              <div style={{ position: 'relative' }}>
                <Lock
                  size={16}
                  color="var(--gk-text-muted)"
                  style={{ position: 'absolute', left: '14px', top: '50%', transform: 'translateY(-50%)', pointerEvents: 'none' }}
                />
                <input
                  ref={inputRef}
                  type={showPassword ? 'text' : 'password'}
                  value={password}
                  onChange={(e) => {
                    setPassword(e.target.value);
                    setError('');
                  }}
                  placeholder="Enter admin password..."
                  autoFocus
                  className="gk-input"
                  style={{
                    paddingLeft: '42px',
                    paddingRight: '44px',
                    borderColor: error ? 'rgba(239, 68, 68, 0.5)' : undefined,
                    boxShadow: error ? '0 0 0 3px rgba(239, 68, 68, 0.15)' : undefined
                  }}
                />
                <button
                  type="button"
                  onClick={() => setShowPassword(!showPassword)}
                  style={{
                    position: 'absolute',
                    right: '12px',
                    top: '50%',
                    transform: 'translateY(-50%)',
                    background: 'transparent',
                    border: 'none',
                    cursor: 'pointer',
                    color: 'var(--gk-text-muted)',
                    padding: '4px',
                    display: 'flex',
                    alignItems: 'center'
                  }}
                  tabIndex={-1}
                >
                  {showPassword ? <EyeOff size={16} /> : <Eye size={16} />}
                </button>
              </div>

              {/* Error Message */}
              {error && (
                <div style={{
                  display: 'flex',
                  alignItems: 'center',
                  gap: '6px',
                  marginTop: '8px',
                  fontSize: '0.8rem',
                  color: '#f87171'
                }}>
                  <ShieldAlert size={14} />
                  <span>{error}</span>
                </div>
              )}
            </div>

            {/* Submit Button */}
            <button
              type="submit"
              disabled={!password}
              className="gk-btn gk-btn-primary"
              style={{
                width: '100%',
                justifyContent: 'center',
                opacity: password ? 1 : 0.5,
                cursor: password ? 'pointer' : 'not-allowed'
              }}
            >
              <span>Access Admin Dashboard</span>
              <ArrowRight size={18} />
            </button>
          </form>
        </div>

        {/* Disclaimer */}
        <p style={{ marginTop: '20px', fontSize: '0.75rem', color: 'var(--gk-text-muted)', opacity: 0.7 }}>
          Unauthorized access attempts are logged. This portal is for creators only.
        </p>
      </div>
    </div>
  );
}
