'use client';

import { useEffect, useMemo, useState } from 'react';

type PollOption = {
  id: number;
  title: string;
  description?: string | null;
  image?: string | null;
};

type Poll = {
  id: number;
  question: string;
  show_results: boolean;
  options: PollOption[];
};

type ResultItem = {
  id: number;
  title: string;
  count: number;
  percentage: number;
};

type ResultsPayload = {
  poll_id: number;
  results: ResultItem[];
};

const API_BASE = process.env.NEXT_PUBLIC_API_URL || 'http://simple-poll.lndo.site/api/simple-poll';

export default function PollClient() {
  const [poll, setPoll] = useState<Poll | null>(null);
  const [results, setResults] = useState<ResultsPayload | null>(null);
  const [selected, setSelected] = useState<number | null>(null);
  const [message, setMessage] = useState<string>('');
  const [loading, setLoading] = useState(true);

  useEffect(() => {
    const loadPoll = async () => {
      const response = await fetch(`${API_BASE}/polls/1`, {
        headers: { Accept: 'application/json' },
      });
      const data = await response.json();
      setPoll(data);
      setLoading(false);
    };

    void loadPoll();
  }, []);

  useEffect(() => {
    if (!poll) return;
    const loadResults = async () => {
      const response = await fetch(`${API_BASE}/polls/${poll.id}/results`, {
        headers: { Accept: 'application/json' },
      });
      const data = await response.json();
      setResults(data);
    };

    void loadResults();
  }, [poll]);

  const vote = async (optionId: number) => {
    setSelected(optionId);
    setMessage('Submitting your vote…');

    const response = await fetch(`${API_BASE}/polls/${poll?.id}/vote`, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        Accept: 'application/json',
        'X-Voter-Token': `demo-${Date.now()}`,
      },
      body: JSON.stringify({ option_id: optionId }),
    });

    const data = await response.json();
    setMessage(data.message || 'Vote submitted.');

    if (response.ok) {
      const resultsResponse = await fetch(`${API_BASE}/polls/${poll?.id}/results`, {
        headers: { Accept: 'application/json' },
      });
      const resultsData = await resultsResponse.json();
      setResults(resultsData);
    }
  };

  const summary = useMemo(() => {
    if (!results) return [];
    return results.results;
  }, [results]);

  if (loading) {
    return <div className="rounded-3xl border border-white/10 bg-white/5 p-8">Loading poll…</div>;
  }

  if (!poll) {
    return <div className="rounded-3xl border border-white/10 bg-white/5 p-8">No poll is available yet.</div>;
  }

  return (
    <section className="rounded-3xl border border-white/10 bg-white/5 p-8 shadow-2xl shadow-cyan-950/20 backdrop-blur">
      <div className="flex flex-col gap-6">
        <div>
          <h2 className="text-2xl font-semibold">{poll.question}</h2>
          <p className="mt-2 text-sm text-slate-400">Choose one option below.</p>
        </div>

        <div className="grid gap-3">
          {poll.options.map((option) => (
            <button
              key={option.id}
              className={`rounded-2xl border px-4 py-3 text-left transition ${selected === option.id ? 'border-cyan-400 bg-cyan-500/20' : 'border-white/10 bg-slate-900/60 hover:bg-slate-800'}`}
              onClick={() => void vote(option.id)}
            >
              <div className="font-medium">{option.title}</div>
              {option.description ? <div className="mt-1 text-sm text-slate-400">{option.description}</div> : null}
            </button>
          ))}
        </div>

        {message ? <p className="text-sm text-cyan-300">{message}</p> : null}

        {poll.show_results && summary.length > 0 ? (
          <div className="rounded-2xl border border-white/10 bg-slate-900/70 p-4">
            <h3 className="mb-3 text-lg font-medium">Live results</h3>
            <div className="space-y-3">
              {summary.map((item) => (
                <div key={item.id}>
                  <div className="mb-1 flex items-center justify-between text-sm">
                    <span>{item.title}</span>
                    <span>{item.count} votes · {item.percentage}%</span>
                  </div>
                  <div className="h-2 overflow-hidden rounded-full bg-slate-800">
                    <div className="h-full rounded-full bg-cyan-400" style={{ width: `${Math.max(item.percentage, 4)}%` }} />
                  </div>
                </div>
              ))}
            </div>
          </div>
        ) : null}
      </div>
    </section>
  );
}
