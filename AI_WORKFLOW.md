# CineBook — AI Workflow & Prompts

This file explains how to use **ChatGPT**, **Claude**, and **Antigravity** together to build CineBook.

---

## Your 3-AI Team

- **ChatGPT (Main Teacher):** Explains ideas in simple English and helps you plan one step at a time.
- **Claude (Backup Teacher):** Takes over as your teacher if ChatGPT runs out of free messages.
- **Antigravity (Code Builder & Git Helper):** Writes the code on your computer, helps you test it, updates your progress files, and saves your work to GitHub.

---

## Your 4-Step Daily Loop

1. **Plan** with ChatGPT (or Claude).
2. **Build** that step with Antigravity.
3. **Test** the result to make sure it works.
4. **Save to GitHub** using Antigravity (so ChatGPT and Claude can see your latest work).

---

## Copy-Paste Prompts

### 1. Start with ChatGPT or Claude (Your Teacher)

Use this when you start a new chat with ChatGPT or Claude:

```text
Hello! I am building a Laravel, MySQL, and Tailwind CSS project called CineBook. It is connected to my GitHub repository.

Please read these 6 files from my GitHub repository first:
1. README.md
2. PROJECT_CONTEXT.md
3. DEVELOPMENT_RULES.md
4. SYSTEM_REQUIREMENTS.md
5. DEVELOPMENT_PROGRESS.md
6. NEXT_TASK.md

I am a beginner. Please be my patient teacher and guide me one step at a time in simple English. Do not add AI features or extra things we do not need.

I use Antigravity to write the code and push it to GitHub. Your job is to explain things clearly, help me plan, and give me one small step at a time to pass to Antigravity.

Please tell me our current step and explain it simply. Wait for my reply before moving on.
```

---

### 2. Switch from ChatGPT to Claude (When ChatGPT Runs Out)

If ChatGPT runs out of free messages, open Claude and paste this:

```text
Hi Claude! I was working on my CineBook project with ChatGPT, and I ran out of free messages.

Please read README.md, PROJECT_CONTEXT.md, DEVELOPMENT_RULES.md, SYSTEM_REQUIREMENTS.md, DEVELOPMENT_PROGRESS.md, and NEXT_TASK.md from my GitHub repository.

Here is what we were just working on: [write 1 or 2 sentences about what you were doing].

Please continue teaching me in simple English, one step at a time.
```

---

### 3. Ask Antigravity to Build a Step (Your Code Builder)

Once you and ChatGPT (or Claude) agree on what to do next, paste this into Antigravity:

```text
Please read PROJECT_CONTEXT.md, DEVELOPMENT_RULES.md, SYSTEM_REQUIREMENTS.md, DEVELOPMENT_PROGRESS.md, and NEXT_TASK.md.

My teacher and I want to do this step next:
[paste the step or instructions here]

Please:
1. Explain in simple English what you will do and why.
2. Wait for my approval before creating or changing any files.
3. Show me how to test it after it is done.
```

---

### 4. Ask Antigravity to Save & Push to GitHub (After Testing)

When a step works, paste this into Antigravity so your GitHub memory stays up to date:

```text
That step is tested and working! Please:
1. Update DEVELOPMENT_PROGRESS.md to mark this task as done.
2. Update NEXT_TASK.md with what we should do next.
3. Commit the changes with a clear message and push them to GitHub so ChatGPT and Claude can see the latest progress.
```

---

### 5. Save Progress When You Nearly Hit the Usage Limit

If you think ChatGPT or Claude is almost out of free messages (for example, after 8–10 messages or after finishing one topic):

**Step A — Ask ChatGPT or Claude (1 quick message):**

```text
Before I hit my message limit, please summarize everything we just decided in simple bullet points so I can save it to my project.
```

**Step B — Paste that summary into Antigravity:**

```text
Here is what my teacher and I just decided:
[paste the summary here]

Please save this to my project, update DEVELOPMENT_PROGRESS.md and NEXT_TASK.md, and commit and push to GitHub.
```

> **Tip:** Even if ChatGPT or Claude hits 0 messages before you ask for a summary, you can still scroll up, copy its last answer from your screen, and paste it into Antigravity.
