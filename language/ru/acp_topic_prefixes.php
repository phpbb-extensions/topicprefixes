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
	'TOPIC_TAGS_EXPLAIN' => 'Создавайте управляемые администратором теги тем, задавайте порядок их отображения и выбирайте, где доступен каждый тег.',
	'ALLOW_TOPIC_TAG_SEARCH' => 'Разрешить поиск по тегам тем',
	'ALLOW_TOPIC_TAG_SEARCH_EXPLAIN' => 'Разрешить элементы поиска по тегам тем на странице расширенного поиска.',
	'TOPIC_TAGS_REPAIR_CLI' => 'Обслуживание',
	'TOPIC_TAGS_REPAIR_CLI_EXPLAIN' => 'Инструменты командной строки для восстановления тегов тем и удаления старых префиксов из названий тем и заголовков ответов. Их можно запускать из корневой папки конференции:',
	'TOPIC_TAGS_REPAIR_TAGS' => '&bull; Разделить или объединить теги тем:',
	'TOPIC_TAGS_REPAIR_TOPICS' => '&bull; Восстановить отсутствующие теги тем или удалить старые префиксы — обычно после обновления до версии 2:',
	'TOPIC_TAG_CATALOG' => 'Каталог тегов',
	'TOPIC_TAG_EDITOR' => 'Редактор тега',
	'TOPIC_TAG_SEARCH' => 'Поиск тегов или форумов',
	'TOPIC_TAG_FILTER_STATUS' => 'Фильтр по статусу',
	'TOPIC_TAG_FILTER_ALL' => 'Все статусы',
	'TOPIC_TAG_FILTER_ENABLED' => 'Только включённые',
	'TOPIC_TAG_FILTER_DISABLED' => 'Только отключённые',
	'TOPIC_TAG_CLEAR_FILTER_TO_SORT' => 'Очистите поиск и фильтры по статусу, чтобы изменить порядок тегов.',
	'TOPIC_TAG_RESULT_COUNT' => [
		0 => 'Нет тегов',
		1 => '%d тег',
		2 => '%d тега',
		3 => '%d тегов',
	],
	'TOPIC_TAG_RESULT_COUNT_JS' => 'Тегов: %d',
	'TOPIC_TAG_TEXT' => 'Текст тега',
	'TOPIC_TAG_COLOR' => 'Цвет значка',
	'TOPIC_TAG_COLOR_EXPLAIN' => 'Выберите цвет фона значка. Цвет текста значка подбирается автоматически для обеспечения контраста.',
	'TOPIC_TAG_COLOR_HEX' => 'Шестизначный шестнадцатеричный код цвета значка',
	'TOPIC_TAG_PREVIEW' => 'Предпросмотр тега',
	'TOPIC_TAG_ENABLED' => 'Включён',
	'TOPIC_TAG_ENABLED_EXPLAIN' => 'Отключённые теги остаются у существующих тем, но их нельзя назначать новым темам.',
	'TOPIC_TAG_FORUMS' => 'Доступные форумы',
	'TOPIC_TAG_FORUMS_EXPLAIN' => 'Выберите форумы, в которых можно назначать этот тег.',
	'TOPIC_TAG_FORUM_SEARCH' => 'Поиск форумов',
	'TOPIC_TAG_SELECT_VISIBLE' => 'Выбрать видимые',
	'TOPIC_TAG_CLEAR_SELECTION' => 'Сбросить выбор',
	'TOPIC_TAG_SELECTED_COUNT_JS' => 'Выбрано: %d',
	'TOPIC_TAG_FORUM_COUNT' => [
		0 => 'Нет форумов',
		1 => '%d форум',
		2 => '%d форума',
		3 => '%d форумов',
	],
	'TOPIC_TAG_FORUM_COUNT_JS' => 'Форумов: %d',
	'TOPIC_TAG_NO_FORUMS' => 'Нет форумов',
	'TOPIC_TAGS_EMPTY' => 'Теги тем ещё не созданы.',
	'TOPIC_TAGS_NO_RESULTS' => 'Нет тегов, соответствующих этим фильтрам.',
	'CREATE_TOPIC_TAG' => 'Создать тег темы',
	'EDIT_TOPIC_TAG' => 'Редактировать тег темы',
	'TOPIC_TAG_SAVE' => 'Сохранить',
	'DELETE_TOPIC_TAG_CONFIRM' => 'Удалить «%s»? Назначения этого тега темам также будут удалены.',
	'TOPIC_TAG_DELETED' => 'Тег темы удалён.',
	'TOPIC_TAG_SAVED' => 'Тег темы сохранён.',
	'TOPIC_TAG_ENABLED_NOTICE' => 'Тег темы включён.',
	'TOPIC_TAG_DISABLED_NOTICE' => 'Тег темы отключён.',
	'TOPIC_TAG_ORDER_SAVED' => 'Порядок тегов сохранён.',
	'TOPIC_TAG_ORDER_STALE' => 'Список тегов изменился. Перезагрузите страницу перед повторной сортировкой.',
	'TOPIC_TAG_TOGGLE_STATE' => 'Включить или отключить этот тег темы',
	'TOPIC_TAG_DRAG' => 'Перетащите, чтобы изменить порядок',
	'TOPIC_TAG_UNSAVED' => 'Несохранённые изменения',
	'TOPIC_TAG_DISCARD_CONFIRM' => 'Отменить несохранённые изменения тега?',
	'TOPIC_TAG_REQUEST_FAILED' => 'Запрос не выполнен. Ваши несохранённые изменения остались на странице.',
	'TOPIC_TAG_NOTICE_DISMISS' => 'Закрыть уведомление',
	'TOPIC_TAG_NAME_REQUIRED' => 'Необходимо указать текст тега.',
	'TOPIC_TAG_NAME_TOO_LONG' => 'Текст тега слишком длинный для сохранения.',
	'TOPIC_TAG_COLOR_INVALID' => 'Цвет значка должен быть задан шестизначным шестнадцатеричным кодом.',
	'TOPIC_TAG_NOT_FOUND' => 'Запрошенный тег темы не существует.',
]);
