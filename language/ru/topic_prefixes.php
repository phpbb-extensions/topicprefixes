<?php
/**
 *
 * Topic Tags extension for the phpBB Forum Software package.
 *
 * @copyright (c) 2016 phpBB Limited <https://www.phpbb.com>
 * @license GNU General Public License, version 2 (GPL-2.0)
 *
 */

if (!defined('IN_PHPBB'))
{
	exit;
}

if (empty($lang) || !is_array($lang))
{
	$lang = [];
}

$lang = array_merge($lang, [
	'TOPIC_TAGS' => 'Теги тем',
	'TOPIC_TAGS_FILTER' => 'Фильтр по тегу',
	'TOPIC_TAGS_CLEAR_FILTERS' => 'Сбросить фильтры по тегам',
	'TOPIC_TAG_FILTER_TOOLTIP' => 'Отфильтровать темы по тегу «%s»',
	'TOPIC_TAG_FILTER_REMOVE_TOOLTIP' => 'Убрать «%s» из фильтров тем',
	'TOPIC_TAG_RETAINED_TOOLTIP' => '(по этому тегу по-прежнему можно отфильтровать темы, но его нельзя назначить темам в этом форуме)',
	'TOPIC_TAG_TOGGLE_TOOLTIP' => 'Выбрать или отменить выбор тега темы «%s»',
	'TOPIC_TAGS_INVALID' => 'Один или несколько выбранных тегов отключены или недоступны в этом форуме.',
	'TOPIC_TAG_SEARCH' => 'Поиск по тегам',
	'TOPIC_TAG_SEARCH_EXPLAIN' => 'Используйте теги тем, чтобы уточнить поиск по ключевым словам или автору, либо выполните поиск только по тегам.',
	'TOPIC_TAG_SEARCH_PLACEHOLDER' => 'Введите текст для поиска тегов',
	'TOPIC_TAG_SEARCH_MATCH_ALL' => 'Соответствие всем выбранным тегам',
	'TOPIC_TAG_SEARCH_MATCH_ANY' => 'Соответствие любому выбранному тегу',
	'TOPIC_TAG_SEARCH_REMOVE' => 'Убрать',
	'TOPIC_TAG_SEARCH_SPHINX_UNSUPPORTED' => 'Теги тем нельзя сочетать с поиском по ключевым словам или автору, пока активен поисковый механизм Sphinx. Выполните поиск только по тегам или снимите фильтры по тегам.',
]);
