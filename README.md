# DreamLock

AI-supported dream journal and personal awareness platform. DreamLock lets users record dreams, receive AI-assisted interpretations, track sleep patterns, explore subconscious themes, and manage premium subscription flows.

## Status

Finished web application prototype. The public repository is sanitized and excludes production credentials, private logs, user uploads, database dumps with user data, and generated mobile build artifacts.

## Highlights

- Dream journaling, dream sharing, AI interpretation, subconscious analysis, and sleep-assistance flows.
- Secure PHP/MySQL authentication with CSRF helpers, session protection, password reset support, and rate-limit utilities.
- Premium subscription screens and Lemon Squeezy integration scaffolding.
- Google OAuth configuration hooks and multilingual public pages.
- PWA files, SEO metadata, privacy/terms pages, and a Capacitor mobile wrapper source.
- Admin and manual premium management tooling for local/product operations.

## Tech Stack

PHP, MySQL, JavaScript, CSS, OpenRouter API, Lemon Squeezy, Google OAuth, Capacitor.

## Running Locally

1. Create a MySQL database and apply the schema/update SQL files that match the feature you want to test.
2. Copy .env.example to .env and add your own API, database, SMTP, OAuth, and payment values.
3. Serve the root folder from Apache/XAMPP.
4. For the mobile wrapper, install dependencies in dreamlock-app and regenerate native platforms with Capacitor if needed.

## Security Notes

The original local project contains private production-style configuration. This repository keeps only a sanitized version suitable for portfolio review. Never commit real OpenRouter, Lemon Squeezy, Google OAuth, SMTP, database, or payment credentials.

## Roadmap

- Consolidate duplicated configuration between the web app and mobile wrapper.
- Replace one-off debug/admin scripts with authenticated admin routes.
- Add automated tests around auth, payment webhooks, and AI quota handling.
