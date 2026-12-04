<?php
/**
 * Rule-based English-to-Yorùbá translator for whole numbers and naira amounts.
 * Supported range: 1 to 200. The word forms live in lexicon.php; the rules
 * (R01-R15) are described in the rules table of the database.
 */
class YorubaTranslator
{
    const MIN = 1;
    const MAX = 200;

    private static $lex = null;

    private static function lex()
    {
        if (self::$lex === null) {
            self::$lex = require __DIR__ . '/lexicon.php';
        }
        return self::$lex;
    }

    /** Which rule builds an anchor (a ten or a multiple of ten) and the step that explains it. */
    private static function anchorRule($a)
    {
        if ($a == 20 || $a == 30) return array(array('R04'), array());
        if ($a == 200) return array(array('R07'), array());
        if ($a % 20 == 0) return array(array('R05'), array());
        return array(array('R06'), array($a . ' = ' . ($a + 10) . ' - 10'));
    }

    /** Translate a whole number between MIN and MAX. Returns words, rules and arithmetic steps. */
    public static function translateNumber($n)
    {
        $n = (int)$n;
        if ($n < self::MIN || $n > self::MAX) {
            throw new InvalidArgumentException('Number outside the supported range.');
        }
        $lex = self::lex();
        $rules = array();
        $steps = array();

        if ($n <= 10) {
            $words = $lex['counting'][$n];
            $rules = array('R01');
        } elseif ($n <= 14) {
            $words = $lex['counting'][$n];
            $rules = array('R02');
            $steps[] = $n . ' = 10 + ' . ($n - 10);
        } elseif ($n <= 19) {
            $words = $lex['counting'][$n];
            $rules = array('R03');
            $steps[] = $n . ' = 20 - ' . (20 - $n);
        } elseif (isset($lex['anchors'][$n])) {
            $words = $lex['anchors'][$n][0];
            list($rules, $steps) = self::anchorRule($n);
        } else {
            $d = $n % 10;
            $base = $n - $d;
            if ($d <= 4) {
                // R08: one to four above a ten is added to that ten
                $words = $lex['stems'][$d] . $lex['add'] . $lex['anchors'][$base][1];
                $steps[] = $n . ' = ' . $d . ' + ' . $base;
                $rules = array('R08', 'R10', 'R12');
                $anchor = $base;
            } else {
                // R09: five to nine above a ten is taken from the next ten
                $diff = 10 - $d;
                $next = $base + 10;
                $words = $lex['stems'][$diff] . $lex['sub'] . $lex['anchors'][$next][1];
                $steps[] = $n . ' = ' . $next . ' - ' . $diff;
                $rules = array('R09', 'R10', 'R12');
                $anchor = $next;
            }
            list($r, $s) = self::anchorRule($anchor);
            $rules = array_merge($rules, $r);
            $steps = array_merge($steps, $s);
            if ($n > 190) $rules[] = 'R11';
        }
        $rules = array_values(array_unique($rules));
        sort($rules);
        return array('words' => $words, 'rules' => $rules, 'steps' => $steps);
    }

    /** The form of a number used after a noun (R13, R14). */
    private static function describingForm($n)
    {
        $lex = self::lex();
        if ($n <= 19) return $lex['modifier'][$n];
        $r = self::translateNumber($n);
        return $r['words'];
    }

    /** Translate a naira amount (whole naira only). */
    public static function translateMoney($n)
    {
        $n = (int)$n;
        $r = self::translateNumber($n);
        $words = 'náírà ' . self::describingForm($n);
        $rules = $r['rules'];
        $rules[] = 'R13';
        if ($n == 1) $rules[] = 'R14';
        $rules = array_values(array_unique($rules));
        sort($rules);
        return array('words' => $words, 'rules' => $rules, 'steps' => $r['steps']);
    }

    /**
     * Validate what the user typed (R15). Returns ok/value or ok=false with a code and a message.
     * Codes: empty, negative, decimal, format, leading_zero, range.
     */
    public static function parseInput($raw, $type)
    {
        $s = trim((string)$raw);
        if ($s === '') return self::fail('empty', 'Please enter a value.');

        if ($type === 'money') {
            $s = trim(preg_replace('/^(₦|NGN|N)\s*/iu', '', $s));
            $s = preg_replace('/\.00$/', '', $s);
        }
        if (strpos($s, '-') !== false) return self::fail('negative', 'Negative numbers are not supported.');
        if (strpos($s, '.') !== false) return self::fail('decimal', 'Only whole numbers are supported (no decimals or kobo).');
        if (strpos($s, ',') !== false) {
            if (preg_match('/^\d{1,3}(,\d{3})+$/', $s)) {
                $s = str_replace(',', '', $s);
            } else {
                return self::fail('format', 'Commas must group digits in threes, for example 1,000.');
            }
        }
        if (!preg_match('/^\d+$/', $s)) return self::fail('format', 'Enter digits only.');
        if (strlen($s) > 1 && $s[0] === '0') return self::fail('leading_zero', 'Remove the leading zero.');
        if (strlen($s) > 7 || (int)$s < self::MIN || (int)$s > self::MAX) {
            return self::fail('range', 'The supported range is ' . self::MIN . ' to ' . self::MAX . '.');
        }
        return array('ok' => true, 'value' => (int)$s);
    }

    private static function fail($code, $message)
    {
        return array('ok' => false, 'code' => $code, 'error' => $message);
    }
}
