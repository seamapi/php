<?php

namespace Seam\Resources {
    /**
     * Represents a [device](https://www.seam.co/docs/core-concepts/devices) that has been connected to Seam.
     */
    class Device
    {
        public static function from_json(mixed $json): Device|null
        {
            if (!$json) {
                return null;
            }
            return new self(
                capabilities_supported: $json->capabilities_supported ?? null,
                connected_account_id: $json->connected_account_id ?? null,
                created_at: $json->created_at ?? null,
                custom_metadata: $json->custom_metadata ?? null,
                device_id: $json->device_id ?? null,
                device_type: $json->device_type ?? null,
                display_name: $json->display_name ?? null,
                errors: array_map(
                    fn($e) => \Seam\Resources\Device\Errors::from_json($e),
                    $json->errors ?? [],
                ),
                is_managed: $json->is_managed ?? null,
                is_online: $json->is_online ?? null,
                space_ids: $json->space_ids ?? null,
                warnings: array_map(
                    fn($w) => \Seam\Resources\Device\Warnings::from_json($w),
                    $json->warnings ?? [],
                ),
                workspace_id: $json->workspace_id ?? null,
                air_quality_index: $json->air_quality_index ?? null,
                can_activate_weekly_program: $json->can_activate_weekly_program ??
                    null,
                can_configure_auto_lock: $json->can_configure_auto_lock ?? null,
                can_control_temperature: $json->can_control_temperature ?? null,
                can_hvac_cool: $json->can_hvac_cool ?? null,
                can_hvac_heat: $json->can_hvac_heat ?? null,
                can_hvac_heat_cool: $json->can_hvac_heat_cool ?? null,
                can_program_offline_access_codes: $json->can_program_offline_access_codes ??
                    null,
                can_program_online_access_codes: $json->can_program_online_access_codes ??
                    null,
                can_program_thermostat_programs_as_different_each_day: $json->can_program_thermostat_programs_as_different_each_day ??
                    null,
                can_program_thermostat_programs_as_same_each_day: $json->can_program_thermostat_programs_as_same_each_day ??
                    null,
                can_program_thermostat_programs_as_weekday_weekend: $json->can_program_thermostat_programs_as_weekday_weekend ??
                    null,
                can_remotely_lock: $json->can_remotely_lock ?? null,
                can_remotely_unlock: $json->can_remotely_unlock ?? null,
                can_run_thermostat_programs: $json->can_run_thermostat_programs ??
                    null,
                can_simulate_connection: $json->can_simulate_connection ?? null,
                can_simulate_disconnection: $json->can_simulate_disconnection ??
                    null,
                can_simulate_hub_connection: $json->can_simulate_hub_connection ??
                    null,
                can_simulate_hub_disconnection: $json->can_simulate_hub_disconnection ??
                    null,
                can_simulate_paid_subscription: $json->can_simulate_paid_subscription ??
                    null,
                can_simulate_removal: $json->can_simulate_removal ?? null,
                can_stream_live_video: $json->can_stream_live_video ?? null,
                can_turn_off_hvac: $json->can_turn_off_hvac ?? null,
                can_unlock_with_code: $json->can_unlock_with_code ?? null,
                child_device_ids: $json->child_device_ids ?? null,
                co_ppm: $json->co_ppm ?? null,
                co2_ppm: $json->co2_ppm ?? null,
                device_manufacturer: isset($json->device_manufacturer)
                    ? \Seam\Resources\Device\DeviceManufacturer::from_json(
                        $json->device_manufacturer,
                    )
                    : null,
                device_provider: isset($json->device_provider)
                    ? \Seam\Resources\Device\DeviceProvider::from_json(
                        $json->device_provider,
                    )
                    : null,
                estimated_occupant_count: $json->estimated_occupant_count ??
                    null,
                is_casing_tampered_with: $json->is_casing_tampered_with ?? null,
                is_detached_from_mounting_plate: $json->is_detached_from_mounting_plate ??
                    null,
                is_occupancy_detected: $json->is_occupancy_detected ?? null,
                is_smoking_detected: $json->is_smoking_detected ?? null,
                is_spa: $json->is_spa ?? null,
                is_water_circulating: $json->is_water_circulating ?? null,
                location: isset($json->location)
                    ? \Seam\Resources\Device\Location::from_json(
                        $json->location,
                    )
                    : null,
                mold_display_risk: $json->mold_display_risk ?? null,
                mold_risk_index: $json->mold_risk_index ?? null,
                named_sensors: array_map(
                    fn($n) => \Seam\Resources\Device\NamedSensors::from_json(
                        $n,
                    ),
                    $json->named_sensors ?? [],
                ),
                nickname: $json->nickname ?? null,
                noise_level_decibels: $json->noise_level_decibels ?? null,
                noise_level_nrs: $json->noise_level_nrs ?? null,
                parent_device_id: $json->parent_device_id ?? null,
                properties: isset($json->properties)
                    ? \Seam\Resources\Device\Properties::from_json(
                        $json->properties,
                    )
                    : null,
                relative_humidity: $json->relative_humidity ?? null,
                salt_ppm: $json->salt_ppm ?? null,
                temperature_celsius: $json->temperature_celsius ?? null,
                temperature_fahrenheit: $json->temperature_fahrenheit ?? null,
                temperature_setting: isset($json->temperature_setting)
                    ? \Seam\Resources\Device\TemperatureSetting::from_json(
                        $json->temperature_setting,
                    )
                    : null,
            );
        }

        public function __construct(
            /**
             * Collection of capabilities that the device supports when connected to Seam. Values are `access_code`, which indicates that the device can manage and utilize digital PIN codes for secure access; `lock`, which indicates that the device controls a door locking mechanism, enabling the remote opening and closing of doors and other entry points; `noise_detection`, which indicates that the device supports monitoring and responding to ambient noise levels; `thermostat`, which indicates that the device can regulate and adjust indoor temperatures; `battery`, which indicates that the device can manage battery life and health; and `phone`, which indicates that the device is a mobile device, such as a smartphone. **Important:** Superseded by [capability flags](https://www.seam.co/docs/capability-guides/device-and-system-capabilities#capability-flags).
             *
             * @var list<string>|null
             */
            public array|null $capabilities_supported,
            /**
             * Unique identifier for the account associated with the device.
             */
            public string|null $connected_account_id,
            /**
             * Date and time at which the device object was created.
             */
            public string|null $created_at,
            /**
             * Set of key:value pairs. Adding custom metadata to a resource, such as a [Connect Webview](https://www.seam.co/docs/core-concepts/connect-webviews/attaching-custom-data-to-the-connect-webview), [connected account](https://www.seam.co/docs/core-concepts/connected-accounts/adding-custom-metadata-to-a-connected-account), or [device](https://www.seam.co/docs/core-concepts/devices/adding-custom-metadata-to-a-device), enables you to store custom information, like customer details or internal IDs from your application. Keys set to `null` or to an empty string are omitted.
             *
             * @var array<string, string|bool>|\stdClass|null
             */
            public array|\stdClass|null $custom_metadata,
            /**
             * ID of the device.
             */
            public string|null $device_id,
            /**
             * Type of the device. The `august_lock` and `yale_lock` values are deprecated. Use `yale_access_lock` in place of `august_lock`, and `yale_access_lock` or `yale_home_lock` in place of `yale_lock`.
             *
             * @var value-of<\Seam\Resources\Device\DeviceType>|string|null
             */
            public string|null $device_type,
            /**
             * Display name of the device, defaults to nickname (if it is set) or `properties.appearance.name`, otherwise. Enables administrators and users to identify the device easily, especially when there are numerous devices.
             */
            public string|null $display_name,
            /**
             * Array of errors associated with the device. Each error object within the array contains two fields: `error_code` and `message`. `error_code` is a string that uniquely identifies the type of error, enabling quick recognition and categorization of the issue. `message` provides a more detailed description of the error, offering insights into the issue and potentially how to rectify it.
             *
             * @var list<\Seam\Resources\Device\Errors>
             */
            public array $errors,
            /**
             * Indicates whether Seam manages the device. See also [Managed and Unmanaged Devices](https://www.seam.co/docs/core-concepts/devices/managed-and-unmanaged-devices).
             */
            public true|null $is_managed,
            /**
             * Indicates whether the device is online.
             */
            public bool|null $is_online,
            /**
             * IDs of the spaces the device is in.
             *
             * @var list<string>|null
             */
            public array|null $space_ids,
            /**
             * Array of warnings associated with the device. Each warning object within the array contains two fields: `warning_code` and `message`. `warning_code` is a string that uniquely identifies the type of warning, enabling quick recognition and categorization of the issue. `message` provides a more detailed description of the warning, offering insights into the issue and potentially how to rectify it.
             *
             * @var list<\Seam\Resources\Device\Warnings>
             */
            public array $warnings,
            /**
             * Unique identifier for the Seam workspace associated with the device.
             */
            public string|null $workspace_id,
            /**
             * Air quality index, if the device measures it.
             */
            public float|null $air_quality_index = null,
            /**
             * Indicates whether the thermostat can be returned to its weekly program, the schedule that is configured on the device itself, releasing any hold that Seam has set.
             */
            public bool|null $can_activate_weekly_program = null,
            /**
             * Indicates whether the lock supports configuring automatic locking.
             */
            public bool|null $can_configure_auto_lock = null,
            /**
             * Indicates whether the device supports controlling its primary target temperature.
             */
            public bool|null $can_control_temperature = null,
            /**
             * Indicates whether the thermostat supports cooling.
             */
            public bool|null $can_hvac_cool = null,
            /**
             * Indicates whether the thermostat supports heating.
             */
            public bool|null $can_hvac_heat = null,
            /**
             * Indicates whether the thermostat supports simultaneous heating and cooling.
             */
            public bool|null $can_hvac_heat_cool = null,
            /**
             * Indicates whether the device supports programming offline access codes.
             */
            public bool|null $can_program_offline_access_codes = null,
            /**
             * Indicates whether the device supports programming online access codes.
             */
            public bool|null $can_program_online_access_codes = null,
            /**
             * Indicates whether the thermostat supports different climate programs for each day of the week.
             */
            public bool|null $can_program_thermostat_programs_as_different_each_day = null,
            /**
             * Indicates whether the thermostat supports a single climate program applied to every day.
             */
            public bool|null $can_program_thermostat_programs_as_same_each_day = null,
            /**
             * Indicates whether the thermostat supports weekday/weekend climate programs.
             */
            public bool|null $can_program_thermostat_programs_as_weekday_weekend = null,
            /**
             * Indicates whether the device supports remote locking.
             */
            public bool|null $can_remotely_lock = null,
            /**
             * Indicates whether the device supports remote unlocking.
             */
            public bool|null $can_remotely_unlock = null,
            /**
             * Indicates whether the thermostat supports running climate programs.
             */
            public bool|null $can_run_thermostat_programs = null,
            /**
             * Indicates whether the device supports simulating connection in a sandbox.
             */
            public bool|null $can_simulate_connection = null,
            /**
             * Indicates whether the device supports simulating disconnection in a sandbox.
             */
            public bool|null $can_simulate_disconnection = null,
            /**
             * Indicates whether the hub supports simulating connection in a sandbox.
             */
            public bool|null $can_simulate_hub_connection = null,
            /**
             * Indicates whether the hub supports simulating disconnection in a sandbox.
             */
            public bool|null $can_simulate_hub_disconnection = null,
            /**
             * Indicates whether the device supports simulating a paid subscription in a sandbox.
             */
            public bool|null $can_simulate_paid_subscription = null,
            /**
             * Indicates whether the device supports simulating removal in a sandbox.
             */
            public bool|null $can_simulate_removal = null,
            /**
             * Indicates whether the camera can stream live video through a camera live view session. `false` while the camera is offline.
             */
            public bool|null $can_stream_live_video = null,
            /**
             * Indicates whether the thermostat can be turned off.
             */
            public bool|null $can_turn_off_hvac = null,
            /**
             * Indicates whether the lock supports unlocking with an access code.
             */
            public bool|null $can_unlock_with_code = null,
            /**
             * IDs of the child devices that belong to this device. Only present when the device has at least one child.
             *
             * @var list<string>|null
             */
            public array|null $child_device_ids = null,
            /**
             * Carbon monoxide concentration in parts per million, if the device measures it.
             */
            public float|null $co_ppm = null,
            /**
             * Carbon dioxide concentration in parts per million, if the device measures it.
             */
            public float|null $co2_ppm = null,
            /**
             * Manufacturer of the device. Represents the hardware brand, which may differ from the provider.
             */
            public \Seam\Resources\Device\DeviceManufacturer|null $device_manufacturer = null,
            /**
             * Provider of the device. Represents the third-party service through which the device is controlled.
             */
            public \Seam\Resources\Device\DeviceProvider|null $device_provider = null,
            /**
             * Estimated number of occupants detected by the device.
             */
            public float|null $estimated_occupant_count = null,
            /**
             * Indicates whether the device was last reported as having its casing opened or tampered with. Omitted when the provider reports no casing state, including when the device does not support casing tamper detection. This is independent of `is_detached_from_mounting_plate`.
             */
            public bool|null $is_casing_tampered_with = null,
            /**
             * Indicates whether the device was last reported as detached from its mounting plate. Omitted when Seam has no accepted observation, including when the device does not support mounting plate detection, reports an unknown status, or is offline. This is the last accepted provider observation, not a guarantee of current hardware state; check `is_online` before acting on it.
             */
            public bool|null $is_detached_from_mounting_plate = null,
            /**
             * Indicates whether the device detects occupancy.
             */
            public bool|null $is_occupancy_detected = null,
            /**
             * Indicates whether the device detects smoking, if the device measures it.
             */
            public bool|null $is_smoking_detected = null,
            /**
             * Indicates whether the device represents spa water rather than pool water. Present only on pool and spa devices.
             */
            public bool|null $is_spa = null,
            /**
             * Indicates whether the water is circulating. Temperature readings are only live while it is circulating. Omitted if the controller does not report it.
             */
            public bool|null $is_water_circulating = null,
            /**
             * Location information for the device.
             */
            public \Seam\Resources\Device\Location|null $location = null,
            /**
             * Display wording for the current mold risk, as reported by the provider or derived by Seam. The values are not stable and are only for display; use mold_risk_index for logic.
             */
            public string|null $mold_display_risk = null,
            /**
             * Mold risk index from 0 (no risk) to 1 (high risk), if the device measures it. Seam defines this scale and maps each provider onto it: 0 = low, 0.5 = medium, 1 = high for providers that report levels.
             */
            public float|null $mold_risk_index = null,
            /**
             * Additional sensors of the same kind on the device, each with a stable `sensor_name`. Present only when the device has more than one sensor of a kind or no single main sensor.
             *
             * @var list<\Seam\Resources\Device\NamedSensors>|null
             */
            public array|null $named_sensors = null,
            /**
             * Optional nickname to describe the device, settable through Seam.
             */
            public string|null $nickname = null,
            /**
             * Noise level in decibels, if the device measures noise.
             */
            public float|null $noise_level_decibels = null,
            /**
             * Noise level as a Noise Risk Score (NRS), if the device reports one.
             */
            public float|null $noise_level_nrs = null,
            /**
             * ID of the parent device that this device belongs to, such as the pool controller of a pool or spa body of water. Omitted if the device does not have a parent.
             */
            public string|null $parent_device_id = null,
            /**
             * Properties of the device.
             */
            public \Seam\Resources\Device\Properties|null $properties = null,
            /**
             * Relative humidity, as a value between 0 and 1, inclusive, if the device measures humidity.
             */
            public float|null $relative_humidity = null,
            /**
             * Salt level reported by the chlorinator, in parts per million. Omitted if the system has no salt chlorinator.
             */
            public float|null $salt_ppm = null,
            /**
             * Temperature in °C, if the device measures temperature.
             */
            public float|null $temperature_celsius = null,
            /**
             * Temperature in °F, if the device measures temperature.
             */
            public float|null $temperature_fahrenheit = null,
            /**
             * Current setting of the device's primary temperature controller.
             */
            public \Seam\Resources\Device\TemperatureSetting|null $temperature_setting = null,
        ) {}
    }
}

namespace Seam\Resources\Device {
    /**
     * Manufacturer of the device. Represents the hardware brand, which may differ from the provider.
     */
    class DeviceManufacturer
    {
        public static function from_json(mixed $json): DeviceManufacturer|null
        {
            if (!$json) {
                return null;
            }
            return new self(
                display_name: $json->display_name ?? null,
                manufacturer: $json->manufacturer ?? null,
                image_url: $json->image_url ?? null,
            );
        }

        public function __construct(
            /**
             * Display name for the manufacturer, such as `August`, `Yale`, `Salto`, and so on.
             */
            public string|null $display_name,
            /**
             * Manufacturer identifier, such as `august`, `yale`, `salto`, and so on.
             */
            public string|null $manufacturer,
            /**
             * Image URL for the manufacturer logo.
             */
            public string|null $image_url = null,
        ) {}
    }

    /**
     * Provider of the device. Represents the third-party service through which the device is controlled.
     */
    class DeviceProvider
    {
        public static function from_json(mixed $json): DeviceProvider|null
        {
            if (!$json) {
                return null;
            }
            return new self(
                device_provider_name: $json->device_provider_name ?? null,
                display_name: $json->display_name ?? null,
                provider_category: $json->provider_category ?? null,
                image_url: $json->image_url ?? null,
            );
        }

        public function __construct(
            /**
             * Device provider name. Corresponds to the integration type, such as `august`, `schlage`, `yale_access`, and so on.
             */
            public string|null $device_provider_name,
            /**
             * Display name for the device provider type.
             */
            public string|null $display_name,
            /**
             * Provider category. Indicates the third-party provider type, such as `stable`, for stable integrations, or `internal`, for internal integrations.
             */
            public string|null $provider_category,
            /**
             * Image URL for the device provider.
             */
            public string|null $image_url = null,
        ) {}
    }

