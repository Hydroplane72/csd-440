# What function can be used to determine if a specific character exists in a string?
## What function is it?
The function used to determine whether a specific character exists in a string is PHP's `strpos()`. The `strpos()` function returns the position of the first occurrence of a substring in a string. If the substring is not found, it returns `false`.

## How do you use it?

You can use the `strpos()` function by passing the string you want to search in as the first argument and the character or substring you want to search for as the second argument. For example:
```php
$position = strpos("hello world", "o");
// See here: https://www.php.net/manual/en/function.strpos.php
// For why we use === false
if ($position === false) {
    echo "Character not found";
} else {
    echo "Character found at position: ". $position;
}
```

You would use the `strpos()` function to check if a specific character or substring exists within a string. It is useful for conditional checks, such as determining if a string contains a certain word or character before performing further operations.


# What function is used to split a string into an indexed array?
## What function is it?
The function used to split a string into an indexed array is PHP's `explode()`. The `explode()` function splits a string by a specified delimiter and returns an array of strings.

## How do you use it?
You can use the `explode()` function by passing the delimiter as the first argument and the string you want to split as the second argument. For example:
```php
$string = "apple,banana,cherry";
$array = explode(",", $string);
print_r($array);
```

## Why would you use it?
You would use the `explode()` function when you need to break a string into smaller parts based on a specific delimiter. This is particularly useful for processing data formatted in a specific way, such as CSV files or user input containing multiple values separated by commas or other delimiters. By converting the string into an array, you can easily manipulate and access individual elements of the data. In very old systems, you would often see data stored in a single field and separated by a delimiter, so this function is very useful for parsing that data into a more manageable format. There is a name we have for it at work, we call it "occurs data" because it is data that occurs in a single field multiple times and is separated by a delimiter or fixed length.