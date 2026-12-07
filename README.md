# Typo3 Extension :: eventplanner
With this small event planner the frontend users can register for certain parts of an event. For example, you can coordinate who will help at the grill and who will help at the bar.

## Change log

> Not every version listed here has been released. Especially during larger restructurings, intermediate steps are listed as versions of their own, so that it stays clear how the finally released state was reached.

* 5.2.1 :: FIX: With a limited number of votes per user, the button "I'm in" was only shown for some of the options.
* 5.2.0 :: ADD: **Breaking change for own templates:** Registering and deregistering now works without reloading the page (AJAX). Without JavaScript the page reloads as before. Several event planner plugins on one page now work independently of each other. If you use own templates, take over the new partial `Event.html`, the changed `Event/Register.html` and the new `AjaxConnect/Event.html`: the forms now send `placeOfWork` and `ceUid`, and the template variables `registerActive` and `userIsRegisteredIn` were replaced by `canRegister` and `canDeregister`.
* 5.1.4 :: FIX: The backend field "Maximum votes" is now called "Maximum votes per user" and has a help text, so it is clear that the limit applies to each frontend user.
* 5.1.3 :: MTN: Uniform license headers in all files. README restructured (installation, configuration, plugin, using) and updated for TYPO3 14.3.
* 5.1.2 :: FIX: Translations cleaned up: the plugin name and description are shown again in an English backend, typos fixed (e.g. "Veranstaltungsplaner", "unlimited"), English texts unified ("Registration deadline", "Unfortunately I can't make it", "0 = unlimited"), German labels gender-neutral ("Verantwortliche Person", "Teilnehmende"). The labels of the records are now in `locallang_db.xlf` (the old `locallang_csh_*.xlf` files are no longer used).
* 5.1.1 :: MTN: The file ext_emconf.php was removed; all package metadata (title, version, dependencies) is now only in composer.json (possible since TYPO3 14.2).
* 5.1.0 :: UPD: **Breaking change:** The TypoScript is now delivered as a site set (`cylancer/eventplanner`) instead of a static template. After the update, activate the set in your site and remove the static template from your template record. The old constants (template paths, storage PID) were removed; they had no effect before (wrong constant names). Own template paths are now site settings.
* 5.0.4 :: FIX: Frontend template cleaned up for TYPO3 14.3: error messages are shown correctly and the event is hidden when there is an error (not logged in, event not found). The inline jQuery code was removed (it had no effect). New: double-click protection, all buttons of the plugin are disabled after one click (no jQuery needed). The line "Registration deadline" is only shown if a deadline is set.
* 5.0.3 :: FIX: The server now checks the registration rules itself (registration deadline, maximum participants, maximum votes, option belongs to the selected event); before, only the buttons were hidden. Registration is now possible until the end of the deadline day (before: until 0:00 of that day). Visitors who are not logged in get a hint instead of an error. PHP code modernized (strict types, dependency injection, null safety).
* 5.0.2 :: CLN: TCA, FlexForm and database schema cleaned up for TYPO3 14.3. Workspace and translation support of the event records was removed (it was never used). The database analysis offers to remove the obsolete columns (`t3ver_*`, `sys_language_uid`, `l10n_*`, `categories`).
* 5.0.1 :: FIX: Plugin registration adapted to the TYPO3 14.3 API (the plugin settings are shown in an own "Settings" tab).
* 5.0.0 :: UPD: **Breaking change:** Upgrade to TYPO3 14.3 (TYPO3 13 is no longer supported). Package metadata (title, version, dependencies) now in composer.json, the empty ext_tables.php was removed.

<details>
<summary>Older versions (before 5.0.0)</summary>

* 4.0.1 :: UPD: Update (cleaning) TCA configuration
* 4.0.0 :: UPD: Upgrade to TYPO3 13
* 3.0.0 :: UPD: Upgrade to TYPO3 12
* 2.2.4 :: FIX: Remove useless evaluation class
* 2.2.3 :: FIX: Small fixes: backend validations / missing title added / unnecessary outputs removed
* 2.2.2 :: FIX: Small validate fix.
* 2.2.1 :: FIX: Small UI fixes.
* 2.2.0 :: ADD: You can do hidden votes. You can limit the vote per user.
* 2.1.1 :: RMV: Remove the redundant event name: it is better you use the headline for the front end.
* 2.1.0 :: FIX: Fix the plugin configuration / registration
* 2.0.8 :: FIX: Change the max members translation.
* 2.0.7 :: FIX: Make maximal members field visible.

