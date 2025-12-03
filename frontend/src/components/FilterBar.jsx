const FilterBar = ({ value, onChange, placeholder }) => (
  <input
    className="input"
    placeholder={placeholder || 'Filter...'}
    value={value}
    onChange={(e) => onChange(e.target.value)}
  />
);

export default FilterBar;
