# 4. Become a seller

## Start with the marketplace story

Mia wants to list a hand-carved bowl. Before Market Workshop can remember who owns that listing, Mia needs an account. Register with a name, email address, and password, then sign out and sign back in. Follow the form values through the code and notice where the password changes before it reaches the database.

## Follow registration

1. The sign-up page is rendered by resources/views/auth/register.blade.php.
2. Its POST request reaches the register route in routes/web.php.
3. RegisterRequest checks the name, unique email, and confirmed password.
4. RegisteredUserController creates the User model from validated fields.
5. The User model's password cast hashes the password before Eloquent stores it.
6. Auth::login starts the seller's browser session, and the controller regenerates the session identifier.

The password should never be stored as readable text. Laravel's password cast makes the hashing step part of the model's write path. The form submits password and password_confirmation; the confirmed rule checks they match, but only password is stored.

## Follow sign-in

The login form sends the email and password to AuthenticatedSessionController. Auth::attempt asks Laravel's configured session guard to find the account and check the submitted password against its stored hash. On success, regenerate the session identifier before redirecting. On failure, the app returns one general error and remembers only the email address.

The routes also show two different middleware ideas:

- guest keeps signed-in users out of the registration and login pages.
- auth protects sign-out and the listing forms from visitors who have not signed in.

The login POST route uses Laravel's throttle middleware to limit repeated attempts. The sample project uses a simple limit of five attempts per minute; production authentication may need a key based on both account and address.

## Explore the files

| File | What it does in Mia's account story |
| --- | --- |
| routes/web.php | Separates guest pages from signed-in seller actions |
| app/Http/Requests/RegisterRequest.php | Validates new seller details before writing |
| app/Http/Requests/LoginRequest.php | Checks the shape of submitted credentials |
| app/Http/Controllers/RegisteredUserController.php | Creates the account and signs the seller in |
| app/Http/Controllers/AuthenticatedSessionController.php | Starts and ends the browser session |
| app/Models/User.php | Hashes password values through its cast |

Read Laravel's [authentication guide](https://laravel.com/docs/13.x/authentication) after tracing the flow. The app uses Laravel's session-based browser authentication directly so students can see the small set of moving parts.

## Try it

1. Register a second seller with your own email.
2. Sign out and sign back in.
3. Submit a password that is too short or a duplicate email and read the validation message.
4. Try the local demo account from the root README.
5. Look at the database password value and compare it with the password you entered.

**Checkpoint:** Why does successful login regenerate the session identifier? Find the call in the controller and explain what it changes for the browser session.

This learning app does not include email verification or password recovery. Add those before using its accounts for a real public service.
