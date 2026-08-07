import PollClient from '../components/PollClient';

export default function HomePage() {
  return (
    <main className="min-h-screen bg-slate-950 text-slate-100">
      <div className="mx-auto flex max-w-5xl flex-col gap-8 px-6 py-20">
        <header className="space-y-3">
          <p className="text-sm uppercase tracking-[0.3em] text-cyan-400">Headless Poll</p>
          <h1 className="text-4xl font-semibold sm:text-5xl">A modern, language-aware voting experience</h1>
          <p className="max-w-2xl text-lg text-slate-400">
            This client reads poll content from Drupal, lets users vote once, and shows the latest results in real time.
          </p>
        </header>
        <PollClient />
      </div>
    </main>
  );
}
