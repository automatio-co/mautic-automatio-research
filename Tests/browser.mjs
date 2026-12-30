// Works the plugin in a real Mautic in a real browser: node browser.mjs <contact id>
import assert from "node:assert/strict";
import { mkdirSync } from "node:fs";
import { chromium } from "playwright";

const site = "http://127.0.0.1:8012";
const contact = `${site}/s/contacts/view/${process.argv[2]}`;
mkdirSync("shots", { recursive: true });
const browser = await chromium.launch();
const page = await browser.newPage({ viewport: { width: 1500, height: 950 } });
page.setDefaultTimeout(20_000);

async function signIn(on, name) {
  await on.goto(`${site}/s/login`);
  await on.fill("#username", name);
  await on.fill("#password", "Automatio-demo-1");
  await on.click("button[type=submit]");
  await on.waitForURL((url) => !url.pathname.includes("login"));
}

try {
  await signIn(page, "admin");
  const settings = async (key) => {
    await page.goto(`${site}/s/plugins`);
    await page.locator('a[href*="utomatio"]').first().click();
    await page.locator("#integration_config_apiKeys_api_key").waitFor();
    await page.locator("#integration_config_isPublished_1").evaluate((box) => box.checked || box.click());
    await page.fill("#integration_config_apiKeys_api_key", key);
  };
  await settings("wrong");
  await page.screenshot({ path: "shots/settings.png" });
  await page.click(".modal-footer .btn-save.btn-copy");
  await page.getByText("API key is not valid").first().waitFor();
  await settings("test-key");
  await page.click(".modal-footer .btn-save.btn-copy");
  await page.waitForTimeout(3000);
  await settings("");
  assert.ok(!(await page.content()).includes("test-key"), "The key is not in the page");

  await page.goto(contact);
  await page.click('a[href="#automatio-container"]');
  const desk = page.locator(".automatio-desk");
  await desk.locator("textarea").waitFor();
  await page.click(".automatio-research-take");
  assert.match(await desk.locator("textarea").inputValue(), /Bramble Heating Ltd, https:\/\/bramble-heating\.example/);
  assert.doesNotMatch(await desk.locator("textarea").inputValue(), /Mia|Kovac/);
  await desk.locator("textarea").fill("Do heat pumps work in winter? [hostile]");
  await desk.getByRole("button", { name: "Start" }).click();
  await desk.getByText("moves heat instead of making it").waitFor({ timeout: 30_000 });
  assert.equal(await page.evaluate(() => window.automatioInjected), undefined, "HTML from an answer was run");
  await page.screenshot({ path: "shots/panel.png" });
  await desk.getByRole("button", { name: "Save as a note" }).click();
  await desk.getByRole("link", { name: "Show the note" }).click();
  await page.locator("#notes-container .note-single").getByText("moves heat instead of making it").first().waitFor();
  assert.equal(await page.evaluate(() => window.automatioInjected), undefined, "HTML from an answer was run in the note");
  await page.screenshot({ path: "shots/note.png" });

  // Somebody who may not add notes gets neither the tab nor an answer, and no call works without the token.
  const guest = await (await browser.newContext()).newPage();
  await signIn(guest, "reader");
  await guest.goto(contact);
  assert.equal(await guest.locator('a[href="#automatio-container"]').count(), 0);
  const ask = (on, token) =>
    on.evaluate(
      async ([id, token]) => {
        const response = await fetch(`/s/automatio/research/${id}`, {
          method: "POST",
          headers: { "X-CSRF-Token": token ?? window.mauticAjaxCsrf },
          body: new URLSearchParams({ do: "ask", kind: "research", text: "Hello", intent: "0".repeat(32) }),
        });
        return response.status;
      },
      [process.argv[2], token]
    );
  assert.equal(await ask(guest), 403);
  assert.equal(await ask(page, "wrong"), 403);
  console.log("The plugin works in Mautic.");
} catch (error) {
  await page.screenshot({ path: "shots/failed.png" });
  throw error;
} finally {
  await browser.close();
}
