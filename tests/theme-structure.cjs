const assert = require('node:assert/strict');
const fs = require('node:fs');
const path = require('node:path');

const root = path.join(__dirname, '..');
const read = file => fs.readFileSync(path.join(root, file), 'utf8');
const files = [];
function walk(dir) {
  for (const entry of fs.readdirSync(path.join(root, dir), {withFileTypes:true})) {
    const name = path.join(dir, entry.name);
    if (entry.isDirectory() && entry.name !== '.git') walk(name);
    else if (entry.isFile() && entry.name.endsWith('.php')) files.push(name);
  }
}
walk('');
const all = files.map(read).join('\n');

for (const route of ['about','services','process','work','start-a-project','contact','insights','privacy','cookies','terms']) {
  assert(fs.existsSync(path.join(root, `page-${route}.php`)), `Missing route ${route}`);
  assert(read('functions.php').includes(`'${route}' =>`), `Missing page provisioning for ${route}`);
}
console.log('PASS  Core page templates and provisioning');

for (const m of all.matchAll(/get_template_part\('([^']+)'/g)) {
  assert(fs.existsSync(path.join(root,m[1]+'.php')), `Missing template ${m[1]}`);
}
for (const m of all.matchAll(/require_once get_template_directory\(\) \. '([^']+)'/g)) {
  assert(fs.existsSync(path.join(root,m[1])), `Missing include ${m[1]}`);
}
console.log('PASS  Theme template and include references');

for (const image of ['studio-hero.webp','service-design.webp','service-build.webp','service-grow.webp','studio-share.jpg']) {
  assert(fs.statSync(path.join(root,'assets','images',image)).size>0, `Missing asset ${image}`);
}
assert(/\.hero\{\s*background:[^;]+studio-hero\.webp/.test(read('assets/css/theme.css')));
console.log('PASS  Local editorial images and hero asset');

const groups=read('inc/content.php');
for (const service of ['Web Design','Website Redesign','Web Development','E-commerce','Mobile App Development','SEO','Marketing']) {
  assert(groups.includes(`'${service}'`));
}
console.log('PASS  All seven original services');

for (const form of ['page-start-a-project.php','page-contact.php']) {
  const s=read(form);
  for (const name of ['name','email','message','consent','form_started','website']) assert(s.includes(`name="${name}"`),`${form} missing ${name}`);
  assert(s.includes("wp_nonce_field('atelier_inquiry', 'atelier_nonce')"));
  assert(s.includes('data-project-form') && s.includes('data-project-submit'));
  assert(s.includes('template-parts/inquiry-feedback'));
}
const handler=read('inc/inquiries.php');
for (const marker of ['wp_verify_nonce','wp_insert_post','wp_mail(','_atelier_consent','_atelier_inquiry_kind','set_transient']) assert(handler.includes(marker));
assert(read('page-contact.php').includes('name="inquiry_kind" value="contact"'));
console.log('PASS  Both forms share required fields, feedback and private enquiry handling');

const estimatorTemplate = read('template-parts/estimator.php');
assert(estimatorTemplate.includes("['USD' => 'US Dollar', 'GBP' => 'British Pound', 'EUR' => 'Euro', 'ZAR' => 'South African Rand']"));
assert(estimatorTemplate.includes('data-currency-label=') && estimatorTemplate.includes('aria-label='));
assert(read('assets/css/theme.css').includes('content: attr(data-currency-label)'));
assert(read('page-start-a-project.php').includes('value="ZAR">ZAR</option>'));
assert(!read('page-start-a-project.php').includes('value="KES"'));
assert(!read('template-parts/estimator.php').includes("'KES'"));
assert(handler.includes("'ZAR',") && !handler.includes("'KES',"));
assert(read('inc/settings.php').includes("'ZAR' => 7.48") && read('inc/settings.php').includes("'2026-11-27'"));
assert(read('inc/settings.php').includes('atelier_refresh_currency_settings'));
assert(read('template-parts/estimator.php').includes('atelier_rate_date()'));
assert(read('functions.php').includes('atelier_currency_rates()'));
assert(read('inc/settings.php').includes('customize_register'));
assert(read('front-page.php').includes('template-parts/faq'));
assert(read('page-start-a-project.php').includes('template-parts/faq'));
assert(read('template-parts/faq.php').includes('<details'));
console.log('PASS  Currency settings and FAQ integration');

assert(read('header.php').includes('href="#main-content"'));
assert(read('template-parts/work.php').includes('Illustrative image'));
assert(read('template-parts/work.php').includes('atelier_project_classification'));
assert(!/\bNairobi\b|\bKenya\b/i.test(all),'Location-specific copy found');
assert(!all.includes('—'),'Em dash found in PHP templates or copy');
assert(read('functions.php').includes("ATELIER_VERSION', '0.2.5'"));
assert(read('style.css').includes('Version: 0.2.5'));
console.log('PASS  Location-neutral copy, portfolio transparency, accessibility and version');

assert(read('header.php').includes('aria-label="Nusiq home"'));
assert(read('header.php').includes('class="wordmark-name">Nusiq'));
assert(read('header.php').includes('template-parts/brandmark'));
const mark = read('template-parts/brandmark.php');
assert.equal((mark.match(/class="ripple-ring ripple-ring-/g)||[]).length,3);
assert(mark.includes('class="ripple-dot"'));
assert(fs.existsSync(path.join(root,'assets/images/nusiq-ripple.svg')));
const css = read('assets/css/theme.css');
assert(css.includes('nusiq-ripple') && css.includes(':hover,:focus-visible') && css.includes('prefers-reduced-motion:reduce'));
assert(css.includes('animation: nusiq-ripple 2400ms ease-in-out infinite'));
assert(css.includes('animation: nusiq-core-pulse 2400ms ease-in-out infinite'));
assert(css.includes('animation-delay: 80ms') && css.includes('animation-delay: 320ms') && css.includes('animation-delay: 560ms'));
assert(read('functions.php').includes("update_option('blogname', 'Nusiq')"));
assert(read('style.css').includes('Theme Name: Nusiq Studio'));
assert(read('inc/seo.php').includes('content="Nusiq"'));
console.log('PASS  Nusiq branding, animated ripple mark, favicon and compatible title update');
assert(read('inc/settings.php').includes('https://www.instagram.com/volt_nova/'));
assert(read('footer.php').includes('template-parts/social'));
assert(read('template-parts/social.php').includes('atelier_social_url($key)'));
assert(read('page-contact.php').includes("atelier_social_url('instagram')"));
assert(read('page-contact.php').includes('Connect on Instagram'));
assert(read('template-parts/social.php').includes('target="_blank"'));
console.log('PASS  Shared, configurable Instagram profile in footer and Contact');
console.log('Nine theme structure checks passed.');

