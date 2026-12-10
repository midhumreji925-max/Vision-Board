<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: index.php'); exit; }
function field($key, $max) {
    $v = $_POST[$key] ?? '';
    return is_string($v) ? trim(mb_substr_safe($v, $max)) : '';
}
function mb_substr_safe($v, $max) {
    return function_exists('mb_substr') ? mb_substr($v, 0, $max, 'UTF-8') : substr($v, 0, $max);
}
function e($v) { return htmlspecialchars($v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
$name = field('name', 60); $year = field('year', 4); $goal = field('goal', 500);
$skills = field('skills', 300); $habit = field('habit', 300); $experience = field('experience', 300);
$quote = field('quote', 140); $theme = field('theme', 20);
$allowed = ['Education & Career','Health & Wellbeing','Creativity & Hobbies','Friends & Family','Travel & Experiences','Personal Growth'];
$chosen = $_POST['focus'] ?? [];
$focus = is_array($chosen) ? array_values(array_intersect($allowed, array_filter($chosen, 'is_string'))) : [];
if (!in_array($theme, ['lavender','sage','peach'], true)) $theme = 'lavender';
$valid = $name !== '' && in_array($year, ['2027','2028','2029','2030'], true) && $goal !== '' && $habit !== '' && $quote !== '' && count($focus) > 0;
if (!$valid) http_response_code(422);
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Your Vision Board</title><link rel="stylesheet" href="style.css"></head>
<body class="theme-<?= e($theme) ?>">
<main class="result-wrap">
<?php if (!$valid): ?>
<section class="intro"><h1>Please complete the required fields</h1><p>Choose at least one focus area and provide your name, year, goal, habit and affirmation.</p><a class="button" href="index.php">Back to form</a></section>
<?php else: ?>
<p class="success" role="status">✓ Your vision board was created successfully!</p>
<article class="board">
<header class="board-heading"><span class="eyebrow">THE NEXT CHAPTER</span><h1><?= e($name) ?>’s <?= e($year) ?> Vision Board</h1><p>Dream with intention. Grow at your own pace.</p></header>
<div class="quote"><span>MY GUIDING WORDS</span><h2>“<?= e($quote) ?>”</h2></div>
<div class="board-grid">
<section class="tile"><span class="symbol">✦</span><h2>My biggest dream</h2><p><?= e($goal) ?></p></section>
<section class="tile"><span class="symbol">◎</span><h2>My focus areas</h2><div class="tags"><?php foreach ($focus as $item): ?><span><?= e($item) ?></span><?php endforeach; ?></div></section>
<section class="tile"><span class="symbol">✿</span><h2>Skills to explore</h2><p><?= e($skills ?: 'Space for new discoveries.') ?></p></section>
<section class="tile"><span class="symbol">↗</span><h2>Small steps</h2><p><?= e($habit) ?></p></section>
<section class="tile wide"><span class="symbol">☼</span><h2>Experiences to remember</h2><p><?= e($experience ?: 'Make room for meaningful moments.') ?></p></section>
</div><footer>ONE STEP AT A TIME • <?= e($year) ?></footer></article>
<div class="actions"><button onclick="window.print()">Print / Save as PDF</button><a class="button secondary" href="index.php">Create another board</a></div>
<?php endif; ?>
</main></body></html>
