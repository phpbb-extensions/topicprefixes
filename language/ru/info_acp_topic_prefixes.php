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
	'ACP_LOG_TOPIC_PREFIX_REPLY_SUMMARY' => '<strong>Старый префикс удалён из заголовков ответов</strong><br>» Старый префикс: %1$s; форум #%2$d; обновлено: %3$d; без изменений: %4$d',
	'ACP_LOG_TOPIC_PREFIX_RECOVERY_SUMMARY' => '<strong>Восстановлены отсутствующие теги тем</strong><br>» Одобрено групп: %1$d; тем: %2$d; назначений: %3$d; конфликтов: %4$d',
	'ACP_LOG_TOPIC_PREFIX_TITLE_SUMMARY' => '<strong>Старый префикс удалён из названий тем</strong><br>» Старый префикс: %1$s; форум #%2$d; обновлено: %3$d; без изменений: %4$d',
	'ACP_TOPIC_PREFIXES' => 'Теги тем',
	'ACP_MANAGE_PREFIXES' => 'Управление тегами',
	'ACP_LOG_TAG_ADDED' => '<strong>Создан тег</strong><br>» %s',
	'ACP_LOG_TAG_UPDATED' => '<strong>Обновлён тег</strong><br>» %s',
	'ACP_LOG_TAG_DELETED' => '<strong>Удалён тег</strong><br>» %s',
	'ACP_LOG_TAG_SPLIT' => '<strong>Тег разделён</strong><br>» %1$s на %2$s',
	'ACP_LOG_TAG_MERGED' => '<strong>Тег объединён</strong><br>» %1$s с %2$s',
	'TOPIC_PREFIXES_UPGRADE_BOARD_ENABLED' => 'Topic Tags 2.0 должен перенести данные старых префиксов. Перед его включением создайте резервную копию базы данных и отключите конференцию в разделе «Общие → Настройки конференции». Затем попробуйте включить расширение снова.',

	// Keeping to maintain translation of legacy log entries
	'ACP_LOG_PREFIX_ADDED' => '<strong>Создан новый префикс темы</strong><br>» %1$s в форуме: %2$s',
	'ACP_LOG_PREFIX_DELETED' => '<strong>Удалён префикс темы</strong><br>» %1$s в форуме: %2$s',
]);
