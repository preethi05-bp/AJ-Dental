# AJ Dental — Premium AI Concierge WPCode Guide & Verification Report

## 1. Inspection Summary (Strictly Factual)
- **WPCode Database Access:** WPCode snippets live inside the live WordPress database and are **not** stored inside `C:\Users\PREETHI\Desktop\AJ-Dental-New` (verified repo-wide scan: `0` occurrences of `n8n`, `vapi`, `wpcode`, `webhook`, `assistantId`, `publicKey`). Therefore, no live WPCode snippet was directly inspected or altered remotely; instead, complete ready-to-paste replacement snippets are provided under `wpcode/`.
- **Existing Theme Floating Controls (Inspected in `components.css` & `aj-theme.js` — UNTOUCHED):**
  - Desktop (`.floating-whatsapp`, `> 768px`): `position: fixed; right: 1.25rem (20px); bottom: 1.25rem (20px); z-index: 850;` (visible after `scrollY > 240`, `~44px` tall).
  - Mobile (`.mobile-quickbar`, `<= 768px`): `.floating-whatsapp` hidden (`display: none`); `.mobile-quickbar` fixed at `bottom: 0; left: 0; right: 0; z-index: 880;` (`~62px + env(safe-area-inset-bottom)`, `body { padding-bottom: 66px }`).
- **Git Checkpoint:** Created commit `3c23351` (`tag: checkpoint-pre-ai-concierge`) before adding these WPCode files. No theme files, plugin files, WhatsApp controls, mobile quickbar, or ZIP archives were modified in this task.

---

## 2. Official SDK & CSS Variable Audit

### `@n8n/chat` (verified light DOM, NOT Shadow DOM)
Use **double-hyphen** official CSS custom properties declared **after** `@n8n/chat/dist/style.css`:
| Commonly Misspelled / Legacy | Verified Official Property Used |
|---|---|
| `--chat--color-primary` | `--chat--color--primary` |
| `--chat--color-primary-shade-50` | `--chat--color--primary-shade-50` |
| `--chat--color-secondary` | `--chat--color--secondary` |
| `--chat--toggle-background` | `--chat--toggle--background` |
| `--chat--toggle-size` | `--chat--toggle--size` |
| `--chat--header-background` | `--chat--header--background` |
| `--chat--message-bot-background` | `--chat--message--bot--background` |
| `--chat--message-user-background` | `--chat--message--user--background` |

### `VapiAI/html-script-tag` (verified light DOM, NOT Shadow DOM)
Exposes `window.vapiSDK.run({ apiKey, assistant, config: buttonConfig })` and applies **real SDK state classes** directly to `.vapi-btn`:
- `.vapi-btn-is-idle` — disconnected / waiting
- `.vapi-btn-is-loading` — genuine connecting / mic permission state
- `.vapi-btn-is-active` — genuine live connected call
- `.vapi-btn-is-speaking` — genuine AI speaking event

No simulated listening, processing, typing, or speaking states are used anywhere.

---

## 3. Deliverables (`wpcode/`)

1. [01-aj-dental-ai-concierge-styles.css](../wpcode/01-aj-dental-ai-concierge-styles.css) — Unified palette (`#244C3A`, `#1D3F30`, `#F8F6F0`, `#C4A46B`, `#25352D`, `#DDE9DF`), `Cormorant Garamond` + `Plus Jakarta Sans` typography, luxury rounded panel & bubble styling, compositor-friendly animations, `prefers-reduced-motion`, and zero-overlap responsive rules.
2. [02-aj-dental-n8n-chatbot-snippet.html](../wpcode/02-aj-dental-n8n-chatbot-snippet.html) — Official `@n8n/chat` CDN CSS + `chat.bundle.es.js` module, duplicate-load guard (`window.__ajN8nChatInitialized`), preserved greeting/title/subtitle/placeholder, accessible `aria-label`/`aria-expanded`, and `MutationObserver` toggling `body.aj-chat-open` so the Vapi launcher never gets covered by the open chat window.
3. [03-aj-dental-vapi-voice-snippet.html](../wpcode/03-aj-dental-vapi-voice-snippet.html) — Official `VapiAI/html-script-tag` loader, duplicate-load guard (`window.__ajVapiInitialized` + `#aj-vapi-sdk-script`), brand-matched inline SVG mic/end-call icons, preserved title/subtitle, and real `call-start`/`call-end` event ARIA updates.

---

## 4. Exact Manual WPCode Installation Steps

