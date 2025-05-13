<?php

use Symfony\Component\Translation\MessageCatalogue;

$catalogue = new MessageCatalogue('ca', array (
  'security' => 
  array (
    'An authentication exception occurred.' => 'Ha succeït un error d\'autenticació.',
    'Authentication credentials could not be found.' => 'No s\'han trobat les credencials d\'autenticació.',
    'Authentication request could not be processed due to a system problem.' => 'La solicitud d\'autenticació no s\'ha pogut processar per un problema del sistema.',
    'Invalid credentials.' => 'Credencials no vàlides.',
    'Cookie has already been used by someone else.' => 'La cookie ja ha estat utilitzada per una altra persona.',
    'Not privileged to request the resource.' => 'No té privilegis per solicitar el recurs.',
    'Invalid CSRF token.' => 'Token CSRF no vàlid.',
    'No authentication provider found to support the authentication token.' => 'No s\'ha trobat un proveïdor d\'autenticació que suporti el token d\'autenticació.',
    'No session available, it either timed out or cookies are not enabled.' => 'No hi ha sessió disponible, ha expirat o les cookies no estan habilitades.',
    'No token could be found.' => 'No s\'ha trobat cap token.',
    'Username could not be found.' => 'No s\'ha trobat el nom d\'usuari.',
    'Account has expired.' => 'El compte ha expirat.',
    'Credentials have expired.' => 'Les credencials han expirat.',
    'Account is disabled.' => 'El compte està deshabilitat.',
    'Account is locked.' => 'El compte està bloquejat.',
    'Too many failed login attempts, please try again later.' => 'Massa intents d\'inici de sessió fallits, si us plau torneu-ho a provar més tard.',
    'Invalid or expired login link.' => 'Enllaç d\'inici de sessió no vàlid o caducat.',
    'Too many failed login attempts, please try again in %minutes% minute.' => 'Massa intents d\'inici de sessió fallits, si us plau torneu-ho a provar en %minutes% minut.',
    'Too many failed login attempts, please try again in %minutes% minutes.' => 'Massa intents d\'inici de sessió fallits, si us plau torneu-ho a provar en %minutes% minuts.',
  ),
  'ResetPasswordBundle' => 
  array (
    '%count% year|%count% years' => '%count% any|%count% anys',
    '%count% month|%count% months' => '%count% mes|%count% mesos',
    '%count% day|%count% days' => '%count% dia|%count% dies',
    '%count% hour|%count% hours' => '%count% hora|%count% hores',
    '%count% minute|%count% minutes' => '%count% minut|%count% minuts',
    'There was a problem validating your password reset request' => 'S\'ha produït un problema en validar la vostra sol·licitud de restabliment de la contrasenya',
    'There was a problem handling your password reset request' => 'S\'ha produït un problema en gestionar la vostra sol·licitud de restabliment de la contrasenya',
    'The link in your email is expired. Please try to reset your password again.' => 'L\'enllaç del vostre correu electrònic ha caducat. Si us plau, proveu de restablir la contrasenya de nou.',
    'Please update the request_password_repository configuration in config/packages/reset_password.yaml to point to your "request password repository" service.' => 'Actualitzeu la configuració request_password_repository a config/packages/reset_password.yaml per apuntar al vostre servei "repositori de sol·licitud de restabliment de la contrasenya".',
    'The reset password link is invalid. Please try to reset your password again.' => 'L\'enllaç de restabliment de la contrasenya no és vàlid. Si us plau, proveu de restablir la contrasenya de nou.',
    'You have already requested a reset password email. Please check your email or try again soon.' => 'Ja heu sol·licitat un correu electrònic de restabliment de la contrasenya. Si us plau, comproveu el vostre correu electrònic o torneu-ho a provar aviat.',
  ),
  'VerifyEmailBundle' => 
  array (
    '%count% year|%count% years' => '%count% any|%count% anys',
    '%count% month|%count% months' => '%count% mes|%count% mesos',
    '%count% day|%count% days' => '%count% dia|%count% dies',
    '%count% hour|%count% hours' => '%count% hora|%count% hores',
    '%count% minute|%count% minutes' => '%count% minut|%count% minuts',
    'The link to verify your email has expired. Please request a new link.' => 'L\'enllaç per verificar el vostre correu electrònic ha caducat. Sol·liciteu un enllaç nou.',
    'The link to verify your email is invalid. Please request a new link.' => 'L\'enllaç per verificar el vostre correu electrònic no és vàlid. Sol·liciteu un enllaç nou.',
    'The link to verify your email appears to be for a different account or email. Please request a new link.' => 'L\'enllaç per verificar el vostre correu electrònic sembla ser per a un altre compte o correu electrònic. Sol·liciteu un enllaç nou.',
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
