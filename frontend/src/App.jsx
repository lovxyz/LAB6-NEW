import { useEffect, useState } from 'react'
import { Package, Boxes, DollarSign, AlertTriangle, UserRound, LockKeyhole, Eye, EyeOff, ShieldCheck, Zap, BarChart3 } from 'lucide-react'
import Sidebar from './components/Sidebar.jsx'
import StatCard from './components/StatCard.jsx'
import ProductTable from './components/ProductTable.jsx'
import ProductModal from './components/ProductModal.jsx'
import ConfirmModal from './components/ConfirmModal.jsx'
import Toast from './components/Toast.jsx'

const API_URL = (import.meta.env.VITE_API_URL || (import.meta.env.DEV ? 'http://127.0.0.1:8080/api' : '')).replace(/\/$/, '')
const emptyProduct = { product_name: '', description: '', price: '', quantity: '' }

function App() {
  const [token, setToken] = useState(localStorage.getItem('token'))
  const [user, setUser] = useState(JSON.parse(localStorage.getItem('user') || 'null'))
  const [products, setProducts] = useState([])
  const [login, setLogin] = useState({ username: '', password: '' })
  const [showPassword, setShowPassword] = useState(false)
  const [form, setForm] = useState(emptyProduct)
  const [formErrors, setFormErrors] = useState({})
  const [editingId, setEditingId] = useState(null)
  const [modalOpen, setModalOpen] = useState(false)
  const [deleteTarget, setDeleteTarget] = useState(null)
  const [error, setError] = useState('')
  const [loading, setLoading] = useState(false)
  const [toast, setToast] = useState(null)
  const [search, setSearch] = useState('')
  const [filter, setFilter] = useState('all')
  const [sidebarOpen, setSidebarOpen] = useState(false)

  const notify = (message, type = 'success') => {
    setToast({ message, type })
    window.clearTimeout(window.inventraToast)
    window.inventraToast = window.setTimeout(() => setToast(null), 3200)
  }

  async function request(path, options = {}) {
    const response = await fetch(`${API_URL}${path}`, { ...options, headers: { 'Content-Type': 'application/json', ...(token ? { Authorization: `Bearer ${token}` } : {}), ...options.headers } })
    const data = await response.json().catch(() => ({}))
    if (!response.ok) throw new Error(data.message || data.error || 'Request failed')
    return data
  }

  async function loadProducts() {
    if (!token) return
    setLoading(true); setError('')
    try { const data = await request('/products'); setProducts(data.products || []) }
    catch (err) { setError(err.message); notify(err.message, 'error'); if (err.message.toLowerCase().includes('unauthorized')) logout() }
    finally { setLoading(false) }
  }

  useEffect(() => { loadProducts() }, [token])

  async function handleLogin(event) {
    event.preventDefault(); setLoading(true); setError('')
    try {
      const response = await fetch(`${API_URL}/auth/login`, { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(login) })
      const data = await response.json()
      if (!response.ok) throw new Error(data.error || data.message || 'Login failed')
      localStorage.setItem('token', data.token)
      localStorage.setItem('refresh_token', data.refresh_token)
      localStorage.setItem('user', JSON.stringify(data.user))
      setToken(data.token); setUser(data.user)
    } catch (err) { setError(err.message) }
    finally { setLoading(false) }
  }

  async function logout() {
    const refreshToken = localStorage.getItem('refresh_token')
    try { if (refreshToken) await fetch(`${API_URL}/auth/logout`, { method: 'POST', headers: { 'Content-Type': 'application/json', Authorization: `Bearer ${token}` }, body: JSON.stringify({ refresh_token: refreshToken }) }) } catch (_) {}
    localStorage.removeItem('token'); localStorage.removeItem('refresh_token'); localStorage.removeItem('user')
    setToken(null); setUser(null); setSidebarOpen(false)
  }

  function openAdd() { setEditingId(null); setForm(emptyProduct); setFormErrors({}); setModalOpen(true) }
  function openEdit(product) { setEditingId(product.id); setForm({ product_name: product.product_name, description: product.description || '', price: product.price, quantity: product.quantity }); setFormErrors({}); setModalOpen(true) }

  async function saveProduct(event) {
    event.preventDefault()
    const errors = {}
    if (!form.product_name.trim()) errors.product_name = 'Product name is required.'
    if (form.price === '' || Number(form.price) < 0) errors.price = 'Enter a valid price.'
    if (form.quantity === '' || Number(form.quantity) < 0) errors.quantity = 'Enter a valid quantity.'
    setFormErrors(errors)
    if (Object.keys(errors).length) return

    setLoading(true); setError('')
    try {
      await request(editingId ? `/products/${editingId}` : '/products', { method: editingId ? 'PUT' : 'POST', body: JSON.stringify({ ...form, price: Number(form.price), quantity: Number(form.quantity) }) })
      setModalOpen(false); await loadProducts(); notify(editingId ? 'Product updated successfully' : 'Product created successfully')
    } catch (err) { setError(err.message); notify(err.message, 'error') }
    finally { setLoading(false) }
  }

  async function confirmDelete() {
    setLoading(true)
    try { await request(`/products/${deleteTarget.id}`, { method: 'DELETE' }); setDeleteTarget(null); await loadProducts(); notify('Product deleted successfully') }
    catch (err) { notify(err.message, 'error') }
    finally { setLoading(false) }
  }

  const totalStock = products.reduce((sum, item) => sum + Number(item.quantity), 0)
  const inventoryValue = products.reduce((sum, item) => sum + Number(item.price) * Number(item.quantity), 0)
  const lowStock = products.filter(item => Number(item.quantity) > 0 && Number(item.quantity) <= 10).length

  if (!token) return (
    <main className="login-page">
      <section className="login-left">
        <div className="login-brand"><div className="brand-mark"><Package size={20} /></div><strong>Inventra</strong></div>
        <div className="login-hero"><p className="login-kicker">INVENTORY, SIMPLIFIED</p><h1>Keep every product<br />under control.</h1><p>One clear workspace for inventory tracking, product updates, and everyday operations.</p>
          <div className="feature-list"><div><span><ShieldCheck size={18} /></span><p><strong>Secure access</strong><small>Protected team operations</small></p></div><div><span><Zap size={18} /></span><p><strong>Fast management</strong><small>Add and update in seconds</small></p></div><div><span><BarChart3 size={18} /></span><p><strong>Clear insights</strong><small>Know your stock at a glance</small></p></div></div>
        </div>
        <span className="login-footer">© 2026 Inventra</span>
      </section>
      <section className="login-right">
        <div className="login-form-wrap"><div className="login-mobile-brand"><div className="brand-mark"><Package size={20} /></div><strong>Inventra</strong></div><p className="form-kicker">WELCOME BACK</p><h2>Sign in to your account</h2><p className="form-subtitle">Enter your credentials to continue.</p>
          {error && <div className="login-error"><AlertTriangleIcon />{error}</div>}
          <form onSubmit={handleLogin}>
            <div className="field"><label htmlFor="login-username">Username</label><div className="input-icon"><UserRound size={18} /><input id="login-username" value={login.username} onChange={e => setLogin({ ...login, username: e.target.value })} placeholder="Enter your username" required /></div></div>
            <div className="field"><label htmlFor="login-password">Password</label><div className="input-icon"><LockKeyhole size={18} /><input id="login-password" type={showPassword ? 'text' : 'password'} value={login.password} onChange={e => setLogin({ ...login, password: e.target.value })} placeholder="Enter your password" required /><button type="button" onClick={() => setShowPassword(value => !value)} aria-label={showPassword ? 'Hide password' : 'Show password'}>{showPassword ? <EyeOff size={18} /> : <Eye size={18} />}</button></div></div>
            <button type="submit" className="button login-button" disabled={loading}>{loading ? <><span className="button-spinner" />Signing in…</> : 'Sign in'}</button>
          </form>
        </div>
      </section>
      <Toast toast={toast} onClose={() => setToast(null)} />
    </main>
  )

  return (
    <main className="dashboard-shell">
      <Sidebar user={user} onLogout={logout} open={sidebarOpen} onToggle={() => setSidebarOpen(value => !value)} />
      <section className="dashboard-main">
        <header className="page-header"><div><p>WORKSPACE</p><h1>Inventory dashboard</h1><span>Manage products and monitor stock levels.</span></div><button type="button" className="button primary-button add-product-button" onClick={openAdd}><PlusIcon />Add product</button></header>
        {error && <div className="inline-error">{error}</div>}
        <section className="stats-grid" aria-label="Inventory summary">
          <StatCard icon={Package} label="Total products" value={products.length} tone="primary" />
          <StatCard icon={Boxes} label="Units in stock" value={totalStock.toLocaleString()} tone="blue" />
          <StatCard icon={DollarSign} label="Inventory value" value={inventoryValue.toLocaleString(undefined, { style: 'currency', currency: 'USD' })} tone="green" />
          <StatCard icon={AlertTriangle} label="Low stock" value={lowStock} tone="warning" />
        </section>
        <ProductTable products={products} loading={loading} search={search} setSearch={setSearch} filter={filter} setFilter={setFilter} onEdit={openEdit} onDelete={setDeleteTarget} onAdd={openAdd} />
      </section>
      <ProductModal open={modalOpen} editing={Boolean(editingId)} form={form} setForm={setForm} errors={formErrors} loading={loading} onClose={() => setModalOpen(false)} onSubmit={saveProduct} />
      <ConfirmModal product={deleteTarget} loading={loading} onClose={() => setDeleteTarget(null)} onConfirm={confirmDelete} />
      <Toast toast={toast} onClose={() => setToast(null)} />
    </main>
  )
}

function PlusIcon() { return <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" aria-hidden="true"><path d="M12 5v14M5 12h14" /></svg> }
function AlertTriangleIcon() { return <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" aria-hidden="true"><path d="M10.3 2.9 1.8 17a2 2 0 0 0 1.7 3h16.9a2 2 0 0 0 1.7-3L13.7 2.9a2 2 0 0 0-3.4 0Z"/><path d="M12 9v4M12 17h.01"/></svg> }

export default App