    /**
     * Array of errors associated with the device. Each error object within the array contains two fields: `error_code` and `message`. `error_code` is a string that uniquely identifies the type of error, enabling quick recognition and categorization of the issue. `message` provides a more detailed description of the error, offering insights into the issue and potentially how to rectify it. Known error_code values use subclasses; unknown values use this base class and retain their raw discriminator.
     */
    class Errors
    {
        public static function from_json(mixed $json): Errors|null
        {
            if (!$json) {
                return null;
            }
            $discriminant = is_string($json->error_code ?? null)
                ? \Seam\Resources\Device\Errors\ErrorCode::tryFrom(
                    $json->error_code,
                )
                : null;

            return match ($discriminant) {
                \Seam\Resources\Device\Errors\ErrorCode::ACCOUNT_DISCONNECTED
                    => \Seam\Resources\Device\Errors\AccountDisconnected::from_json(
                    $json,
                ),
                \Seam\Resources\Device\Errors\ErrorCode::SALTO_KS_SUBSCRIPTION_LIMIT_EXCEEDED
                    => \Seam\Resources\Device\Errors\SaltoKsSubscriptionLimitExceeded::from_json(
                    $json,
                ),
                \Seam\Resources\Device\Errors\ErrorCode::INSUFFICIENT_PERMISSIONS
                    => \Seam\Resources\Device\Errors\InsufficientPermissions::from_json(
                    $json,
                ),
                \Seam\Resources\Device\Errors\ErrorCode::DORMAKABA_SITES_DISCONNECTED
                    => \Seam\Resources\Device\Errors\DormakabaSitesDisconnected::from_json(
                    $json,
                ),
                \Seam\Resources\Device\Errors\ErrorCode::DEVICE_OFFLINE
                    => \Seam\Resources\Device\Errors\DeviceOffline::from_json(
                    $json,
                ),
                \Seam\Resources\Device\Errors\ErrorCode::DEVICE_REMOVED
                    => \Seam\Resources\Device\Errors\DeviceRemoved::from_json(
                    $json,
                ),
                \Seam\Resources\Device\Errors\ErrorCode::HUB_DISCONNECTED
                    => \Seam\Resources\Device\Errors\HubDisconnected::from_json(
                    $json,
                ),
                \Seam\Resources\Device\Errors\ErrorCode::DEVICE_DISCONNECTED
                    => \Seam\Resources\Device\Errors\DeviceDisconnected::from_json(
                    $json,
                ),
                \Seam\Resources\Device\Errors\ErrorCode::EMPTY_BACKUP_ACCESS_CODE_POOL
                    => \Seam\Resources\Device\Errors\EmptyBackupAccessCodePool::from_json(
                    $json,
                ),
                \Seam\Resources\Device\Errors\ErrorCode::AUGUST_LOCK_NOT_AUTHORIZED
                    => \Seam\Resources\Device\Errors\AugustLockNotAuthorized::from_json(
                    $json,
                ),
                \Seam\Resources\Device\Errors\ErrorCode::LOW_BATTERY
                    => \Seam\Resources\Device\Errors\LowBattery::from_json(
                    $json,
                ),
                \Seam\Resources\Device\Errors\ErrorCode::MISSING_DEVICE_CREDENTIALS
                    => \Seam\Resources\Device\Errors\MissingDeviceCredentials::from_json(
                    $json,
                ),
                \Seam\Resources\Device\Errors\ErrorCode::AUXILIARY_HEAT_RUNNING
                    => \Seam\Resources\Device\Errors\AuxiliaryHeatRunning::from_json(
                    $json,
                ),
                \Seam\Resources\Device\Errors\ErrorCode::SUBSCRIPTION_REQUIRED
                    => \Seam\Resources\Device\Errors\SubscriptionRequired::from_json(
                    $json,
                ),
                \Seam\Resources\Device\Errors\ErrorCode::BRIDGE_DISCONNECTED
                    => \Seam\Resources\Device\Errors\BridgeDisconnected::from_json(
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
             * Date and time at which Seam created the error.
             */
            public string|null $created_at,
            /**
             * Unique identifier of the type of error. Enables quick recognition and categorization of the issue.
             *
             * @var value-of<\Seam\Resources\Device\Errors\ErrorCode>|string|null
             */
            public string|null $error_code,
            /**
             * Detailed description of the error. Provides insights into the issue and potentially how to rectify it.
             */
            public string|null $message,
        ) {}
    }

    /**
     * Location information for the device.
     */
    class Location
    {
        public static function from_json(mixed $json): Location|null
        {
            if (!$json) {
                return null;
            }
            return new self(
                location_name: $json->location_name ?? null,
                room_name: $json->room_name ?? null,
                time_zone: $json->time_zone ?? null,
            );
        }

        public function __construct(
            /**
             * Name of the device location.
             */
            public string|null $location_name = null,
            /**
             * Name of the room within the device location, when the provider reports one.
             */
            public string|null $room_name = null,
            /**
             * Time zone of the device location.
             */
            public string|null $time_zone = null,
        ) {}
    }

    /**
     * Additional sensors of the same kind on the device, each with a stable `sensor_name`. Present only when the device has more than one sensor of a kind or no single main sensor.
     */
    class NamedSensors
    {
        public static function from_json(mixed $json): NamedSensors|null
        {
            if (!$json) {
                return null;
            }
            return new self(
                display_name: $json->display_name ?? null,
                sensor_name: $json->sensor_name ?? null,
                air_quality_index: $json->air_quality_index ?? null,
                co_ppm: $json->co_ppm ?? null,
                co2_ppm: $json->co2_ppm ?? null,
                estimated_occupant_count: $json->estimated_occupant_count ??
                    null,
                is_occupancy_detected: $json->is_occupancy_detected ?? null,
                is_smoking_detected: $json->is_smoking_detected ?? null,
                mold_display_risk: $json->mold_display_risk ?? null,
                mold_risk_index: $json->mold_risk_index ?? null,
                noise_level_decibels: $json->noise_level_decibels ?? null,
                noise_level_nrs: $json->noise_level_nrs ?? null,
                relative_humidity: $json->relative_humidity ?? null,
                temperature_celsius: $json->temperature_celsius ?? null,
                temperature_fahrenheit: $json->temperature_fahrenheit ?? null,
            );
        }

        public function __construct(
            /**
             * Display name of the sensor. Defaults to `sensor_name`.
             */
            public string|null $display_name,
            /**
             * Stable, hardware-defined name of the sensor, such as a port number.
             */
            public string|null $sensor_name,
            /**
             * Air quality index, if the device measures it.
             */
            public float|null $air_quality_index = null,
            /**
             * Carbon monoxide concentration in parts per million, if the device measures it.
             */
            public float|null $co_ppm = null,
            /**
             * Carbon dioxide concentration in parts per million, if the device measures it.
             */
            public float|null $co2_ppm = null,
            /**
             * Estimated number of occupants detected by the device.
             */
            public float|null $estimated_occupant_count = null,
            /**
             * Indicates whether the device detects occupancy.
             */
            public bool|null $is_occupancy_detected = null,
            /**
             * Indicates whether the device detects smoking, if the device measures it.
             */
            public bool|null $is_smoking_detected = null,
            /**
             * Display wording for the current mold risk, as reported by the provider or derived by Seam. The values are not stable and are only for display; use mold_risk_index for logic.
             */
            public string|null $mold_display_risk = null,
            /**
             * Mold risk index from 0 (no risk) to 1 (high risk), if the device measures it. Seam defines this scale and maps each provider onto it: 0 = low, 0.5 = medium, 1 = high for providers that report levels.
             */
            public float|null $mold_risk_index = null,
            /**
             * Noise level in decibels, if the device measures noise.
             */
            public float|null $noise_level_decibels = null,
            /**
             * Noise level as a Noise Risk Score (NRS), if the device reports one.
             */
            public float|null $noise_level_nrs = null,
            /**
             * Relative humidity, as a value between 0 and 1, inclusive, if the device measures humidity.
             */
            public float|null $relative_humidity = null,
            /**
             * Temperature in °C, if the device measures temperature.
             */
            public float|null $temperature_celsius = null,
            /**
             * Temperature in °F, if the device measures temperature.
             */
            public float|null $temperature_fahrenheit = null,
        ) {}
    }

    /**
     * Properties of the device.
     */
    class Properties
    {
        public static function from_json(mixed $json): Properties|null
        {
            if (!$json) {
                return null;
            }
            return new self(
                appearance: isset($json->appearance)
                    ? \Seam\Resources\Device\Properties\Appearance::from_json(
                        $json->appearance,
                    )
                    : null,
                model: isset($json->model)
                    ? \Seam\Resources\Device\Properties\Model::from_json(
                        $json->model,
                    )
                    : null,
                name: $json->name ?? null,
                online: $json->online ?? null,
                accessory_keypad: isset($json->accessory_keypad)
                    ? \Seam\Resources\Device\Properties\AccessoryKeypad::from_json(
                        $json->accessory_keypad,
                    )
                    : null,
                active_thermostat_schedule_id: $json->active_thermostat_schedule_id ??
                    null,
                akiles_metadata: isset($json->akiles_metadata)
                    ? \Seam\Resources\Device\Properties\AkilesMetadata::from_json(
                        $json->akiles_metadata,
                    )
                    : null,
                aqara_metadata: isset($json->aqara_metadata)
                    ? \Seam\Resources\Device\Properties\AqaraMetadata::from_json(
                        $json->aqara_metadata,
                    )
                    : null,
                arlo_metadata: isset($json->arlo_metadata)
                    ? \Seam\Resources\Device\Properties\ArloMetadata::from_json(
                        $json->arlo_metadata,
                    )
                    : null,
                assa_abloy_credential_service_metadata: isset(
                    $json->assa_abloy_credential_service_metadata,
                )
                    ? \Seam\Resources\Device\Properties\AssaAbloyCredentialServiceMetadata::from_json(
                        $json->assa_abloy_credential_service_metadata,
                    )
                    : null,
                assa_abloy_vostio_metadata: isset(
                    $json->assa_abloy_vostio_metadata,
                )
                    ? \Seam\Resources\Device\Properties\AssaAbloyVostioMetadata::from_json(
                        $json->assa_abloy_vostio_metadata,
                    )
                    : null,
                august_metadata: isset($json->august_metadata)
                    ? \Seam\Resources\Device\Properties\AugustMetadata::from_json(
                        $json->august_metadata,
                    )
                    : null,
                auto_lock_delay_seconds: $json->auto_lock_delay_seconds ?? null,
                auto_lock_enabled: $json->auto_lock_enabled ?? null,
                available_climate_preset_modes: $json->available_climate_preset_modes ??
                    null,
                available_climate_presets: array_map(
                    fn(
                        $a,
                    ) => \Seam\Resources\Device\Properties\AvailableClimatePresets::from_json(
                        $a,
                    ),
                    $json->available_climate_presets ?? [],
                ),
                available_fan_mode_settings: $json->available_fan_mode_settings ??
                    null,
                available_hvac_mode_settings: $json->available_hvac_mode_settings ??
                    null,
                avigilon_alta_metadata: isset($json->avigilon_alta_metadata)
                    ? \Seam\Resources\Device\Properties\AvigilonAltaMetadata::from_json(
                        $json->avigilon_alta_metadata,
                    )
                    : null,
                backup_access_code_pool_enabled: $json->backup_access_code_pool_enabled ??
                    null,
                battery: isset($json->battery)
                    ? \Seam\Resources\Device\Properties\Battery::from_json(
                        $json->battery,
                    )
                    : null,
                battery_level: $json->battery_level ?? null,
                brivo_metadata: isset($json->brivo_metadata)
                    ? \Seam\Resources\Device\Properties\BrivoMetadata::from_json(
                        $json->brivo_metadata,
                    )
                    : null,
                cielo_metadata: isset($json->cielo_metadata)
                    ? \Seam\Resources\Device\Properties\CieloMetadata::from_json(
                        $json->cielo_metadata,
                    )
                    : null,
                code_constraints: array_map(
                    fn(
                        $c,
                    ) => \Seam\Resources\Device\Properties\CodeConstraints::from_json(
                        $c,
                    ),
                    $json->code_constraints ?? [],
                ),
                controlbyweb_metadata: isset($json->controlbyweb_metadata)
                    ? \Seam\Resources\Device\Properties\ControlbywebMetadata::from_json(
                        $json->controlbyweb_metadata,
                    )
                    : null,
                current_climate_setting: isset($json->current_climate_setting)
                    ? \Seam\Resources\Device\Properties\CurrentClimateSetting::from_json(
                        $json->current_climate_setting,
                    )
                    : null,
                currently_triggering_noise_threshold_ids: $json->currently_triggering_noise_threshold_ids ??
                    null,
                door_open: $json->door_open ?? null,
                dormakaba_lyazon_metadata: isset(
                    $json->dormakaba_lyazon_metadata,
                )
                    ? \Seam\Resources\Device\Properties\DormakabaLyazonMetadata::from_json(
                        $json->dormakaba_lyazon_metadata,
                    )
                    : null,
                dormakaba_oracode_iho_metadata: isset(
                    $json->dormakaba_oracode_iho_metadata,
                )
                    ? \Seam\Resources\Device\Properties\DormakabaOracodeIhoMetadata::from_json(
                        $json->dormakaba_oracode_iho_metadata,
                    )
                    : null,
                dormakaba_oracode_metadata: isset(
                    $json->dormakaba_oracode_metadata,
                )
                    ? \Seam\Resources\Device\Properties\DormakabaOracodeMetadata::from_json(
                        $json->dormakaba_oracode_metadata,
                    )
                    : null,
                ecobee_metadata: isset($json->ecobee_metadata)
                    ? \Seam\Resources\Device\Properties\EcobeeMetadata::from_json(
                        $json->ecobee_metadata,
                    )
                    : null,
                eufy_metadata: isset($json->eufy_metadata)
                    ? \Seam\Resources\Device\Properties\EufyMetadata::from_json(
                        $json->eufy_metadata,
                    )
                    : null,
                fallback_climate_preset_key: $json->fallback_climate_preset_key ??
                    null,
                four_suites_metadata: isset($json->four_suites_metadata)
                    ? \Seam\Resources\Device\Properties\FourSuitesMetadata::from_json(
                        $json->four_suites_metadata,
                    )
                    : null,
                genie_metadata: isset($json->genie_metadata)
                    ? \Seam\Resources\Device\Properties\GenieMetadata::from_json(
                        $json->genie_metadata,
                    )
                    : null,
                has_direct_power: $json->has_direct_power ?? null,
                has_native_entry_events: $json->has_native_entry_events ?? null,
                hayward_omnilogic_metadata: isset(
                    $json->hayward_omnilogic_metadata,
                )
                    ? \Seam\Resources\Device\Properties\HaywardOmnilogicMetadata::from_json(
                        $json->hayward_omnilogic_metadata,
                    )
                    : null,
                hikvision_camera_metadata: isset(
                    $json->hikvision_camera_metadata,
                )
                    ? \Seam\Resources\Device\Properties\HikvisionCameraMetadata::from_json(
                        $json->hikvision_camera_metadata,
                    )
                    : null,
                hikvision_nvr_metadata: isset($json->hikvision_nvr_metadata)
                    ? \Seam\Resources\Device\Properties\HikvisionNvrMetadata::from_json(
                        $json->hikvision_nvr_metadata,
                    )
                    : null,
                honeywell_resideo_metadata: isset(
                    $json->honeywell_resideo_metadata,
                )
                    ? \Seam\Resources\Device\Properties\HoneywellResideoMetadata::from_json(
                        $json->honeywell_resideo_metadata,
                    )
                    : null,
                honeywell_tcc_metadata: isset($json->honeywell_tcc_metadata)
                    ? \Seam\Resources\Device\Properties\HoneywellTccMetadata::from_json(
                        $json->honeywell_tcc_metadata,
                    )
                    : null,
                igloo_metadata: isset($json->igloo_metadata)
                    ? \Seam\Resources\Device\Properties\IglooMetadata::from_json(
                        $json->igloo_metadata,
                    )
                    : null,
                igloohome_metadata: isset($json->igloohome_metadata)
                    ? \Seam\Resources\Device\Properties\IgloohomeMetadata::from_json(
                        $json->igloohome_metadata,
                    )
                    : null,
                image_alt_text: $json->image_alt_text ?? null,
                image_url: $json->image_url ?? null,
                is_cooling: $json->is_cooling ?? null,
                is_fan_running: $json->is_fan_running ?? null,
                is_heating: $json->is_heating ?? null,
                is_temporary_manual_override_active: $json->is_temporary_manual_override_active ??
                    null,
                jandy_iaqualink_metadata: isset($json->jandy_iaqualink_metadata)
                    ? \Seam\Resources\Device\Properties\JandyIaqualinkMetadata::from_json(
                        $json->jandy_iaqualink_metadata,
                    )
                    : null,
                keynest_metadata: isset($json->keynest_metadata)
                    ? \Seam\Resources\Device\Properties\KeynestMetadata::from_json(
                        $json->keynest_metadata,
                    )
                    : null,
                keypad_battery: isset($json->keypad_battery)
                    ? \Seam\Resources\Device\Properties\KeypadBattery::from_json(
                        $json->keypad_battery,
                    )
                    : null,
                kisi_metadata: isset($json->kisi_metadata)
                    ? \Seam\Resources\Device\Properties\KisiMetadata::from_json(
                        $json->kisi_metadata,
                    )
                    : null,
                korelock_metadata: isset($json->korelock_metadata)
                    ? \Seam\Resources\Device\Properties\KorelockMetadata::from_json(
                        $json->korelock_metadata,
                    )
                    : null,
                kwikset_metadata: isset($json->kwikset_metadata)
                    ? \Seam\Resources\Device\Properties\KwiksetMetadata::from_json(
                        $json->kwikset_metadata,
                    )
                    : null,
                locked: $json->locked ?? null,
                lockly_metadata: isset($json->lockly_metadata)
                    ? \Seam\Resources\Device\Properties\LocklyMetadata::from_json(
                        $json->lockly_metadata,
                    )
                    : null,
                manufacturer: $json->manufacturer ?? null,
                max_active_codes_supported: $json->max_active_codes_supported ??
                    null,
                max_cooling_set_point_celsius: $json->max_cooling_set_point_celsius ??
                    null,
                max_cooling_set_point_fahrenheit: $json->max_cooling_set_point_fahrenheit ??
                    null,
                max_heating_set_point_celsius: $json->max_heating_set_point_celsius ??
                    null,
                max_heating_set_point_fahrenheit: $json->max_heating_set_point_fahrenheit ??
                    null,
                max_thermostat_daily_program_periods_per_day: $json->max_thermostat_daily_program_periods_per_day ??
                    null,
                max_unique_climate_presets_per_thermostat_weekly_program: $json->max_unique_climate_presets_per_thermostat_weekly_program ??
                    null,
                min_cooling_set_point_celsius: $json->min_cooling_set_point_celsius ??
                    null,
                min_cooling_set_point_fahrenheit: $json->min_cooling_set_point_fahrenheit ??
                    null,
                min_heating_cooling_delta_celsius: $json->min_heating_cooling_delta_celsius ??
                    null,
                min_heating_cooling_delta_fahrenheit: $json->min_heating_cooling_delta_fahrenheit ??
                    null,
                min_heating_set_point_celsius: $json->min_heating_set_point_celsius ??
                    null,
                min_heating_set_point_fahrenheit: $json->min_heating_set_point_fahrenheit ??
                    null,
                minut_metadata: isset($json->minut_metadata)
                    ? \Seam\Resources\Device\Properties\MinutMetadata::from_json(
                        $json->minut_metadata,
                    )
                    : null,
                nest_metadata: isset($json->nest_metadata)
                    ? \Seam\Resources\Device\Properties\NestMetadata::from_json(
                        $json->nest_metadata,
                    )
                    : null,
                noise_level_decibels: $json->noise_level_decibels ?? null,
                noiseaware_metadata: isset($json->noiseaware_metadata)
                    ? \Seam\Resources\Device\Properties\NoiseawareMetadata::from_json(
                        $json->noiseaware_metadata,
                    )
                    : null,
                nuki_metadata: isset($json->nuki_metadata)
                    ? \Seam\Resources\Device\Properties\NukiMetadata::from_json(
                        $json->nuki_metadata,
                    )
                    : null,
                offline_time_frame_options: array_map(
                    fn(
                        $o,
                    ) => \Seam\Resources\Device\Properties\OfflineTimeFrameOptions::from_json(
                        $o,
                    ),
                    $json->offline_time_frame_options ?? [],
                ),
                omnitec_metadata: isset($json->omnitec_metadata)
                    ? \Seam\Resources\Device\Properties\OmnitecMetadata::from_json(
                        $json->omnitec_metadata,
                    )
                    : null,
                online_time_frame_options: array_map(
                    fn(
                        $o,
                    ) => \Seam\Resources\Device\Properties\OnlineTimeFrameOptions::from_json(
                        $o,
                    ),
                    $json->online_time_frame_options ?? [],
                ),
                pentair_intellicenter_metadata: isset(
                    $json->pentair_intellicenter_metadata,
                )
                    ? \Seam\Resources\Device\Properties\PentairIntellicenterMetadata::from_json(
                        $json->pentair_intellicenter_metadata,
                    )
                    : null,
                relative_humidity: $json->relative_humidity ?? null,
                reolink_metadata: isset($json->reolink_metadata)
                    ? \Seam\Resources\Device\Properties\ReolinkMetadata::from_json(
                        $json->reolink_metadata,
                    )
                    : null,
                ring_metadata: isset($json->ring_metadata)
                    ? \Seam\Resources\Device\Properties\RingMetadata::from_json(
                        $json->ring_metadata,
                    )
                    : null,
                salto_ks_metadata: isset($json->salto_ks_metadata)
                    ? \Seam\Resources\Device\Properties\SaltoKsMetadata::from_json(
                        $json->salto_ks_metadata,
                    )
                    : null,
                salto_space_credential_service_metadata: isset(
                    $json->salto_space_credential_service_metadata,
                )
                    ? \Seam\Resources\Device\Properties\SaltoSpaceCredentialServiceMetadata::from_json(
                        $json->salto_space_credential_service_metadata,
                    )
                    : null,
                schlage_metadata: isset($json->schlage_metadata)
                    ? \Seam\Resources\Device\Properties\SchlageMetadata::from_json(
                        $json->schlage_metadata,
                    )
                    : null,
                seam_bridge_metadata: isset($json->seam_bridge_metadata)
                    ? \Seam\Resources\Device\Properties\SeamBridgeMetadata::from_json(
                        $json->seam_bridge_metadata,
                    )
                    : null,
                sensi_metadata: isset($json->sensi_metadata)
                    ? \Seam\Resources\Device\Properties\SensiMetadata::from_json(
                        $json->sensi_metadata,
                    )
                    : null,
                sensibo_metadata: isset($json->sensibo_metadata)
                    ? \Seam\Resources\Device\Properties\SensiboMetadata::from_json(
                        $json->sensibo_metadata,
                    )
                    : null,
                serial_number: $json->serial_number ?? null,
                smartthings_metadata: isset($json->smartthings_metadata)
                    ? \Seam\Resources\Device\Properties\SmartthingsMetadata::from_json(
                        $json->smartthings_metadata,
                    )
                    : null,
                supported_code_lengths: $json->supported_code_lengths ?? null,
                supports_backup_access_code_pool: $json->supports_backup_access_code_pool ??
                    null,
                tado_metadata: isset($json->tado_metadata)
                    ? \Seam\Resources\Device\Properties\TadoMetadata::from_json(
                        $json->tado_metadata,
                    )
                    : null,
                tapo_metadata: isset($json->tapo_metadata)
                    ? \Seam\Resources\Device\Properties\TapoMetadata::from_json(
                        $json->tapo_metadata,
                    )
                    : null,
                tedee_metadata: isset($json->tedee_metadata)
                    ? \Seam\Resources\Device\Properties\TedeeMetadata::from_json(
                        $json->tedee_metadata,
                    )
                    : null,
                temperature_celsius: $json->temperature_celsius ?? null,
                temperature_fahrenheit: $json->temperature_fahrenheit ?? null,
                temperature_threshold: isset($json->temperature_threshold)
                    ? \Seam\Resources\Device\Properties\TemperatureThreshold::from_json(
                        $json->temperature_threshold,
                    )
                    : null,
                thermostat_daily_program_period_precision_minutes: $json->thermostat_daily_program_period_precision_minutes ??
                    null,
                thermostat_daily_programs: array_map(
                    fn(
                        $t,
                    ) => \Seam\Resources\Device\Properties\ThermostatDailyPrograms::from_json(
                        $t,
                    ),
                    $json->thermostat_daily_programs ?? [],
                ),
                thermostat_weekly_program: isset(
                    $json->thermostat_weekly_program,
                )
                    ? \Seam\Resources\Device\Properties\ThermostatWeeklyProgram::from_json(
                        $json->thermostat_weekly_program,
                    )
                    : null,
                ttlock_metadata: isset($json->ttlock_metadata)
                    ? \Seam\Resources\Device\Properties\TtlockMetadata::from_json(
                        $json->ttlock_metadata,
                    )
                    : null,
                tuya_metadata: isset($json->tuya_metadata)
                    ? \Seam\Resources\Device\Properties\TuyaMetadata::from_json(
                        $json->tuya_metadata,
                    )
                    : null,
                two_n_metadata: isset($json->two_n_metadata)
                    ? \Seam\Resources\Device\Properties\TwoNMetadata::from_json(
                        $json->two_n_metadata,
                    )
                    : null,
                ultraloq_metadata: isset($json->ultraloq_metadata)
                    ? \Seam\Resources\Device\Properties\UltraloqMetadata::from_json(
                        $json->ultraloq_metadata,
                    )
                    : null,
                unifi_protect_metadata: isset($json->unifi_protect_metadata)
                    ? \Seam\Resources\Device\Properties\UnifiProtectMetadata::from_json(
                        $json->unifi_protect_metadata,
                    )
                    : null,
                visionline_metadata: isset($json->visionline_metadata)
                    ? \Seam\Resources\Device\Properties\VisionlineMetadata::from_json(
                        $json->visionline_metadata,
                    )
                    : null,
                wyze_metadata: isset($json->wyze_metadata)
                    ? \Seam\Resources\Device\Properties\WyzeMetadata::from_json(
                        $json->wyze_metadata,
                    )
                    : null,
                yacan_metadata: isset($json->yacan_metadata)
                    ? \Seam\Resources\Device\Properties\YacanMetadata::from_json(
                        $json->yacan_metadata,
                    )
                    : null,
                yale_connect_metadata: isset($json->yale_connect_metadata)
                    ? \Seam\Resources\Device\Properties\YaleConnectMetadata::from_json(
                        $json->yale_connect_metadata,
                    )
                    : null,
            );
        }

        public function __construct(
            /**
             * Appearance-related properties, as reported by the device.
             */
            public \Seam\Resources\Device\Properties\Appearance|null $appearance,
            /**
             * Device model-related properties.
             */
            public \Seam\Resources\Device\Properties\Model|null $model,
            /**
             * Name of the device.
             *
             * @deprecated use device.display_name instead
             */
            public string|null $name,
            /**
             * Indicates whether the device is online.
             */
            public bool|null $online,
            /**
             * Accessory keypad properties and state.
             */
            public \Seam\Resources\Device\Properties\AccessoryKeypad|null $accessory_keypad = null,
            /**
             * ID of the active [thermostat schedule](https://www.seam.co/docs/capability-guides/thermostats/creating-and-managing-thermostat-schedules).
             */
            public string|null $active_thermostat_schedule_id = null,
            /**
             * Metadata for an Akiles device.
             */
            public \Seam\Resources\Device\Properties\AkilesMetadata|null $akiles_metadata = null,
            /**
             * Metadata for an Aqara device.
             */
            public \Seam\Resources\Device\Properties\AqaraMetadata|null $aqara_metadata = null,
            /**
             * Metadata for an Arlo camera.
             */
            public \Seam\Resources\Device\Properties\ArloMetadata|null $arlo_metadata = null,
            /**
             * ASSA ABLOY Credential Service metadata for the phone.
             */
            public \Seam\Resources\Device\Properties\AssaAbloyCredentialServiceMetadata|null $assa_abloy_credential_service_metadata = null,
            /**
             * Metadata for an ASSA ABLOY Vostio system.
             */
            public \Seam\Resources\Device\Properties\AssaAbloyVostioMetadata|null $assa_abloy_vostio_metadata = null,
            /**
             * Metadata for an August device.
             */
            public \Seam\Resources\Device\Properties\AugustMetadata|null $august_metadata = null,
            /**
             * The delay in seconds before the lock automatically locks after being unlocked.
             */
            public float|null $auto_lock_delay_seconds = null,
            /**
             * Indicates whether automatic locking is enabled.
             */
            public bool|null $auto_lock_enabled = null,
            /**
             * Climate preset modes that the thermostat supports, such as "home", "away", "wake", "sleep", "occupied", and "unoccupied".
             *
             * @var list<string>|null
             */
            public array|null $available_climate_preset_modes = null,
            /**
             * Available [climate presets](https://www.seam.co/docs/capability-guides/thermostats/creating-and-managing-climate-presets) for the thermostat.
             *
             * @var list<\Seam\Resources\Device\Properties\AvailableClimatePresets>|null
             */
            public array|null $available_climate_presets = null,
            /**
             * Fan mode settings that the thermostat supports.
             *
             * @var list<string>|null
             */
            public array|null $available_fan_mode_settings = null,
            /**
             * HVAC mode settings that the thermostat supports.
             *
             * @var list<string>|null
             */
            public array|null $available_hvac_mode_settings = null,
            /**
             * Metadata for an Avigilon Alta system.
             */
            public \Seam\Resources\Device\Properties\AvigilonAltaMetadata|null $avigilon_alta_metadata = null,
            /**
             * Indicates whether the [backup access code pool](https://www.seam.co/docs/low-level-apis/smart-locks/access-codes/backup-access-codes) is currently enabled for the device. To disable it, set this to `false` using [/devices/update](https://www.seam.co/docs/api/devices/update).
             */
            public bool|null $backup_access_code_pool_enabled = null,
            /**
             * Represents the current status of the battery charge level.
             */
            public \Seam\Resources\Device\Properties\Battery|null $battery = null,
            /**
             * Indicates the battery level of the device as a decimal value between 0 and 1, inclusive.
             */
            public float|null $battery_level = null,
            /**
             * Metadata for a Brivo device.
             */
            public \Seam\Resources\Device\Properties\BrivoMetadata|null $brivo_metadata = null,
            /**
             * Metadata for a Cielo device.
             */
            public \Seam\Resources\Device\Properties\CieloMetadata|null $cielo_metadata = null,
            /**
             * Constraints on access codes for the device. Seam represents each constraint as an object with a `constraint_type` property. Depending on the constraint type, there may also be additional properties. Note that some constraints are manufacturer- or device-specific.
             *
             * @var list<\Seam\Resources\Device\Properties\CodeConstraints>|null
             */
            public array|null $code_constraints = null,
            /**
             * Metadata for a ControlByWeb device.
             */
            public \Seam\Resources\Device\Properties\ControlbywebMetadata|null $controlbyweb_metadata = null,
            /**
             * Current climate setting.
             */
            public \Seam\Resources\Device\Properties\CurrentClimateSetting|null $current_climate_setting = null,
            /**
             * Array of noise threshold IDs that are currently triggering.
             *
             * @var list<string>|null
             */
            public array|null $currently_triggering_noise_threshold_ids = null,
            /**
             * Indicates whether the door is open.
             */
            public bool|null $door_open = null,
            /**
             * Metadata for a dormakaba Lyazon device.
             */
            public \Seam\Resources\Device\Properties\DormakabaLyazonMetadata|null $dormakaba_lyazon_metadata = null,
            /**
             * Metadata for a dormakaba Oracode Homeowner's Portal device.
             */
            public \Seam\Resources\Device\Properties\DormakabaOracodeIhoMetadata|null $dormakaba_oracode_iho_metadata = null,
            /**
             * Metadata for a dormakaba Oracode device.
             */
            public \Seam\Resources\Device\Properties\DormakabaOracodeMetadata|null $dormakaba_oracode_metadata = null,
            /**
             * Metadata for an ecobee device.
             */
            public \Seam\Resources\Device\Properties\EcobeeMetadata|null $ecobee_metadata = null,
            /**
             * Metadata for a Eufy device.
             */
            public \Seam\Resources\Device\Properties\EufyMetadata|null $eufy_metadata = null,
            /**
             * Key of the [fallback climate preset](https://www.seam.co/docs/capability-guides/thermostats/creating-and-managing-climate-presets/setting-the-fallback-climate-preset) for the thermostat.
             */
            public string|null $fallback_climate_preset_key = null,
            /**
             * Metadata for a 4SUITES device.
             */
            public \Seam\Resources\Device\Properties\FourSuitesMetadata|null $four_suites_metadata = null,
            /**
             * Metadata for a Genie device.
             */
            public \Seam\Resources\Device\Properties\GenieMetadata|null $genie_metadata = null,
            /**
             * Indicates whether the device has direct power.
             */
            public bool|null $has_direct_power = null,
            /**
             * Indicates whether the device supports native entry events.
             */
            public bool|null $has_native_entry_events = null,
            /**
             * Metadata for a Hayward OmniLogic pool controller, pool, or spa.
             */
            public \Seam\Resources\Device\Properties\HaywardOmnilogicMetadata|null $hayward_omnilogic_metadata = null,
            /**
             * Metadata for a Hikvision camera.
             */
            public \Seam\Resources\Device\Properties\HikvisionCameraMetadata|null $hikvision_camera_metadata = null,
            /**
             * Metadata for a camera recorded by a Hikvision NVR.
             */
            public \Seam\Resources\Device\Properties\HikvisionNvrMetadata|null $hikvision_nvr_metadata = null,
            /**
             * Metadata for a Honeywell Resideo device.
             */
            public \Seam\Resources\Device\Properties\HoneywellResideoMetadata|null $honeywell_resideo_metadata = null,
            /**
             * Metadata for a Honeywell Total Connect Comfort thermostat.
             */
            public \Seam\Resources\Device\Properties\HoneywellTccMetadata|null $honeywell_tcc_metadata = null,
            /**
             * Metadata for an igloo device.
             */
            public \Seam\Resources\Device\Properties\IglooMetadata|null $igloo_metadata = null,
            /**
             * Metadata for an igloohome device.
             */
            public \Seam\Resources\Device\Properties\IgloohomeMetadata|null $igloohome_metadata = null,
            /**
             * Alt text for the device image.
             */
            public string|null $image_alt_text = null,
            /**
             * Image URL for the device.
             */
            public string|null $image_url = null,
            /**
             * Indicates whether the connected HVAC system is currently cooling, as reported by the thermostat.
             */
            public bool|null $is_cooling = null,
            /**
             * Indicates whether the fan in the connected HVAC system is currently running, as reported by the thermostat.
             */
            public bool|null $is_fan_running = null,
            /**
             * Indicates whether the connected HVAC system is currently heating, as reported by the thermostat.
             */
            public bool|null $is_heating = null,
            /**
             * Indicates whether the current thermostat settings differ from the most recent active program or schedule that Seam activated. For this condition to occur, `current_climate_setting.manual_override_allowed` must also be `true`.
             */
            public bool|null $is_temporary_manual_override_active = null,
            /**
             * Metadata for a Jandy iAquaLink pool controller, pool, or spa.
             */
            public \Seam\Resources\Device\Properties\JandyIaqualinkMetadata|null $jandy_iaqualink_metadata = null,
            /**
             * Metadata for a KeyNest device.
             */
            public \Seam\Resources\Device\Properties\KeynestMetadata|null $keynest_metadata = null,
            /**
             * Keypad battery status.
             *
             * @deprecated Use `accessory_keypad.battery` instead.
             */
            public \Seam\Resources\Device\Properties\KeypadBattery|null $keypad_battery = null,
            /**
             * Metadata for a Kisi device.
             */
            public \Seam\Resources\Device\Properties\KisiMetadata|null $kisi_metadata = null,
            /**
             * Metadata for a Korelock device.
             */
            public \Seam\Resources\Device\Properties\KorelockMetadata|null $korelock_metadata = null,
            /**
             * Metadata for a Kwikset device.
             */
            public \Seam\Resources\Device\Properties\KwiksetMetadata|null $kwikset_metadata = null,
            /**
             * Indicates whether the lock is locked.
             */
            public bool|null $locked = null,
            /**
             * Metadata for a Lockly device.
             */
            public \Seam\Resources\Device\Properties\LocklyMetadata|null $lockly_metadata = null,
            /**
             * Manufacturer of the device. When a device, such as a smart lock, is connected through a smart hub, the manufacturer of the device might be different from that of the smart hub.
             */
            public string|null $manufacturer = null,
            /**
             * Maximum number of active access codes that the device supports.
             */
            public float|null $max_active_codes_supported = null,
            /**
             * Maximum [cooling set point](https://www.seam.co/docs/capability-guides/thermostats/understanding-thermostat-concepts/set-points#cooling-set-point) in °C.
             */
            public float|null $max_cooling_set_point_celsius = null,
            /**
             * Maximum [cooling set point](https://www.seam.co/docs/capability-guides/thermostats/understanding-thermostat-concepts/set-points#cooling-set-point) in °F.
             */
            public float|null $max_cooling_set_point_fahrenheit = null,
            /**
             * Maximum [heating set point](https://www.seam.co/docs/capability-guides/thermostats/understanding-thermostat-concepts/set-points#heating-set-point) in °C.
             */
            public float|null $max_heating_set_point_celsius = null,
            /**
             * Maximum [heating set point](https://www.seam.co/docs/capability-guides/thermostats/understanding-thermostat-concepts/set-points#heating-set-point) in °F.
             */
            public float|null $max_heating_set_point_fahrenheit = null,
            /**
             * Maximum number of periods that the thermostat can support per day. For example, if the thermostat supports 4 periods per day, this value is 4.
             */
            public float|null $max_thermostat_daily_program_periods_per_day = null,
            /**
             * Maximum number of climate presets that the thermostat can support for weekly programming.
             */
            public float|null $max_unique_climate_presets_per_thermostat_weekly_program = null,
            /**
             * Minimum [cooling set point](https://www.seam.co/docs/capability-guides/thermostats/understanding-thermostat-concepts/set-points#cooling-set-point) in °C.
             */
            public float|null $min_cooling_set_point_celsius = null,
            /**
             * Minimum [cooling set point](https://www.seam.co/docs/capability-guides/thermostats/understanding-thermostat-concepts/set-points#cooling-set-point) in °F.
             */
            public float|null $min_cooling_set_point_fahrenheit = null,
            /**
             * Minimum [temperature difference](https://www.seam.co/docs/capability-guides/thermostats/understanding-thermostat-concepts/set-points#minimum-heating-cooling-temperature-delta) in °C between the cooling and heating set points when in heat-cool (auto) mode.
             */
            public float|null $min_heating_cooling_delta_celsius = null,
            /**
             * Minimum [temperature difference](https://www.seam.co/docs/capability-guides/thermostats/understanding-thermostat-concepts/set-points#minimum-heating-cooling-temperature-delta) in °F between the cooling and heating set points when in heat-cool (auto) mode.
             */
            public float|null $min_heating_cooling_delta_fahrenheit = null,
            /**
             * Minimum [heating set point](https://www.seam.co/docs/capability-guides/thermostats/understanding-thermostat-concepts/set-points#heating-set-point) in °C.
             */
            public float|null $min_heating_set_point_celsius = null,
            /**
             * Minimum [heating set point](https://www.seam.co/docs/capability-guides/thermostats/understanding-thermostat-concepts/set-points#heating-set-point) in °F.
             */
            public float|null $min_heating_set_point_fahrenheit = null,
            /**
             * Metadata for a Minut device.
             */
            public \Seam\Resources\Device\Properties\MinutMetadata|null $minut_metadata = null,
            /**
             * Metadata for a Google Nest device.
             */
            public \Seam\Resources\Device\Properties\NestMetadata|null $nest_metadata = null,
            /**
             * Indicates current noise level in decibels, if the device supports noise detection.
             */
            public float|null $noise_level_decibels = null,
            /**
             * Metadata for a NoiseAware device.
             */
            public \Seam\Resources\Device\Properties\NoiseawareMetadata|null $noiseaware_metadata = null,
            /**
             * Metadata for a Nuki device.
             */
            public \Seam\Resources\Device\Properties\NukiMetadata|null $nuki_metadata = null,
            /**
             * Time frames that may be requested when creating an offline access code, expressed as a list of options. The caller picks one option (by matching the requested duration when the options' duration ranges do not overlap, or by `display_name` when they do) and satisfies that one option's rules. When `undefined`, any time frame works.
             *
             * @var list<\Seam\Resources\Device\Properties\OfflineTimeFrameOptions>|null
             */
            public array|null $offline_time_frame_options = null,
            /**
             * Metadata for an Omnitec device.
             */
            public \Seam\Resources\Device\Properties\OmnitecMetadata|null $omnitec_metadata = null,
            /**
             * Time frames that may be requested when creating an online access code, expressed as a list of options. The caller picks one option (by matching the requested duration when the options' duration ranges do not overlap, or by `display_name` when they do) and satisfies that one option's rules. When `undefined`, any time frame works.
             *
             * @var list<\Seam\Resources\Device\Properties\OnlineTimeFrameOptions>|null
             */
            public array|null $online_time_frame_options = null,
            /**
             * Metadata for a Pentair IntelliCenter pool controller, pool, or spa.
             */
            public \Seam\Resources\Device\Properties\PentairIntellicenterMetadata|null $pentair_intellicenter_metadata = null,
            /**
             * Reported relative humidity, as a value between 0 and 1, inclusive.
             */
            public float|null $relative_humidity = null,
            /**
             * Metadata for a Reolink camera.
             */
            public \Seam\Resources\Device\Properties\ReolinkMetadata|null $reolink_metadata = null,
            /**
             * Metadata for a Ring device.
             */
            public \Seam\Resources\Device\Properties\RingMetadata|null $ring_metadata = null,
            /**
             * Metadata for a Salto KS device.
             */
            public \Seam\Resources\Device\Properties\SaltoKsMetadata|null $salto_ks_metadata = null,
            /**
             * Salto Space credential service metadata for the phone.
             */
            public \Seam\Resources\Device\Properties\SaltoSpaceCredentialServiceMetadata|null $salto_space_credential_service_metadata = null,
            /**
             * Metadata for a Schlage device.
             */
            public \Seam\Resources\Device\Properties\SchlageMetadata|null $schlage_metadata = null,
            /**
             * Metadata for Seam Bridge.
             */
            public \Seam\Resources\Device\Properties\SeamBridgeMetadata|null $seam_bridge_metadata = null,
            /**
             * Metadata for a Sensi device.
             */
            public \Seam\Resources\Device\Properties\SensiMetadata|null $sensi_metadata = null,
            /**
             * Metadata for a Sensibo device.
             */
            public \Seam\Resources\Device\Properties\SensiboMetadata|null $sensibo_metadata = null,
            /**
             * Serial number of the device.
             */
            public string|null $serial_number = null,
            /**
             * Metadata for a SmartThings device.
             */
            public \Seam\Resources\Device\Properties\SmartthingsMetadata|null $smartthings_metadata = null,
            /**
             * Supported code lengths for access codes.
             *
             * @var list<float>|null
             */
            public array|null $supported_code_lengths = null,
            /**
             * Indicates whether the device supports a [backup access code pool](https://www.seam.co/docs/low-level-apis/smart-locks/access-codes/backup-access-codes).
             */
            public bool|null $supports_backup_access_code_pool = null,
            /**
             * Metadata for a tado° device.
             */
            public \Seam\Resources\Device\Properties\TadoMetadata|null $tado_metadata = null,
            /**
             * Metadata for a Tapo camera.
             */
            public \Seam\Resources\Device\Properties\TapoMetadata|null $tapo_metadata = null,
            /**
             * Metadata for a Tedee device.
             */
            public \Seam\Resources\Device\Properties\TedeeMetadata|null $tedee_metadata = null,
            /**
             * Reported temperature in °C.
             */
            public float|null $temperature_celsius = null,
            /**
             * Reported temperature in °F.
             */
            public float|null $temperature_fahrenheit = null,
            /**
             * Current [temperature threshold](https://www.seam.co/docs/capability-guides/thermostats/setting-and-monitoring-temperature-thresholds) set for the thermostat.
             */
            public \Seam\Resources\Device\Properties\TemperatureThreshold|null $temperature_threshold = null,
            /**
             * Precision of the thermostat's period in minutes. For example, if the thermostat supports 15-minute periods, this value is 15. All values are relative to the top of the hour, so for 15 minutes, the periods would be 0, 15, 30, and 45 minutes past the hour.
             */
            public float|null $thermostat_daily_program_period_precision_minutes = null,
            /**
             * Configured [daily programs](https://www.seam.co/docs/capability-guides/thermostats/creating-and-managing-thermostat-programs) for the thermostat.
             *
             * @var list<\Seam\Resources\Device\Properties\ThermostatDailyPrograms>|null
             */
            public array|null $thermostat_daily_programs = null,
            /**
             * Current [weekly program](https://www.seam.co/docs/capability-guides/thermostats/creating-and-managing-thermostat-programs) for the thermostat.
             */
            public \Seam\Resources\Device\Properties\ThermostatWeeklyProgram|null $thermostat_weekly_program = null,
            /**
             * Metadata for a TTLock device.
             */
            public \Seam\Resources\Device\Properties\TtlockMetadata|null $ttlock_metadata = null,
            /**
             * Metadata for a Tuya device.
             */
            public \Seam\Resources\Device\Properties\TuyaMetadata|null $tuya_metadata = null,
            /**
             * Metadata for a 2N device.
             */
            public \Seam\Resources\Device\Properties\TwoNMetadata|null $two_n_metadata = null,
            /**
             * Metadata for an Ultraloq device.
             */
            public \Seam\Resources\Device\Properties\UltraloqMetadata|null $ultraloq_metadata = null,
            /**
             * Metadata for a UniFi Protect camera.
             */
            public \Seam\Resources\Device\Properties\UnifiProtectMetadata|null $unifi_protect_metadata = null,
            /**
             * Metadata for an ASSA ABLOY Visionline system.
             */
            public \Seam\Resources\Device\Properties\VisionlineMetadata|null $visionline_metadata = null,
            /**
             * Metadata for a Wyze device.
             */
            public \Seam\Resources\Device\Properties\WyzeMetadata|null $wyze_metadata = null,
            /**
             * Metadata for a Yacan device.
             */
            public \Seam\Resources\Device\Properties\YacanMetadata|null $yacan_metadata = null,
            /**
             * Metadata for a Yale Connect lock.
             */
            public \Seam\Resources\Device\Properties\YaleConnectMetadata|null $yale_connect_metadata = null,
        ) {}
    }

    /**
     * Current setting of the device's primary temperature controller.
     */
    class TemperatureSetting
    {
        public static function from_json(mixed $json): TemperatureSetting|null
        {
            if (!$json) {
                return null;
            }
            return new self(
                controller_mode: $json->controller_mode ?? null,
                heating_set_point_celsius: $json->heating_set_point_celsius ??
                    null,
                heating_set_point_fahrenheit: $json->heating_set_point_fahrenheit ??
                    null,
            );
        }

        public function __construct(
            /**
             * Operating mode requested from the device's primary temperature controller.
             *
             * @var value-of<\Seam\Resources\Device\TemperatureSetting\ControllerMode>|string|null
             */
            public string|null $controller_mode,
            /**
             * Temperature to which the controller should heat, in °C. The controller can retain this value while it is off.
             */
            public float|null $heating_set_point_celsius = null,
            /**
             * Temperature to which the controller should heat, in °F. The controller can retain this value while it is off.
             */
            public float|null $heating_set_point_fahrenheit = null,
        ) {}
    }

    /**
     * Array of warnings associated with the device. Each warning object within the array contains two fields: `warning_code` and `message`. `warning_code` is a string that uniquely identifies the type of warning, enabling quick recognition and categorization of the issue. `message` provides a more detailed description of the warning, offering insights into the issue and potentially how to rectify it. Known warning_code values use subclasses; unknown values use this base class and retain their raw discriminator.
     */
    class Warnings
    {
        public static function from_json(mixed $json): Warnings|null
        {
            if (!$json) {
                return null;
            }
            $discriminant = is_string($json->warning_code ?? null)
                ? \Seam\Resources\Device\Warnings\WarningCode::tryFrom(
                    $json->warning_code,
                )
                : null;

            return match ($discriminant) {
                \Seam\Resources\Device\Warnings\WarningCode::PARTIAL_BACKUP_ACCESS_CODE_POOL
                    => \Seam\Resources\Device\Warnings\PartialBackupAccessCodePool::from_json(
                    $json,
                ),
                \Seam\Resources\Device\Warnings\WarningCode::MANY_ACTIVE_BACKUP_CODES
                    => \Seam\Resources\Device\Warnings\ManyActiveBackupCodes::from_json(
                    $json,
                ),
                \Seam\Resources\Device\Warnings\WarningCode::THIRD_PARTY_INTEGRATION_DETECTED
                    => \Seam\Resources\Device\Warnings\ThirdPartyIntegrationDetected::from_json(
                    $json,
                ),
                \Seam\Resources\Device\Warnings\WarningCode::TTLOCK_LOCK_GATEWAY_UNLOCKING_NOT_ENABLED
                    => \Seam\Resources\Device\Warnings\TtlockLockGatewayUnlockingNotEnabled::from_json(
                    $json,
                ),
                \Seam\Resources\Device\Warnings\WarningCode::TTLOCK_WEAK_GATEWAY_SIGNAL
                    => \Seam\Resources\Device\Warnings\TtlockWeakGatewaySignal::from_json(
                    $json,
                ),
                \Seam\Resources\Device\Warnings\WarningCode::POWER_SAVING_MODE
                    => \Seam\Resources\Device\Warnings\PowerSavingMode::from_json(
                    $json,
                ),
                \Seam\Resources\Device\Warnings\WarningCode::TEMPERATURE_THRESHOLD_EXCEEDED
                    => \Seam\Resources\Device\Warnings\TemperatureThresholdExceeded::from_json(
                    $json,
                ),
                \Seam\Resources\Device\Warnings\WarningCode::DEVICE_COMMUNICATION_DEGRADED
                    => \Seam\Resources\Device\Warnings\DeviceCommunicationDegraded::from_json(
                    $json,
                ),
                \Seam\Resources\Device\Warnings\WarningCode::SCHEDULED_MAINTENANCE_WINDOW
                    => \Seam\Resources\Device\Warnings\ScheduledMaintenanceWindow::from_json(
                    $json,
                ),
                \Seam\Resources\Device\Warnings\WarningCode::DEVICE_HAS_FLAKY_CONNECTION
                    => \Seam\Resources\Device\Warnings\DeviceHasFlakyConnection::from_json(
                    $json,
                ),
                \Seam\Resources\Device\Warnings\WarningCode::SALTO_KS_OFFICE_MODE
                    => \Seam\Resources\Device\Warnings\SaltoKsOfficeMode::from_json(
                    $json,
                ),
                \Seam\Resources\Device\Warnings\WarningCode::SALTO_KS_PRIVACY_MODE
                    => \Seam\Resources\Device\Warnings\SaltoKsPrivacyMode::from_json(
                    $json,
                ),
                \Seam\Resources\Device\Warnings\WarningCode::PRIVACY_MODE
                    => \Seam\Resources\Device\Warnings\PrivacyMode::from_json(
                    $json,
                ),
                \Seam\Resources\Device\Warnings\WarningCode::SALTO_KS_SUBSCRIPTION_LIMIT_ALMOST_REACHED
                    => \Seam\Resources\Device\Warnings\SaltoKsSubscriptionLimitAlmostReached::from_json(
                    $json,
                ),
                \Seam\Resources\Device\Warnings\WarningCode::SALTO_KS_LOCK_ACCESS_CODE_SUPPORT_REMOVED
                    => \Seam\Resources\Device\Warnings\SaltoKsLockAccessCodeSupportRemoved::from_json(
                    $json,
                ),
                \Seam\Resources\Device\Warnings\WarningCode::UNKNOWN_ISSUE_WITH_PHONE
                    => \Seam\Resources\Device\Warnings\UnknownIssueWithPhone::from_json(
                    $json,
                ),
                \Seam\Resources\Device\Warnings\WarningCode::LOCKLY_TIME_ZONE_NOT_CONFIGURED
                    => \Seam\Resources\Device\Warnings\LocklyTimeZoneNotConfigured::from_json(
                    $json,
                ),
                \Seam\Resources\Device\Warnings\WarningCode::ULTRALOQ_TIME_ZONE_UNKNOWN
                    => \Seam\Resources\Device\Warnings\UltraloqTimeZoneUnknown::from_json(
                    $json,
                ),
                \Seam\Resources\Device\Warnings\WarningCode::TIME_ZONE_UNKNOWN
                    => \Seam\Resources\Device\Warnings\TimeZoneUnknown::from_json(
                    $json,
                ),
                \Seam\Resources\Device\Warnings\WarningCode::TIME_ZONE_MISMATCH
                    => \Seam\Resources\Device\Warnings\TimeZoneMismatch::from_json(
                    $json,
                ),
                \Seam\Resources\Device\Warnings\WarningCode::TWO_N_DEVICE_MISSING_TIMEZONE
                    => \Seam\Resources\Device\Warnings\TwoNDeviceMissingTimezone::from_json(
                    $json,
                ),
                \Seam\Resources\Device\Warnings\WarningCode::HUB_REQUIRED_FOR_ADDITIONAL_CAPABILITIES
                    => \Seam\Resources\Device\Warnings\HubRequiredForAdditionalCapabilities::from_json(
                    $json,
                ),
                \Seam\Resources\Device\Warnings\WarningCode::SERVICE_MODE
                    => \Seam\Resources\Device\Warnings\ServiceMode::from_json(
                    $json,
                ),
                \Seam\Resources\Device\Warnings\WarningCode::WATER_NOT_CIRCULATING
                    => \Seam\Resources\Device\Warnings\WaterNotCirculating::from_json(
                    $json,
                ),
                \Seam\Resources\Device\Warnings\WarningCode::PROVIDER_ISSUE
                    => \Seam\Resources\Device\Warnings\ProviderIssue::from_json(
                    $json,
                ),
                \Seam\Resources\Device\Warnings\WarningCode::KEYNEST_UNSUPPORTED_LOCKER
                    => \Seam\Resources\Device\Warnings\KeynestUnsupportedLocker::from_json(
                    $json,
                ),
                \Seam\Resources\Device\Warnings\WarningCode::ACCESSORY_KEYPAD_SETUP_REQUIRED
                    => \Seam\Resources\Device\Warnings\AccessoryKeypadSetupRequired::from_json(
                    $json,
                ),
                \Seam\Resources\Device\Warnings\WarningCode::ACCESSORY_KEYPAD_LOW_BATTERY
                    => \Seam\Resources\Device\Warnings\AccessoryKeypadLowBattery::from_json(
                    $json,
                ),
                \Seam\Resources\Device\Warnings\WarningCode::BATTERY_REPLACEMENT_RECOMMENDED
                    => \Seam\Resources\Device\Warnings\BatteryReplacementRecommended::from_json(
                    $json,
                ),
                \Seam\Resources\Device\Warnings\WarningCode::UNRELIABLE_ONLINE_STATUS
                    => \Seam\Resources\Device\Warnings\UnreliableOnlineStatus::from_json(
                    $json,
                ),
                \Seam\Resources\Device\Warnings\WarningCode::MAX_ACCESS_CODES_REACHED
                    => \Seam\Resources\Device\Warnings\MaxAccessCodesReached::from_json(
                    $json,
                ),
                \Seam\Resources\Device\Warnings\WarningCode::SUBSCRIPTION_REQUIRED_FOR_ADDITIONAL_CAPABILITIES
                    => \Seam\Resources\Device\Warnings\SubscriptionRequiredForAdditionalCapabilities::from_json(
                    $json,
                ),
                \Seam\Resources\Device\Warnings\WarningCode::CLOUD_RECORDING_NOT_ENABLED
                    => \Seam\Resources\Device\Warnings\CloudRecordingNotEnabled::from_json(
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
             * Date and time at which Seam created the warning.
             */
            public string|null $created_at,
            /**
             * Detailed description of the warning. Provides insights into the issue and potentially how to rectify it.
             */
            public string|null $message,
            /**
             * Unique identifier of the type of warning. Enables quick recognition and categorization of the issue.
             *
             * @var value-of<\Seam\Resources\Device\Warnings\WarningCode>|string|null
             */
            public string|null $warning_code,
        ) {}
    }

    enum DeviceType: string
    {
        case AKUVOX_LOCK = "akuvox_lock";
        case AUGUST_LOCK = "august_lock";
        case BRIVO_ACCESS_POINT = "brivo_access_point";
        case BUTTERFLYMX_PANEL = "butterflymx_panel";
        case AVIGILON_ALTA_ENTRY = "avigilon_alta_entry";
        case DOORKING_LOCK = "doorking_lock";
        case GENIE_DOOR = "genie_door";
        case IGLOO_LOCK = "igloo_lock";
        case LINEAR_LOCK = "linear_lock";
        case LOCKLY_LOCK = "lockly_lock";
        case KWIKSET_LOCK = "kwikset_lock";
        case NUKI_LOCK = "nuki_lock";
        case SALTO_LOCK = "salto_lock";
        case SCHLAGE_LOCK = "schlage_lock";
        case SMARTTHINGS_LOCK = "smartthings_lock";
        case WYZE_LOCK = "wyze_lock";
        case YALE_LOCK = "yale_lock";
        case YALE_ACCESS_LOCK = "yale_access_lock";
        case YALE_HOME_LOCK = "yale_home_lock";
        case YALE_CONNECT_LOCK = "yale_connect_lock";
        case TWO_N_INTERCOM = "two_n_intercom";
        case CONTROLBYWEB_DEVICE = "controlbyweb_device";
        case TTLOCK_LOCK = "ttlock_lock";
        case IGLOOHOME_LOCK = "igloohome_lock";
        case FOUR_SUITES_DOOR = "four_suites_door";
        case DORMAKABA_ORACODE_DOOR = "dormakaba_oracode_door";
        case DORMAKABA_LYAZON_LOCK = "dormakaba_lyazon_lock";
        case TEDEE_LOCK = "tedee_lock";
        case AKILES_LOCK = "akiles_lock";
        case ULTRALOQ_LOCK = "ultraloq_lock";
        case YACAN_LOCK = "yacan_lock";
        case KEYINCODE_LOCK = "keyincode_lock";
        case OMNITEC_LOCK = "omnitec_lock";
        case KISI_LOCK = "kisi_lock";
        case AQARA_LOCK = "aqara_lock";
        case TUYA_LOCK = "tuya_lock";
        case EUFY_LOCK = "eufy_lock";
        case KEYNEST_KEY = "keynest_key";
        case NOISEAWARE_ACTIVITY_ZONE = "noiseaware_activity_zone";
        case MINUT_SENSOR = "minut_sensor";
        case ECOBEE_THERMOSTAT = "ecobee_thermostat";
        case NEST_THERMOSTAT = "nest_thermostat";
        case HONEYWELL_RESIDEO_THERMOSTAT = "honeywell_resideo_thermostat";
        case TADO_THERMOSTAT = "tado_thermostat";
        case SENSI_THERMOSTAT = "sensi_thermostat";
        case SENSIBO_THERMOSTAT = "sensibo_thermostat";
        case CIELO_THERMOSTAT = "cielo_thermostat";
        case HONEYWELL_TCC_THERMOSTAT = "honeywell_tcc_thermostat";
        case NEXIA_THERMOSTAT = "nexia_thermostat";
        case MYSA_THERMOSTAT = "mysa_thermostat";
        case SMARTTHINGS_THERMOSTAT = "smartthings_thermostat";
        case TUYA_THERMOSTAT = "tuya_thermostat";
        case IOS_PHONE = "ios_phone";
        case ANDROID_PHONE = "android_phone";
        case RING_CAMERA = "ring_camera";
        case TAPO_CAMERA = "tapo_camera";
        case ARLO_CAMERA = "arlo_camera";
        case REOLINK_CAMERA = "reolink_camera";
        case HIKVISION_CAMERA = "hikvision_camera";
        case HIKVISION_NVR_CAMERA = "hikvision_nvr_camera";
        case UNIFI_PROTECT_CAMERA = "unifi_protect_camera";
        case SONOS_SPEAKER = "sonos_speaker";
        case ALERTIFY_SENSOR = "alertify_sensor";
        case HAYWARD_POOL_CONTROLLER = "hayward_pool_controller";
        case JANDY_POOL_CONTROLLER = "jandy_pool_controller";
        case PENTAIR_POOL_CONTROLLER = "pentair_pool_controller";
        case HAYWARD_POOL = "hayward_pool";
        case JANDY_POOL = "jandy_pool";
        case PENTAIR_POOL = "pentair_pool";
    }
}

namespace Seam\Resources\Device\Errors {
    /**
     * Indicates that the account is disconnected.
     */
    final class AccountDisconnected extends \Seam\Resources\Device\Errors
    {
        public static function from_json(mixed $json): AccountDisconnected|null
        {
            if (!$json) {
                return null;
            }
            return new self(
                created_at: $json->created_at ?? null,
                error_code: $json->error_code ?? null,
                is_connected_account_error: $json->is_connected_account_error ??
                    null,
                is_device_error: $json->is_device_error ?? null,
                message: $json->message ?? null,
            );
        }

        public function __construct(
            /**
             * Date and time at which Seam created the error.
             */
            string|null $created_at,
            /**
             * Unique identifier of the type of error. Enables quick recognition and categorization of the issue.
             *
             * @var value-of<\Seam\Resources\Device\Errors\ErrorCode>|string|null
             */
            string|null $error_code,
            /**
             * Indicates that the error is a [connected account](https://www.seam.co/docs/api/connected_accounts/object) error.
             */
            public true|null $is_connected_account_error,
            /**
             * Indicates that the error is not a device error.
             */
            public false|null $is_device_error,
            /**
             * Detailed description of the error. Provides insights into the issue and potentially how to rectify it.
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

    /**
     * Indicates that the Salto site user limit has been reached.
     */
    final class SaltoKsSubscriptionLimitExceeded extends
        \Seam\Resources\Device\Errors
    {
        public static function from_json(
            mixed $json,
        ): SaltoKsSubscriptionLimitExceeded|null {
            if (!$json) {
                return null;
            }
            return new self(
                created_at: $json->created_at ?? null,
                error_code: $json->error_code ?? null,
                is_connected_account_error: $json->is_connected_account_error ??
                    null,
                is_device_error: $json->is_device_error ?? null,
                message: $json->message ?? null,
            );
        }

        public function __construct(
            /**
             * Date and time at which Seam created the error.
             */
            string|null $created_at,
            /**
             * Unique identifier of the type of error. Enables quick recognition and categorization of the issue.
             *
             * @var value-of<\Seam\Resources\Device\Errors\ErrorCode>|string|null
             */
            string|null $error_code,
            /**
             * Indicates that the error is a [connected account](https://www.seam.co/docs/api/connected_accounts/object) error.
             */
            public true|null $is_connected_account_error,
            /**
             * Indicates that the error is not a device error.
             */
            public false|null $is_device_error,
            /**
             * Detailed description of the error. Provides insights into the issue and potentially how to rectify it.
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

    /**
     * Indicates that the provider's system to which this device belongs is not letting Seam act on it, so Seam cannot manage access codes or unlock the device. The error message says which of three causes applies. Seam's integration user may not have sufficient permissions on the provider's system, or may have been suspended there: grant the integration user the required permissions in the provider's system, or reauthorize the connected account in Seam. The provider account or site may not have a valid subscription with the provider: set up or renew that subscription with the provider. Or the provider may have rejected the credential Seam uses to operate the device's hub: contact Seam support to re-activate it.
     */
    final class InsufficientPermissions extends \Seam\Resources\Device\Errors
    {
        public static function from_json(
            mixed $json,
        ): InsufficientPermissions|null {
            if (!$json) {
                return null;
            }
            return new self(
                created_at: $json->created_at ?? null,
                error_code: $json->error_code ?? null,
                is_connected_account_error: $json->is_connected_account_error ??
                    null,
                is_device_error: $json->is_device_error ?? null,
                message: $json->message ?? null,
            );
        }

        public function __construct(
            /**
             * Date and time at which Seam created the error.
             */
            string|null $created_at,
            /**
             * Unique identifier of the type of error. Enables quick recognition and categorization of the issue.
             *
             * @var value-of<\Seam\Resources\Device\Errors\ErrorCode>|string|null
             */
            string|null $error_code,
            /**
             * Indicates that the error is a [connected account](https://www.seam.co/docs/api/connected_accounts/object) error.
             */
            public true|null $is_connected_account_error,
            /**
             * Indicates that the error is not a device error.
             */
            public false|null $is_device_error,
            /**
             * Detailed description of the error. Provides insights into the issue and potentially how to rectify it.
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

    /**
     * Indicates that one or more dormakaba sites associated with the connected account could not be connected. Contact dormakaba support.
     */
    final class DormakabaSitesDisconnected extends \Seam\Resources\Device\Errors
    {
        public static function from_json(
            mixed $json,
        ): DormakabaSitesDisconnected|null {
            if (!$json) {
                return null;
            }
            return new self(
                created_at: $json->created_at ?? null,
                error_code: $json->error_code ?? null,
                is_connected_account_error: $json->is_connected_account_error ??
                    null,
                is_device_error: $json->is_device_error ?? null,
                message: $json->message ?? null,
            );
        }

        public function __construct(
            /**
             * Date and time at which Seam created the error.
             */
            string|null $created_at,
            /**
             * Unique identifier of the type of error. Enables quick recognition and categorization of the issue.
             *
             * @var value-of<\Seam\Resources\Device\Errors\ErrorCode>|string|null
             */
            string|null $error_code,
            /**
             * Indicates that the error is a [connected account](https://www.seam.co/docs/api/connected_accounts/object) error.
             */
            public true|null $is_connected_account_error,
            /**
             * Indicates that the error is not a device error.
             */
            public false|null $is_device_error,
            /**
             * Detailed description of the error. Provides insights into the issue and potentially how to rectify it.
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

    /**
     * Indicates that the device is offline.
     */
    final class DeviceOffline extends \Seam\Resources\Device\Errors
    {
        public static function from_json(mixed $json): DeviceOffline|null
        {
            if (!$json) {
                return null;
            }
            return new self(
                created_at: $json->created_at ?? null,
                error_code: $json->error_code ?? null,
                is_device_error: $json->is_device_error ?? null,
                message: $json->message ?? null,
            );
        }

        public function __construct(
            /**
             * Date and time at which Seam created the error.
             */
            string|null $created_at,
            /**
             * Unique identifier of the type of error. Enables quick recognition and categorization of the issue.
             *
             * @var value-of<\Seam\Resources\Device\Errors\ErrorCode>|string|null
             */
            string|null $error_code,
            /**
             * Indicates that the error is a device error.
             */
            public true|null $is_device_error,
            /**
             * Detailed description of the error. Provides insights into the issue and potentially how to rectify it.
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

    /**
     * Indicates that the device has been removed.
     */
    final class DeviceRemoved extends \Seam\Resources\Device\Errors
    {
        public static function from_json(mixed $json): DeviceRemoved|null
        {
            if (!$json) {
                return null;
            }
            return new self(
                created_at: $json->created_at ?? null,
                error_code: $json->error_code ?? null,
                is_device_error: $json->is_device_error ?? null,
                message: $json->message ?? null,
            );
        }

        public function __construct(
            /**
             * Date and time at which Seam created the error.
             */
            string|null $created_at,
            /**
             * Unique identifier of the type of error. Enables quick recognition and categorization of the issue.
             *
             * @var value-of<\Seam\Resources\Device\Errors\ErrorCode>|string|null
             */
            string|null $error_code,
            /**
             * Indicates that the error is a device error.
             */
            public true|null $is_device_error,
            /**
             * Detailed description of the error. Provides insights into the issue and potentially how to rectify it.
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

    /**
     * Indicates that the hub is disconnected.
     */
    final class HubDisconnected extends \Seam\Resources\Device\Errors
    {
        public static function from_json(mixed $json): HubDisconnected|null
        {
            if (!$json) {
                return null;
            }
            return new self(
                created_at: $json->created_at ?? null,
                error_code: $json->error_code ?? null,
                is_device_error: $json->is_device_error ?? null,
                message: $json->message ?? null,
            );
        }

        public function __construct(
            /**
             * Date and time at which Seam created the error.
             */
            string|null $created_at,
            /**
             * Unique identifier of the type of error. Enables quick recognition and categorization of the issue.
             *
             * @var value-of<\Seam\Resources\Device\Errors\ErrorCode>|string|null
             */
            string|null $error_code,
            /**
             * Indicates that the error is a device error.
             */
            public true|null $is_device_error,
            /**
             * Detailed description of the error. Provides insights into the issue and potentially how to rectify it.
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

    /**
     * Indicates that the device is disconnected.
     */
    final class DeviceDisconnected extends \Seam\Resources\Device\Errors
    {
        public static function from_json(mixed $json): DeviceDisconnected|null
        {
            if (!$json) {
                return null;
            }
            return new self(
                created_at: $json->created_at ?? null,
                error_code: $json->error_code ?? null,
                is_device_error: $json->is_device_error ?? null,
                message: $json->message ?? null,
            );
        }

        public function __construct(
            /**
             * Date and time at which Seam created the error.
             */
            string|null $created_at,
            /**
             * Unique identifier of the type of error. Enables quick recognition and categorization of the issue.
             *
             * @var value-of<\Seam\Resources\Device\Errors\ErrorCode>|string|null
             */
            string|null $error_code,
            /**
             * Indicates that the error is a device error.
             */
            public true|null $is_device_error,
            /**
             * Detailed description of the error. Provides insights into the issue and potentially how to rectify it.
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

    /**
     * Indicates that the [backup access code pool](https://www.seam.co/docs/low-level-apis/smart-locks/access-codes/backup-access-codes) is empty.
     */
    final class EmptyBackupAccessCodePool extends \Seam\Resources\Device\Errors
    {
        public static function from_json(
            mixed $json,
        ): EmptyBackupAccessCodePool|null {
            if (!$json) {
                return null;
            }
            return new self(
                created_at: $json->created_at ?? null,
                error_code: $json->error_code ?? null,
                is_device_error: $json->is_device_error ?? null,
                message: $json->message ?? null,
            );
        }

        public function __construct(
            /**
             * Date and time at which Seam created the error.
             */
            string|null $created_at,
            /**
             * Unique identifier of the type of error. Enables quick recognition and categorization of the issue.
             *
             * @var value-of<\Seam\Resources\Device\Errors\ErrorCode>|string|null
             */
            string|null $error_code,
            /**
             * Indicates that the error is a device error.
             */
            public true|null $is_device_error,
            /**
             * Detailed description of the error. Provides insights into the issue and potentially how to rectify it.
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

    /**
     * Indicates that the user is not authorized to use the August lock.
     */
    final class AugustLockNotAuthorized extends \Seam\Resources\Device\Errors
    {
        public static function from_json(
            mixed $json,
        ): AugustLockNotAuthorized|null {
            if (!$json) {
                return null;
            }
            return new self(
                created_at: $json->created_at ?? null,
                error_code: $json->error_code ?? null,
                is_device_error: $json->is_device_error ?? null,
                message: $json->message ?? null,
            );
        }

        public function __construct(
            /**
             * Date and time at which Seam created the error.
             */
            string|null $created_at,
            /**
             * Unique identifier of the type of error. Enables quick recognition and categorization of the issue.
             *
             * @var value-of<\Seam\Resources\Device\Errors\ErrorCode>|string|null
             */
            string|null $error_code,
            /**
             * Indicates that the error is a device error.
             */
            public true|null $is_device_error,
            /**
             * Detailed description of the error. Provides insights into the issue and potentially how to rectify it.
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

    /**
     * Indicates that the lock has about one week, two days, or a critically low amount of battery life remaining. Replace the lock's batteries promptly to avoid losing access.
     */
    final class LowBattery extends \Seam\Resources\Device\Errors
    {
        public static function from_json(mixed $json): LowBattery|null
        {
            if (!$json) {
                return null;
            }
            return new self(
                created_at: $json->created_at ?? null,
                error_code: $json->error_code ?? null,
                is_device_error: $json->is_device_error ?? null,
                message: $json->message ?? null,
            );
        }

        public function __construct(
            /**
             * Date and time at which Seam created the error.
             */
            string|null $created_at,
            /**
             * Unique identifier of the type of error. Enables quick recognition and categorization of the issue.
             *
             * @var value-of<\Seam\Resources\Device\Errors\ErrorCode>|string|null
             */
            string|null $error_code,
            /**
             * Indicates that the error is a device error.
             */
            public true|null $is_device_error,
            /**
             * Detailed description of the error. Provides insights into the issue and potentially how to rectify it.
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

    /**
     * Indicates that device credentials are missing.
     */
    final class MissingDeviceCredentials extends \Seam\Resources\Device\Errors
    {
        public static function from_json(
            mixed $json,
        ): MissingDeviceCredentials|null {
            if (!$json) {
                return null;
            }
            return new self(
                created_at: $json->created_at ?? null,
                error_code: $json->error_code ?? null,
                is_device_error: $json->is_device_error ?? null,
                message: $json->message ?? null,
            );
        }

        public function __construct(
            /**
             * Date and time at which Seam created the error.
             */
            string|null $created_at,
            /**
             * Unique identifier of the type of error. Enables quick recognition and categorization of the issue.
             *
             * @var value-of<\Seam\Resources\Device\Errors\ErrorCode>|string|null
             */
            string|null $error_code,
            /**
             * Indicates that the error is a device error.
             */
            public true|null $is_device_error,
            /**
             * Detailed description of the error. Provides insights into the issue and potentially how to rectify it.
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

    /**
     * Indicates that the auxiliary heat is running.
     */
    final class AuxiliaryHeatRunning extends \Seam\Resources\Device\Errors
    {
        public static function from_json(mixed $json): AuxiliaryHeatRunning|null
        {
            if (!$json) {
                return null;
            }
            return new self(
                created_at: $json->created_at ?? null,
                error_code: $json->error_code ?? null,
                is_device_error: $json->is_device_error ?? null,
                message: $json->message ?? null,
            );
        }

        public function __construct(
            /**
             * Date and time at which Seam created the error.
             */
            string|null $created_at,
            /**
             * Unique identifier of the type of error. Enables quick recognition and categorization of the issue.
             *
             * @var value-of<\Seam\Resources\Device\Errors\ErrorCode>|string|null
             */
            string|null $error_code,
            /**
             * Indicates that the error is a device error.
             */
            public true|null $is_device_error,
            /**
             * Detailed description of the error. Provides insights into the issue and potentially how to rectify it.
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

    /**
     * Indicates that a subscription is required to connect.
     */
    final class SubscriptionRequired extends \Seam\Resources\Device\Errors
    {
        public static function from_json(mixed $json): SubscriptionRequired|null
        {
            if (!$json) {
                return null;
            }
            return new self(
                created_at: $json->created_at ?? null,
                error_code: $json->error_code ?? null,
                is_device_error: $json->is_device_error ?? null,
                message: $json->message ?? null,
            );
        }

        public function __construct(
            /**
             * Date and time at which Seam created the error.
             */
            string|null $created_at,
            /**
             * Unique identifier of the type of error. Enables quick recognition and categorization of the issue.
             *
             * @var value-of<\Seam\Resources\Device\Errors\ErrorCode>|string|null
             */
            string|null $error_code,
            /**
             * Indicates that the error is a device error.
             */
            public true|null $is_device_error,
            /**
             * Detailed description of the error. Provides insights into the issue and potentially how to rectify it.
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

    /**
     * Indicates that the Seam API cannot communicate with [Seam Bridge](https://www.seam.co/docs/capability-guides/seam-bridge), for example, if the Seam Bridge executable has stopped or if the computer running the Seam Bridge executable is offline. See also [Troubleshooting Your Access Control System](https://www.seam.co/docs/low-level-apis/access-systems/troubleshooting-your-access-control-system#acs_system-errors-seam_bridge_disconnected).
     */
    final class BridgeDisconnected extends \Seam\Resources\Device\Errors
    {
        public static function from_json(mixed $json): BridgeDisconnected|null
        {
            if (!$json) {
                return null;
            }
            return new self(
                created_at: $json->created_at ?? null,
                error_code: $json->error_code ?? null,
                message: $json->message ?? null,
                is_bridge_error: $json->is_bridge_error ?? null,
                is_connected_account_error: $json->is_connected_account_error ??
                    null,
            );
        }

        public function __construct(
            /**
             * Date and time at which Seam created the error.
             */
            string|null $created_at,
            /**
             * Unique identifier of the type of error. Enables quick recognition and categorization of the issue.
             *
             * @var value-of<\Seam\Resources\Device\Errors\ErrorCode>|string|null
             */
            string|null $error_code,
            /**
             * Detailed description of the error. Provides insights into the issue and potentially how to rectify it.
             */
            string|null $message,
            /**
             * Indicates whether the error is related to [Seam Bridge](https://www.seam.co/docs/capability-guides/seam-bridge).
             */
            public bool|null $is_bridge_error = null,
            /**
             * Indicates whether the error is related specifically to the connected account.
             */
            public bool|null $is_connected_account_error = null,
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
        case ACCOUNT_DISCONNECTED = "account_disconnected";
        case SALTO_KS_SUBSCRIPTION_LIMIT_EXCEEDED = "salto_ks_subscription_limit_exceeded";
        case INSUFFICIENT_PERMISSIONS = "insufficient_permissions";
        case DORMAKABA_SITES_DISCONNECTED = "dormakaba_sites_disconnected";
        case DEVICE_OFFLINE = "device_offline";
        case DEVICE_REMOVED = "device_removed";
        case HUB_DISCONNECTED = "hub_disconnected";
        case DEVICE_DISCONNECTED = "device_disconnected";
        case EMPTY_BACKUP_ACCESS_CODE_POOL = "empty_backup_access_code_pool";
        case AUGUST_LOCK_NOT_AUTHORIZED = "august_lock_not_authorized";
        case LOW_BATTERY = "low_battery";
        case MISSING_DEVICE_CREDENTIALS = "missing_device_credentials";
        case AUXILIARY_HEAT_RUNNING = "auxiliary_heat_running";
        case SUBSCRIPTION_REQUIRED = "subscription_required";
        case BRIDGE_DISCONNECTED = "bridge_disconnected";
    }
}

namespace Seam\Resources\Device\Properties {
    /**
     * Accessory keypad properties and state.
     */
    class AccessoryKeypad
    {
        public static function from_json(mixed $json): AccessoryKeypad|null
        {
            if (!$json) {
                return null;
            }
            return new self(
                is_connected: $json->is_connected ?? null,
                battery: isset($json->battery)
                    ? \Seam\Resources\Device\Properties\AccessoryKeypad\Battery::from_json(
                        $json->battery,
                    )
                    : null,
            );
        }

        public function __construct(
            /**
             * Indicates if an accessory keypad is connected to the device.
             */
            public bool|null $is_connected,
            /**
             * Keypad battery properties.
             */
            public \Seam\Resources\Device\Properties\AccessoryKeypad\Battery|null $battery = null,
        ) {}
    }

    /**
     * Appearance-related properties, as reported by the device.
     */
    class Appearance
    {
        public static function from_json(mixed $json): Appearance|null
        {
            if (!$json) {
                return null;
            }
            return new self(name: $json->name ?? null);
        }

        public function __construct(
            /**
             * Name of the device as seen from the provider API and application, not settable through Seam.
             */
            public string|null $name,
        ) {}
    }

    /**
     * Represents the current status of the battery charge level.
     */
    class Battery
    {
        public static function from_json(mixed $json): Battery|null
        {
            if (!$json) {
                return null;
            }
            return new self(
                level: $json->level ?? null,
                status: $json->status ?? null,
            );
        }

        public function __construct(
            /**
             * Battery charge level as a value between 0 and 1, inclusive.
             */
            public float|null $level,
            /**
             * Represents the current status of the battery charge level. Values are `critical`, which indicates an extremely low level, suggesting imminent shutdown or an urgent need for charging; `low`, which signifies that the battery is under the preferred threshold and should be charged soon; `good`, which denotes a satisfactory charge level, adequate for normal use without the immediate need for recharging; and `full`, which represents a battery that is fully charged, providing the maximum duration of usage.
             *
             * @var value-of<\Seam\Resources\Device\Properties\Battery\Status>|string|null
             */
            public string|null $status,
        ) {}
    }

    /**
     * Device model-related properties.
     */
    class Model
    {
        public static function from_json(mixed $json): Model|null
        {
            if (!$json) {
                return null;
            }
            return new self(
                display_name: $json->display_name ?? null,
                manufacturer_display_name: $json->manufacturer_display_name ??
                    null,
                can_connect_accessory_keypad: $json->can_connect_accessory_keypad ??
                    null,
                has_built_in_keypad: $json->has_built_in_keypad ?? null,
            );
        }

        public function __construct(
            /**
             * Display name of the device model.
             */
            public string|null $display_name,
            /**
             * Display name that corresponds to the manufacturer-specific terminology for the device.
             */
            public string|null $manufacturer_display_name,
            /**
             * Indicates whether the device can connect a accessory keypad.
             */
            public bool|null $can_connect_accessory_keypad = null,
            /**
             * Indicates whether the device has a built in accessory keypad.
             */
            public bool|null $has_built_in_keypad = null,
        ) {}
    }

    /**
     * ASSA ABLOY Credential Service metadata for the phone.
     */
    class AssaAbloyCredentialServiceMetadata
    {
        public static function from_json(
            mixed $json,
        ): AssaAbloyCredentialServiceMetadata|null {
            if (!$json) {
                return null;
            }
            return new self(
                endpoints: array_map(
                    fn(
                        $e,
                    ) => \Seam\Resources\Device\Properties\AssaAbloyCredentialServiceMetadata\Endpoints::from_json(
                        $e,
                    ),
                    $json->endpoints ?? [],
                ),
                has_active_endpoint: $json->has_active_endpoint ?? null,
            );
        }

        public function __construct(
            /**
             * Endpoints associated with the phone.
             *
             * @var list<\Seam\Resources\Device\Properties\AssaAbloyCredentialServiceMetadata\Endpoints>|null
             */
            public array|null $endpoints = null,
            /**
             * Indicates whether the credential service has active endpoints associated with the phone.
             */
            public bool|null $has_active_endpoint = null,
        ) {}
    }

    /**
     * Salto Space credential service metadata for the phone.
     */
    class SaltoSpaceCredentialServiceMetadata
    {
        public static function from_json(
            mixed $json,
        ): SaltoSpaceCredentialServiceMetadata|null {
            if (!$json) {
                return null;
            }
            return new self(has_active_phone: $json->has_active_phone ?? null);
        }

        public function __construct(
            /**
             * Indicates whether the credential service has an active associated phone.
             */
            public bool|null $has_active_phone = null,
        ) {}
    }

    /**
     * Metadata for an Akiles device.
     */
    class AkilesMetadata
    {
        public static function from_json(mixed $json): AkilesMetadata|null
        {
            if (!$json) {
                return null;
            }
            return new self(
                gadget_id: $json->gadget_id ?? null,
                gadget_name: $json->gadget_name ?? null,
                product_name: $json->product_name ?? null,
            );
        }

        public function __construct(
            /**
             * Gadget ID for an Akiles device.
             */
            public string|null $gadget_id = null,
            /**
             * Gadget name for an Akiles device.
             */
            public string|null $gadget_name = null,
            /**
             * Product name for an Akiles device.
             */
            public string|null $product_name = null,
        ) {}
    }

    /**
     * Metadata for an Aqara device.
     */
    class AqaraMetadata
    {
        public static function from_json(mixed $json): AqaraMetadata|null
        {
            if (!$json) {
                return null;
            }
            return new self(
                device_name: $json->device_name ?? null,
                did: $json->did ?? null,
                firmware_version: $json->firmware_version ?? null,
                model: $json->model ?? null,
                model_type: $json->model_type ?? null,
                parent_did: $json->parent_did ?? null,
                position_id: $json->position_id ?? null,
                time_zone: $json->time_zone ?? null,
            );
        }

        public function __construct(
            /**
             * Device name for an Aqara device.
             */
            public string|null $device_name = null,
            /**
             * Device ID (did) for an Aqara device.
             */
            public string|null $did = null,
            /**
             * Firmware version for an Aqara device.
             */
            public string|null $firmware_version = null,
            /**
             * Model identifier for an Aqara device.
             */
            public string|null $model = null,
            /**
             * Model type for an Aqara device.
             */
            public float|null $model_type = null,
            /**
             * Parent gateway device ID for an Aqara device.
             */
            public string|null $parent_did = null,
            /**
             * Position (room) ID for an Aqara device.
             */
            public string|null $position_id = null,
            /**
             * Time zone reported for an Aqara device (e.g. GMT-07:00).
             */
            public string|null $time_zone = null,
        ) {}
    }

    /**
     * Metadata for an Arlo camera.
     */
    class ArloMetadata
    {
        public static function from_json(mixed $json): ArloMetadata|null
        {
            if (!$json) {
                return null;
            }
            return new self(
                device_id: $json->device_id ?? null,
                device_name: $json->device_name ?? null,
                firmware_version: $json->firmware_version ?? null,
                hardware_version: $json->hardware_version ?? null,
                model_id: $json->model_id ?? null,
            );
        }

        public function __construct(
            /**
             * Device ID reported by Arlo.
             */
            public string|null $device_id = null,
            /**
             * Device name reported by Arlo.
             */
            public string|null $device_name = null,
            /**
             * Firmware version reported by Arlo.
             */
            public string|null $firmware_version = null,
            /**
             * Hardware version reported by Arlo.
             */
            public string|null $hardware_version = null,
            /**
             * Model ID reported by Arlo.
             */
            public string|null $model_id = null,
        ) {}
    }

    /**
     * Metadata for an ASSA ABLOY Vostio system.
     */
    class AssaAbloyVostioMetadata
    {
        public static function from_json(
            mixed $json,
        ): AssaAbloyVostioMetadata|null {
            if (!$json) {
                return null;
            }
            return new self(encoder_name: $json->encoder_name ?? null);
        }

        public function __construct(
            /**
             * Encoder name for an ASSA ABLOY Vostio system.
             */
            public string|null $encoder_name = null,
        ) {}
    }

    /**
     * Metadata for an August device.
     */
    class AugustMetadata
    {
        public static function from_json(mixed $json): AugustMetadata|null
        {
            if (!$json) {
                return null;
            }
            return new self(
                has_keypad: $json->has_keypad ?? null,
                house_id: $json->house_id ?? null,
                house_name: $json->house_name ?? null,
                keypad_battery_level: $json->keypad_battery_level ?? null,
                lock_id: $json->lock_id ?? null,
                lock_name: $json->lock_name ?? null,
                model: $json->model ?? null,
            );
        }

        public function __construct(
            /**
             * Indicates whether an August device has a keypad.
             */
            public bool|null $has_keypad = null,
            /**
             * House ID for an August device.
             */
            public string|null $house_id = null,
            /**
             * House name for an August device.
             */
            public string|null $house_name = null,
            /**
             * Keypad battery level for an August device.
             */
            public string|null $keypad_battery_level = null,
            /**
             * Lock ID for an August device.
             */
            public string|null $lock_id = null,
            /**
             * Lock name for an August device.
             */
            public string|null $lock_name = null,
            /**
             * Model for an August device.
             */
            public string|null $model = null,
        ) {}
    }

    /**
     * Metadata for an Avigilon Alta system.
     */
    class AvigilonAltaMetadata
    {
        public static function from_json(mixed $json): AvigilonAltaMetadata|null
        {
            if (!$json) {
                return null;
            }
            return new self(
                entry_name: $json->entry_name ?? null,
                entry_relays_total_count: $json->entry_relays_total_count ??
                    null,
                org_name: $json->org_name ?? null,
                site_id: $json->site_id ?? null,
                site_name: $json->site_name ?? null,
                zone_id: $json->zone_id ?? null,
                zone_name: $json->zone_name ?? null,
            );
        }

        public function __construct(
            /**
             * Entry name for an Avigilon Alta system.
             */
            public string|null $entry_name = null,
            /**
             * Total count of entry relays for an Avigilon Alta system.
             */
            public float|null $entry_relays_total_count = null,
            /**
             * Organization name for an Avigilon Alta system.
             */
            public string|null $org_name = null,
            /**
             * Site ID for an Avigilon Alta system.
             */
            public float|null $site_id = null,
            /**
             * Site name for an Avigilon Alta system.
             */
            public string|null $site_name = null,
            /**
             * Zone ID for an Avigilon Alta system.
             */
            public float|null $zone_id = null,
            /**
             * Zone name for an Avigilon Alta system.
             */
            public string|null $zone_name = null,
        ) {}
    }

    /**
     * Metadata for a Brivo device.
     */
    class BrivoMetadata
    {
        public static function from_json(mixed $json): BrivoMetadata|null
        {
            if (!$json) {
                return null;
            }
            return new self(
                activation_enabled: $json->activation_enabled ?? null,
                device_name: $json->device_name ?? null,
            );
        }

        public function __construct(
            /**
             * Indicates whether the Brivo access point has activation (remote unlock) enabled.
             */
            public bool|null $activation_enabled = null,
            /**
             * Device name for a Brivo device.
             */
            public string|null $device_name = null,
        ) {}
    }

    /**
     * Metadata for a Cielo device.
     */
    class CieloMetadata
    {
        public static function from_json(mixed $json): CieloMetadata|null
        {
            if (!$json) {
                return null;
            }
            return new self(
                appliance_id: $json->appliance_id ?? null,
                cielo_device_type: $json->cielo_device_type ?? null,
                device_name: $json->device_name ?? null,
                mac_address: $json->mac_address ?? null,
                temperature_unit: $json->temperature_unit ?? null,
            );
        }

        public function __construct(
            /**
             * ID of the air conditioner or heat pump model that the Cielo device is set up to control.
             */
            public string|null $appliance_id = null,
            /**
             * Device type that Cielo reports, such as `Thermostat` for a Cielo thermostat.
             */
            public string|null $cielo_device_type = null,
            /**
             * Name of the device in the Cielo Home app.
             */
            public string|null $device_name = null,
            /**
             * MAC address of the Cielo device.
             */
            public string|null $mac_address = null,
            /**
             * Temperature unit that the Cielo device displays: `C` or `F`.
             */
            public string|null $temperature_unit = null,
        ) {}
    }

    /**
     * Metadata for a ControlByWeb device.
     */
    class ControlbywebMetadata
    {
        public static function from_json(mixed $json): ControlbywebMetadata|null
        {
            if (!$json) {
                return null;
            }
            return new self(
                device_id: $json->device_id ?? null,
                device_name: $json->device_name ?? null,
                relay_name: $json->relay_name ?? null,
            );
        }

        public function __construct(
            /**
             * Device ID for a ControlByWeb device.
             */
            public string|null $device_id = null,
            /**
             * Device name for a ControlByWeb device.
             */
            public string|null $device_name = null,
            /**
             * Relay name for a ControlByWeb device.
             */
            public string|null $relay_name = null,
        ) {}
    }

    /**
     * Metadata for a dormakaba Lyazon device.
     */
    class DormakabaLyazonMetadata
    {
        public static function from_json(
            mixed $json,
        ): DormakabaLyazonMetadata|null {
            if (!$json) {
                return null;
            }
            return new self(
                commissioned: $json->commissioned ?? null,
                credential_operation_mode: $json->credential_operation_mode ??
                    null,
                device_id: $json->device_id ?? null,
                firmware_version: $json->firmware_version ?? null,
                model: $json->model ?? null,
                name: $json->name ?? null,
                operation_mode: $json->operation_mode ?? null,
                site_id: $json->site_id ?? null,
                site_name: $json->site_name ?? null,
                wifi_rssi_state: $json->wifi_rssi_state ?? null,
            );
        }

        public function __construct(
            /**
             * Whether the dormakaba Lyazon device has been commissioned.
             */
            public bool|null $commissioned = null,
            /**
             * Credential operation mode of the dormakaba Lyazon device, either `online` or `offline`.
             */
            public string|null $credential_operation_mode = null,
            /**
             * Device ID for a dormakaba Lyazon access device.
             */
            public string|null $device_id = null,
            /**
             * Firmware version of the dormakaba Lyazon device.
             */
            public string|null $firmware_version = null,
            /**
             * Model of the dormakaba Lyazon device, for example `EVO-LZ-D` or `EVO-LZ-M`.
             */
            public string|null $model = null,
            /**
             * Name of the dormakaba Lyazon access device.
             */
            public string|null $name = null,
            /**
             * Operation mode of the dormakaba Lyazon device, either `online` or `offline`.
             */
            public string|null $operation_mode = null,
            /**
             * ID of the site that contains the dormakaba Lyazon device.
             */
            public string|null $site_id = null,
            /**
             * Name of the site that contains the dormakaba Lyazon device.
             */
            public string|null $site_name = null,
            /**
             * Wi-Fi signal strength state reported by the dormakaba Lyazon device.
             */
            public string|null $wifi_rssi_state = null,
        ) {}
    }

    /**
     * Metadata for a dormakaba Oracode Homeowner's Portal device.
     */
    class DormakabaOracodeIhoMetadata
    {
        public static function from_json(
            mixed $json,
        ): DormakabaOracodeIhoMetadata|null {
            if (!$json) {
                return null;
            }
            return new self(
                door_id: $json->door_id ?? null,
                door_name: $json->door_name ?? null,
                iana_timezone: $json->iana_timezone ?? null,
                user_levels: array_map(
                    fn(
                        $u,
                    ) => \Seam\Resources\Device\Properties\DormakabaOracodeIhoMetadata\UserLevels::from_json(
                        $u,
                    ),
                    $json->user_levels ?? [],
                ),
            );
        }

        public function __construct(
            /**
             * Door ID for a dormakaba Oracode Homeowner's Portal device.
             */
            public float|null $door_id = null,
            /**
             * Name of the door for a dormakaba Oracode Homeowner's Portal device.
             */
            public string|null $door_name = null,
            /**
             * IANA time zone for a dormakaba Oracode Homeowner's Portal device.
             */
            public string|null $iana_timezone = null,
            /**
             * User levels for a dormakaba Oracode Homeowner's Portal device.
             *
             * @var list<\Seam\Resources\Device\Properties\DormakabaOracodeIhoMetadata\UserLevels>|null
             */
            public array|null $user_levels = null,
        ) {}
    }

    /**
     * Metadata for a dormakaba Oracode device.
     */
    class DormakabaOracodeMetadata
    {
        public static function from_json(
            mixed $json,
        ): DormakabaOracodeMetadata|null {
            if (!$json) {
                return null;
            }
            return new self(
                device_id: $json->device_id ?? null,
                door_id: $json->door_id ?? null,
                door_is_wireless: $json->door_is_wireless ?? null,
                door_name: $json->door_name ?? null,
                iana_timezone: $json->iana_timezone ?? null,
                predefined_time_slots: array_map(
                    fn(
                        $p,
                    ) => \Seam\Resources\Device\Properties\DormakabaOracodeMetadata\PredefinedTimeSlots::from_json(
                        $p,
                    ),
                    $json->predefined_time_slots ?? [],
                ),
                site_name: $json->site_name ?? null,
            );
        }

        public function __construct(
            /**
             * Device ID for a dormakaba Oracode device.
             */
            public string|null $device_id = null,
            /**
             * Door ID for a dormakaba Oracode device.
             */
            public float|null $door_id = null,
            /**
             * Indicates whether a door is wireless for a dormakaba Oracode device.
             */
            public bool|null $door_is_wireless = null,
            /**
             * Door name for a dormakaba Oracode device.
             */
            public string|null $door_name = null,
            /**
             * IANA time zone for a dormakaba Oracode device.
             */
            public string|null $iana_timezone = null,
            /**
             * Predefined time slots for a dormakaba Oracode device.
             *
             * @var list<\Seam\Resources\Device\Properties\DormakabaOracodeMetadata\PredefinedTimeSlots>|null
             */
            public array|null $predefined_time_slots = null,
            /**
             * Site name for a dormakaba Oracode device.
             */
            public string|null $site_name = null,
        ) {}
    }

    /**
     * Metadata for an ecobee device.
     */
    class EcobeeMetadata
    {
        public static function from_json(mixed $json): EcobeeMetadata|null
        {
            if (!$json) {
                return null;
            }
            return new self(
                device_name: $json->device_name ?? null,
                ecobee_device_id: $json->ecobee_device_id ?? null,
            );
        }

        public function __construct(
            /**
             * Device name for an ecobee device.
             */
            public string|null $device_name = null,
            /**
             * Device ID for an ecobee device.
             */
            public string|null $ecobee_device_id = null,
        ) {}
    }

    /**
     * Metadata for a Eufy device.
     */
    class EufyMetadata
    {
        public static function from_json(mixed $json): EufyMetadata|null
        {
            if (!$json) {
                return null;
            }
            return new self(
                device_id: $json->device_id ?? null,
                device_name: $json->device_name ?? null,
                model: $json->model ?? null,
            );
        }

        public function __construct(
            public string|null $device_id = null,
            public string|null $device_name = null,
            public string|null $model = null,
        ) {}
    }

    /**
     * Metadata for a 4SUITES device.
     */
    class FourSuitesMetadata
    {
        public static function from_json(mixed $json): FourSuitesMetadata|null
        {
            if (!$json) {
                return null;
            }
            return new self(
                device_id: $json->device_id ?? null,
                device_name: $json->device_name ?? null,
                reclose_delay_in_seconds: $json->reclose_delay_in_seconds ??
                    null,
            );
        }

        public function __construct(
            /**
             * Device ID for a 4SUITES device.
             */
            public float|null $device_id = null,
            /**
             * Device name for a 4SUITES device.
             */
            public string|null $device_name = null,
            /**
             * Reclose delay, in seconds, for a 4SUITES device.
             */
            public float|null $reclose_delay_in_seconds = null,
        ) {}
    }

    /**
     * Metadata for a Genie device.
     */
    class GenieMetadata
    {
        public static function from_json(mixed $json): GenieMetadata|null
        {
            if (!$json) {
                return null;
            }
            return new self(
                device_name: $json->device_name ?? null,
                door_name: $json->door_name ?? null,
            );
        }

        public function __construct(
            /**
             * Lock name for a Genie device.
             */
            public string|null $device_name = null,
            /**
             * Door name for a Genie device.
             */
            public string|null $door_name = null,
        ) {}
    }

    /**
     * Metadata for a Hayward OmniLogic pool controller, pool, or spa.
     */
    class HaywardOmnilogicMetadata
    {
        public static function from_json(
            mixed $json,
        ): HaywardOmnilogicMetadata|null {
            if (!$json) {
                return null;
            }
            return new self(
                backyard_name: $json->backyard_name ?? null,
                msp_system_id: $json->msp_system_id ?? null,
                system_id: $json->system_id ?? null,
                system_name: $json->system_name ?? null,
            );
        }

        public function __construct(
            /**
             * Name of the controller, as set in the Hayward OmniLogic app.
             */
            public string|null $backyard_name = null,
            /**
             * ID of the Hayward OmniLogic controller that the device belongs to.
             */
            public string|null $msp_system_id = null,
            /**
             * ID of the pool or spa within its controller. Only present on a pool or spa.
             */
            public string|null $system_id = null,
            /**
             * Name of the pool or spa, as set in the Hayward OmniLogic app. Only present on a pool or spa.
             */
            public string|null $system_name = null,
        ) {}
    }

    /**
     * Metadata for a Hikvision camera.
     */
    class HikvisionCameraMetadata
    {
        public static function from_json(
            mixed $json,
        ): HikvisionCameraMetadata|null {
            if (!$json) {
                return null;
            }
            return new self(
                camera_name: $json->camera_name ?? null,
                device_name: $json->device_name ?? null,
                firmware_version: $json->firmware_version ?? null,
                model: $json->model ?? null,
            );
        }

        public function __construct(
            /**
             * Name given to the camera when it was connected to Seam.
             */
            public string|null $camera_name = null,
            /**
             * Device name configured on the camera.
             */
            public string|null $device_name = null,
            /**
             * Firmware version reported by the camera.
             */
            public string|null $firmware_version = null,
            /**
             * Model reported by the Hikvision camera.
             */
            public string|null $model = null,
        ) {}
    }

    /**
     * Metadata for a camera recorded by a Hikvision NVR.
     */
    class HikvisionNvrMetadata
    {
        public static function from_json(mixed $json): HikvisionNvrMetadata|null
        {
            if (!$json) {
                return null;
            }
            return new self(
                camera_ip_address: $json->camera_ip_address ?? null,
                camera_model: $json->camera_model ?? null,
                camera_serial_number: $json->camera_serial_number ?? null,
                channel_id: $json->channel_id ?? null,
                channel_name: $json->channel_name ?? null,
                nvr_model: $json->nvr_model ?? null,
                nvr_name: $json->nvr_name ?? null,
                nvr_serial_number: $json->nvr_serial_number ?? null,
            );
        }

        public function __construct(
            /**
             * IP address of the camera on this channel, as reported by the NVR.
             */
            public string|null $camera_ip_address = null,
            /**
             * Model of the camera on this channel, as reported by the NVR.
             */
            public string|null $camera_model = null,
            /**
             * Serial number of the camera on this channel, as reported by the NVR.
             */
            public string|null $camera_serial_number = null,
            /**
             * ID of the NVR video channel this camera is on.
             */
            public string|null $channel_id = null,
            /**
             * Name of the video channel configured on the NVR.
             */
            public string|null $channel_name = null,
            /**
             * Model of the Hikvision NVR.
             */
            public string|null $nvr_model = null,
            /**
             * Name given to the NVR when it was connected to Seam.
             */
            public string|null $nvr_name = null,
            /**
             * Serial number of the Hikvision NVR that records this camera.
             */
            public string|null $nvr_serial_number = null,
        ) {}
    }

    /**
     * Metadata for a Honeywell Resideo device.
     */
    class HoneywellResideoMetadata
    {
        public static function from_json(
            mixed $json,
        ): HoneywellResideoMetadata|null {
            if (!$json) {
                return null;
            }
            return new self(
                device_name: $json->device_name ?? null,
                honeywell_resideo_device_id: $json->honeywell_resideo_device_id ??
                    null,
            );
        }

        public function __construct(
            /**
             * Device name for a Honeywell Resideo device.
             */
            public string|null $device_name = null,
            /**
             * Device ID for a Honeywell Resideo device.
             */
            public string|null $honeywell_resideo_device_id = null,
        ) {}
    }

    /**
     * Metadata for a Honeywell Total Connect Comfort thermostat.
     */
    class HoneywellTccMetadata
    {
        public static function from_json(mixed $json): HoneywellTccMetadata|null
        {
            if (!$json) {
                return null;
            }
            return new self(
                device_id: $json->device_id ?? null,
                device_name: $json->device_name ?? null,
                location_id: $json->location_id ?? null,
                mac_address: $json->mac_address ?? null,
            );
        }

        public function __construct(
            /**
             * Device ID of the thermostat in Honeywell Total Connect Comfort.
             */
            public string|null $device_id = null,
            /**
             * Name of the thermostat in Honeywell Total Connect Comfort.
             */
            public string|null $device_name = null,
            /**
             * ID of the Honeywell Total Connect Comfort location that the thermostat belongs to.
             */
            public string|null $location_id = null,
            /**
             * MAC address of the thermostat, as Honeywell Total Connect Comfort reports it.
             */
            public string|null $mac_address = null,
        ) {}
    }

    /**
     * Metadata for an igloo device.
     */
    class IglooMetadata
    {
        public static function from_json(mixed $json): IglooMetadata|null
        {
            if (!$json) {
                return null;
            }
            return new self(
                bridge_id: $json->bridge_id ?? null,
                device_id: $json->device_id ?? null,
                model: $json->model ?? null,
            );
        }

        public function __construct(
            /**
             * Bridge ID for an igloo device.
             */
            public string|null $bridge_id = null,
            /**
             * Device ID for an igloo device.
             */
            public string|null $device_id = null,
            /**
             * Model for an igloo device.
             */
            public string|null $model = null,
        ) {}
    }

    /**
     * Metadata for an igloohome device.
     */
    class IgloohomeMetadata
    {
        public static function from_json(mixed $json): IgloohomeMetadata|null
        {
            if (!$json) {
                return null;
            }
            return new self(
                bridge_id: $json->bridge_id ?? null,
                bridge_name: $json->bridge_name ?? null,
                device_id: $json->device_id ?? null,
                device_name: $json->device_name ?? null,
                is_accessory_keypad_linked_to_bridge: $json->is_accessory_keypad_linked_to_bridge ??
                    null,
                keypad_id: $json->keypad_id ?? null,
            );
        }

        public function __construct(
            /**
             * Bridge ID for an igloohome device.
             */
            public string|null $bridge_id = null,
            /**
             * Bridge name for an igloohome device.
             */
            public string|null $bridge_name = null,
            /**
             * Device ID for an igloohome device.
             */
            public string|null $device_id = null,
            /**
             * Device name for an igloohome device.
             */
            public string|null $device_name = null,
            /**
             * Indicates whether a keypad is linked to a bridge for an igloohome device.
             */
            public bool|null $is_accessory_keypad_linked_to_bridge = null,
            /**
             * Keypad ID for an igloohome device.
             */
            public string|null $keypad_id = null,
        ) {}
    }

    /**
     * Metadata for a Jandy iAquaLink pool controller, pool, or spa.
     */
    class JandyIaqualinkMetadata
    {
        public static function from_json(
            mixed $json,
        ): JandyIaqualinkMetadata|null {
            if (!$json) {
                return null;
            }
            return new self(
                serial_number: $json->serial_number ?? null,
                system_name: $json->system_name ?? null,
            );
        }

        public function __construct(
            /**
             * Serial number of the Jandy iAquaLink controller that the device belongs to.
             */
            public string|null $serial_number = null,
            /**
             * Name of the device: the controller's name as set in the Jandy iAquaLink app (or its serial number if none is set), followed by Pool or Spa on a pool or spa.
             */
            public string|null $system_name = null,
        ) {}
    }

    /**
     * Metadata for a KeyNest device.
     */
    class KeynestMetadata
    {
        public static function from_json(mixed $json): KeynestMetadata|null
        {
            if (!$json) {
                return null;
            }
            return new self(
                address: $json->address ?? null,
                current_or_last_store_id: $json->current_or_last_store_id ??
                    null,
                current_status: $json->current_status ?? null,
                current_user_company: $json->current_user_company ?? null,
                current_user_email: $json->current_user_email ?? null,
                current_user_name: $json->current_user_name ?? null,
                current_user_phone_number: $json->current_user_phone_number ??
                    null,
                default_office_id: $json->default_office_id ?? null,
                device_name: $json->device_name ?? null,
                fob_id: $json->fob_id ?? null,
                handover_method: $json->handover_method ?? null,
                has_photo: $json->has_photo ?? null,
                is_quadient_locker: $json->is_quadient_locker ?? null,
                key_id: $json->key_id ?? null,
                key_notes: $json->key_notes ?? null,
                keynest_app_user: $json->keynest_app_user ?? null,
                last_movement: $json->last_movement ?? null,
                property_id: $json->property_id ?? null,
                property_postcode: $json->property_postcode ?? null,
                status_type: $json->status_type ?? null,
                subscription_plan: $json->subscription_plan ?? null,
            );
        }

        public function __construct(
            /**
             * Address for a KeyNest device.
             */
            public string|null $address = null,
            /**
             * Current or last store ID for a KeyNest device.
             */
            public float|null $current_or_last_store_id = null,
            /**
             * Current status for a KeyNest device.
             */
            public string|null $current_status = null,
            /**
             * Current user company for a KeyNest device.
             */
            public string|null $current_user_company = null,
            /**
             * Current user email for a KeyNest device.
             */
            public string|null $current_user_email = null,
            /**
             * Current user name for a KeyNest device.
             */
            public string|null $current_user_name = null,
            /**
             * Current user phone number for a KeyNest device.
             */
            public string|null $current_user_phone_number = null,
            /**
             * Default office ID for a KeyNest device.
             */
            public float|null $default_office_id = null,
            /**
             * Device name for a KeyNest device.
             */
            public string|null $device_name = null,
            /**
             * Fob ID for a KeyNest device.
             */
            public float|null $fob_id = null,
            /**
             * Handover method for a KeyNest device.
             */
            public string|null $handover_method = null,
            /**
             * Whether the KeyNest device has a photo.
             */
            public bool|null $has_photo = null,
            /**
             * Whether the key is in a locker that does not support the access codes API.
             */
            public bool|null $is_quadient_locker = null,
            /**
             * Key ID for a KeyNest device.
             */
            public string|null $key_id = null,
            /**
             * Key notes for a KeyNest device.
             */
            public string|null $key_notes = null,
            /**
             * KeyNest app user for a KeyNest device.
             */
            public string|null $keynest_app_user = null,
            /**
             * Last movement timestamp for a KeyNest device.
             */
            public string|null $last_movement = null,
            /**
             * Property ID for a KeyNest device.
             */
            public string|null $property_id = null,
            /**
             * Property postcode for a KeyNest device.
             */
            public string|null $property_postcode = null,
            /**
             * Status type for a KeyNest device.
             */
            public string|null $status_type = null,
            /**
             * Subscription plan for a KeyNest device.
             */
            public string|null $subscription_plan = null,
        ) {}
    }

    /**
     * Metadata for a Kisi device.
     */
    class KisiMetadata
    {
        public static function from_json(mixed $json): KisiMetadata|null
        {
            if (!$json) {
                return null;
            }
            return new self(
                description: $json->description ?? null,
                lock_id: $json->lock_id ?? null,
                lock_name: $json->lock_name ?? null,
                place_name: $json->place_name ?? null,
            );
        }

        public function __construct(
            /**
             * Description for a Kisi device.
             */
            public string|null $description = null,
            /**
             * Lock ID for a Kisi device.
             */
            public float|null $lock_id = null,
            /**
             * Lock name for a Kisi device.
             */
            public string|null $lock_name = null,
            /**
             * Place name for a Kisi device.
             */
            public string|null $place_name = null,
        ) {}
    }

    /**
     * Metadata for a Korelock device.
     */
    class KorelockMetadata
    {
        public static function from_json(mixed $json): KorelockMetadata|null
        {
            if (!$json) {
                return null;
            }
            return new self(
                device_id: $json->device_id ?? null,
                device_name: $json->device_name ?? null,
                firmware_version: $json->firmware_version ?? null,
                location_id: $json->location_id ?? null,
                model_code: $json->model_code ?? null,
                serial_number: $json->serial_number ?? null,
                wifi_signal_strength: $json->wifi_signal_strength ?? null,
            );
        }

        public function __construct(
            /**
             * Device ID for a Korelock device.
             */
            public string|null $device_id = null,
            /**
             * Device name for a Korelock device.
             */
            public string|null $device_name = null,
            /**
             * Firmware version for a Korelock device.
             */
            public string|null $firmware_version = null,
            /**
             * Location ID for a Korelock device. Required for timebound access codes.
             */
            public string|null $location_id = null,
            /**
             * Model code for a Korelock device.
             */
            public string|null $model_code = null,
            /**
             * Serial number for a Korelock device.
             */
            public string|null $serial_number = null,
            /**
             * WiFi signal strength (0-1) for a Korelock device.
             */
            public float|null $wifi_signal_strength = null,
        ) {}
    }

    /**
     * Metadata for a Kwikset device.
     */
    class KwiksetMetadata
    {
        public static function from_json(mixed $json): KwiksetMetadata|null
        {
            if (!$json) {
                return null;
            }
            return new self(
                device_id: $json->device_id ?? null,
                device_name: $json->device_name ?? null,
                model_number: $json->model_number ?? null,
            );
        }

        public function __construct(
            /**
             * Device ID for a Kwikset device.
             */
            public string|null $device_id = null,
            /**
             * Device name for a Kwikset device.
             */
            public string|null $device_name = null,
            /**
             * Model number for a Kwikset device.
             */
            public string|null $model_number = null,
        ) {}
    }

    /**
     * Metadata for a Lockly device.
     */
    class LocklyMetadata
    {
        public static function from_json(mixed $json): LocklyMetadata|null
        {
            if (!$json) {
                return null;
            }
            return new self(
                device_id: $json->device_id ?? null,
                device_name: $json->device_name ?? null,
                model: $json->model ?? null,
            );
        }

        public function __construct(
            /**
             * Device ID for a Lockly device.
             */
            public string|null $device_id = null,
            /**
             * Device name for a Lockly device.
             */
            public string|null $device_name = null,
            /**
             * Model for a Lockly device.
             */
            public string|null $model = null,
        ) {}
    }

    /**
     * Metadata for a Minut device.
     */
    class MinutMetadata
    {
        public static function from_json(mixed $json): MinutMetadata|null
        {
            if (!$json) {
                return null;
            }
            return new self(
                device_id: $json->device_id ?? null,
                device_name: $json->device_name ?? null,
                latest_sensor_values: isset($json->latest_sensor_values)
                    ? \Seam\Resources\Device\Properties\MinutMetadata\LatestSensorValues::from_json(
                        $json->latest_sensor_values,
                    )
                    : null,
            );
        }

        public function __construct(
            /**
             * Device ID for a Minut device.
             */
            public string|null $device_id = null,
            /**
             * Device name for a Minut device.
             */
            public string|null $device_name = null,
            /**
             * Latest sensor values for a Minut device.
             */
            public \Seam\Resources\Device\Properties\MinutMetadata\LatestSensorValues|null $latest_sensor_values = null,
        ) {}
    }

    /**
     * Metadata for a Google Nest device.
     */
    class NestMetadata
    {
        public static function from_json(mixed $json): NestMetadata|null
        {
            if (!$json) {
                return null;
            }
            return new self(
                device_custom_name: $json->device_custom_name ?? null,
                device_name: $json->device_name ?? null,
                display_name: $json->display_name ?? null,
                nest_device_id: $json->nest_device_id ?? null,
                nest_structure_id: $json->nest_structure_id ?? null,
                structure_name: $json->structure_name ?? null,
            );
        }

        public function __construct(
            /**
             * Custom device name for a Google Nest device. The device owner sets this value.
             */
            public string|null $device_custom_name = null,
            /**
             * Device name for a Google Nest device. Google sets this value.
             */
            public string|null $device_name = null,
            /**
             * Name of the Google Home room containing the device. The device owner sets this value.
             */
            public string|null $display_name = null,
            /**
             * Device ID for a Google Nest device.
             */
            public string|null $nest_device_id = null,
            /**
             * ID of the Google Nest structure containing the device.
             */
            public string|null $nest_structure_id = null,
            /**
             * Name of the Google Nest structure containing the device. The device owner sets this value.
             */
            public string|null $structure_name = null,
        ) {}
    }

    /**
     * Metadata for a NoiseAware device.
     */
    class NoiseawareMetadata
    {
        public static function from_json(mixed $json): NoiseawareMetadata|null
        {
            if (!$json) {
                return null;
            }
            return new self(
                device_id: $json->device_id ?? null,
                device_model: $json->device_model ?? null,
                device_name: $json->device_name ?? null,
                noise_level_decibel: $json->noise_level_decibel ?? null,
                noise_level_nrs: $json->noise_level_nrs ?? null,
            );
        }

        public function __construct(
            /**
             * Device ID for a NoiseAware device.
             */
            public string|null $device_id = null,
            /**
             * Device model for a NoiseAware device.
             *
             * @var value-of<\Seam\Resources\Device\Properties\NoiseawareMetadata\DeviceModel>|string|null
             */
            public string|null $device_model = null,
            /**
             * Device name for a NoiseAware device.
             */
            public string|null $device_name = null,
            /**
             * Noise level, in decibels, for a NoiseAware device.
             */
            public float|null $noise_level_decibel = null,
            /**
             * Noise level, expressed as a Noise Risk Score (NRS), for a NoiseAware device.
             */
            public float|null $noise_level_nrs = null,
        ) {}
    }

    /**
     * Metadata for a Nuki device.
     */
    class NukiMetadata
    {
        public static function from_json(mixed $json): NukiMetadata|null
        {
            if (!$json) {
                return null;
            }
            return new self(
                device_id: $json->device_id ?? null,
                device_name: $json->device_name ?? null,
                keypad_2_paired: $json->keypad_2_paired ?? null,
                keypad_battery_critical: $json->keypad_battery_critical ?? null,
                keypad_paired: $json->keypad_paired ?? null,
            );
        }

        public function __construct(
            /**
             * Device ID for a Nuki device.
             */
            public string|null $device_id = null,
            /**
             * Device name for a Nuki device.
             */
            public string|null $device_name = null,
            /**
             * Indicates whether keypad 2 is paired for a Nuki device.
             */
            public bool|null $keypad_2_paired = null,
            /**
             * Indicates whether the keypad battery is in a critical state for a Nuki device.
             */
            public bool|null $keypad_battery_critical = null,
            /**
             * Indicates whether the keypad is paired for a Nuki device.
             */
            public bool|null $keypad_paired = null,
        ) {}
    }

    /**
     * Metadata for an Omnitec device.
     */
    class OmnitecMetadata
    {
        public static function from_json(mixed $json): OmnitecMetadata|null
        {
            if (!$json) {
                return null;
            }
            return new self(
                has_gateway: $json->has_gateway ?? null,
                lock_alias: $json->lock_alias ?? null,
                lock_id: $json->lock_id ?? null,
                lock_mac: $json->lock_mac ?? null,
                lock_name: $json->lock_name ?? null,
                time_zone: $json->time_zone ?? null,
                timezone_raw_offset_ms: $json->timezone_raw_offset_ms ?? null,
            );
        }

        public function __construct(
            /**
             * Whether the Omnitec lock has a connected gateway for remote operations.
             */
            public bool|null $has_gateway = null,
            /**
             * Operator-assigned alias for an Omnitec device.
             */
            public string|null $lock_alias = null,
            /**
             * Lock ID for an Omnitec device.
             */
            public float|null $lock_id = null,
            /**
             * Bluetooth MAC address for an Omnitec device.
             */
            public string|null $lock_mac = null,
            /**
             * Lock name for an Omnitec device.
             */
            public string|null $lock_name = null,
            /**
             * IANA time zone for the Omnitec device, used to schedule time-bound access codes at the correct local time (accounting for DST).
             */
            public string|null $time_zone = null,
            /**
             * Static UTC offset of the Omnitec lock in milliseconds. Does not account for DST.
             */
            public float|null $timezone_raw_offset_ms = null,
        ) {}
    }

    /**
     * Metadata for a Pentair IntelliCenter pool controller, pool, or spa.
     */
    class PentairIntellicenterMetadata
    {
        public static function from_json(
            mixed $json,
        ): PentairIntellicenterMetadata|null {
            if (!$json) {
                return null;
            }
            return new self(
                body_id: $json->body_id ?? null,
                body_name: $json->body_name ?? null,
                installation_id: $json->installation_id ?? null,
                installation_name: $json->installation_name ?? null,
            );
        }

        public function __construct(
            /**
             * ID of the pool or spa within its installation. Only present on a pool or spa.
             */
            public string|null $body_id = null,
            /**
             * Name of the pool or spa, as set in the Pentair app. Only present on a pool or spa.
             */
            public string|null $body_name = null,
            /**
             * ID of the Pentair IntelliCenter installation that the device belongs to.
             */
            public string|null $installation_id = null,
            /**
             * Name of the installation, as set in the Pentair app.
             */
            public string|null $installation_name = null,
        ) {}
    }

    /**
     * Metadata for a Reolink camera.
     */
    class ReolinkMetadata
    {
        public static function from_json(mixed $json): ReolinkMetadata|null
        {
            if (!$json) {
                return null;
            }
            return new self(
                firmware_version: $json->firmware_version ?? null,
                hardware_version: $json->hardware_version ?? null,
                model: $json->model ?? null,
            );
        }

        public function __construct(
            /**
             * Firmware version reported by the camera.
             */
            public string|null $firmware_version = null,
            /**
             * Hardware version reported by the camera.
             */
            public string|null $hardware_version = null,
            /**
             * Model reported by the Reolink camera.
             */
            public string|null $model = null,
        ) {}
    }

    /**
     * Metadata for a Ring device.
     */
    class RingMetadata
    {
        public static function from_json(mixed $json): RingMetadata|null
        {
            if (!$json) {
                return null;
            }
            return new self(
                device_id: $json->device_id ?? null,
                device_name: $json->device_name ?? null,
            );
        }

        public function __construct(
            /**
             * Device ID for a Ring device.
             */
            public string|null $device_id = null,
            /**
             * Device name for a Ring device.
             */
            public string|null $device_name = null,
        ) {}
    }

    /**
     * Metadata for a Salto KS device.
     */
    class SaltoKsMetadata
    {
        public static function from_json(mixed $json): SaltoKsMetadata|null
        {
            if (!$json) {
                return null;
            }
            return new self(
                battery_level: $json->battery_level ?? null,
                customer_reference: $json->customer_reference ?? null,
                has_custom_pin_subscription: $json->has_custom_pin_subscription ??
                    null,
                lock_id: $json->lock_id ?? null,
                lock_type: $json->lock_type ?? null,
                locked_state: $json->locked_state ?? null,
                model: $json->model ?? null,
                site_id: $json->site_id ?? null,
                site_name: $json->site_name ?? null,
            );
        }

        public function __construct(
            /**
             * Battery level for a Salto KS device.
             */
            public string|null $battery_level = null,
            /**
             * Customer reference for a Salto KS device.
             */
            public string|null $customer_reference = null,
            /**
             * Indicates whether the site has a Salto KS subscription that supports custom PINs.
             */
            public bool|null $has_custom_pin_subscription = null,
            /**
             * Lock ID for a Salto KS device.
             */
            public string|null $lock_id = null,
            /**
             * Lock type for a Salto KS device.
             */
            public string|null $lock_type = null,
            /**
             * Locked state for a Salto KS device.
             */
            public string|null $locked_state = null,
            /**
             * Model for a Salto KS device.
             */
            public string|null $model = null,
            /**
             * Site ID for the Salto KS site to which the device belongs.
             */
            public string|null $site_id = null,
            /**
             * Site name for the Salto KS site to which the device belongs.
             */
            public string|null $site_name = null,
        ) {}
    }

    /**
     * Metadata for a Schlage device.
     */
    class SchlageMetadata
    {
        public static function from_json(mixed $json): SchlageMetadata|null
        {
            if (!$json) {
                return null;
            }
            return new self(
                device_id: $json->device_id ?? null,
                device_name: $json->device_name ?? null,
                model: $json->model ?? null,
            );
        }

        public function __construct(
            /**
             * Device ID for a Schlage device.
             */
            public string|null $device_id = null,
            /**
             * Device name for a Schlage device.
             */
            public string|null $device_name = null,
            /**
             * Model for a Schlage device.
             */
            public string|null $model = null,
        ) {}
    }

    /**
     * Metadata for Seam Bridge.
     */
    class SeamBridgeMetadata
    {
        public static function from_json(mixed $json): SeamBridgeMetadata|null
        {
            if (!$json) {
                return null;
            }
            return new self(
                device_num: $json->device_num ?? null,
                name: $json->name ?? null,
                unlock_method: $json->unlock_method ?? null,
            );
        }

        public function __construct(
            /**
             * Device number for Seam Bridge.
             */
            public float|null $device_num = null,
            /**
             * Name for Seam Bridge.
             */
            public string|null $name = null,
            /**
             * Unlock method for Seam Bridge.
             *
             * @var value-of<\Seam\Resources\Device\Properties\SeamBridgeMetadata\UnlockMethod>|string|null
             */
            public string|null $unlock_method = null,
        ) {}
    }

    /**
     * Metadata for a Sensi device.
     */
    class SensiMetadata
    {
        public static function from_json(mixed $json): SensiMetadata|null
        {
            if (!$json) {
                return null;
            }
            return new self(
                device_id: $json->device_id ?? null,
                device_name: $json->device_name ?? null,
                product_type: $json->product_type ?? null,
            );
        }

        public function __construct(
            /**
             * Device ID for a Sensi device.
             */
            public string|null $device_id = null,
            /**
             * Device name for a Sensi device.
             */
            public string|null $device_name = null,
            /**
             * Product type for a Sensi device.
             */
            public string|null $product_type = null,
        ) {}
    }

    /**
     * Metadata for a Sensibo device.
     */
    class SensiboMetadata
    {
        public static function from_json(mixed $json): SensiboMetadata|null
        {
            if (!$json) {
                return null;
            }
            return new self(
                firmware_version: $json->firmware_version ?? null,
                mac_address: $json->mac_address ?? null,
                pod_id: $json->pod_id ?? null,
                product_model: $json->product_model ?? null,
                product_name: $json->product_name ?? null,
                room_name: $json->room_name ?? null,
                serial_number: $json->serial_number ?? null,
                temperature_unit: $json->temperature_unit ?? null,
            );
        }

        public function __construct(
            /**
             * Firmware version of the Sensibo device.
             */
            public string|null $firmware_version = null,
            /**
             * MAC address of the Sensibo device.
             */
            public string|null $mac_address = null,
            /**
             * ID of the Sensibo device, which Sensibo calls a pod.
             */
            public string|null $pod_id = null,
            /**
             * Product model of the Sensibo device, such as `skyv2` or `skyplus`.
             */
            public string|null $product_model = null,
            /**
             * Product name of the Sensibo device, such as `Sensibo Sky` or `Sensibo Air`.
             */
            public string|null $product_name = null,
            /**
             * Name of the room that the Sensibo device is in.
             */
            public string|null $room_name = null,
            /**
             * Serial number of the Sensibo device.
             */
            public string|null $serial_number = null,
            /**
             * Temperature unit that the Sensibo device displays: `C` or `F`.
             */
            public string|null $temperature_unit = null,
        ) {}
    }

    /**
     * Metadata for a SmartThings device.
     */
    class SmartthingsMetadata
    {
        public static function from_json(mixed $json): SmartthingsMetadata|null
        {
            if (!$json) {
                return null;
            }
            return new self(
                device_id: $json->device_id ?? null,
                device_name: $json->device_name ?? null,
                location_id: $json->location_id ?? null,
                model: $json->model ?? null,
            );
        }

        public function __construct(
            /**
             * Device ID for a SmartThings device.
             */
            public string|null $device_id = null,
            /**
             * Device name for a SmartThings device.
             */
            public string|null $device_name = null,
            /**
             * Location ID for a SmartThings device.
             */
            public string|null $location_id = null,
            /**
             * Model for a SmartThings device.
             */
            public string|null $model = null,
        ) {}
    }

    /**
     * Metadata for a tado° device.
     */
    class TadoMetadata
    {
        public static function from_json(mixed $json): TadoMetadata|null
        {
            if (!$json) {
                return null;
            }
            return new self(
                device_serial_numbers: $json->device_serial_numbers ?? null,
                device_type: $json->device_type ?? null,
                home_generation: $json->home_generation ?? null,
                home_id: $json->home_id ?? null,
                home_name: $json->home_name ?? null,
                serial_no: $json->serial_no ?? null,
                zone_id: $json->zone_id ?? null,
                zone_name: $json->zone_name ?? null,
                zone_type: $json->zone_type ?? null,
            );
        }

        public function __construct(
            /**
             * Serial numbers of all tado° devices in the zone.
             *
             * @var list<string>|null
             */
            public array|null $device_serial_numbers = null,
            /**
             * Device type of the main tado° device in the zone, such as `RU02`, `VA02` or `WR02`.
             */
            public string|null $device_type = null,
            /**
             * Generation of the tado° home, such as `PRE_LINE_X`.
             */
            public string|null $home_generation = null,
            /**
             * ID of the tado° home.
             */
            public string|null $home_id = null,
            /**
             * Name of the tado° home.
             */
            public string|null $home_name = null,
            /**
             * Serial number of the main tado° device in the zone, such as its wall thermostat or Smart AC Control.
             */
            public string|null $serial_no = null,
            /**
             * ID of the tado° zone within its home.
             */
            public string|null $zone_id = null,
            /**
             * Name of the tado° zone.
             */
            public string|null $zone_name = null,
            /**
             * Type of the tado° zone: `HEATING` or `AIR_CONDITIONING`.
             */
            public string|null $zone_type = null,
        ) {}
    }

    /**
     * Metadata for a Tapo camera.
     */
    class TapoMetadata
    {
        public static function from_json(mixed $json): TapoMetadata|null
        {
            if (!$json) {
                return null;
            }
            return new self(
                firmware_version: $json->firmware_version ?? null,
                hardware_version: $json->hardware_version ?? null,
                model: $json->model ?? null,
            );
        }

        public function __construct(
            /**
             * Firmware version reported by the camera.
             */
            public string|null $firmware_version = null,
            /**
             * Hardware version reported by the camera.
             */
            public string|null $hardware_version = null,
            /**
             * Model reported by the Tapo camera.
             */
            public string|null $model = null,
        ) {}
    }

    /**
     * Metadata for a Tedee device.
     */
    class TedeeMetadata
    {
        public static function from_json(mixed $json): TedeeMetadata|null
        {
            if (!$json) {
                return null;
            }
            return new self(
                bridge_id: $json->bridge_id ?? null,
                bridge_name: $json->bridge_name ?? null,
                device_id: $json->device_id ?? null,
                device_model: $json->device_model ?? null,
                device_name: $json->device_name ?? null,
                keypad_id: $json->keypad_id ?? null,
                serial_number: $json->serial_number ?? null,
            );
        }

        public function __construct(
            /**
             * Bridge ID for a Tedee device.
             */
            public float|null $bridge_id = null,
            /**
             * Bridge name for a Tedee device.
             */
            public string|null $bridge_name = null,
            /**
             * Device ID for a Tedee device.
             */
            public float|null $device_id = null,
            /**
             * Device model for a Tedee device.
             */
            public string|null $device_model = null,
            /**
             * Device name for a Tedee device.
             */
            public string|null $device_name = null,
            /**
             * Keypad ID for a Tedee device.
             */
            public float|null $keypad_id = null,
            /**
             * Serial number for a Tedee device.
             */
            public string|null $serial_number = null,
        ) {}
    }

    /**
     * Metadata for a TTLock device.
     */
    class TtlockMetadata
    {
        public static function from_json(mixed $json): TtlockMetadata|null
        {
            if (!$json) {
                return null;
            }
            return new self(
                feature_value: $json->feature_value ?? null,
                features: isset($json->features)
                    ? \Seam\Resources\Device\Properties\TtlockMetadata\Features::from_json(
                        $json->features,
                    )
                    : null,
                has_gateway: $json->has_gateway ?? null,
                lock_alias: $json->lock_alias ?? null,
                lock_id: $json->lock_id ?? null,
                timezone_raw_offset_ms: $json->timezone_raw_offset_ms ?? null,
                wireless_keypads: array_map(
                    fn(
                        $w,
                    ) => \Seam\Resources\Device\Properties\TtlockMetadata\WirelessKeypads::from_json(
                        $w,
                    ),
                    $json->wireless_keypads ?? [],
                ),
            );
        }

        public function __construct(
            /**
             * Feature value for a TTLock device.
             */
            public string|null $feature_value = null,
            /**
             * Features for a TTLock device.
             */
            public \Seam\Resources\Device\Properties\TtlockMetadata\Features|null $features = null,
            /**
             * Indicates whether a TTLock device has a gateway.
             */
            public bool|null $has_gateway = null,
            /**
             * Lock alias for a TTLock device.
             */
            public string|null $lock_alias = null,
            /**
             * Lock ID for a TTLock device.
             */
            public float|null $lock_id = null,
            /**
             * Lock-side timezone offset in milliseconds east of UTC, as configured in the TTLock app. Source of truth for the lock's wall-clock interpretation of access code start/end times — a misconfigured value here is the typical cause of customer "codes offset by N hours" reports. Diagnostic only; Seam does not convert times based on this value.
             */
            public float|null $timezone_raw_offset_ms = null,
            /**
             * Wireless keypads for a TTLock device.
             *
             * @var list<\Seam\Resources\Device\Properties\TtlockMetadata\WirelessKeypads>|null
             */
            public array|null $wireless_keypads = null,
        ) {}
    }

    /**
     * Metadata for a Tuya device.
     */
    class TuyaMetadata
    {
        public static function from_json(mixed $json): TuyaMetadata|null
        {
            if (!$json) {
                return null;
            }
            return new self(
                category: $json->category ?? null,
                device_id: $json->device_id ?? null,
                device_name: $json->device_name ?? null,
                model: $json->model ?? null,
                product_id: $json->product_id ?? null,
                product_name: $json->product_name ?? null,
                time_zone: $json->time_zone ?? null,
            );
        }

        public function __construct(
            /**
             * Tuya product category code for the device (e.g. ms).
             */
            public string|null $category = null,
            /**
             * Device ID for a Tuya device.
             */
            public string|null $device_id = null,
            /**
             * Device name for a Tuya device.
             */
            public string|null $device_name = null,
            /**
             * Model reported for a Tuya device.
             */
            public string|null $model = null,
            /**
             * Tuya product ID for the device.
             */
            public string|null $product_id = null,
            /**
             * Tuya product name for the device.
             */
            public string|null $product_name = null,
            /**
             * Time zone reported for a Tuya device (e.g. +08:00).
             */
            public string|null $time_zone = null,
        ) {}
    }

    /**
     * Metadata for a 2N device.
     */
    class TwoNMetadata
    {
        public static function from_json(mixed $json): TwoNMetadata|null
        {
            if (!$json) {
                return null;
            }
            return new self(
                device_id: $json->device_id ?? null,
                device_name: $json->device_name ?? null,
            );
        }

        public function __construct(
            /**
             * Device ID for a 2N device.
             */
            public float|null $device_id = null,
            /**
             * Device name for a 2N device.
             */
            public string|null $device_name = null,
        ) {}
    }

    /**
     * Metadata for an Ultraloq device.
     */
    class UltraloqMetadata
    {
        public static function from_json(mixed $json): UltraloqMetadata|null
        {
            if (!$json) {
                return null;
            }
            return new self(
                device_id: $json->device_id ?? null,
                device_name: $json->device_name ?? null,
                device_type: $json->device_type ?? null,
                time_zone: $json->time_zone ?? null,
            );
        }

        public function __construct(
            /**
             * Device ID for an Ultraloq device.
             */
            public string|null $device_id = null,
            /**
             * Device name for an Ultraloq device.
             */
            public string|null $device_name = null,
            /**
             * Device type for an Ultraloq device.
             */
            public string|null $device_type = null,
            /**
             * IANA timezone for the Ultraloq device.
             */
            public string|null $time_zone = null,
        ) {}
    }

    /**
     * Metadata for a UniFi Protect camera.
     */
    class UnifiProtectMetadata
    {
        public static function from_json(mixed $json): UnifiProtectMetadata|null
        {
            if (!$json) {
                return null;
            }
            return new self(
                camera_id: $json->camera_id ?? null,
                camera_name: $json->camera_name ?? null,
                has_mic: $json->has_mic ?? null,
                mac: $json->mac ?? null,
                model: $json->model ?? null,
                nvr_name: $json->nvr_name ?? null,
            );
        }

        public function __construct(
            /**
             * Camera ID reported by UniFi Protect.
             */
            public string|null $camera_id = null,
            /**
             * Camera name reported by UniFi Protect.
             */
            public string|null $camera_name = null,
            /**
             * Whether the camera has a microphone.
             */
            public bool|null $has_mic = null,
            /**
             * MAC address reported by the UniFi Protect camera.
             */
            public string|null $mac = null,
            /**
             * Model reported by the UniFi Protect camera.
             */
            public string|null $model = null,
            /**
             * Name of the UniFi Protect console that manages the camera.
             */
            public string|null $nvr_name = null,
        ) {}
    }

    /**
     * Metadata for an ASSA ABLOY Visionline system.
     */
    class VisionlineMetadata
    {
        public static function from_json(mixed $json): VisionlineMetadata|null
        {
            if (!$json) {
                return null;
            }
            return new self(encoder_id: $json->encoder_id ?? null);
        }

        public function __construct(
            /**
             * Encoder ID for an ASSA ABLOY Visionline system.
             */
            public string|null $encoder_id = null,
        ) {}
    }

    /**
     * Metadata for a Wyze device.
     */
    class WyzeMetadata
    {
        public static function from_json(mixed $json): WyzeMetadata|null
        {
            if (!$json) {
                return null;
            }
            return new self(
                device_id: $json->device_id ?? null,
                device_info_model: $json->device_info_model ?? null,
                device_name: $json->device_name ?? null,
                keypad_uuid: $json->keypad_uuid ?? null,
                locker_status_hardlock: $json->locker_status_hardlock ?? null,
                product_model: $json->product_model ?? null,
                product_name: $json->product_name ?? null,
                product_type: $json->product_type ?? null,
            );
        }

        public function __construct(
            /**
             * Device ID for a Wyze device.
             */
            public string|null $device_id = null,
            /**
             * Device information model for a Wyze device.
             */
            public string|null $device_info_model = null,
            /**
             * Device name for a Wyze device.
             */
            public string|null $device_name = null,
            /**
             * Keypad UUID for a Wyze device.
             */
            public string|null $keypad_uuid = null,
            /**
             * Locker status (hardlock) for a Wyze device.
             */
            public float|null $locker_status_hardlock = null,
            /**
             * Product model for a Wyze device.
             */
            public string|null $product_model = null,
            /**
             * Product name for a Wyze device.
             */
            public string|null $product_name = null,
            /**
             * Product type for a Wyze device.
             */
            public string|null $product_type = null,
        ) {}
    }

    /**
     * Metadata for a Yacan device.
     */
    class YacanMetadata
    {
        public static function from_json(mixed $json): YacanMetadata|null
        {
            if (!$json) {
                return null;
            }
            return new self(
                device_id: $json->device_id ?? null,
                device_name: $json->device_name ?? null,
                device_type: $json->device_type ?? null,
                serial_number: $json->serial_number ?? null,
            );
        }

        public function __construct(
            /**
             * Device ID for a Yacan device.
             */
            public string|null $device_id = null,
            /**
             * Device name for a Yacan device.
             */
            public string|null $device_name = null,
            /**
             * Device type for a Yacan device.
             */
            public string|null $device_type = null,
            /**
             * Serial number for a Yacan device.
             */
            public string|null $serial_number = null,
        ) {}
    }

    /**
     * Metadata for a Yale Connect lock.
     */
    class YaleConnectMetadata
    {
        public static function from_json(mixed $json): YaleConnectMetadata|null
        {
            if (!$json) {
                return null;
            }
            return new self(
                device_id: $json->device_id ?? null,
                device_name: $json->device_name ?? null,
                firmware_version: $json->firmware_version ?? null,
                home_name: $json->home_name ?? null,
                model: $json->model ?? null,
                time_zone_description: $json->time_zone_description ?? null,
            );
        }

        public function __construct(
            /**
             * Device ID for a Yale Connect lock.
             */
            public string|null $device_id = null,
            /**
             * Device name for a Yale Connect lock.
             */
            public string|null $device_name = null,
            /**
             * Firmware version reported by the Yale Connect lock.
             */
            public string|null $firmware_version = null,
            /**
             * Name of the Yale Connect home that contains the lock.
             */
            public string|null $home_name = null,
            /**
             * Model reported by the Yale Connect lock.
             */
            public string|null $model = null,
            /**
             * Time zone of the Yale Connect home, as Yale reports it.
             */
            public string|null $time_zone_description = null,
        ) {}
    }

    /**
     * Constraints on access codes for the device. Seam represents each constraint as an object with a `constraint_type` property. Depending on the constraint type, there may also be additional properties. Note that some constraints are manufacturer- or device-specific.
     */
    class CodeConstraints
    {
        public static function from_json(mixed $json): CodeConstraints|null
        {
            if (!$json) {
                return null;
            }
            return new self(
                constraint_type: $json->constraint_type ?? null,
                max_length: $json->max_length ?? null,
                min_length: $json->min_length ?? null,
            );
        }

        public function __construct(
            /**
             * @var value-of<\Seam\Resources\Device\Properties\CodeConstraints\ConstraintType>|string|null
             */
            public string|null $constraint_type,
            /**
             * Maximum name length constraint for access codes.
             */
            public float|null $max_length = null,
            /**
             * Minimum name length constraint for access codes.
             */
            public float|null $min_length = null,
        ) {}
    }

    /**
     * Keypad battery status.
     *
     * @deprecated Use `accessory_keypad.battery` instead.
     */
    class KeypadBattery
    {
        public static function from_json(mixed $json): KeypadBattery|null
        {
            if (!$json) {
                return null;
            }
            return new self(level: $json->level ?? null);
        }

        public function __construct(
            /**
             * Keypad battery charge level.
             */
            public float|null $level,
        ) {}
    }

    /**
     * Time frames that may be requested when creating an offline access code, expressed as a list of options. The caller picks one option (by matching the requested duration when the options' duration ranges do not overlap, or by `display_name` when they do) and satisfies that one option's rules. When `undefined`, any time frame works.
     */
    class OfflineTimeFrameOptions
    {
        public static function from_json(
            mixed $json,
        ): OfflineTimeFrameOptions|null {
            if (!$json) {
                return null;
            }
            return new self(
                display_name: $json->display_name ?? null,
                end_date_recurrence_rule: $json->end_date_recurrence_rule ??
                    null,
                matching_start_end_time: $json->matching_start_end_time ?? null,
                max_duration: $json->max_duration ?? null,
                min_duration: $json->min_duration ?? null,
                start_date_recurrence_rule: $json->start_date_recurrence_rule ??
                    null,
                time_pairs: array_map(
                    fn(
                        $t,
                    ) => \Seam\Resources\Device\Properties\OfflineTimeFrameOptions\TimePairs::from_json(
                        $t,
                    ),
                    $json->time_pairs ?? [],
                ),
                time_zone: $json->time_zone ?? null,
            );
        }

        public function __construct(
            /**
             * Label for this option. For a single-option device, the product name (for example, `algoPIN` or `SmartPIN`); for a multi-option device, a label that distinguishes it (for example, `Hourly` or `Fixed start times`).
             */
            public string|null $display_name,
            /**
             * iCalendar recurrence rule (RRULE) that the end date must fall on. Constrains which calendar dates are selectable, independent of the time-of-day rules.
             */
            public string|null $end_date_recurrence_rule = null,
            /**
             * When `true`, the start and end must fall at the same time of day (the caller picks which). Mutually exclusive with `time_pairs`.
             */
            public true|null $matching_start_end_time = null,
            /**
             * Maximum duration this option covers, as an ISO 8601 duration (for example, `PT672H` or `P367D`). Omitted when there is no maximum.
             */
            public string|null $max_duration = null,
            /**
             * Minimum duration this option covers, as an ISO 8601 duration (for example, `PT1H` or `P29D`). Omitted when there is no minimum.
             */
            public string|null $min_duration = null,
            /**
             * iCalendar recurrence rule (RRULE) that the start date must fall on (for example, `FREQ=MONTHLY;BYDAY=1MO,3MO`). Constrains which calendar dates are selectable, independent of the time-of-day rules.
             */
            public string|null $start_date_recurrence_rule = null,
            /**
             * Fixed start/end time pairings the caller chooses from. Mutually exclusive with `matching_start_end_time`.
             *
             * @var list<\Seam\Resources\Device\Properties\OfflineTimeFrameOptions\TimePairs>|null
             */
            public array|null $time_pairs = null,
            /**
             * IANA time zone for interpreting `time_pairs` and the date recurrence rules. Present only when the option fixes times or dates.
             */
            public string|null $time_zone = null,
        ) {}
    }

    /**
     * Time frames that may be requested when creating an online access code, expressed as a list of options. The caller picks one option (by matching the requested duration when the options' duration ranges do not overlap, or by `display_name` when they do) and satisfies that one option's rules. When `undefined`, any time frame works.
     */
    class OnlineTimeFrameOptions
    {
        public static function from_json(
            mixed $json,
        ): OnlineTimeFrameOptions|null {
            if (!$json) {
                return null;
            }
            return new self(
                display_name: $json->display_name ?? null,
                end_date_recurrence_rule: $json->end_date_recurrence_rule ??
                    null,
                matching_start_end_time: $json->matching_start_end_time ?? null,
                max_duration: $json->max_duration ?? null,
                min_duration: $json->min_duration ?? null,
                start_date_recurrence_rule: $json->start_date_recurrence_rule ??
                    null,
                time_pairs: array_map(
                    fn(
                        $t,
                    ) => \Seam\Resources\Device\Properties\OnlineTimeFrameOptions\TimePairs::from_json(
                        $t,
                    ),
                    $json->time_pairs ?? [],
                ),
                time_zone: $json->time_zone ?? null,
            );
        }

        public function __construct(
            /**
             * Label for this option. For a single-option device, the product name (for example, `algoPIN` or `SmartPIN`); for a multi-option device, a label that distinguishes it (for example, `Hourly` or `Fixed start times`).
             */
            public string|null $display_name,
            /**
             * iCalendar recurrence rule (RRULE) that the end date must fall on. Constrains which calendar dates are selectable, independent of the time-of-day rules.
             */
            public string|null $end_date_recurrence_rule = null,
            /**
             * When `true`, the start and end must fall at the same time of day (the caller picks which). Mutually exclusive with `time_pairs`.
             */
            public true|null $matching_start_end_time = null,
            /**
             * Maximum duration this option covers, as an ISO 8601 duration (for example, `PT672H` or `P367D`). Omitted when there is no maximum.
             */
            public string|null $max_duration = null,
            /**
             * Minimum duration this option covers, as an ISO 8601 duration (for example, `PT1H` or `P29D`). Omitted when there is no minimum.
             */
            public string|null $min_duration = null,
            /**
             * iCalendar recurrence rule (RRULE) that the start date must fall on (for example, `FREQ=MONTHLY;BYDAY=1MO,3MO`). Constrains which calendar dates are selectable, independent of the time-of-day rules.
             */
            public string|null $start_date_recurrence_rule = null,
            /**
             * Fixed start/end time pairings the caller chooses from. Mutually exclusive with `matching_start_end_time`.
             *
             * @var list<\Seam\Resources\Device\Properties\OnlineTimeFrameOptions\TimePairs>|null
             */
            public array|null $time_pairs = null,
            /**
             * IANA time zone for interpreting `time_pairs` and the date recurrence rules. Present only when the option fixes times or dates.
             */
            public string|null $time_zone = null,
        ) {}
    }

    /**
     * Available [climate presets](https://www.seam.co/docs/capability-guides/thermostats/creating-and-managing-climate-presets) for the thermostat.
     */
    class AvailableClimatePresets
    {
        public static function from_json(
            mixed $json,
        ): AvailableClimatePresets|null {
            if (!$json) {
                return null;
            }
            return new self(
                can_delete: $json->can_delete ?? null,
                can_edit: $json->can_edit ?? null,
                can_use_with_thermostat_daily_programs: $json->can_use_with_thermostat_daily_programs ??
                    null,
                climate_preset_key: $json->climate_preset_key ?? null,
                display_name: $json->display_name ?? null,
                climate_preset_mode: $json->climate_preset_mode ?? null,
                cooling_set_point_celsius: $json->cooling_set_point_celsius ??
                    null,
                cooling_set_point_fahrenheit: $json->cooling_set_point_fahrenheit ??
                    null,
                ecobee_metadata: isset($json->ecobee_metadata)
                    ? \Seam\Resources\Device\Properties\AvailableClimatePresets\EcobeeMetadata::from_json(
                        $json->ecobee_metadata,
                    )
                    : null,
                fan_mode_setting: $json->fan_mode_setting ?? null,
                heating_set_point_celsius: $json->heating_set_point_celsius ??
                    null,
                heating_set_point_fahrenheit: $json->heating_set_point_fahrenheit ??
                    null,
                hvac_mode_setting: $json->hvac_mode_setting ?? null,
                name: $json->name ?? null,
            );
        }

        public function __construct(
            /**
             * Indicates whether the [climate preset](https://www.seam.co/docs/capability-guides/thermostats/creating-and-managing-climate-presets) key can be deleted.
             */
            public bool|null $can_delete,
            /**
             * Indicates whether the [climate preset](https://www.seam.co/docs/capability-guides/thermostats/creating-and-managing-climate-presets) key can be edited.
             */
            public bool|null $can_edit,
            /**
             * Indicates whether the [climate preset](https://www.seam.co/docs/capability-guides/thermostats/creating-and-managing-climate-presets) key can be programmed in a thermostat daily program.
             */
            public bool|null $can_use_with_thermostat_daily_programs,
            /**
             * Unique key to identify the [climate preset](https://www.seam.co/docs/capability-guides/thermostats/creating-and-managing-climate-presets).
             */
            public string|null $climate_preset_key,
            /**
             * Display name for the [climate preset](https://www.seam.co/docs/capability-guides/thermostats/creating-and-managing-climate-presets).
             */
            public string|null $display_name,
            /**
             * The climate preset mode for the thermostat, based on the available climate preset modes reported by the device.
             *
             * @var value-of<\Seam\Resources\Device\Properties\AvailableClimatePresets\ClimatePresetMode>|string|null
             */
            public string|null $climate_preset_mode = null,
            /**
             * Temperature to which the thermostat should cool (in °C). See also [Set Points](https://www.seam.co/docs/capability-guides/thermostats/understanding-thermostat-concepts/set-points).
             */
            public float|null $cooling_set_point_celsius = null,
            /**
             * Temperature to which the thermostat should cool (in °F). See also [Set Points](https://www.seam.co/docs/capability-guides/thermostats/understanding-thermostat-concepts/set-points).
             */
            public float|null $cooling_set_point_fahrenheit = null,
            /**
             * Metadata specific to the Ecobee climate, if applicable.
             */
            public \Seam\Resources\Device\Properties\AvailableClimatePresets\EcobeeMetadata|null $ecobee_metadata = null,
            /**
             * Desired [fan mode setting](https://www.seam.co/docs/capability-guides/thermostats/configure-current-climate-settings#fan-mode-settings), such as `on`, `auto`, or `circulate`.
             *
             * @var value-of<\Seam\Resources\Device\Properties\AvailableClimatePresets\FanModeSetting>|string|null
             */
            public string|null $fan_mode_setting = null,
            /**
             * Temperature to which the thermostat should heat (in °C). See also [Set Points](https://www.seam.co/docs/capability-guides/thermostats/understanding-thermostat-concepts/set-points).
             */
            public float|null $heating_set_point_celsius = null,
            /**
             * Temperature to which the thermostat should heat (in °F). See also [Set Points](https://www.seam.co/docs/capability-guides/thermostats/understanding-thermostat-concepts/set-points).
             */
            public float|null $heating_set_point_fahrenheit = null,
            /**
             * Desired [HVAC mode](https://www.seam.co/docs/capability-guides/thermostats/understanding-thermostat-concepts/hvac-mode) setting, such as `heat`, `cool`, `heat_cool`, or `off`.
             *
             * @var value-of<\Seam\Resources\Device\Properties\AvailableClimatePresets\HvacModeSetting>|string|null
             */
            public string|null $hvac_mode_setting = null,
            /**
             * User-friendly name to identify the [climate preset](https://www.seam.co/docs/capability-guides/thermostats/creating-and-managing-climate-presets).
             */
            public string|null $name = null,
        ) {}
    }

    /**
     * Current climate setting.
     */
    class CurrentClimateSetting
    {
        public static function from_json(
            mixed $json,
        ): CurrentClimateSetting|null {
            if (!$json) {
                return null;
            }
            return new self(
                can_delete: $json->can_delete ?? null,
                can_edit: $json->can_edit ?? null,
                can_use_with_thermostat_daily_programs: $json->can_use_with_thermostat_daily_programs ??
                    null,
                climate_preset_key: $json->climate_preset_key ?? null,
                climate_preset_mode: $json->climate_preset_mode ?? null,
                cooling_set_point_celsius: $json->cooling_set_point_celsius ??
                    null,
                cooling_set_point_fahrenheit: $json->cooling_set_point_fahrenheit ??
                    null,
                display_name: $json->display_name ?? null,
                ecobee_metadata: isset($json->ecobee_metadata)
                    ? \Seam\Resources\Device\Properties\CurrentClimateSetting\EcobeeMetadata::from_json(
                        $json->ecobee_metadata,
                    )
                    : null,
                fan_mode_setting: $json->fan_mode_setting ?? null,
                heating_set_point_celsius: $json->heating_set_point_celsius ??
                    null,
                heating_set_point_fahrenheit: $json->heating_set_point_fahrenheit ??
                    null,
                hvac_mode_setting: $json->hvac_mode_setting ?? null,
                name: $json->name ?? null,
            );
        }

        public function __construct(
            /**
             * Indicates whether the [climate preset](https://www.seam.co/docs/capability-guides/thermostats/creating-and-managing-climate-presets) key can be deleted.
             */
            public bool|null $can_delete = null,
            /**
             * Indicates whether the [climate preset](https://www.seam.co/docs/capability-guides/thermostats/creating-and-managing-climate-presets) key can be edited.
             */
            public bool|null $can_edit = null,
            /**
             * Indicates whether the [climate preset](https://www.seam.co/docs/capability-guides/thermostats/creating-and-managing-climate-presets) key can be programmed in a thermostat daily program.
             */
            public bool|null $can_use_with_thermostat_daily_programs = null,
            /**
             * Unique key to identify the [climate preset](https://www.seam.co/docs/capability-guides/thermostats/creating-and-managing-climate-presets).
             */
            public string|null $climate_preset_key = null,
            /**
             * The climate preset mode for the thermostat, based on the available climate preset modes reported by the device.
             *
             * @var value-of<\Seam\Resources\Device\Properties\CurrentClimateSetting\ClimatePresetMode>|string|null
             */
            public string|null $climate_preset_mode = null,
            /**
             * Temperature to which the thermostat should cool (in °C). See also [Set Points](https://www.seam.co/docs/capability-guides/thermostats/understanding-thermostat-concepts/set-points).
             */
            public float|null $cooling_set_point_celsius = null,
            /**
             * Temperature to which the thermostat should cool (in °F). See also [Set Points](https://www.seam.co/docs/capability-guides/thermostats/understanding-thermostat-concepts/set-points).
             */
            public float|null $cooling_set_point_fahrenheit = null,
            /**
             * Display name for the [climate preset](https://www.seam.co/docs/capability-guides/thermostats/creating-and-managing-climate-presets).
             */
            public string|null $display_name = null,
            /**
             * Metadata specific to the Ecobee climate, if applicable.
             */
            public \Seam\Resources\Device\Properties\CurrentClimateSetting\EcobeeMetadata|null $ecobee_metadata = null,
            /**
             * Desired [fan mode setting](https://www.seam.co/docs/capability-guides/thermostats/configure-current-climate-settings#fan-mode-settings), such as `on`, `auto`, or `circulate`.
             *
             * @var value-of<\Seam\Resources\Device\Properties\CurrentClimateSetting\FanModeSetting>|string|null
             */
            public string|null $fan_mode_setting = null,
            /**
             * Temperature to which the thermostat should heat (in °C). See also [Set Points](https://www.seam.co/docs/capability-guides/thermostats/understanding-thermostat-concepts/set-points).
             */
            public float|null $heating_set_point_celsius = null,
            /**
             * Temperature to which the thermostat should heat (in °F). See also [Set Points](https://www.seam.co/docs/capability-guides/thermostats/understanding-thermostat-concepts/set-points).
             */
            public float|null $heating_set_point_fahrenheit = null,
            /**
             * Desired [HVAC mode](https://www.seam.co/docs/capability-guides/thermostats/understanding-thermostat-concepts/hvac-mode) setting, such as `heat`, `cool`, `heat_cool`, or `off`.
             *
             * @var value-of<\Seam\Resources\Device\Properties\CurrentClimateSetting\HvacModeSetting>|string|null
             */
            public string|null $hvac_mode_setting = null,
            /**
             * User-friendly name to identify the [climate preset](https://www.seam.co/docs/capability-guides/thermostats/creating-and-managing-climate-presets).
             */
            public string|null $name = null,
        ) {}
    }

    /**
     * Current [temperature threshold](https://www.seam.co/docs/capability-guides/thermostats/setting-and-monitoring-temperature-thresholds) set for the thermostat.
     */
    class TemperatureThreshold
    {
        public static function from_json(mixed $json): TemperatureThreshold|null
        {
            if (!$json) {
                return null;
            }
            return new self(
                lower_limit_celsius: $json->lower_limit_celsius ?? null,
                lower_limit_fahrenheit: $json->lower_limit_fahrenheit ?? null,
                upper_limit_celsius: $json->upper_limit_celsius ?? null,
                upper_limit_fahrenheit: $json->upper_limit_fahrenheit ?? null,
            );
        }

        public function __construct(
            /**
             * Lower limit in °C within the current [temperature threshold](https://www.seam.co/docs/capability-guides/thermostats/setting-and-monitoring-temperature-thresholds) set for the thermostat.
             */
            public float|null $lower_limit_celsius,
            /**
             * Lower limit in °F within the current [temperature threshold](https://www.seam.co/docs/capability-guides/thermostats/setting-and-monitoring-temperature-thresholds) set for the thermostat.
             */
            public float|null $lower_limit_fahrenheit,
            /**
             * Upper limit in °C within the current [temperature threshold](https://www.seam.co/docs/capability-guides/thermostats/setting-and-monitoring-temperature-thresholds) set for the thermostat.
             */
            public float|null $upper_limit_celsius,
            /**
             * Upper limit in °F within the current [temperature threshold](https://www.seam.co/docs/capability-guides/thermostats/setting-and-monitoring-temperature-thresholds) set for the thermostat.
             */
            public float|null $upper_limit_fahrenheit,
        ) {}
    }

    /**
     * Configured [daily programs](https://www.seam.co/docs/capability-guides/thermostats/creating-and-managing-thermostat-programs) for the thermostat.
     */
    class ThermostatDailyPrograms
    {
        public static function from_json(
            mixed $json,
        ): ThermostatDailyPrograms|null {
            if (!$json) {
                return null;
            }
            return new self(
                created_at: $json->created_at ?? null,
                device_id: $json->device_id ?? null,
                name: $json->name ?? null,
                periods: array_map(
                    fn(
                        $p,
                    ) => \Seam\Resources\Device\Properties\ThermostatDailyPrograms\Periods::from_json(
                        $p,
                    ),
                    $json->periods ?? [],
                ),
                thermostat_daily_program_id: $json->thermostat_daily_program_id ??
                    null,
                workspace_id: $json->workspace_id ?? null,
            );
        }

        public function __construct(
            /**
             * Date and time at which the thermostat daily program was created.
             */
            public string|null $created_at,
            /**
             * ID of the thermostat device on which the thermostat daily program is configured.
             */
            public string|null $device_id,
            /**
             * User-friendly name to identify the thermostat daily program.
             */
            public string|null $name,
            /**
             * Array of thermostat daily program periods.
             *
             * @var list<\Seam\Resources\Device\Properties\ThermostatDailyPrograms\Periods>
             */
            public array $periods,
            /**
             * ID of the thermostat daily program.
             */
            public string|null $thermostat_daily_program_id,
            /**
             * ID of the workspace that contains the thermostat daily program.
             */
            public string|null $workspace_id,
        ) {}
    }

    /**
     * Current [weekly program](https://www.seam.co/docs/capability-guides/thermostats/creating-and-managing-thermostat-programs) for the thermostat.
     */
    class ThermostatWeeklyProgram
    {
        public static function from_json(
            mixed $json,
        ): ThermostatWeeklyProgram|null {
            if (!$json) {
                return null;
            }
            return new self(
                created_at: $json->created_at ?? null,
                friday_program_id: $json->friday_program_id ?? null,
                monday_program_id: $json->monday_program_id ?? null,
                saturday_program_id: $json->saturday_program_id ?? null,
                sunday_program_id: $json->sunday_program_id ?? null,
                thursday_program_id: $json->thursday_program_id ?? null,
                tuesday_program_id: $json->tuesday_program_id ?? null,
                wednesday_program_id: $json->wednesday_program_id ?? null,
            );
        }

        public function __construct(
            /**
             * Date and time at which the thermostat weekly program was created.
             */
            public string|null $created_at,
            /**
             * ID of the thermostat daily program to run on Fridays.
             */
            public string|null $friday_program_id,
            /**
             * ID of the thermostat daily program to run on Mondays.
             */
            public string|null $monday_program_id,
            /**
             * ID of the thermostat daily program to run on Saturdays.
             */
            public string|null $saturday_program_id,
            /**
             * ID of the thermostat daily program to run on Sundays.
             */
            public string|null $sunday_program_id,
            /**
             * ID of the thermostat daily program to run on Thursdays.
             */
            public string|null $thursday_program_id,
            /**
             * ID of the thermostat daily program to run on Tuesdays.
             */
            public string|null $tuesday_program_id,
            /**
             * ID of the thermostat daily program to run on Wednesdays.
             */
            public string|null $wednesday_program_id,
        ) {}
    }
}

namespace Seam\Resources\Device\Properties\AccessoryKeypad {
    /**
     * Keypad battery properties.
     */
    class Battery
    {
        public static function from_json(mixed $json): Battery|null
        {
            if (!$json) {
                return null;
            }
            return new self(level: $json->level ?? null);
        }

        public function __construct(public float|null $level) {}
    }
}

namespace Seam\Resources\Device\Properties\Battery {
    enum Status: string
    {
        case CRITICAL = "critical";
        case LOW = "low";
        case GOOD = "good";
        case FULL = "full";
    }
}

namespace Seam\Resources\Device\Properties\AssaAbloyCredentialServiceMetadata {
    /**
     * Endpoints associated with the phone.
     */
    class Endpoints
    {
        public static function from_json(mixed $json): Endpoints|null
        {
            if (!$json) {
                return null;
            }
            return new self(
                endpoint_id: $json->endpoint_id ?? null,
                is_active: $json->is_active ?? null,
            );
        }

        public function __construct(
            /**
             * ID of the associated endpoint.
             */
            public string|null $endpoint_id = null,
            /**
             * Indicated whether the endpoint is active.
             */
            public bool|null $is_active = null,
        ) {}
    }
}

namespace Seam\Resources\Device\Properties\DormakabaOracodeIhoMetadata {
    /**
     * User levels for a dormakaba Oracode Homeowner's Portal device.
     */
    class UserLevels
    {
        public static function from_json(mixed $json): UserLevels|null
        {
            if (!$json) {
                return null;
            }
            return new self(
                user_level: $json->user_level ?? null,
                user_level_check_in_time: $json->user_level_check_in_time ??
                    null,
                user_level_check_out_time: $json->user_level_check_out_time ??
                    null,
                user_level_name: $json->user_level_name ?? null,
                user_level_type: $json->user_level_type ?? null,
            );
        }

        public function __construct(
            public float|null $user_level = null,
            public string|null $user_level_check_in_time = null,
            public string|null $user_level_check_out_time = null,
            public string|null $user_level_name = null,
            public string|null $user_level_type = null,
        ) {}
    }
}

namespace Seam\Resources\Device\Properties\DormakabaOracodeMetadata {
    /**
     * Predefined time slots for a dormakaba Oracode device.
     */
    class PredefinedTimeSlots
    {
        public static function from_json(mixed $json): PredefinedTimeSlots|null
        {
            if (!$json) {
                return null;
            }
            return new self(
                check_in_time: $json->check_in_time ?? null,
                check_out_time: $json->check_out_time ?? null,
                dormakaba_oracode_user_level_id: $json->dormakaba_oracode_user_level_id ??
                    null,
                dormakaba_oracode_user_level_prefix: $json->dormakaba_oracode_user_level_prefix ??
                    null,
                is_24_hour: $json->is_24_hour ?? null,
                is_biweekly_mode: $json->is_biweekly_mode ?? null,
                is_master: $json->is_master ?? null,
                is_one_shot: $json->is_one_shot ?? null,
                name: $json->name ?? null,
                prefix: $json->prefix ?? null,
            );
        }

        public function __construct(
            /**
             * Check in time for a time slot for a dormakaba Oracode device.
             */
            public string|null $check_in_time = null,
            /**
             * Checkout time for a time slot for a dormakaba Oracode device.
             */
            public string|null $check_out_time = null,
            /**
             * ID of a user level for a dormakaba Oracode device.
             */
            public string|null $dormakaba_oracode_user_level_id = null,
            /**
             * Prefix for a user level for a dormakaba Oracode device.
             */
            public float|null $dormakaba_oracode_user_level_prefix = null,
            /**
             * Indicates whether a time slot for a dormakaba Oracode device is a 24-hour time slot.
             */
            public bool|null $is_24_hour = null,
            /**
             * Indicates whether a time slot for a dormakaba Oracode device is in biweekly mode.
             */
            public bool|null $is_biweekly_mode = null,
            /**
             * Indicates whether a time slot for a dormakaba Oracode device is a master time slot.
             */
            public bool|null $is_master = null,
            /**
             * Indicates whether a time slot for a dormakaba Oracode device is a one-shot time slot.
             */
            public bool|null $is_one_shot = null,
            /**
             * Name of a time slot for a dormakaba Oracode device.
             */
            public string|null $name = null,
            /**
             * Prefix for a time slot for a dormakaba Oracode device.
             */
            public float|null $prefix = null,
        ) {}
    }
}

namespace Seam\Resources\Device\Properties\MinutMetadata {
    /**
     * Latest sensor values for a Minut device.
     */
    class LatestSensorValues
    {
        public static function from_json(mixed $json): LatestSensorValues|null
        {
            if (!$json) {
                return null;
            }
            return new self(
                accelerometer_z: isset($json->accelerometer_z)
                    ? \Seam\Resources\Device\Properties\MinutMetadata\LatestSensorValues\AccelerometerZ::from_json(
                        $json->accelerometer_z,
                    )
                    : null,
                humidity: isset($json->humidity)
                    ? \Seam\Resources\Device\Properties\MinutMetadata\LatestSensorValues\Humidity::from_json(
                        $json->humidity,
                    )
                    : null,
                pressure: isset($json->pressure)
                    ? \Seam\Resources\Device\Properties\MinutMetadata\LatestSensorValues\Pressure::from_json(
                        $json->pressure,
                    )
                    : null,
                sound: isset($json->sound)
                    ? \Seam\Resources\Device\Properties\MinutMetadata\LatestSensorValues\Sound::from_json(
                        $json->sound,
                    )
                    : null,
                temperature: isset($json->temperature)
                    ? \Seam\Resources\Device\Properties\MinutMetadata\LatestSensorValues\Temperature::from_json(
                        $json->temperature,
                    )
                    : null,
            );
        }

        public function __construct(
            /**
             * Latest accelerometer Z-axis reading for a Minut device.
             */
            public \Seam\Resources\Device\Properties\MinutMetadata\LatestSensorValues\AccelerometerZ|null $accelerometer_z = null,
            /**
             * Latest humidity reading for a Minut device.
             */
            public \Seam\Resources\Device\Properties\MinutMetadata\LatestSensorValues\Humidity|null $humidity = null,
            /**
             * Latest pressure reading for a Minut device.
             */
            public \Seam\Resources\Device\Properties\MinutMetadata\LatestSensorValues\Pressure|null $pressure = null,
            /**
             * Latest sound reading for a Minut device.
             */
            public \Seam\Resources\Device\Properties\MinutMetadata\LatestSensorValues\Sound|null $sound = null,
            /**
             * Latest temperature reading for a Minut device.
             */
            public \Seam\Resources\Device\Properties\MinutMetadata\LatestSensorValues\Temperature|null $temperature = null,
        ) {}
    }
}

namespace Seam\Resources\Device\Properties\MinutMetadata\LatestSensorValues {
    /**
     * Latest accelerometer Z-axis reading for a Minut device.
     */
    class AccelerometerZ
    {
        public static function from_json(mixed $json): AccelerometerZ|null
        {
            if (!$json) {
                return null;
            }
            return new self(
                time: $json->time ?? null,
                value: $json->value ?? null,
            );
        }

        public function __construct(
            /**
             * Time of latest accelerometer Z-axis reading for a Minut device.
             */
            public string|null $time = null,
            /**
             * Value of latest accelerometer Z-axis reading for a Minut device.
             */
            public float|null $value = null,
        ) {}
    }

    /**
     * Latest humidity reading for a Minut device.
     */
    class Humidity
    {
        public static function from_json(mixed $json): Humidity|null
        {
            if (!$json) {
                return null;
            }
            return new self(
                time: $json->time ?? null,
                value: $json->value ?? null,
            );
        }

        public function __construct(
            /**
             * Time of latest humidity reading for a Minut device.
             */
            public string|null $time = null,
            /**
             * Value of latest humidity reading for a Minut device.
             */
            public float|null $value = null,
        ) {}
    }

    /**
     * Latest pressure reading for a Minut device.
     */
    class Pressure
    {
        public static function from_json(mixed $json): Pressure|null
        {
            if (!$json) {
                return null;
            }
            return new self(
                time: $json->time ?? null,
                value: $json->value ?? null,
            );
        }

        public function __construct(
            /**
             * Time of latest pressure reading for a Minut device.
             */
            public string|null $time = null,
            /**
             * Value of latest pressure reading for a Minut device.
             */
            public float|null $value = null,
        ) {}
    }

    /**
     * Latest sound reading for a Minut device.
     */
    class Sound
    {
        public static function from_json(mixed $json): Sound|null
        {
            if (!$json) {
                return null;
            }
            return new self(
                time: $json->time ?? null,
                value: $json->value ?? null,
            );
        }

        public function __construct(
            /**
             * Time of latest sound reading for a Minut device.
             */
            public string|null $time = null,
            /**
             * Value of latest sound reading for a Minut device.
             */
            public float|null $value = null,
        ) {}
    }

    /**
     * Latest temperature reading for a Minut device.
     */
    class Temperature
    {
        public static function from_json(mixed $json): Temperature|null
        {
            if (!$json) {
                return null;
            }
            return new self(
                time: $json->time ?? null,
                value: $json->value ?? null,
            );
        }

        public function __construct(
            /**
             * Time of latest temperature reading for a Minut device.
             */
            public string|null $time = null,
            /**
             * Value of latest temperature reading for a Minut device.
             */
            public float|null $value = null,
        ) {}
    }
}

namespace Seam\Resources\Device\Properties\NoiseawareMetadata {
    enum DeviceModel: string
    {
        case INDOOR = "indoor";
        case OUTDOOR = "outdoor";
    }
}

namespace Seam\Resources\Device\Properties\SeamBridgeMetadata {
    enum UnlockMethod: string
    {
        case BRIDGE = "bridge";
        case DOORKING = "doorking";
    }
}

namespace Seam\Resources\Device\Properties\TtlockMetadata {
    /**
     * Features for a TTLock device.
     */
    class Features
    {
        public static function from_json(mixed $json): Features|null
        {
            if (!$json) {
                return null;
            }
            return new self(
                auto_lock_time_config: $json->auto_lock_time_config ?? null,
                incomplete_keyboard_passcode: $json->incomplete_keyboard_passcode ??
                    null,
                lock_command: $json->lock_command ?? null,
                passcode: $json->passcode ?? null,
                passcode_management: $json->passcode_management ?? null,
                unlock_via_gateway: $json->unlock_via_gateway ?? null,
                wifi: $json->wifi ?? null,
            );
        }

        public function __construct(
            /**
             * Indicates whether a TTLock device supports auto-lock time configuration.
             */
            public bool|null $auto_lock_time_config = null,
            /**
             * Indicates whether a TTLock device supports an incomplete keyboard passcode.
             */
            public bool|null $incomplete_keyboard_passcode = null,
            /**
             * Indicates whether a TTLock device supports the lock command.
             */
            public bool|null $lock_command = null,
            /**
             * Indicates whether a TTLock device supports a passcode.
             */
            public bool|null $passcode = null,
            /**
             * Indicates whether a TTLock device supports passcode management.
             */
            public bool|null $passcode_management = null,
            /**
             * Indicates whether a TTLock device supports unlock via gateway.
             */
            public bool|null $unlock_via_gateway = null,
            /**
             * Indicates whether a TTLock device supports Wi-Fi.
             */
            public bool|null $wifi = null,
        ) {}
    }

    /**
     * Wireless keypads for a TTLock device.
     */
    class WirelessKeypads
    {
        public static function from_json(mixed $json): WirelessKeypads|null
        {
            if (!$json) {
                return null;
            }
            return new self(
                wireless_keypad_id: $json->wireless_keypad_id ?? null,
                wireless_keypad_name: $json->wireless_keypad_name ?? null,
            );
        }

        public function __construct(
            /**
             * ID for a wireless keypad for a TTLock device.
             */
            public float|null $wireless_keypad_id = null,
            /**
             * Name for a wireless keypad for a TTLock device.
             */
            public string|null $wireless_keypad_name = null,
        ) {}
    }
}

namespace Seam\Resources\Device\Properties\CodeConstraints {
    enum ConstraintType: string
    {
        case NO_ZEROS = "no_zeros";
        case CANNOT_START_WITH_12 = "cannot_start_with_12";
        case NO_TRIPLE_CONSECUTIVE_INTS = "no_triple_consecutive_ints";
        case CANNOT_SPECIFY_PIN_CODE = "cannot_specify_pin_code";
        case PIN_CODE_MATCHES_EXISTING_SET = "pin_code_matches_existing_set";
        case START_DATE_IN_FUTURE = "start_date_in_future";
        case NO_ASCENDING_OR_DESCENDING_SEQUENCE = "no_ascending_or_descending_sequence";
        case AT_LEAST_THREE_UNIQUE_DIGITS = "at_least_three_unique_digits";
        case CANNOT_CONTAIN_089 = "cannot_contain_089";
        case CANNOT_CONTAIN_0789 = "cannot_contain_0789";
        case UNIQUE_FIRST_FOUR_DIGITS = "unique_first_four_digits";
        case NO_ALL_SAME_DIGITS = "no_all_same_digits";
        case NAME_LENGTH = "name_length";
        case NAME_MUST_BE_UNIQUE = "name_must_be_unique";
    }
}

namespace Seam\Resources\Device\Properties\OfflineTimeFrameOptions {
    /**
     * Fixed start/end time pairings the caller chooses from. Mutually exclusive with `matching_start_end_time`.
     */
    class TimePairs
    {
        public static function from_json(mixed $json): TimePairs|null
        {
            if (!$json) {
                return null;
            }
            return new self(
                display_name: $json->display_name ?? null,
                end_time: $json->end_time ?? null,
                start_time: $json->start_time ?? null,
            );
        }

        public function __construct(
            /**
             * Label for the start/end time pairing.
             */
            public string|null $display_name,
            /**
             * End time of day as a 24-hour `HH:MM` value, interpreted in the option's `time_zone`. An `end_time` earlier on the clock than `start_time` means the end falls on a later date.
             */
            public string|null $end_time,
            /**
             * Start time of day as a 24-hour `HH:MM` value, interpreted in the option's `time_zone`.
             */
            public string|null $start_time,
        ) {}
    }
}

namespace Seam\Resources\Device\Properties\OnlineTimeFrameOptions {
    /**
     * Fixed start/end time pairings the caller chooses from. Mutually exclusive with `matching_start_end_time`.
     */
    class TimePairs
    {
        public static function from_json(mixed $json): TimePairs|null
        {
            if (!$json) {
                return null;
            }
            return new self(
                display_name: $json->display_name ?? null,
                end_time: $json->end_time ?? null,
                start_time: $json->start_time ?? null,
            );
        }

        public function __construct(
            /**
             * Label for the start/end time pairing.
             */
            public string|null $display_name,
            /**
             * End time of day as a 24-hour `HH:MM` value, interpreted in the option's `time_zone`. An `end_time` earlier on the clock than `start_time` means the end falls on a later date.
             */
            public string|null $end_time,
            /**
             * Start time of day as a 24-hour `HH:MM` value, interpreted in the option's `time_zone`.
             */
            public string|null $start_time,
        ) {}
    }
}

namespace Seam\Resources\Device\Properties\AvailableClimatePresets {
    /**
     * Metadata specific to the Ecobee climate, if applicable.
     */
    class EcobeeMetadata
    {
        public static function from_json(mixed $json): EcobeeMetadata|null
        {
            if (!$json) {
                return null;
            }
            return new self(
                climate_ref: $json->climate_ref ?? null,
                is_optimized: $json->is_optimized ?? null,
                owner: $json->owner ?? null,
            );
        }

        public function __construct(
            /**
             * Reference to the Ecobee climate, if applicable.
             */
            public string|null $climate_ref = null,
            /**
             * Indicates if the climate preset is optimized by Ecobee.
             */
            public bool|null $is_optimized = null,
            /**
             * Indicates whether the climate preset is owned by the user or the system.
             *
             * @var value-of<\Seam\Resources\Device\Properties\AvailableClimatePresets\EcobeeMetadata\Owner>|string|null
             */
            public string|null $owner = null,
        ) {}
    }

    enum ClimatePresetMode: string
    {
        case HOME = "home";
        case AWAY = "away";
        case WAKE = "wake";
        case SLEEP = "sleep";
        case OCCUPIED = "occupied";
        case UNOCCUPIED = "unoccupied";
    }

    enum FanModeSetting: string
    {
        case AUTO = "auto";
        case ON = "on";
        case CIRCULATE = "circulate";
    }

    enum HvacModeSetting: string
    {
        case OFF = "off";
        case HEAT = "heat";
        case COOL = "cool";
        case HEAT_COOL = "heat_cool";
        case ECO = "eco";
    }
}

namespace Seam\Resources\Device\Properties\AvailableClimatePresets\EcobeeMetadata {
    enum Owner: string
    {
        case USER = "user";
        case SYSTEM = "system";
    }
}

namespace Seam\Resources\Device\Properties\CurrentClimateSetting {
    /**
     * Metadata specific to the Ecobee climate, if applicable.
     */
    class EcobeeMetadata
    {
        public static function from_json(mixed $json): EcobeeMetadata|null
        {
            if (!$json) {
                return null;
            }
            return new self(
                climate_ref: $json->climate_ref ?? null,
                is_optimized: $json->is_optimized ?? null,
                owner: $json->owner ?? null,
            );
        }

        public function __construct(
            /**
             * Reference to the Ecobee climate, if applicable.
             */
            public string|null $climate_ref = null,
            /**
             * Indicates if the climate preset is optimized by Ecobee.
             */
            public bool|null $is_optimized = null,
            /**
             * Indicates whether the climate preset is owned by the user or the system.
             *
             * @var value-of<\Seam\Resources\Device\Properties\CurrentClimateSetting\EcobeeMetadata\Owner>|string|null
             */
            public string|null $owner = null,
        ) {}
    }

    enum ClimatePresetMode: string
    {
        case HOME = "home";
        case AWAY = "away";
        case WAKE = "wake";
        case SLEEP = "sleep";
        case OCCUPIED = "occupied";
        case UNOCCUPIED = "unoccupied";
    }

    enum FanModeSetting: string
    {
        case AUTO = "auto";
        case ON = "on";
        case CIRCULATE = "circulate";
    }

    enum HvacModeSetting: string
    {
        case OFF = "off";
        case HEAT = "heat";
        case COOL = "cool";
        case HEAT_COOL = "heat_cool";
        case ECO = "eco";
    }
}

namespace Seam\Resources\Device\Properties\CurrentClimateSetting\EcobeeMetadata {
    enum Owner: string
    {
        case USER = "user";
        case SYSTEM = "system";
    }
}

namespace Seam\Resources\Device\Properties\ThermostatDailyPrograms {
    /**
     * Array of thermostat daily program periods.
     */
    class Periods
    {
        public static function from_json(mixed $json): Periods|null
        {
            if (!$json) {
                return null;
            }
            return new self(
                climate_preset_key: $json->climate_preset_key ?? null,
                starts_at_time: $json->starts_at_time ?? null,
            );
        }

        public function __construct(
            /**
             * Key of the [climate preset](https://www.seam.co/docs/capability-guides/thermostats/creating-and-managing-climate-presets) to activate at the `starts_at_time`.
             */
            public string|null $climate_preset_key,
            /**
             * Time at which the thermostat daily program period starts, in [ISO 8601](https://www.iso.org/iso-8601-date-and-time-format.html) format.
             */
            public string|null $starts_at_time,
        ) {}
    }
}

namespace Seam\Resources\Device\TemperatureSetting {
    enum ControllerMode: string
    {
        case HEAT = "heat";
        case OFF = "off";
    }
}

namespace Seam\Resources\Device\Warnings {
    /**
     * Indicates that the backup access code is unhealthy.
     */
    final class PartialBackupAccessCodePool extends
        \Seam\Resources\Device\Warnings
    {
        public static function from_json(
            mixed $json,
        ): PartialBackupAccessCodePool|null {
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
             * Date and time at which Seam created the warning.
             */
            string|null $created_at,
            /**
             * Detailed description of the warning. Provides insights into the issue and potentially how to rectify it.
             */
            string|null $message,
            /**
             * Unique identifier of the type of warning. Enables quick recognition and categorization of the issue.
             *
             * @var value-of<\Seam\Resources\Device\Warnings\WarningCode>|string|null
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
     * Indicates that there are too many backup codes.
     */
    final class ManyActiveBackupCodes extends \Seam\Resources\Device\Warnings
    {
        public static function from_json(
            mixed $json,
        ): ManyActiveBackupCodes|null {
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
             * Date and time at which Seam created the warning.
             */
            string|null $created_at,
            /**
             * Detailed description of the warning. Provides insights into the issue and potentially how to rectify it.
             */
            string|null $message,
            /**
             * Unique identifier of the type of warning. Enables quick recognition and categorization of the issue.
             *
             * @var value-of<\Seam\Resources\Device\Warnings\WarningCode>|string|null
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
     * Indicates that a third-party integration has been detected.
     */
    final class ThirdPartyIntegrationDetected extends
        \Seam\Resources\Device\Warnings
    {
        public static function from_json(
            mixed $json,
        ): ThirdPartyIntegrationDetected|null {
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
             * Date and time at which Seam created the warning.
             */
            string|null $created_at,
            /**
             * Detailed description of the warning. Provides insights into the issue and potentially how to rectify it.
             */
            string|null $message,
            /**
             * Unique identifier of the type of warning. Enables quick recognition and categorization of the issue.
             *
             * @var value-of<\Seam\Resources\Device\Warnings\WarningCode>|string|null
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
     * Indicates that the Remote Unlock feature is not enabled in the settings."
     */
    final class TtlockLockGatewayUnlockingNotEnabled extends
        \Seam\Resources\Device\Warnings
    {
        public static function from_json(
            mixed $json,
        ): TtlockLockGatewayUnlockingNotEnabled|null {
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
             * Date and time at which Seam created the warning.
             */
            string|null $created_at,
            /**
             * Detailed description of the warning. Provides insights into the issue and potentially how to rectify it.
             */
            string|null $message,
            /**
             * Unique identifier of the type of warning. Enables quick recognition and categorization of the issue.
             *
             * @var value-of<\Seam\Resources\Device\Warnings\WarningCode>|string|null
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
     * Indicates that the gateway signal is weak.
     */
    final class TtlockWeakGatewaySignal extends \Seam\Resources\Device\Warnings
    {
        public static function from_json(
            mixed $json,
        ): TtlockWeakGatewaySignal|null {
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
             * Date and time at which Seam created the warning.
             */
            string|null $created_at,
            /**
             * Detailed description of the warning. Provides insights into the issue and potentially how to rectify it.
             */
            string|null $message,
            /**
             * Unique identifier of the type of warning. Enables quick recognition and categorization of the issue.
             *
             * @var value-of<\Seam\Resources\Device\Warnings\WarningCode>|string|null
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
     * Indicates that the device is in power saving mode and may have limited functionality.
     */
    final class PowerSavingMode extends \Seam\Resources\Device\Warnings
    {
        public static function from_json(mixed $json): PowerSavingMode|null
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
             * Date and time at which Seam created the warning.
             */
            string|null $created_at,
            /**
             * Detailed description of the warning. Provides insights into the issue and potentially how to rectify it.
             */
            string|null $message,
            /**
             * Unique identifier of the type of warning. Enables quick recognition and categorization of the issue.
             *
             * @var value-of<\Seam\Resources\Device\Warnings\WarningCode>|string|null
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
     * Indicates that the temperature threshold has been exceeded.
     */
    final class TemperatureThresholdExceeded extends
        \Seam\Resources\Device\Warnings
    {
        public static function from_json(
            mixed $json,
        ): TemperatureThresholdExceeded|null {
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
             * Date and time at which Seam created the warning.
             */
            string|null $created_at,
            /**
             * Detailed description of the warning. Provides insights into the issue and potentially how to rectify it.
             */
            string|null $message,
            /**
             * Unique identifier of the type of warning. Enables quick recognition and categorization of the issue.
             *
             * @var value-of<\Seam\Resources\Device\Warnings\WarningCode>|string|null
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
     * Indicates that the device appears to be unresponsive.
     */
    final class DeviceCommunicationDegraded extends
        \Seam\Resources\Device\Warnings
    {
        public static function from_json(
            mixed $json,
        ): DeviceCommunicationDegraded|null {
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
             * Date and time at which Seam created the warning.
             */
            string|null $created_at,
            /**
             * Detailed description of the warning. Provides insights into the issue and potentially how to rectify it.
             */
            string|null $message,
            /**
             * Unique identifier of the type of warning. Enables quick recognition and categorization of the issue.
             *
             * @var value-of<\Seam\Resources\Device\Warnings\WarningCode>|string|null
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
     * Indicates that a scheduled maintenance window has been detected.
     */
    final class ScheduledMaintenanceWindow extends
        \Seam\Resources\Device\Warnings
    {
        public static function from_json(
            mixed $json,
        ): ScheduledMaintenanceWindow|null {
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
             * Date and time at which Seam created the warning.
             */
            string|null $created_at,
            /**
             * Detailed description of the warning. Provides insights into the issue and potentially how to rectify it.
             */
            string|null $message,
            /**
             * Unique identifier of the type of warning. Enables quick recognition and categorization of the issue.
             *
             * @var value-of<\Seam\Resources\Device\Warnings\WarningCode>|string|null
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
     * Indicates that the device has a flaky connection.
     */
    final class DeviceHasFlakyConnection extends \Seam\Resources\Device\Warnings
    {
        public static function from_json(
            mixed $json,
        ): DeviceHasFlakyConnection|null {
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
             * Date and time at which Seam created the warning.
             */
            string|null $created_at,
            /**
             * Detailed description of the warning. Provides insights into the issue and potentially how to rectify it.
             */
            string|null $message,
            /**
             * Unique identifier of the type of warning. Enables quick recognition and categorization of the issue.
             *
             * @var value-of<\Seam\Resources\Device\Warnings\WarningCode>|string|null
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
     * Indicates that the Salto KS lock is in Office Mode. Access Codes will not unlock doors.
     */
    final class SaltoKsOfficeMode extends \Seam\Resources\Device\Warnings
    {
        public static function from_json(mixed $json): SaltoKsOfficeMode|null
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
             * Date and time at which Seam created the warning.
             */
            string|null $created_at,
            /**
             * Detailed description of the warning. Provides insights into the issue and potentially how to rectify it.
             */
            string|null $message,
            /**
             * Unique identifier of the type of warning. Enables quick recognition and categorization of the issue.
             *
             * @var value-of<\Seam\Resources\Device\Warnings\WarningCode>|string|null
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
     * Indicates that the Salto KS lock is in Privacy Mode. Access Codes will not unlock doors.
     */
    final class SaltoKsPrivacyMode extends \Seam\Resources\Device\Warnings
    {
        public static function from_json(mixed $json): SaltoKsPrivacyMode|null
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
             * Date and time at which Seam created the warning.
             */
            string|null $created_at,
            /**
             * Detailed description of the warning. Provides insights into the issue and potentially how to rectify it.
             */
            string|null $message,
            /**
             * Unique identifier of the type of warning. Enables quick recognition and categorization of the issue.
             *
             * @var value-of<\Seam\Resources\Device\Warnings\WarningCode>|string|null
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
     * Indicates that the lock is in Privacy Mode. Access codes and remote unlock are blocked until Privacy Mode is disabled.
     */
    final class PrivacyMode extends \Seam\Resources\Device\Warnings
    {
        public static function from_json(mixed $json): PrivacyMode|null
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
             * Date and time at which Seam created the warning.
             */
            string|null $created_at,
            /**
             * Detailed description of the warning. Provides insights into the issue and potentially how to rectify it.
             */
            string|null $message,
            /**
             * Unique identifier of the type of warning. Enables quick recognition and categorization of the issue.
             *
             * @var value-of<\Seam\Resources\Device\Warnings\WarningCode>|string|null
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
     * Indicates that the Salto KS site has exceeded 80% of the maximum number of allowed users. Increase your subscription limit or delete some users from your site.
     */
    final class SaltoKsSubscriptionLimitAlmostReached extends
        \Seam\Resources\Device\Warnings
    {
        public static function from_json(
            mixed $json,
        ): SaltoKsSubscriptionLimitAlmostReached|null {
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
             * Date and time at which Seam created the warning.
             */
            string|null $created_at,
            /**
             * Detailed description of the warning. Provides insights into the issue and potentially how to rectify it.
             */
            string|null $message,
            /**
             * Unique identifier of the type of warning. Enables quick recognition and categorization of the issue.
             *
             * @var value-of<\Seam\Resources\Device\Warnings\WarningCode>|string|null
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
     * Indicates that a change in the reported device model has been detected for this Salto KS lock, which may occur after an IQ hub reset. Access code support may be affected. See https://www.seam.co/help/salto-ks-lock-loses-access-code-support for troubleshooting steps.
     */
    final class SaltoKsLockAccessCodeSupportRemoved extends
        \Seam\Resources\Device\Warnings
    {
        public static function from_json(
            mixed $json,
        ): SaltoKsLockAccessCodeSupportRemoved|null {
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
             * Date and time at which Seam created the warning.
             */
            string|null $created_at,
            /**
             * Detailed description of the warning. Provides insights into the issue and potentially how to rectify it.
             */
            string|null $message,
            /**
             * Unique identifier of the type of warning. Enables quick recognition and categorization of the issue.
             *
             * @var value-of<\Seam\Resources\Device\Warnings\WarningCode>|string|null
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
     * Indicates that an unknown issue occurred while syncing the state of the phone with the provider. This issue may affect the proper functioning of the phone.
     */
    final class UnknownIssueWithPhone extends \Seam\Resources\Device\Warnings
    {
        public static function from_json(
            mixed $json,
        ): UnknownIssueWithPhone|null {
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
             * Date and time at which Seam created the warning.
             */
            string|null $created_at,
            /**
             * Detailed description of the warning. Provides insights into the issue and potentially how to rectify it.
             */
            string|null $message,
            /**
             * Unique identifier of the type of warning. Enables quick recognition and categorization of the issue.
             *
             * @var value-of<\Seam\Resources\Device\Warnings\WarningCode>|string|null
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
     * Indicates that Seam detected that the Lockly device does not have a time zone configured. Time-bound codes may not work as expected.
     */
    final class LocklyTimeZoneNotConfigured extends
        \Seam\Resources\Device\Warnings
    {
        public static function from_json(
            mixed $json,
        ): LocklyTimeZoneNotConfigured|null {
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
             * Date and time at which Seam created the warning.
             */
            string|null $created_at,
            /**
             * Detailed description of the warning. Provides insights into the issue and potentially how to rectify it.
             */
            string|null $message,
            /**
             * Unique identifier of the type of warning. Enables quick recognition and categorization of the issue.
             *
             * @var value-of<\Seam\Resources\Device\Warnings\WarningCode>|string|null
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
     * Indicates that Seam does not know the time zone of the Ultraloq device. Set a time zone to enable time-bound access codes.
     */
    final class UltraloqTimeZoneUnknown extends \Seam\Resources\Device\Warnings
    {
        public static function from_json(
            mixed $json,
        ): UltraloqTimeZoneUnknown|null {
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
             * Date and time at which Seam created the warning.
             */
            string|null $created_at,
            /**
             * Detailed description of the warning. Provides insights into the issue and potentially how to rectify it.
             */
            string|null $message,
            /**
             * Unique identifier of the type of warning. Enables quick recognition and categorization of the issue.
             *
             * @var value-of<\Seam\Resources\Device\Warnings\WarningCode>|string|null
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
     * Indicates that Seam does not know the device's time zone. Set a time zone to enable time-bound access codes.
     */
    final class TimeZoneUnknown extends \Seam\Resources\Device\Warnings
    {
        public static function from_json(mixed $json): TimeZoneUnknown|null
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
             * Date and time at which Seam created the warning.
             */
            string|null $created_at,
            /**
             * Detailed description of the warning. Provides insights into the issue and potentially how to rectify it.
             */
            string|null $message,
            /**
             * Unique identifier of the type of warning. Enables quick recognition and categorization of the issue.
             *
             * @var value-of<\Seam\Resources\Device\Warnings\WarningCode>|string|null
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
     * Indicates that the device's configured time zone does not match its hardware UTC offset. Time-bound access codes may activate at the wrong local time.
     */
    final class TimeZoneMismatch extends \Seam\Resources\Device\Warnings
    {
        public static function from_json(mixed $json): TimeZoneMismatch|null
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
             * Date and time at which Seam created the warning.
             */
            string|null $created_at,
            /**
             * Detailed description of the warning. Provides insights into the issue and potentially how to rectify it.
             */
            string|null $message,
            /**
             * Unique identifier of the type of warning. Enables quick recognition and categorization of the issue.
             *
             * @var value-of<\Seam\Resources\Device\Warnings\WarningCode>|string|null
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
     * Indicates that the 2N device does not have a time zone configured. Configure a time zone on the device to enable access codes.
     */
    final class TwoNDeviceMissingTimezone extends
        \Seam\Resources\Device\Warnings
    {
        public static function from_json(
            mixed $json,
        ): TwoNDeviceMissingTimezone|null {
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
             * Date and time at which Seam created the warning.
             */
            string|null $created_at,
            /**
             * Detailed description of the warning. Provides insights into the issue and potentially how to rectify it.
             */
            string|null $message,
            /**
             * Unique identifier of the type of warning. Enables quick recognition and categorization of the issue.
             *
             * @var value-of<\Seam\Resources\Device\Warnings\WarningCode>|string|null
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
     * Indicates that a hub or relay must be connected to unlock additional capabilities such as remote unlock.
     */
    final class HubRequiredForAdditionalCapabilities extends
        \Seam\Resources\Device\Warnings
    {
        public static function from_json(
            mixed $json,
        ): HubRequiredForAdditionalCapabilities|null {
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
             * Date and time at which Seam created the warning.
             */
            string|null $created_at,
            /**
             * Detailed description of the warning. Provides insights into the issue and potentially how to rectify it.
             */
            string|null $message,
            /**
             * Unique identifier of the type of warning. Enables quick recognition and categorization of the issue.
             *
             * @var value-of<\Seam\Resources\Device\Warnings\WarningCode>|string|null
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
     * Indicates that a technician has put the pool controller in service mode. Schedules and remote changes will not run until it is switched back.
     */
    final class ServiceMode extends \Seam\Resources\Device\Warnings
    {
        public static function from_json(mixed $json): ServiceMode|null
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
             * Date and time at which Seam created the warning.
             */
            string|null $created_at,
            /**
             * Detailed description of the warning. Provides insights into the issue and potentially how to rectify it.
             */
            string|null $message,
            /**
             * Unique identifier of the type of warning. Enables quick recognition and categorization of the issue.
             *
             * @var value-of<\Seam\Resources\Device\Warnings\WarningCode>|string|null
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
     * Indicates that heating is on but the pool or spa water is not circulating, so the heater cannot heat it. The warning clears once the water circulates or heating is turned off. To have Seam start circulation when you request heating, pass `will_start_circulation` to `/pools/heat`.
     */
    final class WaterNotCirculating extends \Seam\Resources\Device\Warnings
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
             * Date and time at which Seam created the warning.
             */
            string|null $created_at,
            /**
             * Detailed description of the warning. Provides insights into the issue and potentially how to rectify it.
             */
            string|null $message,
            /**
             * Unique identifier of the type of warning. Enables quick recognition and categorization of the issue.
             *
             * @var value-of<\Seam\Resources\Device\Warnings\WarningCode>|string|null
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
     * Indicates a provider-specific issue that may affect device functionality.
     */
    final class ProviderIssue extends \Seam\Resources\Device\Warnings
    {
        public static function from_json(mixed $json): ProviderIssue|null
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
             * Date and time at which Seam created the warning.
             */
            string|null $created_at,
            /**
             * Detailed description of the warning. Provides insights into the issue and potentially how to rectify it.
             */
            string|null $message,
            /**
             * Unique identifier of the type of warning. Enables quick recognition and categorization of the issue.
             *
             * @var value-of<\Seam\Resources\Device\Warnings\WarningCode>|string|null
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
     * Indicates that the key is in a locker that does not support the access codes API.
     */
    final class KeynestUnsupportedLocker extends \Seam\Resources\Device\Warnings
    {
        public static function from_json(
            mixed $json,
        ): KeynestUnsupportedLocker|null {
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
             * Date and time at which Seam created the warning.
             */
            string|null $created_at,
            /**
             * Detailed description of the warning. Provides insights into the issue and potentially how to rectify it.
             */
            string|null $message,
            /**
             * Unique identifier of the type of warning. Enables quick recognition and categorization of the issue.
             *
             * @var value-of<\Seam\Resources\Device\Warnings\WarningCode>|string|null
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
     * Indicates that the accessory keypad exists, but is not linked to the Igloohome Bridge. Online access code programming will fail until the keypad is linked to the Igloohome Bridge in the Igloohome app.
     */
    final class AccessoryKeypadSetupRequired extends
        \Seam\Resources\Device\Warnings
    {
        public static function from_json(
            mixed $json,
        ): AccessoryKeypadSetupRequired|null {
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
             * Date and time at which Seam created the warning.
             */
            string|null $created_at,
            /**
             * Detailed description of the warning. Provides insights into the issue and potentially how to rectify it.
             */
            string|null $message,
            /**
             * Unique identifier of the type of warning. Enables quick recognition and categorization of the issue.
             *
             * @var value-of<\Seam\Resources\Device\Warnings\WarningCode>|string|null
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
     * Indicates that the accessory keypad paired with this lock has a low or critically low battery. Replace its batteries so guests can keep entering their access codes.
     */
    final class AccessoryKeypadLowBattery extends
        \Seam\Resources\Device\Warnings
    {
        public static function from_json(
            mixed $json,
        ): AccessoryKeypadLowBattery|null {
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
             * Date and time at which Seam created the warning.
             */
            string|null $created_at,
            /**
             * Detailed description of the warning. Provides insights into the issue and potentially how to rectify it.
             */
            string|null $message,
            /**
             * Unique identifier of the type of warning. Enables quick recognition and categorization of the issue.
             *
             * @var value-of<\Seam\Resources\Device\Warnings\WarningCode>|string|null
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
     * Indicates that the lock has about two weeks of battery life remaining or the provider otherwise recommends replacing the lock's batteries soon.
     */
    final class BatteryReplacementRecommended extends
        \Seam\Resources\Device\Warnings
    {
        public static function from_json(
            mixed $json,
        ): BatteryReplacementRecommended|null {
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
             * Date and time at which Seam created the warning.
             */
            string|null $created_at,
            /**
             * Detailed description of the warning. Provides insights into the issue and potentially how to rectify it.
             */
            string|null $message,
            /**
             * Unique identifier of the type of warning. Enables quick recognition and categorization of the issue.
             *
             * @var value-of<\Seam\Resources\Device\Warnings\WarningCode>|string|null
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
     * Indicates that the device may optimistically be reported as online because the provider does not reliably report its online status.
     */
    final class UnreliableOnlineStatus extends \Seam\Resources\Device\Warnings
    {
        public static function from_json(
            mixed $json,
        ): UnreliableOnlineStatus|null {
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
             * Date and time at which Seam created the warning.
             */
            string|null $created_at,
            /**
             * Detailed description of the warning. Provides insights into the issue and potentially how to rectify it.
             */
            string|null $message,
            /**
             * Unique identifier of the type of warning. Enables quick recognition and categorization of the issue.
             *
             * @var value-of<\Seam\Resources\Device\Warnings\WarningCode>|string|null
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
     * Indicates that the device has reached its maximum number of active access codes. Delete existing codes before creating new ones.
     */
    final class MaxAccessCodesReached extends \Seam\Resources\Device\Warnings
    {
        public static function from_json(
            mixed $json,
        ): MaxAccessCodesReached|null {
            if (!$json) {
                return null;
            }
            return new self(
                active_access_code_count: $json->active_access_code_count ??
                    null,
                created_at: $json->created_at ?? null,
                max_active_access_code_count: $json->max_active_access_code_count ??
                    null,
                message: $json->message ?? null,
                warning_code: $json->warning_code ?? null,
            );
        }

        public function __construct(
            /**
             * Number of active access codes on the device when the warning was set.
             */
            public int|null $active_access_code_count,
            /**
             * Date and time at which Seam created the warning.
             */
            string|null $created_at,
            /**
             * Maximum number of active access codes supported by the device.
             */
            public int|null $max_active_access_code_count,
            /**
             * Detailed description of the warning. Provides insights into the issue and potentially how to rectify it.
             */
            string|null $message,
            /**
             * Unique identifier of the type of warning. Enables quick recognition and categorization of the issue.
             *
             * @var value-of<\Seam\Resources\Device\Warnings\WarningCode>|string|null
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
     * Indicates that a third-party subscription is required to enable additional device capabilities.
     */
    final class SubscriptionRequiredForAdditionalCapabilities extends
        \Seam\Resources\Device\Warnings
    {
        public static function from_json(
            mixed $json,
        ): SubscriptionRequiredForAdditionalCapabilities|null {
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
             * Date and time at which Seam created the warning.
             */
            string|null $created_at,
            /**
             * Detailed description of the warning. Provides insights into the issue and potentially how to rectify it.
             */
            string|null $message,
            /**
             * Unique identifier of the type of warning. Enables quick recognition and categorization of the issue.
             *
             * @var value-of<\Seam\Resources\Device\Warnings\WarningCode>|string|null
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
     * Indicates that the camera's account plan does not include cloud recording, so event media such as motion clips is unavailable.
     */
    final class CloudRecordingNotEnabled extends \Seam\Resources\Device\Warnings
    {
        public static function from_json(
            mixed $json,
        ): CloudRecordingNotEnabled|null {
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
             * Date and time at which Seam created the warning.
             */
            string|null $created_at,
            /**
             * Detailed description of the warning. Provides insights into the issue and potentially how to rectify it.
             */
            string|null $message,
            /**
             * Unique identifier of the type of warning. Enables quick recognition and categorization of the issue.
             *
             * @var value-of<\Seam\Resources\Device\Warnings\WarningCode>|string|null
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
        case PARTIAL_BACKUP_ACCESS_CODE_POOL = "partial_backup_access_code_pool";
        case MANY_ACTIVE_BACKUP_CODES = "many_active_backup_codes";
        case THIRD_PARTY_INTEGRATION_DETECTED = "third_party_integration_detected";
        case TTLOCK_LOCK_GATEWAY_UNLOCKING_NOT_ENABLED = "ttlock_lock_gateway_unlocking_not_enabled";
        case TTLOCK_WEAK_GATEWAY_SIGNAL = "ttlock_weak_gateway_signal";
        case POWER_SAVING_MODE = "power_saving_mode";
        case TEMPERATURE_THRESHOLD_EXCEEDED = "temperature_threshold_exceeded";
        case DEVICE_COMMUNICATION_DEGRADED = "device_communication_degraded";
        case SCHEDULED_MAINTENANCE_WINDOW = "scheduled_maintenance_window";
        case DEVICE_HAS_FLAKY_CONNECTION = "device_has_flaky_connection";
        case SALTO_KS_OFFICE_MODE = "salto_ks_office_mode";
        case SALTO_KS_PRIVACY_MODE = "salto_ks_privacy_mode";
        case PRIVACY_MODE = "privacy_mode";
        case SALTO_KS_SUBSCRIPTION_LIMIT_ALMOST_REACHED = "salto_ks_subscription_limit_almost_reached";
        case SALTO_KS_LOCK_ACCESS_CODE_SUPPORT_REMOVED = "salto_ks_lock_access_code_support_removed";
        case UNKNOWN_ISSUE_WITH_PHONE = "unknown_issue_with_phone";
        case LOCKLY_TIME_ZONE_NOT_CONFIGURED = "lockly_time_zone_not_configured";
        case ULTRALOQ_TIME_ZONE_UNKNOWN = "ultraloq_time_zone_unknown";
        case TIME_ZONE_UNKNOWN = "time_zone_unknown";
        case TIME_ZONE_MISMATCH = "time_zone_mismatch";
        case TWO_N_DEVICE_MISSING_TIMEZONE = "two_n_device_missing_timezone";
        case HUB_REQUIRED_FOR_ADDITIONAL_CAPABILITIES = "hub_required_for_additional_capabilities";
        case SERVICE_MODE = "service_mode";
        case WATER_NOT_CIRCULATING = "water_not_circulating";
        case PROVIDER_ISSUE = "provider_issue";
        case KEYNEST_UNSUPPORTED_LOCKER = "keynest_unsupported_locker";
        case ACCESSORY_KEYPAD_SETUP_REQUIRED = "accessory_keypad_setup_required";
        case ACCESSORY_KEYPAD_LOW_BATTERY = "accessory_keypad_low_battery";
        case BATTERY_REPLACEMENT_RECOMMENDED = "battery_replacement_recommended";
        case UNRELIABLE_ONLINE_STATUS = "unreliable_online_status";
        case MAX_ACCESS_CODES_REACHED = "max_access_codes_reached";
        case SUBSCRIPTION_REQUIRED_FOR_ADDITIONAL_CAPABILITIES = "subscription_required_for_additional_capabilities";
        case CLOUD_RECORDING_NOT_ENABLED = "cloud_recording_not_enabled";
    }
}
