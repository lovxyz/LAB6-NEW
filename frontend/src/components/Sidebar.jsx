import { LayoutDashboard, Package, LogOut, Menu, X } from 'lucide-react'

export default function Sidebar({ user, onLogout, open, onToggle }) {
  const initial = (user?.name || user?.username || 'A').charAt(0).toUpperCase()
  return (
    <>
      <button className="mobile-menu-button" type="button" onClick={onToggle} aria-label="Open navigation">
        {open ? <X size={20} /> : <Menu size={20} />}
      </button>
      {open && <button className="sidebar-backdrop" aria-label="Close navigation" onClick={onToggle} />}
      <aside className={`sidebar ${open ? 'sidebar-open' : ''}`}>
        <div className="brand">
          <div className="brand-mark" aria-hidden="true"><Package size={20} /></div>
          <span>Inventra</span>
        </div>
        <nav className="sidebar-nav" aria-label="Main navigation">
          <button type="button" className="nav-item"><LayoutDashboard size={18} /><span>Dashboard</span></button>
          <button type="button" className="nav-item active"><Package size={18} /><span>Products</span></button>
        </nav>
        <div className="sidebar-profile">
          <div className="avatar" aria-label={`${initial} profile`}>{initial}</div>
          <div className="profile-copy"><strong>{user?.name || user?.username || 'Administrator'}</strong><span>{user?.role || 'Administrator'}</span></div>
          <button type="button" className="logout-button" onClick={onLogout} title="Logout" aria-label="Logout"><LogOut size={18} /></button>
        </div>
      </aside>
    </>
  )
}
