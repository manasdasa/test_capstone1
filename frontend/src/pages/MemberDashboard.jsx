import { useEffect, useState } from 'react';
import axios from 'axios';
import { io } from 'socket.io-client';
import ProgressRing from '../components/ProgressRing';
import DonationFeed from '../components/DonationFeed';
import StatCard from '../components/StatCard';

const socket = io('http://localhost:4000');

const MemberDashboard = () => {
  const memberId = 'u3';
  const [data, setData] = useState(null);
  const [feed, setFeed] = useState([]);

  useEffect(() => {
    const fetchData = async () => {
      const { data: response } = await axios.get(`http://localhost:4000/api/dashboards/member/${memberId}`);
      setData(response);
      setFeed(response.donations);
    };
    fetchData();
  }, [memberId]);

  useEffect(() => {
    socket.on('donation:new', (donation) => {
      if (donation.dancerId === memberId) {
        setFeed((prev) => [donation, ...prev]);
      }
    });
    return () => {
      socket.off('donation:new');
    };
  }, [memberId]);

  if (!data) return <div>Loading member dashboard…</div>;

  return (
    <div className="layout-surface">
      <div className="section-title">Member Dashboard</div>
      <div className="card-grid">
        <StatCard label="Total Raised" value={`$${data.totals.raised}`} subtext="Updated in real time" />
        <StatCard label="Goal" value={`$${data.totals.goal}`} subtext="Personal push-day goal" />
      </div>
      <ProgressRing label="Progress" value={data.totals.raised} max={data.totals.goal} />
      <DonationFeed donations={feed} />
    </div>
  );
};

export default MemberDashboard;
