# Hitsteps Analytics for Grav

See who is on your Grav site right now, where they came from and what they do, with [Hitsteps](https://www.hitsteps.com/?utm_source=grav&utm_medium=plugin&utm_campaign=grav_plugin_signup) real-time visitor analytics. Click heatmaps show you what gets their attention.

![Hitsteps live visitors and visitor journey, example data](https://raw.githubusercontent.com/Hitsteps/grav-plugin-hitsteps-analytics/main/docs/images/live-visitors.png)

![Hitsteps click heatmap on a page, example data](https://raw.githubusercontent.com/Hitsteps/grav-plugin-hitsteps-analytics/main/docs/images/click-heatmap.png)

See each step for Grav, including how to check your first visit, in the [Grav install guide](https://www.hitsteps.com/plugin/?type=grav).

This plugin adds the Hitsteps tracker to your public Grav pages. It works with Grav's asset manager and with the optional Grav Consent plugin. Your theme and pages stay untouched. It requires Grav **2.2.36** or newer and PHP **8.3** or newer.

## Install

1. From your Grav installation root, extract the ZIP into `user/plugins/`:

   ```sh
   unzip -o hitsteps-analytics-0.1.5.zip -d user/plugins/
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

1. [Create a Hitsteps account](https://www.hitsteps.com/register.php?utm_source=grav&utm_medium=plugin&utm_campaign=grav_plugin_signup), add your site and copy its tracking code. During Hitsteps Setup the code is on the tracking-code step for your site; the Tracking Code section of your site settings also shows it.
2. In `user/config/plugins/hitsteps-analytics.yaml`, set `tracking_enabled: true` and paste your 32-character site code into `tracking_code`. The complete tracking code or a code with its optional five-character suffix works too.
3. Run `bin/grav clearcache`. Hitsteps can now record visits to eligible public pages.
4. Open an eligible public page on your site in a private window. If Grav Consent prompts you, allow Analytics for your own test visit and reload the page. Refusing Analytics keeps tracking off. You may find an `edgecdnplus.com` reference in the page source, but that reference can be inert and does not confirm that the script loaded or that a visit was counted.
5. Check your test visit according to your account status:
   - If your direct signup is still pending trial confirmation and you signed up within the last seven days, return to the tracking-code step in Setup. "First visit recorded" confirms that Hitsteps counted a visit.
   - If those seven days have elapsed and your trial is still pending, choose a plan and confirm a card to start your 7-day trial, then make a fresh eligible visit and check it on the live dashboard.
   - If your account already has dashboard access, look for your test visit on the live dashboard.

To open the dashboard for a pending direct signup, choose a plan and confirm a card to start your 7-day trial. Billing starts after the trial unless you cancel before it ends.

To keep the tracker off certain public pages, list their paths in `exclude_paths`, without the leading slash, for example `account`. Admin pages never load the tracker, and pages that already contain the Hitsteps script do not get a second copy.

## Use Grav Consent

With the official [Grav Consent plugin](https://github.com/getgrav/grav-plugin-consent) enabled, Hitsteps Analytics appears under Analytics. Grav Consent controls when the browser can request the script. Its default policy waits for an Analytics grant. The cached render mode can include an inert script reference while a decision is pending or declined. Sites that configure geographic rules follow the allowance and refusal settings in Grav Consent.

Keep Analytics as an optional category in Grav Consent. If you previously pasted a separate Hitsteps tag into a page or theme, remove that copy so Grav Consent can manage the plugin's loader. When you change your choice from allowed to declined, reload the page to stop a tracker that already started.

Without Grav Consent, switching tracking on loads the script on eligible pages. You can use your site's own consent setup to control tracking.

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

When the loader runs, the visitor's browser requests the tracking script from `https://edgecdnplus.com/code` with your site code. That response can set a third-party visitor cookie named `<site-id>_uidx` on `edgecdnplus.com`. The standard tracker collects visitor activity and can use cookies on your site according to your Hitsteps settings. The Grav plugin makes no tracking requests from your server. As the site owner, you provide any notice and obtain any consent your visitors need. See the [Hitsteps Terms](https://www.hitsteps.com/terms.php?utm_source=grav&utm_medium=plugin) and [Privacy Policy](https://www.hitsteps.com/privacy.php?utm_source=grav&utm_medium=plugin).

## Support

Questions or problems? [Contact Hitsteps support](https://www.hitsteps.com/support.php?utm_source=grav&utm_medium=plugin).

## License

MIT. See [LICENSE](LICENSE).
