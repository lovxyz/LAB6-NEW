import { CheckCircle2, X, AlertCircle } from 'lucide-react'

export default function Toast({ toast, onClose }) {
  if (!toast) return null
  const success = toast.type !== 'error'
  return (
    <div className={`toast ${success ? 'toast-success' : 'toast-error'}`} role="status">
      {success ? <CheckCircle2 size={19} /> : <AlertCircle size={19} />}
      <span>{toast.message}</span>
      <button type="button" onClick={onClose} aria-label="Close notification"><X size={16} /></button>
    </div>
  )
}
