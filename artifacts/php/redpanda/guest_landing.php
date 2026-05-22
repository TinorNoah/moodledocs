<?php
// Guest-only landing markup for /redpanda/ (included from index.php).
defined('MOODLE_INTERNAL') || die();

/**
 * @param stdClass $tenant
 * @param string $signinurl
 * @param string|null $logourl
 * @param string $sitename
 */
function redpanda_render_guest_landing(stdClass $tenant, string $signinurl, ?string $logourl, string $sitename): void {
    $brand = '#E65235';
    $branddark = '#c73d24';
    $ink = '#1a1a2e';
    $muted = '#5c6370';
    $sitename = s($sitename);
    $signinurl = s($signinurl);
    $logourl = $logourl ? s($logourl) : '';

    echo '<div class="redpanda-portal" style="--rp-brand:' . $brand . ';--rp-brand-dark:' . $branddark . ';">';

    echo '<section class="redpanda-hero" style="
        background:linear-gradient(135deg,' . $brand . ' 0%,' . $branddark . ' 45%,#2d2d44 100%);
        color:#fff;border-radius:16px;padding:2.5rem 2rem 2.75rem;margin:0 0 2rem;
        box-shadow:0 12px 40px rgba(230,82,53,0.25);">';

    if ($logourl !== '') {
        echo '<img src="' . $logourl . '" alt="' . $sitename . '" style="max-height:56px;width:auto;margin-bottom:1.25rem;display:block;" />';
    }

    echo '<h2 style="font-size:clamp(1.75rem,4vw,2.35rem);font-weight:700;margin:0 0 0.75rem;line-height:1.2;color:#fff;">'
        . $sitename . '</h2>';
    echo '<p style="font-size:1.15rem;opacity:0.95;margin:0 0 1.75rem;max-width:36rem;line-height:1.5;">'
        . 'Courses, certifications, and team training — all in one place.</p>';
    echo '<p style="margin:0;display:flex;flex-wrap:wrap;gap:0.75rem;align-items:center;">';
    echo '<a href="' . $signinurl . '" class="btn btn-light btn-lg" style="font-weight:600;color:' . $branddark . ';">Sign in</a>';
    echo '<a href="https://learn.datacouch.io/" class="btn btn-outline-light" style="border-width:2px;">Datacouch home</a>';
    echo '</p></section>';

    echo '<div class="row g-3 mb-4" style="margin-left:0;margin-right:0;">';

    $cards = [
        ['Courses', 'Access assigned learning paths and live cohort content.'],
        ['Certifications', 'Track progress toward credentials and program completion.'],
        ['Team training', 'Collaborate with your organisation on Datacouch.'],
    ];
    foreach ($cards as $card) {
        echo '<div class="col-md-4" style="padding:0.5rem;">';
        echo '<div style="background:#fff;border:1px solid #e8eaed;border-radius:12px;padding:1.35rem 1.25rem;height:100%;'
            . 'box-shadow:0 2px 8px rgba(0,0,0,0.04);">';
        echo '<h3 style="font-size:1.05rem;font-weight:600;color:' . $ink . ';margin:0 0 0.5rem;">' . s($card[0]) . '</h3>';
        echo '<p style="margin:0;color:' . $muted . ';font-size:0.95rem;line-height:1.45;">' . s($card[1]) . '</p>';
        echo '</div></div>';
    }
    echo '</div>';

    echo '<section style="background:#f4f6f8;border-radius:12px;padding:1.25rem 1.5rem;border-left:4px solid ' . $brand . ';">';
    echo '<p style="margin:0;color:' . $muted . ';font-size:0.95rem;"><strong style="color:' . $ink . ';">New here?</strong> '
        . 'Use the Sign in button with the username and password from your organisation. '
        . 'For access issues, contact your Redpanda administrator or <a href="mailto:support@datacouch.io">support@datacouch.io</a>.</p>';
    echo '</section>';

    echo '</div>';
}
