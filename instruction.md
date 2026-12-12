# Project Instructions & Guidelines

## 1. Git & Deployment Rules
- **NEVER push to GitHub automatically.**
- Always wait for an explicit user prompt/instruction before running `git push`.
- All changes should remain local (staged or unstaged) until the user explicitly requests a commit and push.

## 2. Admin & Local Environment Isolation
- The admin dashboard, local automation scripts, and administrative credentials must remain strictly on the local machine and never be deployed or committed:
  - `admin/`
  - `scripts/`
  - `.env.colormagic.admin`
  - `data/instagram_account.json`
  - `data/pinterest_boards.json`
  - `assets/generated/`
- Ensure `.gitignore` continues to protect these files from being tracked.

## 3. Database-Free Architecture
- Do NOT introduce MySQL, SQLite, or external database connection logic into the public frontend or standard admin workflows.
- Use file-based storage (`data/*.json`) and client-side `localStorage`.

## 4. Credential & Security Practices
- Never hardcode API keys, access tokens, or secrets directly in code files.
- Keep server-safe configuration in `.env.colormagic` and local admin credentials in `.env.colormagic.admin`.

# How to reduce thinking without losing quality:

## Give decisions, not questions. 
My prompt already did this with verified overlap numbers, so it does not re-explore. The more facts in the prompt, the less it thinks.

## Scope the files. 
Tell it exactly which files to touch and forbid repo-wide exploration.

## Split big tasks. 
One prompt for data merge, second for counts and sitemap, third for redirects. Small tasks think less and fail less.

## Set a thinking budget in the prompt. 
Add lines like: do not explore alternatives, implement directly, only think about correctness of X.

## Use the right model per task. 
Mechanical edits on a faster model, architecture and merge logic on the strong model.

## Fresh chat per task. 
Long chats re-send history every turn, that is silent token burn.

## Acceptance tests in the prompt. 
When done is defined, it stops earlier instead of polishing forever.
