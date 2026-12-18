# Personal Hub Integration

This checklist is currently a page inside the Personal Hub PHP application, not a standalone PHP application.

## Required files in the host application

The checklist page expects this structure:

```text
personal-hub/
├── includes/
│   ├── auth.php
│   ├── header.php
│   └── footer.php
└── applications/
    └── checklist.php
```

## Authentication

At the top of the page, the checklist loads the shared authentication helper and calls `requireLogin()`. This ensures that only signed-in users can open the page.

## Role-based storage

The page selects browser storage using the role attribute on the document body:

- `data-role="guest"` uses `sessionStorage`.
- Other roles, including the administrator role, use `localStorage`.

The shared `includes/header.php` must output the correct role attribute. For example, the rendered body element for a guest should include `data-role="guest"`.

## Important behavior

- Guest checklist data is held in the current browser session.
- Administrator checklist data is held persistently in that browser's local storage.
- Neither role's tasks are written to the Personal Hub database by this page.
- Data is not synchronized across devices or browsers.

## Standalone use

The current `checklist.php` should not be copied into an unrelated PHP site without adapting its authentication and layout includes. A future standalone edition can remove those dependencies and provide its own page shell.
