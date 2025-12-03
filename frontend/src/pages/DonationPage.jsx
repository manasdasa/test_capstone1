import { useMemo, useState } from 'react';
import axios from 'axios';
import { useSearchParams } from 'react-router-dom';

const DonationPage = () => {
  const [search] = useSearchParams();
  const [form, setForm] = useState({
    donorName: '',
    amount: 25,
    notes: '',
    dancerId: search.get('dancerId') || '',
    teamId: search.get('teamId') || ''
  });
  const [message, setMessage] = useState('');

  const summary = useMemo(() => `${form.donorName || 'Anonymous'} donating $${form.amount}`, [form]);

  const handleSubmit = async (e) => {
    e.preventDefault();
    try {
      const { data } = await axios.post('http://localhost:4000/api/donations', form);
      setMessage(`Donation confirmed for ${data.donorName} – thank you!`);
    } catch (error) {
      setMessage(error.response?.data?.message || 'Something went wrong');
    }
  };

  return (
    <div className="two-col">
      <div className="card">
        <div className="section-title">Donate to IUDM</div>
        <form onSubmit={handleSubmit}>
          <input
            className="input"
            placeholder="Your name"
            value={form.donorName}
            onChange={(e) => setForm({ ...form, donorName: e.target.value })}
          />
          <input
            className="input"
            type="number"
            placeholder="Amount"
            value={form.amount}
            onChange={(e) => setForm({ ...form, amount: e.target.value })}
          />
          <input
            className="input"
            placeholder="Notes"
            value={form.notes}
            onChange={(e) => setForm({ ...form, notes: e.target.value })}
          />
          <input
            className="input"
            placeholder="Dancer ID"
            value={form.dancerId}
            onChange={(e) => setForm({ ...form, dancerId: e.target.value })}
            required
          />
          <input
            className="input"
            placeholder="Team ID"
            value={form.teamId}
            onChange={(e) => setForm({ ...form, teamId: e.target.value })}
            required
          />
          <button className="button" type="submit">
            Confirm Donation
          </button>
        </form>
        {message && <p style={{ marginTop: 10, color: 'var(--muted)' }}>{message}</p>}
      </div>
      <div className="card">
        <div className="section-title">Confirmation Preview</div>
        <p>{summary}</p>
        <p style={{ color: 'var(--muted)' }}>Donors do not need an account to complete this flow.</p>
      </div>
    </div>
  );
};

export default DonationPage;
