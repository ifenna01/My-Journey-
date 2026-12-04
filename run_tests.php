<?php
// Command-line test runner.  From the project folder run:
//   C:\xampp\php\php.exe tests\run_tests.php
// It checks every case in test_cases.php, then every number from 1 to 200.
require_once __DIR__ . '/../includes/translator.php';

function same($a, $b)
{
    if (class_exists('Normalizer')) {
        $a = Normalizer::normalize($a, Normalizer::FORM_C);
        $b = Normalizer::normalize($b, Normalizer::FORM_C);
    }
    return $a === $b;
}

$cases = require __DIR__ . '/test_cases.php';
$pass = 0;
$fail = 0;
printf("%-4s %-11s %-12s %-30s %s\n", 'ID', 'Source', 'Input', 'Result', 'Status');
echo str_repeat('-', 78) . "\n";
foreach ($cases as $c) {
    $p = YorubaTranslator::parseInput($c['input'], $c['type']);
    if ($c['ok']) {
        if ($p['ok']) {
            $r = ($c['type'] === 'money') ? YorubaTranslator::translateMoney($p['value']) : YorubaTranslator::translateNumber($p['value']);
            $got = $r['words'];
            $ok = same($got, $c['expect']);
        } else {
            $got = 'REJECTED: ' . $p['code'];
            $ok = false;
        }
    } else {
        $got = $p['ok'] ? 'ACCEPTED' : 'rejected: ' . $p['code'];
        $ok = !$p['ok'] && $p['code'] === $c['expect'];
    }
    $ok ? $pass++ : $fail++;
    printf("%-4d %-11s %-12s %-30s %s\n", $c['id'], $c['source'], $c['input'], $got, $ok ? 'PASS' : 'FAIL');
}

// Every number in the supported range must give a result and its steps must add up.
$rangeFail = 0;
$seen = array();
for ($n = YorubaTranslator::MIN; $n <= YorubaTranslator::MAX; $n++) {
    $r = YorubaTranslator::translateNumber($n);
    foreach ($r['steps'] as $st) {
        if (preg_match('/^(\d+) = (\d+) ([+-]) (\d+)$/', $st, $m)) {
            $v = ($m[3] === '+') ? $m[2] + $m[4] : $m[2] - $m[4];
            if ((int)$m[1] !== $v) { $rangeFail++; echo "Bad step for $n: $st\n"; }
        }
    }
    if (isset($seen[$r['words']])) { $rangeFail++; echo "Duplicate name for $n and {$seen[$r['words']]}\n"; }
    $seen[$r['words']] = $n;
}
echo str_repeat('-', 78) . "\n";
echo "Cases: " . ($pass + $fail) . "   Passed: $pass   Failed: $fail\n";
echo "Range check 1-200: " . ($rangeFail === 0 ? 'PASS (200 numbers, all steps correct, no duplicates)' : "FAIL ($rangeFail problem(s))") . "\n";
exit(($fail + $rangeFail) === 0 ? 0 : 1);
