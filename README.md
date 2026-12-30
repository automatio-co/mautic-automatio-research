# Automatio Research for Mautic

Ask a question next to a contact. An AI agent looks it up on the web and answers with its sources. One click keeps the answer as a note of the contact.

![The answer, saved as a note](docs/note.png)

## What it does

- **Ask a question.** For example: `What does this company sell, in which countries, and what did it announce this year?` The agent opens real web pages, so an answer takes from half a minute to a few minutes. You can go on working in the meantime.
- **Add the company** puts the name, website and place of the contact's company into the question, so that you can read and change it first. Nothing about the person is added.
- **Read a page.** Paste an address and get its text.
- **Save as a note.** The answer becomes a note of the contact, in your name.

![The question in the tab "Web research"](docs/answer.png)

## Install

You need Mautic 7 and PHP 8.2 or newer.

1. With Composer, in the folder of Mautic: `composer require automatio/mautic-automatio-research`. Or download the ZIP of the [latest release](https://github.com/automatio-co/mautic-automatio-research/releases) and unpack it in the folder `plugins`. The new folder is named `AutomatioResearchBundle`.
2. Run `php bin/console cache:clear`, then open Settings > Plugins and click "Install/Upgrade Plugins".
3. Make an account at https://automatio.ai (free to start with 1,000 credits, no card) and [make an API key](https://automatio.ai/integrations?tab=api-keys). Tick "Agent runs", limit the key to "Web & SEO" and "Browser", and set a spend budget.
4. Open "Automatio Research" in Settings > Plugins, switch it on and paste the key. Mautic checks it when you save.

Contacts now have the tab "Web research".

## What is sent

Only the text you write in the box. Nothing of the contact is sent unless you put it there. It goes to Automatio, an outside service ([privacy](https://automatio.ai/privacy)). Mautic stores the key encrypted, and it never reaches the browser.

Each question uses credits of the Automatio account the key belongs to. The panel shows how many.

Only somebody who may see the contact and add notes gets the tab, and only the person who asked can read and save the answer.

## Tests

[CI](.github/workflows/ci.yml) installs Mautic with the plugin and works it in a real browser.

The folder `lib` holds [automatio-php](https://github.com/automatio-co/automatio-php), the PHP client.

Help: support@automatio.ai or an [issue](https://github.com/automatio-co/mautic-automatio-research/issues). Licence: MIT.
