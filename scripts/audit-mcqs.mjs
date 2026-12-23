#!/usr/bin/env node
import fs from 'node:fs';
import path from 'node:path';

const testsDir = path.resolve('data', 'tests');
const files = fs.readdirSync(testsDir).filter((f) => f.endsWith('.json')).sort();

let totalQuestions = 0;
let validQuestions = 0;
let missingStem = 0;
let missingOptions = 0;
let duplicateOptions = 0;
let invalidCorrectKey = 0;
let missingCategory = 0;
let brokenFormatting = 0;
let missingSolution = 0;
let duplicateWithinTest = 0;
let duplicateAcrossTests = 0;

const globalSignatures = new Map();
const flaggedSamples = [];

function normalizeText(s) {
  return String(s || '')
    .toLowerCase()
    .replace(/\s+/g, ' ')
    .trim();
}

for (const file of files) {
  const testId = file.replace(/\.json$/, '');
  const data = JSON.parse(fs.readFileSync(path.join(testsDir, file), 'utf8'));
  const questions = Array.isArray(data.questions) ? data.questions : [];
  const seenInTest = new Set();

  for (const q of questions) {
    totalQuestions++;
    let hasIssue = false;

    // 1. Check stem/content
    const hasPrompt = Boolean(q.prompt && q.prompt.trim().length > 0);
    const hasAR = Boolean(q.assertion && q.reason);
    const hasStmts = Array.isArray(q.statements) && q.statements.length > 0;
    const hasMatch = Boolean(q.matchColumns && Array.isArray(q.matchColumns.rows) && q.matchColumns.rows.length > 0);
    const hasSvg = Boolean(q.diagramSvg && q.diagramSvg.includes('<svg'));

    if (!hasPrompt && !hasAR && !hasStmts && !hasMatch && !hasSvg) {
      missingStem++;
      hasIssue = true;
      if (flaggedSamples.length < 15) flaggedSamples.push(`${testId} Q${q.number}: Missing question stem`);
    }

    // 2. Check 4 choices
    const choices = Array.isArray(q.choices) ? q.choices : [];
    const emptyChoice = choices.some((c) => !c || String(c.text ?? '').trim() === '');
    if (choices.length !== 4 || emptyChoice) {
      missingOptions++;
      hasIssue = true;
      if (flaggedSamples.length < 15) flaggedSamples.push(`${testId} Q${q.number}: Missing/empty options (${choices.length})`);
    } else {
      const uniqueChoices = new Set(choices.map((c) => normalizeText(c.text)));
      if (uniqueChoices.size < 4) {
        duplicateOptions++;
        hasIssue = true;
        if (flaggedSamples.length < 15) flaggedSamples.push(`${testId} Q${q.number}: Duplicate option text`);
      }
    }

    // 3. Check correctKey
    if (!['A', 'B', 'C', 'D'].includes(String(q.correctKey || '').toUpperCase())) {
      invalidCorrectKey++;
      hasIssue = true;
      if (flaggedSamples.length < 15) flaggedSamples.push(`${testId} Q${q.number}: Invalid correctKey "${q.correctKey}"`);
    }

    // 4. Check subject & chapter
    if (!q.subject || !q.chapter) {
      missingCategory++;
    }

    // 5. Check broken HTML/SVG or encoding artifacts
    const blob = [q.prompt, q.assertion, q.reason, q.solution, ...choices.map((c) => c.text)].join(' ');
    if (blob.includes('\uFFFD') || /\bundefined\b|\bNaN\b/.test(blob)) {
      brokenFormatting++;
      hasIssue = true;
      if (flaggedSamples.length < 15) flaggedSamples.push(`${testId} Q${q.number}: Formatting/encoding artifact`);
    }
    if (q.diagramSvg && !q.diagramSvg.includes('</svg>')) {
      brokenFormatting++;
      hasIssue = true;
      if (flaggedSamples.length < 15) flaggedSamples.push(`${testId} Q${q.number}: Unclosed SVG tag`);
    }

    // 6. Check solution
    if (!q.solution || q.solution.trim() === '') {
      missingSolution++;
    }

    // 7. Duplicate check
    const sig = normalizeText(
      [q.prompt, q.assertion, q.reason, ...(q.statements || []), ...choices.map((c) => c.text)].join('|')
    );
    if (sig.length > 10) {
      if (seenInTest.has(sig)) {
        duplicateWithinTest++;
        hasIssue = true;
        if (flaggedSamples.length < 15) flaggedSamples.push(`${testId} Q${q.number}: Duplicate within same test`);
      } else {
        seenInTest.add(sig);
      }

      if (globalSignatures.has(sig)) {
        duplicateAcrossTests++;
      } else {
        globalSignatures.set(sig, `${testId}#${q.number}`);
      }
    }

    if (!hasIssue) validQuestions++;
  }
}

console.log(JSON.stringify({
  filesChecked: files.length,
  totalQuestions,
  validQuestions,
  missingStem,
  missingOptions,
  duplicateOptions,
  invalidCorrectKey,
  missingCategory,
  brokenFormatting,
  missingSolution,
  duplicateWithinTest,
  duplicateAcrossTests,
  flaggedSamples
}, null, 2));
