# TA privacy (local_taprivacy)

A Moodle plugin that hides students' real names from users with chosen roles, such as teaching assistants. They see each student's alternate name (or first name) instead. Teachers and administrators see no change.

Moodle's quiz review pages always show the full name, whatever the viewer's `moodle/site:viewfullnames` permission says. This plugin changes the name format for the restricted users only.

## Requirements

Moodle 5.3.

## Installation

Install the ZIP from **Site administration → Plugins → Install plugins**.

Or, from the top folder of your Moodle code, clone the repository into `public/local/taprivacy` and then visit **Site administration → Notifications**:

```bash
git clone https://github.com/lrfinotti/moodle-local_taprivacy.git public/local/taprivacy
```

The folder must be named `taprivacy`.

## Settings

Go to **Site administration → Plugins → Local plugins → TA privacy**.

| Setting | Default | Effect |
|---|---|---|
| Restricted roles | none | Who is restricted. The plugin does nothing until you choose a role. |
| Name to show | Alternate name | Alternate name or first name. If a student has no alternate name, the first name is shown. |
| Block quiz report downloads | Yes | Downloaded quiz reports always contain real names, so refuse them. The statistics report has no names and can still be downloaded. |

## How it behaves

- Anyone who has a restricted role in any course is restricted across the whole site, even in courses where they have another role.
- Site administrators are never restricted.
- In quiz reports, the filter by first or last initial is hidden, because it uses real names. This is cosmetic: the filter still works through the page address.

## Permissions to change as well

The plugin does not cover these. Set them to **Prevent** for the restricted role:

| To hide | Capability |
|---|---|
| Emails and ID numbers in lists | `moodle/site:viewuseridentity` |
| Student profiles | `moodle/user:viewdetails`, `moodle/user:viewalldetails` |
| Gradebook exports | `gradeexport/txt:view`, `gradeexport/xls:view`, `gradeexport/ods:view`, `gradeexport/xml:view` |

## Known limits

- The Moodle mobile app and other web service clients have not been tested, and may still show real names.
- Only quizzes have been tested. Check other activities, such as assignments, and especially their downloads.
- Names that students write in their answers or files are not hidden.

## License

GNU GPL v3 or later. See [LICENSE](LICENSE).
