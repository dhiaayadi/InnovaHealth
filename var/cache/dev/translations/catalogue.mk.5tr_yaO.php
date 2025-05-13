<?php

use Symfony\Component\Translation\MessageCatalogue;

$catalogue = new MessageCatalogue('mk', array (
  'security' => 
  array (
    'An authentication exception occurred.' => 'Настана грешка во автентикацијата.',
    'Authentication credentials could not be found.' => 'Акредитивите за автентикација не се пронајдени.',
    'Authentication request could not be processed due to a system problem.' => 'Барањето за автентикација не можеше да биде процесуирано заради системски проблем.',
    'Invalid credentials.' => 'Невалидни акредитиви.',
    'Cookie has already been used by someone else.' => 'Колачето е веќе користено од некој друг.',
    'Not privileged to request the resource.' => 'Немате привилегии за да го побарате ресурсот.',
    'Invalid CSRF token.' => 'Невалиден CSRF токен.',
    'No authentication provider found to support the authentication token.' => 'Не е пронајден провајдер за автентикација кој го поддржува токенот за автентикација.',
    'No session available, it either timed out or cookies are not enabled.' => 'Сесијата е недостапна, или е истечена, или колачињата не се овозможени.',
    'No token could be found.' => 'Токенот не е најден.',
    'Username could not be found.' => 'Корисничкото име не е најдено.',
    'Account has expired.' => 'Корисничката сметка е истечена.',
    'Credentials have expired.' => 'Акредитивите се истечени.',
    'Account is disabled.' => 'Корисничката сметка е деактивирана.',
    'Account is locked.' => 'Корисничката сметка е заклучена.',
    'Too many failed login attempts, please try again later.' => 'Премногу неуспешни обиди за најавување, ве молиме обидете се повторно подоцна.',
    'Invalid or expired login link.' => 'Неважечка или истечена врска за најавување.',
    'Too many failed login attempts, please try again in %minutes% minute.' => 'Премногу неуспешни обиди за најавување, обидете се повторно за %minutes% минута.',
    'Too many failed login attempts, please try again in %minutes% minutes.' => 'Претерано многу неуспешни обиди за најавување, ве молиме обидете се повторно за %minutes% минута.|Претерано многу неуспешни обиди за најавување, ве молиме обидете се повторно за %minutes% минути.',
  ),
  'ResetPasswordBundle' => 
  array (
    '%count% year|%count% years' => '%count% година|%count% години',
    '%count% month|%count% months' => '%count% месец|%count% месеци',
    '%count% day|%count% days' => '%count% ден|%count% денови',
    '%count% hour|%count% hours' => '%count% час|%count% часови',
    '%count% minute|%count% minutes' => '%count% минута|%count% минути',
    'There was a problem validating your password reset request' => 'Настана проблем при верификацијата на барањето за ресетирање на лозинката',
    'There was a problem handling your password reset request' => 'Настана проблем при справувањето со барањето за ресетирање лозинка',
    'The link in your email is expired. Please try to reset your password again.' => 'Врската во вашата е-пошта е истечена. Обидете се повторно да ја ресетирате лозинката.',
    'Please update the request_password_repository configuration in config/packages/reset_password.yaml to point to your "request password repository" service.' => 'Ажурирајте ја конфигурацијата на request_password_repository опциијата во config/packages/reset_password.yaml за да покажува кон вашиот сервис "request password repository".',
    'The reset password link is invalid. Please try to reset your password again.' => 'Врската за ресетирање на лозинката е невалидна. Обидете се повторно да ја ресетирате лозинката.',
    'You have already requested a reset password email. Please check your email or try again soon.' => 'Веќе побаравте да ви биде испратена порака во електронската пошта за ресетирање на лозинката. Проверете ја вашата е-пошта или обидете се повторно наскоро.',
  ),
  'VerifyEmailBundle' => 
  array (
    '%count% year|%count% years' => '%count% година|%count% години',
    '%count% month|%count% months' => '%count% месец|%count% месеци',
    '%count% day|%count% days' => '%count% ден|%count% денови',
    '%count% hour|%count% hours' => '%count% час|%count% часови',
    '%count% minute|%count% minutes' => '%count% минута|%count% минути',
    'The link to verify your email has expired. Please request a new link.' => 'Врската за верификација на вашата е-пошта е истечена. Ве молиме побарајте нова врска.',
    'The link to verify your email is invalid. Please request a new link.' => 'Врската за верификација на вашата е-пошта е невалидна. Ве молиме побарајте нова врска.',
    'The link to verify your email appears to be for a different account or email. Please request a new link.' => 'Врската за верификација изгледа дека е за друга корисничка сметка или за друга е-пошта. Ве молиме побарајте нова врска.',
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
