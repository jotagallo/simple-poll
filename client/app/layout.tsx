import type { Metadata } from 'next';
import './globals.css';

export const metadata: Metadata = {
  title: 'SimplePoll — Real-time voting',
  description: 'A modern, real-time polling experience powered by Drupal 11 and Next.js',
};

export default function RootLayout({ children }: { children: React.ReactNode }) {
  return (
    <html lang="en">
      <body>{children}</body>
    </html>
  );
}

