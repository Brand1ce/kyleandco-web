---
name: "kyleco-blog-publisher"
description: "Publish a Kyle & Co blog post to WordPress from a finished Google Doc: SEO/GEO fields, tags, author, hero image, UTM CTA, QA, draft staging, then publish only on Brandice's go."
---

# Kyle & Co blog publisher

Input: a Google Doc with edits accepted, plus the author and pillar. Output: a WordPress DRAFT that is complete and previewable. Publishing happens only when Brandice says publish and confirms a recent backup (UpdraftPlus is installed).

## Preflight (read before touching WordPress)
This file is the approved workflow for every Kyle & Co blog post, whoever asks (Brandice, Kyle, Shamelle, or anyone in the shared Claude Project). There is no shorter path. Before building:
1. Confirm you are working from this file. If it was not loaded as a skill, read it from the Project knowledge file "kyleco-blog-publisher.md". If you cannot find it, stop and say so instead of improvising.
2. Load the WPVibe skill "elementor" (load_skill name "elementor") so the save path below is current.
3. Read one recent approved post as the reference and copy its shape: post 8008 ("Motion isn't Momentum"). It has the .kco-post body, the Elementor envelope, SEO fields, featured image, tags and the author card.
4. A draft is not done until the QA table in step 11 reads back clean. "Draft saved" with empty SEO fields, no featured image, or no Elementor envelope is a failed run. Say so in the report and fix it before reporting.

## Rules
- The author's text is final. Their punctuation stays, including em and en dashes (Kyle uses them on purpose). Fix only mechanical typos and list every fix. Never change meaning, never flag the dashes. The no-em-dash rule applies only to copy the agent writes itself: alt text, captions, SEO fields, excerpt, CTA, image text. Never use the word "hype" in that copy.
- Never publish without an explicit go. Never edit live posts without being asked.
- Do not ask Brandice for anything the tools can do. Her only manual steps are preview review and the publish go.

