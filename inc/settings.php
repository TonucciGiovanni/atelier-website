<?php
if (!defined('ABSPATH')) { exit; }

function atelier_default_rates(): array {
    // Indicative CBK rates for 27 November 2026.
    return ['USD' => 130.14, 'GBP' => 170.82, 'EUR' => 142.89, 'ZAR' => 7.48];
}

function atelier_default_rate_date(): string {
    return '2026-11-27';
}

function atelier_currency_rates(): array {
    $rates = atelier_default_rates();
    if (atelier_rate_settings_need_refresh()) {
        return apply_filters('atelier_currency_rates', $rates);
    }
    foreach (array_keys($rates) as $currency) {
        $value = get_theme_mod('atelier_rate_' . strtolower($currency), $rates[$currency]);
        if (is_numeric($value) && (float) $value > 0 && is_finite((float) $value)) {
            $rates[$currency] = (float) $value;
        }
    }
    return apply_filters('atelier_currency_rates', $rates);
}

function atelier_sanitize_rate($value) {
    return is_numeric($value) && (float) $value > 0 && is_finite((float) $value) ? (float) $value : null;
}

function atelier_sanitize_rate_date($value): string {
    $value = sanitize_text_field($value);
    if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $value)) {
        $parts = explode('-', $value);
        if (checkdate((int) $parts[1], (int) $parts[2], (int) $parts[0])) {
            return $value;
        }
    }
    return atelier_default_rate_date();
}

function atelier_rate_settings_need_refresh(): bool {
    if (get_option('atelier_currency_snapshot') === atelier_default_rate_date()) {
        return false;
    }
    $date = get_theme_mod('atelier_rate_date', '');
    return !is_string($date) || $date !== atelier_sanitize_rate_date($date) || $date < atelier_default_rate_date();
}

function atelier_refresh_currency_settings(): void {
    if (!current_user_can('manage_options') || get_option('atelier_currency_snapshot') === atelier_default_rate_date()) {
        return;
    }
    if (atelier_rate_settings_need_refresh()) {
        foreach (atelier_default_rates() as $currency => $rate) {
            set_theme_mod('atelier_rate_' . strtolower($currency), $rate);
        }
        set_theme_mod('atelier_rate_date', atelier_default_rate_date());
    }
    update_option('atelier_currency_snapshot', atelier_default_rate_date(), false);
}
add_action('admin_init', 'atelier_refresh_currency_settings');

function atelier_rate_date(): string {
    if (atelier_rate_settings_need_refresh()) {
        return atelier_default_rate_date();
    }
    return atelier_sanitize_rate_date(get_theme_mod('atelier_rate_date', atelier_default_rate_date()));
}

function atelier_social_networks(): array {
    return [
        'linkedin' => 'LinkedIn',
        'instagram' => 'Instagram',
        'github' => 'GitHub',
        'behance' => 'Behance',
    ];
}

function atelier_sanitize_social_url($value): string {
    return esc_url_raw($value, ['https', 'http']);
}

function atelier_social_default_url(string $key): string {
    return $key === 'instagram' ? 'https://www.instagram.com/volt_nova/' : '';
}

function atelier_social_url(string $key): string {
    $default = atelier_social_default_url($key);
    if ($key === 'instagram' && get_option('atelier_instagram_profile_version') !== '1') {
        return $default;
    }
    return atelier_sanitize_social_url(get_theme_mod('atelier_social_' . $key, $default));
}

function atelier_initialize_instagram_profile(): void {
    if (!current_user_can('manage_options') || get_option('atelier_instagram_profile_version') === '1') {
        return;
    }
    set_theme_mod('atelier_social_instagram', atelier_social_default_url('instagram'));
    update_option('atelier_instagram_profile_version', '1', false);
}
add_action('admin_init', 'atelier_initialize_instagram_profile');

function atelier_customize(WP_Customize_Manager $customizer): void {
    $customizer->add_section('atelier_business_settings', ['title' => 'Nusiq settings', 'priority' => 160]);
    foreach (atelier_default_rates() as $currency => $default) {
        $key = 'atelier_rate_' . strtolower($currency);
        $customizer->add_setting($key, ['default' => $default, 'sanitize_callback' => 'atelier_sanitize_rate']);
        $customizer->add_control($key, ['section' => 'atelier_business_settings', 'label' => 'KES per 1 ' . $currency, 'type' => 'number', 'input_attrs' => ['step' => '0.01', 'min' => '0.01']]);
    }
    $customizer->add_setting('atelier_rate_date', ['default' => atelier_default_rate_date(), 'sanitize_callback' => 'atelier_sanitize_rate_date']);
    $customizer->add_control('atelier_rate_date', ['section' => 'atelier_business_settings', 'label' => 'Exchange-rate date', 'description' => 'Use YYYY-MM-DD. Rates are configurable planning rates, not a live currency feed.', 'type' => 'text']);
    foreach (atelier_social_networks() as $key => $name) {
        $setting = 'atelier_social_' . $key;
        $customizer->add_setting($setting, ['default' => atelier_social_default_url($key), 'sanitize_callback' => 'atelier_sanitize_social_url']);
        $customizer->add_control($setting, ['section' => 'atelier_business_settings', 'label' => $name . ' profile URL', 'description' => 'Use an approved public profile URL. Leave blank to hide it.', 'type' => 'url']);
    }
}
add_action('customize_register', 'atelier_customize');

