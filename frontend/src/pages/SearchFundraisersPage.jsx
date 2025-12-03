import { useEffect, useState } from 'react';
import axios from 'axios';
import FilterBar from '../components/FilterBar';

const SearchFundraisersPage = () => {
  const [query, setQuery] = useState('');
  const [results, setResults] = useState([]);

  useEffect(() => {
    const fetchResults = async () => {
      const { data } = await axios.get('http://localhost:4000/api/fundraisers', { params: { query } });
      setResults(data);
    };
    fetchResults();
  }, [query]);

  return (
    <div className="layout-surface">
      <div className="section-title">Search Fundraisers</div>
      <FilterBar value={query} onChange={setQuery} placeholder="Search by name or email" />
      <div className="card">
        <div className="list">
          {results.map((person) => (
            <div className="list-item" key={person.id}>
              <div>
                <strong>{person.name}</strong>
                <div style={{ color: 'var(--muted)' }}>{person.team?.name}</div>
              </div>
              <a className="button" href={`/donate?dancerId=${person.id}&teamId=${person.teamId}`}>
                Donate
              </a>
            </div>
          ))}
          {!results.length && <p style={{ color: 'var(--muted)' }}>No fundraisers match that search yet.</p>}
        </div>
      </div>
    </div>
  );
};

export default SearchFundraisersPage;
