# GrowSense AI Wireframes (Low-Fidelity)

These wireframes map your current Blade pages and can be used as a design blueprint before high-fidelity UI work.

## 1) Welcome Page (`resources/views/welcome.blade.php`)

### Desktop
```text
+----------------------------------------------------------------------------------+
| TOPBAR: [Logo] GrowSense AI                                [Login] [Register]   |
+----------------------------------------------------------------------------------+
| LEFT PANEL (Hero Copy)                       | RIGHT PANEL (Visual / Preview)    |
|----------------------------------------------|-----------------------------------|
| [Eyebrow] Hydroponic AI                      | [Showcase image / contextual card] |
| Big headline                                 | [Optional system snapshot]         |
| Supporting paragraph                         |                                     |
| [Primary CTA: Start / Enter Workspace]       |                                     |
| [Secondary CTA]                              |                                     |
|                                              |                                     |
| Stats Row: [Metric] [Metric] [Metric]        |                                     |
+----------------------------------------------------------------------------------+
```

### Mobile
```text
+----------------------------------------------+
| [Logo] GrowSense AI          [Login/Register] |
+----------------------------------------------+
| Hero Headline                                 |
| Supporting Copy                               |
| [Primary CTA full-width]                      |
| [Secondary CTA full-width]                    |
| Stats stack                                   |
| Visual block                                  |
+----------------------------------------------+
```

---

## 2) Dashboard Page (`resources/views/dashboard.blade.php`)

### Desktop
```text
+------------------------------------------------------------------------------------------------+
| HEADER: Analytics Dashboard                    [Range Select] [Run AI Forecast]                |
+------------------------------------------------------------------------------------------------+
| KPI CARDS: [Total Batches] [Active] [Alerts] [Uptime]                                          |
+------------------------------------------------------------------------------------------------+
| Project Analytics (wide)                           | Project Progress (gauge)                   |
| - Greeting                                         | - Cycle percent                             |
| - Weekly bar chart                                 | - Health bullets                            |
| - Nutrient range slider                            |                                             |
+----------------------------------------------------+--------------------------------------------+
| Reminders (today list)                                                                      |
+------------------------------------------------------------------------------------------------+
| Team Collaboration | Quick Actions | Account Snapshot                                        |
+------------------------------------------------------------------------------------------------+
```

### Mobile
```text
+----------------------------------------------+
| Header + range + action button               |
+----------------------------------------------+
| KPI grid (2x2)                               |
+----------------------------------------------+
| Project Analytics card                        |
+----------------------------------------------+
| Project Progress card                         |
+----------------------------------------------+
| Reminders card                                |
+----------------------------------------------+
| Team / Quick Actions / Account (stacked)      |
+----------------------------------------------+
```

---

## 3) Monitor Page (`resources/views/monitor.blade.php`)

### Desktop
```text
+------------------------------------------------------------------------------------------------+
| HEADER: Lettuce Monitor Station       [Records] [Last Update] [Active Plant]                  |
+------------------------------------------------------------------------------------------------+
| Feedback bar (success/error)                                                               |
+------------------------------------------------------------------------------------------------+
| KPI: [Active Age] [Harvest ETA] [Enrolled Sets] [Alert Summary]                              |
+------------------------------------------------------------------------------------------------+
| Live Lettuce Condition (wide)                       | Alerts + Stage Breakdown                  |
| - Sensor metrics (Temp/Humidity/pH/TDS)             | - Active notifications                    |
| - 7-day trend bars                                  | - Stage progress bars                     |
| - Health score ring + prediction                    |                                           |
+-----------------------------------------------------+------------------------------------------+
| AI Guidance + Suggested Tasks + Actions                                                     |
+------------------------------------------------------------------------------------------------+
| Enrollment Form                                 | Enrolled Plant Sets List                   |
| - Plant label                                   | - Set card w/ status                       |
| - Days planted                                  | - Set Active / Remove                       |
| - Enroll button                                 |                                           |
+-------------------------------------------------+--------------------------------------------+
```

### Mobile
```text
+----------------------------------------------+
| Header chips                                  |
| Feedback                                      |
| KPI cards (stack/grid)                        |
| Live condition card                            |
| Alerts card                                    |
| AI guidance card                               |
| Enrollment form                                |
| Enrolled sets list                             |
+----------------------------------------------+
```

---

## 4) Profile Page (`resources/views/profile.blade.php`)

### Desktop
```text
+------------------------------------------------------------------------------------------------+
| HEADER: Profile Workspace                                                                      |
+------------------------------------------------------------------------------------------------+
| Account Summary (wide)                              | Profile Photo Card                        |
| - Avatar                                             | - Large photo / initials                  |
| - Welcome text                                       | - Name + email                            |
| - Provider / Email status / Member since            | - Photo note                               |
| - Action buttons (AI Lab / Monitor)                 |                                             |
+-----------------------------------------------------+------------------------------------------+
| Profile Information Form                             | Update Password Form                      |
| - Name, Email, Profile Photo URL                     | - Current, New, Confirm                   |
+-----------------------------------------------------+------------------------------------------+
| Delete Account (full width danger panel)                                                     |
+------------------------------------------------------------------------------------------------+
```

### Mobile
```text
+----------------------------------------------+
| Profile workspace title                        |
| Summary card (avatar + text + meta stacked)   |
| Profile photo card                             |
| Profile info form                              |
| Password form                                  |
| Delete account panel                            |
+----------------------------------------------+
```

---

## 5) Global Modal (`resources/views/components/modal.blade.php`)

### Shared Modal Pattern
```text
+-------------------- viewport -------------------+
| dim overlay                                     |
|    +----------------------------------------+   |
|    | modal panel                             |   |
|    | - title/content slot                    |   |
|    | - actions (save/cancel/delete)          |   |
|    +----------------------------------------+   |
| Esc / backdrop click closes modal               |
+------------------------------------------------+
```

---

## Sidebar + Mobile Drawer (Global Layout)

Used across authenticated pages (`resources/views/livewire/layout/navigation.blade.php`):

```text
Desktop Sidebar:
[Logo]
Main Menu
- Dashboard
- AI Lab
- Monitor
- Profile
Model Status
[Avatar + Name + Email]
[Logout]

Mobile Drawer:
[Avatar + Name + Email]
- Dashboard
- AI Lab
- Monitor
- Profile
[Logout]
```

---

## Next Upgrade (Optional)

If you want, next I can generate:
1. A high-fidelity wireframe version in HTML (`resources/views/wireframe.blade.php`),
2. A clickable flow map (page-to-page navigation),
3. A component inventory (buttons, cards, forms, states).