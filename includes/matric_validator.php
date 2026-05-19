<?php
/**
 * FULafia Matric Number Validator
 * Scoped to Faculty of Computing: CSC, CYB, IFT
 */

const FULAFIA_FACULTY_CODE  = 'CP';
const FULAFIA_DEPARTMENTS   = ['CSC', 'CYB', 'IFT'];
const FULAFIA_PROG_CODES    = ['PG', 'PT', 'CV', 'RE'];

const FULAFIA_DEPT_NAMES = [
    'CSC' => 'Computer Science',
    'CYB' => 'Cybersecurity',
    'IFT' => 'Information Technology',
];

/**
 * Validate a FULafia matric number.
 * Returns ['valid' => bool, 'type' => string, 'dept_abbr' => string|null, 'error' => string]
 */
function validateStudentId(string $input): array {
    $id = strtoupper(trim($input));

    if (preg_match('/^(\d{4})\/([A-Z]{2})\/([A-Z]{2,3})\/(\d{3,5})$/', $id, $m)) {
        [, $year, $seg2, $seg3] = $m;

        $currentYear = (int)date('Y');
        if ((int)$year < 2000 || (int)$year > $currentYear + 1) {
            return ['valid' => false, 'type' => 'INVALID', 'dept_abbr' => null,
                    'error' => 'Matric year out of range.'];
        }

        $validSeg2 = array_merge([FULAFIA_FACULTY_CODE], FULAFIA_PROG_CODES);
        if (!in_array($seg2, $validSeg2)) {
            return ['valid' => false, 'type' => 'INVALID', 'dept_abbr' => null,
                    'error' => 'This system only accepts Faculty of Computing matric numbers (CP).'];
        }

        if (!in_array($seg3, FULAFIA_DEPARTMENTS)) {
            return ['valid' => false, 'type' => 'INVALID', 'dept_abbr' => null,
                    'error' => 'Department not recognised. Accepted: CSC, CYB, IFT.'];
        }

        $type = in_array($seg2, FULAFIA_PROG_CODES) ? 'MATRIC_' . $seg2 : 'MATRIC_UTME_DE';
        return ['valid' => true, 'type' => $type, 'dept_abbr' => $seg3, 'error' => ''];
    }

    return ['valid' => false, 'type' => 'INVALID', 'dept_abbr' => null,
            'error' => 'Invalid format. Expected: YYYY/CP/CSC/0001'];
}

function getProgrammeType(string $validatedType): string {
    $map = [
        'MATRIC_UTME_DE' => 'UTME',
        'MATRIC_PG'      => 'PG',
        'MATRIC_PT'      => 'PT',
        'MATRIC_CV'      => 'CV',
        'MATRIC_RE'      => 'RE',
    ];
    return $map[$validatedType] ?? 'UTME';
}

function getDeptFullName(string $abbr): string {
    return FULAFIA_DEPT_NAMES[$abbr] ?? $abbr;
}
