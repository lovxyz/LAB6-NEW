import { Trash2, X } from 'lucide-react'

export default function ConfirmModal({ product, loading, onClose, onConfirm }) {
  if (!product) return null
  return (
    <div className="modal-backdrop" role="presentation" onMouseDown={e => e.target === e.currentTarget && onClose()}>
      <section className="modal confirm-modal" role="dialog" aria-modal="true" aria-labelledby="delete-title">
        <button type="button" className="modal-close confirm-close" onClick={onClose} aria-label="Close"><X size={19} /></button>
        <div className="delete-icon"><Trash2 size={22} /></div>
        <h2 id="delete-title">Delete this product?</h2>
        <p><strong>{product.product_name}</strong> will be permanently removed. This can’t be undone.</p>
        <div className="modal-actions"><button type="button" className="button secondary-button" onClick={onClose}>Cancel</button><button type="button" className="button danger-button" onClick={onConfirm} disabled={loading}>{loading ? 'Deleting…' : 'Delete product'}</button></div>
      </section>
    </div>
  )
}
