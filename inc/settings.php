<?php
if (!defined('ABSPATH')) { exit; }

function atelier_default_rates(): array {
    return ['KES' => 1, 'USD' => 129.34, 'GBP' => 175.11, 'EUR' => 149.60];
}

function atelier_currency_rates(): array {
    $rates = atelier_default_rates();
    foreach (['USD', 'GBP', 'EUR'] as $currency) {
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
    return '2026-09-03';
}

function atelier_rate_date(): string {
    return atelier_sanitize_rate_date(get_theme_mod('atelier_rate_date', '2026-09-03'));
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

function atelier_customize(WP_Customize_Manager $customizer): void {
    $customizer->add_section('atelier_business_settings', ['title' => 'Atelïer settings', 'priority' => 160]);
    foreach (atelier_default_rates() as $currency => $default) {
        if ($currency === 'KES') { continue; }
        $key = 'atelier_rate_' . strtolower($currency);
        $customizer->add_setting($key, ['default' => $default, 'sanitize_callback' => 'atelier_sanitize_rate']);
        $customizer->add_control($key, ['section' => 'atelier_business_settings', 'label' => 'KES per 1 ' . $currency, 'type' => 'number', 'input_attrs' => ['step' => '0.01', 'min' => '0.01']]);
    }
    $customizer->add_setting('atelier_rate_date', ['default' => '2026-09-03', 'sanitize_callback' => 'atelier_sanitize_rate_date']);
    $customizer->add_control('atelier_rate_date', ['section' => 'atelier_business_settings', 'label' => 'Exchange-rate date', 'description' => 'Use YYYY-MM-DD. Rates are configurable planning rates, not a live currency feed.', 'type' => 'text']);
    foreach (atelier_social_networks() as $key => $name) {
        $setting = 'atelier_social_' . $key;
        $customizer->add_setting($setting, ['default' => '', 'sanitize_callback' => 'atelier_sanitize_social_url']);
        $customizer->add_control($setting, ['section' => 'atelier_business_settings', 'label' => $name . ' profile URL', 'description' => 'Leave blank until the studio has an approved public profile.', 'type' => 'url']);
    }
}
add_action('customize_register', 'atelier_customize');
