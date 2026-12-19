/**
 * BioEazy NEET Mock Test Catalog (6 Test Series, 100 Mock Tests, 18,000 MCQs)
 */

export const APP_ROOT_URL = new URL('../', import.meta.url).href;

const buildRange = (prefixTitle, prefixId, count, seriesId, subCategory = null) => {
  const items = [];
  for (let i = 1; i <= count; i++) {
    items.push({
      id: `${prefixId}-${i}`,
      title: `${prefixTitle} - ${i}`,
      number: i,
      seriesId,
      subCategory,
      questionCount: 180,
      durationMinutes: 180,
      totalMarks: 720
    });
  }
  return items;
};

export const TEST_SERIES = [
  {
    id: 'challenger',
    title: 'BIOEAZY CHALLENGER TEST SERIES: Chapter wise Test',
    description: '30 full-length chapter-wise NEET mock tests for targeted mastery.',
    tests: buildRange('CHALLENGER TEST', 'challenger-test', 30, 'challenger')
  },
  {
    id: 'progress',
    title: 'BIOEAZY PROGRESS TEST SERIES: Test Across Multiple Chapters',
    description: '10 cumulative multi-chapter tests to track progression.',
    tests: buildRange('PROGRESS TEST', 'progress-test', 10, 'progress')
  },
  {
    id: 'master-11',
    title: 'BIOEAZY 11th MASTER TEST SERIES: Complete Class 11th NEET Practice',
    description: '10 full Class 11th syllabus NEET mock tests.',
    tests: buildRange('11TH MASTER TEST', '11th-master-test', 10, 'master-11')
  },
  {
    id: 'master-12',
    title: 'BIOEAZY 12th MASTER TEST SERIES - Complete Class 12th NEET Practice',
    description: '10 full Class 12th syllabus NEET mock tests.',
    tests: buildRange('12th MASTER TEST', '12th-master-test', 10, 'master-12')
  },
  {
    id: 'mega',
    title: 'BIOEAZY MEGA TEST SERIES: Complete NEET Syllabus Practice',
    description: '20 complete NEET syllabus mock test papers (Class 11 + 12).',
    tests: buildRange('MEGA TEST', 'mega-test', 20, 'mega')
  },
  {
    id: 'analytica',
    title: 'BIOEAZY ANALYTICA TEST SERIES',
    description: '20 specialized tests grouped by NEET analytical question formats.',
    subCategories: [
      'Assertion - Reasoning Type',
      'Statement Correct-Incorrect Type',
      'Column I & II Match Type',
      'Multiple Statements Type',
      'Sequence Arrangement Type',
      'NCERT Diagram Based'
    ],
    tests: [
      ...buildRange('ASSERTION-REASONING', 'assertion-reasoning', 4, 'analytica', 'Assertion - Reasoning Type'),
      ...buildRange('STATEMENT BASED', 'statement-based', 4, 'analytica', 'Statement Correct-Incorrect Type'),
      ...buildRange('COLUMN I & II MATCH', 'column-i-ii-match', 3, 'analytica', 'Column I & II Match Type'),
      ...buildRange('MULTIPLE STATEMENTS', 'multiple-statements', 3, 'analytica', 'Multiple Statements Type'),
      ...buildRange('SEQUENCE ARRANGEMENT', 'seq-arrangement', 3, 'analytica', 'Sequence Arrangement Type'),
      ...buildRange('DIAGRAM BASED', 'diagram-based', 3, 'analytica', 'NCERT Diagram Based')
    ]
  }
];

export const ALL_TESTS = TEST_SERIES.flatMap((series) => series.tests);

export const FEATURED_READY_IDS = new Set([
  'challenger-test-1',
  'assertion-reasoning-1',
  'mega-test-1'
]);

export function findTestById(testId) {
  return ALL_TESTS.find((t) => t.id === testId) || null;
}

export async function syncCustomTests() {
  try {
    const res = await fetch(`${APP_ROOT_URL}data/custom-tests.json`, { cache: 'no-store' });
    if (!res.ok) return;
    const customList = await res.json();
    if (!Array.isArray(customList)) return;
    for (const item of customList) {
      if (!item || !item.id || ALL_TESTS.some((t) => t.id === item.id)) continue;
      const targetSeries = TEST_SERIES.find((s) => s.id === item.seriesId) || TEST_SERIES[0];
      targetSeries.tests.push(item);
      ALL_TESTS.push(item);
    }
  } catch {
    // Ignore if custom-tests.json is unavailable
  }
}

