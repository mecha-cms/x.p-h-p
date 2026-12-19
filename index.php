<?php namespace x\p_h_p;

use Hook;
use ParseError;
use const D, TEST;
use function _hit;
use function defined, is_file, ob_get_clean, ob_start, strpos;

function page__content($content) {
    if (!$content || false === strpos($content, '<?')) {
        return $content;
    }
    $type = $this->type();
    if (
        'PHP' !== $type &&
        'application/php' !== $type &&
        'application/x-httpd-php' !== $type &&
        'application/x-httpd-php-source' !== $type &&
        'application/x-php' !== $type &&
        'text/php' !== $type &&
        'text/x-php' !== $type
    ) {
        return $content;
    }
    ob_start();
    try {
        /*
         * `eval()` starts in PHP mode, as if the string were already inside a `<?php … ?>` block. A leading `<?=` or
         * `<?php` is therefore not seen as an opening tag; it is parsed as PHP code, where `<` followed by `?` is a
         * syntax error (`ParseError`). Prefixing the string with `?>` closes that implicit PHP mode, so the rest is
         * treated as inline HTML until the next `<?=` or `<?php` opening tag.
         */
        eval('?>' . $content);
    } catch (ParseError $e) {
        echo '<p aria-live="assertive" role="alert">' . $e . '</p>';
    }
    return "" !== ($s = ob_get_clean()) ? $s : null;
}

function page__description($description) {
    return _hit(page__content(...), [$description], $this);
}

function page__title($title) {
    return _hit(page__content(...), [$title], $this);
}

Hook::set('page.content', page__content(...), 2);
Hook::set('page.description', page__description(...), 2);
Hook::set('page.title', page__title(...), 2);

if (defined('TEST') && 'x.p-h-p' === TEST && is_file($test = __DIR__ . D . 'test.php')) {
    require $test;
}