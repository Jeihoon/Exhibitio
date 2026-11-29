const target = process.env.EXHIBITIO_BASE_URL;
const error = 'Set EXHIBITIO_BASE_URL to a valid HTTP or HTTPS site origin, such as https://your-local-site.local.';
let baseURL;
try {
  if (!target || !/^https?:\/\/[^/\s\\?#]+\/?$/i.test(target)) throw new Error(error);
  const url = new URL(target);
  if (!['http:', 'https:'].includes(url.protocol) || !url.hostname ||
      url.username || url.password || url.pathname !== '/' || url.search || url.hash) throw new Error(error);
  baseURL = url.origin;
} catch {
  throw new Error(error);
}

const { defineConfig, devices } = require('@playwright/test');

const desktopViewports = [
  [1920, 1080],
  [1440, 900],
  [1280, 800],
  [1024, 768],
  [768, 1024],
];

const mobileViewports = [
  [390, 844],
  [360, 800],
];

const desktopProjects = desktopViewports.map(([width, height]) => ({
  name: `chromium-desktop-${width}x${height}`,
  use: {
    ...devices['Desktop Chrome'],
    browserName: 'chromium',
    viewport: { width, height },
  },
}));

const mobileProjects = mobileViewports.map(([width, height]) => ({
  name: `chromium-mobile-${width}x${height}`,
  use: {
    ...devices['Pixel 7'],
    browserName: 'chromium',
    viewport: { width, height },
    screen: { width, height },
  },
}));

module.exports = defineConfig({
  testDir: './tests/e2e',
  outputDir: './test-results',
  timeout: 45_000,
  workers: 1,
  retries: 0,
  reporter: [
    ['list'],
    ['html', { outputFolder: 'playwright-report', open: 'never' }],
  ],
  use: {
    baseURL,
    headless: true,
    ignoreHTTPSErrors: false,
    launchOptions: { chromiumSandbox: true },
    screenshot: 'only-on-failure',
    trace: 'retain-on-failure',
  },
  projects: [...desktopProjects, ...mobileProjects],
});