1. In WordPress Admin → **Code Snippets (WPCode)**, first **copy/backup** your existing webhook URL (`YOUR_N8N_CHAT_WEBHOOK_URL`), Vapi Assistant ID (`YOUR_VAPI_ASSISTANT_ID`), and Vapi Public Key (`YOUR_VAPI_PUBLIC_KEY`).
2. **Deactivate** (do not delete until verified) your old n8n and old Vapi snippets so duplicate scripts never load.
3. **Add Snippet 1 (Styles):**
   - Click **Add Snippet → Add Your Custom Code (New Snippet)**
   - Code Type: **CSS Snippet**
   - Location: **Site Wide Header**
   - Paste contents of `wpcode/01-aj-dental-ai-concierge-styles.css` → **Active → Save**.
4. **Add Snippet 2 (n8n Text Chatbot):**
   - Code Type: **HTML Snippet**
   - Location: **Site Wide Footer**
   - Paste contents of `wpcode/02-aj-dental-n8n-chatbot-snippet.html`
   - Replace `YOUR_N8N_CHAT_WEBHOOK_URL` with your **existing** n8n production webhook URL → **Active → Save**.
5. **Add Snippet 3 (Vapi Voice Assistant):**
   - Code Type: **HTML Snippet**
   - Location: **Site Wide Footer**
   - Paste contents of `wpcode/03-aj-dental-vapi-voice-snippet.html`
   - Replace `YOUR_VAPI_ASSISTANT_ID` and `YOUR_VAPI_PUBLIC_KEY` with your **existing** Vapi values → **Active → Save**.
6. Clear any WordPress/CDN page cache and test on desktop and mobile.

---

## 5. Verification Results

### A. Automated Chrome Headless Layout Geometry (`verify_ai_concierge_layout.mjs`) — PASS (`14 / 14`)
Tested with the actual `aj-bundle.min.css` + `01-aj-dental-ai-concierge-styles.css` against mock DOM matching exact light-DOM selectors for `.floating-whatsapp`, `.mobile-quickbar`, `#n8n-chat`, and `.vapi-btn`:

| Viewport | Closed Chat | Open Chat | Horizontal Overflow | Overlaps | Clipped |
|---|---|---|---|---|---|
| `320 × 640` | PASS | PASS | `false` | `[]` | `[]` |
| `375 × 812` | PASS | PASS | `false` | `[]` | `[]` |
| `430 × 932` | PASS | PASS | `false` | `[]` | `[]` |
| `768 × 1024` | PASS | PASS | `false` | `[]` | `[]` |
| `1024 × 768` | PASS | PASS | `false` | `[]` | `[]` |
| `1366 × 768` | PASS | PASS | `false` | `[]` | `[]` |
| `1440 × 900` | PASS | PASS | `false` | `[]` | `[]` |

- **Coordinated Desktop (`> 768px`) Behavior:** WhatsApp stays untouched at `right: 20px; bottom: 20px` (`z-index: 850`). Chat launcher sits at `right: 20px; bottom: 80px`. Closed-state Vapi pill sits at `right: 20px; bottom: 150px`. When chat opens, Vapi smoothly slides to `right: 88px; bottom: 82px` — **fully visible and unobstructed** beside the close toggle and clear of both WhatsApp and the open chat panel.
- **Coordinated Mobile (`<= 768px`) Behavior:** Mobile quickbar stays untouched at `bottom: 0` (`z-index: 880`). Chat orb sits at `right: 12px; bottom: calc(74px + env(safe-area-inset-bottom))`. Closed-state Vapi orb sits at `right: 12px; bottom: calc(136px + env(safe-area-inset-bottom))`. When chat opens, Vapi orb moves side-by-side to `right: 74px; bottom: calc(74px + env(safe-area-inset-bottom))`.

### B. Tests Requiring Live WPCode Activation (Cannot Be Tested Without Real Keys)
Because live WPCode credentials/webhook endpoints are not stored in this repository, verify these once after pasting the 3 snippets into WordPress:
1. Sending/receiving real n8n chat messages and confirming real typing indicator dots.
2. Microphone permission prompt, real Vapi WebRTC call connection (`.vapi-btn-is-loading` → `.vapi-btn-is-active`), real speaking ripple (`.vapi-btn-is-speaking`), and end-call click behavior.
3. Confirming zero duplicate widgets or console errors on your live domain (and checking CORS Allowed Origins in the n8n Chat Trigger node if needed).
4. Confirming desktop WhatsApp click behavior and mobile quickbar taps remain unaffected.
5. Note on `file://` layout test screenshots: fonts fell back to system serif/sans locally; live WordPress loads `Cormorant Garamond` and `Plus Jakarta Sans` automatically.

---

## 6. Backend Preservation Confirmation
- **n8n webhook URL:** Preserved (placeholder only in Git).
- **Vapi public key & assistant ID:** Preserved (placeholders only in Git).
- **n8n workflow, Pinecone KB, prompts, retrieval, voice/transcription settings:** Untouched.
- **WhatsApp button & mobile quickbar:** Untouched.
- **Theme files & existing clinic content:** Untouched.
