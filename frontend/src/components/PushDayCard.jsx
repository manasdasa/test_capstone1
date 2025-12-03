const PushDayCard = ({ day }) => (
  <div className="card">
    <div className="badge">{day.status}</div>
    <div style={{ fontWeight: 700, fontSize: '1.1rem' }}>{day.name}</div>
    <p style={{ color: 'var(--muted)' }}>{new Date(day.date).toLocaleString()}</p>
    <div style={{ marginTop: 8 }}>Focus: {day.focus}</div>
    <div style={{ marginTop: 8 }}>
      Hourly Goal: ${day.hourlyGoal} | Raised: ${day.raised}
    </div>
  </div>
);

export default PushDayCard;
