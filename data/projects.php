<?php
// Mag-dugang ug bag-ong project: kopyaha ang usa ka block ug usba. Optional ang 'link'.
return [
    [
        'title' => 'CIVICLINK 360',
        'tag'   => 'Barangay management & emergency response',
        'desc'  => 'A platform that helps barangays manage residents, deliver public services and coordinate emergencies.',
        'points'=> ['Admin, Resident and Responder portals', 'Role-based access control', 'Incident maps, PDF and Excel reports'],
        'stack' => ['PHP', 'MySQL', 'Bootstrap 5', 'Chart.js', 'Leaflet'],
        'link'  => '',
    ],
    [
        'title' => 'Sellora',
        'tag'   => 'Online shop marketplace',
        'desc'  => 'A buyer and seller marketplace with its own rider delivery service, Sellora Express.',
        'points'=> ['Sign in / sign up, buyer dashboard, Explore page', 'Custom logo and green split-panel UI', 'Deployed on Cloudflare Workers'],
        'stack' => ['Prisma', 'PostgreSQL', 'Cloudflare', 'UI/UX'],
        'link'  => '',
    ],
    [
        'title' => 'BidTrack',
        'tag'   => 'Bidding & procurement system',
        'desc'  => 'A bidding system covering pre-award, bidding and post-award fulfillment, presented as a team research paper.',
        'points'=> ['Presented the pre-award and bidding walkthrough', 'Desktop and mobile screens'],
        'stack' => ['Web App', 'Research', 'Presentation'],
        'link'  => '',
    ],
    [
        'title'  => 'BERMS — Bato Emergency Response',
        'tag'    => 'Municipal emergency reporting & monitoring',
        'desc'   => 'A full-stack emergency response and monitoring system for Bato, Leyte enabling residents to report incidents with GPS and agencies to dispatch and generate monthly reports.',
        'points' => ['Resident SOS reporting, GPS capture & PIN tracking', 'Role-based Admin & Agency Responder dashboards', 'Interactive Leaflet map, PDF & Excel report exports'],
        'stack'  => ['React', 'TypeScript', 'Hono', 'Cloudflare D1', 'Leaflet'],
        'image'  => 'assets/img/projects/berms-preview.png',
        'link'   => 'https://berms-bato-leyte.ericadolfo10.workers.dev',
        'github' => 'https://github.com/EricScripts/berms-bato-leyte',
    ],
];
