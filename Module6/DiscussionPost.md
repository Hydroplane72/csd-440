
# Illustrate the syntax used to declare a class in PHP.
## What is the syntax used to declare a class in PHP?

The syntax to declare a class in PHP is as follows:

```php
class ClassName {
    // Properties
    public $property1;
    private $property2;

    // Methods
    public function method1() {
        // Method code
    }

    private function method2() {
        // Method code
    }
}
```



## How does using a class in PHP differ from using a function?:
Using a class in PHP allows you to create objects that encapsulate both data (properties) and behavior (methods), while a function is a standalone block of code that performs a specific task. Classes enable object-oriented programming, allowing for better organization, reusability, and maintainability of code. Functions, on the other hand, are more procedural and do not have the same level of structure or encapsulation as classes.

## Why would you use a class in PHP?

Using a class in PHP allows you to create reusable and modular code. It helps in organizing related properties and methods together, promotes code reusability through inheritance, and supports encapsulation, which enhances code maintainability and security. Classes are fundamental to object-oriented programming, enabling developers to model real-world entities and their interactions effectively.

# Explain the term garbage collection.

## What is garbage collection in PHP?
Garbage collection in PHP is a process by which the PHP engine automatically manages memory by identifying and freeing up memory that is no longer in use. It helps to prevent memory leaks by cleaning up objects that are no longer referenced, ensuring that the application runs efficiently without consuming unnecessary resources.

## How does garbage collection work in PHP?
Garbage collection in PHP works by using a reference counting mechanism. Each object has a reference count, which is incremented when a new reference to the object is created and decremented when a reference is removed. When the reference count drops to zero, the object is no longer accessible and can be safely destroyed. PHP also has a cyclic garbage collector to handle circular references, ensuring that memory used by objects involved in reference cycles is properly reclaimed.

## Why is garbage collection important in PHP?
Garbage collection is important in PHP because it helps manage memory efficiently, preventing memory leaks and ensuring that the application does not consume more memory than necessary. This is crucial for long-running scripts and applications with high memory usage, as it helps maintain performance and stability.

## Running garbage collection in PHP:

In PHP, garbage collection is typically handled automatically by the engine. However, developers can manually trigger garbage collection using the `gc_collect_cycles()` function. This function forces the garbage collector to run and clean up any circular references that may exist.
