import test from 'node:test';
import assert from 'node:assert/strict';
import fs from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';
import { NEORA_CHILD_VERSION, bootNeoraChild } from '../../src/main.js';

const __dirname = path.dirname(fileURLToPath(import.meta.url));
const childRoot = path.resolve(__dirname, '../..');

test('Phase 0 child starter JS entry exports version and marks root ready', () => {
	assert.equal(NEORA_CHILD_VERSION, '0.2.0');

	const attrs = new Map();
	const fakeDoc = {
		documentElement: {
			setAttribute(name, value) {
				attrs.set(name, value);
			},
		},
	};

	assert.equal(bootNeoraChild(fakeDoc), true);
	assert.equal(attrs.get('data-neora-child-ready'), '1');
});

test('Phase 0 child starter declares Template: neora-theme', () => {
	const style = fs.readFileSync(path.join(childRoot, 'style.css'), 'utf8');
	assert.match(style, /Template:\s*neora-theme/);
});

test('Phase 3 child starter supplies valid design-system/tokens.json override manifest', () => {
	const manifestPath = path.join(childRoot, 'design-system/tokens.json');
	assert.equal(fs.existsSync(manifestPath), true);
	const parsed = JSON.parse(fs.readFileSync(manifestPath, 'utf8'));
	assert.equal(typeof parsed.primitive, 'object');
	assert.equal(typeof parsed.semantic, 'object');
});

test('Phase 7 child starter provides custom component, override, showcase template, and override CSS', () => {
	for (const rel of [
		'functions.php',
		'components/child/cta-banner.php',
		'components/primitives/badge.php',
		'page-templates/template-client-showcase.php',
	]) {
		assert.equal(fs.existsSync(path.join(childRoot, rel)), true, `Missing ${rel}`);
	}

	const css = fs.readFileSync(path.join(childRoot, 'src/styles/main.css'), 'utf8');
	assert.match(css, /@layer\s+neora\.overrides/);
	assert.match(css, /\.neora-child-cta/);
});


test('Neora Studio homepage template and reusable component set are present', () => {
  for (const rel of [
    'page-templates/template-neora-home.php',
    'components/child/home-hero.php',
    'components/child/section-heading.php',
    'components/child/project-card.php',
    'components/child/service-card.php',
    'components/child/feature-item.php',
    'components/child/process-step.php',
    'components/child/final-cta.php',
  ]) {
    assert.equal(fs.existsSync(path.join(childRoot, rel)), true, `Missing ${rel}`);
  }
});
