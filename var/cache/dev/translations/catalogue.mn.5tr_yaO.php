<?php

use Symfony\Component\Translation\MessageCatalogue;

$catalogue = new MessageCatalogue('mn', array (
  'security' => 
  array (
    'An authentication exception occurred.' => 'Нэвтрэх хүсэлтийн алдаа гарав.',
    'Authentication credentials could not be found.' => 'Нэвтрэх эрхийн мэдээлэл олдсонгүй.',
    'Authentication request could not be processed due to a system problem.' => 'Системийн алдаанаас болон нэвтрэх хүсэлтийг гүйцэтгэх боломжгүй байна.',
    'Invalid credentials.' => 'Буруу нэвтрэх эрхийн мэдээлэл.',
    'Cookie has already been used by someone else.' => 'Күүки файлыг аль хэдийн өөр хүн хэрэглэж байна.',
    'Not privileged to request the resource.' => 'Энэхүү мэдээллийг авах эрх хүрэхгүй байна.',
    'Invalid CSRF token.' => 'Тохиромжгүй CSRF токен.',
    'No authentication provider found to support the authentication token.' => 'Нэвтрэх токенг дэмжих нэвтрэх эрхийн хангагч олдсонгүй.',
    'No session available, it either timed out or cookies are not enabled.' => 'Хэрэглэгчийн session олдсонгүй, хугацаа нь дууссан эсвэл күүки идэвхижүүлээгүй байна.',
    'No token could be found.' => 'Токен олдсонгүй.',
    'Username could not be found.' => 'Нэвтрэх нэр олсонгүй.',
    'Account has expired.' => 'Бүртгэлийн хугацаа дууссан байна.',
    'Credentials have expired.' => 'Нэвтрэх эрхийн хугацаа дууссан байна.',
    'Account is disabled.' => 'Бүртгэлийг хаасан байна.',
    'Account is locked.' => 'Бүртгэлийг цоожилсон байна.',
    'Too many failed login attempts, please try again later.' => 'Хэтэрхий олон амжилтгүй оролдлого, түр хүлээгээд дахин оролдоно уу.',
    'Invalid or expired login link.' => 'Буруу эсвэл хугацаа нь дууссан нэвтрэх зам.',
    'Too many failed login attempts, please try again in %minutes% minute.' => 'Нэвтрэх оролдлого ихээр амжилтгүй болсон, %minutes% минутын дараа дахин оролдоно уу.',
    'Too many failed login attempts, please try again in %minutes% minutes.' => 'Хэт олон бүтэлгүй нэвтрэх оролдлого, %minutes% минутын дараа дахин оролдоно уу.',
  ),
  'ResetPasswordBundle' => 
  array (
    '%count% year|%count% years' => '%count% жил|%count% жил',
    '%count% month|%count% months' => '%count% сар|%count% сар',
    '%count% day|%count% days' => '%count% өдөр|%count% өдөр',
    '%count% hour|%count% hours' => '%count% цаг|%count% цаг',
    '%count% minute|%count% minutes' => '%count% минут|%count% минут',
    'There was a problem validating your password reset request' => 'Таны нууц үг шинэчлэх хүсэлтийг баталгаажуулахад асуудал гарлаа',
    'There was a problem handling your password reset request' => 'Таны нууц үг шинэчлэх хүсэлтийг шийдвэрлэхэд асуудал гарлаа',
    'The link in your email is expired. Please try to reset your password again.' => 'Таны имэйл дэх холбоосын хугацаа дууссан байна. Нууц үгээ дахин сэргээхийг оролдоно уу.',
    'Please update the request_password_repository configuration in config/packages/reset_password.yaml to point to your "request password repository" service.' => 'config/packages/reset_password.yaml доторх request_password_repository тохиргоог шинэчилж, "request password repository" service рүүгээ заана уу.',
    'The reset password link is invalid. Please try to reset your password again.' => 'Нууц үг шинэчлэх холбоос буруу байна. Нууц үгээ дахин сэргээхийг оролдоно уу.',
    'You have already requested a reset password email. Please check your email or try again soon.' => 'Та аль хэдийн нууц үгээ шинэчлэх имэйл хүссэн байна. Имэйлээ шалгаарай эсвэл удахгүй дахин оролдоно уу.',
  ),
  'VerifyEmailBundle' => 
  array (
    '%count% year|%count% years' => '%count% жил|%count% жил',
    '%count% month|%count% months' => '%count% сар|%count% сар',
    '%count% day|%count% days' => '%count% өдөр|%count% өдөр',
    '%count% hour|%count% hours' => '%count% цаг|%count% цаг',
    '%count% minute|%count% minutes' => '%count% минут|%count% минут',
    'The link to verify your email has expired. Please request a new link.' => 'Таны мэйлийг баталгаажуулах холбоосны хугацаа дууссан байна. Шинэ холбоосны хүсэлт гаргана уу.',
    'The link to verify your email is invalid. Please request a new link.' => 'Таны мэйлийг баталгаажуулах холбоос буруу байна. Шинэ холбоосны хүсэлт гаргана уу.',
    'The link to verify your email appears to be for a different account or email. Please request a new link.' => 'Таны мэйлийг баталгаажуулах холбоос нь өөр бүртгэл эсвэл мэйлд зориулагдсан байна. Шинэ холбоосны хүсэлт гаргана уу.',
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
