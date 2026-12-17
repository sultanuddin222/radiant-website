# Radiant Healthcare – Business Email Templates

Three sample designs, all email-safe HTML (table layout, inline CSS, 600px wide, mobile-friendly, Arial fallback font).

| File | Style | Best for |
|---|---|---|
| `01-classic-letterhead.html` | White letterhead, logo + contact top, global consultation panel above footer | Formal letters, proposals, follow-ups |
| `02-modern-image-banner.html` | Navy header, global consultation map as banner, teal "Schedule a Consultation" button | Introductions, announcements, outreach |
| `03-executive-signature.html` | Plain email + rich signature (full credentials, logo, contact icons, map strip) | Everyday email |
| `radiant-email-signature.html` | Signature only, PNG icons loaded from the website (**recommended**) | Gmail, Outlook, Apple Mail; needs the 4 PNG icons uploaded (Step 1.2) |
| `radiant-email-signature-text-icons.html` | Signature only, icons are text symbols (☎ ✉ 🌐 ⚲) in teal | Works right away with no uploads. Look varies slightly by device; Gmail may show the globe as a colour emoji |
| `radiant-email-signature-inline-svg.html` | Signature only, icons embedded as inline SVG | Apple Mail / iPhone Mail only. **Gmail and Outlook remove inline SVG**, so the icons disappear there |

`*-preview.png` = how each looks. `global-consultation.jpg` = the client's map, cleaned up (black edges and duplicate logo removed) and sized to 1200px.

## Step 1 – Before use
1. The infographic image is loaded from `https://dev2.radconsultgrp.com/wp-content/uploads/2026/11/infographics.png`.
   If that file moves or is renamed, find/replace the URL in the three HTML files.
2. **Upload the 4 contact icons** in `icons/` (`radiant-icon-phone.png`, `-email`, `-website`, `-location`) to WordPress → Media → Add New, in **December 2026**, so they land at
   `https://dev2.radconsultgrp.com/wp-content/uploads/2026/12/radiant-icon-phone.png` (etc.). The signature already points there.
   If WordPress gives a different URL (another month folder, or `-1` added to the name), find/replace `uploads/2026/12/radiant-icon-` in `03-executive-signature.html` and `radiant-email-signature.html`. Until uploaded, the icons show as their alt letters T / E / W / A.
   `icons/*.svg` are the same icons as SVG, for the website or design work. **Don't use the SVGs in the email or signature**: Gmail and most Outlook versions don't display SVG images, so the signature uses the PNGs. (WordPress also blocks SVG uploads unless a plugin such as Safe SVG is installed.)
3. Replace placeholders: `[Recipient Name]`, `[Write your message here.]`. Website = radconsultgrp.com; "Schedule a Consultation" links to https://radconsultgrp.com/contact-us/.
4. When the site moves from dev2 to the live domain, find/replace `dev2.radconsultgrp.com` with the live domain (images must stay on a public URL or they won't show to recipients).

## Step 2 – Use in Gmail
- **As a signature (recommended, design 3):** open the HTML file in Chrome → select from the top line to the end of the disclaimer → Copy → Gmail ⚙ Settings → See all settings → General → Signature → Create new → Paste → Save. Images load from the website URLs.
- **As a full email (designs 1 & 2):** open the HTML file in Chrome → Ctrl+A → Ctrl+C → paste into a new Gmail compose window → edit text → send. Save it as a template via Gmail ⚙ → Advanced → Templates: enable, then in compose ⋮ → Templates → Save draft as template.

## Step 3 – Use in Outlook
- **Outlook (desktop, Windows/Mac):** open the HTML file in a browser → Ctrl+A, Ctrl+C → paste into a new email → File → Save As → *Outlook Template (.oft)*. Reuse via New Items → More Items → Choose Form.
- **Signature:** File → Options → Mail → Signatures → New → paste the signature block from design 3.
- **Outlook web / new Outlook:** Settings → Account → Signatures → paste.

## Step 4 – Install as your email signature
Upload the icons first (Step 1.2), then open `radiant-email-signature.html` (or `-text-icons.html` if you can't upload yet) in Chrome or Edge and click **Copy signature** (it copies only the signature, not the button).
- **Gmail:** ⚙ → See all settings → General → Signature → Create new → name it → paste (Ctrl+V) → under "Signature defaults" pick it for new emails and replies → **Save Changes** at the bottom.
  Gmail limits signatures to 10,000 characters; if it says the signature is too long, remove the disclaimer line and paste again.
- **New Outlook / Outlook on the web:** ⚙ Settings → Account → Signatures → + New signature → paste → set as default for new messages and replies → Save.
- **Classic Outlook (Windows):** File → Options → Mail → Signatures → New → paste into the edit box → choose it under "New messages" and "Replies/forwards" → OK.
- **Outlook for Mac:** Outlook → Settings → Signatures → + → paste → close to save, then set default account signature.
- **Apple Mail:** paste into a new signature and untick "Always match my default message font".
Send yourself a test email to check images and links. If images show as a box, the icon/logo URLs aren't public yet.

## Notes
- Font: Manrope shows in Apple Mail / iOS; Gmail and Outlook fall back to Arial (expected).
- Rounded corners are ignored by older Outlook for Windows; layout stays intact.
- Phone, email and website are filled (website: radconsultgrp.com, 7 Dec 2026). Dr. Khan's credentials were supplied by the client on 27 Nov 2026.
