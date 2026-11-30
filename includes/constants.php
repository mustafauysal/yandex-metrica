<?php
/**
 *  Constants
 *
 * @package YandexMetrica
 */

namespace YandexMetrica\Constants;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

const DB_VERSION        = '2.0';
const OPTION            = 'metrica_options';
const DB_VERSION_OPTION = 'yandex_metrica_db_version';
const MENU_SLUG         = 'yandex-metrica';
const YANDEX_APP_ID     = 'e1a0017805e24d7b9395f969b379b7bf'; // filtered through `yandex_metrica_app_id`
const YANDEX_APP_SECRET = '410e753d1ab9478eaa21aa2c3f9a7d88'; // filtered through `yandex_metrica_app_secret`. In case you want to create your app?