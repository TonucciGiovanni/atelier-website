<?php
$icons = [
    'linkedin' => '<path d="M5 8v11M5 5v.01M10 19V8m0 5a4 4 0 0 1 8 0v6" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" fill="none"/>',
    'instagram' => '<rect x="3" y="3" width="18" height="18" rx="5" fill="none" stroke="currentColor" stroke-width="2"/><circle cx="12" cy="12" r="4" fill="none" stroke="currentColor" stroke-width="2"/><circle cx="17.5" cy="6.5" r="1.3" fill="currentColor"/>',
    'github' => '<path d="M12 2a10 10 0 0 0-3.2 19.5c.5.1.7-.2.7-.5v-1.9c-2.8.6-3.4-1.2-3.4-1.2-.5-1.2-1.1-1.5-1.1-1.5-.9-.6.1-.6.1-.6 1 .1 1.5 1 1.5 1 .9 1.5 2.4 1.1 2.9.8.1-.7.4-1.1.7-1.4-2.2-.2-4.6-1.1-4.6-4.9 0-1.1.4-2 1-2.7-.1-.2-.4-1.3.1-2.7 0 0 .8-.3 2.7 1a9.3 9.3 0 0 1 5 0c1.9-1.3 2.7-1 2.7-1 .5 1.4.2 2.5.1 2.7.6.7 1 1.6 1 2.7 0 3.8-2.4 4.7-4.7 4.9.4.3.7.9.7 1.8V21c0 .3.2.6.7.5A10 10 0 0 0 12 2Z" fill="currentColor"/>',
    'behance' => '<path d="M3.5 5h5c2.5 0 3.9 1.2 3.9 3.2 0 1.3-.7 2.3-1.7 2.8 1.6.4 2.5 1.6 2.5 3.2 0 2.7-2.2 4-4.5 4H3.5V5Zm2.4 2v3.2h2.4c1.1 0 1.7-.6 1.7-1.6 0-1-.6-1.6-1.8-1.6H5.9Zm0 5.1v4.1h2.7c1.3 0 2.1-.7 2.1-2s-.8-2.1-2.1-2.1H5.9ZM15 5h6v1.6h-6V5Zm7.1 9.2h-6c.1 1.5.8 2.3 2.2 2.3 1 0 1.6-.5 1.9-1h1.9c-.6 2-2.1 3-3.9 3-2.6 0-4.3-1.8-4.3-4.5s1.7-4.5 4.3-4.5c2.8 0 4 2.3 3.9 4.7Zm-6-1.5h3.8c-.2-1.1-.7-1.6-1.8-1.6-1.2 0-1.9.7-2 1.6Z" fill="currentColor"/>',
];
$links = [];
foreach (atelier_social_networks() as $key => $name) {
    $url = atelier_social_url($key);
    if ($url !== '') { $links[$key] = ['url' => $url, 'name' => $name]; }
}
if (!$links) { return; }
?>
<nav class="social-links" aria-label="Nusiq social profiles">
  <?php foreach ($links as $key => $link): ?>
    <a href="<?php echo esc_url($link['url']); ?>" aria-label="<?php echo esc_attr($link['name'] . ' (opens in a new tab)'); ?>" title="<?php echo esc_attr($link['name']); ?>" target="_blank" rel="noopener noreferrer"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><?php echo $icons[$key]; ?></svg></a>
  <?php endforeach; ?>
</nav>