/**
 * Loads full test JSON from data/tests/<testId>.json if available.
 * Otherwise builds a lightweight preview bank with representative NEET questions
 * so every test in the 100-test catalog is immediately launchable.
 */
export async function loadTestData(testId) {
  const meta = findTestById(testId);
  if (!meta) return null;

  try {
    const res = await fetch(`${APP_ROOT_URL}data/tests/${encodeURIComponent(testId)}.json`, { cache: 'no-store' });
    if (res.ok) {
      const data = await res.json();
      return {
        ...meta,
        ...data,
        isImportedBank: true
      };
    }
  } catch {
    // Fallback to preview bank below
  }

  return {
    ...meta,
    isImportedBank: false,
    marking: { correct: 4, incorrect: -1, unattempted: 0 },
    questions: [
      {
        id: `${testId}-q1`,
        number: 1,
        subject: 'Physics',
        chapter: 'Units & Measurements',
        type: 'STANDARD',
        prompt: `[Sample Preview — ${meta.title}] Which of the following pairs has the same dimensional formula?`,
        choices: [
          { key: 'A', text: 'Work and Torque' },
          { key: 'B', text: 'Force and Pressure' },
          { key: 'C', text: 'Momentum and Impulse rate' },
          { key: 'D', text: 'Power and Energy' }
        ],
        correctKey: 'A',
        solution: 'Both Work (F·d) and Torque (r × F) have the dimensional formula [ML²T⁻²]. Import the full 180-question JSON bank for this test using scripts/import-questions.mjs.'
      },
      {
        id: `${testId}-q2`,
        number: 2,
        subject: 'Chemistry',
        chapter: 'Atomic Structure',
        type: 'STATEMENT_BASED',
        prompt: 'Read the following two statements and choose the correct option:',
        statements: [
          'Statement I: The energy of an electron in a hydrogen atom depends only on the principal quantum number (n).',
          'Statement II: Two electrons in the same orbital must have opposite spins.'
        ],
        choices: [
          { key: 'A', text: 'Both Statement I and Statement II are correct' },
          { key: 'B', text: 'Both Statement I and Statement II are incorrect' },
          { key: 'C', text: 'Statement I is correct but Statement II is incorrect' },
          { key: 'D', text: 'Statement I is incorrect but Statement II is correct' }
        ],
        correctKey: 'A',
        solution: 'For single-electron species like H, energy depends solely on n. By Pauli exclusion principle, two electrons in the same orbital have opposite spins (+1/2 and -1/2).'
      },
      {
        id: `${testId}-q3`,
        number: 3,
        subject: 'Botany',
        chapter: 'Cell: The Unit of Life',
        type: 'COLUMN_MATCH',
        prompt: 'Match Column I (Organelle) with Column II (Function) and select the correct option:',
        matchColumns: {
          leftHeader: 'Column I',
          rightHeader: 'Column II',
          rows: [
            ['A. Mitochondria', '1. Packaging of materials'],
            ['B. Golgi apparatus', '2. ATP synthesis'],
            ['C. Lysosome', '3. Protein synthesis'],
            ['D. Ribosome', '4. Intracellular digestion']
          ]
        },
        choices: [
          { key: 'A', text: 'A-2, B-1, C-4, D-3' },
          { key: 'B', text: 'A-1, B-2, C-3, D-4' },
          { key: 'C', text: 'A-2, B-4, C-1, D-3' },
          { key: 'D', text: 'A-3, B-1, C-4, D-2' }
        ],
        correctKey: 'A',
        solution: 'Mitochondria synthesize ATP, Golgi apparatus packages materials, Lysosomes perform intracellular digestion via hydrolytic enzymes, and Ribosomes synthesize proteins.'
      },
      {
        id: `${testId}-q4`,
        number: 4,
        subject: 'Zoology',
        chapter: 'Human Physiology',
        type: 'SEQUENCE',
        prompt: 'Arrange the following parts of the human respiratory tract in the correct sequence of air entry during inspiration:',
        statements: [
          '1. Trachea',
          '2. Pharynx',
          '3. Alveoli',
          '4. Bronchioles',
          '5. Larynx'
        ],
        choices: [
          { key: 'A', text: '2 → 5 → 1 → 4 → 3' },
          { key: 'B', text: '5 → 2 → 1 → 4 → 3' },
          { key: 'C', text: '2 → 1 → 5 → 4 → 3' },
          { key: 'D', text: '1 → 2 → 5 → 3 → 4' }
        ],
        correctKey: 'A',
        solution: 'Inhaled air passes through Pharynx (2) → Larynx (5) → Trachea (1) → Bronchi & Bronchioles (4) → Alveoli (3).'
      }
    ]
  };
}
