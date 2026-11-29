import { expect, test } from '@playwright/test';

test('root is served by the standalone Symfony application', async ({ page }) => {
  const response = await page.goto('/');
  expect(response?.status()).toBe(200);
  expect(response?.headers()['content-type']).toContain('application/json');
  await expect(page.locator('body')).toContainText('locator-sketch30');
});

test('canonical and compatibility routes have identical safe responses', async ({ request }) => {
  for (const prefix of ['/location', '/locator']) {
    const empty = await request.get(prefix + '/address/suggest');
    expect(empty.status()).toBe(200);
    expect(await empty.json()).toEqual({ items: [] });
    const invalid = await request.get(prefix + '/address/reverse?lat=invalid&lon=1');
    expect(invalid.status()).toBe(400);
    expect(await invalid.json()).toEqual({ error: 'lat/lon must be numeric' });
  }
});

test('unconfigured governance is denied and missing route is not a fixture', async ({ request }) => {
  const governance = await request.get('/location/governance');
  expect(governance.status()).toBe(401);
  expect(await governance.json()).toEqual({ error: 'unauthorized' });
  const missing = await request.get('/locating-browser-missing-route');
  expect(missing.status()).toBe(404);
});
