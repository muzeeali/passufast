<?php
/**
 * Pass U Fast Driving School — Configuration
 * All business details in one place. Update once, reflects everywhere.
 */

// ─── Business Information ────────────────────────────────────────────
define('SITE_NAME',    'Pass U Fast Driving School');
define('SITE_TAGLINE', 'Learn to Drive with Confidence');
define('SITE_DESC',    'Reliable, high quality tuition with experienced instructors. DVSA approved intensive driving courses available. Book your first lesson today.');

define('PHONE',        '07539 930786');
define('PHONE_RAW',    '07539930786');
define('EMAIL',        'passufast_drivingschool@hotmail.com');
define('ADDRESS',      '109 Grassington Road, Nottingham NG8 3PE');

define('INSTRUCTOR_NAME', 'Your Instructor');
define('INSTRUCTOR_EXP',  '3+ years');
define('PASS_RATE',       '85%+');
define('AVG_RATING',      '4.9');
define('LEARNERS',        '500+');
define('FIRST_TIME_PASSES', '202');
define('TOTAL_PASSES',     '420');

// ─── Instructor Details ─────────────────────────────────────────────
$instructors = [
  [
    'name'    => 'Munawar Hussain',
    'area'    => 'Nottingham &amp; surrounding areas',
    'phone'   => '07539 930786',
    'bio'     => 'Munawar Hussain is a dedicated and professional driving instructor with over 3 years of teaching experience. With a patient, friendly and supportive approach, he adapts lessons to suit individual needs and helps learners become confident, safe and independent drivers.',
    'awards'  => ['3+ Years of Teaching Experience', 'Patient and Supportive Approach', 'Focus on Safe and Confident Driving'],
  ],
];

// ─── Success Stats (Results Page) ───────────────────────────────────
$success_stats = [
  ['icon' => 'award',      'number' => '85%+',  'label' => 'First Time Pass Rate', 'desc' => 'Well above the regional average'],
  ['icon' => 'star',       'number' => '4.9',   'label' => 'Average Star Rating',  'desc' => 'Consistently high ratings from students'],
  ['icon' => 'users',      'number' => '500+',  'label' => 'Happy Learners',       'desc' => 'And counting — every student matters'],
  ['icon' => 'thumbs-up',  'number' => '420',   'label' => 'Total Successful Passes', 'desc' => 'Proven track record of success'],
  ['icon' => 'target',     'number' => '202',   'label' => '1st Time Passes',      'desc' => 'Passed first time with our tuition'],
  ['icon' => 'clock',      'number' => '3+',    'label' => 'Years Experience',     'desc' => 'Combined teaching expertise'],
];

// ─── Recent Passes ──────────────────────────────────────────────────
$recent_passes = [
  ['name' => 'Beth',    'date' => 'July 2026', 'type' => 'First Time Pass'],
  ['name' => 'Sarah M.','date' => 'June 2026', 'type' => 'First Time Pass'],
  ['name' => 'James D.','date' => 'April 2026','type' => 'First Time Pass'],
  ['name' => 'Aisha K.','date' => 'March 2026','type' => 'First Time Pass'],
  ['name' => 'Tom R.',  'date' => 'Feb 2026',  'type' => 'First Time Pass'],
  ['name' => 'Emily W.','date' => 'Jan 2026',  'type' => 'Pass'],
];

// ─── Useful Info Links ──────────────────────────────────────────────
$useful_links = [
  ['url' => 'https://www.gov.uk/government/organisations/driver-and-vehicle-standards-agency', 'title' => 'Driver &amp; Vehicle Standards Agency'],
  ['url' => 'https://www.gov.uk/book-theory-test', 'title' => 'Book Your Theory Test'],
  ['url' => 'https://www.gov.uk/book-driving-test', 'title' => 'Book Your Practical Test'],
  ['url' => 'https://www.nottinghamshire.gov.uk/transport/roads/road-safety', 'title' => 'Nottinghamshire Road Safety'],
];

// ─── Areas Covered ──────────────────────────────────────────────────
$areas = [
  'Nottingham &amp; surrounding areas',
];

// ─── Opening Hours ──────────────────────────────────────────────────
$hours = [
  'Monday – Sunday' => '9:00 am – 6:00 pm',
];

