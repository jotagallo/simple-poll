'use client';

import { useEffect, useMemo, useState } from 'react';
import styles from './PollClient.module.css';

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

type VoteStatus = 'idle' | 'submitting' | 'success' | 'duplicate' | 'error';

const API_BASE = process.env.NEXT_PUBLIC_API_URL || 'http://simple-poll.lndo.site/api/simple-poll';

async function fetchJson<T>(url: string, init?: RequestInit): Promise<T> {
  let res: Response;
  try {
    res = await fetch(url, {
      headers: { Accept: 'application/json', ...init?.headers },
      ...init,
    });
  } catch {
    throw Object.assign(new Error('network'), { status: 0 });
  }
  const json = await res.json() as T & { message?: string };
  if (!res.ok) {
    throw Object.assign(new Error((json as { message?: string }).message ?? `HTTP ${res.status}`), { status: res.status, json });
  }
  return json;
}

function Spinner({ size = 20 }: { size?: number }) {
  return (
    <svg
      className={styles.spinner}
      width={size}
      height={size}
      viewBox="0 0 24 24"
      fill="none"
      aria-hidden="true"
    >
      <circle cx="12" cy="12" r="10" stroke="currentColor" strokeWidth="2.5" strokeOpacity="0.2" />
      <path
        d="M12 2a10 10 0 0 1 10 10"
        stroke="currentColor"
        strokeWidth="2.5"
        strokeLinecap="round"
      />
    </svg>
  );
}

