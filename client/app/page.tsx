import PollClient from '../components/PollClient';
import styles from './page.module.css';

export default function HomePage() {
  return (
    <div className={styles.page}>
      {/* Fork-me ribbon */}
      <a
        href="https://github.com/jotagallo/simple-poll"
        target="_blank"
        rel="noopener noreferrer"
        className={styles.forkRibbon}
        aria-label="Fork me on GitHub"
      >
        Fork me on GitHub
      </a>

      <header className={styles.header}>
        <div className={styles.logo}>
          <span className={styles.logoMark}>◆</span>
          <span className={styles.logoText}>SimplePoll</span>
        </div>
        <nav className={styles.nav}>
          <a href="#poll">Vote</a>
          <a href="#results">Results</a>
        </nav>
      </header>

      <main className={styles.main}>
        <div className={styles.hero}>
          <div className={styles.badge}>Live voting</div>
          <h1 className={styles.headline}>Your opinion,<br />counted instantly.</h1>
          <p className={styles.subline}>
            Cast your vote and watch the results update in real time.
          </p>
        </div>

        <section id="poll" className={styles.pollSection}>
          <PollClient />
        </section>
      </main>

      <footer className={styles.footer}>
        <p className={styles.footerLine}>
          © {new Date().getFullYear()}{' '}
          <a href="https://jotagallo.dev/" target="_blank" rel="noopener noreferrer">
            João Otávio Gallo
          </a>
          {' · '}
          <a href="https://github.com/jotagallo/simple-poll" target="_blank" rel="noopener noreferrer">
            simple-poll
          </a>
        </p>
        <p className={styles.footerPowered}>
          Powered by{' '}
          <a href="https://www.drupal.org" target="_blank" rel="noopener noreferrer">Drupal</a>
          {' + '}
          <a href="https://nextjs.org" target="_blank" rel="noopener noreferrer">Next.js</a>
        </p>
      </footer>
    </div>
  );
}

