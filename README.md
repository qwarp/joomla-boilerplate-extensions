# joomla-boilerplate-extensions
Jooma 6 Native boilerplate extensions



- https://github.com/ceford/cefjdemos-mod-demodata
  - maybe I should rename my src folders. eg `mod_qwboilerplate`+`plg_content_qwboilerplate`
  - an alternative layout for demos:
- https://github.com/ceford/cefjdemos-plg-demodata
- https://github.com/ceford/cefjdemos-com-jdm

## Questions / notes

- Plugins run on dispatcher events
- XML Description
  - `PLG_CONTENT_QWBOILERPLATE_XML_DESCRIPTION` from `plg_content_qwboilerplate.sys.ini` will be displayed in the installer after an installation or update of your extension.
  - `PLG_CONTENT_QWBOILERPLATE_XML_DESCRIPTION` from `plg_content_qwboilerplate.ini` ...not sue what this does.
- `changelog.xml` and `updates.xml` are not part of the extension, but are used for the update server. These are left here for now. i might move them. but they are not copied
- `use` statements should always be in alphabeticaly order

## Minimum Specs

- PHP 8.4.0
- Joomla 6.0.0

### Features

- Fully native Joomla 6 paradigm extensions.
- Everything is namespaced.
- DI is implmented, both in the main class and the `script.php` file.
- Ajax code (Component, Module, Plugin, Template).
- `changelog.xml` populated with examples.
- `update.xml` populated with some prior versions.
- Joomla Toolbar Help buttons implemented for all extension options pages.
- A uniform naming conventions for things like class names and namespace prefixes.
- Each plugin has a `README.md` explaining the features of the extensions.
- All of the code is annotated and has DocBlocks where needed.
- Correct names for all files

### documentation

- [Dependency Injection](docs/dependency-injection.md)
- [Joomla Toolbar Help Button](docs/joomla-toolbar-help-button.md)
- [Namespacing](docs/namespacing.md)
- [PHP: Abstract Classes, Interfaces and Traits](docs/php-abstract-interface-trait.md)

### Extension Types

- **Component**
- **File**
- **Language**
- **Library**
  - A Joomla library is a reusable set of classes or functions that can be shared across multiple extensions. Libraries help in organizing and reusing code, making development more efficient and maintainable.
  - https://extensions.joomla.org/category/core-enhancements/libraries/