## Steps
1. Intake: read the doc. If suggestions or strikethrough text remain, stop and report. Flag typos fixed.
2. SEO and GEO package: focus keyphrase; SEO title (60 chars or fewer, ends with "| Kyle & Co"); meta description (155 or fewer); root-level keyword slug; GEO excerpt (2 sentences, answer-first); one citation-bait stat block if the post has a real number (use only numbers in the source); canonical tag for any sponsor cross-post.
3. Categories: Thought Leadership (57) plus AI (29) for council posts. Others: Tech Analysis, Industry News, Research, Podcast, Company News, AI Literacy & Education.
4. TAGS (required, never leave empty): 5 to 8 tags. Reuse existing tags first (list /wp/v2/tags, match by name) and apply by ID. Always include Human-Centric AI Council (79) on council posts and AI in HR (8) unless clearly off topic. Add topic tags from the post (for example AI governance 125, responsible AI 12, AI value realization 140, AI implementation 127). Create a new tag only if nothing fits, in the site's existing style. QA fails if tags are missing.
5. Author: use the real WordPress user for the author (Kate Warman 14, Daniel Morales 15, Bruce Nichols 16, Matt Charney 10, Jake Paul 12, Emily Wares 11, Kyle Lagunas 1). If none exists, ask once for the person's email and create an Author-role user. Never leave Brandice as author. Set the media-library hero to the same author.
6. Design step, in Claude Design (required, never PIL or a hand-drawn PNG):
   a. Write a one-line art-direction brief (headline, one visual idea, pillar).
   b. Create a canvas from the Design artifact type, titled "Featured image: <short title>". Use the Kyle & Co Design System (https://claude.ai/artifact/5gVo6N1vwVRQxn4q7qWNXo, the pinned org default): read its README guardrails and tokens.json, install the tokens into the canvas.
   c. One 1200x630 artboard in the house featured-image layout (Brandice chose this over the design system's label and italic rules; it matches the Dec 2026 posts, so keep it until she changes it). Navy #273752 ground. Cream #FDECCD vertical band, 72px, on the right edge with a vertical tracked label "KYLEANDCO.COM · <series>" in navy. Top-left eyebrow: tracked uppercase Roboto Medium 15px in lilac #9D92AD (event or series). Headline: Fraunces, first line SemiBold ivory, second line Regular italic lilac, 84px, stacked. A 3px lilac rule, 420px. Subline: Fraunces SemiBold 30px ivory, max 640px (the post's full title or subtitle). Bottom-left author block: 64px circular headshot (assets/img/people/<name>.png), name in Fraunces SemiBold 22px, role in Roboto 15px lilac-300 #C1BACD. Partner post: "IN PARTNERSHIP WITH" tracked 12px lilac over the partner logo in ivory (assets/img/logos/<partner>.svg, fills set to #F7F1EA as fill attributes, since the canvas strips style tags). Bottom-right: the logo FILE assets/img/logo-primary-negative.svg with fill attributes set to ivory, 86px wide, 112px from the right. A large ampersand watermark bleeding off the bottom-right behind the logo: the brand glyph FILE assets/img/icon-ampersand.svg with its path fill set to #2F4262, about 560px wide. Never a typed "&" in any font. No illustration, no stock art, no em dashes. Never type "Kyle & Co" as text.
   d. Get the PNG. In Claude Code: render the artboard body with Playwright chromium at 1200x630 (Google Fonts css2 link for Fraunces and Roboto, wait for fonts) to featured.png, then look at it. In the claude.ai Project (no local browser): send the canvas link, ask the requester to use Share > Export > PNG and drop the file into the chat, then continue.
   e. Reference run: canvas https://claude.ai/artifact/DKS4bHDum9qDmpASRstKhi and blog-assets/talent-leaders-no-it-depends/featured.png (post 8061).
   Hero alt text describes the image and ties to the topic. Body diagrams follow the same design rules.
   f. Ampersand check, every image: the only ampersand allowed in any graphic is the brand glyph file assets/img/icon-ampersand.svg or the one inside the logo file. If an "&" was typed in any display font (headline, watermark, source line), the image fails. The one exception is the small Roboto role line "Founder & Principal Analyst" under the headshot, which matches the approved reference. Write "Kyle and Co" or "our analysis" instead of typing "Kyle & Co" in a graphic. Post 8084 (Dec 17, 2026) shipped with a Fraunces "&" watermark; that is the failure this step catches.
   g. Featured image is 1200x630 only. Never square, never 1600x1600.
   h. Inline graphics (tables, stat cards) are read inside the 760px post column, so design them AT that width: an HTML artboard 760px wide, type no smaller than 13px (sources) and 15px (labels), body text 16px, stat numerals 60px or larger, then render at device scale 2 (1520px wide PNG). A 1600px-wide graphic with 14px type shrinks to about 6px on the page and cannot be read; post 8084 shipped that way. Keep tables to four columns at most; stack rows as cards rather than adding columns. Put the full source list in the figcaption, keep only a short source line in the image.
   i. Legibility check before upload: open the rendered PNG scaled to 760px wide (sips -Z 760 copy.png) and look at it. If any text is hard to read at that size, enlarge the type or cut words, then re-render.
   j. Local render path (Claude Code, no Playwright needed): write the artboard as HTML with the Google Fonts css2 link, inline the logo and ampersand SVGs with fill attributes set, then run Google Chrome headless: `"/Applications/Google Chrome.app/Contents/MacOS/Google Chrome" --headless=new --hide-scrollbars --force-device-scale-factor=2 --virtual-time-budget=8000 --window-size=<w>,<h> --screenshot=out.png file.html`. Get <h> by having the page write its content height into a data attribute and reading it with --dump-dom.
7. Image hosting: WordPress can only fetch images from a public URL. Commit images under blog-assets/<slug>/ on a branch of Brand1ce/kyleandco-web and open an image-only pull request. Brandice has allowed me to merge image-only pull requests myself: confirm the PR contains only image files, merge it, wait for the image URL to return 200, then upload_media. Never merge a PR that touches anything else.
8. Build the draft in two writes. Both are required.
   a. Core post, rest_api_write POST /wp/v2/posts: title, slug, status draft, categories, tags, author, excerpt, content, and meta {"jetpack_seo_html_title": "<SEO title>", "advanced_seo_description": "<meta description>"}. Content is one wp:html block: compact .kco-post CSS plus the body. Do NOT include a title, date or byline in the body: the Elementor Single Post template already prints category, publish date (so the date is the go-live date), author and the title. Include the hero image, pull quote, CTA callout and author card. The CSS selector that whitens the page background must use the new post's id (body.postid-<id>), so write the content after you know the id, or update it in step 8b.
   b. Elementor envelope, rest_api_write POST /wpvibe/v1/elementor/save-page with {"id": <post id>, "post_type": "post", "template_type": "wp-post", "data": [ {"id": "<8 hex>", "elType": "container", "settings": [], "elements": [ {"id": "<8 hex>", "elType": "widget", "widgetType": "text-editor", "settings": {"editor": "<the same wp:html block>"}, "elements": []} ], "isInner": false} ]}. This is what makes the post render inside the Elementor Single Post template with the house styling. Never write the _elementor_* meta keys by hand; save-page regenerates the CSS and clears the cache. Read back /wp/v2/posts/<id>?context=edit and confirm meta._elementor_edit_mode is "builder" and meta._elementor_data contains "kco-post". If save-page returns warnings, list them in the report.
9. Media fields: SEO file title, alt text, caption, description, slug, author. Set as featured image on the post.
10. CTA on every council post: two buttons. Join the Council goes to https://kyleandco.com/aicouncil/?utm_source=blog&utm_medium=cta_button&utm_campaign=<slug_with_underscores>&utm_content=join#join and Underwrite the Council goes to the same URL with utm_content=underwrite#underwriters.
11. QA before reporting. Read the post back with GET /wp/v2/posts/<id>?context=edit and fill this table in the report, one line per row, PASS or FAIL with the value:
   - status = draft
   - slug: root-level keyword slug
   - author: the real author's user id, never Brandice
   - categories: set and correct for the pillar
   - tags: 5 to 8 ids, never empty
   - excerpt.raw: 2 sentence GEO excerpt
   - meta.jetpack_seo_html_title: 60 chars or fewer, ends with "| Kyle & Co"
   - meta.advanced_seo_description: 155 chars or fewer
   - featured_media: not 0, and the media item has alt text, caption, description and the same author
   - meta._elementor_edit_mode = builder and meta._elementor_template_type = wp-post
   - meta._elementor_data contains the .kco-post body (same as content.raw)
   - content: title appears once (from the template, not the body); hero image, pull quote, CTA callout (div.callout wrapping the text and the .btn) and author card (div.author-card wrapping the headshot and a div with .who, .role, .abio) present. Bare <img> plus <p class="who"> without the wrapper is a FAIL: it renders as a loose photo and paragraphs. Check post_content and _elementor_data both, they can drift.
   - images: featured 1200x630; no typed ampersand in any image; inline graphics legible at 760px wide (step 6h and 6i)
   - links: every kyleandco.com link carries utm_source=blog and utm_medium=inline_link or cta_button, utm_campaign=<slug_with_underscores>
   - copy: author's text unchanged apart from the listed typo fixes; agent-written fields (alt, captions, SEO, excerpt, CTA, images) carry no em dashes and no "hype"; every stat traced to the source doc
   - open items: remaining diagram placeholders listed
   Any FAIL means the draft is not done. Fix it, read back again, then report.
12. Report to Brandice: preview link (kyleandco.com/?p=<id>&preview=true), what was fixed, what is open. Keep it short.
13. On "publish": confirm a recent backup, set status publish, verify the live URL, then log it on the monday.com Content Calendar and hand off to the kyleco-content-repurposer with a handoff update on the item (live URL, author, hero image, key stat, cleared stats). Do not draft the LinkedIn promo posts yourself.

## Reporting to demand gen
The kyleco-demand-gen-agent manages this lane. At the start of every run, check the Content Calendar for briefs from it and follow them over your own priorities. At the end of every run, post an update on the monday.com item starting with "STATUS:" with: done, late, blocked on (Brandice, Kyle or Shamelle), and decisions needed. SEO/GEO changes demand gen recommends are executed here, as drafts only.

## Known facts
- Dec 16, 2026: a draft made from the shared Project without this skill (post 8061) shipped with no Elementor envelope, no featured image and empty SEO fields. The published post 8040 (Dec 8) also has no tags and no Elementor envelope. Both are the failure mode this file prevents; flag any post that looks like that.
- Site connects through WPVibe. Theme Astra with an Elementor Single Post template (title, post-info, author-box, content). Plugins include Jetpack, Wordfence, LiteSpeed Cache, Redirection, MailerLite forms.
- Focus keyphrase is not exposed through REST. Report it in the package for manual entry until a field is found.
- One existing tag (ID 161) has a corrupted name from a paste error. Flag it, do not fix unasked.
- The deploy workflow publishes the site repo on merge to main, so repo changes beyond images always need Brandice's review.