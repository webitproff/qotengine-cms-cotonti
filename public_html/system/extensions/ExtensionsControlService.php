<?php

/**
 * Extensions Control Service
 *
 * Сервис управления активностью расширений Cotonti (модулей и плагинов):
 * приостановка (pause) и возобновление (resume) как расширения целиком,
 * так и отдельных его частей, привязанных к хукам.
 *
 * Синхронизирует два реестра:
 *   - cot_plugins.pl_active — признак активности конкретной части;
 *   - cot_core.ct_state     — общий признак активности расширения.
 *
 * Все операции записи обёрнуты в транзакции, чтобы состояние
 * cot_plugins и cot_core не разъезжалось при ошибке.
 *
 * Файл: system/extensions/ExtensionsControlService.php
 *
 * @package    Extensions
 * @subpackage ExtensionsControlService
 * @author     Cotonti Team
 * @copyright  (c) Cotonti Team
 * @license    https://github.com/Cotonti/Cotonti/blob/master/License.txt
 * @since      1.0.0
 * @version    1.0.0
 * @date       2026-11-14
 */



declare(strict_types=1);

namespace cot\extensions;

use Cot;
use cot\traits\GetInstanceTrait;
use InvalidArgumentException;
use Throwable;

/**
 * Extensions control Service
 *
 * Сервис управления активностью расширений (модулей и плагинов).
 * Отвечает за приостановку (pause) и возобновление (resume) как всего
 * расширения целиком, так и отдельных его частей (плагинных файлов,
 * привязанных к хукам).
 *
 * Синхронизирует два реестра:
 *   - cot_plugins.pl_active — признак активности конкретной части (по хукам);
 *   - cot_core.ct_state     — общий признак активности расширения,
 *                             вычисляется по состоянию частей.
 *
 * Все операции с БД обёрнуты в транзакции, чтобы состояние cot_plugins
 * и cot_core не разъезжалось при ошибке.
 *
 * @package Extensions
 */
class ExtensionsControlService
{
    use GetInstanceTrait;

    /**
     * Проверяет активность расширения и обновляет cot_core.ct_state.
     *
     * Флаг активности расширения (ct_state) вычисляется на основе
     * состояния его частей:
     *   - есть хотя бы одна активная часть, либо есть активное
     *     default action → ct_state = 1 (активно);
     *   - иначе → ct_state = 0 (приостановлено).
     *
     * Возвращает true, если запись в cot_core реально обновилась
     * (было изменено >= 1 строки). Если значение ct_state уже совпадало
     * с вычисленным — вернёт false (нечего менять).
     *
     * @param string $extensionCode Код модуля или плагина
     * @return bool
     * @todo more understandable method name
     */
    public function checkIsActive(string $extensionCode): bool
    {
        // Определяем целевое значение ct_state исходя из состояния частей
        if ($this->hasActiveParts($extensionCode)) {
            $data = ['ct_state' => 1];
        } else {
            $data = ['ct_state' => 0];
        }

        // Пишем в cot_core. $result — число реально обновлённых строк (int).
        $result = Cot::$db->update(Cot::$db->core, $data, 'ct_code = :code', ['code' => $extensionCode]);

        // true, если строка изменилась; false, если значение уже было таким же.
        return $result > 0;
    }

    /**
     * Приостанавливает расширение или одну из его частей.
     *
     * В зависимости от типа $part выбирается условие фильтрации:
     *   - is_numeric($part) → фильтр по pl_id (числовой ID строки в cot_plugins);
     *   - is_string($part)  → фильтр по pl_part (имя части, например 'header.first');
     *   - null              → без фильтра, приостановить все части расширения.
     *
     * После приостановки частей вызывает checkIsActive(), чтобы
     * пересчитать и записать флаг активности расширения в cot_core.
     *
     * Вся операция обёрнута в транзакцию: либо все части приостановлены
     * и ct_state обновлён, либо откат.
     *
     * @param string           $extensionCode Код модуля или плагина
     * @param int|string|null  $part          ID части, имя части или null (все части)
     * @return bool
     * @throws Throwable
     */
    public function pause(string $extensionCode, $part = null): bool
    {
        // Базовое условие: части именно этого расширения
        $condition = 'pl_code = :code';
        $params = ['code' => $extensionCode];

        // Дополнительный фильтр по конкретной части
        if (is_numeric($part)) {
            // Числовой ID части в cot_plugins. <=0 — невалидно.
            if ($part <= 0) {
                throw new InvalidArgumentException();
            }
            $condition .= ' AND pl_id = :pluginId';
            $params['pluginId'] = $part;
        } elseif (is_string($part)) {
            // Имя части (pl_part), например 'main' или 'header.first'
            $condition .= ' AND pl_part = :part';
            $params['part'] = $part;
        }

        // Транзакция нужна, чтобы pl_active и ct_state менялись атомарно
        Cot::$db->beginTransaction();
        try {
            // $result — int, число обновлённых строк.
            // 0 означает, что менять нечего (уже pl_active = 0) или
            // что такого расширения/части нет — в обоих случаях выходим.
            $result = Cot::$db->update(Cot::$db->plugins, ['pl_active' => 0], $condition, $params);
            if ($result < 1) {
                // Важно: закрыть транзакцию перед выходом,
                // иначе она останется открытой до конца запроса
                Cot::$db->rollBack();
                return false;
            }

            // Пересчитать и записать ct_state в cot_core
            $this->checkIsActive($extensionCode);

            Cot::$db->commit();
        } catch (Throwable $e) {
            // При любой ошибке — откат, чтобы не оставить полутранзакцию
            Cot::$db->rollBack();
            throw $e;
        }

        return true;
    }