- **Module**
- **Package** (not quite)(an install wrapper for extensions)
- **Plugin** (of types: Field, Content, Installer, System and [more](https://github.com/joomla/joomla-cms/tree/6.2-dev/plugins))
- **Template**


### Ajax

- why usee joomla ajax than native + stopre both bots of code here
- https://github.com/joomla/joomla-cms/discussions/49073
- Module, Plugin and Template have ajax via `com_ajax`. Components use ajax directly, so is implemented in the component.

### Useful Sites

- **General**
  - [joomla/joomla-cms - Joomla! Content Management System | GitHub](https://github.com/joomla/joomla-cms/) - The main GitHub repo for Joomla.
- **Joomla Framework**
  - A framework for developing PHP applications.
  - The Joomla! Framework™ is a PHP framework (a collection of software libraries/packages) for writing web and command line applications in PHP, without the features and corresponding overhead found in the Joomla! Content Management System (CMS). It provides a structurally sound foundation, which is easy to adapt and easy to extend.
  - The main Joomla repo has assets missing which are not added until build. Upon a Joomla release build, the assets in the **Joomla Framework** are added into `libraries/vendor/joomla/`.
  - [Github organisation of the Joomla! Framework](https://github.com/joomla-framework) - this hold the packages and their code.
  - [framework.joomla.org](https://framework.joomla.org/) - Documentation for the Joomla framework packages. This site is built from each package's `docs` folder from their individual repos.
- **Documentation**
  - [manual.joomla.org](https://manual.joomla.org/)
    - Joomla! Programmers Documentation
    - [manual.joomla.org Github repository](https://github.com/joomla/manual) - The website is built from this GitHub repository.
  - [jdocmanual](https://jdocmanual.org/en/jdocmanual) - A collection of Joomla Manuals for Users, Developers and Documenters.
- **API**
  - [Joomla! API Documentation](https://api.joomla.org/)
    - This site provides an API reference for the Joomla! CMS and Framework releases based on the comments in the source code.
    - Classes, Methods and Properties shown in a human readable format with DocBlock informartion also displayed.
  - [100+ Endpoints Joomla Web Services Collection For Postman - GitHub | alexandreelise](https://github.com/alexandreelise/j4x-api-collection)
    - An attempt to help the Joomla! 4.x, 5.x, 6.x and beyond, early adopters, mainly focused for developers.
    - It's an unofficial postman collection of the official since Joomla4 Beta API until now
  - [Using the Joomla Web Services API - Peter Martin](https://petermartin.nl/en/focus-on/joomla/web-services-api)
- **Testing Software**
  - [JED Checker, by Joomla Official Extensions - Joomla Extension Directory](https://extensions.joomla.org/extension/jedchecker/) - Joomla extension to check components, modules, or plugins for possible problems for submission to the JED.
- **Discussions**
  - [Extension Installer - Allow per version executing of custom code before and after each versions SQL queries](https://github.com/joomla/joomla-cms/discussions/48928)
- **Misc**
  - [Joomla Roadmap: Release Dates, Support and End of Life.](https://thepixel.dev/joomla-roadmap)
    - Not official, but useful.
  - [Joomla 7: Road so far - Joomlaboratory](https://www.joomlaboratory.com/news/joomla-7-road-so-far)
    - Joomla 7.0 targets October 2027. See the release timeline, the 6.4 bridge upgrade path and the breaking changes already documented for extension developers.



----



### script.php
- <https://manual.joomla.org/docs/building-extensions/install-update/installation/install-process/> - Has the DI `script.php` i have been using.
- https://api.joomla.org/cms-6/classes/Joomla-CMS-Installer-InstallerScriptTrait.html
- https://issues.joomla.org/tracker/joomla-cms/42896
- https://github.com/joomla/joomla-cms/pull/42896
- https://manual.joomla.org/docs/5.4/building-extensions/modules/module-development-tutorial/step6-script-file/
  - `$type` is a string containing the type of installation: 'install', 'update' or 'uninstall'. (Or it may be 'discover-install', but that's outside the scope of what we're covering here).
  - `$adapter`  is the instance of \Joomla\CMS\Installer\Adapter\ModuleAdapter (from libraries/src/Installer/Adapter/ModuleAdapter.php).
     maybe add these to script.php





  - has a DI based script file.
  - `extends InstallerScript` is a separate choice. It only adds helpers such as version checks and doesn't affect the naming.
  - Since Joomla 4.2, extension developers no longer need a specially named class. Your script file returns an object instead:

### Joomla Message Types

| Type | Appearance | Use for |
|---|---|---|
| `'message'` | Green, "Message" | Success |
| `'notice'` | Blue, "Notice" | Something worth noting |
| `'info'` | Blue, "Info" | Neutral information (the default in Joomla 4+) |
| `'warning'` | Yellow/orange, "Warning" | Possible problems |
| `'error'` | Red, "Error" | Failures |

### Renaming an extension

Case-Sensitive

```text
plg_content_boilerplate --> plg_content_qwboilerplate
PLG_CONTENT_BOILERPLATE --> PLG_CONTENT_QWBOILERPLATE
Boilerplate             --> QWBoilerplate

plg_boilerplate         --> plg_qwboilerplate
plgboilerplate          --> plgqwboilerplate
plg-boilerplate         --> plg-qwboilerplate
{boilerplate            --> {qwboilerplate

// This searches for `boilerplate`, but does not match when `qwboilerplate`
(?<!qw)boilerplate      --> qwboilerplate

Acme                    --> QuantumWarp
```

The above does not address the copyroght block etc..
