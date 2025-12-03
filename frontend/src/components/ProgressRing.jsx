const ProgressRing = ({ value, max, label }) => {
  const radius = 42;
  const circumference = 2 * Math.PI * radius;
  const progress = Math.min(value / max, 1);
  const strokeDashoffset = circumference - progress * circumference;

  return (
    <div className="card" style={{ display: 'flex', alignItems: 'center', gap: 16 }}>
      <svg width="120" height="120">
        <circle
          stroke="#e5e7eb"
          fill="transparent"
          strokeWidth="10"
          r={radius}
          cx="60"
          cy="60"
        />
        <circle
          stroke="var(--crimson)"
          fill="transparent"
          strokeWidth="10"
          strokeLinecap="round"
          r={radius}
          cx="60"
          cy="60"
          strokeDasharray={`${circumference} ${circumference}`}
          strokeDashoffset={strokeDashoffset}
          transform="rotate(-90 60 60)"
        />
      </svg>
      <div>
        <div className="section-title">{label}</div>
        <div style={{ fontSize: '1.6rem', fontWeight: 700 }}>
          ${value} / ${max}
        </div>
      </div>
    </div>
  );
};

export default ProgressRing;
