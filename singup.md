creat a login singup page in manue bar in between the contect and login buttonalso creat a both pages name as login.php and singup.php .follow the them of the website for the both page.

<!-- login.php -->

inide the login page creat a text box and button of login (use standered size and layout)bellow the login button creat ane more button with text login with google and also add google logo.
<!-- singup.php -->
creat text boxes detail is as follow:
 first name,
 last name,
 date of birth,
 email,
 password reentered password,
 also creat singup button with text singup with google and also add logo... use or build database or php code.

<!-- database.singup-->
creat a table names as singup-users in the database of resturant-db fields ere as follow.
id(int outo-increament)
first name(varchar)
last name(varchar)
date of birth(varchar)
email(varchar)
password(varchar)
reenterd password(varchar)


from singup page collect all data and insert into singup-user before insertng data in table check email if already exist and also before submitting data to table match passwored and reenterd password and insert password and insert password did not match through error on elert box if both  if both condition matches redirect to login.php and also creat alert box with text showing data submitted 

<!--delete method-->
add a delete mathod to my returent website project using php and mysql.
requirements:
on the queries.php add delete botton in front of evry row in the table .
on click, delete that recored from user-input table using its id , show confirmation alert , then refresh the page . login is requred.

<!-- queries.php -->

Check my login file to see which `$_SESSION` variable is set on login, and apply these 3 rules:

1. Start `session_start()` at the top of `index.php` (rename `index.html` to `index.php` if needed), `quires.php`, and all pages.
2. Keep the same navbar across all pages so it never disappears on `quires.php`, and show the "Queries" (`quires.php`) link in the navbar ONLY if the user's `$_SESSION` is set (hide it for logged-out users).
3. Protect `quires.php` at the top: if the user's `$_SESSION` is not set, redirect to `login.php`.

Inspect my login file to detect the exact `$_SESSION` variable set on login, and apply these 2 rules:

1. **Always Show "Queries" in Navbar:** Keep the "Queries" (`quires.php`) link permanently visible in the navigation bar across ALL pages (`index.php`, `quires.php`, etc.)—do NOT wrap it in any `if (isset($_SESSION...))` condition, so it never disappears from the menu. Ensure the navbar stays consistent on every page.
2. **Open Only When Logged In:** At the very top of `quires.php`, start `session_start()` and check the user's `$_SESSION`. If the user is NOT logged in, redirect them to `login.php` (`header("Location: login.php"); exit();`) so `quires.php` only opens for logged-in users.

<!--rate-limiting-->
exact table inside all database named the table field-login-attampt field are s follow id(nt,auto),(singup user-id(int)),ip adress(varchar),login time (timstamp),login-attampt(int).

if user click login or singup button check that if email is present if yes and password match then make it login is normal if email did not  match and user for the count of 5 time with as same ip under 1 minut disabble the acces to website with alart "try again in 5 minutes" if email match and user keep trying to login with randome password 
check the also if attapmt pasword 1 minutes do the sme.

if a user tries to predict username or password again and again and sing in with the same ip and email, block that      


