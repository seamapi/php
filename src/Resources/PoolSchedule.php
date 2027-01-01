<?php

namespace Seam\Resources {
    /**
     * Represents a pool schedule, which heats pool or spa water to a set point between a start and an end time. When schedules on the same water overlap, Seam heats to the highest set point among them. Pool heating needs circulating water, and Seam never starts pumps or moves valves.
     */
    class PoolSchedule
    {
        public static function from_json(mixed $json): PoolSchedule|null
        {
            if (!$json) {
                return null;
            }
            return new self(
                created_at: $json->created_at ?? null,
                device_id: $json->device_id ?? null,
                ends_at: $json->ends_at ?? null,
                errors: array_map(
                    fn($e) => \Seam\Resources\PoolSchedule\Errors::from_json(
                        $e,
                    ),
                    $json->errors ?? [],
                ),
                name: $json->name ?? null,
                pool_schedule_id: $json->pool_schedule_id ?? null,
                starts_at: $json->starts_at ?? null,
                temperature_setting: isset($json->temperature_setting)
                    ? \Seam\Resources\PoolSchedule\TemperatureSetting::from_json(
                        $json->temperature_setting,
                    )
                    : null,
                warnings: array_map(
                    fn($w) => \Seam\Resources\PoolSchedule\Warnings::from_json(
                        $w,
                    ),
                    $json->warnings ?? [],
                ),
                workspace_id: $json->workspace_id ?? null,
                pool_schedule_key: $json->pool_schedule_key ?? null,
            );
        }

        public function __construct(
            /**
             * Date and time at which the pool schedule was created.
             */
            public string|null $created_at,
            /**
             * ID of the device for the pool or spa water that the schedule heats.
             */
            public string|null $device_id,
            /**
             * Date and time at which Seam stops heating for this schedule, in [ISO 8601](https://www.iso.org/iso-8601-date-and-time-format.html) format. Unless another schedule is active, Seam turns the heating off.
             */
            public string|null $ends_at,
            /**
             * Errors associated with the pool schedule.
             *
             * @var list<\Seam\Resources\PoolSchedule\Errors>
             */
            public array $errors,
            /**
             * User-friendly name to identify the pool schedule.
             */
            public string|null $name,
            /**
             * ID of the pool schedule.
             */
            public string|null $pool_schedule_id,
            /**
             * Date and time at which Seam starts heating the pool or spa, in [ISO 8601](https://www.iso.org/iso-8601-date-and-time-format.html) format. Heating can take hours, so set this early enough for the water to reach the set point.
             */
            public string|null $starts_at,
            /**
             * Temperature setting that Seam applies during the schedule.
             */
            public \Seam\Resources\PoolSchedule\TemperatureSetting|null $temperature_setting,
            /**
             * Warnings associated with the pool schedule.
             *
             * @var list<\Seam\Resources\PoolSchedule\Warnings>
             */
            public array $warnings,
            /**
             * ID of the workspace that contains the pool schedule.
             */
            public string|null $workspace_id,
            /**
             * Your key for the pool schedule, for example the ID of the reservation it heats the pool for. Pool schedules that reservation automations create use the reservation key.
             */
            public string|null $pool_schedule_key = null,
        ) {}
    }
}

namespace Seam\Resources\PoolSchedule {
    /**
     * Errors associated with the pool schedule. Known error_code values use subclasses; unknown values use this base class and retain their raw discriminator.
     */
    class Errors
    {
        public static function from_json(mixed $json): Errors|null
        {
            if (!$json) {
                return null;
            }
            $discriminant = is_string($json->error_code ?? null)
                ? \Seam\Resources\PoolSchedule\Errors\ErrorCode::tryFrom(
                    $json->error_code,
                )
                : null;

            return match ($discriminant) {
                \Seam\Resources\PoolSchedule\Errors\ErrorCode::HEATING_SET_POINT_OUT_OF_RANGE
                    => \Seam\Resources\PoolSchedule\Errors\HeatingSetPointOutOfRange::from_json(
                    $json,
                ),
                default => new self(
                    created_at: $json->created_at ?? null,
                    error_code: $json->error_code ?? null,
                    message: $json->message ?? null,
                ),
            };
        }

        public function __construct(
            /**
             * Date and time at which Seam created the issue.
             */
            public string|null $created_at,
            /**
             * Unique identifier of the type of error. Enables quick recognition and categorization of the issue.
             *
             * @var value-of<\Seam\Resources\PoolSchedule\Errors\ErrorCode>|string|null
             */
            public string|null $error_code,
            /**
             * Detailed description of the issue. Provides insights into the issue and potentially how to rectify it.
             */
            public string|null $message,
        ) {}
    }

    /**
     * Temperature setting that Seam applies during the schedule.
     */
    class TemperatureSetting
    {
        public static function from_json(mixed $json): TemperatureSetting|null
        {
            if (!$json) {
                return null;
            }
            return new self(
                heating_set_point_celsius: $json->heating_set_point_celsius ??
                    null,
                heating_set_point_fahrenheit: $json->heating_set_point_fahrenheit ??
                    null,
            );
        }

        public function __construct(
            /**
             * Temperature to which Seam heats the water during the schedule, in °C.
             */
            public float|null $heating_set_point_celsius,
            /**
             * Temperature to which Seam heats the water during the schedule, in °F.
             */
            public float|null $heating_set_point_fahrenheit,
        ) {}
    }