export default function PollClient() {
  const [poll, setPoll] = useState<Poll | null>(null);
  const [results, setResults] = useState<ResultsPayload | null>(null);
  const [selected, setSelected] = useState<number | null>(null);
  const [voteStatus, setVoteStatus] = useState<VoteStatus>('idle');
  const [statusMessage, setStatusMessage] = useState<string>('');
  const [loadError, setLoadError] = useState<string>('');
  const [loading, setLoading] = useState(true);
  const [resultsLoading, setResultsLoading] = useState(false);

  const loadResults = async (pollId: number) => {
    setResultsLoading(true);
    try {
      const data = await fetchJson<ResultsPayload>(`${API_BASE}/polls/${pollId}/results`);
      setResults(data);
    } catch {
      // non-fatal: results section just won't show
    } finally {
      setResultsLoading(false);
    }
  };

  useEffect(() => {
    const load = async () => {
      setLoading(true);
      setLoadError('');
      try {
        // Load the first active poll from the list
        const list = await fetchJson<{ polls: { id: number }[] }>(`${API_BASE}/polls`);
        if (!list.polls?.length) {
          setLoadError('No active polls available right now.');
          return;
        }
        const first = list.polls[0];
        const data = await fetchJson<Poll>(`${API_BASE}/polls/${first.id}`);
        setPoll(data);
        await loadResults(first.id);
      } catch (err) {
        const isOffline = (err as { status?: number }).status === 0;
        setLoadError(
          isOffline
            ? 'The system is offline. Please try again later.'
            : 'Something went wrong while loading the poll. Please try again.'
        );
      } finally {
        setLoading(false);
      }
    };
    void load();
  }, []);

  const vote = async (optionId: number) => {
    if (!poll || voteStatus === 'submitting') return;
    setSelected(optionId);
    setVoteStatus('submitting');
    setStatusMessage('');

    try {
      const data = await fetchJson<{ message: string }>(`${API_BASE}/polls/${poll.id}/vote?_format=json`, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-Voter-Token': `voter-${Date.now()}-${Math.random().toString(36).slice(2)}`,
        },
        body: JSON.stringify({ option_id: optionId }),
      });
      setVoteStatus('success');
      setStatusMessage(data.message || 'Your vote has been recorded!');
      await loadResults(poll.id);
    } catch (err: unknown) {
      const status = (err as { status?: number }).status;
      if (status === 409) {
        setVoteStatus('duplicate');
        setStatusMessage('You have already voted on this poll.');
      } else if (status === 0) {
        setVoteStatus('error');
        setStatusMessage('The system is offline. Your vote was not recorded. Please try again later.');
      } else {
        setVoteStatus('error');
        setStatusMessage('Your vote could not be submitted. Please try again.');
      }
    }
  };

  const summary = useMemo(() => results?.results ?? [], [results]);
  const totalVotes = useMemo(() => summary.reduce((s, r) => s + r.count, 0), [summary]);
  const hasVoted = voteStatus === 'success' || voteStatus === 'duplicate';

  if (loading) {
    return (
      <div className={styles.stateCard}>
        <Spinner size={28} />
        <p className={styles.stateText}>Loading poll…</p>
      </div>
    );
  }

  if (loadError) {
    return (
      <div className={`${styles.stateCard} ${styles.stateError}`}>
        <span className={styles.stateIcon}>⚠</span>
        <p className={styles.stateText}>{loadError}</p>
        <button className={styles.retryBtn} onClick={() => window.location.reload()}>
          Try again
        </button>
      </div>
    );
  }

  if (!poll) {
    return (
      <div className={styles.stateCard}>
        <span className={styles.stateIcon}>📭</span>
        <p className={styles.stateText}>No poll is available yet.</p>
      </div>
    );
  }

  return (
    <div className={styles.card}>
      {/* Question */}
      <div className={styles.questionBlock}>
        <h2 className={styles.question}>{poll.question}</h2>
        {!hasVoted && (
          <p className={styles.hint}>Select one option to cast your vote.</p>
        )}
      </div>

      {/* Options */}
      <div className={styles.options}>
        {poll.options.map((option) => {
          const result = summary.find((r) => r.id === option.id);
          const pct = result?.percentage ?? 0;
          const isChosen = selected === option.id;
          const isWinning = summary.length > 0 && result?.count === Math.max(...summary.map((r) => r.count)) && result.count > 0;

          return (
            <button
              key={option.id}
              className={[
                styles.option,
                isChosen ? styles.optionChosen : '',
                hasVoted ? styles.optionVoted : '',
              ].join(' ')}
              onClick={() => void vote(option.id)}
              disabled={voteStatus === 'submitting' || hasVoted}
              aria-pressed={isChosen}
            >
              <div className={styles.optionHeader}>
                <div className={styles.optionMeta}>
                  <span className={styles.optionTitle}>{option.title}</span>
                  {option.description ? (
                    <span className={styles.optionDesc}>{option.description}</span>
                  ) : null}
                </div>
                <div className={styles.optionRight}>
                  {voteStatus === 'submitting' && isChosen ? (
                    <Spinner size={16} />
                  ) : hasVoted ? (
                    <span className={styles.optionPct}>{pct}%</span>
                  ) : isChosen ? (
                    <span className={styles.checkmark}>✓</span>
                  ) : null}
                  {hasVoted && isWinning && (
                    <span className={styles.leadBadge}>Leading</span>
                  )}
                </div>
              </div>

              {/* Progress bar shown after voting */}
              {hasVoted && (
                <div className={styles.barTrack} aria-hidden="true">
                  <div
                    className={styles.barFill}
                    style={{ width: `${Math.max(pct, pct > 0 ? 2 : 0)}%` }}
                  />
                </div>
              )}
            </button>
          );
        })}
      </div>

      {/* Status message */}
      {statusMessage && (
        <div className={[
          styles.status,
          voteStatus === 'success' ? styles.statusSuccess : '',
          voteStatus === 'error' ? styles.statusError : '',
          voteStatus === 'duplicate' ? styles.statusWarning : '',
        ].join(' ')}>
          {voteStatus === 'success' && <span>✓</span>}
          {voteStatus === 'error' && <span>✕</span>}
          {voteStatus === 'duplicate' && <span>ℹ</span>}
          {statusMessage}
        </div>
      )}

      {/* Results summary */}
      {poll.show_results && hasVoted && summary.length > 0 && (
        <div className={styles.results} id="results">
          <div className={styles.resultsHeader}>
            <span className={styles.resultsTitle}>Live results</span>
            {resultsLoading ? <Spinner size={14} /> : (
              <span className={styles.totalVotes}>{totalVotes} vote{totalVotes !== 1 ? 's' : ''}</span>
            )}
          </div>
          <div className={styles.resultsList}>
            {[...summary].sort((a, b) => b.count - a.count).map((item) => (
              <div key={item.id} className={styles.resultRow}>
                <div className={styles.resultMeta}>
                  <span className={styles.resultLabel}>{item.title}</span>
                  <span className={styles.resultCount}>{item.count}</span>
                </div>
                <div className={styles.resultBarTrack}>
                  <div
                    className={styles.resultBarFill}
                    style={{ width: `${item.percentage}%` }}
                  />
                </div>
              </div>
            ))}
          </div>
        </div>
      )}
    </div>
  );
}

