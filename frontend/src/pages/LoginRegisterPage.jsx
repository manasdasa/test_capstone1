import { useState } from 'react';
import axios from 'axios';

const LoginRegisterPage = ({ mode = 'login' }) => {
  const [form, setForm] = useState({ email: '', password: '', name: '', role: 'member', teamId: 't1' });
  const [message, setMessage] = useState('');

  const handleSubmit = async (e) => {
    e.preventDefault();
    try {
      const endpoint = mode === 'login' ? '/api/auth/login' : '/api/auth/register';
      const { data } = await axios.post(`http://localhost:4000${endpoint}`, form);
      setMessage(`Success! Welcome ${data.user?.name || data.name}`);
    } catch (error) {
      setMessage(error.response?.data?.message || 'Something went wrong');
    }
  };

  return (
    <div className="card" style={{ maxWidth: 520, margin: '0 auto' }}>
      <div className="section-title">{mode === 'login' ? 'Login' : 'Register'} for MarathonHub</div>
      <form onSubmit={handleSubmit}>
        {mode === 'register' && (
          <input
            className="input"
            placeholder="Full name"
            value={form.name}
            onChange={(e) => setForm({ ...form, name: e.target.value })}
            required
          />
        )}
        <input
          className="input"
          type="email"
          placeholder="Email"
          value={form.email}
          onChange={(e) => setForm({ ...form, email: e.target.value })}
          required
        />
        {mode === 'register' && (
          <>
            <select
              className="input"
              value={form.role}
              onChange={(e) => setForm({ ...form, role: e.target.value })}
            >
              <option value="exec">Exec</option>
              <option value="committee_head">Committee Head</option>
              <option value="member">General Member</option>
            </select>
            <input
              className="input"
              placeholder="Team ID"
              value={form.teamId}
              onChange={(e) => setForm({ ...form, teamId: e.target.value })}
            />
          </>
        )}
        <input
          className="input"
          type="password"
          placeholder="Password"
          value={form.password}
          onChange={(e) => setForm({ ...form, password: e.target.value })}
          required
        />
        <button className="button" type="submit">
          {mode === 'login' ? 'Login' : 'Create Account'}
        </button>
      </form>
      {message && <p style={{ marginTop: 10, color: 'var(--muted)' }}>{message}</p>}
    </div>
  );
};

export default LoginRegisterPage;
