const assert = require('node:assert/strict');
const { readFileSync } = require('node:fs');
const { resolve } = require('node:path');
const { test } = require('node:test');
const { runInNewContext } = require('node:vm');

const script = readFileSync(resolve(__dirname, '../../styles/all/template/topic_tag_search.js'), 'utf8');

function element() {
	return {
		children: [],
		listeners: {},
		style: {},
		value: '',
		setAttribute() {},
		getAttribute() {},
		set textContent(text) {
			this.text = text;
			this.children = [];
		},
		get textContent() {
			return this.text;
		},
		appendChild(child) {
			this.children.push(child);
		},
		addEventListener(name, callback) {
			this.listeners[name] = callback;
		}
	};
}

function autocomplete(catalog) {
	const controls = new Map(['input', 'catalog', 'value', 'selected', 'options', 'match'].map((name) => [
		'topic-tag-search-' + name, element()
	]));
	const input = controls.get('topic-tag-search-input');
	const options = controls.get('topic-tag-search-options');
	input.parentNode = element();
	controls.get('topic-tag-search-catalog').textContent = JSON.stringify(catalog);
	runInNewContext(script, {
		document: {
			getElementById: (id) => controls.get(id),
			createElement: element,
			addEventListener() {}
		}
	});

	return (query) => {
		input.value = query;
		input.listeners.input();
		return options.children.map((option) => option.children[0].textContent);
	};
}

test('autocompletes Unicode tags with normalized queries and keeps the original label', () => {
	const search = autocomplete([
		[1, 'Ｆｏｏ', 'D4351C', '#FFFFFF'],
		[2, 'Café', 'D4351C', '#FFFFFF'],
		[3, 'Решено', 'D4351C', '#FFFFFF']
	]);

	assert.deepEqual(search('foo'), ['Ｆｏｏ']);
	assert.deepEqual(search(' ＦＯＯ '), ['Ｆｏｏ']);
	assert.deepEqual(search('CAFE\u0301'), ['Café']);
	assert.deepEqual(search('РЕШ'), ['Решено']);
});