// ─── Pricing Table ──────────────────────────────────────────────────
$courses = [
  [
    'name'     => 'Manual Lesson',
    'badge'    => '',
    'badge_class' => '',
    'duration' => 'Per hour',
    'details'  => '10-hour booking — £349',
    'price'    => '£38/hr',
    'btn_text' => 'Book',
  ],
  [
    'name'     => 'Manual 10-Hour Booking',
    'badge'    => '',
    'badge_class' => '',
    'duration' => '10 hours',
    'details'  => 'Manual tuition package',
    'price'    => '£349',
    'btn_text' => 'Book',
  ],
  [
    'name'     => 'Automatic Lesson',
    'badge'    => '',
    'badge_class' => '',
    'duration' => 'Per hour',
    'details'  => 'One-to-one automatic tuition',
    'price'    => '£40/hr',
    'btn_text' => 'Book',
  ],
  [
    'name'     => 'Automatic 10-Hour Booking',
    'badge'    => '',
    'badge_class' => '',
    'duration' => '10 hours',
    'details'  => 'Automatic tuition package',
    'price'    => '£379',
    'btn_text' => 'Book',
  ],
];

// ─── Services ───────────────────────────────────────────────────────
$new_learner_services = [
  [
    'icon'  => 'cube',
    'title' => 'Beginner Lessons',
    'desc'  => 'Structured lessons from absolute basics to test-ready. No prior experience needed — we start from zero.',
  ],
  [
    'icon'  => 'clock',
    'title' => 'Intensive Courses',
    'desc'  => 'DVSA approved block-booking courses designed to get you test-ready in weeks, not months. Bespoke to your experience.',
  ],
  [
    'icon'  => 'users',
    'title' => 'Partly Trained',
    'desc'  => 'Already had some lessons? We\'ll assess your level and pick up seamlessly from where you left off.',
  ],
  [
    'icon'  => 'shield',
    'title' => 'Automatic Lessons',
    'desc'  => 'Learn in an automatic vehicle — perfect if you prefer to focus on the road without a clutch or gears.',
  ],
  [
    'icon'  => 'map-pin',
    'title' => 'Theory Test Support',
    'desc'  => 'Full theory and hazard perception preparation, including study materials, mock tests, and guidance.',
  ],
  [
    'icon'  => 'heart',
    'title' => 'Nervous Drivers',
    'desc'  => 'Specialist confidence-building lessons for anxious or nervous learners. Patient, calm, and supportive approach.',
  ],
  [
    'icon'  => 'help-circle',
    'title' => 'Disabled &amp; Autistic',
    'desc'  => 'Supportive driving lessons tailored to individual needs. Patient instruction in a comfortable environment.',
  ],
  [
    'icon'  => 'star',
    'title' => 'Test Preparation',
    'desc'  => 'Mock tests, manoeuvre practice, and show-me-tell-me prep — so you walk into your test fully prepared.',
  ],
];

$qualified_driver_services = [
  [
    'icon'  => 'users',
    'title' => 'Refresher Sessions',
    'desc'  => 'Back on the road after a break? Targeted sessions to rebuild your skills and confidence quickly.',
  ],
  [
    'icon'  => 'user-plus',
    'title' => 'Pass Plus',
    'desc'  => 'Advanced post-test training covering motorway, night, and all-weather driving. Can reduce insurance premiums.',
  ],
  [
    'icon'  => 'shield',
    'title' => 'Motorway Lessons',
    'desc'  => 'Build confidence on motorways with expert guidance on joining, overtaking, lane discipline, and exiting safely.',
  ],
  [
    'icon'  => 'heart',
    'title' => 'Confidence Building',
    'desc'  => 'For nervous or anxious drivers returning to driving. Gentle, patient sessions to rebuild your confidence.',
  ],
  [
    'icon'  => 'map-pin',
    'title' => 'Eco &amp; Night Driving',
    'desc'  => 'Learn fuel-efficient driving techniques and gain confidence driving after dark in all conditions.',
  ],
  [
    'icon'  => 'map',
    'title' => 'Flexible Pick-up',
    'desc'  => 'Home, work, or school pick-up across the local area. Early morning and evening slots available.',
  ],
];

// ─── FAQ ────────────────────────────────────────────────────────────
$faqs = [
  [
    'q' => 'Do you offer automatic lessons?',
    'a' => 'Yes. We teach in both manual and automatic vehicles, so you can choose whichever transmission you are most comfortable with.',
  ],
  [
    'q' => 'Which areas do you cover?',
    'a' => 'We cover Nottingham &amp; surrounding areas. If your area isn\'t listed, get in touch — we may still be able to help.',
  ],
  [
    'q' => 'How long is each lesson?',
    'a' => 'Standard lessons are 2 hours long. We also offer hourly sessions and block bookings, including 10-hour and 20-hour packages.',
  ],
  [
    'q' => 'Can you help nervous drivers?',
    'a' => 'Absolutely. We specialise in confidence building for anxious or nervous learners, using a calm, patient, and supportive approach.',
  ],
  [
    'q' => 'Do you provide a car for the driving test?',
    'a' => 'Yes, we offer test preparation and car hire for your practical test, including a warm-up lesson beforehand.',
  ],
];

