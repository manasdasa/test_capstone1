import StatCard from '../components/StatCard';

const LandingPage = () => {
  return (
    <div className="layout-surface">
      <section className="hero">
        <div>
          <div className="badge">For The Kids • IUDM</div>
          <h1>MarathonHub – Real-time fundraising for push days.</h1>
          <p>
            A modern dashboard built for IUDM to track donations, goals, and push-day momentum with live updates,
            executive analytics, and member motivation tools.
          </p>
          <div style={{ marginTop: 16, display: 'flex', gap: 10 }}>
            <a className="button" href="/donate">
              Donate Now
            </a>
            <a className="button" style={{ background: '#1f2937' }} href="/exec">
              View Demo Dashboard
            </a>
          </div>
        </div>
        <div className="card-grid">
          <StatCard label="Live Raised" value="$87,400" subtext="Demo totals combining all committees" />
          <StatCard label="Active Fundraisers" value="1,240" subtext="Exec, committee heads, and members" />
          <StatCard label="Avg Gift" value="$78" subtext="Push-day average in the last hour" />
        </div>
      </section>
      <section className="card-grid">
        <div className="card">
          <div className="section-title">Search & Donate</div>
          <p>Find any dancer or committee instantly, and send a gift without making an account.</p>
        </div>
        <div className="card">
          <div className="section-title">Live Dashboards</div>
          <p>Exec, committee heads, and members each see tailored analytics, goals, and notifications.</p>
        </div>
        <div className="card">
          <div className="section-title">Push-Day Control</div>
          <p>Track hourly goals, power hours, and send reminders with automated notifications.</p>
        </div>
      </section>
    </div>
  );
};

export default LandingPage;
