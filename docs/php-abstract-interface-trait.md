# PHP Abstrct Classes, Interfaces and Traits

What are they, how should I use them? You are most likely reading this becasue you are trying to understand how the new Joomla DI system works but this information is also useful for other PHP projects.

## When to use Traits, Interfaces, and Abstract Classes in PHP

A lot of this is based on this: [When to use Traits, Interfaces, and Abstract Classes in PHP - YouTube | Andrew Schmelyun](https://www.youtube.com/watch?v=x9bj30cWolA)

- PHP only allows single inheritence.
- **Traint**
  - A trait is applied by putting a `use` statement in the class body. By convention thought it goes at the top. The [PSR-12](https://www.php-fig.org/psr/psr-12/) style guide says trait use statements go on the line right after the class's opening brace, so readers can see straight away what the class pulls in. Formatters such as PHP-CS-Fixer or Laravel Pint may move it there for you, depending on your rules.

      ```php
      use App\Traits\HasMenu; // namespace import, only needed if it's in a different namespace

      class Restaurant
      {
          use HasMenu; // actually applies the trait
      }
      ```

    - The two `use` statements do different things.
    - The one at the top of the file only imports the name, while the one inside the class pulls in the trait's methods and properties.
    - If you only have the top one, the methods won't exist on your class.
  - If you implment a trait, you are not inheriting from it but merging the 2 files so you can use both the poperties and methods of both as part of your class.
  - If you have a function or property, in you class that is in the trait, the class one wins.
  - A trait cannot be instanciated.
  - When you "override" a property or function because it is present in your class, you cannot access the traits property or function using `parent::`
    - This is because you do not inherit a trait and you can also have many traits on one class.
    - To access a traits function in this case you can use aliases as follows

      ```php
      use InstallerScriptTrait {
        InstallerScriptTrait::preflight as iScriptTraitPre;
        InstallerScriptTrait::postflight as iScriptTraitPost;
      };
      ```

- **Interface**
  - An interface is implemented as follows:

      ```php
        class Play extends Event implements SeatingContract {}
      ```

  - Is used to enforce the presense of methods. A programming paradigm rather than functionality.
  - Can only have method signatures, no functionality.

      ```php
      interface PricingContract
      {
          // Example method signature
          public function getPrice();

          // Example method signature with parameters
          public function getPrice($amount, string $currency): bool;

      }
      ```

  - A trait cannot implement an interface.
  - A PHP trait is a reusable bundle of methods (and properties) that you can drop into any class, without using inheritance.
- **Abstract**
  - Cannot be instanciated on its own.
  - can only be extended by other classes.
  - Useful for delivering shared code, but when dependant on child code.
  - Behaves like a mixture of a trait and an interface.
  - You can right real working functions that can be used aswell as place holders for required functions like in an interface.

      ```php
      abstract class Event
      {
          // Example abstract method
          abstract public function getPrice();

          // Regular method
          public function shoMeTheMoney()
          {
              echo 'Money;
          }
      }
      ```

## In an interface, when I define a method signature, are parameters ignored, or can they be used to further specify restrictions?

Parameters are not ignored. They're part of the contract, and PHP enforces them: a class whose method signature isn't compatible with the interface causes a fatal error.

```php
interface PaymentGateway
{
    public function charge(int $amount, string $currency = 'USD'): bool;
}

class StripeGateway implements PaymentGateway
{
    public function charge(int $amount, string $currency = 'USD'): bool
    {
        return true;
    }
}
```

**What's enforced**

- **Parameter count:** the implementation must accept every argument the interface allows.
- **Parameter types:** they must be the same or wider. `int` can become `int|string`, but not the reverse.
- **Return type:** it must be the same or narrower. `?User` can become `User`, but not the reverse.
- **Optional parameters:** these must stay optional.
- **By-reference (`&$x`) and `static`:** these must match.

**What an implementation can change**

It can add extra parameters, as long as they're optional:

```php
// OK
public function charge(int $amount, string $currency = 'USD', ?string $note = null): bool

// Fatal error: the extra parameter is required
public function charge(int $amount, string $currency, string $note): bool
```

**What isn't enforced**

- **Parameter names:** you can rename `$amount` to `$cents` without an error. Avoid it, though, because since PHP 8.0 a caller using named arguments, such as `charge(amount: 500)`, would break.
- **Default values:** the implementation can use a different default, and that's the one that applies at runtime. Keep them the same to avoid surprises.
- **Docblocks:** PHP ignores these, but IDEs and tools like PHPStan and Psalm use them. They're useful for details PHP's types can't express:

```php
/**
 * @param positive-int $amount Amount in cents
 * @param list<string> $tags
 */
public function charge(int $amount, array $tags): bool;
```

So yes, use parameters to specify the contract, and add types to them. An untyped `$amount` only enforces that the parameter exists, while `int $amount` also enforces what it accepts.
