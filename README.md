# Hitsteps Analytics for Grav

See who is on your Grav site right now, where they came from and what they do, with [Hitsteps](https://www.hitsteps.com/?utm_source=grav&utm_medium=plugin&utm_campaign=grav_plugin_signup) real-time visitor analytics.

This plugin adds the Hitsteps tracker to your public Grav pages. It registers the script with Grav's own asset manager, so your theme and pages stay untouched. It requires Grav **2.2.36** or newer and PHP **8.3** or newer.

## Install

1. From your Grav installation root, extract the ZIP into `user/plugins/`:

   ```sh
   unzip -o hitsteps-analytics-0.1.2.zip -d user/plugins/
   ```

2. Create `user/config/plugins/hitsteps-analytics.yaml` with this starting configuration. Tracking stays off until you switch it on:

   ```yaml
   enabled: true
   tracking_enabled: false
   tracking_code: ''
   exclude_paths: []
   ```

3. Run `bin/grav clearcache`.

## Start tracking

1. [Start your free Hitsteps account](https://www.hitsteps.com/register.php?utm_source=grav&utm_medium=plugin&utm_campaign=grav_plugin_signup) (it includes a 7-day Pro trial, no credit card needed), add your site and copy its tracking code.
2. In `user/config/plugins/hitsteps-analytics.yaml`, set `tracking_enabled: true` and paste your 32-character site code into `tracking_code`. The complete tracking code or a code with its optional five-character suffix works too.
3. Run `bin/grav clearcache`. Hitsteps now records visits to your public pages.

To keep the tracker off certain public pages, list their paths in `exclude_paths`, without the leading slash, for example `account`. Admin pages never load the tracker, and pages that already contain the Hitsteps script do not get a second copy.

## Pause or remove

To pause tracking, set `tracking_enabled: false` and run `bin/grav clearcache`.

To remove the plugin and its own settings:

```sh
rm -rf user/plugins/hitsteps-analytics
rm -f user/config/plugins/hitsteps-analytics.yaml
bin/grav clearcache
```

These commands touch only this plugin and its own settings file. The plugin creates no database tables and changes no pages or themes.

## Privacy

The plugin sends no configuration, admin data or page content to Hitsteps. The standard Hitsteps tracker handles visitor tracking and its consent behavior on your public pages. As the site owner, you provide any notice and obtain any consent your visitors need. See the [Hitsteps Terms](https://www.hitsteps.com/terms.php?utm_source=grav&utm_medium=plugin) and [Privacy Policy](https://www.hitsteps.com/privacy.php?utm_source=grav&utm_medium=plugin).

## Support

Questions or problems? [Contact Hitsteps support](https://www.hitsteps.com/support.php?utm_source=grav&utm_medium=plugin).

## License

MIT. See [LICENSE](LICENSE).
