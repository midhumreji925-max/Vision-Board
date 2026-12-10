VISION BOARD — WEB DEVELOPMENT PROGRAMMING ASSIGNMENT

A Google Forms-inspired online application built with HTML, CSS,
JavaScript, jQuery and PHP. It generates a formatted personal vision
board after successful submission, with a print/save PDF option.
No database or internet connection is necessary for local execution.

RUN IN VS CODE (Windows)
1. Extract the ZIP. Open the VisionBoard folder in VS Code.
2. Open Terminal > New Terminal. Make sure you are in VisionBoard.
3. Run: php -S localhost:8082
4. Open http://localhost:8082 in your browser.
5. Fill in the required questions and click Create my vision board.
6. Use Print / Save as PDF on the result page if needed.
7. To stop the local server, press Ctrl+C in the terminal.
If php is not recognized, confirm PHP is installed and restart VS Code.
If the port is busy, choose another port, e.g. 8083, in both places.

HOST ON INFINITYFREE (PHP hosting)
Create or use an existing hosting account with parent/guardian support
if required by the service. Open the website's file manager, go to its
public document root (normally htdocs), and upload index.php, submit.php,
style.css, script.js and jquery.min.js together. If you have another
website, use a separate subfolder to avoid overwriting existing files.
Open your assigned website URL (and subfolder, if used), fill the form,
and verify that the result page and print button work. The cloud URL
must come from your actual hosting account. This ZIP is not deployed.
GitHub Pages alone cannot execute PHP.

FILES
index.php — HTML form
submit.php — PHP validation and formatted output
style.css — responsive design, themes and print styling
script.js — jQuery validation and completion progress
jquery.min.js — local jQuery library (MIT license notice in file)

Privacy: no database, registration account, or application-side storage.
Do not enter sensitive personal details. The hosting provider may log requests.
