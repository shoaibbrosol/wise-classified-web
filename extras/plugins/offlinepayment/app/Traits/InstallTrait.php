<?php

namespace extras\plugins\offlinepayment\app\Traits;

use App\Models\PaymentMethod;

trait InstallTrait
{
    /**
     * Get plugin options.
     *
     * @return array
     */
    public static function getOptions(): array
    {
        $options = [];

        $paymentMethod = PaymentMethod::active()->where('name', 'offlinepayment')->first();
        if (!empty($paymentMethod)) {
            $options[] = (object)[
                'name'     => mb_ucfirst(trans('admin.settings')),
                'url'      => admin_url('payment_methods/' . $paymentMethod->id . '/edit'),
                'btnClass' => 'btn-info',
            ];
        }

        return $options;
    }

    /**
     * Check if the plugin is installed.
     *
     * @return bool
     */
    public static function installed(): bool
    {
        $cacheExpiration = 86400; // Cache for 1 day (60 * 60 * 24)

        return cache()->remember('plugins_installed', $cacheExpiration, function () {
            $paymentMethod = PaymentMethod::active()->where('name', 'offlinepayment')->first();
            return !empty($paymentMethod);
        });
    }

    /**
     * Install the plugin.
     *
     * @return bool
     */
    public static function install(): bool
    {
        // Remove any existing plugin data
        self::uninstall();

        // Plugin data
        $data = [
            'id'                => 2, // Ensure this ID doesn't conflict with existing methods
            'name'              => 'offlinepayment',
            'display_name'      => 'Offline Payment',
            'description'       => 'Manual offline payment gateway for your transactions.',
            'has_ccbox'         => 0,
            'is_compatible_api' => 0,
            'countries'         => null,
            'lft'               => 0,
            'rgt'               => 0,
            'depth'             => 1,
            'active'            => 1,
        ];

        try {
            // Insert plugin data
            $paymentMethod = PaymentMethod::create($data);
            return !empty($paymentMethod);
        } catch (\Throwable $e) {
            return false;
        }
    }

    /**
     * Uninstall the plugin.
     *
     * @return bool
     */
    public static function uninstall(): bool
    {
        try {
            cache()->forget('plugins_installed');
        } catch (\Throwable $e) {
            // Ignore cache errors
        }

        $paymentMethod = PaymentMethod::where('name', 'offlinepayment')->first();
        if (!empty($paymentMethod)) {
            return $paymentMethod->delete();
        }

        return false;
    }
}
