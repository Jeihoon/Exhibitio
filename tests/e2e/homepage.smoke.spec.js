const { test, expect } = require('@playwright/test');

const assetTypes = new Set([
  'stylesheet', 'script', 'image', 'font', 'media', 'manifest',
]);

test('homepage renders without runtime errors or horizontal overflow', async (
  { page, baseURL },
  testInfo,
) => {
  const origin = new URL(baseURL).origin;
  const diagnostics = {
    status: null,
    title: null,
    overflow: null,
    pageErrors: [],
    consoleErrors: [],
    networkErrors: [],
  };

  function sourceDetails(value) {
    try {
      const url = new URL(value);
      if (url.protocol === 'http:' || url.protocol === 'https:') {
        return {
          party: url.origin === origin ? 'first-party' : 'third-party',
          url: url.origin + url.pathname,
        };
      }
    } catch {
      // Browser messages do not always include a source URL.
    }
    return { party: 'unknown', url: null };
  }

  function recordNetworkError(request, error) {
    diagnostics.networkErrors.push({
      ...sourceDetails(request.url()),
      resourceType: request.resourceType(),
      error,
    });
  }

  page.on('pageerror', error => diagnostics.pageErrors.push(error.message));
  page.on('console', message => {
    if (message.type() === 'error') {
      diagnostics.consoleErrors.push({
        ...sourceDetails(message.location().url),
        text: message.text(),
      });
    }
  });
  page.on('requestfailed', request => {
    recordNetworkError(request, request.failure()?.errorText);
  });
  page.on('response', response => {
    if (response.status() >= 400) {
      recordNetworkError(response.request(), response.status());
    }
  });

  try {
    const response = await page.goto('/', { waitUntil: 'load' });
    diagnostics.status = response?.status() ?? null;
    diagnostics.title = await page.title();
    diagnostics.overflow = await page.evaluate(() => {
      const root = document.documentElement;
      return Math.max(root.scrollWidth, document.body.scrollWidth)
        - root.clientWidth;
    });

    await page.screenshot({ path: testInfo.outputPath('homepage.png') });

    expect(response, 'Homepage navigation returned a response').not.toBeNull();
    expect(diagnostics.status, 'Homepage HTTP status').toBe(200);
    expect(new URL(page.url()).origin, 'Final page origin').toBe(origin);
    await expect(page).toHaveTitle(/\S/);
    await expect(page.locator('header#site-header')).toBeVisible();
    await expect(page.locator('main#primary')).toBeVisible();
    await expect(page.locator('footer.site-footer')).toBeVisible();

    const failedAssets = diagnostics.networkErrors.filter(
      error => error.party === 'first-party' && assetTypes.has(error.resourceType),
    );
    expect.soft(diagnostics.overflow, 'Horizontal overflow in CSS pixels')
      .toBeLessThanOrEqual(1);
    expect.soft(diagnostics.pageErrors, 'Uncaught page JavaScript exceptions')
      .toEqual([]);
    expect(failedAssets, 'Failed same-origin asset requests').toEqual([]);
  } finally {
    await testInfo.attach('homepage-diagnostics', {
      body: JSON.stringify(diagnostics, null, 2),
      contentType: 'application/json',
    });
  }
});
