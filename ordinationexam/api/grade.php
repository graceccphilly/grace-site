<?php
// POST /ordinationexam/api/grade.php  {"section": 1, "answers": {"1": "...", ...}}
// The answer key lives in ../private/ (blocked from the web) and never reaches the browser.
// An official answer is returned only for questions the user got wrong, after submission.

declare(strict_types=1);
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
header('X-Robots-Tag: noindex, nofollow');
header('X-Content-Type-Options: nosniff');

function fail(int $code, string $msg): void {
    http_response_code($code);
    echo json_encode(['error' => $msg]);
    exit;
}

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') fail(405, 'Use POST');

$raw = file_get_contents('php://input', false, null, 0, 300000);
$body = json_decode($raw ?: '', true);
if (!is_array($body)) fail(400, 'Invalid JSON');

require __DIR__ . '/../private/grader.php';
$data = require __DIR__ . '/../private/exam-data.php';
$config = is_file(__DIR__ . '/../private/config.php') ? require __DIR__ . '/../private/config.php' : [];

const SIZE = 30;
const RATE = 0.8;
$total = count($data);
$sections = (int)ceil($total / SIZE);
$section = isset($body['section']) && is_numeric($body['section']) ? (int)$body['section'] : 0;
if ($section < 1 || $section > $sections) fail(400, 'Unknown section');
$answers = $body['answers'] ?? null;
if (!is_array($answers)) fail(400, 'Answers must be an object keyed by question id');

$items = array_values(array_filter($data, fn($q) => (int)ceil($q['id'] / SIZE) === $section));

$first = [];
foreach ($items as $item) {
    $a = $answers[(string)$item['id']] ?? '';
    $a = is_string($a) ? mb_substr($a, 0, 2000, 'UTF-8') : '';
    $first[] = ['item' => $item, 'answer' => $a, 'v' => oe_keyword($item, $a)];
}

$review = array_values(array_filter($first, fn($r) => !$r['v']['correct'] && trim($r['answer']) !== ''));
$ai = oe_ai_review($review, is_array($config) ? $config : []);

$results = [];
$correct = 0;
foreach ($first as $r) {
    $ok = $r['v']['correct'];
    if (!$ok && trim($r['answer']) !== '') $ok = $ai[$r['item']['id']] ?? $r['v']['lenient'];
    if ($ok) $correct++;
    $row = ['id' => $r['item']['id'], 'correct' => $ok, 'questionText' => $r['item']['questionText'], 'userAnswer' => $r['answer']];
    if (!$ok) $row['referenceAnswer'] = $r['item']['referenceAnswer'];
    $results[] = $row;
}

$count = count($items);
$passMark = (int)ceil($count * RATE);
echo json_encode([
    'section' => $section,
    'total' => $count,
    'correct' => $correct,
    'percent' => (int)round($correct / $count * 100),
    'passMark' => $passMark,
    'passed' => $correct >= $passMark,
    'aiReviewed' => $ai !== null,
    'results' => $results,
], JSON_UNESCAPED_UNICODE);
