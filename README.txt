MRIT Techfest 2026 Registration Web Application

Files:
- apply.html: registration form
- app.css: page styling and print styling
- app.js: jQuery browser-side validation
- register.php: server-side validation and confirmation page

Requirements:
- PHP 7.4+ (PHP 8+ recommended)
- Internet connection for the jQuery 3.7.1 CDN script in apply.html

Run locally:
1. Extract this ZIP.
2. Open a terminal in this folder.
3. Run: php -S localhost:8000
4. Visit: http://localhost:8000/apply.html

USN format used: 4MU + 2 digits + 2 letters + 3 digits (example: 4MU24CS019).
Mobile format: 10 digits beginning with 6, 7, 8, or 9.

Cloud hosting:
Upload all four application files to the public web directory of a PHP-enabled host, then open apply.html through the host's web address. Do not open register.php directly; submit the form first.

Note:
The supplied assignment PDF shows excerpts rather than every complete source file. This ZIP contains a complete working implementation based on its stated requirements and validation rules.
