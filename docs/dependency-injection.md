# Dependency Injection

In this article I will go through dependency injection, how this works in Joomla and why this technology was introducted.

## Dependency Injection Overview

This information in this section is heavily based on this video: [Dependency Injection - YouTube | Anthony Ferrara](https://www.youtube.com/watch?v=IKD2-MAkXyQ)

### Dependency Injection (DI) - What is it?

- The literal meaning is to inject dependencies.
- A dependency is just another object that your class needs to function. So if you have a model class that fetches data from a database object, we can say that your model class has a dependency of that database object.
- Injecting dependencies just means that the dependency is pushed into the class from the outside. All that means is that you shouldn't instantiate dependencies using the new operator from inside of the class. Instead, take it as a Constructor parameter or via a Setter.

That's really all there is to dependency injection.

### Dependency Injection (DI) - Why use it?

- It decouples your classes construction from the construction of its dependencies. The reason that this is so important is the *Dependency Inversion Principle*.
- Basically, *Dependency Inversion* is the principle that code should depend upon abstractions.
- By depending upon abstractions, we're decoupling our implementations from each other.
- In PHP, that means your code should depend upon interfaces. That way we can substitute different dependencies as long as they all satisfy the required interface.
- By using dependency injection we decouple our code from the lower level implementations, making our code cleaner, easier to modify, and easier to reuse.

Now that we've adopted dependency injection, we have another problem.

### Dependency Injection Container (DCI) - What is it and why use it?

> A *Dependency Injection Container (DCI)* is a technology used to support the *Dependency Injection (DI)* technique.

- At the root, the container is nothing more than a map of dependencies that your class needs with the logic to create those dependencies if they haven't been created yet.
- So every time you ask for a dependency, the map will figure out which dependency to use, and then the container will check to see if it created one of those dependencies already.
- If it has, it'll just use that one. Otherwise, it'll create the dependency, store it, and then return it.
- So instead of constructing all of your classes yourself, you ask the container for a new instance.
- It will then resolve the dependencies, construct your object, and return it to you.
- The best part of it is that the container can resolve complex dependencies transparently.
- And if you want to swap out a generic dependency, you only need to update the container.

So, write cleaner and more modular code, use dependency injection.

### Another description (not quite sure where to put this, or if I sould keep it)

**Dependency injection (DI)** means a class receives the objects it needs from outside, usually through its constructor, instead of creating them itself.

For example, a Joomla class that needs the database takes `DatabaseInterface $db` as a constructor parameter rather than calling `Factory::getDbo()` in its methods. The class depends on an interface, its dependencies are visible in its signature, and you can pass in a mock for testing.

A **dependency injection container (DIC)** is an object that stores instructions for building other objects and supplies them on request. Without one, you must construct every dependency by hand, in the right order, wherever a class is used. If a constructor changes, you must update each of those places. A container puts that construction code in one place, resolves nested dependencies, creates objects only when needed, and can share one instance (such as a database connection) across the application. It also lets you swap an implementation by changing one registration. In Joomla 6, extensions register their services with the container in `services/provider.php`. Fetch from the container there, not inside your classes, because calling it throughout your code hides dependencies again (the service locator anti-pattern).

---
---
---

## Joomla's DI Implementation

We now understand the technology, so this understanding needs to be paired with Joomla.

### Why is Joomla using DI

So why did joomla move to using *dependency injection* and therefore implement a *dependency injection container*?

#### First of all lets just consider where we came from

Joomla has moved away from the Singleton pattern (e.g. `$db = Factory::getDbo();`) towards dependency injection (DI).

Joomla is moving away from the Singleton model due to its limitations and the need for more flexible and efficient architecture. The Singleton model, which ensures a class only has one instance and provides a global point of access to it, has been criticized for being tightly coupled and difficult to maintain. Developers have found that using a Singleton model can lead to issues such as tightly coupled code and maintenance challenges.
Instead of relying on the Singleton model, Joomla is moving towards more modern design patterns and practices that promote better decoupling and testability. This shift is part of Joomla's ongoing efforts to improve its architecture and provide better support for its community. Developers are encouraged to explore alternative design patterns and practices to achieve the desired balance between performance and maintainability.
Joomla!

- DI isn't replacing MVC, it replaces the old singletons and static calls, and Joomla 7 still uses MVC.
- MVC stays in place. A component's MVCFactory creates its models, views and controllers, and hands models their database connection.

#### Why does joomla use DCI now?

I want to give the simple reason here why joomla now uses DCI, the benefits. I have ataced sources where possible.

- Allows for dependencies to be modular when they implemented via an Interface.
  - The Joomla! Dependency Injection package implements the [PSR-11 ContainerInterface for Dependency Injection Containers](https://github.com/php-fig/fig-standards/blob/master/accepted/PSR-11-container.md) to achieve interoperability.
- 2x [Dependency Injection | Joomla! Programmers Documentation](https://manual.joomla.org/docs/general-concepts/dependency-injection/)
  - Dependency Injection was introduced in Joomla 4 to try to enable better testing of the Joomla code.
- 2x [Module Development Tutorial - Step 8 Dependency Injection | Joomla! Programmers Documentation](https://manual.joomla.org/docs/building-extensions/modules/module-development-tutorial/step8-dependency-injection/)
  - This approach makes it easy to mock these classes for unit testing - you just have to supply a test service provider file which points to the mocked classes.
  - It also provides a flexibility point for customising Joomla on your own site: Joomla triggers an event after the entries have been loaded into the DIC, but before they have been taken out. So you can capture that event in a plugin, replace the extension's DIC entries with your own, and in this way modify the Joomla extension's functionality.
- 2x  [J4.x:Dependency Injection in Joomla 4 - Joomla! Documentation](https://docs.joomla.org/J4.x:Dependency_Injection_in_Joomla_4/en)
  - Joomla 4 introduces the practice of Dependency Injection Containers (DIC's) into Joomla. This article aims to explain why we are introducing them and how to use them in Joomla.
  - DIC's have been around in the PHP ecosystem for a long time now to support the goals of dependency injection. For example Symfony [introduced the concept in 2009](http://fabien.potencier.org/do-you-need-a-dependency-injection-container.html).
  - There's a variety of reasons why now is the right time to introduce these into Joomla 4:
    1. **Testing** - one of the themes of Joomla 3 has been buggy releases. We need to be able to test classes and components in an easier fashion. Dependency injection allows significantly easier injection of Mock classes hopefully allowing us to reduce the amount of bugs.
    2. **Reduce the amount of magic in Joomla** - Joomla has a large number of magic files you need to guess the names of. This increases the amount of time people new to Joomla have to take researching these conventions. Exposing a concrete class in extensions allows us to easily test extensions compatibility with other extensions (for example categories and associations).
  - The global container - The Global Dependency injection is very loosely a replacement for the `JFactory` class. However it shouldn't be mistaken for a direct replacement.
- 2x [Dependency Injection: What and Why? - Joomla Community Magazine](https://magazine.joomla.org/issues/2025/december-2025/dependency-injection-what-and-why)
  - f you use Joomla, you may have heard the term “dependency injection”. But what is it and why is it important? I’ll explain it as clearly as possible, to make it understandable for non-coders too.
  - It is the same with software. The ideal is that when you change one part somewhere, it will not affect everything all over the place. We try to limit the effects of changes as much as possible to a well defined area. In other words: we try to reduce coupling.
- [Joomla Dependency Injection Container & Service Providers | cosmiclearn.com](https://www.cosmiclearn.com/joomla/dependency-injection.php)
  - Modern software engineering relies on Inversion of `Control (IoC)` and `Dependency Injection (DI)` to build testable, decoupled, and modular applications.
  - Modern Joomla replaces legacy global singletons (`JFactory::getDbo()`, `JFactory::getApplication()`) with an enterprise `Dependency Injection Container` (`Joomla\DI\Container`) and modular Service Providers.
  - This architectural guide explores service registration, dependency injection, and extension bootstrap architecture.
- [Dependency Injection Container / Service Locator - Joomla Extensions Development - Dionysopoulos.me](https://web.archive.org/web/20260513190524/https://www.dionysopoulos.me/book/concepts-container.html)
  - This article is explaining some of the reasons for using a DIC but very early on the process.
- [Do you need a Dependency Injection Container? | Articles - Fabien Potencier](https://fabien.potencier.org/do-you-need-a-dependency-injection-container.html)
  - Most of the time, you don’t need a Dependency Injection Container to benefit from Dependency Injection.
  - But when you need to manage a lot of different objects with a lot of dependencies, a Dependency Injection Container can be really helpful (think of a framework for instance).

### Changes in Joomla 6 to 7

> In Joomla 7, non-native extensions will not work as the DCI method becomes mandatory.

The `Factory` calls in Joomla are changing and these can be seen in relevant DocBlocks here: [`libraries/src/Factory.php`](https://github.com/joomla/joomla-cms/blob/6.2.2/libraries/src/Factory.php)

The usual example is `Factory::getDbo()`:

```php
/**
 * Global database object
 *
 * @var         DatabaseDriver
 * @since       1.7.0
 *
 * @deprecated  4.3 will be removed in 7.0
 *              Use the database service in the DI container
 *              Example:
 *              Factory::getContainer()->get(DatabaseInterface::class);
 */
public static $database = null;
```

This means:

```php
// Old (deprecated in 4.3, will be removed in 7.0)
$db = Factory::getDbo();

// New (get it from the DI container)
$db = Factory::getContainer()->get(DatabaseInterface::class);
```

### From install to execution: the extension boot process

- **When you install your extension**
  - Joomla becomes aware of your extension and its corresponding folder
  - The extension's namepace prefix is registered/cached in `administrator/cache/autoload_psr4.php`
- **When the extension is requested (i.e. runtime)**
  - *Request*
    1. A request names the extension (e.g. `index.php?option=com_foo`). Joomla then calls `$app->bootComponent('com_foo')`.
  - *Registration*
    1. Joomla loads the *service provider* `<your-extensions-folder>/services/provider.php`, which it expects to be there.
    2. The extension's main class file is declared with a use statement
    3. An anonymous PHP class is returned, which registers your extension into Joomla's DCI with it's specified dependencies. (e.g. Dependencies are Injected)
  - *Execution*
    1. Joomla asks the container (DCI) for the extension's main class with `$container->get(ComponentInterface::class)`. The factory closure in `provider.php` builds it and injects its dependencies (`MVCFactory`, `DispatcherFactory` etc.).
    2. If the class implements `BootableExtensionInterface`, Joomla calls its `boot($container)` method.
    3. The extension object is cached, so later requests in the same page load get the same instance.
    4. For a component, `getDispatcher($app)->dispatch()` runs next. That leads to Controller → Model/View, which are built through the `MVCFactory`.
    5. When a namespaced class is used for the first time, the PSR-4 autoloader resolves it to a file path:
        - The namespace prefix is stripped
        - The `src` folder path is prepended
        - `.php` is added on the end

> **Note:** Plugins and modules work the same way but enter through `bootPlugin()` (via `PluginHelper::importPlugin()`) and `bootModule()`.

### Using the DIC

- **Choosing shared or new**
  - You normally choose at registration:

    ```php
    $container->share(Foo::class, fn($c) => new Foo()); // same object each time
    $container->set(Foo::class, fn($c) => new Foo());   // new object each time
    ```

  - `set()` has `$shared = false` as its default, and `share()` is the shortcut for turning it on.
  - When fetching, you can ask for a new instance:

    ```php
    $foo = $container->getNewInstance(Foo::class);
    ```

  - There is no opposite method to request a shared copy of a non-shared service. Fetch it once and keep the variable.
  - **Two catches with `getNewInstance()`:**†
    1. **Shared and protected:** it has no effect, and you get the existing object back. Many core services are registered this way.
    2. **Shared but not protected:** the new object replaces the stored one, so later `get()` calls return the new one. Code that already holds the old object keeps it.
- **If you need many separate objects**
  - Get a shared factory from the container and let it create them:

    ```php
    use Joomla\CMS\User\UserFactoryInterface;

    $user = $container->get(UserFactoryInterface::class)->loadUserById(42);
    ```

  - This is the usual Joomla pattern, and it avoids both catches.
- **Is it shared or new?**
  - Ask the container:

    ```php
    use Joomla\CMS\Factory;
    use Joomla\Database\DatabaseInterface;

    $container = Factory::getContainer();

    var_dump($container->isShared(DatabaseInterface::class)); // true = same object each time
    ```

  - Or compare two results with `===`, which is only true for the same object:

    ```php
    $a = $container->get(DatabaseInterface::class);
    $b = $container->get(DatabaseInterface::class);

    var_dump($a === $b);
    ```

    - Don't use `==`, because it can be true for two separate objects with equal properties.
  - Or can confirm the clone behaviour with this test:

    ```php
    $container = new \Joomla\DI\Container();
    $object    = new stdClass();

    $container->set('plain', $object);
    $container->share('shared', $object);

    var_dump($container->get('plain') === $object);  // expect false (a clone)
    var_dump($container->get('shared') === $object); // expect true (the original)
    ```

    - `plain` and `shared` are just made up key names for this test. There are not a Joomla term or keyword.
    - The keys can be any string, as long as you use the same one in `get()`:
- **Access Joomla's Global DI Container directly from within your extension**
  - [getContainer - Joomla! CMS 6.2.x - \Joomla\CMS\Factory](https://api.joomla.org/cms-6/classes/Joomla-CMS-Factory.html#method_getContainer)
    - The function's DocBlock information from the API documentation.
    - Get a container object
    - Returns the global service container object, only creating it if it doesn't already exist.
    - This method is only suggested for use in code whose responsibility is to create new services and needs to be able to resolve the dependencies, and should therefore only be used when the container is not accessible by other means. Valid uses of this method include:
      - A static `getInstance()` method calling a factory service from the container, see `Joomla\CMS\Toolbar\Toolbar::getInstance()` as an example
      - An application front controller loading and executing the Joomla application class, see the `cli/joomla.php` file as an example
      - Retrieving optional constructor dependencies when not injected into a class during a transitional period to retain backward compatibility, in this case a deprecation notice should also be emitted to notify developers of changes needed in their code
    - This method is not suggested for use as a one-for-one replacement of static calls, such as replacing calls to `Factory::getDbo()` with calls to `Factory::getContainer()->get(DatabaseInterface::class)`, code should be refactored to support dependency injection instead of making this change.
  - [How to get DI Container of my extension in a controller? - Joomla Stack Exchange](https://joomla.stackexchange.com/questions/33871/how-to-get-di-container-of-my-extension-in-a-controller)
    - Is it possible to access the dependencies that I registered in my `provider.php` file from a controller?
    - If I understand your question correctly you are trying to access your com_mycomponent from the controller of another component.
  - An example piece of code to get the global container in a static function.

    ```php
    use Joomla\CMS\Factory;
    use Joomla\Database\DatabaseInterface;

    class MyHelper
    {
        public static function doSomething(): void
        {

            // Option 1: store the container in a variable, then get the database from it
            $container = Factory::getContainer();
            $db = $container->get(DatabaseInterface::class);

            // Option 2: chained, same result in one line
            //$db = Factory::getContainer()->get(DatabaseInterface::class);

            // your query here
        }
    }
    ```

### FAQ

- **Methods**
  - `set()`
    - Set a resource to the container. If the value is null the resource is removed.
    - This registers the recipes.
    - This defines the instance type (*shared* or *non-shared*) via a parameter. The default is to be *non-shared*
  - `protect()`
    - Shortcut method for creating protected keys.
    - Calls `set()` with `$protected` set to `true`.
  - `share()`
    - Shortcut method for creating shared keys.
    - Calls `set()` with `$shared` set to `true`.
  - `lazy()`
    - Create a lazy proxy factory for given class.
    - A lazy object is an object whose initialization is deferred until its state is observed or modified.
    - Returning a *shared* or *non-shared* instance is not handled by this, but still by `set()`.
    - Currently this is only available in `PHP 8.4+`
  - `get()`
    - This retrieves an object, built by it's specified recipe.
- **Joomla CMS related**
  - [getContainer - Joomla! CMS 6.2.x - \Joomla\CMS\Factory](https://api.joomla.org/cms-6/classes/Joomla-CMS-Factory.html#method_getContainer)
    - The function's DocBlock information from the API documentation.
    - Get a container object
    - Returns the global service container object, only creating it if it doesn't already exist.
- **Joomla Framework DI Package**
  - The Joomla! **Dependency Injection** package provides a powerful [PSR-11](http://www.php-fig.org/psr/psr-11/) compatible Inversion of Control (IoC) Container for your application.
  - [Joomla Framework DI Package | GitHub](https://github.com/joomla-framework/di)
  - [DI Package Documentation | Framework Documentation](https://framework.joomla.org/docs/4.x/di/overview) - Code examples are not highlighted correctly, so does not read easily.
  - [DI Package Documentation | GitHub](https://github.com/joomla-framework/di/blob/4.x-dev/docs/overview.md) - Code examples are normal.
  - [\Joomla\DI - Joomla! Framework 4.x API](https://api.joomla.org/framework-4/namespaces/joomla-di.html) - Classes, Methods and Properties shown in a human readable format with DocBlock information also displayed.
- **When I use `get()` from Joomla's DIC, what is actually returned, an object or text?**
  - Almost always an object. `get()` returns whatever the entry registered under that key provides, so text is possible but unusual. Whether you get the same object each time is decided when the service is registered, not when you call `get()`.
  - What `get()` returns
    - **Function registered:** the function is executed, and you receive its result, not the function itself.
    - **Object registered directly:** you get that same object if it is shared, or a clone of it if it is not.
    - **Other value registered:** you get that value. The return type is documented as `mixed`, so strings or arrays are possible.
    - **Nothing registered:** a `KeyNotFoundException` is thrown.
  - PHP objects are passed around by handle. With a shared service, everyone who calls `get()` receives the same object, so a change made in one place shows up everywhere.

---
---
---

## How the Joomla 6 DI container loads

I don't know if this is useful

### Phase 1: the global container is built

- `includes/app.php:29`
  - Requires `includes/framework.php`.
  - Then loads the QWInstallerTab patch, `class_overrides.php` (line 31).
- `includes/app.php:38`
  - Runs `$container = \Joomla\CMS\Factory::getContainer();`
- `libraries/src/Factory.php:238` – `getContainer()`
  - It is lazy. If `self::$container` is empty, it calls `createContainer()`.
  - It then returns the same cached instance every time.
- `libraries/src/Factory.php:603` – `createContainer()`
  - Runs `new \Joomla\DI\Container()`.
  - Calls `->registerServiceProvider()` once per core provider, in this order:
    - Application
    - Authentication
    - CacheController
    - CaptchaRegistry
    - Config
    - Console
    - EditorsRegistry
    - Database
    - Dispatcher
    - Document
    - Form
    - Input
    - Logger
    - Language
    - Mailer
    - Menu
    - Pathway
    - HTMLRegistry
    - Session
    - Toolbar
    - WebAssetRegistry
    - Router
    - User
  - The providers are in `libraries/src/Service/Provider/`.
- `libraries/vendor/joomla/di/src/ServiceProviderInterface.php`
  - Every provider implements it.
  - It has one method, `register(Container $container)`.
  - `Container::registerServiceProvider()` calls `$provider->register($this)` immediately.
  - `register()` only defines services (`set`, `share`, `alias`). Objects are built later, on the first `->get()`.
- `includes/app.php:47-52`
  - Adds the session aliases (`session.web`, `session`, `JSession` and so on).
  - The application is then created from the container.

### Phase 2: your plugin is booted

- `PluginHelper::importPlugin('installer', ...)` (`libraries/src/Plugin/PluginHelper.php:163`)
  - Calls `PluginHelper::import()` (line 220).
  - That calls `Factory::getApplication()->bootPlugin($name, $type)` (line 233).
- `libraries/src/Extension/ExtensionManagerTrait.php` – `loadExtension()` (line 113)
  - Returns the cached extension if it is already in `ExtensionHelper::$extensions` (line 116).
  - Creates a child container with `$this->getContainer()->createChild()` (line 121).
    - Your plugin gets a child of the global container.
    - This is why core services such as `DatabaseDriver` are available inside your provider.
  - Dispatches `onBeforeExtensionBoot` (line 123).
  - Loads your provider file with `require_once <plugin path>/services/provider.php` (lines 137-141).
  - Calls `$provider->register($container)` (line 145) if the file returns a `ServiceProviderInterface`.
    - Your provider runs `$container->set(PluginInterface::class, $container->lazy(...))`.
    - The closure does not run yet, because it is lazy.
  - Falls back to the legacy loader only if `PluginInterface` was not set (line 150). Yours is set, so this is skipped.
  - Dispatches `onAfterExtensionBoot` (line 164).
  - Resolves the plugin with `$container->get($type)` (line 177).
    - This runs your closure.
    - The closure does `new QWInstallerTab($config)`, then `setApplication($app)`.
  - Calls `boot($container)` if the plugin implements `BootableExtensionInterface` (line 179).
  - Caches the instance in `ExtensionHelper::$extensions` (line 184).
- Back in `PluginHelper::import()`
  - `registerListeners()` runs (line 253).
  - Your event subscriptions are attached to the dispatcher from this point.

### Files touched, in order

- `includes/app.php`
- `includes/framework.php`
- `libraries/src/Factory.php`
- `libraries/src/Service/Provider/*.php`
- `libraries/vendor/joomla/di/src/ServiceProviderInterface.php`
- `libraries/vendor/joomla/di/src/Container.php`
- `libraries/src/Plugin/PluginHelper.php`
- `libraries/src/Extension/ExtensionManagerTrait.php`
- `plugins/installer/qwinstallertab/services/provider.php` (yours)
- `plugins/installer/qwinstallertab/src/Extension/QWInstallerTab.php` (yours)

### What this means for you

- Inside `register(Container $container)` in your provider
  - Use the `$container` you are given.
  - It is the child container and already sees all core services.
- Inside the plugin class
  - Avoid `Factory::getContainer()`.
  - Inject what you need from `provider.php`, for example `$plugin->setDatabase($container->get(DatabaseInterface::class))`.
  - If you do call `Factory::getContainer()`, you get the global container, not your child. Core services still work.

---
---
---

## Resources

### Tutorials

- **General**
  - [Dependency Injection - YouTube | Anthony Ferrara](https://www.youtube.com/watch?v=IKD2-MAkXyQ)
    - This week, we're going to talk about the topic of Dependency Injection in Object oriented code (specifically PHP). You don't need a fancy container to do it, it's actually quite simple to do manually!
  - [Dependency Injection & DI Containers - Full PHP 8 Tutorial - YouTube | Program With Gio](https://www.youtube.com/watch?v=igx3bIl1T_c)
    - In this video, we cover dependency injection in more detail. You will learn what problems dependency injection solves, what are dependency injection containers & so on.
    - Dependency Injection (DI): In software engineering, dependency injection is a technique on which an onject receives other objects that it depeneds on, called dependencies.
    - Dependency Injection (DI) Containers: Simply put, it is a class that has information about other classes.
  - [Dependency Injection Container With & Without Reflection API Autowiring - Full PHP 8 Tutorial - YouTube | Program With Gio](https://www.youtube.com/watch?v=78Vpg97rQwE)
    - In this video, we implement a basic PSR-11 DI container. You will learn how DI containers work behind the scenes, what is autowiring & how to implement reflection API based autowiring.
  - [What is Dependency Injection? | Articles - Fabien Potencier](https://fabien.potencier.org/what-is-dependency-injection.html)
    - This article is part of a series on Dependency Injection in general and on a lightweight implementation of a Container in PHP in particular:
- **Joomla Based**
  - [Dependency Injection in Joomla: The DI Container Explained - Peter Martin](https://petermartin.nl/en/focus-on/joomla/joomla-dependency-injection)
    - How Joomla's dependency injection container works: service providers, child containers, real core examples, testing benefits, and migrating from Factory.
    - A well written tutorial that seems to explain every aspect cleanly.
  - [Dependency Injection: What and Why? - Joomla Community Magazine](https://magazine.joomla.org/issues/2025/december-2025/dependency-injection-what-and-why)
    - If you use Joomla, you may have heard the term “dependency injection”. But what is it and why is it important? I’ll explain it as clearly as possible, to make it understandable for non-coders too.
    - Sections: Modularity, Interface, Instantiation, A tightly coupled "IKEAA" car, Dependency Injection, More decoupling using interfaces, Constructor and Setter Injection, Dependency Injection Container, Misuse of the DI-container, Service provider, MVCFactory, Key takeaways.
  - [Dependency Injection | Joomla! Programmers Documentation](https://manual.joomla.org/docs/general-concepts/dependency-injection/)
    - Covers the concepts of this technology over many pages.
  - [The Dependency Injection Container | Joomla! Programmers Documentation](https://manual.joomla.org/docs/general-concepts/dependency-injection/DIC/)
    - The Joomla Dependency Injection Container, DIC for short, is basically a repository of key-value pairs where...
  - [Module Development Tutorial - Step 8 Dependency Injection | Joomla! Programmers Documentation](https://manual.joomla.org/docs/building-extensions/modules/module-development-tutorial/step8-dependency-injection/)
    - In this step we describe the Joomla principles of Extension and Dispatcher classes, and Dependency Injection, and explain the services/provider.php file.
  - [J4.x:Dependency Injection in Joomla 4 - Joomla! Documentation](https://docs.joomla.org/J4.x:Dependency_Injection_in_Joomla_4/en)
    - Joomla 4 introduces the practice of Dependency Injection Containers (DIC's) into Joomla. This article aims to explain why we are introducing them and how to use them in Joomla.
    - This article also covers the basic concepts.
  - [Joomla 4 Dependency Injection - YouTube | Robbie Jackson](https://www.youtube.com/watch?v=Y2oe73C1Q54)
    - 4th video looking at Joomla 4 concepts relating to upgrading components from Joomla 3.
  - [Joomla 4 services/provider.php - YouTube | Robbie Jackson](https://www.youtube.com/watch?v=n2fdf2szI_A)
    - Explanation of what the services/provider.php file is, walking through what happens when it's run.
  - [Service Provider - Joomla Extensions Development - Dionysopoulos.me](https://web.archive.org/web/20260718022204/https://www.dionysopoulos.me/book/plg-services.html)
    - As discussed in a previous section, the service provider file is mandatory for Joomla 4 native plugins, lives in the plugin's `services` folder and always named `provider.php`.
    - This gives a basic example and explains it.

### Glossary

- **Dependency Injection (DI)**
  - [Dependency injection | Wikipedia](https://en.wikipedia.org/wiki/Dependency_injection)
  - [Dependency Injection (DI) Design Pattern - GeeksforGeeks](https://www.geeksforgeeks.org/system-design/dependency-injectiondi-design-pattern/)
- **Dependency Injection Container (DCI)**
  - A Dependency Injection Container (DCI) is a design pattern used in software development to manage the instantiation and configuration of objects (called services) that other objects depend on. It allows for loose coupling between classes, improving code reusability, maintainability, and testability. The container automatically injects dependencies into the objects, simplifying the management of complex relationships and reducing the need for hard-coded dependencies. This approach is often used in frameworks to facilitate program composition and maintain a clean architecture.
- **Dependency Inversion Principle**
- **Inversion of Control (IoC)**
  - Inversion of Control is a principle used by frameworks as a way to allow developers to extend the framework or create applications using it. The basic idea is that the framework is aware of the programmer's objects and makes invocations on them.
  - This is the opposite of using an API, where the developer's code makes the invocations to the API code. Hence, frameworks invert the control: it is not the developer code that is in charge, instead the framework makes the calls based on some stimulus.
  - You have probably been in situations where you have developed under the light of this principle, even though you were not aware of it.
  - This is taken from [Windsor documentation](http://docs.castleproject.org/Windsor.MainPage.ashx)
- **Inversion of Control Container**
  - An Inversion of Control Container uses the principle stated above to (in a nutshell) manage classes. That is, their creation, destruction, lifetime, configuration, and dependencies. This way classes do not need to obtain and configure the classes they depend on. This dramatically reduces coupling in a system and, as a consequence, simplifies reuse and testability.
  - There is some confusion created by people that think that 'Inversion of Control' is a synonym for 'Inversion of Control Container'. As stated, Inversion of control is a broader principle.
  - Often people think that it is all about "injection", and broadcast that this is the primary purpose of IoC containers. In fact, "injection" is a consequence, a means to decouple, not the primary purpose.
  - This is taken from [Windsor documentation](http://docs.castleproject.org/Windsor.MainPage.ashx)
- **Lazy Objects**
  - Joomla has the code to use these, but it is not mandatory yet becasue Joomla 6 supports PHP `8.3.0` --> `8.4.0`.
    - <https://github.com/joomla-framework/di/blob/850018be7c70e29317c5e2df9d907a57d8b5db30/src/Container.php#L639-L657>
  - [Lazy Objects - PHP Manual](https://www.php.net/manual/en/language.oop5.lazy-objects.php)
    - A lazy object is an object whose initialization is deferred until its state is observed or modified. Some use-case examples include dependency injection components that provide lazy services fully initialized only if needed, ORMs providing lazy entities that hydrate themselves from the database only when accessed, or a JSON parser that delays parsing until elements are accessed.
    - Lazy objects were introduced in PHP 8.4.
  - [Lazy Objects - The Dependency Injection Container | Joomla! Programmers Documentation](https://manual.joomla.org/docs/general-concepts/dependency-injection/DIC/#lazy-objects)
    - Since version 8.4 PHP supports the concept of [lazy objects](https://www.php.net/manual/en/language.oop5.lazy-objects.php), and you can store entries in the DIC to create lazy objects.
- **PHP-11 Standard**
  - [PSR-11: Container interface - PHP-FIG](https://www.php-fig.org/psr/psr-11/)
- **Singleton**
  - [Why the Poor Old Singleton was Banned - Joomla Community Magazine™](https://magazine.joomla.org/issues/2014/july-2014/why-the-poor-old-singleton-was-banned)
- **Setter**
  - [What are getters and setters methods in PHP ? - GeeksforGeeks](https://www.geeksforgeeks.org/php/what-are-getters-and-setters-methods-in-php/)
