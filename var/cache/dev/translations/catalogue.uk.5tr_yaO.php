<?php

use Symfony\Component\Translation\MessageCatalogue;

$catalogue = new MessageCatalogue('uk', array (
  'security' => 
  array (
    'An authentication exception occurred.' => 'Помилка автентифікації.',
    'Authentication credentials could not be found.' => 'Автентифікаційні дані не знайдено.',
    'Authentication request could not be processed due to a system problem.' => 'Запит на автентифікацію не може бути опрацьовано у зв’язку з проблемою в системі.',
    'Invalid credentials.' => 'Невірні автентифікаційні дані.',
    'Cookie has already been used by someone else.' => 'Хтось інший вже використав цей сookie.',
    'Not privileged to request the resource.' => 'Відсутні права на запит цього ресурсу.',
    'Invalid CSRF token.' => 'Невірний токен CSRF.',
    'No authentication provider found to support the authentication token.' => 'Не знайдено провайдера автентифікації, що підтримує токен автентифікаціії.',
    'No session available, it either timed out or cookies are not enabled.' => 'Сесія недоступна, її час вийшов, або cookies вимкнено.',
    'No token could be found.' => 'Токен не знайдено.',
    'Username could not be found.' => 'Ім’я користувача не знайдено.',
    'Account has expired.' => 'Термін дії облікового запису вичерпано.',
    'Credentials have expired.' => 'Термін дії автентифікаційних даних вичерпано.',
    'Account is disabled.' => 'Обліковий запис відключено.',
    'Account is locked.' => 'Обліковий запис заблоковано.',
    'Too many failed login attempts, please try again later.' => 'Забагато невдалих спроб входу. Будь ласка, спробуйте пізніше.',
    'Invalid or expired login link.' => 'Посилання для входу недійсне, або термін його дії закінчився.',
    'Too many failed login attempts, please try again in %minutes% minute.' => 'Забагато невдалих спроб входу. Будь ласка, спробуйте знову через %minutes% хвилину.',
    'Too many failed login attempts, please try again in %minutes% minutes.' => 'Забагато невдалих спроб входу, будь ласка, спробуйте ще раз через %minutes% хвилину.|Забагато невдалих спроб входу, будь ласка, спробуйте ще раз через %minutes% хвилини.|Забагато невдалих спроб входу, будь ласка, спробуйте ще раз через %minutes% хвилин.',
  ),
  'ResetPasswordBundle' => 
  array (
    '%count% year|%count% years' => '%count% рік|%count% роки|%count% років',
    '%count% month|%count% months' => '%count% місяць|%count% місяці|%count% місяців',
    '%count% day|%count% days' => '%count% день|%count% дні|%count% днів',
    '%count% hour|%count% hours' => '%count% година|%count% години|%count% годин',
    '%count% minute|%count% minutes' => '%count% хвилина|%count% хвилини|%count% хвилин',
    'There was a problem validating your password reset request' => 'Виникла проблема під час перевірки вашого запиту на скидання пароля',
    'There was a problem handling your password reset request' => 'Виникла проблема з обробкою вашого запиту на скидання пароля',
    'The link in your email is expired. Please try to reset your password again.' => 'Термін дії посилання у вашій електронній пошті закінчився. Спробуйте скинути пароль ще раз.',
    'Please update the request_password_repository configuration in config/packages/reset_password.yaml to point to your "request password repository" service.' => 'Будь ласка, оновіть конфігурацію request_password_repository у config/packages/reset_password.yaml, щоб вказати на ваш "request password repository" сервіс.',
    'The reset password link is invalid. Please try to reset your password again.' => 'Посилання для скидання пароля недійсне. Спробуйте скинути пароль ще раз.',
    'You have already requested a reset password email. Please check your email or try again soon.' => 'Ви вже подали запит на скидання пароля електронною поштою. Будь ласка, перевірте свою електронну пошту або повторіть спробу ще раз незабаром.',
  ),
  'VerifyEmailBundle' => 
  array (
    '%count% year|%count% years' => '%count% рік|%count% роки|%count% років',
    '%count% month|%count% months' => '%count% місяць|%count% місяці|%count% місяців',
    '%count% day|%count% days' => '%count% день|%count% дні|%count% днів',
    '%count% hour|%count% hours' => '%count% година|%count% години|%count% годин',
    '%count% minute|%count% minutes' => '%count% хвилина|%count% хвилини|%count% хвилин',
    'The link to verify your email has expired. Please request a new link.' => 'Термін дії посилання для підтвердження вашої електронної пошти закінчився. Будь ласка, запитайте нове посилання.',
    'The link to verify your email is invalid. Please request a new link.' => 'Посилання для підтвердження вашої електронної пошти недійсне. Будь ласка, запитайте нове посилання.',
    'The link to verify your email appears to be for a different account or email. Please request a new link.' => 'Посилання для підтвердження вашої електронної пошти, схоже, стосується іншого облікового запису або електронної пошти. Будь ласка, запитайте нове посилання.',
  ),
));

