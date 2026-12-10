<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>My Vision Board | Create your future</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<main class="form-wrap">
<header class="hero"><span class="eyebrow">DREAM • PLAN • GROW</span><h1>My Vision Board</h1><p>A little space for big dreams. Turn your goals into a personal vision board that you can save or print.</p></header>
<section class="intro"><h2>Design your next chapter</h2><p>Fill in the questions below. Your answers will become your own personalized vision board.</p><small class="required">* Required questions</small><div class="progress" role="progressbar" aria-label="Form completion" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0"><span id="bar"></span></div><small id="progressText">0% complete</small></section>
<form id="visionForm" action="submit.php" method="post">
<section class="question"><label for="name">1. What should we call you? <span class="required">*</span></label><input id="name" name="name" maxlength="60" placeholder="Your name or nickname" required></section>
<section class="question"><label for="year">2. Which year are you planning for? <span class="required">*</span></label><select id="year" name="year" required><option value="">Choose a year</option><option>2027</option><option>2028</option><option>2029</option><option>2030</option></select></section>
<section class="question"><fieldset><legend>3. What areas would you like to focus on? <span class="required">*</span></legend><p class="hint">Choose one or more.</p><div class="choices">
<label><input type="checkbox" name="focus[]" value="Education & Career"> Education &amp; Career</label>
<label><input type="checkbox" name="focus[]" value="Health & Wellbeing"> Health &amp; Wellbeing</label>
<label><input type="checkbox" name="focus[]" value="Creativity & Hobbies"> Creativity &amp; Hobbies</label>
<label><input type="checkbox" name="focus[]" value="Friends & Family"> Friends &amp; Family</label>
<label><input type="checkbox" name="focus[]" value="Travel & Experiences"> Travel &amp; Experiences</label>
<label><input type="checkbox" name="focus[]" value="Personal Growth"> Personal Growth</label></div><p id="focusError" class="required" role="alert" hidden>Please select at least one area.</p></fieldset></section>
<section class="question"><label for="goal">4. What is your biggest dream or goal? <span class="required">*</span></label><textarea id="goal" name="goal" maxlength="500" required placeholder="I would love to..."></textarea></section>
<section class="question"><label for="skills">5. What would you like to learn?</label><textarea id="skills" name="skills" maxlength="300" placeholder="A skill, subject or hobby..."></textarea></section>
<section class="question"><label for="habit">6. What small habit will help you grow? <span class="required">*</span></label><textarea id="habit" name="habit" maxlength="300" required placeholder="One realistic step I can take..."></textarea></section>
<section class="question"><label for="experience">7. What experiences would you love to have?</label><textarea id="experience" name="experience" maxlength="300" placeholder="Places, memories, adventures..."></textarea></section>
<section class="question"><label for="quote">8. Choose a word or affirmation for your year. <span class="required">*</span></label><input id="quote" name="quote" maxlength="140" required placeholder="Example: Progress, not perfection."></section>
<section class="question"><fieldset><legend>9. Choose your vision board theme <span class="required">*</span></legend><div class="choices themes"><label><input type="radio" name="theme" value="lavender" required checked><span class="swatch lavender"></span> Lavender dreams</label><label><input type="radio" name="theme" value="sage"><span class="swatch sage"></span> Sage garden</label><label><input type="radio" name="theme" value="peach"><span class="swatch peach"></span> Peach sunrise</label></div></fieldset></section>
<div class="actions"><button type="submit">Create my vision board</button><button class="secondary" type="reset">Clear form</button></div>
<p class="privacy">Your answers are used to generate this board and are not saved by this application. Avoid entering private information.</p>
</form><footer>VISION BOARD • WEB DEVELOPMENT LAB</footer></main>
<script src="jquery.min.js"></script><script src="script.js"></script>
</body></html>
