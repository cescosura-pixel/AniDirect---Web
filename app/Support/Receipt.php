<?php

namespace App\Support;

/**
 * Builds the "transaction receipt" that is flashed to the session and shown by
 * resources/views/partials/transaction-ui.blade.php after an action succeeds.
 *
 * rows = [[label, value], ...]; link = ['label' => ..., 'url' => ...] (optional button).
 */
class Receipt
{
    public static function ok(string $title, string $message, array $rows = [], ?array $link = null): array
    {
        return ['tone' => 'ok', 'title' => $title, 'message' => $message, 'rows' => $rows, 'link' => $link];
    }
}
