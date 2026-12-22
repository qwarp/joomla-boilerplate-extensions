# Resources I used

- Joomla Official Docs
  - [Namespaces | Joomla! Programmers Documentation](https://manual.joomla.org/docs/general-concepts/namespaces/)
  - [Finding Class files with PSR4 | Joomla! Programmers Documentation](https://manual.joomla.org/docs/general-concepts/namespaces/finding-classes-with-psr4/)
  - [Joomla Namespace Prefixes | Joomla! Programmers Documentation](https://manual.joomla.org/docs/general-concepts/namespaces/joomla-namespace-prefixes/)
  - [Defining your Namespace Prefix | Joomla! Programmers Documentation](https://manual.joomla.org/docs/general-concepts/namespaces/defining-your-namespace/)
  - [Class Autoloading | Joomla! Programmers Documentation](https://manual.joomla.org/docs/general-concepts/namespaces/autoloading/)
- Dionysopoulos.me
  - [Chapter 1. Basic concepts - Joomla Extensions Development Book - Dionysopoulos.me](https://web.archive.org/web/20260611170008/https://www.dionysopoulos.me/book/concepts.html#concepts-namespaces)
  - [How things work Joomla 4.0 onwards - Namespaces and MVC - Joomla Extensions Development Book - Dionysopoulos.me](https://web.archive.org/web/20260420005144/https://www.dionysopoulos.me/book/com-namespaces-j4.html)

# Namespaces - Why

- My notes are a companion guide to the officials documentation here: [Namespaces | Joomla! Programmers Documentation](https://manual.joomla.org/docs/general-concepts/namespaces/)
  - **these notes in this section should be added to this joomla documentation page.**
- [Joomla Extensions Development Book - Dionysopoulos.me](https://web.archive.org/web/20260611170008/https://www.dionysopoulos.me/book/concepts.html#concepts-namespaces)
  - By being able to extend classes across application sides you would finally be able to get rid of duplicate code and obliterate bugs coming from that bad practice.
  - By following the [PSR-4](https://www.php-fig.org/psr/psr-4/) standard we could also have a very efficient autoloader which allows us to load any extension's classes from anywhere, without having to know where on the filesystem the class file lives and without having to use the ugly static methods of the core MVC classes (which, by the way, would NOT work predictably across extensions because of their dependence on the JPATH_COMPONENT_ADMINISTRATOR and JPATH_COMPONENT constants which cannot, of course, be redefined).
- [Duplicate class names - Joomla Namespace Prefixes | Joomla! Programmers Documentation](https://manual.joomla.org/docs/general-concepts/namespaces/joomla-namespace-prefixes/#duplicate-class-names)
  - Before namespacing was introduced Joomla had a lot of duplicate classnames, eg. for com_example the MVC model code would be in the class ExampleModelExample for both site and administrator, with both classes in the global namespace. This presented an obstacle to sharing code - you couldn't just have your site model class inheriting from your admin model class, for instance.
  - With Joomla namespacing, the FQNs of the site and administrator model are different, as they're in different namespaces. This makes it very easy to share code between them - you just have to let one model class inherit from the other.

# Extensions - Defining your Namespace Prefix

My notes are a companion guide to the officials documentation here: [Defining your Namespace Prefix | Joomla! Programmers Documentation](https://manual.joomla.org/docs/general-concepts/namespaces/defining-your-namespace/)

Your extension's namespace prefix is declared in the XML manifest of the component using a XML element under the `<extension>` root element. Here are some examples:

```xml
<namespace path="src">Mycompany\Component\Example</namespace>
<namespace path="src">Mycompany\Module\Example</namespace>
<namespace path="src">Mycompany\Plugin\Content\Example</namespace>
<namespace path="src">Mycompany\Template\Example</namespace>
```

Using this generic example I will break down the indicudual parts of the XML element:

```xml
<namespace path="src">VendorNamespacePrefix\ExtensionType\ExtensioName</namespace>
```

- `path="src"`
  - The path attribute tells Joomla which subdirectory of your extension holds the PSR-4 of your extension's PHP files. It is best practice to name it `src` but you don't have to.
  - It is this folder where all of your `namespaced classes`/`classmapped files` are loaded from.
  - Files above this folder are not namespaced.
  - `/src/Extension/` directory is used to hold your extensions main file by convention. You could use any folder name you wanted as this file is specified by a `use` statement in `provider.php`
- `VendorName\ExtensionType\ExtensionName`
  - This is the **namespace prefix** for your extension, and should be unique to your extension.
- `VendorNamespacePrefix`
  - This namespace segment is the **vendor namespace prefix**.
  - This should be your company name (e.g. `QuantumWarp`) or your the name of the project that the extension belongs to (e.g. `HeritageToolkit`).
  - If you do not have a company or project name, simply use your GitHub repo name (e.g. `shoulders`).
  - The convention is to captialise the first letter of the `VendorNamespacePrefix` segment when it is a single word (e.g. `Shoulders`) and use `PascalCase` for multiword names (e.g. `MyCompany` or `MyBiggerCompany`), but you do not have to.
  - The vendor namespace should not start with `Joomla`, because component namespaces starting with `Joomla` are reserved for core components.
  - A vendor namespace prefix can also have sub-namespaces (e.g. `Mycompany\Support\Tools`).
  - The vendor namespace prefix should not contain a sub-namespace starting with `Component|Module|Plugin|Template`. These are reserved sub-namespaces, that should only be used immediately AFTER the vendor namespace prefix.
  - The first character of of a PHP namespace name is restricted to "a-zA-Z_" with some additionals, so these rules are therefore applied to this namespace segement. So be careful of company or extension names beginning with a number or other restricted characters. Recommendation: Use '_' as the first character instead.
- `ExtensionType`
  - This namespace segment is the **extension type**.
  - It is a fixed word, such as Component, Module or Plugin, written with a capital first letter. It comes straight after the vendor namespace prefix and should appear only once.
  - If the extension is a `Plugin` there will be another sub-namespace (namespace segment) immediately after defining the plugin's `Group` (e.g. `Mycompany\Plugin\Content\Example`)
  - It is the Joomla convention that these segments start with a captial letter and the rest of the name is lowercase.
- `ExtensionName`
  - This namespace segment is the **extension name**.
  - It should match the extension's name without its type prefix (e.g. `com_example`, `mod_example` or `plg_content_example` → `Example`).
  - Templates have no prefix, so use the template name as it is (e.g. `cassiopeia` → `Cassiopeia`).
  - Capitalise the first letter; `PascalCase` can be used for multiword names.
  - It can only contain letters, numbers and underscores (no hyphens or spaces), and cannot start with a number.

The rules above for building your namespace are the accepted convention for Joomla and it's extensions, but you can actually use any namespace you want and it will still work as long as it is unique.

The namespace prefix:

- Does not determine where the extensions are installed too.
- Does not directly load classes.
- When using Joomla conventions, the prefix does loosley point to where the mapped folder is located.
  - See [Joomla Namespace Prefixes | Joomla! Programmers Documentation](https://manual.joomla.org/docs/general-concepts/namespaces/)
  - See [Finding Class files with PSR4 | Joomla! Programmers Documentation](https://manual.joomla.org/docs/general-concepts/namespaces/finding-classes-with-psr4/)
  joomla-namespace-prefixes/)
- The path that this prefix represents is mapped to it by composer.
- This path mapping is used later by Joomla to load classes by declaring the prefix.

------------------------------------------------------------------------------------------
------------------------------------------------------------------------------------------
------------------------------------------------------------------------------------------
------------------------------------------------------------------------------------------
------------------------------------------------------------------------------------------
------------------------------------------------------------------------------------------
------------------------------------------------------------------------------------------




# How Joomla autoloads core, extension and individual classes  (Class Autoloading)

My notes are a companion guide to the officials documentation here: [Class Autoloading | Joomla! Programmers Documentation](https://manual.joomla.org/docs/general-concepts/namespaces/autoloading/)

- Now that we have defined namespaces for the purpose of autoloading classes, how does that autoloading happen.
- Joomla's autoloading uses two systems, both registered with PHP's autoloader queue (see Part 4):
  - One Composer `ClassLoader` object, filled from three sources (see Part 3). It finds namespaced classes.
    - Composer generates the namespace prefix map and the class map for core and library classes.
    - Joomla generates its own namespace prefix map for extensions, and adds it to the same `ClassLoader` at runtime.
  - `JLoader`, Joomla's older loader. It handles individually registered classes, legacy prefix-based names, extra namespaces and class aliases.

## Part 1: Core and library classes (loaded first)

1. **Joomla Core classes:**
    - Each class file declares a namespace, but PHP doesn't know which folder that namespace is in.
    - Composer pairs each namespace prefix with a folder when the Joomla package is built, not on your site.
    - The pairs are listed in `libraries/vendor/composer/autoload_psr4.php`.
    - [`libraries/bootstrap.php`](https://github.com/joomla/joomla-cms/blob/6.2.2/libraries/bootstrap.php) loads `libraries/vendor/autoload.php`, which normally reads them from the copy in `libraries/vendor/composer/autoload_static.php`.
    - Here are some namespace/folder pair examples:
      - CMS: `Joomla\CMS\` → `libraries/src`
      - Framework packages: `Joomla\Database\` → `libraries/vendor/joomla/database/src`
    - These pairs go into Composer's `ClassLoader` when `libraries/vendor/autoload.php` is included. This is the first of the three sources.
2. **Joomla Library classes**
    - Also use a classmap file, `libraries/vendor/composer/autoload_classmap.php`, which Composer checks before the namespace prefixes.
    - It is the second of the three sources and is also loaded into the `ClassLoader` by `libraries/vendor/autoload.php`.

### Notes

- The Composer files below are in `libraries/vendor/composer`. They exist in an installed site, not in the GitHub repository.
  - `autoload_psr4.php`: lists each namespace prefix and its folder.
  - `autoload_classmap.php`: lists individual class names and their files.
  - `autoload_static.php`: a copy of these lists, which PHP normally loads.
  - `installed.json`: Composer's record of installed packages.
    - It isn't read to load classes.
    - The release package doesn't include `composer.json`, composer used this file instead which is the same, just with a different name.
    - Composer writes `installed.json` whenever composer install or composer update runs.
    - For a Joomla release package, that happens during the build, and the result is shipped in the zip.
    - For a git checkout, it happens when a developer runs composer install.
- This setup, along with `JLoader`, has to be in place before extensions are mapped, because the mapping code relies on core classes such as [`ExtensionNamespaceMapper`](https://github.com/joomla/joomla-cms/blob/6.2.2/libraries/src/Application/ExtensionNamespaceMapper.php).

## Part 2: Extension classes (loaded second)

1. **Manifest:** each extension declares its namespace in its XML manifest.

   ```xml
   <namespace path="src">Mycompany\Plugin\Content\Example</namespace>
   ```

    - Every extension needs only one `<namespace>` entry in its manifest. Where needed, Joomla creates more than one mapping from it.
    - For components, modules and templates, Joomla appends `Site`, `Administrator` or `Api` (components only) to your prefix, so leave these out of the manifest. A mapping is created for each matching folder that exists.
    - The appended segment comes before any subfolders and the class name, e.g. `Mycompany\Component\Example\Administrator\Extension\ExampleComponent`.
2. **Start:** In [`CMSApplication`](https://github.com/joomla/joomla-cms/blob/6.2.2/libraries/src/Application/CMSApplication.php), `execute()` calls `createExtensionNamespaceMap()`, from the [`ExtensionNamespaceMapper`](https://github.com/joomla/joomla-cms/blob/6.2.2/libraries/src/Application/ExtensionNamespaceMapper.php) trait. This registers [`JNamespacePsr4Map`](https://github.com/joomla/joomla-cms/blob/6.2.2/libraries/namespacemap.php) and calls its `load()`.
3. **Build the cache if missing:** In [`JNamespacePsr4Map`](https://github.com/joomla/joomla-cms/blob/6.2.2/libraries/namespacemap.php), `load()` calls `create()` if `administrator/cache/autoload_psr4.php` doesn't exist.
4. **Scan and parse:** In [`JNamespacePsr4Map`](https://github.com/joomla/joomla-cms/blob/6.2.2/libraries/namespacemap.php), `create()` collects namespaces for components, modules, templates, plugins and libraries through `getNamespaces()`, which reads the `<namespace>` text from each manifest. The path is the extension's directory plus the `path` attribute. The entries are then sorted by key.
5. **Write the cache:** the entries go to `JPATH_CACHE/autoload_psr4.php`, i.e. `administrator/cache/autoload_psr4.php`.

   ```php
   'Mycompany\\Plugin\\Content\\Example\\' => [JPATH_PLUGINS . '/content/example/src'],
   ```

6. **Register:** In [`JNamespacePsr4Map`](https://github.com/joomla/joomla-cms/blob/6.2.2/libraries/namespacemap.php), `load()` does the following:
    1. It gets Composer's loader with `include JPATH_LIBRARIES . '/vendor/autoload.php'`. This returns the same `ClassLoader` that Part 1 registered.
    2. It reads the cache file `administrator/cache/autoload_psr4.php`. If the file couldn't be written, it uses the copy held in memory (`$cachedMap`).
    3. For each pair in the cache it calls `$loader->setPsr4($namespace, $path)`.

## Part 3: How the three sources are combined

Joomla uses three files to find namespaced classes through Composer's `ClassLoader`. Composer never reads the third, and no file on disk holds all three.

| # | File | Loaded into the `ClassLoader` by | Contains |
| --- | --- | --- | --- |
| 1 | `libraries/vendor/composer/autoload_psr4.php` | Composer (`libraries/vendor/autoload.php`) | Namespace prefix → folder, for core and libraries |
| 2 | `libraries/vendor/composer/autoload_classmap.php` | Composer (`libraries/vendor/autoload.php`) | Class name → file, for core and libraries |
| 3 | `administrator/cache/autoload_psr4.php` | Joomla (`JNamespacePsr4Map::load()`) | Namespace prefix → folder, for extensions |

1. Composer's `libraries/vendor/autoload.php` runs first. It registers a `ClassLoader` with PHP and fills it with sources 1 and 2.
2. `JNamespacePsr4Map::load()` runs later. It reads source 3 and adds each pair to the same `ClassLoader` with `setPsr4()`.
3. The result exists only in memory, inside that one object. Nothing writes the combined map to disk.

- Composer provides the `ClassLoader` class and its `setPsr4()` method. Joomla's code chooses what to add to it.
- A lookup goes through the one object, whichever file a namespace came from.
- `setPsr4()` replaces any existing entry for the same prefix. If an extension used a prefix that Composer had already registered, the extension's entry would win.
- Source 2 is checked before any namespace prefix, so a class listed in the classmap is found without using source 1 or 3.
- `JLoader` has its own separate lists (see Part 4). They are not part of this `ClassLoader`.

## Part 4: JLoader and the autoloader queue

`JLoader` is defined in [`libraries/loader.php`](https://github.com/joomla/joomla-cms/blob/6.2.2/libraries/loader.php). It is Joomla's own loader, older than its use of Composer, and it is kept for legacy code and backward compatibility.

1. [`libraries/bootstrap.php`](https://github.com/joomla/joomla-cms/blob/6.2.2/libraries/bootstrap.php) loads `loader.php` and calls `JLoader::setup()`. This registers four PHP autoloaders:
    - `JLoader::load`: classes registered one at a time with `JLoader::register($class, $path)`, for example `Crypto` and `PasswordHash`.
    - `JLoader::_autoload`: legacy classes found by name prefix.
    - `JLoader::loadByPsr`: namespaces registered with `JLoader::registerNamespace()`. This list is separate from Composer's.
    - `JLoader::loadByAlias`: old class names registered with `JLoader::registerAlias()`, which load the new class and create the alias.
2. `bootstrap.php` then includes `libraries/vendor/autoload.php`, which registers Composer's `ClassLoader` (Part 3).
3. `bootstrap.php` unregisters Composer's loader and registers `Joomla\CMS\Autoload\ClassLoader` in its place, at the front of the queue. This wrapper holds the same Composer `ClassLoader` and calls it. If Composer loads a class, the wrapper then calls `JLoader::applyAliasFor()`, so any old names aliased to that class are created.
4. The queue PHP works through, in order:

| Order | Autoloader | Finds |
| --- | --- | --- |
| 1 | Joomla wrapper around Composer's `ClassLoader` | Classmap (source 2), then core, library and extension namespaces (sources 1 and 3) |
| 2 | `JLoader::load` | Classes registered individually with `JLoader::register()` |
| 3 | `JLoader::_autoload` | Legacy prefix-based classes |
| 4 | `JLoader::loadByPsr` | Namespaces registered with `JLoader::registerNamespace()` |
| 5 | `JLoader::loadByAlias` | Old class names that map to a new class |

- Extensions that declare `<namespace>` in their manifest are found at position 1, because Joomla adds them to Composer's `ClassLoader` (Part 2). Most new code never touches `JLoader` directly.
- Aliases keep old code working after a class is renamed or moved. In Joomla 6, the `compat6` behaviour plugin registers them ([`plugins/behaviour/compat6/src/classmap/classmap.php`](https://github.com/joomla/joomla-cms/blob/6.2.2/plugins/behaviour/compat6/src/classmap/classmap.php)).
- `JLoader::register()` and the other `JLoader` methods exist for backward compatibility. For new extension code, use a manifest `<namespace>` instead.

## Part 5: How one class is loaded

My notes are a companion guide to the officials documentation here: [Finding Class files with PSR4 | Joomla! Programmers Documentation](https://manual.joomla.org/docs/general-concepts/namespaces/finding-classes-with-psr4/)

Example: `Mycompany\Plugin\Content\Example\Extension\Example`

1. Code uses the class, for example with `new Example(...)` in the plugin's `services/provider.php`. A `use` line alone doesn't load it. (See the core cache plugin's [`services/provider.php`](https://github.com/joomla/joomla-cms/blob/6.2.2/plugins/system/cache/services/provider.php).)
2. If the class isn't already loaded, PHP passes its fully qualified name to the autoloaders in the queue order from Part 4.
3. The first autoloader, the Joomla wrapper, asks Composer's `ClassLoader`. It checks the classmap, then the namespace prefixes (see [PSR-4](https://www.php-fig.org/psr/psr-4/)). The extension's prefix was added to it from `administrator/cache/autoload_psr4.php`.
4. The prefix becomes the mapped folder, the remaining segments become subfolders, and `.php` is added: `plugins/content/example/src/Extension/Example.php`.
5. If the file exists, it's included and the wrapper applies any aliases for the class. The remaining autoloaders aren't called.
6. If the `ClassLoader` doesn't find it, PHP tries the `JLoader` autoloaders in order. If none can load the class, PHP throws a "Class not found" error.

## Key points

| Item | Location | Generated by | Source Data | Covers | Changes | Loaded into the `ClassLoader` by |
| --- | --- | --- | --- | --- | --- | --- |
| Extension namespace cache | `administrator/cache/autoload_psr4.php` | Joomla itself, at runtime | Joomla's extensions (see below) | Joomla's components, modules, plugins and templates, plus any extensions you install | When extensions are installed, updated or uninstalled | Joomla ([`JNamespacePsr4Map::load()`](https://github.com/joomla/joomla-cms/blob/6.2.2/libraries/namespacemap.php)) |
| Composer's generated map | `libraries/vendor/composer/autoload_psr4.php` | Composer, when `composer install/update/dump-autoload` runs (for a release, at build time) | Each package's `autoload` block in `installed.json` | Third-party libraries in `libraries/vendor` (such as `Joomla\Data\`) and Joomla's `Joomla\CMS\` namespace | Only when someone re-runs Composer | Composer (`libraries/vendor/autoload.php`) |
| Library classmap | `libraries/vendor/composer/autoload_classmap.php` | Composer, when `composer install/update/dump-autoload` runs with classmap optimisation (for a release, at build time) | The `classmap` entries in each package's `autoload` block in `installed.json`, plus a scan of every package's PSR-4 folders and Joomla's `libraries/src` | An individual class-name → file entry for each class in the Joomla core library (`Joomla\CMS\…`, `Joomla\…` framework packages) and in the third-party libraries in `libraries/vendor` (Symfony, phpseclib, etc.) | Only when someone re-runs Composer | Composer (`libraries/vendor/autoload.php`) |

- The `Extension` folder is a convention. `provider.php` names the class, and the folder must match the namespace.
- Joomla rebuilds the cache when you install, update or uninstall an extension (through the Extension - Namespace Map plugin). If you edit a manifest namespace by hand, delete `administrator/cache/autoload_psr4.php` so it's rebuilt.
- The three files are never merged on disk. They are combined in memory, in one `ClassLoader`, at runtime (see Part 3). `JLoader` runs alongside it as separate autoloaders in PHP's queue (see Part 4).
- `JLoader` has no file like these three. Its registrations are made in code at runtime (`JLoader::register()`, `registerNamespace()`, `registerAlias()`), so none of them are cached on disk.
- The two `autoload_psr4.php` files have the same name but different owners. Composer writes the one in `libraries/vendor/composer`, and Joomla writes the one in `administrator/cache`.
