# MySQL and MySQLi in PHP

## What is MySQL and MySQLi in PHP?
MySQL is a relational database management system (RDBMS) that allows you to store and manage data in a structured format. It is widely used in web applications to handle data storage and retrieval. MySQLi (MySQL Improved) is an extension of the original MySQL extension in PHP, providing an improved interface for interacting with MySQL databases. MySQLi offers enhanced features, better performance, and support for prepared statements, which help prevent SQL injection attacks.

## How does MySQL differ from MySQLi in PHP?
MySQL is the original extension for interacting with MySQL databases in PHP, but it is now deprecated and lacks many modern features. MySQLi, on the other hand, is an improved extension that provides a more robust and secure way to interact with MySQL databases. MySQLi supports both procedural and object-oriented programming, prepared statements, and transactions, making it a better choice for modern PHP applications.

## Why would you use MySQLi over MySQL in PHP?
MySQLi is preferred over the old MySQL extension because it provides a more secure and efficient way to interact with MySQL databases. It supports prepared statements, which help prevent SQL injection attacks, and offers both procedural and object-oriented interfaces. Additionally, MySQLi supports transactions, multiple statements, and enhanced debugging capabilities, making it a better choice for modern PHP applications.
The MySQL extension is deprecated and was removed entirely in PHP 7.0, so using MySQLi is essential for maintaining compatibility with current and future versions of PHP.

Here is a list of things MySQLi offers over MySQL:
- Prepared statements 
- Transactions
- Stored procedures
- Multiple statements
- Improved error handling
- Ability to handle Modern MySQL features like character sets and collations


## mysqli_connect function
The `mysqli_connect()` function is used to establish a connection to a MySQL database using the MySQLi extension in PHP. It takes several parameters, including the hostname, username, password, and database name. If the connection is successful, it returns a MySQLi object that can be used to interact with the database. If the connection fails, it returns `false`.

Here is an example of how to use the `mysqli_connect()` function:

```php
$host = "localhost";
$user = "username";
$password = "password";
$database = "database_name";
$conn = mysqli_connect($host, $user, $password, $database);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
```

## mysqli_select_db function
The `mysqli_select_db()` function is used to select a specific database to work with after establishing a connection to the MySQL server using the MySQLi extension in PHP. It takes two parameters: the MySQLi connection object and the name of the database you want to select. If the database selection is successful, it returns `true`; otherwise, it returns `false`.

Here is an example of how to use the `mysqli_select_db()` function:

```php
$conn = mysqli_connect($host, $user, $password);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

if (!mysqli_select_db($conn, $database)) {
    die("Database selection failed: " . mysqli_connect_error());
}
```

## mysqli_close function
The `mysqli_close()` function is used to close an open connection to a MySQL database using the MySQLi extension in PHP. It takes one parameter, which is the MySQLi connection object. Closing the connection is important to free up resources and ensure that the database server can handle other connections efficiently.

Here is an example of how to use the `mysqli_close()` function:

```php
mysqli_close($conn);
```