    /**
     * Возобновляет приостановленное расширение или одну из его частей.
     *
     * Симметрично pause():
     *   - is_numeric($part) → фильтр по pl_id;
     *   - is_string($part)  → фильтр по pl_part;
     *   - null              → все части расширения.
     *
     * Отличие от pause(): здесь ct_state в cot_core выставляется
     * в 1 напрямую, а не через checkIsActive(). Причина: если после
     * resume() хоть одна часть активна — расширение активно по факту,
     * пересчёт не нужен.
     *
     * Обратите внимание: внутри try сравнение идёт по int ($updated),
     * а не по bool, как в исходной версии с `$result = ... > 0`.
     * Это важно для случая «0 строк обновлено» (части уже были
     * активны): тогда возвращаем false и откатываем транзакцию.
     *
     * @param string           $extensionCode Код модуля или плагина
     * @param mixed            $part          ID части, имя части или null (все части)
     * @return bool
     */
    public function resume(string $extensionCode, $part = null): bool
    {
        // Базовое условие: части именно этого расширения
        $condition = 'pl_code = :code';
        $params = ['code' => $extensionCode];

        // Дополнительный фильтр по конкретной части
        if (is_numeric($part)) {
            if ($part <= 0) {
                throw new InvalidArgumentException();
            }
            $condition .= ' AND pl_id = :pluginId';
            $params['pluginId'] = $part;
        } elseif (is_string($part)) {
            $condition .= ' AND pl_part = :part';
            $params['part'] = $part;
        }

        Cot::$db->beginTransaction();
        try {
            // $updated — int, число обновлённых строк.
            // 0 означает, что менять нечего (уже pl_active = 1).
            $updated = Cot::$db->update(Cot::$db->plugins, ['pl_active' => 1], $condition, $params);
            if ($updated < 1) {
                // Закрываем транзакцию перед выходом — иначе она
                // останется висеть до конца запроса
                Cot::$db->rollBack();
                return false;
            }

            // Явно выставляем ct_state = 1 в cot_core:
            // если хоть одна часть активна — расширение активно.
            Cot::$db->update(
                Cot::$db->core,
                ['ct_state' => 1],
                'ct_code = :code',
                ['code' => $extensionCode]
            );

            Cot::$db->commit();
        } catch (Throwable $e) {
            Cot::$db->rollBack();
            throw $e;
        }

        return true;
    }

    /**
     * Есть ли у расширения хотя бы одна активная часть.
     *
     * Проверка двухуровневая:
     *   1) Если у расширения есть активный "default action" (в обычном
     *      или в admin-режиме) — оно считается активным. Это покрывает
     *      модули, у которых нет строк в cot_plugins, но есть свои
     *      контроллеры/страницы.
     *   2) Иначе смотрим cot_plugins: сколько строк с pl_active = 1.
     *
     * Возврат `> 0`: активна хотя бы одна часть → расширение активно.
     * (Раньше в коде было `> 1` — это отсекало случай «одна активная
     * часть», из-за чего обычный плагин с единственной частью
     * помечался в cot_core как неактивный.)
     *
     * @param string $extensionCode Код модуля или плагина
     * @return bool
     */
    private function hasActiveParts(string $extensionCode): bool
    {
        $service = ExtensionsService::getInstance();

        // Случай модуля с default action: активен по определению,
        // даже если в cot_plugins для него ничего нет.
        if (
            $service->getDefaultAction($extensionCode) !== null
            || $service->getDefaultAction($extensionCode, '', true) !== null
        ) {
            return true;
        }

        // Считаем активные части расширения в cot_plugins
        $activeCount = Cot::$db->query(
            'SELECT COUNT(*) FROM ' . Cot::$db->plugins. ' WHERE pl_code = :code AND pl_active = 1',
            ['code' => $extensionCode]
        )->fetchColumn();

        // Активно, если есть хотя бы одна активная часть
        return $activeCount > 0;
    }
}