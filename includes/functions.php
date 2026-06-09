<?php
declare(strict_types=1);

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function redirect(string $path): void
{
    header('Location: ' . BASE_URL . $path);
    exit;
}

function setFlash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function getFlash(): ?array
{
    if (!empty($_SESSION['flash'])) {
        $f = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $f;
    }
    return null;
}

function renderFlash(): string
{
    $f = getFlash();
    if (!$f) return '';
    $icon = $f['type'] === 'success' ? '✓' : ($f['type'] === 'error' ? '✕' : 'ℹ');
    return sprintf(
        '<div class="alert alert-%s"><span class="alert-icon">%s</span>%s</div>',
        e($f['type']), $icon, e($f['message'])
    );
}

function formatPrice(float $price): string
{
    if ($price <= 0) return 'Бесплатно';
    return number_format($price, 0, '.', ' ') . ' ₽';
}

function levelLabel(string $level): string
{
    return match($level) {
        'beginner'     => 'Начальный',
        'intermediate' => 'Средний',
        'advanced'     => 'Продвинутый',
        default        => $level,
    };
}

function courseStatusLabel(string $status): string
{
    return match($status) {
        'active' => 'Активен',
        'closed' => 'Закрыт',
        'draft'  => 'Черновик',
        default  => $status,
    };
}

function requestStatusLabel(string $status): string
{
    return match($status) {
        'new'        => 'Новая',
        'processing' => 'В работе',
        'completed'  => 'Завершена',
        default      => $status,
    };
}

function timeAgo(string $datetime): string
{
    $diff = time() - strtotime($datetime);
    if ($diff < 60)     return 'только что';
    if ($diff < 3600)   return floor($diff / 60) . ' мин. назад';
    if ($diff < 86400)  return floor($diff / 3600) . ' ч. назад';
    if ($diff < 604800) return floor($diff / 86400) . ' дн. назад';
    return date('d.m.Y', strtotime($datetime));
}

function formatDate(string $datetime, bool $withTime = false): string
{
    $fmt = $withTime ? 'd.m.Y H:i' : 'd.m.Y';
    return date($fmt, strtotime($datetime));
}

function slugify(string $text): string
{
    $ru = ['а','б','в','г','д','е','ё','ж','з','и','й','к','л','м','н','о','п',
           'р','с','т','у','ф','х','ц','ч','ш','щ','ъ','ы','ь','э','ю','я',
           'А','Б','В','Г','Д','Е','Ё','Ж','З','И','Й','К','Л','М','Н','О','П',
           'Р','С','Т','У','Ф','Х','Ц','Ч','Ш','Щ','Ъ','Ы','Ь','Э','Ю','Я',' '];
    $en = ['a','b','v','g','d','e','yo','zh','z','i','j','k','l','m','n','o','p',
           'r','s','t','u','f','h','ts','ch','sh','sch','','y','','e','yu','ya',
           'a','b','v','g','d','e','yo','zh','z','i','j','k','l','m','n','o','p',
           'r','s','t','u','f','h','ts','ch','sh','sch','','y','','e','yu','ya','-'];
    $text = str_replace($ru, $en, $text);
    $text = strtolower($text);
    $text = preg_replace('/[^a-z0-9\-]+/', '-', $text);
    $text = trim($text, '-');
    return $text ?: 'course';
}

function uniqueSlug(PDO $db, string $base, int $excludeId = 0): string
{
    $slug  = slugify($base);
    $check = $db->prepare(
        "SELECT id FROM courses WHERE slug = ? AND id != ?"
    );
    $check->execute([$slug, $excludeId]);
    if (!$check->fetch()) return $slug;

    $i = 2;
    do {
        $candidate = $slug . '-' . $i++;
        $check->execute([$candidate, $excludeId]);
    } while ($check->fetch());
    return $candidate;
}

function paginate(int $total, int $perPage, int $current): array
{
    $pages = (int)ceil($total / $perPage);
    return [
        'total'   => $total,
        'pages'   => max(1, $pages),
        'current' => max(1, min($current, $pages)),
        'perPage' => $perPage,
        'offset'  => ($current - 1) * $perPage,
    ];
}
