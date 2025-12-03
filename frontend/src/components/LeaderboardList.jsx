const LeaderboardList = ({ items, type }) => (
  <div className="card">
    <div className="section-title">{type === 'teams' ? 'Team Leaderboard' : 'Individual Leaderboard'}</div>
    <div className="list">
      {items.map((item, idx) => (
        <div className="list-item" key={item.id}>
          <div>
            <div style={{ fontWeight: 700 }}>
              #{idx + 1} {item.name}
            </div>
            {item.teamId && <div style={{ color: 'var(--muted)' }}>Team: {item.teamId}</div>}
          </div>
          <div style={{ fontWeight: 700 }}>${item.total ?? 0}</div>
        </div>
      ))}
    </div>
  </div>
);

export default LeaderboardList;
