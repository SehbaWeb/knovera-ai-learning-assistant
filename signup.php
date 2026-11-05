<?php
require_once __DIR__ . '/php/session.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up | Knovera</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <link rel="stylesheet" href="css/base.css">
    <link rel="stylesheet" href="css/auth.css">
</head>
<body class="auth-page">

    <header class="auth-header">
        <a class="back-link" href="chat.php">
            <img class="back-link__icon" src="icons/login-sign%20up/arrow.svg" alt="">
            Home page
        </a>
    </header>

    <main class="auth-main">
        <section class="auth-card auth-card--narrow">

            <div class="brand-block brand-block--stacked">
                <div class="brand">
                    <img class="brand__logo" src="icons/logo.svg" alt="">
                    <span class="brand__name">Knovera</span>
                </div>
                <p class="brand__tagline">Make Knowledge Yours.</p>
            </div>

            <div class="auth-intro auth-intro--center">
                <h1 class="auth-intro__title">Start your learning journey</h1>
                <p class="auth-intro__text">Learn new concepts, create smart notes, and test your knowledge with AI.</p>
            </div>

            <div id="formMessage" class="form-message" role="alert">
                <?php
                if (!empty($_SESSION['auth_error'])) {
                    echo htmlspecialchars($_SESSION['auth_error']);
                    unset($_SESSION['auth_error']);
                }
                ?>
            </div>

            <form id="signupForm" class="auth-form" action="php/register.php" method="POST">

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>"
                >

                <div class="form-group">
                    <label class="form-label" for="name">Full name</label>
                    <input class="form-input" type="text" id="name" name="name"
                           placeholder="Enter your full name" maxlength="100"
                           autocomplete="name" required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="email">Email address</label>
                    <input class="form-input" type="email" id="email" name="email"
                           placeholder="Enter your email" autocomplete="email" required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="password">Password</label>
                    <div class="input-wrap">
                        <input class="form-input" type="password" id="password" name="password"
                               placeholder="Enter your password" minlength="8"
                               autocomplete="new-password" required>
                        <button class="input-toggle" type="button" aria-label="Show password">
                            <img src="icons/login-sign%20up/eye.svg" alt="">
                        </button>
                    </div>
                    <p class="form-hint">
                        <img src="icons/login-sign%20up/alert.svg" alt="">
                        Use at least 8 characters.
                    </p>
                </div>

                <div class="form-group">
                    <label class="form-label" for="confirm_password">Confirm password</label>
                    <div class="input-wrap">
                        <input class="form-input" type="password" id="confirm_password" name="confirm_password"
                               placeholder="Re-enter your password" minlength="8"
                               autocomplete="new-password" required>
                        <button class="input-toggle" type="button" aria-label="Show password">
                            <img src="icons/login-sign%20up/eye.svg" alt="">
                        </button>
                    </div>
                </div>

                <label class="checkbox checkbox--tinted">
                    <input class="checkbox__input" type="checkbox" name="terms" required>
                    <span>I agree to the <a href="#">Terms of Service</a> and <a href="#">Privacy Policy</a>.</span>
                </label>

                <button class="btn btn--primary" type="submit">
                    Create Account <i class="fa-solid fa-arrow-right"></i>
                </button>

                <div class="divider">OR</div>

                <button class="btn btn--tinted" type="button">
                    <svg class="btn__icon" viewBox="0 0 48 48" aria-hidden="true">
                        <path fill="#EA4335" d="M24 9.5c3.5 0 6.6 1.2 9.1 3.6l6.8-6.8C35.8 2.4 30.3 0 24 0 14.6 0 6.5 5.4 2.6 13.2l7.9 6.1C12.4 13.6 17.7 9.5 24 9.5z"/>
                        <path fill="#4285F4" d="M46.5 24.5c0-1.6-.1-3.1-.4-4.5H24v9h12.7c-.6 3-2.3 5.5-4.8 7.2l7.5 5.8c4.4-4.1 7.1-10.1 7.1-17.5z"/>
                        <path fill="#FBBC05" d="M10.5 28.7c-.5-1.5-.8-3.1-.8-4.7s.3-3.2.8-4.7l-7.9-6.1C.9 16.4 0 20.1 0 24s.9 7.6 2.6 10.8l7.9-6.1z"/>
                        <path fill="#34A853" d="M24 48c6.5 0 11.9-2.1 15.9-5.8l-7.5-5.8c-2.1 1.4-4.8 2.3-8.4 2.3-6.3 0-11.6-4.1-13.5-9.8l-7.9 6.1C6.5 42.6 14.6 48 24 48z"/>
                    </svg>
                    Continue with Google
                </button>
            </form>

            <p class="auth-switch">
                Already have an account? <a href="login.php">Log In</a>
            </p>

        </section>
    </main>

</body>
</html>