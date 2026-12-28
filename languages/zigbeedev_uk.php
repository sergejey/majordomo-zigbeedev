<?php

$dictionary = array(
    'ZIGBEEDEV_PROCESS_TYPE' => 'Обробляти',
    'ZIGBEEDEV_PROCESS_TYPE_CHANGED' => 'Лише якщо значення змінилося',
    'ZIGBEEDEV_PROCESS_TYPE_ANY' => 'Будь-яке вхідне значення',
    'ZIGBEEDEV_MQTT_TOPICS' => 'MQTT-топіки',
    'ZIGBEEDEV_MQTT_TOPICS_HINT' => 'Кілька топіків вказуються через ","',
    'ZIGBEEDEV_DEBUG_MODE' => 'Режим налагодження (розширене журналювання)',
    'ZIGBEEDEV_AUTO_CREATE' => 'Створювати пристрої автоматично (експериментально!)',
    'ZIGBEEDEV_CHECK_UNSUPPORTED' => 'перевірити непідтримувані пристрої',
    'ZIGBEEDEV_SET_VALUE' => 'Задати значення',
    'ZIGBEEDEV_BATTERY' => 'Батарея',
    'ZIGBEEDEV_MODEL_NAME' => 'Модель',
    'ZIGBEEDEV_MODEL_ID' => 'Ідентифікатор моделі',
    'ZIGBEEDEV_MODEL_DESCRIPTION' => 'Опис моделі',
    'ZIGBEEDEV_MANUFACTURER' => 'Ідентифікатор виробника',
    'ZIGBEEDEV_VENDOR' => 'Виробник',
    'ZIGBEEDEV_TOPIC' => 'Топік',
    'ZIGBEEDEV_UNSUPPORTED_INFO' => 'Підтримку деяких пристроїв можна покращити. Ви можете допомогти, надіславши автору дані нижче',
    'ZIGBEEDEV_UNSUPPORTED_COPY' => 'Натисніть на поле нижче, щоб скопіювати дані.',
    'ZIGBEEDEV_COPIED' => 'Текст скопійовано в буфер обміну.',
    'ZIGBEEDEV_ALL_SUPPORTED' => 'Усі знайдені пристрої мають повністю підтримуватися.',
    'ZIGBEEDEV_MQTT_HOST' => 'Хост MQTT:',
    'ZIGBEEDEV_MQTT_PORT' => 'Порт MQTT:',
	'ZIGBEEDEV_LOG_CYCLE_START' => 'запущено',
	'ZIGBEEDEV_LOG_TOPICS_TO_WATCH' => 'Відстежувані топіки: %s (Усього: %s)',
	'ZIGBEEDEV_LOG_PATH' => 'Шлях: %s',
	'ZIGBEEDEV_LOG_SUBSCRIBING' => 'Підписка на: %s',
	'ZIGBEEDEV_LOG_RECEIVED' => 'Отримано з %s (%s, %s): %s',
	'ZIGBEEDEV_LOG_CYCLE_CLOSED' => 'Неочікуване завершення циклу: %s',
);

foreach ($dictionary as $k=>$v)
{
    if (!defined('LANG_' . $k))
    {
        define('LANG_' . $k, $v);
    }
}
