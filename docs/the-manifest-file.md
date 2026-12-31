
## Plugin name and manifest filename

Joomla takes a plugin's element name from the `plugin="..."` attribute in the manifest's `<files>` section, not from the manifest's filename:

    <files>
        <folder plugin="qwboilerplate">services</folder>
    </files>

The element name sets the install folder, which for a content plugin is `plugins/content/qwboilerplate/`.

During installation, Joomla copies the manifest into that folder and keeps its original filename. You don't need to list it under `<files>`.

Joomla later looks for the manifest at `<element>/<element>.xml`, so the attribute and the filename must match:

| Item               | Value                            |
| ------------------ | -------------------------------- |
| `plugin` attribute | `qwboilerplate`                  |
| Manifest filename  | `qwboilerplate.xml`              |
| Install folder     | `plugins/content/qwboilerplate/` |

### If they don't match

For example, if the file is `qwboilerplate.xml` but the attribute is still `plugin="boilerplate"`:

1. The plugin installs into `plugins/content/boilerplate/`, over any plugin already there.
2. The manifest is copied into that folder as `qwboilerplate.xml`.
3. Joomla looks for `boilerplate.xml`, so it finds either an old manifest or none at all.

### When renaming the plugin

Update these parts of the manifest as well, and keep them consistent with the PHP and language files:

- `<name>`
- `<namespace>`
- `<media destination="...">`
- `addfieldprefix`
- Language keys
