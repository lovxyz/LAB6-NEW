export default function StatCard({ icon: Icon, label, value, tone = 'primary' }) {
  return (
    <article className="stat-card">
      <div className={`stat-icon ${tone}`}><Icon size={20} strokeWidth={1.8} /></div>
      <div className="stat-copy"><span>{label}</span><strong>{value}</strong></div>
    </article>
  )
}
