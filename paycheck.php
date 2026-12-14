<?php
// Paycheck calculation functions. index.php includes this file with require_once.

const WEEKS_IN_PAY_PERIOD = 2;
const PAY_PERIODS_PER_YEAR = 26;

// Gross pay for ONE week: time and a half for hours over 40.
function weeklyGross(float $rate, float $hours): float
{
    // TODO
    return 0;
}

// Federal tax RATE (for example 0.12) for a projected yearly gross income.
function federalRate(float $yearly): float
{
    // TODO: see the tax table in the handout
    return 0;
}

// State tax RATE for a projected yearly gross income.
function stateRate(float $yearly): float
{
    // TODO
    return 0;
}

// Returns an array with keys: gross, federal, state, socialSecurity, medicare, net
// (all for the 2-week pay period, rounded to cents).
function calculatePaycheck(float $rate, float $hoursPerWeek): array
{
    // TODO
    return [];
}
