#!/usr/bin/env node
/**
 * Syncs all 100 BioEazy NEET Mock Tests (18,000 MCQs) from the public
 * Google Sites pages into data/tests/<testId>.json.
 *
 * Usage:
 *   node scripts/sync-all-tests.mjs           # Sync all 100 tests
 *   node scripts/sync-all-tests.mjs challenger-test-1 mega-test-1
 */

import fs from 'node:fs';
import path from 'node:path';
import vm from 'node:vm';

const ALL_SLUGS = [
  ...Array.from({ length: 30 }, (_, i) => ({ id: `challenger-test-${i + 1}`, series: 'challenger', title: `CHALLENGER TEST - ${i + 1}` })),
  ...Array.from({ length: 10 }, (_, i) => ({ id: `progress-test-${i + 1}`, series: 'progress', title: `PROGRESS TEST - ${i + 1}` })),
  ...Array.from({ length: 10 }, (_, i) => ({ id: `11th-master-test-${i + 1}`, series: 'master-11', title: `11TH MASTER TEST - ${i + 1}` })),
  ...Array.from({ length: 10 }, (_, i) => ({ id: `12th-master-test-${i + 1}`, series: 'master-12', title: `12th MASTER TEST - ${i + 1}` })),
  ...Array.from({ length: 20 }, (_, i) => ({ id: `mega-test-${i + 1}`, series: 'mega', title: `MEGA TEST - ${i + 1}` })),
  ...Array.from({ length: 4 }, (_, i) => ({ id: `assertion-reasoning-${i + 1}`, series: 'analytica', title: `ASSERTION-REASONING - ${i + 1}` })),
  ...Array.from({ length: 4 }, (_, i) => ({ id: `statement-based-${i + 1}`, series: 'analytica', title: `STATEMENT BASED - ${i + 1}` })),
  ...Array.from({ length: 3 }, (_, i) => ({ id: `column-i-ii-match-${i + 1}`, series: 'analytica', title: `COLUMN I & II MATCH - ${i + 1}` })),
  ...Array.from({ length: 3 }, (_, i) => ({ id: `multiple-statements-${i + 1}`, series: 'analytica', title: `MULTIPLE STATEMENTS - ${i + 1}` })),
  ...Array.from({ length: 3 }, (_, i) => ({ id: `seq-arrangement-${i + 1}`, series: 'analytica', title: `SEQUENCE ARRANGEMENT - ${i + 1}` })),
  ...Array.from({ length: 3 }, (_, i) => ({ id: `diagram-based-${i + 1}`, series: 'analytica', title: `DIAGRAM BASED - ${i + 1}` }))
];

const KEYS = ['A', 'B', 'C', 'D'];
const DEFAULT_SUBJECTS = ['Physics', 'Chemistry', 'Botany', 'Zoology'];

