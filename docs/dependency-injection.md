# Dependency Injection

In this article I will go through dependency injection and how this works in Joomla and why this technology was introducted.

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

------------------------------------------------------
------------------------------------------------------
------------------------------------------------------

## Joomla's DCI Implementation

We now understand the technology, so this understanding needs to be paired with Joomla.

## Why

So why did joomla move to using *dependency injection* and therefore implement a *dependency injection container*?



## What does this mean

in joomla 7, non-noative extesnio will not work as the DCI method is mandartory



## services/provider.php - the Joomla DCI entry point


protect and share are alialses  for a specifc set() command

currenly objects are stired, but in php 8.4 a n ew lazy option is avaialbe where a ghost value can be set eg lazyObject, so this is a future thing for J6 becasue you can install J6 wiht php

Tehre are different types of injections dependencies: Constructor, Method ...

services/provider.php is the entry point of the extension and  where the DCI is instanciated for the purposes of eexecuting/building the jooomla extension




# Why does joomla use DCI now?

> I want to give the simple reason here why joomla now uses DCI, the benefits.

- Dependency Injection was introduced in Joomla 4 to try to enable better testing of the Joomla code.
- We need to be able to test classes and components in an easier fashion. Dependency injection allows significantly easier injection of Mock classes hopefully allowing us to reduce the amount of bugs.
- [J4.x:Dependency Injection in Joomla 4 - Joomla! Documentation](https://docs.joomla.org/J4.x:Dependency_Injection_in_Joomla_4/en)
  - Joomla 4 introduces the practice of Dependency Injection Containers (DIC's) into Joomla. This article aims to explain why we are introducing them and how to use them in Joomla.
  - DIC's have been around in the PHP ecosystem for a long time now to support the goals of dependency injection. For example Symfony [introduced the concept in 2009](http://fabien.potencier.org/do-you-need-a-dependency-injection-container.html).
  - There's a variety of reasons why now is the right time to introduce these into Joomla 4:
    1. **Testing** - one of the themes of Joomla 3 has been buggy releases. We need to be able to test classes and components in an easier fashion. Dependency injection allows significantly easier injection of Mock classes hopefully allowing us to reduce the amount of bugs.
    2. **Reduce the amount of magic in Joomla** - Joomla has a large number of magic files you need to guess the names of. This increases the amount of time people new to Joomla have to take researching these conventions. Exposing a concrete class in extensions allows us to easily test extensions compatibility with other extensions (for example categories and associations).
  - The global container - The Global Dependency injection is very loosely a replacement for the `JFactory` class. However it shouldn't be mistaken for a direct replacement.
- [Do you need a Dependency Injection Container? | Articles - Fabien Potencier](https://fabien.potencier.org/do-you-need-a-dependency-injection-container.html)
  - Most of the time, you don’t need a Dependency Injection Container to benefit from Dependency Injection.
  - But when you need to manage a lot of different objects with a lot of dependencies, a Dependency Injection Container can be really helpful (think of a framework for instance).
- [Joomla Dependency Injection Container & Service Providers | cosmiclearn.com](https://www.cosmiclearn.com/joomla/dependency-injection.php)
  - Modern software engineering relies on Inversion of `Control (IoC)` and `Dependency Injection (DI)` to build testable, decoupled, and modular applications.
  - Modern Joomla replaces legacy global singletons (`JFactory::getDbo()`, `JFactory::getApplication()`) with an enterprise `Dependency Injection Container` (`Joomla\DI\Container`) and modular Service Providers.
  - This architectural guide explores service registration, dependency injection, and extension bootstrap architecture.
- [Dependency Injection Container / Service Locator - Joomla Extensions Development - Dionysopoulos.me](https://web.archive.org/web/20260513190524/https://www.dionysopoulos.me/book/concepts-container.html) - This article is explaining some of the reasons for using a DIC


## Using the DIC

- set,get,share,protected - checks
- how do i access a container on my component
- **Misc**
  - [How to get DI Container of my extension in a controller? - Joomla Stack Exchange](https://joomla.stackexchange.com/questions/33871/how-to-get-di-container-of-my-extension-in-a-controller) - I am migrating to Joomla 4/5 and have a question after reading the documentation. Is it possible to access the dependencies that I registered in my `provider.php` file from a controller?


------------------------------------------------------
------------------------------------------------------
------------------------------------------------------


## Resources

### Tutorials

- **General**
  - [Dependency Injection - YouTube | Anthony Ferrara](https://www.youtube.com/watch?v=IKD2-MAkXyQ)
    - This week, we're going to talk about the topic of Dependency Injection in Object oriented code (specifically PHP). You don't need a fancy container to do it, it's actually quite simple to do manually!
  - [Dependency Injection in Joomla: The DI Container Explained - Peter Martin](https://petermartin.nl/en/focus-on/joomla/joomla-dependency-injection)
    - How Joomla's dependency injection container works: service providers, child containers, real core examples, testing benefits, and migrating from Factory.
    - A well written tutorial that seems to explain every aspect cleanly.
  - [Dependency Injection & DI Containers - Full PHP 8 Tutorial - YouTube | Program With Gio](https://www.youtube.com/watch?v=igx3bIl1T_c)
    - In this video, we cover dependency injection in more detail. You will learn what problems dependency injection solves, what are dependency injection containers & so on.
  - [Dependency Injection Container With & Without Reflection API Autowiring - Full PHP 8 Tutorial - YouTube | Program With Gio](https://www.youtube.com/watch?v=78Vpg97rQwE)
    - In this video, we implement a basic PSR-11 DI container. You will learn how DI containers work behind the scenes, what is autowiring & how to implement reflection API based autowiring.
  - [Dependency Injection: What and Why? - Joomla Community Magazine](https://magazine.joomla.org/issues/2025/december-2025/dependency-injection-what-and-why)
    - If you use Joomla, you may have heard the term “dependency injection”. But what is it and why is it important? I’ll explain it as clearly as possible, to make it understandable for non-coders too.
  - [Dependency Injection | Joomla! Programmers Documentation](https://manual.joomla.org/docs/general-concepts/dependency-injection/) - Covers the concepts of this technology over many pages.
  - [The Dependency Injection Container | Joomla! Programmers Documentation](https://manual.joomla.org/docs/general-concepts/dependency-injection/DIC/) - The Joomla Dependency Injection Container, DIC for short, is basically a repository of key-value pairs where...
  - [Module Development Tutorial - Step 8 Dependency Injection | Joomla! Programmers Documentation](https://manual.joomla.org/docs/building-extensions/modules/module-development-tutorial/step8-dependency-injection/) - In this step we describe the Joomla principles of Extension and Dispatcher classes, and Dependency Injection, and explain the services/provider.php file.
  - [J4.x:Dependency Injection in Joomla 4 - Joomla! Documentation](https://docs.joomla.org/J4.x:Dependency_Injection_in_Joomla_4/en)
    - Joomla 4 introduces the practice of Dependency Injection Containers (DIC's) into Joomla. This article aims to explain why we are introducing them and how to use them in Joomla.
    - This article also covers the basic concepts.
  - [What is Dependency Injection? | Articles - Fabien Potencier](https://fabien.potencier.org/what-is-dependency-injection.html) - This article is part of a series on Dependency Injection in general and on a lightweight implementation of a Container in PHP in particular:
- **Robbie Jackson**
  - [Joomla 4 Dependency Injection - YouTube | Robbie Jackson](https://www.youtube.com/watch?v=Y2oe73C1Q54)
    - 4th video looking at Joomla 4 concepts relating to upgrading components from Joomla 3.
  - [Joomla 4 services/provider.php - YouTube | Robbie Jackson](https://www.youtube.com/watch?v=n2fdf2szI_A)
    - Explanation of what the services/provider.php file is, walking through what happens when it's run.
- **Joomla Specific**
  - [Service Provider - Joomla Extensions Development - Dionysopoulos.me](https://web.archive.org/web/20260718022204/https://www.dionysopoulos.me/book/plg-services.html)
    - As discussed in a previous section, the service provider file is mandatory for Joomla 4 native plugins, lives in the plugin's `services` folder and always named `provider.php`.
    - This gives a basic example and explains it.
- **PHP Standard**
  - [PSR-11: Container interface - PHP-FIG](https://www.php-fig.org/psr/psr-11/)
- **Joomla Framework DI Package**
  - The Joomla! **Dependency Injection** package provides a powerful [PSR-11](http://www.php-fig.org/psr/psr-11/) compatible Inversion of Control (IoC) Container for your application.
  - [Joomla Framework DI Package | GitHub](https://github.com/joomla-framework/di)
  - [DI Package Documentation | Framework Documentation](https://framework.joomla.org/docs/4.x/di/overview) - Code examples are not highlighted correctly, so does not read easily.
  - [DI Package Documentation | GitHub](https://framework.joomla.org/docs/4.x/di/overview) - Code examples are normal.
  - [\Joomla\DI - Joomla! Framework 4.x API](https://api.joomla.org/framework-4/namespaces/joomla-di.html) - Classes, Methods and Properties shown in a human readable format with DocBlock informartion also displayed.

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
- **Service locator pattern**
  - [Service locator pattern | Wikipedia](https://en.wikipedia.org/wiki/Service_locator_pattern)
- **Lazy Objects**
  - Joomla has the code to use these, but it is not mandatory yet becasue Joomla 6 supports PHP `8.3.0` --> `8.4.0`.
    - <https://github.com/joomla-framework/di/blob/850018be7c70e29317c5e2df9d907a57d8b5db30/src/Container.php#L639-L657>
  - [Lazy Objects - PHP Manual](https://www.php.net/manual/en/language.oop5.lazy-objects.php)
    - A lazy object is an object whose initialization is deferred until its state is observed or modified. Some use-case examples include dependency injection components that provide lazy services fully initialized only if needed, ORMs providing lazy entities that hydrate themselves from the database only when accessed, or a JSON parser that delays parsing until elements are accessed.
    - Lazy objects were introduced in PHP 8.4.
  - [Lazy Objects - The Dependency Injection Container | Joomla! Programmers Documentation](https://manual.joomla.org/docs/general-concepts/dependency-injection/DIC/#lazy-objects)
    - Since version 8.4 PHP supports the concept of [lazy objects](https://www.php.net/manual/en/language.oop5.lazy-objects.php), and you can store entries in the DIC to create lazy objects.