</details>

## Requirements

* TYPO3 14.3
* PHP 8.2 or newer

## Limitations

* This extension is only usable for logged in frontend users. Visitors who are not logged in only see a hint. It is best to show the plugin (or the page) only to logged in users.
* Without JavaScript every click on a button reloads the page.
* The page does not update itself: registrations of other users appear after your next click or after reloading the page.

## Installation

You can install the extension via the extensions module or via composer.json (package name `cylancer/eventplanner`).

Then update the database schema (Admin Tools > Maintenance > Analyze Database Structure) and flush all caches.

### Activate the site set

The TypoScript of the plugin is delivered as a site set. Open **Site Management > Sites**, edit your site and add the set **"Event planner"** (`cylancer/eventplanner`) in the tab **Sets**.

If you have used an older version (before 5.1.0) that was included with the static template: remove the static template "Event Planner" from your template record after you activated the set.

## Configuration

### Pages and folder

I always do it this way: I create a page and a folder under it. The folder contains the data, the page contains the frontend plugin.

![My favorite folder structure.](./Documentation/images/screen-folderStructure.png "My favorite folder structure.")

### The event record

In the data folder you create a record of the type "Event plan / survey" (List module > select the data folder > press the plus button).

![Create the event plan data record.](./Documentation/images/screen-createEventPlan.png "Create the event plan data record.")

Fill the record:

| Field | Meaning |
|---|---|
| Event plan / survey | The name of the event or survey (backend only, use the headline of the content element for the frontend). |
| Description | Text that is shown above the options. |
| Registration deadline | Optional. Users can register and deregister until the end of this day. Without a deadline there is no time limit. |
| Coordinator | Optional. The frontend user who is responsible for the event (backend only, not shown in the frontend). |
| Maximum votes per user (0 = unlimited) | How many options one logged in frontend user may choose in this event / survey. |
| Show the names of the participants | If switched off, the frontend only shows the number of participants (hidden vote). |
| Option / Place of work | The options users can register for, each with a name and a maximum number of participants (0 = unlimited). The order in the backend is the order in the frontend. Hidden options are not shown. |

![Fill the event plan data record.](./Documentation/images/screen-fillEventPlan.png "Fill the event plan data record.")

## Add the plugin to your website

| Plugin | Purpose |
|---|---|
| Event planner / survey | Shows one event with its options; logged in users can register and deregister. |

Add the plugin on your event page.

![Pick the frontend plugin.](./Documentation/images/screen-pickFrontendPlugin.png "Pick the frontend plugin.")

### Plugin settings

The settings are in the tab **"Settings"** of the content element:

| Setting | Meaning |
|---|---|
| Event / survey | The event record that is shown. |
| Record Storage Page | The folder with the event records. |

![Select the event plan data record.](./Documentation/images/screen-selectEventPlan.png "Select the event plan data record.")

### Own templates

You can override the plugin templates with the settings of the site set (Site Management > Sites > Settings, category "Event planner"): `eventplanner.view.templateRootPath`, `eventplanner.view.partialRootPath` and `eventplanner.view.layoutRootPath`. These folders are used additionally to the folders of the extension.

The event block is in the partial `Event.html`. It is used by `Event/Register.html` (page) and `AjaxConnect/Event.html` (answer of the AJAX request). For the script, keep the CSS class `js-eventplanner-content` around the block and the attribute `data-uri` of the forms.

## Using

A logged in user sees the description, the registration deadline (if set), the maximum number of votes (if limited) and all options with the number of participants (and their names, if switched on).

* **I'm in** registers the user for an option. The button is only shown if the deadline has not passed, the option is not full and the user has votes left.
* **Unfortunately I can't make it** removes the registration (until the deadline).

The server checks all these rules again, so they cannot be bypassed by manipulated forms.

After a click only the event block is loaded again, the page stays as it is. If a button was no longer valid in the meantime (e.g. the option is full now), there is no message: the block simply shows the current state. If the request fails (e.g. the login has expired), the page is reloaded.