function decodeEntities(str) {
  return str
    .replace(/&quot;/g, '"')
    .replace(/&lt;/g, '<')
    .replace(/&gt;/g, '>')
    .replace(/&amp;/g, '&')
    .replace(/&#39;/g, "'");
}

function createDomStub() {
  const noopEl = () => ({
    style: {},
    classList: { add() {}, remove() {}, toggle() {}, contains() { return false; } },
    addEventListener() {},
    appendChild() {},
    setAttribute() {},
    querySelectorAll() { return []; },
    querySelector() { return noopEl(); },
    innerHTML: '',
    textContent: '',
    value: ''
  });
  return {
    getElementById: noopEl,
    querySelector: noopEl,
    querySelectorAll: () => [],
    createElement: noopEl,
    addEventListener() {},
    body: noopEl()
  };
}

function inferSubject(q, idx, chapters, subjects) {
  if (typeof q.s === 'number' && subjects[q.s]) return subjects[q.s];
  if (typeof q.s === 'string') return q.s;
  const ch = typeof q.c === 'number' ? chapters[q.c] || '' : q.ch || '';
  const chLower = ch.toLowerCase();
  if (chLower.includes('chem') || chLower.includes('atom') || chLower.includes('bond') || chLower.includes('thermo') || chLower.includes('equilib') || chLower.includes('redox') || chLower.includes('electro') || chLower.includes('organic') || chLower.includes('hydrocarbon') || chLower.includes('solution') || chLower.includes('kinetic')) {
    if (!chLower.includes('kinetic theory') && !chLower.includes('thermodynamics (physics)')) return 'Chemistry';
  }
  const quarter = Math.floor(idx / 45);
  return DEFAULT_SUBJECTS[quarter] || 'Biology';
}

function mapQuestionType(rawType, idPrefix, q) {
  if (idPrefix.startsWith('assertion-reasoning')) return 'ASSERTION_REASONING';
  if (idPrefix.startsWith('statement-based')) return 'STATEMENT_BASED';
  if (idPrefix.startsWith('column-i-ii-match')) return 'COLUMN_MATCH';
  if (idPrefix.startsWith('multiple-statements')) return 'MULTIPLE_STATEMENTS';
  if (idPrefix.startsWith('seq-arrangement')) return 'SEQUENCE';
  if (idPrefix.startsWith('diagram-based')) return 'DIAGRAM_BASED';

  switch (rawType) {
    case 'ar': return 'ASSERTION_REASONING';
    case 'stmt':
    case 'twost': return 'STATEMENT_BASED';
    case 'match': return 'COLUMN_MATCH';
    case 'multi': return 'MULTIPLE_STATEMENTS';
    case 'seq': return 'SEQUENCE';
    default:
      if (q.assertion && q.reason) return 'ASSERTION_REASONING';
      if ((q.as && q.re) || (q.s1 && q.s2)) return 'STATEMENT_BASED';
      if (q.col1 || q.c1) return 'COLUMN_MATCH';
      if (q.stmts) return 'MULTIPLE_STATEMENTS';
      return 'STANDARD';
  }
}

function normalizeQuestion(rawQ, idx, testMeta, chapters, subjects) {
  let q = rawQ;
  if (Array.isArray(rawQ)) {
    // Tuple format: [subjectIdx, chapter, typeCode, prompt, choicesArrayOrCorrectIdx, explanation]
    const typeCodeMap = { N: 'std', A: 'ar', S: 'stmt', M: 'match' };
    const mappedType = typeCodeMap[rawQ[2]] || 'std';
    const stdAR = [
      'Both A and R are true and R is the correct explanation of A',
      'Both A and R are true but R is NOT the correct explanation of A',
      'A is true but R is false',
      'A is false but R is true'
    ];
    const stdStmt = [
      'Both Statement I and Statement II are correct',
      'Both Statement I and Statement II are incorrect',
      'Statement I is correct but Statement II is incorrect',
      'Statement I is incorrect but Statement II is correct'
    ];
    const hasChoicesArr = Array.isArray(rawQ[4]);
    q = {
      s: rawQ[0],
      ch: rawQ[1],
      t: mappedType,
      q: String(rawQ[3] || '').replace(/<br\s*\/?>/gi, '\n'),
      o: hasChoicesArr ? rawQ[4] : (mappedType === 'ar' ? stdAR : stdStmt),
      a: hasChoicesArr ? 0 : (typeof rawQ[4] === 'number' ? rawQ[4] : 0),
      e: rawQ[5] || ''
    };
  }

  const type = mapQuestionType(q.t, testMeta.id, q);
  const subject = inferSubject(q, idx, chapters, subjects);
  const chapter = typeof q.c === 'number' ? (chapters[q.c] || '') : (q.ch || '');

  const choices = (q.o || []).slice(0, 4).map((text, i) => ({
    key: KEYS[i],
    text: String(text ?? '')
  }));

  const correctIdx = typeof q.a === 'number' ? q.a : 0;
  const correctKey = KEYS[correctIdx] || 'A';

  const out = {
    id: `${testMeta.id}-q${idx + 1}`,
    number: idx + 1,
    subject,
    chapter,
    type,
    prompt: q.q || q.p || (type === 'ASSERTION_REASONING'
      ? 'Read the Assertion (A) and Reason (R) carefully and choose the correct option:'
      : type === 'STATEMENT_BASED'
      ? 'Read Statement I and Statement II and choose the correct option:'
      : type === 'COLUMN_MATCH'
      ? 'Match Column I with Column II and select the correct option:'
      : type === 'MULTIPLE_STATEMENTS'
      ? 'Consider the following statements and choose the correct option:'
      : ''),
    choices,
    correctKey,
    solution: q.e || ''
  };

  if (q.assertion && q.reason) {
    out.assertion = q.assertion;
    out.reason = q.reason;
  } else if (q.as && q.re) {
    if (type === 'ASSERTION_REASONING') {
      out.assertion = q.as;
      out.reason = q.re;
    } else {
      out.statements = [`Statement I: ${q.as}`, `Statement II: ${q.re}`];
    }
  } else if (q.s1 && q.s2) {
    out.statements = [`Statement I: ${q.s1}`, `Statement II: ${q.s2}`];
  }

  const stmtsSource = Array.isArray(q.stmts) ? q.stmts : (Array.isArray(q.st) ? q.st : null);
  if (stmtsSource && stmtsSource.length > 0) {
    const textStmts = [];
    for (const item of stmtsSource) {
      if (typeof item === 'string' && item.trim().startsWith('<svg')) {
        out.diagramSvg = item;
      } else {
        textStmts.push(item);
      }
    }
    if (textStmts.length > 0) {
      out.statements = textStmts;
    }
  }

  const col1 = q.col1 || q.c1;
  const col2 = q.col2 || q.c2;
  if (Array.isArray(col1) && Array.isArray(col2)) {
    const len = Math.max(col1.length, col2.length);
    const rows = [];
    for (let r = 0; r < len; r++) {
      rows.push([col1[r] || '', col2[r] || '']);
    }
    out.matchColumns = {
      leftHeader: 'Column I',
      rightHeader: 'Column II',
      rows
    };
  }

  if (q.svg || q.diag || q.d) {
    const svgCandidate = q.svg || q.diag || q.d;
    if (typeof svgCandidate === 'string' && svgCandidate.includes('<svg')) {
      out.diagramSvg = svgCandidate;
    }
  }

  return out;
}

async function fetchAndExtractTest(meta) {
  const url = `https://sites.google.com/view/bioeazy/${meta.id}`;
  const res = await fetch(url);
  if (!res.ok) {
    throw new Error(`HTTP ${res.status} for ${url}`);
  }
  const html = await res.text();
  const matches = [...html.matchAll(/data-code="([^"]+)"/g)];
  if (matches.length === 0) {
    throw new Error(`No data-code embed found on ${meta.id}`);
  }

  // Pick the largest data-code block (the quiz embed)
  const largest = matches.reduce((best, cur) => (cur[1].length > best[1].length ? cur : best), matches[0]);
  const decoded = decodeEntities(largest[1]);

  const scriptMatches = [...decoded.matchAll(/<script[^>]*>([\s\S]*?)<\/script>/gi)];
  if (scriptMatches.length === 0) {
    throw new Error(`No <script> block found in embed for ${meta.id}`);
  }
  const scriptCode = scriptMatches.reduce((best, cur) => (cur[1].length > best.length ? cur[1] : best), '');

  const docStub = createDomStub();
  const context = vm.createContext({
    document: docStub,
    window: { addEventListener() {}, document: docStub, localStorage: { getItem() { return null; }, setItem() {}, removeItem() {} } },
    localStorage: { getItem() { return null; }, setItem() {}, removeItem() {} },
    setInterval() { return 0; },
    clearInterval() {},
    setTimeout() { return 0; },
    clearTimeout() {},
    console
  });

  vm.runInContext(scriptCode, context, { timeout: 5000 });

  const rawQuestions = context.QS || context.QUESTIONS || context.questions || [];
  const chapters = Array.isArray(context.C) ? context.C : [];
  const subjects = Array.isArray(context.SUB) ? context.SUB : DEFAULT_SUBJECTS;

  if (!Array.isArray(rawQuestions) || rawQuestions.length === 0) {
    throw new Error(`Extracted 0 questions for ${meta.id}`);
  }

  const questions = rawQuestions.map((q, idx) => normalizeQuestion(q, idx, meta, chapters, subjects));

  return {
    testId: meta.id,
    series: meta.series,
    title: meta.title,
    durationMinutes: 180,
    totalMarks: questions.length * 4,
    marking: { correct: 4, incorrect: -1, unattempted: 0 },
    questions
  };
}

const filterIds = process.argv.slice(2);
const targets = filterIds.length > 0
  ? ALL_SLUGS.filter((t) => filterIds.includes(t.id))
  : ALL_SLUGS;

const outDir = path.resolve('data', 'tests');
fs.mkdirSync(outDir, { recursive: true });

let success = 0;
let failed = 0;
let totalQuestions = 0;
const CONCURRENCY = 6;

for (let i = 0; i < targets.length; i += CONCURRENCY) {
  const batch = targets.slice(i, i + CONCURRENCY);
  const results = await Promise.allSettled(
    batch.map(async (meta) => {
      const payload = await fetchAndExtractTest(meta);
      const outFile = path.join(outDir, `${meta.id}.json`);
      fs.writeFileSync(outFile, JSON.stringify(payload), 'utf8');
      return payload;
    })
  );

  results.forEach((r, idx) => {
    const meta = batch[idx];
    if (r.status === 'fulfilled') {
      success++;
      totalQuestions += r.value.questions.length;
      console.log(`[OK] ${meta.id}: ${r.value.questions.length} questions`);
    } else {
      failed++;
      console.error(`[FAIL] ${meta.id}: ${r.reason.message}`);
    }
  });
}

console.log(`\nSync complete: ${success}/${targets.length} tests succeeded (${totalQuestions} total MCQs), ${failed} failed.`);
