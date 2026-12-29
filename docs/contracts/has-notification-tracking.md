---
title: "HasNotificationTracking contract"
type: note
created: 2026-12-03
updated: 2026-12-28
---

# HasNotificationTracking contract

Adds open-pixel and outbound-link rewrite to HTML bodies when
`notify.tracking` is enabled. Keeps tracking out of legacy HTTP controllers.

## Consumer

Wired on `Modules\Notify\Notifications\GenericNotification` so mail/HTML
channels can call `addTracking($html, $trackingId)` before render.

Full wiring rationale: [generic-notification-traits.md](generic-notification-traits.md).

See also: [../no-notification-tracking-controller.md](../wiki/reference/raccolta-funzionalita.md#no-notification-tracking-controller-7ab09dbf7d).
