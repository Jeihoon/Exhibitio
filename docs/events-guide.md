# Events guide

Use **Events** for scheduled talks, workshops, and tours. Set the WordPress timezone under **Settings → General** before entering a schedule.

## Create an event

1. Add a title, body or excerpt, featured image, optional subtitle, and event banner. Assign an **Event Category** to support filtering.
2. Set the start and end dates. For timed events enter both local times, with the end strictly after the start. For all-day events check **All-day event** and enter the first and last dates. The last day is inclusive. The editor rejects nonexistent or ambiguous times during daylight-saving transitions.
3. Enter venue, speaker name, speaker biography, and an optional speaker image.
4. Select **Free**, **General Admission**, or **Paid Admission**. When you enter a price, supply a three-letter currency code. Set registration to **Not Required**, **Open**, **Closed**, or **Sold Out**, and enter the registration URL when applicable.
5. Add comma-separated related exhibition and publication IDs. Preview the schedule, media, related records, and registration information before publishing.

## Lifecycle and registration

The schedule determines whether an event is upcoming, ongoing, or completed. Separately, event status controls whether it is **Scheduled**, **Postponed**, or **Canceled**. The automatic upcoming and past listings include scheduled events. Keep the individual detail page available if visitors need to see a postponement or cancellation. An open registration link is displayed only for a scheduled event that is upcoming or ongoing.

```text
[exhibitio_events heading="Upcoming tours" view="upcoming" filter="guided-tours" count="5"]
```

The Events archive has upcoming and past views. See [shortcode options](shortcodes-guide.md) for manual placement and [route migration](upgrade-guide.md) for canonical paths.
