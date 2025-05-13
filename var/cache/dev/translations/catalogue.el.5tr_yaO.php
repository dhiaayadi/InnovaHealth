<?php

use Symfony\Component\Translation\MessageCatalogue;

$catalogue = new MessageCatalogue('el', array (
  'security' => 
  array (
    'An authentication exception occurred.' => 'Συνέβη ένα σφάλμα πιστοποίησης.',
    'Authentication credentials could not be found.' => 'Τα στοιχεία πιστοποίησης δε βρέθηκαν.',
    'Authentication request could not be processed due to a system problem.' => 'Το αίτημα πιστοποίησης δε μπορεί να επεξεργαστεί λόγω σφάλματος του συστήματος.',
    'Invalid credentials.' => 'Λανθασμένα στοιχεία σύνδεσης.',
    'Cookie has already been used by someone else.' => 'Το Cookie έχει ήδη χρησιμοποιηθεί από κάποιον άλλο.',
    'Not privileged to request the resource.' => 'Δεν είστε εξουσιοδοτημένος για πρόσβαση στο συγκεκριμένο περιεχόμενο.',
    'Invalid CSRF token.' => 'Μη έγκυρο CSRF token.',
    'No authentication provider found to support the authentication token.' => 'Δε βρέθηκε κάποιος πάροχος πιστοποίησης που να υποστηρίζει το token πιστοποίησης.',
    'No session available, it either timed out or cookies are not enabled.' => 'Δεν υπάρχει ενεργή σύνοδος (session), είτε έχει λήξει ή τα cookies δεν είναι ενεργοποιημένα.',
    'No token could be found.' => 'Δεν ήταν δυνατόν να βρεθεί κάποιο token.',
    'Username could not be found.' => 'Το όνομα χρήστη δε βρέθηκε.',
    'Account has expired.' => 'Ο λογαριασμός έχει λήξει.',
    'Credentials have expired.' => 'Τα στοιχεία σύνδεσης έχουν λήξει.',
    'Account is disabled.' => 'Ο λογαριασμός είναι απενεργοποιημένος.',
    'Account is locked.' => 'Ο λογαριασμός είναι κλειδωμένος.',
    'Too many failed login attempts, please try again later.' => 'Πολλαπλές αποτυχημένες απόπειρες σύνδεσης, παρακαλούμε ξαναδοκιμάστε αργότερα.',
    'Invalid or expired login link.' => 'Μη έγκυρος ή ληγμένος σύνδεσμος σύνδεσης.',
    'Too many failed login attempts, please try again in %minutes% minute.' => 'Πολλαπλές αποτυχημένες απόπειρες σύνδεσης, παρακαλούμε ξαναδοκιμάστε σε %minutes% λεπτό.',
    'Too many failed login attempts, please try again in %minutes% minutes.' => 'Πολλές αποτυχημένες προσπάθειες σύνδεσης, δοκιμάστε ξανά σε %minutes% λεπτά.',
  ),
  'ResetPasswordBundle' => 
  array (
    '%count% year|%count% years' => '%count% έτος|%count% έτη',
    '%count% month|%count% months' => '%count% μήνας|%count% μήνες',
    '%count% day|%count% days' => '%count% ημέρα|%count% ημέρες',
    '%count% hour|%count% hours' => '%count% ώρα|%count% ώρες',
    '%count% minute|%count% minutes' => '%count% λεπτό|%count% λεπτά',
    'There was a problem validating your password reset request' => 'Παρουσιάστηκε πρόβλημα κατά την επαλήθευση του αιτήματος επαναφοράς του κωδικού πρόσβασής σας',
    'There was a problem handling your password reset request' => 'Παρουσιάστηκε πρόβλημα με τον χειρισμό του αιτήματος επαναφοράς του κωδικού πρόσβασής σας',
    'The link in your email is expired. Please try to reset your password again.' => 'Ο σύνδεσμος στο email σας έχει λήξει. Δοκιμάστε να επαναφέρετε τον κωδικό πρόσβασής σας ξανά.',
    'Please update the request_password_repository configuration in config/packages/reset_password.yaml to point to your "request password repository" service.' => 'Ενημερώστε τη διαμόρφωση request_password_repository στο config/packages/reset_password.yaml για να οδηγεί στην υπηρεσία "request password repository".',
    'The reset password link is invalid. Please try to reset your password again.' => 'Ο σύνδεσμος επαναφοράς κωδικού πρόσβασης δεν είναι έγκυρος. Δοκιμάστε να επαναφέρετε τον κωδικό πρόσβασής σας ξανά.',
    'You have already requested a reset password email. Please check your email or try again soon.' => 'Έχετε ήδη ζητήσει email επαναφοράς κωδικού πρόσβασης. Ελέγξτε το email σας ή δοκιμάστε ξανά σύντομα.',
  ),
  'VerifyEmailBundle' => 
  array (
    '%count% year|%count% years' => '%count% έτος|%count% έτη',
    '%count% month|%count% months' => '%count% μήνας|%count% μήνες',
    '%count% day|%count% days' => '%count% ημέρα|%count% ημέρες',
    '%count% hour|%count% hours' => '%count% ώρα|%count% ώρες',
    '%count% minute|%count% minutes' => '%count% λεπτό|%count% λεπτά',
    'The link to verify your email has expired. Please request a new link.' => 'Ο σύνδεσμος για την επαλήθευση του ηλεκτρονικού ταχυδρομείου σας έχει λήξει. Παρακαλούμε ζητήστε νέο σύνδεσμο.',
    'The link to verify your email is invalid. Please request a new link.' => 'Ο σύνδεσμος για την επαλήθευση του ηλεκτρονικού ταχυδρομείου σας δεν είναι έγκυρος. Παρακαλούμε ζητήστε νέο σύνδεσμο.',
    'The link to verify your email appears to be for a different account or email. Please request a new link.' => 'Ο σύνδεσμος για την επαλήθευση του ηλεκτρονικού ταχυδρομείου σας φαίνεται να είναι για διαφορετικό λογαριασμό ή για άλλη διεύθυνση ηλεκτρονικού ταχυδρομείου. Παρακαλούμε ζητήστε νέο σύνδεσμο.',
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
