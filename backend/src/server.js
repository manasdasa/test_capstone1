const express = require('express');
const cors = require('cors');
const { createServer } = require('http');
const { Server } = require('socket.io');
const {
  users,
  teams,
  donations,
  goals,
  pushDays,
  notifications,
  getTeamTotals,
  getIndividualTotals,
  addDonation
} = require('./dataStore');

const app = express();
const httpServer = createServer(app);
const io = new Server(httpServer, {
  cors: {
    origin: '*'
  }
});

app.use(cors());
app.use(express.json());

app.get('/api/health', (req, res) => {
  res.json({ status: 'ok', timestamp: new Date().toISOString() });
});

app.post('/api/auth/login', (req, res) => {
  const { email } = req.body;
  const user = users.find((u) => u.email === email);
  if (!user) {
    return res.status(401).json({ message: 'Invalid credentials, using mock data.' });
  }
  res.json({ user, token: 'demo-token' });
});

app.post('/api/auth/register', (req, res) => {
  const { name, email, role, teamId } = req.body;
  const existing = users.find((u) => u.email === email);
  if (existing) {
    return res.status(409).json({ message: 'Email already registered.' });
  }
  const newUser = { id: `u${users.length + 1}`, name, email, role, teamId, goal: 0 };
  users.push(newUser);
  res.status(201).json(newUser);
});

app.get('/api/fundraisers', (req, res) => {
  const { query = '' } = req.query;
  const normalized = query.toLowerCase();
  const results = users
    .filter((u) => u.role !== 'exec')
    .filter((u) => u.name.toLowerCase().includes(normalized) || u.email.toLowerCase().includes(normalized))
    .map((u) => ({ ...u, team: teams.find((team) => team.id === u.teamId) }));
  res.json(results);
});

app.get('/api/leaderboard', (req, res) => {
  const { type = 'teams' } = req.query;
  if (type === 'individuals') {
    return res.json(getIndividualTotals());
  }
  return res.json(getTeamTotals());
});

app.get('/api/dashboards/member/:id', (req, res) => {
  const { id } = req.params;
  const member = users.find((u) => u.id === id);
  if (!member) {
    return res.status(404).json({ message: 'Member not found' });
  }
  const memberDonations = donations.filter((donation) => donation.dancerId === id);
  res.json({
    member,
    donations: memberDonations,
    totals: {
      raised: memberDonations.reduce((sum, donation) => sum + donation.amount, 0),
      goal: member.goal
    }
  });
});

app.get('/api/dashboards/exec', (req, res) => {
  const totalRaised = donations.reduce((sum, donation) => sum + donation.amount, 0);
  const totalGoal = teams.reduce((sum, team) => sum + team.goal, 0);
  res.json({
    totals: {
      raised: totalRaised,
      goal: totalGoal
    },
    leaderboards: {
      teams: getTeamTotals(),
      individuals: getIndividualTotals()
    },
    pushDays,
    notifications
  });
});

app.get('/api/push-days', (req, res) => {
  res.json(pushDays);
});

app.post('/api/push-days', (req, res) => {
  const { name, date, focus, hourlyGoal } = req.body;
  const newDay = {
    id: `p${pushDays.length + 1}`,
    name,
    date,
    focus,
    hourlyGoal,
    status: 'scheduled',
    raised: 0
  };
  pushDays.push(newDay);
  res.status(201).json(newDay);
});

app.get('/api/goals', (req, res) => {
  res.json(goals);
});

app.get('/api/notifications', (req, res) => {
  res.json(notifications);
});

app.post('/api/donations', (req, res) => {
  const { donorName, amount, notes, dancerId, teamId } = req.body;
  if (!dancerId || !teamId) {
    return res.status(400).json({ message: 'dancerId and teamId are required' });
  }
  const newDonation = addDonation({ donorName, amount: Number(amount), notes, dancerId, teamId });
  io.emit('donation:new', newDonation);
  res.status(201).json(newDonation);
});

const startRealTimeDemo = () => {
  const donors = ['Jordan', 'Sam', 'Casey', 'Lee', 'Robin', 'Parker'];
  setInterval(() => {
    const dancer = users.filter((u) => u.role !== 'exec')[Math.floor(Math.random() * 4)];
    const fakeDonation = addDonation({
      donorName: donors[Math.floor(Math.random() * donors.length)],
      amount: Math.ceil(Math.random() * 100),
      notes: 'Demo push-day gift',
      dancerId: dancer.id,
      teamId: dancer.teamId
    });
    io.emit('donation:new', fakeDonation);
  }, 30000);
};

io.on('connection', (socket) => {
  socket.emit('donation:seed', donations);
});

const PORT = process.env.PORT || 4000;
httpServer.listen(PORT, () => {
  console.log(`MarathonHub API running on http://localhost:${PORT}`);
  startRealTimeDemo();
});
