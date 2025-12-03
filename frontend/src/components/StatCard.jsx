const StatCard = ({ label, value, subtext }) => (
  <div className="card">
    <div className="badge">{label}</div>
    <div style={{ fontSize: '1.8rem', fontWeight: 700, marginTop: 8 }}>{value}</div>
    {subtext && <p style={{ color: 'var(--muted)', marginTop: 4 }}>{subtext}</p>}
  </div>
);

export default StatCard;