$catalogueEn = new MessageCatalogue('en', array (
  'security' => 
  array (
    'An authentication exception occurred.' => 'An authentication exception occurred.',
    'Authentication credentials could not be found.' => 'Authentication credentials could not be found.',
    'Authentication request could not be processed due to a system problem.' => 'Authentication request could not be processed due to a system problem.',
    'Invalid credentials.' => 'Invalid credentials.',
    'Cookie has already been used by someone else.' => 'Cookie has already been used by someone else.',
    'Not privileged to request the resource.' => 'Not privileged to request the resource.',
    'Invalid CSRF token.' => 'Invalid CSRF token.',
    'No authentication provider found to support the authentication token.' => 'No authentication provider found to support the authentication token.',
    'No session available, it either timed out or cookies are not enabled.' => 'No session available, it either timed out or cookies are not enabled.',
    'No token could be found.' => 'No token could be found.',
    'Username could not be found.' => 'Username could not be found.',
    'Account has expired.' => 'Account has expired.',
    'Credentials have expired.' => 'Credentials have expired.',
    'Account is disabled.' => 'Account is disabled.',
    'Account is locked.' => 'Account is locked.',
    'Too many failed login attempts, please try again later.' => 'Too many failed login attempts, please try again later.',
    'Invalid or expired login link.' => 'Invalid or expired login link.',
    'Too many failed login attempts, please try again in %minutes% minute.' => 'Too many failed login attempts, please try again in %minutes% minute.',
    'Too many failed login attempts, please try again in %minutes% minutes.' => 'Too many failed login attempts, please try again in %minutes% minutes.',
  ),
  'ResetPasswordBundle' => 
  array (
    '%count% year|%count% years' => '%count% year|%count% years',
    '%count% month|%count% months' => '%count% month|%count% months',
    '%count% day|%count% days' => '%count% day|%count% days',
    '%count% hour|%count% hours' => '%count% hour|%count% hours',
    '%count% minute|%count% minutes' => '%count% minute|%count% minutes',
    'There was a problem validating your password reset request' => 'There was a problem validating your password reset request',
    'There was a problem handling your password reset request' => 'There was a problem handling your password reset request',
    'The link in your email is expired. Please try to reset your password again.' => 'The link in your email is expired. Please try to reset your password again.',
    'Please update the request_password_repository configuration in config/packages/reset_password.yaml to point to your "request password repository" service.' => 'Please update the request_password_repository configuration in config/packages/reset_password.yaml to point to your "request password repository" service.',
    'The reset password link is invalid. Please try to reset your password again.' => 'The reset password link is invalid. Please try to reset your password again.',
    'You have already requested a reset password email. Please check your email or try again soon.' => 'You have already requested a reset password email. Please check your email or try again soon.',
  ),
  'VerifyEmailBundle' => 
  array (
    '%count% year|%count% years' => '%count% year|%count% years',
    '%count% month|%count% months' => '%count% month|%count% months',
    '%count% day|%count% days' => '%count% day|%count% days',
    '%count% hour|%count% hours' => '%count% hour|%count% hours',
    '%count% minute|%count% minutes' => '%count% minute|%count% minutes',
    'The link to verify your email has expired. Please request a new link.' => 'The link to verify your email has expired. Please request a new link.',
    'The link to verify your email is invalid. Please request a new link.' => 'The link to verify your email is invalid. Please request a new link.',
    'The link to verify your email appears to be for a different account or email. Please request a new link.' => 'The link to verify your email appears to be for a different account or email. Please request a new link.',
  ),
));
$catalogue->addFallbackCatalogue($catalogueEn);

return $catalogue;
