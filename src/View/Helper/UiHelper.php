<?php
declare(strict_types=1);

namespace App\View\Helper;

use Cake\View\Helper;

/**
 * Tailwind class sets for the UI primitives, ported from sandbox-rails-hotwire
 * (itself adapted from the shadcn/ui components of sandbox-nextjs). There is
 * no tailwind-merge here, so callers add only classes that do not conflict
 * with these (pick a variant/size instead).
 *
 * @extends \Cake\View\Helper<\App\View\AppView>
 */
class UiHelper extends Helper
{
    private const BUTTON_BASE = 'inline-flex shrink-0 items-center rounded-lg border border-transparent '
        . 'bg-clip-padding font-medium whitespace-nowrap transition-all outline-none select-none '
        . 'focus-visible:border-ring focus-visible:ring-3 focus-visible:ring-ring/50 active:translate-y-px '
        . 'disabled:pointer-events-none disabled:opacity-50 [&_svg]:pointer-events-none [&_svg]:shrink-0';

    private const BUTTON_VARIANTS = [
        'default' => 'bg-primary text-primary-foreground hover:bg-primary/80',
        'outline' => 'border-border bg-background hover:bg-muted hover:text-foreground',
        'ghost' => 'hover:bg-muted hover:text-foreground',
        'destructive' => 'bg-destructive/10 text-destructive hover:bg-destructive/20 '
            . 'focus-visible:border-destructive/40 focus-visible:ring-destructive/20',
        'destructive_outline' => 'border-border bg-background text-destructive hover:bg-destructive/10',
    ];

    // Sizes also set the horizontal alignment.
    private const BUTTON_SIZES = [
        'default' => 'h-8 justify-center gap-2 px-2.5 text-sm',
        'form' => 'h-9 justify-center gap-2 px-3 text-xs',
        'icon' => 'size-8 justify-center',
    ];

    private const FIELD_CLASSES = 'w-full min-w-0 rounded-lg border border-input bg-transparent px-2.5 text-sm '
        . 'font-normal text-foreground transition-colors outline-none placeholder:text-muted-foreground '
        . 'focus-visible:border-ring focus-visible:ring-3 focus-visible:ring-ring/50 '
        . 'aria-invalid:border-destructive aria-invalid:ring-3 aria-invalid:ring-destructive/20';

    private const CARD_CLASSES = 'flex flex-col overflow-hidden bg-card text-sm text-card-foreground shadow-sm '
        . 'ring-1 ring-foreground/5';

    // lucide icons (ISC License, https://lucide.dev), stroke paths only.
    private const ICONS = [
        'arrow_left' => '<path d="m12 19-7-7 7-7"/><path d="M19 12H5"/>',
        'check' => '<path d="M20 6 9 17l-5-5"/>',
        'chevron_down' => '<path d="m6 9 6 6 6-6"/>',
        'circle_alert' => '<circle cx="12" cy="12" r="10"/><line x1="12" x2="12" y1="8" y2="12"/>'
            . '<line x1="12" x2="12.01" y1="16" y2="16"/>',
        'list_todo' => '<rect x="3" y="5" width="6" height="6" rx="1"/><path d="m3 17 2 2 4-4"/>'
            . '<path d="M13 6h8"/><path d="M13 12h8"/><path d="M13 18h8"/>',
        'plus' => '<path d="M5 12h14"/><path d="M12 5v14"/>',
        'trash' => '<path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/>'
            . '<path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/>'
            . '<line x1="10" x2="10" y1="11" y2="17"/><line x1="14" x2="14" y1="11" y2="17"/>',
    ];

    /**
     * @param string $variant One of BUTTON_VARIANTS.
     * @param string $size One of BUTTON_SIZES.
     * @param string|null $extra Additional, non-conflicting classes.
     * @return string
     */
    public function buttonClasses(string $variant = 'default', string $size = 'default', ?string $extra = null): string
    {
        return self::classNames(self::BUTTON_BASE, self::BUTTON_VARIANTS[$variant], self::BUTTON_SIZES[$size], $extra);
    }

    /**
     * @param string|null $extra Additional, non-conflicting classes.
     * @return string
     */
    public function fieldClasses(?string $extra = null): string
    {
        return self::classNames(self::FIELD_CLASSES, $extra);
    }

    /**
     * @param string|null $extra Additional, non-conflicting classes.
     * @return string
     */
    public function cardClasses(?string $extra = null): string
    {
        return self::classNames(self::CARD_CLASSES, $extra);
    }

    /**
     * Page container classes: the wide variant for lists, the narrow one for forms and details.
     *
     * @param bool $narrow Whether to use the narrow container.
     * @return string
     */
    public function pageClasses(bool $narrow = false): string
    {
        return self::classNames(
            'mx-auto w-full pt-10 pb-6 max-md:px-4 max-md:pt-7',
            $narrow ? 'max-w-[870px] px-6' : 'max-w-[1120px] px-6 md:px-[42px]',
        );
    }

    /**
     * Inline SVG icon. ICONS holds trusted constants only.
     *
     * @param string $name Icon name (key of ICONS).
     * @param int $size Width and height in pixels.
     * @param int $strokeWidth SVG stroke width.
     * @param string|null $class CSS classes.
     * @return string
     */
    public function icon(string $name, int $size = 16, int $strokeWidth = 2, ?string $class = null): string
    {
        $classAttribute = $class === null ? '' : sprintf(' class="%s"', h($class));

        return sprintf(
            '<svg xmlns="http://www.w3.org/2000/svg" width="%1$d" height="%1$d" viewBox="0 0 24 24" fill="none" '
            . 'stroke="currentColor" stroke-width="%2$d" stroke-linecap="round" stroke-linejoin="round" '
            . 'aria-hidden="true"%3$s>%4$s</svg>',
            $size,
            $strokeWidth,
            $classAttribute,
            self::ICONS[$name],
        );
    }

    /**
     * Joins the non-empty class strings with spaces.
     *
     * @param string|null ...$classes Class strings.
     * @return string
     */
    public static function classNames(?string ...$classes): string
    {
        return implode(' ', array_filter($classes, fn(?string $class): bool => $class !== null && $class !== ''));
    }
}
