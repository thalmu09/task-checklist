# Task Checklist

A lightweight, browser-based task checklist for adding tasks, tracking completion, and seeing progress at a glance.

<p align="center">
  <strong>Add tasks · Stay organized · Track progress</strong>
</p>

## Overview

Task Checklist is an application component currently designed to run inside the Personal Hub PHP platform. It keeps task data in the browser rather than sending guest task records to the server.

### Features

- Add tasks with a 200-character limit.
- Mark tasks as complete or active.
- Delete individual tasks.
- Filter the list by **All**, **Active**, and **Completed**.
- Clear all completed tasks in one action.
- View total, completed, and remaining task counts.
- Track completion with a progress bar.
- Store guest tasks in `sessionStorage`.
- Store administrator tasks in `localStorage`.

## Preview of the interface

The page includes a task-entry form, three summary cards, a progress indicator, task filters, and an interactive task list. It uses a responsive layout for smaller screens.

## Project structure

```text
task-checklist/
├── applications/
│   └── checklist.php
├── docs/
│   └── INTEGRATION.md
├── .gitignore
└── README.md
```

## Requirements

Because this version is integrated with Personal Hub, it expects:

- PHP 8.0 or later.
- A web server capable of running PHP.
- The Personal Hub authentication helper at `includes/auth.php`.
- The shared Personal Hub header and footer at `includes/header.php` and `includes/footer.php`.
- The shared header to set the user's role on the page body using `data-role="guest"` or an administrator role.

The checklist itself does not require a database.

## Installation in Personal Hub

1. Place `applications/checklist.php` in the Personal Hub `applications/` directory.
2. Ensure the Personal Hub `includes/auth.php`, `includes/header.php`, and `includes/footer.php` files are present.
3. Confirm that the shared header outputs the current role as a `data-role` attribute on the `body` element.
4. Sign in and open the Task Checklist page.

See [Integration notes](docs/INTEGRATION.md) for the role and storage details.

## Data storage and privacy

| User role | Browser storage | Persistence |
|---|---|---|
| Guest | `sessionStorage` | Available for the current browser tab session; cleared when that session ends |
| Administrator | `localStorage` | Remains in that browser until the data is cleared |

The application does not send task data to a PHP endpoint or store tasks in a database. Browser storage is local to the browser and device being used.

> **Important:** Clearing browser site data can remove locally stored tasks. Administrator tasks do not automatically sync between devices or browsers.

## Current scope

This repository contains the Personal Hub-integrated checklist component. It does not include the Personal Hub login system, shared layout files, or other applications.

## Future improvements

Potential enhancements for future versions:

- Task due dates and priority levels.
- Search and sorting.
- Export and import of tasks.
- Optional database-backed synchronization for signed-in users.

## License

No license has been added yet. All rights remain with the repository owner unless a license is added.
