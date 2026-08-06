<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

---

## Part B: AI-Powered Dynamic Form Builder

This project features an AI-driven Form Generator module that allows users to generate, preview, edit, and persist custom forms using natural language prompts via the Google Gemini API (`gemini-3.6-flash`).

### 1. Prompt Strategy & Output Contract
- **System Prompt:** Instructs the LLM to act as an expert form builder and editor, strictly enforcing raw JSON-only outputs without conversational filler or markdown wrappers.
- **Output Contract:** The response must be a valid JSON object containing a root `fields` array. Each field object strictly requires:
  - `id` (string)
  - `type` (`text`, `email`, `phone`, `date`, `textarea`, `select`, `radio`)
  - `label` (string)
  - `placeholder` (string)
  - `required` (boolean)
  - `options` (array of strings, populated only for `select` or `radio`)

### 2. Handling Hallucinated Types, Retries & Fallbacks
- **Sanitization & Regex Parsing:** Strips markdown code blocks (` ```json `) and filters out text wrappers to isolate the core JSON object.
- **Validation & Integrity Check:** Validates parsed structures via `json_decode()` and checks for the mandatory `fields` key.
- **Safe Fallbacks:** If API communication fails, cURL/SSL issues arise, or JSON decoding fails, the system safely falls back to a default baseline schema (Full Name & Email Address) and logs exceptions. Broken schemas are never persisted.

### 3. Performance & Metrics Logging
- **Latency & Token Metrics:** Every interaction logs model identification (`gemini-3.6-flash`), execution time (`latency_ms`), and token counts (`prompt_tokens`, `completion_tokens`, `total_tokens`) directly into Laravel application logs (`storage/logs/laravel.log`).

---

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework. You can also check out [Laravel Learn](https://laravel.com/learn), where you will be guided through building a modern Laravel application.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).


### 🛡️ Security: Rate Limiting & Honeypot Spam Protection

To safeguard public-facing forms from automated bot attacks and malicious spam submissions, a two-tier defense mechanism has been implemented:

1. **Honeypot Spam Trap:** 
   * An invisible, hidden input field (`hp_website`) is embedded directly into the public form markup. 
   * Real human users cannot see or interact with this field, but automated bots typically fill out every input they encounter. 
   * If a submission contains a value in this hidden field, the system silently bypasses database persistence and returns a false-positive success message, confusing the bot without affecting real traffic.

2. **Session-Based Rate Limiting:**
   * To prevent rapid-fire brute-force or script-driven submissions, a session-based throttling mechanism restricts users to a maximum of **5 submissions per minute**.
   * If the threshold is exceeded, the application calculates the remaining time window and halts execution, presenting a clear, rounded countdown message (e.g., *"Too many submissions. Please try again in 730 seconds"*).


# AI-Powered Form Generator with Version History & Rollback

A Laravel and Livewire based web application that allows users to generate, edit, and manage dynamic forms using natural language prompts powered by AI, complete with an automated audit trail and version rollback mechanism.

## 🚀 Features

* **Natural Language Form Generation:** Generate complete form schemas (fields, types, validation rules) simply by describing what you need in plain English.
* **AI-Powered Form Editing:** Modify existing forms dynamically by issuing conversational commands (e.g., "add an address field" or "remove cover letter").
* **Database Persistence:** Save generated forms directly to the database with unique slugs and active states.
* **Automated Version Tracking & Audit Trail:** Every time a form is created or updated via AI, a new version snapshot is automatically logged.
* **Version Rollback & Restore:** Easily view the complete history of a form and restore any previous version instantly with a single click.

---

## 🛠️ Tech Stack

* **Backend:** PHP, Laravel Framework
* **Frontend/Reactive UI:** Laravel Livewire, Tailwind CSS
* **Database:** MySQL / phpMyAdmin
* **AI Integration:** Custom AI Form Services for schema generation and manipulation

---

## ⚙️ How It Works (Core Modules)

1. **Generation:** The user inputs a prompt. The `AiFormService` processes the request and returns a structured JSON schema of form fields.
2. **Editing:** Users can refine the form layout iteratively using secondary prompts. Each successful edit updates the schema and creates a new version snapshot in the `form_versions` table.
3. **Versioning & Rollback:** The system maintains a sequential record of all form versions (`version_number`). The rollback feature allows reverting the active form schema to any prior recorded snapshot instantly.