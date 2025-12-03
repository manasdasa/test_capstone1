const { v4: uuid } = require('uuid');

const users = [
  { id: 'u1', name: 'Avery Johnson', email: 'avery@iudm.org', role: 'exec', teamId: 't1', goal: 50000 },
  { id: 'u2', name: 'Riley Chen', email: 'riley@iudm.org', role: 'committee_head', teamId: 't2', goal: 15000 },
  { id: 'u3', name: 'Taylor Brooks', email: 'taylor@iudm.org', role: 'member', teamId: 't1', goal: 3000 },
  { id: 'u4', name: 'Jordan Park', email: 'jordan@iudm.org', role: 'member', teamId: 't2', goal: 2500 },
  { id: 'u5', name: 'Alex Morgan', email: 'alex@iudm.org', role: 'member', teamId: 't3', goal: 3500 }
];

const teams = [
  { id: 't1', name: 'Marathon Ops', goal: 60000 },
  { id: 't2', name: 'Riley Relations', goal: 30000 },
  { id: 't3', name: 'Hospitality', goal: 25000 }
];

const donations = [
  { id: uuid(), donorName: 'Casey Walters', amount: 150, notes: 'For Avery!', dancerId: 'u3', teamId: 't1', createdAt: new Date(Date.now() - 7200000).toISOString() },
  { id: uuid(), donorName: 'Jordan Smith', amount: 250, notes: 'Keep going!', dancerId: 'u4', teamId: 't2', createdAt: new Date(Date.now() - 3600000).toISOString() },
  { id: uuid(), donorName: 'Skyler Doe', amount: 100, notes: 'IU DM strong!', dancerId: 'u5', teamId: 't3', createdAt: new Date(Date.now() - 1800000).toISOString() }
];

const goals = [
  { id: 'g1', ownerType: 'team', ownerId: 't1', target: 60000 },
  { id: 'g2', ownerType: 'team', ownerId: 't2', target: 30000 },
  { id: 'g3', ownerType: 'team', ownerId: 't3', target: 25000 },
  { id: 'g4', ownerType: 'user', ownerId: 'u3', target: 3000 },
  { id: 'g5', ownerType: 'user', ownerId: 'u4', target: 2500 },
  { id: 'g6', ownerType: 'user', ownerId: 'u5', target: 3500 }
];

const pushDays = [
  {
    id: 'p1',
    name: 'February Power Hour',
    date: new Date().toISOString(),
    status: 'scheduled',
    focus: 'Activation',
    hourlyGoal: 5000,
    raised: 1800
  }
];

const notifications = [
  { id: 'n1', audience: 'exec', type: 'milestone', message: 'Power hour starts at 5PM', scheduledAt: new Date().toISOString() },
  { id: 'n2', audience: 'committee', type: 'reminder', message: 'Submit committee totals by 9PM', scheduledAt: new Date().toISOString() }
];

const getTeamTotals = () => {
  const totals = teams.map((team) => ({
    ...team,
    total: donations
      .filter((donation) => donation.teamId === team.id)
      .reduce((sum, donation) => sum + donation.amount, 0)
  }));
  return totals.sort((a, b) => b.total - a.total);
};

const getIndividualTotals = () => {
  const totals = users
    .filter((user) => user.role !== 'exec')
    .map((user) => ({
      ...user,
      total: donations
        .filter((donation) => donation.dancerId === user.id)
        .reduce((sum, donation) => sum + donation.amount, 0)
    }))
    .sort((a, b) => b.total - a.total);
  return totals;
};

const addDonation = ({ donorName, amount, notes, dancerId, teamId }) => {
  const newDonation = {
    id: uuid(),
    donorName,
    amount,
    notes,
    dancerId,
    teamId,
    createdAt: new Date().toISOString()
  };
  donations.unshift(newDonation);
  return newDonation;
};

module.exports = {
  users,
  teams,
  donations,
  goals,
  pushDays,
  notifications,
  getTeamTotals,
  getIndividualTotals,
  addDonation
};
