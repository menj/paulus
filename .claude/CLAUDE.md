# Working on this repository

Read `.claude/FARUQI.md` first. It sets out the Faruqian core, al-tawḥīd as Ismāʿīl Rājī al-Fārūqī expounded it in *Al Tawhid: Its Implications for Thought and Life*, which runs through the themes and content of this site and its eight sister sites. Do not deviate from it.

## Owner decisions

- The horned illustrations of Paul (`paul-horned-*`, with the decayed saint, the dunce and the BASTARD cap) stay. The owner decided on 2026-10-29 to keep them after weighing them against `FARUQI.md`. Do not remove, replace or soften them, and do not raise the question again unless the owner does.
- The Journal entry "The three wishes" (`the-three-wishes`, a joke the owner supplied about a judge, Jesus, Paul and a Muslim) stays, with the two links to it on the words "some explaining to do" in "Paul and the return that never came" and "The failed prophet". The owner decided on 2026-11-19 to publish it, when `FARUQI.md` still ruled out mockery; the owner had that rule removed on 2026-12-24. Do not remove, replace or soften it, and do not raise the question again unless the owner does.
- Every page title reads `<page title, keyword or description> | <site name>` and stays under 60 characters. The theme builds it in `paulus_seo_title()` (`inc/seo.php`) and holds it to `PAULUS_TITLE_MAX`, 50, the stricter limit in force; with " | Apostle of Doom" that leaves 32 characters for a page's `seo_title` in `content/manifest.json`. Any new page, article or section gets a `seo_title` within that, and a changed one is checked before it is committed. The owner set this rule on 2026-10-31.
- Never concede any point to the Islamophobes or critics of Islam. This is a hard rule that must never be violated. The owner set it on 2026-11-30.
- BCE and CE are used only where the context requires them: a BCE date, a span that crosses from BCE to CE, or a bare year that could be mistaken for something else. They are not written after years whose era is plain from the text, and never after a modern year. The owner set this rule on 2026-11-30.
- The Qurʾān is always quoted in English from the translation of Abdullah Yusuf Ali, and from no other. Use the wording the later editions print, with "Allah" for "God" and "messenger" for "apostle". Common online copies wrongly read "One Allah" or "one Allah" in verses such as 5:73, 9:31, 18:110 and 4:171; the printed text is "One God". They also read "another's burdens" in 35:18, where print has "another's burden". Check a new quotation against a scan of a printed edition. The owner set this rule on 2026-12-24.
- Islamic sources, those on the Sīrah above all, are taken from al-Maktabah al-Shāmilah (https://shamela.ws): read there in Arabic, and cited with the edition, volume, page and the address of the page. The owner set this rule on 2026-12-24.

Keep the five base documents to `.claude/skills/theme-docs/SKILL.md` whenever a change affects what they describe.