// ─── Testimonials ───────────────────────────────────────────────────
$testimonials = [
  [
    'text'   => '"Passed first time thanks to the intensive week course. The instructor was patient, knowledgeable, and really boosted my confidence behind the wheel."',
    'initials' => 'SM',
    'name'   => 'Sarah M.',
    'date'   => 'Passed June 2026',
    'stars'  => 5,
  ],
  [
    'text'   => '"I was really nervous about driving but the instructor made me feel at ease from lesson one. Flexible times meant I could fit lessons around my work schedule easily."',
    'initials' => 'JD',
    'name'   => 'James D.',
    'date'   => 'Passed April 2026',
    'stars'  => 5,
  ],
  [
    'text'   => '"The Pass Guarantee course was worth every penny. Structured lessons, clear progress tracking, and the mock test really prepared me. Couldn\'t recommend more."',
    'initials' => 'AK',
    'name'   => 'Aisha K.',
    'date'   => 'Passed March 2026',
    'stars'  => 5,
  ],
];

// ─── SVG Icon Library ───────────────────────────────────────────────
// Reusable inline SVG icons keyed by name
$icons = [
  'check'     => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>',
  'phone'     => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" width="1em" height="1em"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>',
  'mail'      => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>',
  'map-pin'   => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>',
  'star'      => '<svg viewBox="0 0 24 24" fill="currentColor"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>',
  'layers'    => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2L2 7l10 5 10-5-10-5z"/><path d="M2 17l10 5 10-5"/><path d="M2 12l10 5 10-5"/></svg>',
  'clock'     => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>',
  'users'     => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>',
  'user-plus' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>',
  'shield'    => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>',
  'heart'     => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>',
  'help-circle' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>',
  'cube'      => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2L2 7l10 5 10-5-10-5z"/><path d="M2 17l10 5 10-5"/><path d="M2 12l10 5 10-5"/></svg>',
  'map'       => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>',
  'award'     => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="7"/><polyline points="8.21 13.89 7 23 12 20 17 23 15.79 13.88"/></svg>',
  'whatsapp'  => '<svg viewBox="0 0 24 24" fill="currentColor"><path d="M19.05 4.91A9.82 9.82 0 0 0 12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.91-7.01zm-7.01 15.24c-1.48 0-2.93-.4-4.2-1.15l-.3-.18-3.12.82.83-3.04-.2-.31a8.26 8.26 0 0 1-1.26-4.38c0-4.54 3.7-8.24 8.24-8.24 2.2 0 4.27.86 5.82 2.42a8.17 8.17 0 0 1 2.41 5.83c.01 4.54-3.69 8.23-8.22 8.23zm4.52-6.16c-.25-.12-1.47-.72-1.7-.8-.23-.09-.39-.13-.56.12-.17.25-.64.8-.78.96-.14.17-.29.19-.54.07-.25-.13-1.06-.39-2.02-1.2-.75-.63-1.25-1.41-1.4-1.65-.14-.24-.01-.37.11-.49.11-.11.25-.29.37-.44.12-.15.16-.25.24-.42.08-.17.04-.31-.02-.43-.06-.13-.56-1.34-.77-1.84-.2-.48-.41-.4-.56-.41-.14-.01-.31-.01-.48-.01s-.44.06-.66.31c-.23.25-.87.85-.87 2.07s.89 2.4 1.01 2.57c.13.17 1.75 2.67 4.23 3.74.59.26 1.05.41 1.41.52.59.19 1.13.16 1.56.1.48-.07 1.47-.6 1.68-1.18.21-.58.21-1.08.15-1.18-.07-.1-.23-.16-.48-.28z"/></svg>',
  'book-open' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>',
  'file-text' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>',
  'target'    => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/></svg>',
  'sliders'   => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="4" y1="21" x2="4" y2="14"/><line x1="4" y1="10" x2="4" y2="3"/><line x1="12" y1="21" x2="12" y2="12"/><line x1="12" y1="8" x2="12" y2="3"/><line x1="20" y1="21" x2="20" y2="16"/><line x1="20" y1="12" x2="20" y2="3"/><line x1="1" y1="14" x2="7" y2="14"/><line x1="9" y1="8" x2="15" y2="8"/><line x1="17" y1="16" x2="23" y2="16"/></svg>',
  'thumbs-up' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 9V5a3 3 0 0 0-3-3l-4 9v11h11.28a2 2 0 0 0 2-1.7l1.38-9a2 2 0 0 0-2-2.3zM7 22H4a2 2 0 0 1-2-2v-7a2 2 0 0 1 2-2h3"/></svg>',
  'tool'      => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/></svg>',
];

/**
 * Helper: render an SVG icon by name.
 */
function icon($name) {
  global $icons;
  return $icons[$name] ?? '<!-- icon not found -->';
}
