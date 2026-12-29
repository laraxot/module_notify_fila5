<?php

declare(strict_types=1);

namespace Modules\Notify\Contracts;

/**
 * Un destinatario che sa di quale gestore e'. Notify non conosce i modelli del progetto: il registro degli invii usa
 * questo id per mostrare ogni riga solo al suo gestore (`NotificationLogResource::getEloquentQuery()`).
 */
interface NotificationLogTenantContract
{
    public function getNotificationLogTenantId(): ?string;
}
