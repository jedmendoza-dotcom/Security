<?php
/**
 * php/seed.php - your personal numbers (handout section 2.2).
 * Calculated from the LAST TWO DIGITS of 'student_no' in config.php.
 * Example 2023-00147 -> D1 = 4, D2 = 7.  "mod" = the % operator.
 */
declare(strict_types=1);

const QUESTION_BANK = [
    1 => 'What was the name of your first pet?',
    2 => 'Who was your best friend in elementary school?',
    3 => 'Who was your favorite teacher in high school?',
    4 => 'What is your mother\'s maiden first name?',
    5 => 'What street did you live on in Grade 1?',
    6 => 'What was the first song you learned by heart?',
    7 => 'What was the name of your elementary school?',
    8 => 'What dish did you cook for the first time?',
];

function seed(): array
{
    static $s = null;
    if ($s !== null) {
        return $s;
    }
    $no = (string)app_config('student_no', '');
    if (!preg_match('/(\d)(\d)$/', $no, $m)) {
        fail_page('The system is not configured yet.', 503, "student_no in config.php must end in two digits, got '$no'");
    }
    $D1 = (int)$m[1];
    $D2 = (int)$m[2];

    $s = [
        'D1' => $D1, 'D2' => $D2,
        'user_min'      => 6 + ($D1 % 3),
        'user_max'      => 16 + ($D2 % 5),
        'pass_min'      => 8 + ($D2 % 4),
        'pass_max'      => 64,
        'name_max'      => 20 + $D2,
        'forgot_after'  => max(3, 2 + ($D1 % 2)),
        'lock1'         => 60 + $D1,                     // at least 1 minute after 3 failed attempts
        'lock2'         => 90 + (2 * $D1),
        'lock3'         => 120 + (4 * $D1),
        'lock4'         => 300,                          // extended 5-minute cooldown at 12+ failures
        'otp_minutes'   => 3 + ($D2 % 3),
        'idle_minutes'  => 5 + ($D1 % 5),
        'ip_threshold'  => 8 + $D2,
        'ip_window_min' => 10,
        'ip_block_min'  => 10,
        'qa' => ($D2 % 8) + 1,
        'qb' => (($D2 + 3) % 8) + 1,
        'qc' => (($D2 + 5) % 8) + 1,
    ];
    $s['questions'] = [
        $s['qa'] => QUESTION_BANK[$s['qa']],
        $s['qb'] => QUESTION_BANK[$s['qb']],
        $s['qc'] => QUESTION_BANK[$s['qc']],
    ];
    return $s;
}
