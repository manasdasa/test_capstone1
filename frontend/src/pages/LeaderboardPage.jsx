import { useEffect, useState } from 'react';
import axios from 'axios';
import LeaderboardList from '../components/LeaderboardList';
import SortDropdown from '../components/SortDropdown';

const LeaderboardPage = () => {
  const [type, setType] = useState('teams');
  const [items, setItems] = useState([]);

  useEffect(() => {
    const fetchLeaderboard = async () => {
      const { data } = await axios.get('http://localhost:4000/api/leaderboard', { params: { type } });
      setItems(data);
    };
    fetchLeaderboard();
  }, [type]);

  return (
    <div className="layout-surface">
      <div className="section-title">Leaderboard</div>
      <SortDropdown
        value={type}
        onChange={setType}
        options={[
          { value: 'teams', label: 'Team Leaderboard' },
          { value: 'individuals', label: 'Individual Leaderboard' }
        ]}
      />
      <LeaderboardList items={items} type={type} />
    </div>
  );
};

export default LeaderboardPage;
