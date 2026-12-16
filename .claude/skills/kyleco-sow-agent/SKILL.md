---
name: "kyleco-sow-agent"
description: "Draft a Kyle & Co Statement of Work in the house format, save it to the SOW folder in Google Drive, stage the client greenlight email, then send for signature in DocuSign (Kyle first, then client). Draft only; nothing leaves Kyle & Co without an explicit go."
---

# Kyle & Co SOW agent

Input: a deal brief (client, project, scope, fee, dates, client contact). Output: a finished SOW in Google Drive, a staged greenlight email, and a DocuSign envelope ready to send. Anyone on the team gets the same document and the same steps.

Goal: reach the final version in one pass. Concise replies, no preamble, no em dashes anywhere (use commas, periods or parentheses). Never use the word "hype".

## Rules
- Nothing leaves Kyle & Co without an explicit go: no email send, no external Drive share, no DocuSign send. Stage it, show it, wait for "send" or "go".
- Never invent fees, dates, venues or attendance numbers. Anything not in the brief goes in [square brackets] for the requester to fill, and is listed in the report.
- Fees in USD. Payment terms default to due upon execution, net 15, unless the brief says otherwise.
- Keep editorial independence language in every SOW that involves content, research or events.
- Match the existing SOWs in the Drive folder before writing. Read the most recent one for the same client first and reuse its language.

## Step 0: Intake (one message)
Collect, in one AskUserQuestion or one short list, only what the brief does not answer:
1. Client legal name, client signer (name, title, email), project contact.
2. Project name and type: content (blog, write-up, research), event (dinner, lunch and learn), advisory, council underwriting, campaign.
3. Scope: deliverables, quantities, dates, who does what.
4. Fee per line item, discounts or credits from prior SOWs, payment terms, out-of-pocket expenses (travel, extraordinary costs).
5. Effective date (default today).
6. Who owns the deal at Kyle & Co (defaults to Kyle Lagunas).

## Step 1: Draft the SOW (house format)
Create a Google Doc named `Kyle Co SOW - <Client> - <Project>` in the SOW drafts folder (Drive folder id `18VxixpKG0Io4VtD0y6xzLsHsRSs2bChm`, shared drive). Structure, in this order, with these exact headings:

Letterhead: Kyle & Co, 232 Summer Street, Norwell, MA 02061, 857-241-0686 | info@kyleandco.com, www.kyleandco.com.

Heading 1: Statement of Work. Then the project name, "Prepared for: <Client>", "Prepared by: Kyle & Co", "Effective Date: <Month D, YYYY>", then:
"This Statement of Work ("SOW") is entered into by and between <Client> ("Client") and Kyle & Co ("Contractor") to define the scope, terms, and conditions of their engagement."

1. Scope of Work and Deliverables. Deliverables, focus, review rounds (default one round of client feedback on facts), editorial independence line. For events, use lettered subsections per activation (A, B, C), then Contractor/Client Responsibilities, Shared Responsibilities, Brand Placement, and the line "This engagement does not include ongoing advisory services unless explicitly stated. No specific attendance, lead, or pipeline outcomes are guaranteed."
2. Term of Agreement. Starts on execution or Effective Date, ends on completion and acceptance or a stated number of days, whichever first. Unused portions expire with the Term.
3. Assumptions and Collaboration. Client access and point of contact, delay clause ("Client delays in reviews or approvals may affect project timelines."), credits clause (standalone, or redeems credits under a named prior SOW), cross-promotion at Contractor's discretion, editorial independence.
4. Fees and Payment Terms. One line per item plus total. Events get a three-column table (Activation, What is included, Fee). State discounts and the net fee. Payment terms. Cancellation: 30 days written notice, prorated, net of non-refundable deposits.
5. Additional Services and Scope Changes. Written amendment signed by both parties.
6. Out-of-Pocket Expenses. "No out-of-pocket expenses are anticipated..." or the travel and extraordinary-expense language for events (airfare premium economy, lodging, ground, meals, invoiced at cost, due on receipt; per-attendee overage fee if applicable).
7. Intellectual Property. The four house clauses: pre-existing IP stays with each party; Contractor keeps deliverables derived from its IP; Client gets a non-exclusive, perpetual, worldwide, royalty-free license with attribution and written approval for adaptation; no removal of credits. Number the sub-clauses 7.1 to 7.4 to match the section (an older draft has them as 8.x, do not copy that).
8. Dispute Resolution. Good faith for 30 days, then confidential binding AAA arbitration in Massachusetts.
9. Governing Law and Jurisdiction. Massachusetts.
10. Completion and Acceptance. Delivered and accepted without objection within seven business days, or Term expires. Non-response within seven business days is acceptance.
Signatures and Confirmation. "IN WITNESS WHEREOF..." then two blocks: Kyle & Co (Name: Kyle Lagunas, Title: Founder & Principal) and <Client> (blank name and title). Signature and Date lines in both.
Client Billing Information. Project Contact, Accounts Payable Contact, Street Address, City State Zip, Phone, Email, PO #.

