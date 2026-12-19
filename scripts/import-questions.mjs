#!/usr/bin/env node
/**
 * Bulk Question Bank Importer for BioEazy NEET Mock Tests
 *
 * Usage:
 *   node scripts/import-questions.mjs <input.json|input.csv> <testId> [--title="CHALLENGER TEST - 2"]
 *
 * Supported JSON input:
 *   Array of question objects OR { questions: [...] }
 *
 * Supported CSV columns:
 *   subject,chapter,type,prompt,choiceA,choiceB,choiceC,choiceD,correctKey,solution,assertion,reason
 */

import fs from 'node:fs';
import path from 'node:path';

function parseCsvLine(line) {
  const result = [];
  let current = '';
  let inQuotes = false;

  for (let i = 0; i < line.length; i++) {
    const ch = line[i];
    if (ch === '"') {
      if (inQuotes && line[i + 1] === '"') {
        current += '"';
        i++;
      } else {
        inQuotes = !inQuotes;
      }
    } else if (ch === ',' && !inQuotes) {
      result.push(current.trim());
      current = '';
    } else {
      current += ch;
    }
  }
  result.push(current.trim());
  return result;
}

function parseCsv(text) {
  const lines = text.split(/\r?\n/).filter((l) => l.trim().length > 0);
  if (lines.length < 2) return [];
  const headers = parseCsvLine(lines[0]);
  return lines.slice(1).map((line) => {
    const values = parseCsvLine(line);
    const row = {};
    headers.forEach((h, idx) => {
      row[h] = values[idx] ?? '';
    });
    return row;
  });
}

function normalizeQuestion(raw, index, testId) {
  const choices = Array.isArray(raw.choices)
    ? raw.choices
    : [
        { key: 'A', text: raw.choiceA || raw.A || '' },
        { key: 'B', text: raw.choiceB || raw.B || '' },
        { key: 'C', text: raw.choiceC || raw.C || '' },
        { key: 'D', text: raw.choiceD || raw.D || '' }
      ];

  return {
    id: raw.id || `${testId}-q${index + 1}`,
    number: Number(raw.number || index + 1),
    subject: raw.subject || 'Biology',
    chapter: raw.chapter || '',
    type: raw.type || 'STANDARD',
    prompt: raw.prompt || raw.question || '',
    ...(raw.assertion ? { assertion: raw.assertion } : {}),
    ...(raw.reason ? { reason: raw.reason } : {}),
    ...(Array.isArray(raw.statements) ? { statements: raw.statements } : {}),
    ...(raw.matchColumns ? { matchColumns: raw.matchColumns } : {}),
    ...(raw.imageUrl ? { imageUrl: raw.imageUrl } : {}),
    choices,
    correctKey: String(raw.correctKey || raw.answer || 'A').trim().toUpperCase(),
    solution: raw.solution || raw.explanation || ''
  };
}

const args = process.argv.slice(2);
if (args.length < 2) {
  console.error('Usage: node scripts/import-questions.mjs <input.json|input.csv> <testId> [--title="TEST TITLE"]');
  process.exit(1);
}

const [inputPath, testId, ...rest] = args;
const titleFlag = rest.find((a) => a.startsWith('--title='));
const customTitle = titleFlag ? titleFlag.slice('--title='.length) : testId.toUpperCase().replace(/-/g, ' ');

const absInput = path.resolve(inputPath);
const rawContent = fs.readFileSync(absInput, 'utf8');

let rawList = [];
if (absInput.toLowerCase().endsWith('.csv')) {
  rawList = parseCsv(rawContent);
} else {
  const parsed = JSON.parse(rawContent);
  rawList = Array.isArray(parsed) ? parsed : parsed.questions || [];
}

const questions = rawList.map((q, idx) => normalizeQuestion(q, idx, testId));
const outDir = path.resolve('data', 'tests');
fs.mkdirSync(outDir, { recursive: true });
const outFile = path.join(outDir, `${testId}.json`);

const outputPayload = {
  testId,
  title: customTitle,
  durationMinutes: 180,
  totalMarks: questions.length * 4,
  marking: { correct: 4, incorrect: -1, unattempted: 0 },
  questions
};

fs.writeFileSync(outFile, JSON.stringify(outputPayload, null, 2), 'utf8');
console.log(`Imported ${questions.length} questions into ${outFile}`);
