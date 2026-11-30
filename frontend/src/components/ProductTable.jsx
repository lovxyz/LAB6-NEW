import { Search, SlidersHorizontal, Pencil, Trash2, PackageOpen, Plus } from 'lucide-react'

export default function ProductTable({ products, loading, search, setSearch, filter, setFilter, onEdit, onDelete, onAdd }) {
  const filtered = products.filter(product => {
    const matchesSearch = `${product.product_name} ${product.description || ''}`.toLowerCase().includes(search.toLowerCase())
    const quantity = Number(product.quantity)
    const matchesFilter = filter === 'all' || (filter === 'in-stock' && quantity > 10) || (filter === 'low-stock' && quantity > 0 && quantity <= 10) || (filter === 'out-of-stock' && quantity === 0)
    return matchesSearch && matchesFilter
  })

  const statusFor = quantity => {
    if (quantity === 0) return ['out', 'Out of stock']
    if (quantity <= 10) return ['low', 'Low stock']
    return ['in', 'In stock']
  }

  return (
    <section className="table-card">
      <div className="table-toolbar">
        <div><h2>Products</h2><p>{filtered.length} of {products.length} products</p></div>
        <div className="table-controls">
          <label className="search-box"><Search size={17} /><span className="sr-only">Search products</span><input value={search} onChange={e => setSearch(e.target.value)} placeholder="Search products" /></label>
          <label className="filter-box"><SlidersHorizontal size={16} /><span className="sr-only">Filter stock</span><select value={filter} onChange={e => setFilter(e.target.value)}><option value="all">All status</option><option value="in-stock">In stock</option><option value="low-stock">Low stock</option><option value="out-of-stock">Out of stock</option></select></label>
        </div>
      </div>

      <div className="table-scroll">
        {loading ? (
          <div className="skeleton-list">{[1,2,3,4].map(item => <div className="skeleton-row" key={item}><span /><span /><span /><span /><span /></div>)}</div>
        ) : filtered.length === 0 ? (
          <div className="empty-state"><div className="empty-icon"><PackageOpen size={24} /></div><h3>{products.length ? 'No matching products' : 'No products yet'}</h3><p>{products.length ? 'Try changing your search or stock filter.' : 'Add your first product to start managing inventory.'}</p>{!products.length && <button type="button" className="button primary-button" onClick={onAdd}><Plus size={16} />Add your first product</button>}</div>
        ) : (
          <table>
            <thead><tr><th>Product</th><th>Description</th><th>Price</th><th>Quantity</th><th>Status</th><th><span className="sr-only">Actions</span></th></tr></thead>
            <tbody>{filtered.map(product => {
              const quantity = Number(product.quantity)
              const [statusClass, statusLabel] = statusFor(quantity)
              return (
                <tr key={product.id}>
                  <td><div className="product-cell"><div className="product-icon"><PackageOpen size={17} /></div><strong>{product.product_name}</strong></div></td>
                  <td><span className="description" title={product.description || '—'}>{product.description || '—'}</span></td>
                  <td className="price">${Number(product.price).toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 })}</td>
                  <td>{quantity}</td>
                  <td><span className={`status-badge ${statusClass}`}><i />{statusLabel}</span></td>
                  <td><div className="row-actions"><button type="button" onClick={() => onEdit(product)} title="Edit product" aria-label={`Edit ${product.product_name}`}><Pencil size={16} /></button><button type="button" className="delete-action" onClick={() => onDelete(product)} title="Delete product" aria-label={`Delete ${product.product_name}`}><Trash2 size={16} /></button></div></td>
                </tr>
              )
            })}</tbody>
          </table>
        )}
      </div>
    </section>
  )
}
