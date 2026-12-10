VISION BOARD 2027 - WEB DEVELOPMENT LAB
A single Google Forms-inspired questionnaire with PHP response display.

HOST ON INFINITYFREE (no local PHP needed)
1. Extract the ZIP. Log into InfinityFree and open your hosting account's File Manager.
2. Open htdocs. Upload index.html, process.php, style.css, script.js, jquery.min.js directly inside htdocs (not inside another folder). Use a new hosting account or back up existing website files before replacing anything.
3. Visit https://YOUR-ASSIGNED-DOMAIN/index.html using the domain shown in your hosting account.
4. Fill the form, select at least one focus area and an affirmation, then click Submit. The formatted answers appear in process.php. Print / Save as PDF is optional.
5. The page process.php is a POST handler: opening it directly redirects to the form. Share the index.html link, not process.php.

LOCAL TEST (only if PHP is allowed on your device)
Open the folder in VS Code. Run php -S localhost:8082 and visit http://localhost:8082/index.html.
Do not disable device security to run PHP.

Technologies: HTML form, CSS styling, JavaScript reset confirmation and print, jQuery validation, PHP input validation and response rendering. No database or login; responses are displayed only for the submitting browser and not saved by this application. Use fictional or non-sensitive sample answers when demonstrating a public deployment.
