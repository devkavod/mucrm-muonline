<?php
namespace MUCRM\engine\support;
class cron
{
    public static function matches(
        string $expression
    ): bool {

        $expression = trim($expression);

        /**
         * Aliases
         */
        $aliases = [

            '@everyMinute' => '* * * * *',

            '@everyFiveMinutes' => '*/5 * * * *',

            '@everyTenMinutes' => '*/10 * * * *',

            '@hourly' => '0 * * * *',

            '@daily' => '0 0 * * *',

            '@weekly' => '0 0 * * 0',

            '@monthly' => '0 0 1 * *',

            '@yearly' => '0 0 1 1 *',
        ];

        if (isset($aliases[$expression])) {
            $expression = $aliases[$expression];
        }

        $parts = explode(' ', $expression);

        if (count($parts) !== 5) {
            return false;
        }

        [
            $minute,
            $hour,
            $day,
            $month,
            $weekDay
        ] = $parts;

        return
            static::matchPart($minute, date('i')) &&
            static::matchPart($hour, date('G')) &&
            static::matchPart($day, date('j')) &&
            static::matchPart($month, date('n')) &&
            static::matchPart($weekDay, date('w'));
    }

    protected static function matchPart(
        string $expression,
        string|int $value
    ): bool {

        /**
         * *
         */
        if ($expression === '*') {
            return true;
        }

        /**
         * /5
         * /10
         * /30
         */
        if (str_starts_with($expression, '*/')) {

            $interval = (int) str_replace(
                '*/',
                '',
                $expression
            );

            return $value % $interval === 0;
        }

        /**
         * Valor fixo
         */
        return (int) $expression === (int) $value;
    }
}
