# Joomla Toolbar Help button

You may have noticed a Help button in the toolbar when you edit configs some components, modules, plugins or templates, this launches the relevant Help page in a separate window and is referred to as a *Joomla Toolbar Help button*.

When you distribute your extension, you may want to include a help file that will help the user understand how to use your extension, you can customize the help button to make it link to a help file/page of your choosing, using a predefined pattern that you can set.

Plugins, Modules and Templates allow you to configure a help button on their config pages. Components do as well but they are done differently and that is why there is 2 sections below. There are some common things that only be covered in the *Plugins, Modules and Templates* section.

- [Administrator Help | Joomla User Documentation](https://guide.joomla.org/user-guide/help/help-administrator-help)
  - Almost all Joomla Administrator pages have a Toolbar containing a Help button near the top right of the page. Only Dashboards lack a Toolbar and hence a Help button.
  - This gives information on how to write code for components.
  - It gives the complete list of available substitution codes.
  - It covers topics such as: *The Global Help URL*, *Custom Component Local Help*, *Custom Component Remote Help*
  - It does not cover *Modules*, *Plugins* or *Templates* but the substitution codes are still the same.

## `key` and `url` combinations explained

`url` is never ignored because `key` is set. If both are set, **`url` wins**, and `key` is only used replace `{keyref}` in the URL pattern string.

`url` and `key` they do different jobs, but you don't need to use both:

- **`url` is the address pattern.** If you leave it out, Joomla uses its own default pattern, which points to help.joomla.org.
- **`key` is the text that fills the `{keyref}` blank** in whichever pattern is used.

So filling `{keyref}` in your `url` isn't the main purpose of `key`. Its usual job is to fill the blank in Joomla's default address, which is why core extensions set only `key`.

| What you set | Pattern used | What `key` does |
| --- | --- | --- |
| `key` only | Joomla's (`config.php`) | Replaces `{keyref}` |
| `url` only | Yours | Not needed, as long as your address has no `{keyref}` |
| Both, and your address has `{keyref}` | Yours | Replaces `{keyref}` |
| Both, and your address has no `{keyref}` | Yours | Nothing, because there's no blank to fill |

**When `url` is ignored:** this happens if its value isn't an existing language string, such as when you type a web address straight into the manifest. Joomla then falls back to its default pattern with your `key`. This is the check in [HtmlView.php, lines 187–193](https://github.com/joomla/joomla-cms/blob/6.0.0/administrator/components/com_modules/src/View/Module/HtmlView.php#L187-L193).

For your own module, set only `url` and put the full address in the language string.

## Other Pattern Substitutions

There are nine, and they all work in your own `url` address. [`createUrl()`](https://github.com/joomla/joomla-cms/blob/6.2.2/libraries/src/Help/Help.php#L29-L155) fills them in as its final step, whichever address is being used.

| Placeholder | Filled with | Example |
| --- | --- | --- |
| `{keyref}` | Your `key`, translated if it's a language string | `my-module` |
| `{language}` | Full language tag | `en-GB` |
| `{langcode}` | First part of the language tag | `en` |
| `{langregion}` | Second part of the language tag | `GB` |
| `{major}` | Joomla major version | `6` |
| `{minor}` | Joomla minor version | `0` |
| `{maintenance}` | Joomla patch version | `0` |
| `{component}` | Current component | `com_modules` |
| `{app}` | Joomla application name | `administrator` |

The list comes from the `createUrl()` method in [Help.php](https://github.com/joomla/joomla-cms/blob/6.2.2/libraries/src/Help/Help.php#L29-L155) which parses the supplied URL pattern, and then builds the final URL.

### Example

```ini
MOD_EXAMPLE_HELP_URL="https://example.com/{langcode}/joomla{major}/{keyref}"
```

With `key="my-module"` on an English Joomla 6 site, that should open:

```text
https://example.com/en/joomla6/my-module
```

### Things to watch for

- **The version numbers are Joomla's, not your module's.** There's no placeholder for your extension's own version, so you'd have to type that into the address or the `key`.
- **`{component}` isn't your module's name.** On the module edit screen it should be `com_modules`, because that's the component running the page. Use `{keyref}` to identify your module.
- **Languages you haven't translated will give broken links.** `{langcode}` follows the admin's language, so a French admin would be sent to `/fr/`. Your site needs a page or a redirect for each one.
- **You can't add your own placeholders.** The list is fixed in Joomla's code, and anything else in curly brackets stays in the address as you typed it.

## Code Locations

This is just a reference for developers

- Each model has its own copy of `getHelp()`, and it only returns values that `preprocessForm()` has already read from the XML.
- Templates and menu items have the same `getHelp()` pattern, and components support `<help>` through different code.
- I don't know of a manifest `<help>` equivalent for libraries, packages or language packs.

| Extension | Where `<help>` goes | Attributes read | Get the help data from the manifest file if present <br> `$xml->xpath('/extension/help')` | Adds the Help button (in `addToolbar()`) |
| --- | --- | --- | --- | --- |
| Module | Manifest, directly inside `<extension>` | `key`, `url` | [ModuleModel.php](https://github.com/joomla/joomla-cms/blob/6.2.2/administrator/components/com_modules/src/Model/ModuleModel.php#L848-L862) | [HtmlView.php](https://github.com/joomla/joomla-cms/blob/6.2-dev/administrator/components/com_modules/src/View/Module/HtmlView.php#L205-L221) |
| Plugin | Manifest, directly inside `<extension>` | `key`, `url` | [PluginModel.php](https://github.com/joomla/joomla-cms/blob/6.2.2/administrator/components/com_plugins/src/Model/PluginModel.php#L289-L303) | [HtmlView.php](https://github.com/joomla/joomla-cms/blob/6.2-dev/administrator/components/com_plugins/src/View/Plugin/HtmlView.php#L123-L139) |
| Template | `templateDetails.xml`, directly inside `<extension>` | `key`, `url` | [StyleModel.php](https://github.com/joomla/joomla-cms/blob/6.2.2/administrator/components/com_templates/src/Model/StyleModel.php#L394-L408) | [HtmlView.php](https://github.com/joomla/joomla-cms/blob/6.2.2/administrator/components/com_templates/src/View/Style/HtmlView.php#L150-L165) |
| Menu item type | The view's layout XML, inside `<metadata><layout>` | `key`, `url`, `local` | [ItemModel.php](https://github.com/joomla/joomla-cms/blob/6.2.2/administrator/components/com_menus/src/Model/ItemModel.php#L1220-L1238) | [HtmlView.php](https://github.com/joomla/joomla-cms/blob/6.2.2/administrator/components/com_menus/src/View/Item/HtmlView.php#L221-L237) |
| Component options | `config.xml`, inside `<config>` | `key`, `url` <br><br> (URL comes from a saved option field named `helpURL`, not from `<help>`) | [HtmlView.php](https://github.com/joomla/joomla-cms/blob/6.2.2/administrator/components/com_config/src/View/Component/HtmlView.php#L164-L165) <br> `key`: `$this->form->getXml()->config->help['key']` <br><br>  `url`: `$this->form->getData()->get('helpURL')` | [HtmlView.php](https://github.com/joomla/joomla-cms/blob/6.2.2/administrator/components/com_config/src/View/Component/HtmlView.php#L164-L177) |

- **Parse the supplied URL Pattern**
  - [`createUrl()`](https://github.com/joomla/joomla-cms/blob/6.2.2/libraries/src/Help/Help.php#L29-L155)

## Plugins, Modules and Templates (Options Screen Help Button)

You define the help button in your extensions manifest. Look at these examples:

- **Joomla's `mod_finder` (a.k.a Smart Search)**

  ```xml
  <help key="Site_Modules:_Smart_Search" />
  ```

  - This opens the Smart Search module page:

    ```text
    https://help.joomla.org/proxy?keyref=Help62:Site_Modules:_Smart_Search&lang=en
    ```

    - Assumes: `Joomla 6.2.2` and `en-GB`
  - Based on the *The Global Help URL Pattern* found in your `config.php`:

    ```php
    public $helpurl = 'https://help.joomla.org/proxy?keyref=Help{major}{minor}:{keyref}&lang={langcode}';
    ```

  - The code is here: <https://github.com/joomla/joomla-cms/blob/6.2.2/modules/mod_finder/mod_finder.xml>
  - Using only `key` will cause the use og *The Global Help URL Pattern* .
  - This format is only for the use by Joomla internal assets.
- **3rd Party Extension**
  - Manifest Declarations

    ```xml
    <help url="MOD_QWBOILERPLATE_TOOLBAR_HELP_BUTTON_URL" />

    <help key="my-module/33" url="MOD_QWBOILERPLATE_TOOLBAR_HELP_BUTTON_URL" />

    <help key="MOD_QWBOILERPLATE_TOOLBAR_HELP_BUTTON_KEY" url="MOD_QWBOILERPLATE_TOOLBAR_HELP_BUTTON_URL" />
    ```

    - `key`
      - This can be normal text or a language key.
      - When a`url` is present this is optional.
      - You do not need to define a version number in the key.
      - You can use this just to define a version number.
    - `url`
      - Must be a language key, not an actual web address.
      - The module edit screen checks whether the value exists as a language string, and otherwise sets the URL to `null`.
      - A web address typed straight into the manifest is therefore ignored without an error.
  - The corresponding language translations strings could be something like this

      ```ini
      MOD_QWBOILERPLATE_TOOLBAR_HELP_BUTTON_URL="https://example.com/docs/my-module/33"

      MOD_QWBOILERPLATE_TOOLBAR_HELP_BUTTON_URL="https://example.com/docs/{keyref}"

      MOD_QWBOILERPLATE_TOOLBAR_HELP_BUTTON_KEY="my-module/33"
      MOD_QWBOILERPLATE_TOOLBAR_HELP_BUTTON_URL="https://example.com/docs/{keyref}"
      ```

    - You can specify the extension's name and version number in this text without the need to use `key`, which replaces `{keyref}`.
  - ~~My Prefered Method~~
    - ~~Defined the `key` using text in the manifest (`key="my-module/33"`)~~
    - ~~Because you might have mulitple languages, it is far easier to change the version number in the manifest than all of your language files.~~

## Components (Options Screen Help Button) (Custom View buttons)

Components also have the ability to set per page (view) help buttons.

### Options Screen via `config.xml`

There's no direct copy in a model, because components handle it in the view.

The closest equivalent is [com_config's Component/HtmlView.php, lines 164–177](https://github.com/joomla/joomla-cms/blob/6.2.2/administrator/components/com_config/src/View/Component/HtmlView.php#L164-L177). It builds the Help button on a component's **Options** screen, and it's in the view's `addToolbar()` rather than a model.

The key lines are:

```php
$helpUrl = $this->form->getData()->get('helpURL');
$helpKey = (string) $this->form->getXml()->config->help['key'];
...
$toolbar->help($helpKey, (bool) $helpUrl, null, $this->currentComponent);
```

### How it differs from the template code you linked

| | Templates, modules, plugins | Components |
| --- | --- | --- |
| **File read** | The manifest | `config.xml` |
| **Tag location** | Inside `<extension>` | Inside `<config>` |
| **`key`** | From `<help key="...">` | From `<help key="...">` |
| **`url`** | From `<help url="...">` | **Not read from the tag** |
| **Where the URL comes from** | A language string | A saved component option named `helpURL` |
| **If there's no `key`** | Uses the model's default | Tries an old-style `JHELP_COMPONENTS_..._OPTIONS` language string |

So `<help url="...">` does nothing in a component's `config.xml`. To use your own address there, add a `helpURL` field:

```xml
<config>
    <help key="my-component-options" />
    <fieldset name="component" label="COM_QWBOILERPLATE_CONFIG">
        <field
            name="helpURL"
            type="hidden"
            default="https://example.com/{langcode}/{keyref}"
        />
    </fieldset>
</config>
```

This is a plain web address, not a language key, and the placeholders still work. From reading the code, the address only takes effect once it's saved in the component's options, so a fresh install would need someone to press Save first, or an install script to set it.

### For your Component's other Admin Screens (views)

> There is a known bug for the help button in Components
>
> - The Options page uses com_config and the Help button does not work when created with the new method, by defining a key in the component config.xml file,
> - [Custom components cannot provide a custom Help page for the Options form. #46083](https://github.com/joomla/joomla-cms/issues/46083)
> - [Commit - [6.3] Add help to component options - #48481](https://github.com/joomla/joomla-cms/pull/48481)

1. No XML is read at all. Pass the address directly in your own view's `addToolbar()`:

    ```php
    $toolbar->help('my-component', false, 'https://example.com/docs');
    ```

2. A custom component can provide its own Help pages by passing a parameter to the call to display a Help button in HtmlView.php, like this:

    ```php
    ToolbarHelper::help('manuals', true); // OR $toolbar->help('manuals', true);

     ```

3. **Custom Component Local Help**
    - If you have a custom component and you are comfortable with editing php source code and creating content you can create your own individual help pages.
    - As a custom component there are no Help pages on the docs.joomla.org MediaWiki site. Third party components are not allowed to serve Help pages from there.
    - Have a look at this function [`ToolbarHelper::help()`](https://github.com/joomla/joomla-cms/blob/6.2.2/libraries/src/Toolbar/ToolbarHelper.php#L158-L181), that we will be calling with our example below. this is the `Joomla 6.2.2` version.

      ```php
      /**
      * Writes a help button for a given option (opens a popup window).
      *
      * @param   string  $ref        The name of the popup file (excluding the file extension for an xml file).
      * @param   bool    $com        Use the help file in the component directory.
      * @param   string  $override   Use this URL instead of any other
      * @param   string  $component  Name of component to get Help (null for current component)
      *
      * @return  void
      *
      * @since   1.5
      */
      public static function help($ref, $com = false, $override = null, $component = null)
      {
          // Don't show a help button if neither $ref nor $override is given
          if (!$ref && !$override) {
              return;
          }

          $bar = Toolbar::getInstance('toolbar');

          // Add a help button.
          $bar->appendButton('Help', $ref, $com, $override, $component);
      }
      ```

    - Now have a look at this example code fragment from `administrator/components/com_jdocmanual/src/View/Manual/ViewHtml.php` which will build our help button.

      ```php
      $tmpl = $app->input->getCmd('tmpl');
      if ($tmpl !== 'component') {
          ToolbarHelper::help('jdocmanual', true);
      }
      ```

        - `$ref` = `jdocmanual`
          - is the filename to use fro the target webpage
          - it must match the case of the target file
          - `.html` will be appended, however I think if you specify your own extension (e.g. `jdocmanual.php`) that will be using instead. I have not verified about keeping specified file extensions.
        - `$useComponent` = `true`
          - Meaning that the Help page to use will be located within the component's files at `administrator/component/com_jdocmanual/help/en-GB/jdocmanual.html`

4. **Custom Component Remote Help**
    - In the creation of the Help button you could set `$useComponent = false` and set the `url` to point so a specific location on your own site or a remote site.

      ```php
      ToolbarHelper::help('jdocmanual', false, 'https://example.com/help/en-GB/jdocmanual.html');
      ```

    - So all that is needed is an HTML page with the correct name in the correct place.
    - See [Administrator Help | Joomla User Documentation](https://guide.joomla.org/user-guide/help/help-administrator-help)

### The Help Button build chain for a components options page (`com_config`)

#### Function Trace

This starts following from `$this->addToolbar();` to the building of the view toolbar, but with attention to the help button.

These steps are probably very similiar for other extension types but started from a different `HtmlView`.

- [`$this->addToolbar();`](https://github.com/joomla/joomla-cms/blob/6.2.2/administrator/components/com_config/src/View/Component/HtmlView.php#L126)
- [`Joomla\Component\Config\Administrator\View\Component\HtmlView->addToolbar()`](https://github.com/joomla/joomla-cms/blob/6.2.2/administrator/components/com_config/src/View/Component/HtmlView.php#L138-L179) - Add the page title and toolbar.
  - `$toolbar    = $this->getDocument()->getToolbar();`
    - `$toolbar` = [`Joomla\CMS\Toolbar\Toolbar`](https://github.com/joomla/joomla-cms/blob/6.2.2/libraries/src/Toolbar/Toolbar.php)
  - `$helpUrl = $this->form->getData()->get('helpURL');`
    - This is loading '`helpURL` field from the form `config.xml` after it has been loaded into a Registry object
  - `$helpKey = (string) $this->form->getXml()->config->help['key'];`
    - This gets key from `<help key="my-key">` directly from `config.xml`
  - `$toolbar->help($helpKey, (bool) $helpUrl, null, $this->currentComponent);`
    - [`Joomla\CMS\Toolbar\Toolbar->helpButton()`](https://github.com/joomla/joomla-cms/blob/6.2.2/libraries/src/Toolbar/CoreButtonsTrait.php#L108-L127) (`CoreButtonsTrait`)
      - Explanation of the chain

          ```php
          // The chained function
          return $this->helpButton('help', 'JTOOLBAR_HELP')
              ->ref($ref)
              ->useComponent($useComponent)
              ->url($url)
              ->component($component);

          // This is the same as
          $x = $this->helpButton('help', 'JTOOLBAR_HELP');  // $x becomes a `HelpButton` class, but $this->helpButton() is called in this class 'Toolbar'
          $x->ref($ref);
          $x->useComponent($useComponent);
          $x->url($url);
          $x->component($component);
          return $x;

          $x = $this->helpButton('help', 'JTOOLBAR_HELP');
          // $this->helpButton() does not exist, so $this->__call() is used instead.
          // $this is a Toolbar, so PHP uses Toolbar::__call()
          // "return $button" ends up here: $x is now the HelpButton

          $x->ref($ref);
          // $x->ref()  does not exist, so $x->__call() is used instead.
          // $x is a HelpButton, so PHP uses ToolbarButton::__call() (HelpButton  →  BasicButton  →  ToolbarButton)
          ```

      - The first part of the chain `helpButton('help', 'JTOOLBAR_HELP')`
        - [`Joomla\CMS\Toolbar\Toolbar->__call()`](https://github.com/joomla/joomla-cms/blob/6.2.2/libraries/src/Toolbar/Toolbar.php#L472-L506) - Magic method proxy.
          - `$button = $this->factory->createButton($this, $type);` - Creates a new toolbar button. [ContainerAwareToolbarFactory::createButton](https://github.com/joomla/joomla-cms/blob/6.2.2/libraries/src/Toolbar/ContainerAwareToolbarFactory.php#L32-L75)
          - `return $this->appendButton($button);` - Append a button to toolbar. [Toolar::appendButton()](https://github.com/joomla/joomla-cms/blob/6.2.2/libraries/src/Toolbar/Toolbar.php#L174-L209)
      - All others (ref, useComponent, url, component)
        - [`Joomla\CMS\Toolbar\ToolbarButton->__call()`](https://github.com/joomla/joomla-cms/blob/6.2.2/libraries/src/Toolbar/ToolbarButton.php#L423-L470) - Magiix method to adapt option accessors.
          - `return $this->setOption($fieldName, $args[0]);` - Set option value. [ToolbarButton::setOption()](https://github.com/joomla/joomla-cms/blob/6.2.2/libraries/src/Toolbar/ToolbarButton.php#L328-L343)

#### How the call resolves

This follows the functions calls above and I might remove this section if it serves no purpose.

1. `$this` is [`Joomla\Component\Modules\Administrator\View\Module\HtmlView`](https://github.com/joomla/joomla-cms/blob/6.2-dev/administrator/components/com_modules/src/View/Module/HtmlView.php). Its parent is the core [`Joomla\CMS\MVC\View\HtmlView`](https://github.com/joomla/joomla-cms/blob/6.2.2/libraries/src/MVC/View/HtmlView.php), which in turn inherits from [`AbstractView`](https://github.com/joomla/joomla-cms/blob/6.2.2/libraries/src/MVC/View/AbstractView.php).
2. `->getDocument()`** comes from [`AbstractView`](https://github.com/joomla/joomla-cms/blob/6.2.2/libraries/src/MVC/View/AbstractView.php).
    - The declared return type is the base `Document`, and an `UnexpectedValueException` is thrown if none was set.
    - On a normal HTML page, the actual object is [`Joomla\CMS\Document\HtmlDocument`](https://github.com/joomla/joomla-cms/blob/6.2.2/libraries/src/Document/HtmlDocument.php).
3. `->getToolbar()`** is defined in [`HtmlDocument`](https://github.com/joomla/joomla-cms/blob/6.2.2/libraries/src/Document/HtmlDocument.php):

    ```php
    public function getToolbar(string $toolbar = 'toolbar', bool $create = true): ?Toolbar
    ```

    - With no arguments, the name is `'toolbar'`, the standard admin toolbar. The document keeps its toolbars in an array, and a missing one is requested from the DI container through [`ToolbarFactoryInterface`](https://github.com/joomla/joomla-cms/blob/6.2.2/libraries/src/Toolbar/ToolbarFactoryInterface.php).
4. The factory behind that interface is [`Joomla\CMS\Toolbar\ContainerAwareToolbarFactory`](https://github.com/joomla/joomla-cms/blob/6.2.2/libraries/src/Toolbar/ContainerAwareToolbarFactory.php). The core service provider registers it as a shared service ([`class Toolbar implements ServiceProviderInterface`](https://raw.githubusercontent.com/joomla/joomla-cms/6.2-dev/libraries/src/Service/Provider/Toolbar.php)), and its `createToolbar()` method builds the `Toolbar`.

    ```text
    Modules HtmlView → HtmlDocument → ContainerAwareToolbarFactory → Toolbar
    ```

- **Things to know**
  - **It's one shared object.** Later calls to `getToolbar()` on the same document return the same instance, so buttons added in different places land in the same toolbar.
  - **Your IDE may complain.** `getDocument()` is typed as the base `Document`, while `getToolbar()` is on `HtmlDocument`, so static analysis can flag the method as undefined.
    - **It replaces an older style.** `Toolbar::getInstance('toolbar')` was the usual way to get this toolbar in earlier code.

## Menus (Options Screen Help Button)

I think this lets you can set help buttons for menus when editing them.

### How to set it

Put `<help>` in the view's layout XML file, inside `<layout>`. This file is separate from the component's manifest.

For a component with a view called `items`, that's: `components/com_example/tmpl/items/default.xml`

```xml
<?xml version="1.0" encoding="UTF-8"?>
<metadata>
    <layout title="COM_EXAMPLE_ITEMS_TITLE">
        <help key="items" url="https://example.com/docs/{keyref}" />
        <message><![CDATA[COM_EXAMPLE_ITEMS_DESC]]></message>
    </layout>
</metadata>
```

For a core example, the Single Article type uses the key `Menu_Item:_Single_Article` ([default.xml](https://github.com/joomla/joomla-cms/blob/6.2.2/components/com_content/tmpl/article/default.xml)).

### What's different from modules

- **`url` can be a plain web address.** If the value isn't a language key, this screen uses it as written. Modules and templates ignore it in that case.
- **There's a third attribute, `local`.** It's switched on by `true`, `1` or `local`, and tells Joomla to use the component's own help instead of the help server. A `url` still takes priority over it.

### If the menu item type isn't yours

Don't edit another component's XML file, because an update will overwrite it. Joomla also reads layout XML from a template's `html` folder, so you can add an alternative layout with its own help link:

`templates/your_template/html/com_content/article/mylayout.xml`

You'd need a matching `mylayout.php` beside it. It then appears as a separate menu item type, and the original type keeps its own help link.

The `<help>` lookup is in `preprocessForm()` in [ItemModel.php](https://github.com/joomla/joomla-cms/blob/6.2.2/administrator/components/com_menus/src/Model/ItemModel.php). I haven't tested these examples on a live site.

## Template (Options Screen Help Button)

Templates have two admin screens, the *Edit Style* and the *Customise* screen.

Only *Edit Style* screen can be customised from the manifest. The *Customise* screen, where you edit template files, always uses `Templates:_Customise` for it's `key` which cannot be changed nor can a `url` be specified.

### Customise the Edit Style button

This is the screen people use to set your template's options.

**1.** In `templateDetails.xml`, directly inside `<extension>`:

```xml
<help key="my-template" url="TPL_QWBOILERPLATE_TOOLBAR_HELP_BUTTON_URL" />
```

**2.** In your template's `tpl_qwboilerplate.ini` language file:

```ini
TPL_QWBOILERPLATE_TOOLBAR_HELP_BUTTON_URL="https://example.com/docs/my-template/{keyref}"
```

- As with modules, `url` must be a language key.
  - [Line 157](https://github.com/joomla/joomla-cms/blob/6.2.2/administrator/components/com_templates/src/View/Style/HtmlView.php#L157) checks that it exists, and a web address typed straight into the XML is ignored.
  - If you set nothing, the key defaults to `Templates:_Edit_Style`.

### The Customise button

A template can't change this one from its manifest. The alternatives all have drawbacks:

- **Leave it alone.** This is what I'd do, because that page covers Joomla's file editor, not your template.
- **Use a language override** for `Templates:_Customise`. This is unlikely to work, because override keys don't normally allow a colon. It would also affect every template.
- **Write a system plugin** that changes the toolbar on that screen. This is possible, but a lot of work for one link.
- **Edit the core file.** Avoid this, because the next Joomla update will overwrite it.
