import { NavLink, Route, Routes } from 'react-router-dom';
import LandingPage from './pages/LandingPage';
import LoginRegisterPage from './pages/LoginRegisterPage';
import SearchFundraisersPage from './pages/SearchFundraisersPage';
import DonationPage from './pages/DonationPage';
import LeaderboardPage from './pages/LeaderboardPage';
import MemberDashboard from './pages/MemberDashboard';
import ExecDashboard from './pages/ExecDashboard';

const App = () => {
  return (
    <div className="app-shell">
      <header className="topbar">
        <div className="brand">MarathonHub</div>
        <nav className="nav-links">
          <NavLink to="/" end>
            Home
          </NavLink>
          <NavLink to="/search">Search</NavLink>
          <NavLink to="/donate">Donate</NavLink>
          <NavLink to="/leaderboard">Leaderboard</NavLink>
          <NavLink to="/member">Member</NavLink>
          <NavLink to="/exec">Exec</NavLink>
          <NavLink to="/login">Login</NavLink>
        </nav>
      </header>
      <main className="page-container">
        <Routes>
          <Route path="/" element={<LandingPage />} />
          <Route path="/login" element={<LoginRegisterPage mode="login" />} />
          <Route path="/register" element={<LoginRegisterPage mode="register" />} />
          <Route path="/search" element={<SearchFundraisersPage />} />
          <Route path="/donate" element={<DonationPage />} />
          <Route path="/leaderboard" element={<LeaderboardPage />} />
          <Route path="/member" element={<MemberDashboard />} />
          <Route path="/exec" element={<ExecDashboard />} />
        </Routes>
      </main>
    </div>
  );
};

export default App;
