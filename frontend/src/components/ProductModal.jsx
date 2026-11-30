import { X } from 'lucide-react'

export default function ProductModal({ open, editing, form, setForm, errors, loading, onClose, onSubmit }) {
  if (!open) return null
  const update = (field, value) => setForm(current => ({ ...current, [field]: value }))
  return (
    <div className="modal-backdrop" role="presentation" onMouseDown={e => e.target === e.currentTarget && onClose()}>
      <section className="modal" role="dialog" aria-modal="true" aria-labelledby="product-modal-title">
        <div className="modal-header">
          <div><p className="modal-kicker">PRODUCT DETAILS</p><h2 id="product-modal-title">{editing ? 'Edit product' : 'Add product'}</h2></div>
          <button type="button" className="modal-close" onClick={onClose} aria-label="Close"><X size={19} /></button>
        </div>
        <form onSubmit={onSubmit} noValidate>
          <div className="field"><label htmlFor="product-name">Product name</label><input id="product-name" value={form.product_name} onChange={e => update('product_name', e.target.value)} placeholder="e.g. Wireless keyboard" />{errors.product_name && <span className="field-error">{errors.product_name}</span>}</div>
          <div className="field"><label htmlFor="description">Description</label><textarea id="description" value={form.description} onChange={e => update('description', e.target.value)} rows="3" placeholder="Brief product description" /></div>
          <div className="field-grid">
            <div className="field"><label htmlFor="price">Price</label><div className="input-prefix"><span>$</span><input id="price" type="number" min="0" step="0.01" value={form.price} onChange={e => update('price', e.target.value)} placeholder="0.00" /></div>{errors.price && <span className="field-error">{errors.price}</span>}</div>
            <div className="field"><label htmlFor="quantity">Quantity</label><input id="quantity" type="number" min="0" step="1" value={form.quantity} onChange={e => update('quantity', e.target.value)} placeholder="0" />{errors.quantity && <span className="field-error">{errors.quantity}</span>}</div>
          </div>
          <div className="modal-actions"><button type="button" className="button secondary-button" onClick={onClose}>Cancel</button><button type="submit" className="button primary-button" disabled={loading}>{loading ? 'Saving…' : editing ? 'Save changes' : 'Save product'}</button></div>
        </form>
      </section>
    </div>
  )
}