    /**
     * Warnings associated with the pool schedule. Known warning_code values use subclasses; unknown values use this base class and retain their raw discriminator.
     */
    class Warnings
    {
        public static function from_json(mixed $json): Warnings|null
        {
            if (!$json) {
                return null;
            }
            $discriminant = is_string($json->warning_code ?? null)
                ? \Seam\Resources\PoolSchedule\Warnings\WarningCode::tryFrom(
                    $json->warning_code,
                )
                : null;

            return match ($discriminant) {
                \Seam\Resources\PoolSchedule\Warnings\WarningCode::WATER_NOT_CIRCULATING
                    => \Seam\Resources\PoolSchedule\Warnings\WaterNotCirculating::from_json(
                    $json,
                ),
                \Seam\Resources\PoolSchedule\Warnings\WarningCode::SCHEDULE_ACTIVATION_MAY_FAIL
                    => \Seam\Resources\PoolSchedule\Warnings\ScheduleActivationMayFail::from_json(
                    $json,
                ),
                default => new self(
                    created_at: $json->created_at ?? null,
                    message: $json->message ?? null,
                    warning_code: $json->warning_code ?? null,
                ),
            };
        }

        public function __construct(
            /**
             * Date and time at which Seam created the issue.
             */
            public string|null $created_at,
            /**
             * Detailed description of the issue. Provides insights into the issue and potentially how to rectify it.
             */
            public string|null $message,
            /**
             * Unique identifier of the type of warning. Enables quick recognition and categorization of the issue.
             *
             * @var value-of<\Seam\Resources\PoolSchedule\Warnings\WarningCode>|string|null
             */
            public string|null $warning_code,
        ) {}
    }
}

namespace Seam\Resources\PoolSchedule\Errors {
    /**
     * Indicates that the pool schedule's set point is outside the range the pool or spa now accepts, so Seam will not heat to it. Update the schedule to a set point within the device's `properties.min_heating_set_point_*` and `properties.max_heating_set_point_*` range. If a reservation automation created the schedule, change the set point in the automation instead.
     */
    final class HeatingSetPointOutOfRange extends
        \Seam\Resources\PoolSchedule\Errors
    {
        public static function from_json(
            mixed $json,
        ): HeatingSetPointOutOfRange|null {
            if (!$json) {
                return null;
            }
            return new self(
                created_at: $json->created_at ?? null,
                error_code: $json->error_code ?? null,
                message: $json->message ?? null,
            );
        }

        public function __construct(
            /**
             * Date and time at which Seam created the issue.
             */
            string|null $created_at,
            /**
             * Unique identifier of the type of error. Enables quick recognition and categorization of the issue.
             *
             * @var value-of<\Seam\Resources\PoolSchedule\Errors\ErrorCode>|string|null
             */
            string|null $error_code,
            /**
             * Detailed description of the issue. Provides insights into the issue and potentially how to rectify it.
             */
            string|null $message,
        ) {
            parent::__construct(
                created_at: $created_at,
                error_code: $error_code,
                message: $message,
            );
        }
    }

    enum ErrorCode: string
    {
        case HEATING_SET_POINT_OUT_OF_RANGE = "heating_set_point_out_of_range";
    }
}

namespace Seam\Resources\PoolSchedule\Warnings {
    /**
     * Indicates that the pool schedule is active but the pool or spa water is not circulating, so the heater cannot heat it. Pool schedules do not start circulation; the water heats once the pool's own pump schedule or someone at the pool starts the pump.
     */
    final class WaterNotCirculating extends
        \Seam\Resources\PoolSchedule\Warnings
    {
        public static function from_json(mixed $json): WaterNotCirculating|null
        {
            if (!$json) {
                return null;
            }
            return new self(
                created_at: $json->created_at ?? null,
                message: $json->message ?? null,
                warning_code: $json->warning_code ?? null,
            );
        }

        public function __construct(
            /**
             * Date and time at which Seam created the issue.
             */
            string|null $created_at,
            /**
             * Detailed description of the issue. Provides insights into the issue and potentially how to rectify it.
             */
            string|null $message,
            /**
             * Unique identifier of the type of warning. Enables quick recognition and categorization of the issue.
             *
             * @var value-of<\Seam\Resources\PoolSchedule\Warnings\WarningCode>|string|null
             */
            string|null $warning_code,
        ) {
            parent::__construct(
                created_at: $created_at,
                message: $message,
                warning_code: $warning_code,
            );
        }
    }

    /**
     * Indicates that Seam may be unable to change the pool or spa heating when the pool schedule starts or ends. The warning message explains the cause, for example the pool controller being offline or in service mode. Present while the schedule is active or starts within an hour; Seam keeps retrying and the warning clears once the cause does.
     */
    final class ScheduleActivationMayFail extends
        \Seam\Resources\PoolSchedule\Warnings
    {
        public static function from_json(
            mixed $json,
        ): ScheduleActivationMayFail|null {
            if (!$json) {
                return null;
            }
            return new self(
                created_at: $json->created_at ?? null,
                message: $json->message ?? null,
                warning_code: $json->warning_code ?? null,
            );
        }

        public function __construct(
            /**
             * Date and time at which Seam created the issue.
             */
            string|null $created_at,
            /**
             * Detailed description of the issue. Provides insights into the issue and potentially how to rectify it.
             */
            string|null $message,
            /**
             * Unique identifier of the type of warning. Enables quick recognition and categorization of the issue.
             *
             * @var value-of<\Seam\Resources\PoolSchedule\Warnings\WarningCode>|string|null
             */
            string|null $warning_code,
        ) {
            parent::__construct(
                created_at: $created_at,
                message: $message,
                warning_code: $warning_code,
            );
        }
    }

    enum WarningCode: string
    {
        case WATER_NOT_CIRCULATING = "water_not_circulating";
        case SCHEDULE_ACTIVATION_MAY_FAIL = "schedule_activation_may_fail";
    }
}
