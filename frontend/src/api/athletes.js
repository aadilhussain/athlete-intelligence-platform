import axios from 'axios';

const api = axios.create({
  baseURL: import.meta.env.VITE_API_URL ?? '',
  headers: {
    Accept: 'application/json',
  },
});

export async function fetchAthletes(search = '') {
  const response = await api.get('/api/athletes', {
    params: search ? { search } : {},
  });

  return response.data.data;
}

export async function createAthlete(payload) {
  const response = await api.post('/api/athletes', payload, {
    headers: {
      'Content-Type': 'application/json',
    },
  });

  return response.data.data;
}