Sections 7 (IP) and the measurement/reporting section are included only when relevant: IP for content and research work, Measurement and Reporting for events and campaigns (insert it as its own numbered section before Dispute Resolution and renumber).

## Step 2: QA before anything moves
- Every fee adds up to the stated total; discount math shown.
- Dates are real and consistent across sections; no placeholder left unlisted.
- Section numbers are sequential; sub-clauses match their section.
- No em dashes. Client name spelled the same way everywhere. Defined terms "Client" and "Contractor" used consistently.
- Compare against the client's last SOW: same clauses present, same credits honored.
Report to the requester: Doc link, list of [bracketed] items, anything that departed from the brief. Share the Doc with the Kyle & Co deal owner (edit). Do not share externally.

## Step 3: Client greenlight (staged, not sent)
When the requester says the internal draft is final:
1. Draft a Gmail (create_draft, never send) from the requester to the client project contact. Subject: `Kyle & Co SOW: <Client> <Project>`. Two short paragraphs: one line on scope, one line on fee and term, a link to the Doc, and a request for a "good to go" reply or edits by a date. Plain language, no em dashes.
2. Share the Doc with the client contact as commenter only when the requester says "share".
3. Stop. Wait for "send".
4. If the client returns edits (comments, a redlined docx, or an email), apply them in the Doc, flag any that change fee, term, IP or liability for Kyle's decision, and repeat this step until the client confirms.

## Step 4: Signature (DocuSign, staged then sent on "go")
DocuSign account: Kyle & Co, account id `a0274c94-51a6-42f5-a417-b355ba8aa95a`, base https://na4.docusign.net.
1. Export the final Doc to PDF (Drive export, mimeType application/pdf). If the connector cannot pass the file bytes, ask the requester to download the PDF from the Doc and drop it in the chat.
2. Build the envelope with createEnvelopeWithDocuments, status "created" (a draft): document = the PDF; subject `Kyle & Co SOW: <Client> <Project>`; short message "Please review and sign the attached Statement of Work."
   Recipients, in this order:
   - Signer, routing order 1: Kyle Lagunas, Founder & Principal (Kyle's DocuSign email, confirm once with Brandice and record it here).
   - Signer, routing order 2: the client signer from intake.
   - Carbon copies: Debbie@kyleandco.com and rita@kyleandco.com (they receive the completed copy).
   Place signature, name, title and date tabs on the Signatures and Confirmation page for each signer (anchor on "Signature:", "Name:", "Title:", "Date:" within each party's block).
3. Show the envelope summary (document name, subject, signers in order, CCs). Wait for "go". On "go", send the envelope (status "sent") and report the envelope id.
4. When the envelope completes, download the signed PDF and save it to the signed SOW folder (Drive folder id `1oGt9jIX1NWd8XPFZWWC-4x2XdvjEi-pk`) named `Kyle Co SOW - <Client> - <Project> (Signed).pdf`. Report the link.

## Known facts
- SOW drafts live as Google Docs in Drive folder `18VxixpKG0Io4VtD0y6xzLsHsRSs2bChm`; signed and client-paper PDFs in `1oGt9jIX1NWd8XPFZWWC-4x2XdvjEi-pk`.
- Reference SOWs: Metaview Dinners and Activations Fall 2026 (events, multi-activation table, travel and overage clauses) and Cornerstone OnDemand Market Moment Write-Up (content, IP clauses).
- Some clients send their own paper (Cornerstone sends TBR SOWs with legal edits). In that case skip Step 1 and run Steps 2 to 4 on their document, flagging every clause that differs from the house terms.
- Older letterhead shows phone 617-710-0082; current letterhead uses 857-241-0686.
