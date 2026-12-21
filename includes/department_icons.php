<?php

/**
 * Returns an inline SVG icon matching a hospital department/service name.
 */
function hospital_department_icon(string $department_name): string
{
    $name = strtolower(trim($department_name));
    $svg_open = '<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">';
    $svg_close = '</svg>';

    $matches = [
        // Heart / ECG pulse
        [['cardio', 'heart', 'cardiac', 'vascular'],
            '<path d="M19.5 12.6 12 20l-7.5-7.4a4.9 4.9 0 0 1 7-6.9l.5.5.5-.5a4.9 4.9 0 0 1 7 6.9Z"/>'
            . '<path d="M3.5 12h4l1.5-3 2 6 1.5-3h3"/>'],

        // Brain / nervous system
        [['neuro', 'brain', 'nerve', 'spine'],
            '<path d="M9.5 4a2.5 2.5 0 0 0-2.4 3.2A3 3 0 0 0 5 10a3 3 0 0 0 .8 2A3 3 0 0 0 5 14a3 3 0 0 0 2.1 2.9A2.5 2.5 0 0 0 9.5 20a2.5 2.5 0 0 0 2.5-2.5v-11A2.5 2.5 0 0 0 9.5 4Z"/>'
            . '<path d="M14.5 4A2.5 2.5 0 0 1 16.9 7.2 3 3 0 0 1 19 10a3 3 0 0 1-.8 2A3 3 0 0 1 19 14a3 3 0 0 1-2.1 2.9A2.5 2.5 0 0 1 14.5 20 2.5 2.5 0 0 1 12 17.5v-11A2.5 2.5 0 0 1 14.5 4Z"/>'],

        // Skin / droplet & gentle sparkle
        [['derma', 'skin', 'hair', 'nail', 'cosmetic'],
            '<path d="M12 3s6.5 6.8 6.5 11a6.5 6.5 0 0 1-13 0C5.5 9.8 12 3 12 3Z"/>'
            . '<path d="M9.5 14.5a2.5 2.5 0 0 0 2.5 2.5"/>'
            . '<path d="M19 4v3m-1.5-1.5h3"/>'],

        // Bone / joint
        [['ortho', 'bone', 'joint', 'fracture', 'muscle', 'sports'],
            '<path d="M17.5 3.5a2.5 2.5 0 0 0-2.3 3.4L6.9 15.2A2.5 2.5 0 1 0 5 19.5a2.5 2.5 0 0 0 3.8-.7 2.5 2.5 0 0 0 .1-1.9l8.3-8.3a2.5 2.5 0 1 0 .3-5.1Z"/>'],

        // Baby / child care
        [['pediatr', 'paediatr', 'child', 'baby', 'infant', 'neonat', 'kid'],
            '<circle cx="12" cy="12" r="8.5"/>'
            . '<path d="M12 3.5c1.6 0 2.2 1.2 1.8 2.2-.3.7-1.2 1.1-1.8.8"/>'
            . '<path d="M9 11h.01M15 11h.01"/>'
            . '<path d="M9.5 15a3.5 3.5 0 0 0 5 0"/>'],

        // Stethoscope / general medicine
        [['general', 'medicine', 'physician', 'family', 'primary', 'internal', 'checkup', 'clinic'],
            '<path d="M6 3v5a4 4 0 0 0 8 0V3"/>'
            . '<path d="M5 3h2m6 0h2"/>'
            . '<path d="M10 12v3a5 5 0 0 0 10 0v-2"/>'
            . '<circle cx="20" cy="11" r="2"/>'],

        // Dental / tooth
        [['dental', 'dentist', 'tooth', 'teeth', 'oral'],
            '<path d="M8.5 3.5c-2.5 0-4 2-4 4.5 0 2.8 1.5 5 2 8.2.3 2 1 4.3 2.4 4.3 1.2 0 1.4-2.8 2-4.6.4-1.2 1.8-1.2 2.2 0 .6 1.8.8 4.6 2 4.6 1.4 0 2.1-2.3 2.4-4.3.5-3.2 2-5.4 2-8.2 0-2.5-1.5-4.5-4-4.5-1.5 0-2.4.8-3.5.8s-2-.8-3.5-.8Z"/>'],

        // Eye / vision
        [['ophthalm', 'eye', 'vision', 'retina', 'optic'],
            '<path d="M2.5 12S6.2 5.5 12 5.5 21.5 12 21.5 12 17.8 18.5 12 18.5 2.5 12 2.5 12Z"/>'
            . '<circle cx="12" cy="12" r="3"/>'],

        // ENT / ear
        [['\bent\b', 'ear', 'nose', 'throat', 'audio'],
            '<path d="M6 10a6 6 0 1 1 11.4 2.6c-.8 1.7-2.2 2.4-2.9 3.8A3.2 3.2 0 0 1 8.6 16"/>'
            . '<path d="M9.5 10a2.5 2.5 0 1 1 4.7 1.2c-.5 1-1.6 1.3-1.8 2.6"/>'],

        // Gynecology / maternity
        [['gynec', 'gynaec', 'obstet', 'matern', 'women', 'fertil'],
            '<circle cx="12" cy="8.5" r="4.5"/>'
            . '<path d="M12 13v7.5"/>'
            . '<path d="M9 17.5h6"/>'],

        // Emergency / trauma / ICU
        [['emerg', 'trauma', 'icu', 'critical', 'urgent', 'casualty'],
            '<path d="M12 3 4 6.5v5.3C4 16.5 7.4 20.1 12 21c4.6-.9 8-4.5 8-9.2V6.5L12 3Z"/>'
            . '<path d="M12 8.5v7M8.5 12h7"/>'],

        // Laboratory / pathology
        [['lab', 'pathol', 'blood', 'microbi', 'test'],
            '<path d="M9 3h6"/>'
            . '<path d="M10 3v6.5L5.2 18a2 2 0 0 0 1.7 3h10.2a2 2 0 0 0 1.7-3L14 9.5V3"/>'
            . '<path d="M8 15h8"/>'],

        // Radiology / imaging
        [['radiol', 'imaging', 'scan', 'x-ray', 'xray', 'mri', 'diagnos'],
            '<path d="M4 8V6a2 2 0 0 1 2-2h2M16 4h2a2 2 0 0 1 2 2v2M20 16v2a2 2 0 0 1-2 2h-2M8 20H6a2 2 0 0 1-2-2v-2"/>'
            . '<circle cx="12" cy="12" r="3.5"/>'],

        // Pharmacy / medication
        [['pharmac', 'drug', 'medicati'],
            '<path d="m10.5 20.5 10-10a4.95 4.95 0 1 0-7-7l-10 10a4.95 4.95 0 1 0 7 7Z"/>'
            . '<path d="m8.5 8.5 7 7"/>'],

        // Pulmonology / respiratory
        [['pulmon', 'lung', 'respir', 'chest', 'asthma'],
            '<path d="M12 4v8"/>'
            . '<path d="M12 9c-1.8 0-3 1.2-3.5 3.3l-.9 4A2.6 2.6 0 0 0 10.1 19.5c.9 0 1.4-.6 1.4-1.6V12"/>'
            . '<path d="M12 9c1.8 0 3 1.2 3.5 3.3l.9 4a2.6 2.6 0 0 1-2.5 3.2c-.9 0-1.4-.6-1.4-1.6V12"/>'
            . '<path d="M9.5 12H7a3 3 0 0 0-3 3v1a3 3 0 0 0 3 3h1"/>'
            . '<path d="M14.5 12H17a3 3 0 0 1 3 3v1a3 3 0 0 1-3 3h-1"/>'],

        // Psychiatry / mental health
        [['psych', 'mental', 'counsel', 'behavior'],
            '<path d="M12 20a7 7 0 0 0 7-7c0-2.8-1.5-5.3-3.9-6.6A7.5 7.5 0 0 0 5 13a7 7 0 0 0 7 7Z"/>'
            . '<path d="M12 9v4l2.5 1.5"/>'],

        // Urology / nephrology
        [['urol', 'nephr', 'kidney', 'renal'],
            '<path d="M12 3a6 6 0 0 0-6 6c0 4.5 6 12 6 12s6-7.5 6-12a6 6 0 0 0-6-6Z"/>'
            . '<circle cx="12" cy="9.5" r="2"/>'],

        // Gastroenterology
        [['gastro', 'digest', 'stomach', 'liver', 'hepat'],
            '<path d="M12 3v5c0 2 1.8 2.8 3.6 3.2 2.4.5 3.4 2.4 3.4 4.8a4.5 4.5 0 0 1-4.5 4.5c-2.5 0-4.2-1.8-6-1.8-1.7 0-3.5 1.2-3.5-1.2 0-2.4 2-3.6 2-5.5 0-1.9-1-3.3-1-4.8"/>'],

        // Physiotherapy / rehab
        [['physio', 'rehab', 'therap'],
            '<circle cx="13" cy="5" r="2"/>'
            . '<path d="m7 12 3-3 4 1 3 3"/>'
            . '<path d="m11 10-2 5 4 2 1 4"/>'
            . '<path d="m9 15-3 5"/>'],

        // Surgery
        [['surg', 'operat'],
            '<rect x="3" y="3" width="18" height="18" rx="4"/>'
            . '<path d="M12 8v8M8 12h8"/>'],
    ];

    foreach ($matches as [$keywords, $paths]) {
        foreach ($keywords as $keyword) {
            if (str_contains($name, $keyword)) {
                return $svg_open . $paths . $svg_close;
            }
        }
    }

    // Default medical cross icon for any other custom department
    return $svg_open
        . '<rect x="3" y="3" width="18" height="18" rx="4"/>'
        . '<path d="M12 8v8M8 12h8"/>'
        . $svg_close;
}
