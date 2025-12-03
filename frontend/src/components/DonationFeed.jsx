const DonationFeed = ({ donations }) => (
  <div className="card">
    <div className="section-title">Live Donation Feed</div>
    <div className="list">
      {donations.map((donation) => (
        <div className="list-item" key={donation.id}>
          <div>
            <strong>{donation.donorName}</strong>
            <div style={{ color: 'var(--muted)', fontSize: '0.9rem' }}>{donation.notes}</div>
          </div>
          <div style={{ fontWeight: 700 }}>${donation.amount}</div>
        </div>
      ))}
      {!donations.length && <p style={{ color: 'var(--muted)' }}>No donations yet.</p>}
    </div>
  </div>
);

export default DonationFeed;
