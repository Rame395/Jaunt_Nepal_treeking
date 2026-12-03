import { useState } from 'react';
import { useNavigate } from 'react-router-dom';

export default function TripSearch() {
  const navigate = useNavigate();
  const [f, setF] = useState({ destination: '', activity: '', duration: '' });
  const set = (k) => (e) => setF({ ...f, [k]: e.target.value });

  const submit = (e) => {
    e.preventDefault();
    const params = new URLSearchParams(Object.entries(f).filter(([, v]) => v));
    navigate({ pathname: '/trekking', search: params.toString() });
  };

  return (
    <section className="trip-search-section">
      <div className="container">
        <div className="trip-search-box">
          <div className="search-intro">
            <i className="fa-solid fa-mountain-sun search-intro-icon" aria-hidden="true" />
            <div>
              <h2>Find Your Next Adventure</h2>
              <p>Discover the perfect trip for your next journey.</p>
            </div>
          </div>

          <form className="trip-search-form" onSubmit={submit}>
            <div className="search-field">
              <label htmlFor="destination"><i className="fa-solid fa-location-dot" aria-hidden="true" /> Destination</label>
              <select className="form-select" id="destination" value={f.destination} onChange={set('destination')}>
                <option value="">All Destinations</option>
                <option value="nepal">Nepal</option>
                <option value="bhutan">Bhutan</option>
                <option value="tibet">Tibet</option>
              </select>
            </div>

            <div className="search-field">
              <label htmlFor="activity"><i className="fa-solid fa-person-hiking" aria-hidden="true" /> Activity</label>
              <select className="form-select" id="activity" value={f.activity} onChange={set('activity')}>
                <option value="">All Activities</option>
                <option value="trekking">Trekking</option>
                <option value="tour">Tours</option>
                <option value="hiking">Hiking</option>
                <option value="safari">Jungle Safari</option>
              </select>
            </div>

            <div className="search-field">
              <label htmlFor="duration"><i className="fa-regular fa-calendar" aria-hidden="true" /> Duration</label>
              <select className="form-select" id="duration" value={f.duration} onChange={set('duration')}>
                <option value="">Any Duration</option>
                <option value="1-5">1 - 5 Days</option>
                <option value="6-10">6 - 10 Days</option>
                <option value="11-15">11 - 15 Days</option>
                <option value="16+">16+ Days</option>
              </select>
            </div>

            <button type="submit" className="btn btn-brand search-btn">
              Find Trips <i className="fa-solid fa-magnifying-glass ms-1" aria-hidden="true" />
            </button>
          </form>
        </div>
      </div>
    </section>
  );
}
