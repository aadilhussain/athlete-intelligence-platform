import { useMemo, useState } from 'react';
import { useMutation, useQuery, useQueryClient } from '@tanstack/react-query';
import { Bar, BarChart, CartesianGrid, ResponsiveContainer, Tooltip, XAxis, YAxis } from 'recharts';
import { createAthlete, fetchAthletes } from './api/athletes.js';

const initialForm = {
  name: '',
  sport: '',
  position: '',
  team: '',
  performance_score: 75,
};

function App() {
  const [search, setSearch] = useState('');
  const [form, setForm] = useState(initialForm);
  const queryClient = useQueryClient();

  const athletesQuery = useQuery({
    queryKey: ['athletes', search],
    queryFn: () => fetchAthletes(search),
  });

  const createMutation = useMutation({
    mutationFn: createAthlete,
    onSuccess: () => {
      setForm(initialForm);
      queryClient.invalidateQueries({ queryKey: ['athletes'] });
    },
  });

  const athletes = athletesQuery.data ?? [];
  const averageScore = useMemo(() => {
    if (athletes.length === 0) {
      return 0;
    }

    const total = athletes.reduce((sum, athlete) => sum + athlete.performance_score, 0);
    return Math.round(total / athletes.length);
  }, [athletes]);

  function updateField(field, value) {
    setForm((current) => ({
      ...current,
      [field]: field === 'performance_score' ? Number(value) : value,
    }));
  }

  function submitAthlete(event) {
    event.preventDefault();
    createMutation.mutate(form);
  }

  return (
    <main className="app-shell">
      <section className="topbar">
        <div>
          <p className="eyebrow">Athlete Intelligence</p>
          <h1>Performance command center</h1>
        </div>
        <input
          aria-label="Search athletes"
          className="search-input"
          onChange={(event) => setSearch(event.target.value)}
          placeholder="Search athletes, sports, teams"
          value={search}
        />
      </section>

      <section className="metric-grid">
        <div className="metric">
          <span>Total athletes</span>
          <strong>{athletes.length}</strong>
        </div>
        <div className="metric">
          <span>Average score</span>
          <strong>{averageScore}</strong>
        </div>
        <div className="metric">
          <span>Tracked teams</span>
          <strong>{new Set(athletes.map((athlete) => athlete.team)).size}</strong>
        </div>
      </section>

      <section className="workspace">
        <div className="panel chart-panel">
          <div className="panel-header">
            <h2>Performance scores</h2>
            <span>{athletesQuery.isFetching ? 'Syncing' : 'Live API'}</span>
          </div>
          <div className="chart-frame">
            <ResponsiveContainer width="100%" height="100%">
              <BarChart data={athletes}>
                <CartesianGrid strokeDasharray="3 3" vertical={false} />
                <XAxis dataKey="name" tickLine={false} axisLine={false} />
                <YAxis domain={[0, 100]} tickLine={false} axisLine={false} />
                <Tooltip cursor={{ fill: 'rgba(18, 24, 38, 0.06)' }} />
                <Bar dataKey="performance_score" fill="#1f7a68" radius={[4, 4, 0, 0]} />
              </BarChart>
            </ResponsiveContainer>
          </div>
        </div>

        <form className="panel athlete-form" onSubmit={submitAthlete}>
          <div className="panel-header">
            <h2>Add athlete</h2>
            <span>POST /api/athletes</span>
          </div>

          <label>
            Name
            <input value={form.name} onChange={(event) => updateField('name', event.target.value)} required />
          </label>
          <label>
            Sport
            <input value={form.sport} onChange={(event) => updateField('sport', event.target.value)} required />
          </label>
          <label>
            Position
            <input value={form.position} onChange={(event) => updateField('position', event.target.value)} required />
          </label>
          <label>
            Team
            <input value={form.team} onChange={(event) => updateField('team', event.target.value)} required />
          </label>
          <label>
            Performance score
            <input
              max="100"
              min="0"
              type="number"
              value={form.performance_score}
              onChange={(event) => updateField('performance_score', event.target.value)}
              required
            />
          </label>

          {createMutation.error ? <p className="error-text">Unable to save athlete.</p> : null}
          <button disabled={createMutation.isPending} type="submit">
            {createMutation.isPending ? 'Saving...' : 'Save athlete'}
          </button>
        </form>
      </section>

      <section className="panel">
        <div className="panel-header">
          <h2>Athlete roster</h2>
          <span>{athletes.length} visible</span>
        </div>
        <div className="table-wrap">
          <table>
            <thead>
              <tr>
                <th>Name</th>
                <th>Sport</th>
                <th>Position</th>
                <th>Team</th>
                <th>Score</th>
              </tr>
            </thead>
            <tbody>
              {athletes.map((athlete) => (
                <tr key={athlete.id}>
                  <td>{athlete.name}</td>
                  <td>{athlete.sport}</td>
                  <td>{athlete.position}</td>
                  <td>{athlete.team}</td>
                  <td>
                    <span className="score-pill">{athlete.performance_score}</span>
                  </td>
                </tr>
              ))}
            </tbody>
          </table>
        </div>
      </section>
    </main>
  );
}

export default App;
