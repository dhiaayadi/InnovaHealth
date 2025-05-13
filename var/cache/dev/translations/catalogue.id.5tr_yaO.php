<?php

use Symfony\Component\Translation\MessageCatalogue;

$catalogue = new MessageCatalogue('id', array (
  'security' => 
  array (
    'An authentication exception occurred.' => 'Terjadi kesalahan otentikasi.',
    'Authentication credentials could not be found.' => 'Kredensial otentikasi tidak bisa ditemukan.',
    'Authentication request could not be processed due to a system problem.' => 'Permintaan otentikasi tidak bisa diproses karena masalah sistem.',
    'Invalid credentials.' => 'Kredensial tidak valid.',
    'Cookie has already been used by someone else.' => 'Cookie sudah digunakan oleh orang lain.',
    'Not privileged to request the resource.' => 'Tidak berhak untuk meminta sumber daya.',
    'Invalid CSRF token.' => 'Token CSRF tidak valid.',
    'No authentication provider found to support the authentication token.' => 'Tidak ditemukan penyedia otentikasi untuk mendukung token otentikasi.',
    'No session available, it either timed out or cookies are not enabled.' => 'Tidak ada sesi yang tersedia, mungkin waktu sudah habis atau cookie tidak diaktifkan',
    'No token could be found.' => 'Tidak ada token yang bisa ditemukan.',
    'Username could not be found.' => 'Username tidak bisa ditemukan.',
    'Account has expired.' => 'Akun telah berakhir.',
    'Credentials have expired.' => 'Kredensial telah berakhir.',
    'Account is disabled.' => 'Akun dinonaktifkan.',
    'Account is locked.' => 'Akun terkunci.',
    'Too many failed login attempts, please try again later.' => 'Terlalu banyak percobaan login yang gagal, silahkan coba lagi nanti.',
    'Invalid or expired login link.' => 'Link login tidak valid atau sudah kedaluwarsa.',
    'Too many failed login attempts, please try again in %minutes% minute.' => 'Terlalu banyak percobaan login yang gagal, silahkan coba lagi dalam %minutes% menit.',
    'Too many failed login attempts, please try again in %minutes% minutes.' => 'Terlalu banyak upaya login yang gagal, silakan coba lagi dalam beberapa %minutes% menit.',
  ),
  'ResetPasswordBundle' => 
  array (
    '%count% year|%count% years' => '%count% tahun|%count% tahun',
    '%count% month|%count% months' => '%count% bulan|%count% bulan',
    '%count% day|%count% days' => '%count% hari|%count% hari',
    '%count% hour|%count% hours' => '%count% jam|%count% jam',
    '%count% minute|%count% minutes' => '%count% menit|%count% menit',
  ),
  'VerifyEmailBundle' => 
  array (
    '%count% year|%count% years' => '%count% tahun|%count% tahun',
    '%count% month|%count% months' => '%count% bulan|%count% bulan',
    '%count% day|%count% days' => '%count% hari|%count% hari',
    '%count% hour|%count% hours' => '%count% jam|%count% jam',
    '%count% minute|%count% minutes' => '%count% menit|%count% menit',
    'The link to verify your email has expired. Please request a new link.' => 'Taut untuk melakukan verifikasi email anda sudah kadaluwarsa. Silakan minta taut baru.',
    'The link to verify your email is invalid. Please request a new link.' => 'Taut untuk melakukan verifikasi email anda tidak valid. Silakan minta taut baru.',
    'The link to verify your email appears to be for a different account or email. Please request a new link.' => 'Taut untuk melakukan verifikasi email anda tersebut sepertinya untuk akun atau email lain. Silakan minta taut baru.',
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
