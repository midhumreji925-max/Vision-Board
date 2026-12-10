<?php
function field($key, $max) {
    $value = $_POST[$key] ?? '';
    return is_string($value) ? trim(substr($value, 0, $max * 4)) : '';
}
function h($value) { return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.html'); exit;
}
$name = field('name', 80);
$words = field('words', 120);
$goal = field('goal', 800);
$skill = field('skill', 200);
$habit = field('habit', 500);
$experience = field('experience', 200);
$message = field('message', 800);
$affirmation = field('affirmation', 120);
$allowedFocus = ['Education & Career','Health & Wellbeing','Creativity & Hobbies','Friends & Family','Travel & Experiences','Personal Growth'];
$allowedAffirmations = ['Progress, not perfection.','Small steps create big changes.','I am capable of learning and growing.','I can start again whenever I need to.'];
$rawFocus = $_POST['focus'] ?? [];
$focus = is_array($rawFocus) ? array_values(array_filter($allowedFocus, fn($v) => in_array($v, $rawFocus, true))) : [];
$valid = $name !== '' && $words !== '' && $goal !== '' && $habit !== '' && count($focus) && in_array($affirmation, $allowedAffirmations, true);
if (!$valid) http_response_code(400);
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Vision Board Response</title><link rel="stylesheet" href="style.css"></head><body><main>
<?php if (!$valid): ?>
<section class="card intro"><h1>Please complete the form</h1><p>One or more required answers are missing or invalid.</p><a class="button" href="index.html">Back to form</a></section>
<?php else: ?>
<header class="card intro"><div class="success">&#10003; Form submitted successfully!</div><h1>Your Vision Board 2027</h1><p>Thank you, <?= h($name) ?>. Here is a summary of your dreams and goals for the year ahead.</p></header>
<section class="card"><h2>Your responses</h2><dl>
<?php $answers = ['Name' => $name, 'Dream year in three words' => $words, 'Focus areas' => implode(', ', $focus), 'Biggest goal' => $goal, 'New skill' => $skill, 'Positive habit' => $habit, 'Desired experience' => $experience, 'Message to future self' => $message]; foreach ($answers as $label => $answer): ?>
<div class="answer"><dt><?= h($label) ?></dt><dd><?= h($answer !== '' ? $answer : 'Not provided') ?></dd></div>
<?php endforeach; ?></dl><p class="quote">“<?= h($affirmation) ?>”</p></section>
<div class="actions"><button onclick="window.print()">Print / Save as PDF</button><a class="button plain" href="index.html">Submit another response</a></div>
<?php endif; ?><footer>Vision Board 2027 • Web Development Lab Project</footer></main></body></html>
