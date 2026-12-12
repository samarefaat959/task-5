# Git & GitHub — Practical workflow

The commands below follow the course handout: initialize Git, check status, stage files, commit, connect the remote repository, push, pull and use a feature branch.

## First upload
```bash
git init
git status
git add .
git status
git commit -m "Initial commit: add Superstore sales analysis"
```

Create a repository on GitHub and copy its HTTPS URL:
```bash
git remote add origin YOUR-REPOSITORY-URL
git branch -M main
git push -u origin main
```

## Later updates
```bash
git status
git add .
git commit -m "Add sales analysis charts"
git push
```

To get the latest shared changes:
```bash
git pull origin main
```

## Branching practice
Do not make feature changes directly on `main`. Create a feature branch:
```bash
git checkout -b feature/dashboard-update
```

After editing:
```bash
git add .
git commit -m "Add regional and category charts"
git push -u origin feature/dashboard-update
```

Then open a Pull Request on GitHub and request a review before merging.

## Git identity (only if Git asks)
```bash
git config --global user.name "Your Name"
git config --global user.email "you@example.com"
```

Replace the repository URL and identity details with your own. Do not upload passwords, API keys or local `.env` files.