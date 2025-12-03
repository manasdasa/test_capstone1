import { useEffect, useState } from 'react';
import axios from 'axios';
import { io } from 'socket.io-client';
import StatCard from '../components/StatCard';
import DonationFeed from '../components/DonationFeed';
import LeaderboardList from '../components/LeaderboardList';
import PushDayCard from '../components/PushDayCard';

const socket = io('http://localhost:4000');

const ExecDashboard = () => {
  const [data, setData] = useState(null);
  const [donations, setDonations] = useState([]);
  const [view, setView] = useState('teams');

  useEffect(() => {
    const fetchData = async () => {
      const { data: response } = await axios.get('http://localhost:4000/api/dashboards/exec');
      setData(response);
      setDonations([]);
    };
    fetchData();
  }, []);

  useEffect(() => {
    socket.on('donation:seed', (seed) => setDonations(seed));
    socket.on('donation:new', (donation) => setDonations((prev) => [donation, ...prev]));
    return () => {
      socket.off('donation:seed');
      socket.off('donation:new');
    };
  }, []);

  if (!data) return <div>Loading exec dashboard…</div>;

  return (
    <div className="layout-surface">
      <div className="section-title">Exec Dashboard</div>
      <div className="card-grid">
        <StatCard label="Total Raised" value={`$${data.totals.raised}`} subtext="Across all teams" />
        <StatCard label="Goal" value={`$${data.totals.goal}`} subtext="Combined committee goals" />
        <StatCard label="Active Push Days" value={data.pushDays.length} subtext="Scheduled or live" />
      </div>
      <div className="card-grid">
        <LeaderboardList items={data.leaderboards[view]} type={view} />
        <div className="card">
          <div className="section-title">View</div>
          <div style={{ display: 'flex', gap: 8 }}>
            <button className="button" onClick={() => setView('teams')}>
              Teams
            </button>
            <button className="button" onClick={() => setView('individuals')}>
              Individuals
            </button>
          </div>
          <div style={{ marginTop: 12, color: 'var(--muted)' }}>
            Filter and sorting hooks ready for analytics drilldowns.
          </div>
        </div>
      </div>
      <div className="card-grid">
        {data.pushDays.map((day) => (
          <PushDayCard key={day.id} day={day} />
        ))}
      </div>
      <DonationFeed donations={donations.slice(0, 6)} />
      <div className="card">
        <div className="section-title">Notifications</div>
        <div className="list">
          {data.notifications.map((note) => (
            <div className="list-item" key={note.id}>
              <div>
                <strong>{note.type}</strong>
                <div style={{ color: 'var(--muted)' }}>{note.message}</div>
              </div>
              <div className="badge">{note.audience}</div>
            </div>
          ))}
        </div>
      </div>
    </div>
  );
};

export default ExecDashboard;
