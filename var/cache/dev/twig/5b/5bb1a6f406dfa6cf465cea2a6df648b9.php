<?php

use Twig\Environment;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Extension\CoreExtension;
use Twig\Extension\SandboxExtension;
use Twig\Markup;
use Twig\Sandbox\SecurityError;
use Twig\Sandbox\SecurityNotAllowedTagError;
use Twig\Sandbox\SecurityNotAllowedFilterError;
use Twig\Sandbox\SecurityNotAllowedFunctionError;
use Twig\Source;
use Twig\Template;
use Twig\TemplateWrapper;

/* Front office/index.html.twig */
class __TwigTemplate_b00748917faeb30aaf332c9cfaf82331 extends Template
{
    private Source $source;
    /**
     * @var array<string, Template>
     */
    private array $macros = [];

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->parent = false;

        $this->blocks = [
        ];
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "Front office/index.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "Front office/index.html.twig"));

        // line 1
        yield "<!DOCTYPE html>
<html lang=\"en\">
<head>
    <meta charset=\"UTF-8\">
    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">
    <title>Novena - Health Care & Medical Template</title>
\t<link rel=\"stylesheet\" href=\"";
        // line 7
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Front/css/style.css"), "html", null, true);
        yield "\">
\t<link rel=\"stylesheet\" href=\"";
        // line 8
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Front/plugins/bootstrap/bootstrap.min.css"), "html", null, true);
        yield "\">
<link rel=\"stylesheet\" href=\"";
        // line 9
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Front/plugins/icofont/icofont.min.css"), "html", null, true);
        yield "\">
<link rel=\"stylesheet\" href=\"";
        // line 10
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Front/plugins/slick-carousel/slick/slick.css"), "html", null, true);
        yield "\">
<link rel=\"stylesheet\" href=\"";
        // line 11
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Front/plugins/slick-carousel/slick/slick-theme.css"), "html", null, true);
        yield "\">

<link rel=\"stylesheet\" href=\"";
        // line 13
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Front/css/style.css"), "html", null, true);
        yield "\">

\t
<body>

    <header>
\t\t<img src=\"";
        // line 19
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Front/images/innova.png"), "html", null, true);
        yield "\" alt=\"Logo\">
\t\t<body id=\"top\">

\t\t\t<header>
\t\t\t\t<div class=\"header-top-bar\">
\t\t\t\t\t<div class=\"container\">
\t\t\t\t\t\t<div class=\"row align-items-center\">
\t\t\t\t\t\t\t<div class=\"col-lg-6\">
\t\t\t\t\t\t\t\t<ul class=\"top-bar-info list-inline-item pl-0 mb-0\">
\t\t\t\t\t\t\t\t\t<li class=\"list-inline-item\"><a href=\"mailto:support@gmail.com\"><i class=\"icofont-support-faq mr-2\"></i>support@novena.com</a></li>
\t\t\t\t\t\t\t\t\t<li class=\"list-inline-item\"><i class=\"icofont-location-pin mr-2\"></i>Address Ta-134/A, New York, USA </li>
\t\t\t\t\t\t\t\t</ul>
\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t<div class=\"col-lg-6\">
\t\t\t\t\t\t\t\t<div class=\"text-lg-right top-right-bar mt-2 mt-lg-0\">
\t\t\t\t\t\t\t\t\t<a href=\"tel:+23-345-67890\">
\t\t\t\t\t\t\t\t\t\t<span>Call Now : </span>
\t\t\t\t\t\t\t\t\t\t<span class=\"h4\">823-4565-13456</span>
\t\t\t\t\t\t\t\t\t</a>
\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t</div>
\t\t\t\t\t</div>
\t\t\t\t</div>
\t\t\t\t<nav class=\"navbar navbar-expand-lg navigation\" id=\"navbar\">
\t\t\t\t\t<div class=\"container\">
\t\t\t\t\t\t<a class=\"navbar-brand\" href=\"index.html\">
\t\t\t\t\t\t\t<img src=\"";
        // line 46
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Front/images/innova.png"), "html", null, true);
        yield "\" alt=\"\" class=\"img-fluid\">
\t\t\t\t\t\t</a>
\t\t\t
\t\t\t\t\t\t<button class=\"navbar-toggler collapsed\" type=\"button\" data-toggle=\"collapse\" data-target=\"#navbarmain\"
\t\t\t\t\t\t\taria-controls=\"navbarmain\" aria-expanded=\"false\" aria-label=\"Toggle navigation\">
\t\t\t\t\t\t\t<span class=\"icofont-navigation-menu\"></span>
\t\t\t\t\t\t</button>
\t\t\t
\t\t\t\t\t\t<div class=\"collapse navbar-collapse\" id=\"navbarmain\">
\t\t\t\t\t\t\t<ul class=\"navbar-nav ml-auto\">
\t\t\t\t\t\t\t\t<li class=\"nav-item active\"><a class=\"nav-link\" href=\"index.html\">Home</a></li>
\t\t\t\t\t\t\t\t<li class=\"nav-item\"><a class=\"nav-link\" href=\"about.html\">About</a></li>
\t\t\t\t\t\t\t\t<li class=\"nav-item\"><a class=\"nav-link\" href=\"service.html\">Services</a></li>
\t\t\t
\t\t\t\t\t\t\t\t<li class=\"nav-item dropdown\">
\t\t\t\t\t\t\t\t\t<a class=\"nav-link dropdown-toggle\"href=\"index.html\" id=\"dropdown02\" data-toggle=\"dropdown\"
\t\t\t\t\t\t\t\t\t\taria-haspopup=\"true\" aria-expanded=\"false\">Department <i class=\"icofont-thin-down\"></i></a>
\t\t\t\t\t\t\t\t\t<ul class=\"dropdown-menu\" aria-labelledby=\"dropdown02\">
\t\t\t\t\t\t\t\t\t\t<li><a class=\"dropdown-item\" href=\"index.html\">Departments</a></li>
\t\t\t\t\t\t\t\t\t\t<li><a class=\"dropdown-item\" href=\"department-single.html\">Department Single</a></li>
\t\t\t\t\t\t\t\t
\t\t\t\t\t\t\t\t\t\t<li class=\"dropdown dropdown-submenu dropright\">
\t\t\t\t\t\t\t\t\t\t\t<a class=\"dropdown-item dropdown-toggle\" href=\"#!\" id=\"dropdown0301\" role=\"button\" data-toggle=\"dropdown\" aria-haspopup=\"true\" aria-expanded=\"false\">Sub Menu</a>
\t\t\t\t\t\t
\t\t\t\t\t\t\t\t\t\t\t<ul class=\"dropdown-menu\" aria-labelledby=\"dropdown0301\">
\t\t\t\t\t\t\t\t\t\t\t\t<li><a class=\"dropdown-item\" href=\"index.html\">Submenu 01</a></li>
\t\t\t\t\t\t\t\t\t\t\t\t<li><a class=\"dropdown-item\" href=\"index.html\">Submenu 02</a></li>
\t\t\t\t\t\t\t\t\t\t\t</ul>
\t\t\t\t\t\t\t\t\t\t</li>
\t\t\t\t\t\t\t\t\t</ul>
\t\t\t\t\t\t\t\t</li>
\t\t\t
\t\t\t\t\t\t\t\t<li class=\"nav-item dropdown\">
\t\t\t\t\t\t\t\t\t<a class=\"nav-link dropdown-toggle\" href=\"doctor.html\" id=\"dropdown03\" data-toggle=\"dropdown\"
\t\t\t\t\t\t\t\t\t\taria-haspopup=\"true\" aria-expanded=\"false\">Doctors <i class=\"icofont-thin-down\"></i></a>
\t\t\t\t\t\t\t\t\t<ul class=\"dropdown-menu\" aria-labelledby=\"dropdown03\">
\t\t\t\t\t\t\t\t\t\t<li><a class=\"dropdown-item\" href=\"doctor.html\">Doctors</a></li>
\t\t\t\t\t\t\t\t\t\t<li><a class=\"dropdown-item\" href=\"doctor-single.html\">Doctor Single</a></li>
\t\t\t\t\t\t\t\t\t\t<li><a class=\"dropdown-item\" href=\"appoinment.html\">Appoinment</a></li>
\t\t\t
\t\t\t\t\t\t\t\t\t\t<li class=\"dropdown dropdown-submenu dropleft\">
\t\t\t\t\t\t\t\t\t\t\t<a class=\"dropdown-item dropdown-toggle\" href=\"#!\" id=\"dropdown0501\" role=\"button\" data-toggle=\"dropdown\" aria-haspopup=\"true\" aria-expanded=\"false\">Sub Menu</a>
\t\t\t\t\t\t
\t\t\t\t\t\t\t\t\t\t\t<ul class=\"dropdown-menu\" aria-labelledby=\"dropdown0501\">
\t\t\t\t\t\t\t\t\t\t\t\t<li><a class=\"dropdown-item\" href=\"index.html\">Submenu 01</a></li>
\t\t\t\t\t\t\t\t\t\t\t\t<li><a class=\"dropdown-item\" href=\"index.html\">Submenu 02</a></li>
\t\t\t\t\t\t\t\t\t\t\t</ul>
\t\t\t\t\t\t\t\t\t\t</li>
\t\t\t\t\t\t\t\t\t</ul>
\t\t\t\t\t\t\t\t</li>
\t\t\t
\t\t\t\t\t\t\t\t<li class=\"nav-item dropdown\">
\t\t\t\t\t\t\t\t\t<a class=\"nav-link dropdown-toggle\" href=\"blog-sidebar.html\" id=\"dropdown05\" data-toggle=\"dropdown\"
\t\t\t\t\t\t\t\t\t\taria-haspopup=\"true\" aria-expanded=\"false\">Blog <i class=\"icofont-thin-down\"></i></a>
\t\t\t\t\t\t\t\t\t<ul class=\"dropdown-menu\" aria-labelledby=\"dropdown05\">
\t\t\t\t\t\t\t\t\t\t<li><a class=\"dropdown-item\" href=\"blog-sidebar.html\">Blog with Sidebar</a></li>
\t\t\t\t\t\t\t\t\t\t<li><a class=\"dropdown-item\" href=\"blog-single.html\">Blog Single</a></li>
\t\t\t\t\t\t\t\t\t</ul>
\t\t\t\t\t\t\t\t</li>
\t\t\t\t\t\t\t\t<li class=\"nav-item dropdown\">
\t\t\t\t\t\t\t\t\t<a class=\"nav-link dropdown-toggle\" href=\"blog-sidebar.html\" id=\"dropdown05\" data-toggle=\"dropdown\"
\t\t\t\t\t\t\t\t\t\taria-haspopup=\"true\" aria-expanded=\"false\">Blog <i class=\"icofont-thin-down\"></i></a>
\t\t\t\t\t\t\t\t\t<ul class=\"dropdown-menu\" aria-labelledby=\"dropdown05\">
\t\t\t\t\t\t\t\t\t\t<li><a class=\"dropdown-item\" href=\"blog-sidebar.html\">Blog with Sidebar</a></li>
\t\t\t\t\t\t\t\t\t\t<li><a class=\"dropdown-item\" href=\"blog-single.html\">Blog Single</a></li>
\t\t\t\t\t\t\t\t\t</ul>
\t\t\t\t\t\t\t\t</li>

\t\t\t\t\t\t\t\t<li class=\"nav-item\"><a class=\"nav-link\" href=\"contact.html\">Contact</a></li>
\t\t\t\t\t\t\t\t<li class=\"nav-item dropdown\">
\t\t\t\t\t\t\t\t\t<a class=\"nav-link dropdown-toggle\" href=\"blog-sidebar.html\" id=\"dropdown05\" data-toggle=\"dropdown\"
\t\t\t\t\t\t\t\t\t\taria-haspopup=\"true\" aria-expanded=\"false\">Compte <i class=\"icofont-thin-down\"></i></a>
\t\t\t\t\t\t\t\t\t<ul class=\"dropdown-menu\" aria-labelledby=\"dropdown05\">
\t\t\t\t\t\t\t\t\t\t<li><a class=\"dropdown-item\" href=\"";
        // line 119
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_profile");
        yield "\">Profile</a></li>
\t\t\t\t\t\t\t\t\t\t<li><a class=\"dropdown-item\" href=\"";
        // line 120
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_logout");
        yield "\">Se Deconnecter</a></li>
\t\t\t\t\t\t\t\t\t</ul>
\t\t\t\t\t\t\t\t</li>
\t\t\t\t\t\t\t\t
\t\t\t\t\t\t\t</ul>
\t\t\t\t\t\t</div>
\t\t\t\t\t</div>
\t\t\t\t</nav>
\t\t\t</header>
\t\t\t
\t\t\t
\t\t\t<!-- Slider Start -->
\t\t\t<section class=\"banner\">
\t\t\t\t<div class=\"container\">
\t\t\t\t\t<div class=\"row\">
\t\t\t\t\t\t<div class=\"col-lg-6 col-md-12 col-xl-7\">
\t\t\t\t\t\t\t<div class=\"block\">
\t\t\t\t\t\t\t\t<div class=\"divider mb-3\"></div>
\t\t\t\t\t\t\t\t<span class=\"text-uppercase text-sm letter-spacing \">Total Health care solution</span>
\t\t\t\t\t\t\t\t<h1 class=\"mb-3 mt-3\">Your most trusted health partner</h1>
\t\t\t\t\t\t\t\t
\t\t\t\t\t\t\t\t<p class=\"mb-4 pr-5\">A repudiandae ipsam labore ipsa voluptatum quidem quae laudantium quisquam aperiam maiores sunt fugit, deserunt rem suscipit placeat.</p>
\t\t\t\t\t\t\t\t<div class=\"btn-container \">
\t\t\t\t\t\t\t\t\t<a href=\"appoinment.html\" target=\"_blank\" class=\"btn btn-main-2 btn-icon btn-round-full\">Make appoinment <i class=\"icofont-simple-right ml-2  \"></i></a>
\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t</div>
\t\t\t\t\t</div>
\t\t\t\t</div>
\t\t\t</section>
\t\t\t<section class=\"features\">
\t\t\t\t<div class=\"container\">
\t\t\t\t\t<div class=\"row\">
\t\t\t\t\t\t<div class=\"col-lg-12\">
\t\t\t\t\t\t\t<div class=\"feature-block d-lg-flex\">
\t\t\t\t\t\t\t\t<div class=\"feature-item mb-5 mb-lg-0\">
\t\t\t\t\t\t\t\t\t<div class=\"feature-icon mb-4\">
\t\t\t\t\t\t\t\t\t\t<i class=\"icofont-surgeon-alt\"></i>
\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t<span>24 Hours Service</span>
\t\t\t\t\t\t\t\t\t<h4 class=\"mb-3\">Online Appoinment</h4>
\t\t\t\t\t\t\t\t\t<p class=\"mb-4\">Get ALl time support for emergency.We have introduced the principle of family medicine.</p>
\t\t\t\t\t\t\t\t\t<a href=\"appoinment.html\" class=\"btn btn-main btn-round-full\">Make a appoinment</a>
\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t
\t\t\t\t\t\t\t\t<div class=\"feature-item mb-5 mb-lg-0\">
\t\t\t\t\t\t\t\t\t<div class=\"feature-icon mb-4\">
\t\t\t\t\t\t\t\t\t\t<i class=\"icofont-ui-clock\"></i>
\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t<span>Timing schedule</span>
\t\t\t\t\t\t\t\t\t<h4 class=\"mb-3\">Working Hours</h4>
\t\t\t\t\t\t\t\t\t<ul class=\"w-hours list-unstyled\">
\t\t\t\t\t\t\t\t\t\t<li class=\"d-flex justify-content-between\">Sun - Wed : <span>8:00 - 17:00</span></li>
\t\t\t\t\t\t\t\t\t\t<li class=\"d-flex justify-content-between\">Thu - Fri : <span>9:00 - 17:00</span></li>
\t\t\t\t\t\t\t\t\t\t<li class=\"d-flex justify-content-between\">Sat - sun : <span>10:00 - 17:00</span></li>
\t\t\t\t\t\t\t\t\t</ul>
\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t
\t\t\t\t\t\t\t\t<div class=\"feature-item mb-5 mb-lg-0\">
\t\t\t\t\t\t\t\t\t<div class=\"feature-icon mb-4\">
\t\t\t\t\t\t\t\t\t\t<i class=\"icofont-support\"></i>
\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t<span>Emegency Cases</span>
\t\t\t\t\t\t\t\t\t<h4 class=\"mb-3\">1-800-700-6200</h4>
\t\t\t\t\t\t\t\t\t<p>Get ALl time support for emergency.We have introduced the principle of family medicine.Get Conneted with us for any urgency .</p>
\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t</div>
\t\t\t\t\t</div>
\t\t\t\t</div>
\t\t\t</section>
\t\t\t
\t\t\t
\t\t\t<section class=\"section about\">
\t\t\t\t<div class=\"container\">
\t\t\t\t\t<div class=\"row align-items-center\">
\t\t\t\t\t\t<div class=\"col-lg-4 col-sm-6\">
\t\t\t\t\t\t\t<div class=\"about-img\">
\t\t\t\t\t\t\t\t
\t\t\t\t\t\t\t\t<img src=\"";
        // line 199
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Front/images/about/img-1.jpg"), "html", null, true);
        yield "\" alt=\"\" class=\"img-fluid\">

\t\t\t\t\t\t\t\t<img src=\"";
        // line 201
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Front/images/about/img-2.jpg"), "html", null, true);
        yield "\" alt=\"\" class=\"img-fluid mt-4\">
\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t</div>
\t\t\t\t\t\t<div class=\"col-lg-4 col-sm-6\">
\t\t\t\t\t\t\t<div class=\"about-img mt-4 mt-lg-0\">
\t\t\t\t\t\t\t\t<img src=\"";
        // line 206
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Front/images/about/img-3.jpg"), "html", null, true);
        yield "\" alt=\"\" class=\"img-fluid\">
\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t</div>
\t\t\t\t\t\t<div class=\"col-lg-4\">
\t\t\t\t\t\t\t<div class=\"about-content pl-4 mt-4 mt-lg-0\">
\t\t\t\t\t\t\t\t<h2 class=\"title-color\">Personal care <br>& healthy living</h2>
\t\t\t\t\t\t\t\t<p class=\"mt-4 mb-5\">We provide best leading medicle service Nulla perferendis veniam deleniti ipsum officia dolores repellat laudantium obcaecati neque.</p>
\t\t\t
\t\t\t\t\t\t\t\t<a href=\"service.html\" class=\"btn btn-main-2 btn-round-full btn-icon\">Services<i class=\"icofont-simple-right ml-3\"></i></a>
\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t</div>
\t\t\t\t\t</div>
\t\t\t\t</div>
\t\t\t</section>
\t\t\t<section class=\"cta-section \">
\t\t\t\t<div class=\"container\">
\t\t\t\t\t<div class=\"cta position-relative\">
\t\t\t\t\t\t<div class=\"row\">
\t\t\t\t\t\t\t<div class=\"col-lg-3 col-md-6 col-sm-6\">
\t\t\t\t\t\t\t\t<div class=\"counter-stat\">
\t\t\t\t\t\t\t\t\t<i class=\"icofont-doctor\"></i>
\t\t\t\t\t\t\t\t\t<span class=\"h3 counter\" data-count=\"58\">0</span>k
\t\t\t\t\t\t\t\t\t<p>Happy People</p>
\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t<div class=\"col-lg-3 col-md-6 col-sm-6\">
\t\t\t\t\t\t\t\t<div class=\"counter-stat\">
\t\t\t\t\t\t\t\t\t<i class=\"icofont-flag\"></i>
\t\t\t\t\t\t\t\t\t<span class=\"h3 counter\" data-count=\"700\">0</span>+
\t\t\t\t\t\t\t\t\t<p>Surgery Comepleted</p>
\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t
\t\t\t\t\t\t\t<div class=\"col-lg-3 col-md-6 col-sm-6\">
\t\t\t\t\t\t\t\t<div class=\"counter-stat\">
\t\t\t\t\t\t\t\t\t<i class=\"icofont-badge\"></i>
\t\t\t\t\t\t\t\t\t<span class=\"h3 counter\" data-count=\"40\">0</span>+
\t\t\t\t\t\t\t\t\t<p>Expert Doctors</p>
\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t<div class=\"col-lg-3 col-md-6 col-sm-6\">
\t\t\t\t\t\t\t\t<div class=\"counter-stat\">
\t\t\t\t\t\t\t\t\t<i class=\"icofont-globe\"></i>
\t\t\t\t\t\t\t\t\t<span class=\"h3 counter\" data-count=\"20\">0</span>
\t\t\t\t\t\t\t\t\t<p>Worldwide Branch</p>
\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t</div>
\t\t\t\t\t</div>
\t\t\t\t</div>
\t\t\t</section>
\t\t\t<section class=\"section service gray-bg\">
\t\t\t\t<div class=\"container\">
\t\t\t\t\t<div class=\"row justify-content-center\">
\t\t\t\t\t\t<div class=\"col-lg-7 text-center\">
\t\t\t\t\t\t\t<div class=\"section-title\">
\t\t\t\t\t\t\t\t<h2>Award winning patient care</h2>
\t\t\t\t\t\t\t\t<div class=\"divider mx-auto my-4\"></div>
\t\t\t\t\t\t\t\t<p>Lets know moreel necessitatibus dolor asperiores illum possimus sint voluptates incidunt molestias nostrum laudantium. Maiores porro cumque quaerat.</p>
\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t</div>
\t\t\t\t\t</div>
\t\t\t
\t\t\t\t\t<div class=\"row\">
\t\t\t\t\t\t<div class=\"col-lg-4 col-md-6 col-sm-6\">
\t\t\t\t\t\t\t<div class=\"service-item mb-4\">
\t\t\t\t\t\t\t\t<div class=\"icon d-flex align-items-center\">
\t\t\t\t\t\t\t\t\t<i class=\"icofont-laboratory text-lg\"></i>
\t\t\t\t\t\t\t\t\t<h4 class=\"mt-3 mb-3\">Laboratory services</h4>
\t\t\t\t\t\t\t\t</div>
\t\t\t
\t\t\t\t\t\t\t\t<div class=\"content\">
\t\t\t\t\t\t\t\t\t<p class=\"mb-4\">Saepe nulla praesentium eaque omnis perferendis a doloremque.</p>
\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t</div>
\t\t\t
\t\t\t\t\t\t<div class=\"col-lg-4 col-md-6 col-sm-6\">
\t\t\t\t\t\t\t<div class=\"service-item mb-4\">
\t\t\t\t\t\t\t\t<div class=\"icon d-flex align-items-center\">
\t\t\t\t\t\t\t\t\t<i class=\"icofont-heart-beat-alt text-lg\"></i>
\t\t\t\t\t\t\t\t\t<h4 class=\"mt-3 mb-3\">Heart Disease</h4>
\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t<div class=\"content\">
\t\t\t\t\t\t\t\t\t<p class=\"mb-4\">Saepe nulla praesentium eaque omnis perferendis a doloremque.</p>
\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t</div>
\t\t\t\t\t\t
\t\t\t\t\t\t<div class=\"col-lg-4 col-md-6 col-sm-6\">
\t\t\t\t\t\t\t<div class=\"service-item mb-4\">
\t\t\t\t\t\t\t\t<div class=\"icon d-flex align-items-center\">
\t\t\t\t\t\t\t\t\t<i class=\"icofont-tooth text-lg\"></i>
\t\t\t\t\t\t\t\t\t<h4 class=\"mt-3 mb-3\">Dental Care</h4>
\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t<div class=\"content\">
\t\t\t\t\t\t\t\t\t<p class=\"mb-4\">Saepe nulla praesentium eaque omnis perferendis a doloremque.</p>
\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t</div>
\t\t\t
\t\t\t
\t\t\t\t\t\t<div class=\"col-lg-4 col-md-6 col-sm-6\">
\t\t\t\t\t\t\t<div class=\"service-item mb-4\">
\t\t\t\t\t\t\t\t<div class=\"icon d-flex align-items-center\">
\t\t\t\t\t\t\t\t\t<i class=\"icofont-crutch text-lg\"></i>
\t\t\t\t\t\t\t\t\t<h4 class=\"mt-3 mb-3\">Body Surgery</h4>
\t\t\t\t\t\t\t\t</div>
\t\t\t
\t\t\t\t\t\t\t\t<div class=\"content\">
\t\t\t\t\t\t\t\t\t<p class=\"mb-4\">Saepe nulla praesentium eaque omnis perferendis a doloremque.</p>
\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t</div>
\t\t\t
\t\t\t\t\t\t<div class=\"col-lg-4 col-md-6 col-sm-6\">
\t\t\t\t\t\t\t<div class=\"service-item mb-4\">
\t\t\t\t\t\t\t\t<div class=\"icon d-flex align-items-center\">
\t\t\t\t\t\t\t\t\t<i class=\"icofont-brain-alt text-lg\"></i>
\t\t\t\t\t\t\t\t\t<h4 class=\"mt-3 mb-3\">Neurology Sargery</h4>
\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t<div class=\"content\">
\t\t\t\t\t\t\t\t\t<p class=\"mb-4\">Saepe nulla praesentium eaque omnis perferendis a doloremque.</p>
\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t</div>
\t\t\t\t\t\t
\t\t\t\t\t\t<div class=\"col-lg-4 col-md-6 col-sm-6\">
\t\t\t\t\t\t\t<div class=\"service-item mb-4\">
\t\t\t\t\t\t\t\t<div class=\"icon d-flex align-items-center\">
\t\t\t\t\t\t\t\t\t<i class=\"icofont-dna-alt-1 text-lg\"></i>
\t\t\t\t\t\t\t\t\t<h4 class=\"mt-3 mb-3\">Gynecology</h4>
\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t<div class=\"content\">
\t\t\t\t\t\t\t\t\t<p class=\"mb-4\">Saepe nulla praesentium eaque omnis perferendis a doloremque.</p>
\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t</div>
\t\t\t\t\t</div>
\t\t\t\t</div>
\t\t\t</section>
\t\t\t<section class=\"section appoinment\">
\t\t\t\t<div class=\"container\">
\t\t\t\t\t<div class=\"row align-items-center\">
\t\t\t\t\t\t<div class=\"col-lg-6 \">
\t\t\t\t\t\t\t<div class=\"appoinment-content\">
\t\t\t\t\t\t\t\t<img src=\"";
        // line 352
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Front/images/about/img-3.jpg"), "html", null, true);
        yield "\" alt=\"\" class=\"img-fluid\">
\t\t\t\t\t\t\t\t<div class=\"emergency\">
\t\t\t\t\t\t\t\t\t<h2 class=\"text-lg\"><i class=\"icofont-phone-circle text-lg\"></i>+23 345 67980</h2>
\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t</div>
\t\t\t\t\t\t<div class=\"col-lg-6 col-md-10 \">
\t\t\t\t\t\t\t<div class=\"appoinment-wrap mt-5 mt-lg-0\">
\t\t\t\t\t\t\t\t<h2 class=\"mb-2 title-color\">Book appoinment</h2>
\t\t\t\t\t\t\t\t<p class=\"mb-4\">Mollitia dicta commodi est recusandae iste, natus eum asperiores corrupti qui velit . Iste dolorum atque similique praesentium soluta.</p>
\t\t\t\t\t\t\t\t\t <form id=\"#\" class=\"appoinment-form\" method=\"post\" action=\"#\">
\t\t\t\t\t\t\t\t<div class=\"row\">
\t\t\t\t\t\t\t\t\t <div class=\"col-lg-6\">
\t\t\t\t\t\t\t\t\t\t<div class=\"form-group\">
\t\t\t\t\t\t\t\t\t\t\t<select class=\"form-control\" id=\"exampleFormControlSelect1\">
\t\t\t\t\t\t\t\t\t\t\t  <option>Choose Department</option>
\t\t\t\t\t\t\t\t\t\t\t  <option>Software Design</option>
\t\t\t\t\t\t\t\t\t\t\t  <option>Development cycle</option>
\t\t\t\t\t\t\t\t\t\t\t  <option>Software Development</option>
\t\t\t\t\t\t\t\t\t\t\t  <option>Maintenance</option>
\t\t\t\t\t\t\t\t\t\t\t  <option>Process Query</option>
\t\t\t\t\t\t\t\t\t\t\t  <option>Cost and Duration</option>
\t\t\t\t\t\t\t\t\t\t\t  <option>Modal Delivery</option>
\t\t\t\t\t\t\t\t\t\t\t</select>
\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t<div class=\"col-lg-6\">
\t\t\t\t\t\t\t\t\t\t<div class=\"form-group\">
\t\t\t\t\t\t\t\t\t\t\t<select class=\"form-control\" id=\"exampleFormControlSelect2\">
\t\t\t\t\t\t\t\t\t\t\t  <option>Select Doctors</option>
\t\t\t\t\t\t\t\t\t\t\t  <option>Software Design</option>
\t\t\t\t\t\t\t\t\t\t\t  <option>Development cycle</option>
\t\t\t\t\t\t\t\t\t\t\t  <option>Software Development</option>
\t\t\t\t\t\t\t\t\t\t\t  <option>Maintenance</option>
\t\t\t\t\t\t\t\t\t\t\t  <option>Process Query</option>
\t\t\t\t\t\t\t\t\t\t\t  <option>Cost and Duration</option>
\t\t\t\t\t\t\t\t\t\t\t  <option>Modal Delivery</option>
\t\t\t\t\t\t\t\t\t\t\t</select>
\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t</div>
\t\t\t
\t\t\t\t\t\t\t\t\t <div class=\"col-lg-6\">
\t\t\t\t\t\t\t\t\t\t<div class=\"form-group\">
\t\t\t\t\t\t\t\t\t\t\t<input name=\"date\" id=\"date\" type=\"text\" class=\"form-control\" placeholder=\"dd/mm/yyyy\">
\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t</div>
\t\t\t
\t\t\t\t\t\t\t\t\t<div class=\"col-lg-6\">
\t\t\t\t\t\t\t\t\t\t<div class=\"form-group\">
\t\t\t\t\t\t\t\t\t\t\t<input name=\"time\" id=\"time\" type=\"text\" class=\"form-control\" placeholder=\"Time\">
\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t <div class=\"col-lg-6\">
\t\t\t\t\t\t\t\t\t\t<div class=\"form-group\">
\t\t\t\t\t\t\t\t\t\t\t<input name=\"name\" id=\"name\" type=\"text\" class=\"form-control\" placeholder=\"Full Name\">
\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t</div>
\t\t\t
\t\t\t\t\t\t\t\t\t<div class=\"col-lg-6\">
\t\t\t\t\t\t\t\t\t\t<div class=\"form-group\">
\t\t\t\t\t\t\t\t\t\t\t<input name=\"phone\" id=\"phone\" type=\"Number\" class=\"form-control\" placeholder=\"Phone Number\">
\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t<div class=\"form-group-2 mb-4\">
\t\t\t\t\t\t\t\t\t<textarea name=\"message\" id=\"message\" class=\"form-control\" rows=\"6\" placeholder=\"Your Message\"></textarea>
\t\t\t\t\t\t\t\t</div>
\t\t\t
\t\t\t\t\t\t\t\t<a class=\"btn btn-main btn-round-full\" href=\"appoinment.html\" >Make Appoinment <i class=\"icofont-simple-right ml-2  \"></i></a>
\t\t\t\t\t\t\t</form>
\t\t\t\t\t\t</div>
\t\t\t\t\t\t</div>
\t\t\t\t\t</div>
\t\t\t\t</div>
\t\t\t</section>
\t\t\t<section class=\"section testimonial-2 gray-bg\">
\t\t\t\t<div class=\"container\">
\t\t\t\t\t<div class=\"row justify-content-center\">
\t\t\t\t\t\t<div class=\"col-lg-7\">
\t\t\t\t\t\t\t<div class=\"section-title text-center\">
\t\t\t\t\t\t\t\t<h2>We served over 5000+ Patients</h2>
\t\t\t\t\t\t\t\t<div class=\"divider mx-auto my-4\"></div>
\t\t\t\t\t\t\t\t<p>Lets know moreel necessitatibus dolor asperiores illum possimus sint voluptates incidunt molestias nostrum laudantium. Maiores porro cumque quaerat.</p>
\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t</div>
\t\t\t\t\t</div>
\t\t\t\t</div>
\t\t\t
\t\t\t\t<div class=\"container\">
\t\t\t\t\t<div class=\"row align-items-center\">
\t\t\t\t\t\t<div class=\"col-lg-12 testimonial-wrap-2\">
\t\t\t\t\t\t\t<div class=\"testimonial-block style-2  gray-bg\">
\t\t\t\t\t\t\t\t<i class=\"icofont-quote-right\"></i>
\t\t\t
\t\t\t\t\t\t\t\t<div class=\"testimonial-thumb\">*
\t\t\t\t\t\t\t\t\t
\t\t\t\t\t\t\t\t\t<img src=\"";
        // line 448
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Front/images/team/test-thumb1.jpg"), "html", null, true);
        yield "\" alt=\"\" class=\"img-fluid\">
\t\t\t\t\t\t\t\t</div>
\t\t\t
\t\t\t\t\t\t\t\t<div class=\"client-info \">
\t\t\t\t\t\t\t\t\t<h4>Amazing service!</h4>
\t\t\t\t\t\t\t\t\t<span>John Partho</span>
\t\t\t\t\t\t\t\t\t<p>
\t\t\t\t\t\t\t\t\t\tThey provide great service facilty consectetur adipisicing elit. Itaque rem, praesentium, iure, ipsum magnam deleniti a vel eos adipisci suscipit fugit placeat.
\t\t\t\t\t\t\t\t\t</p>
\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t</div>
\t\t\t
\t\t\t\t\t\t\t<div class=\"testimonial-block style-2  gray-bg\">
\t\t\t\t\t\t\t\t<div class=\"testimonial-thumb\">
\t\t\t\t\t\t\t\t\t<img src=\"";
        // line 462
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Front/images/team/test-thumb2.jpg"), "html", null, true);
        yield "\" alt=\"\" class=\"img-fluid\">
\t\t\t\t\t\t\t\t</div>
\t\t\t
\t\t\t\t\t\t\t\t<div class=\"client-info\">
\t\t\t\t\t\t\t\t\t<h4>Expert doctors!</h4>
\t\t\t\t\t\t\t\t\t<span>Mullar Sarth</span>
\t\t\t\t\t\t\t\t\t<p>
\t\t\t\t\t\t\t\t\t\tThey provide great service facilty consectetur adipisicing elit. Itaque rem, praesentium, iure, ipsum magnam deleniti a vel eos adipisci suscipit fugit placeat.
\t\t\t\t\t\t\t\t\t</p>
\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t
\t\t\t\t\t\t\t\t<i class=\"icofont-quote-right\"></i>
\t\t\t\t\t\t\t</div>
\t\t\t
\t\t\t\t\t\t\t<div class=\"testimonial-block style-2  gray-bg\">
\t\t\t\t\t\t\t\t<div class=\"testimonial-thumb\">
\t\t\t\t\t\t\t\t\t<img src=\"";
        // line 478
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Front/images/team/test-thumb3.jpg"), "html", null, true);
        yield "\" alt=\"\" class=\"img-fluid\">
\t\t\t\t\t\t\t\t</div>
\t\t\t
\t\t\t\t\t\t\t\t<div class=\"client-info\">
\t\t\t\t\t\t\t\t\t<h4>Good Support!</h4>
\t\t\t\t\t\t\t\t\t<span>Kolis Mullar</span>
\t\t\t\t\t\t\t\t\t<p>
\t\t\t\t\t\t\t\t\t\tThey provide great service facilty consectetur adipisicing elit. Itaque rem, praesentium, iure, ipsum magnam deleniti a vel eos adipisci suscipit fugit placeat.
\t\t\t\t\t\t\t\t\t</p>
\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t
\t\t\t\t\t\t\t\t<i class=\"icofont-quote-right\"></i>
\t\t\t\t\t\t\t</div>
\t\t\t
\t\t\t\t\t\t\t<div class=\"testimonial-block style-2  gray-bg\">
\t\t\t\t\t\t\t\t<div class=\"testimonial-thumb\">
\t\t\t\t\t\t\t\t\t<img src=\"";
        // line 494
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Front/images/team/test-thumb4.jpg"), "html", null, true);
        yield "\" alt=\"\" class=\"img-fluid\">
\t\t\t\t\t\t\t\t</div>
\t\t\t
\t\t\t\t\t\t\t\t<div class=\"client-info\">
\t\t\t\t\t\t\t\t\t<h4>Nice Environment!</h4>
\t\t\t\t\t\t\t\t\t<span>Partho Sarothi</span>
\t\t\t\t\t\t\t\t\t<p class=\"mt-4\">
\t\t\t\t\t\t\t\t\t\tThey provide great service facilty consectetur adipisicing elit. Itaque rem, praesentium, iure, ipsum magnam deleniti a vel eos adipisci suscipit fugit placeat.
\t\t\t\t\t\t\t\t\t</p>
\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t<i class=\"icofont-quote-right\"></i>
\t\t\t\t\t\t\t</div>
\t\t\t
\t\t\t\t\t\t\t<div class=\"testimonial-block style-2  gray-bg\">
\t\t\t\t\t\t\t\t<div class=\"testimonial-thumb\">
\t\t\t\t\t\t\t\t\t<img src=\"";
        // line 509
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Front/images/team/test-thumb1.jpg"), "html", null, true);
        yield "\" alt=\"\" class=\"img-fluid\">
\t\t\t\t\t\t\t\t</div>
\t\t\t
\t\t\t\t\t\t\t\t<div class=\"client-info\">
\t\t\t\t\t\t\t\t\t<h4>Modern Service!</h4>
\t\t\t\t\t\t\t\t\t<span>Kolis Mullar</span>
\t\t\t\t\t\t\t\t\t<p>
\t\t\t\t\t\t\t\t\t\tThey provide great service facilty consectetur adipisicing elit. Itaque rem, praesentium, iure, ipsum magnam deleniti a vel eos adipisci suscipit fugit placeat.
\t\t\t\t\t\t\t\t\t</p>
\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t<i class=\"icofont-quote-right\"></i>
\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t</div>
\t\t\t\t\t</div>
\t\t\t\t</div>
\t\t\t</section>
\t\t\t<section class=\"section clients\">
\t\t\t\t<div class=\"container\">
\t\t\t\t\t<div class=\"row justify-content-center\">
\t\t\t\t\t\t<div class=\"col-lg-7\">
\t\t\t\t\t\t\t<div class=\"section-title text-center\">
\t\t\t\t\t\t\t\t<h2>Partners who support us</h2>
\t\t\t\t\t\t\t\t<div class=\"divider mx-auto my-4\"></div>
\t\t\t\t\t\t\t\t<p>Lets know moreel necessitatibus dolor asperiores illum possimus sint voluptates incidunt molestias nostrum laudantium. Maiores porro cumque quaerat.</p>
\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t</div>
\t\t\t\t\t</div>
\t\t\t\t</div>
\t\t\t
\t\t\t\t<div class=\"container\">
\t\t\t\t\t<div class=\"row clients-logo\">
\t\t\t\t\t\t<div class=\"col-lg-2\">
\t\t\t\t\t\t\t<div class=\"client-thumb\">
\t\t\t\t\t\t\t\t
\t\t\t\t\t\t\t\t<img src=\"";
        // line 543
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Front/images/about/1.png"), "html", null, true);
        yield "\" alt=\"\" class=\"img-fluid\">
\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t</div>
\t\t\t\t\t\t<div class=\"col-lg-2\">
\t\t\t\t\t\t\t<div class=\"client-thumb\">
\t\t\t\t\t\t\t\t<img src=\"";
        // line 548
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Front/images/about/2.png"), "html", null, true);
        yield "\" alt=\"\" class=\"img-fluid\">
\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t</div>
\t\t\t\t\t\t<div class=\"col-lg-2\">
\t\t\t\t\t\t\t<div class=\"client-thumb\">
\t\t\t\t\t\t\t\t<img src=\"";
        // line 553
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Front/images/about/3.png"), "html", null, true);
        yield "\" alt=\"\" class=\"img-fluid\">
\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t</div>
\t\t\t\t\t\t<div class=\"col-lg-2\">
\t\t\t\t\t\t\t<div class=\"client-thumb\">
\t\t\t\t\t\t\t\t<img src=\"";
        // line 558
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Front/images/about/4.png"), "html", null, true);
        yield "\" alt=\"\" class=\"img-fluid\">
\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t</div>
\t\t\t\t\t\t<div class=\"col-lg-2\">
\t\t\t\t\t\t\t<div class=\"client-thumb\">
\t\t\t\t\t\t\t\t<img src=\"";
        // line 563
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Front/images/about/5.png"), "html", null, true);
        yield "\" alt=\"\" class=\"img-fluid\">
\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t</div>
\t\t\t\t\t\t<div class=\"col-lg-2\">
\t\t\t\t\t\t\t<div class=\"client-thumb\">
\t\t\t\t\t\t\t\t<img src=\"";
        // line 568
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Front/images/about/6.png"), "html", null, true);
        yield "\" alt=\"\" class=\"img-fluid\">
\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t</div>
\t\t\t\t\t\t<div class=\"col-lg-2\">
\t\t\t\t\t\t\t<div class=\"client-thumb\">
\t\t\t\t\t\t\t\t<img src=\"";
        // line 573
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Front/images/about/3.png"), "html", null, true);
        yield "\" class=\"img-fluid\">
\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t</div>
\t\t\t\t\t\t<div class=\"col-lg-2\">
\t\t\t\t\t\t\t<div class=\"client-thumb\">
\t\t\t\t\t\t\t\t<img src=\"";
        // line 578
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Front/images/about/4.png"), "html", null, true);
        yield "\" alt=\"\" class=\"img-fluid\">
\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t</div>
\t\t\t\t\t\t<div class=\"col-lg-2\">
\t\t\t\t\t\t\t<div class=\"client-thumb\">
\t\t\t\t\t\t\t\t<img src=\"";
        // line 583
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Front/images/about/5.png"), "html", null, true);
        yield "\" alt=\"\" class=\"img-fluid\">
\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t</div>
\t\t\t\t\t\t<div class=\"col-lg-2\">
\t\t\t\t\t\t\t<div class=\"client-thumb\">
\t\t\t\t\t\t\t\t<img src=\"";
        // line 588
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Front/images/about/1.png"), "html", null, true);
        yield "\" alt=\"\" class=\"img-fluid\">
\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t</div>
\t\t\t\t\t</div>
\t\t\t\t</div>
\t\t\t</section>
\t\t\t<footer class=\"footer section gray-bg\">
\t\t\t\t<div class=\"container\">
\t\t\t\t\t<div class=\"row\">
\t\t\t\t\t\t<div class=\"col-lg-4 mr-auto col-sm-6\">
\t\t\t\t\t\t\t<div class=\"widget mb-5 mb-lg-0\">
\t\t\t\t\t\t\t\t<div class=\"logo mb-4\">
\t\t\t\t\t\t\t\t\t<img src=\"";
        // line 600
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Front/images/innova.png"), "html", null, true);
        yield "\" alt=\"\" class=\"img-fluid\">
\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t<p>Tempora dolorem voluptatum nam vero assumenda voluptate, facilis ad eos obcaecati tenetur veritatis eveniet distinctio possimus.</p>
\t\t\t
\t\t\t\t\t\t\t\t<ul class=\"list-inline footer-socials mt-4\">
\t\t\t\t\t\t\t\t\t<li class=\"list-inline-item\">
\t\t\t\t\t\t\t\t\t\t<a href=\"https://www.facebook.com/themefisher\"><i class=\"icofont-facebook\"></i></a>
\t\t\t\t\t\t\t\t\t</li>
\t\t\t\t\t\t\t\t\t<li class=\"list-inline-item\">
\t\t\t\t\t\t\t\t\t\t<a href=\"https://twitter.com/themefisher\"><i class=\"icofont-twitter\"></i></a>
\t\t\t\t\t\t\t\t\t</li>
\t\t\t\t\t\t\t\t\t<li class=\"list-inline-item\">
\t\t\t\t\t\t\t\t\t\t<a href=\"https://www.pinterest.com/themefisher/\"><i class=\"icofont-linkedin\"></i></a>
\t\t\t\t\t\t\t\t\t</li>
\t\t\t\t\t\t\t\t</ul>
\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t</div>
\t\t\t
\t\t\t\t\t\t<div class=\"col-lg-2 col-md-6 col-sm-6\">
\t\t\t\t\t\t\t<div class=\"widget mb-5 mb-lg-0\">
\t\t\t\t\t\t\t\t<h4 class=\"text-capitalize mb-3\">Department</h4>
\t\t\t\t\t\t\t\t<div class=\"divider mb-4\"></div>
\t\t\t
\t\t\t\t\t\t\t\t<ul class=\"list-unstyled footer-menu lh-35\">
\t\t\t\t\t\t\t\t\t<li><a href=\"#!\">Surgery </a></li>
\t\t\t\t\t\t\t\t\t<li><a href=\"#!\">Wome's Health</a></li>
\t\t\t\t\t\t\t\t\t<li><a href=\"#!\">Radiology</a></li>
\t\t\t\t\t\t\t\t\t<li><a href=\"#!\">Cardioc</a></li>
\t\t\t\t\t\t\t\t\t<li><a href=\"#!\">Medicine</a></li>
\t\t\t\t\t\t\t\t</ul>
\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t</div>
\t\t\t
\t\t\t\t\t\t<div class=\"col-lg-2 col-md-6 col-sm-6\">
\t\t\t\t\t\t\t<div class=\"widget mb-5 mb-lg-0\">
\t\t\t\t\t\t\t\t<h4 class=\"text-capitalize mb-3\">Support</h4>
\t\t\t\t\t\t\t\t<div class=\"divider mb-4\"></div>
\t\t\t
\t\t\t\t\t\t\t\t<ul class=\"list-unstyled footer-menu lh-35\">
\t\t\t\t\t\t\t\t\t<li><a href=\"#!\">Terms & Conditions</a></li>
\t\t\t\t\t\t\t\t\t<li><a href=\"#!\">Privacy Policy</a></li>
\t\t\t\t\t\t\t\t\t<li><a href=\"#!\">Company Support </a></li>
\t\t\t\t\t\t\t\t\t<li><a href=\"#!\">FAQuestions</a></li>
\t\t\t\t\t\t\t\t\t<li><a href=\"#!\">Company Licence</a></li>
\t\t\t\t\t\t\t\t</ul>
\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t</div>
\t\t\t
\t\t\t\t\t\t<div class=\"col-lg-3 col-md-6 col-sm-6\">
\t\t\t\t\t\t\t<div class=\"widget widget-contact mb-5 mb-lg-0\">
\t\t\t\t\t\t\t\t<h4 class=\"text-capitalize mb-3\">Get in Touch</h4>
\t\t\t\t\t\t\t\t<div class=\"divider mb-4\"></div>
\t\t\t
\t\t\t\t\t\t\t\t<div class=\"footer-contact-block mb-4\">
\t\t\t\t\t\t\t\t\t<div class=\"icon d-flex align-items-center\">
\t\t\t\t\t\t\t\t\t\t<i class=\"icofont-email mr-3\"></i>
\t\t\t\t\t\t\t\t\t\t<span class=\"h6 mb-0\">Support Available for 24/7</span>
\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t<h4 class=\"mt-2\"><a href=\"mailto:support@email.com\">Support@email.com</a></h4>
\t\t\t\t\t\t\t\t</div>
\t\t\t
\t\t\t\t\t\t\t\t<div class=\"footer-contact-block\">
\t\t\t\t\t\t\t\t\t<div class=\"icon d-flex align-items-center\">
\t\t\t\t\t\t\t\t\t\t<i class=\"icofont-support mr-3\"></i>
\t\t\t\t\t\t\t\t\t\t<span class=\"h6 mb-0\">Mon to Fri : 08:30 - 18:00</span>
\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t<h4 class=\"mt-2\"><a href=\"tel:+23-345-67890\">+23-456-6588</a></h4>
\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t</div>
\t\t\t\t\t</div>
\t\t\t
\t\t\t\t\t<div class=\"footer-btm py-4 mt-5\">
\t\t\t\t\t\t<div class=\"row align-items-center justify-content-between\">
\t\t\t\t\t\t\t<div class=\"col-lg-6\">
\t\t\t\t\t\t\t\t<div class=\"copyright\">
\t\t\t\t\t\t\t\t\tCopyright &copy; 2021, Designed &amp; Developed by <a href=\"https://themefisher.com/\">Themefisher</a>
\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t<div class=\"col-lg-6\">
\t\t\t\t\t\t\t\t<div class=\"subscribe-form text-lg-right mt-5 mt-lg-0\">
\t\t\t\t\t\t\t\t\t<form action=\"#\" class=\"subscribe\">
\t\t\t\t\t\t\t\t\t\t<input type=\"text\" class=\"form-control\" placeholder=\"Your Email address\" required>
\t\t\t\t\t\t\t\t\t\t<button type=\"submit\" class=\"btn btn-main-2 btn-round-full\">Subscribe</button>
\t\t\t\t\t\t\t\t\t</form>
\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t</div>
\t\t\t
\t\t\t\t\t\t<div class=\"row\">
\t\t\t\t\t\t\t<div class=\"col-lg-4\">
\t\t\t\t\t\t\t\t<a class=\"backtop scroll-top-to\" href=\"#top\">
\t\t\t\t\t\t\t\t\t<i class=\"icofont-long-arrow-up\"></i>
\t\t\t\t\t\t\t\t</a>
\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t</div>
\t\t\t\t\t</div>
\t\t\t\t</div>
\t\t\t</footer>

\t<script src=\"";
        // line 700
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Front/js/jquery-3.3.1.min.js"), "html", null, true);
        yield "\"></script>
\t<script src=\"";
        // line 701
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Front/js/popper.min.js"), "html", null, true);
        yield "\"></script>
\t<script src=\"";
        // line 702
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Front/js/bootstrap.min.js"), "html", null, true);
        yield "\"></script>
\t<script src=\"";
        // line 703
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Front/js/owl.carousel.min.js"), "html", null, true);
        yield "\"></script>
\t<script src=\"";
        // line 704
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Front/js/jquery.magnific-popup.min.js"), "html", null, true);
        yield "\"></script>
\t<script src=\"";
        // line 705
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Front/js/jquery.easing.1.3.js"), "html", null, true);
        yield "\"></script>
\t<script src=\"";
        // line 706
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Front/js/isotope.pkgd.min.js"), "html", null, true);
        yield "\"></script>
\t<script src=\"";
        // line 707
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Front/js/slicknav.min.js"), "html", null, true);
        yield "\"></script>
\t<script src=\"";
        // line 708
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Front/js/jquery.nicescroll.min.js"), "html", null, true);
        yield "\"></script>
\t<script src=\"";
        // line 709
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("Front/js/main.js"), "html", null, true);
        yield "\"></script>
\t
</body>
</html>";
        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "Front office/index.html.twig";
    }

    /**
     * @codeCoverageIgnore
     */
    public function isTraitable(): bool
    {
        return false;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo(): array
    {
        return array (  875 => 709,  871 => 708,  867 => 707,  863 => 706,  859 => 705,  855 => 704,  851 => 703,  847 => 702,  843 => 701,  839 => 700,  736 => 600,  721 => 588,  713 => 583,  705 => 578,  697 => 573,  689 => 568,  681 => 563,  673 => 558,  665 => 553,  657 => 548,  649 => 543,  612 => 509,  594 => 494,  575 => 478,  556 => 462,  539 => 448,  440 => 352,  291 => 206,  283 => 201,  278 => 199,  196 => 120,  192 => 119,  116 => 46,  86 => 19,  77 => 13,  72 => 11,  68 => 10,  64 => 9,  60 => 8,  56 => 7,  48 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("<!DOCTYPE html>
<html lang=\"en\">
<head>
    <meta charset=\"UTF-8\">
    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">
    <title>Novena - Health Care & Medical Template</title>
\t<link rel=\"stylesheet\" href=\"{{ asset('Front/css/style.css') }}\">
\t<link rel=\"stylesheet\" href=\"{{ asset('Front/plugins/bootstrap/bootstrap.min.css') }}\">
<link rel=\"stylesheet\" href=\"{{ asset('Front/plugins/icofont/icofont.min.css') }}\">
<link rel=\"stylesheet\" href=\"{{ asset('Front/plugins/slick-carousel/slick/slick.css') }}\">
<link rel=\"stylesheet\" href=\"{{ asset('Front/plugins/slick-carousel/slick/slick-theme.css') }}\">

<link rel=\"stylesheet\" href=\"{{ asset('Front/css/style.css') }}\">

\t
<body>

    <header>
\t\t<img src=\"{{ asset('Front/images/innova.png') }}\" alt=\"Logo\">
\t\t<body id=\"top\">

\t\t\t<header>
\t\t\t\t<div class=\"header-top-bar\">
\t\t\t\t\t<div class=\"container\">
\t\t\t\t\t\t<div class=\"row align-items-center\">
\t\t\t\t\t\t\t<div class=\"col-lg-6\">
\t\t\t\t\t\t\t\t<ul class=\"top-bar-info list-inline-item pl-0 mb-0\">
\t\t\t\t\t\t\t\t\t<li class=\"list-inline-item\"><a href=\"mailto:support@gmail.com\"><i class=\"icofont-support-faq mr-2\"></i>support@novena.com</a></li>
\t\t\t\t\t\t\t\t\t<li class=\"list-inline-item\"><i class=\"icofont-location-pin mr-2\"></i>Address Ta-134/A, New York, USA </li>
\t\t\t\t\t\t\t\t</ul>
\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t<div class=\"col-lg-6\">
\t\t\t\t\t\t\t\t<div class=\"text-lg-right top-right-bar mt-2 mt-lg-0\">
\t\t\t\t\t\t\t\t\t<a href=\"tel:+23-345-67890\">
\t\t\t\t\t\t\t\t\t\t<span>Call Now : </span>
\t\t\t\t\t\t\t\t\t\t<span class=\"h4\">823-4565-13456</span>
\t\t\t\t\t\t\t\t\t</a>
\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t</div>
\t\t\t\t\t</div>
\t\t\t\t</div>
\t\t\t\t<nav class=\"navbar navbar-expand-lg navigation\" id=\"navbar\">
\t\t\t\t\t<div class=\"container\">
\t\t\t\t\t\t<a class=\"navbar-brand\" href=\"index.html\">
\t\t\t\t\t\t\t<img src=\"{{ asset('Front/images/innova.png') }}\" alt=\"\" class=\"img-fluid\">
\t\t\t\t\t\t</a>
\t\t\t
\t\t\t\t\t\t<button class=\"navbar-toggler collapsed\" type=\"button\" data-toggle=\"collapse\" data-target=\"#navbarmain\"
\t\t\t\t\t\t\taria-controls=\"navbarmain\" aria-expanded=\"false\" aria-label=\"Toggle navigation\">
\t\t\t\t\t\t\t<span class=\"icofont-navigation-menu\"></span>
\t\t\t\t\t\t</button>
\t\t\t
\t\t\t\t\t\t<div class=\"collapse navbar-collapse\" id=\"navbarmain\">
\t\t\t\t\t\t\t<ul class=\"navbar-nav ml-auto\">
\t\t\t\t\t\t\t\t<li class=\"nav-item active\"><a class=\"nav-link\" href=\"index.html\">Home</a></li>
\t\t\t\t\t\t\t\t<li class=\"nav-item\"><a class=\"nav-link\" href=\"about.html\">About</a></li>
\t\t\t\t\t\t\t\t<li class=\"nav-item\"><a class=\"nav-link\" href=\"service.html\">Services</a></li>
\t\t\t
\t\t\t\t\t\t\t\t<li class=\"nav-item dropdown\">
\t\t\t\t\t\t\t\t\t<a class=\"nav-link dropdown-toggle\"href=\"index.html\" id=\"dropdown02\" data-toggle=\"dropdown\"
\t\t\t\t\t\t\t\t\t\taria-haspopup=\"true\" aria-expanded=\"false\">Department <i class=\"icofont-thin-down\"></i></a>
\t\t\t\t\t\t\t\t\t<ul class=\"dropdown-menu\" aria-labelledby=\"dropdown02\">
\t\t\t\t\t\t\t\t\t\t<li><a class=\"dropdown-item\" href=\"index.html\">Departments</a></li>
\t\t\t\t\t\t\t\t\t\t<li><a class=\"dropdown-item\" href=\"department-single.html\">Department Single</a></li>
\t\t\t\t\t\t\t\t
\t\t\t\t\t\t\t\t\t\t<li class=\"dropdown dropdown-submenu dropright\">
\t\t\t\t\t\t\t\t\t\t\t<a class=\"dropdown-item dropdown-toggle\" href=\"#!\" id=\"dropdown0301\" role=\"button\" data-toggle=\"dropdown\" aria-haspopup=\"true\" aria-expanded=\"false\">Sub Menu</a>
\t\t\t\t\t\t
\t\t\t\t\t\t\t\t\t\t\t<ul class=\"dropdown-menu\" aria-labelledby=\"dropdown0301\">
\t\t\t\t\t\t\t\t\t\t\t\t<li><a class=\"dropdown-item\" href=\"index.html\">Submenu 01</a></li>
\t\t\t\t\t\t\t\t\t\t\t\t<li><a class=\"dropdown-item\" href=\"index.html\">Submenu 02</a></li>
\t\t\t\t\t\t\t\t\t\t\t</ul>
\t\t\t\t\t\t\t\t\t\t</li>
\t\t\t\t\t\t\t\t\t</ul>
\t\t\t\t\t\t\t\t</li>
\t\t\t
\t\t\t\t\t\t\t\t<li class=\"nav-item dropdown\">
\t\t\t\t\t\t\t\t\t<a class=\"nav-link dropdown-toggle\" href=\"doctor.html\" id=\"dropdown03\" data-toggle=\"dropdown\"
\t\t\t\t\t\t\t\t\t\taria-haspopup=\"true\" aria-expanded=\"false\">Doctors <i class=\"icofont-thin-down\"></i></a>
\t\t\t\t\t\t\t\t\t<ul class=\"dropdown-menu\" aria-labelledby=\"dropdown03\">
\t\t\t\t\t\t\t\t\t\t<li><a class=\"dropdown-item\" href=\"doctor.html\">Doctors</a></li>
\t\t\t\t\t\t\t\t\t\t<li><a class=\"dropdown-item\" href=\"doctor-single.html\">Doctor Single</a></li>
\t\t\t\t\t\t\t\t\t\t<li><a class=\"dropdown-item\" href=\"appoinment.html\">Appoinment</a></li>
\t\t\t
\t\t\t\t\t\t\t\t\t\t<li class=\"dropdown dropdown-submenu dropleft\">
\t\t\t\t\t\t\t\t\t\t\t<a class=\"dropdown-item dropdown-toggle\" href=\"#!\" id=\"dropdown0501\" role=\"button\" data-toggle=\"dropdown\" aria-haspopup=\"true\" aria-expanded=\"false\">Sub Menu</a>
\t\t\t\t\t\t
\t\t\t\t\t\t\t\t\t\t\t<ul class=\"dropdown-menu\" aria-labelledby=\"dropdown0501\">
\t\t\t\t\t\t\t\t\t\t\t\t<li><a class=\"dropdown-item\" href=\"index.html\">Submenu 01</a></li>
\t\t\t\t\t\t\t\t\t\t\t\t<li><a class=\"dropdown-item\" href=\"index.html\">Submenu 02</a></li>
\t\t\t\t\t\t\t\t\t\t\t</ul>
\t\t\t\t\t\t\t\t\t\t</li>
\t\t\t\t\t\t\t\t\t</ul>
\t\t\t\t\t\t\t\t</li>
\t\t\t
\t\t\t\t\t\t\t\t<li class=\"nav-item dropdown\">
\t\t\t\t\t\t\t\t\t<a class=\"nav-link dropdown-toggle\" href=\"blog-sidebar.html\" id=\"dropdown05\" data-toggle=\"dropdown\"
\t\t\t\t\t\t\t\t\t\taria-haspopup=\"true\" aria-expanded=\"false\">Blog <i class=\"icofont-thin-down\"></i></a>
\t\t\t\t\t\t\t\t\t<ul class=\"dropdown-menu\" aria-labelledby=\"dropdown05\">
\t\t\t\t\t\t\t\t\t\t<li><a class=\"dropdown-item\" href=\"blog-sidebar.html\">Blog with Sidebar</a></li>
\t\t\t\t\t\t\t\t\t\t<li><a class=\"dropdown-item\" href=\"blog-single.html\">Blog Single</a></li>
\t\t\t\t\t\t\t\t\t</ul>
\t\t\t\t\t\t\t\t</li>
\t\t\t\t\t\t\t\t<li class=\"nav-item dropdown\">
\t\t\t\t\t\t\t\t\t<a class=\"nav-link dropdown-toggle\" href=\"blog-sidebar.html\" id=\"dropdown05\" data-toggle=\"dropdown\"
\t\t\t\t\t\t\t\t\t\taria-haspopup=\"true\" aria-expanded=\"false\">Blog <i class=\"icofont-thin-down\"></i></a>
\t\t\t\t\t\t\t\t\t<ul class=\"dropdown-menu\" aria-labelledby=\"dropdown05\">
\t\t\t\t\t\t\t\t\t\t<li><a class=\"dropdown-item\" href=\"blog-sidebar.html\">Blog with Sidebar</a></li>
\t\t\t\t\t\t\t\t\t\t<li><a class=\"dropdown-item\" href=\"blog-single.html\">Blog Single</a></li>
\t\t\t\t\t\t\t\t\t</ul>
\t\t\t\t\t\t\t\t</li>

\t\t\t\t\t\t\t\t<li class=\"nav-item\"><a class=\"nav-link\" href=\"contact.html\">Contact</a></li>
\t\t\t\t\t\t\t\t<li class=\"nav-item dropdown\">
\t\t\t\t\t\t\t\t\t<a class=\"nav-link dropdown-toggle\" href=\"blog-sidebar.html\" id=\"dropdown05\" data-toggle=\"dropdown\"
\t\t\t\t\t\t\t\t\t\taria-haspopup=\"true\" aria-expanded=\"false\">Compte <i class=\"icofont-thin-down\"></i></a>
\t\t\t\t\t\t\t\t\t<ul class=\"dropdown-menu\" aria-labelledby=\"dropdown05\">
\t\t\t\t\t\t\t\t\t\t<li><a class=\"dropdown-item\" href=\"{{ path('app_profile') }}\">Profile</a></li>
\t\t\t\t\t\t\t\t\t\t<li><a class=\"dropdown-item\" href=\"{{ path('app_logout') }}\">Se Deconnecter</a></li>
\t\t\t\t\t\t\t\t\t</ul>
\t\t\t\t\t\t\t\t</li>
\t\t\t\t\t\t\t\t
\t\t\t\t\t\t\t</ul>
\t\t\t\t\t\t</div>
\t\t\t\t\t</div>
\t\t\t\t</nav>
\t\t\t</header>
\t\t\t
\t\t\t
\t\t\t<!-- Slider Start -->
\t\t\t<section class=\"banner\">
\t\t\t\t<div class=\"container\">
\t\t\t\t\t<div class=\"row\">
\t\t\t\t\t\t<div class=\"col-lg-6 col-md-12 col-xl-7\">
\t\t\t\t\t\t\t<div class=\"block\">
\t\t\t\t\t\t\t\t<div class=\"divider mb-3\"></div>
\t\t\t\t\t\t\t\t<span class=\"text-uppercase text-sm letter-spacing \">Total Health care solution</span>
\t\t\t\t\t\t\t\t<h1 class=\"mb-3 mt-3\">Your most trusted health partner</h1>
\t\t\t\t\t\t\t\t
\t\t\t\t\t\t\t\t<p class=\"mb-4 pr-5\">A repudiandae ipsam labore ipsa voluptatum quidem quae laudantium quisquam aperiam maiores sunt fugit, deserunt rem suscipit placeat.</p>
\t\t\t\t\t\t\t\t<div class=\"btn-container \">
\t\t\t\t\t\t\t\t\t<a href=\"appoinment.html\" target=\"_blank\" class=\"btn btn-main-2 btn-icon btn-round-full\">Make appoinment <i class=\"icofont-simple-right ml-2  \"></i></a>
\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t</div>
\t\t\t\t\t</div>
\t\t\t\t</div>
\t\t\t</section>
\t\t\t<section class=\"features\">
\t\t\t\t<div class=\"container\">
\t\t\t\t\t<div class=\"row\">
\t\t\t\t\t\t<div class=\"col-lg-12\">
\t\t\t\t\t\t\t<div class=\"feature-block d-lg-flex\">
\t\t\t\t\t\t\t\t<div class=\"feature-item mb-5 mb-lg-0\">
\t\t\t\t\t\t\t\t\t<div class=\"feature-icon mb-4\">
\t\t\t\t\t\t\t\t\t\t<i class=\"icofont-surgeon-alt\"></i>
\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t<span>24 Hours Service</span>
\t\t\t\t\t\t\t\t\t<h4 class=\"mb-3\">Online Appoinment</h4>
\t\t\t\t\t\t\t\t\t<p class=\"mb-4\">Get ALl time support for emergency.We have introduced the principle of family medicine.</p>
\t\t\t\t\t\t\t\t\t<a href=\"appoinment.html\" class=\"btn btn-main btn-round-full\">Make a appoinment</a>
\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t
\t\t\t\t\t\t\t\t<div class=\"feature-item mb-5 mb-lg-0\">
\t\t\t\t\t\t\t\t\t<div class=\"feature-icon mb-4\">
\t\t\t\t\t\t\t\t\t\t<i class=\"icofont-ui-clock\"></i>
\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t<span>Timing schedule</span>
\t\t\t\t\t\t\t\t\t<h4 class=\"mb-3\">Working Hours</h4>
\t\t\t\t\t\t\t\t\t<ul class=\"w-hours list-unstyled\">
\t\t\t\t\t\t\t\t\t\t<li class=\"d-flex justify-content-between\">Sun - Wed : <span>8:00 - 17:00</span></li>
\t\t\t\t\t\t\t\t\t\t<li class=\"d-flex justify-content-between\">Thu - Fri : <span>9:00 - 17:00</span></li>
\t\t\t\t\t\t\t\t\t\t<li class=\"d-flex justify-content-between\">Sat - sun : <span>10:00 - 17:00</span></li>
\t\t\t\t\t\t\t\t\t</ul>
\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t
\t\t\t\t\t\t\t\t<div class=\"feature-item mb-5 mb-lg-0\">
\t\t\t\t\t\t\t\t\t<div class=\"feature-icon mb-4\">
\t\t\t\t\t\t\t\t\t\t<i class=\"icofont-support\"></i>
\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t<span>Emegency Cases</span>
\t\t\t\t\t\t\t\t\t<h4 class=\"mb-3\">1-800-700-6200</h4>
\t\t\t\t\t\t\t\t\t<p>Get ALl time support for emergency.We have introduced the principle of family medicine.Get Conneted with us for any urgency .</p>
\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t</div>
\t\t\t\t\t</div>
\t\t\t\t</div>
\t\t\t</section>
\t\t\t
\t\t\t
\t\t\t<section class=\"section about\">
\t\t\t\t<div class=\"container\">
\t\t\t\t\t<div class=\"row align-items-center\">
\t\t\t\t\t\t<div class=\"col-lg-4 col-sm-6\">
\t\t\t\t\t\t\t<div class=\"about-img\">
\t\t\t\t\t\t\t\t
\t\t\t\t\t\t\t\t<img src=\"{{ asset('Front/images/about/img-1.jpg') }}\" alt=\"\" class=\"img-fluid\">

\t\t\t\t\t\t\t\t<img src=\"{{ asset('Front/images/about/img-2.jpg') }}\" alt=\"\" class=\"img-fluid mt-4\">
\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t</div>
\t\t\t\t\t\t<div class=\"col-lg-4 col-sm-6\">
\t\t\t\t\t\t\t<div class=\"about-img mt-4 mt-lg-0\">
\t\t\t\t\t\t\t\t<img src=\"{{ asset('Front/images/about/img-3.jpg') }}\" alt=\"\" class=\"img-fluid\">
\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t</div>
\t\t\t\t\t\t<div class=\"col-lg-4\">
\t\t\t\t\t\t\t<div class=\"about-content pl-4 mt-4 mt-lg-0\">
\t\t\t\t\t\t\t\t<h2 class=\"title-color\">Personal care <br>& healthy living</h2>
\t\t\t\t\t\t\t\t<p class=\"mt-4 mb-5\">We provide best leading medicle service Nulla perferendis veniam deleniti ipsum officia dolores repellat laudantium obcaecati neque.</p>
\t\t\t
\t\t\t\t\t\t\t\t<a href=\"service.html\" class=\"btn btn-main-2 btn-round-full btn-icon\">Services<i class=\"icofont-simple-right ml-3\"></i></a>
\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t</div>
\t\t\t\t\t</div>
\t\t\t\t</div>
\t\t\t</section>
\t\t\t<section class=\"cta-section \">
\t\t\t\t<div class=\"container\">
\t\t\t\t\t<div class=\"cta position-relative\">
\t\t\t\t\t\t<div class=\"row\">
\t\t\t\t\t\t\t<div class=\"col-lg-3 col-md-6 col-sm-6\">
\t\t\t\t\t\t\t\t<div class=\"counter-stat\">
\t\t\t\t\t\t\t\t\t<i class=\"icofont-doctor\"></i>
\t\t\t\t\t\t\t\t\t<span class=\"h3 counter\" data-count=\"58\">0</span>k
\t\t\t\t\t\t\t\t\t<p>Happy People</p>
\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t<div class=\"col-lg-3 col-md-6 col-sm-6\">
\t\t\t\t\t\t\t\t<div class=\"counter-stat\">
\t\t\t\t\t\t\t\t\t<i class=\"icofont-flag\"></i>
\t\t\t\t\t\t\t\t\t<span class=\"h3 counter\" data-count=\"700\">0</span>+
\t\t\t\t\t\t\t\t\t<p>Surgery Comepleted</p>
\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t
\t\t\t\t\t\t\t<div class=\"col-lg-3 col-md-6 col-sm-6\">
\t\t\t\t\t\t\t\t<div class=\"counter-stat\">
\t\t\t\t\t\t\t\t\t<i class=\"icofont-badge\"></i>
\t\t\t\t\t\t\t\t\t<span class=\"h3 counter\" data-count=\"40\">0</span>+
\t\t\t\t\t\t\t\t\t<p>Expert Doctors</p>
\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t<div class=\"col-lg-3 col-md-6 col-sm-6\">
\t\t\t\t\t\t\t\t<div class=\"counter-stat\">
\t\t\t\t\t\t\t\t\t<i class=\"icofont-globe\"></i>
\t\t\t\t\t\t\t\t\t<span class=\"h3 counter\" data-count=\"20\">0</span>
\t\t\t\t\t\t\t\t\t<p>Worldwide Branch</p>
\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t</div>
\t\t\t\t\t</div>
\t\t\t\t</div>
\t\t\t</section>
\t\t\t<section class=\"section service gray-bg\">
\t\t\t\t<div class=\"container\">
\t\t\t\t\t<div class=\"row justify-content-center\">
\t\t\t\t\t\t<div class=\"col-lg-7 text-center\">
\t\t\t\t\t\t\t<div class=\"section-title\">
\t\t\t\t\t\t\t\t<h2>Award winning patient care</h2>
\t\t\t\t\t\t\t\t<div class=\"divider mx-auto my-4\"></div>
\t\t\t\t\t\t\t\t<p>Lets know moreel necessitatibus dolor asperiores illum possimus sint voluptates incidunt molestias nostrum laudantium. Maiores porro cumque quaerat.</p>
\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t</div>
\t\t\t\t\t</div>
\t\t\t
\t\t\t\t\t<div class=\"row\">
\t\t\t\t\t\t<div class=\"col-lg-4 col-md-6 col-sm-6\">
\t\t\t\t\t\t\t<div class=\"service-item mb-4\">
\t\t\t\t\t\t\t\t<div class=\"icon d-flex align-items-center\">
\t\t\t\t\t\t\t\t\t<i class=\"icofont-laboratory text-lg\"></i>
\t\t\t\t\t\t\t\t\t<h4 class=\"mt-3 mb-3\">Laboratory services</h4>
\t\t\t\t\t\t\t\t</div>
\t\t\t
\t\t\t\t\t\t\t\t<div class=\"content\">
\t\t\t\t\t\t\t\t\t<p class=\"mb-4\">Saepe nulla praesentium eaque omnis perferendis a doloremque.</p>
\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t</div>
\t\t\t
\t\t\t\t\t\t<div class=\"col-lg-4 col-md-6 col-sm-6\">
\t\t\t\t\t\t\t<div class=\"service-item mb-4\">
\t\t\t\t\t\t\t\t<div class=\"icon d-flex align-items-center\">
\t\t\t\t\t\t\t\t\t<i class=\"icofont-heart-beat-alt text-lg\"></i>
\t\t\t\t\t\t\t\t\t<h4 class=\"mt-3 mb-3\">Heart Disease</h4>
\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t<div class=\"content\">
\t\t\t\t\t\t\t\t\t<p class=\"mb-4\">Saepe nulla praesentium eaque omnis perferendis a doloremque.</p>
\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t</div>
\t\t\t\t\t\t
\t\t\t\t\t\t<div class=\"col-lg-4 col-md-6 col-sm-6\">
\t\t\t\t\t\t\t<div class=\"service-item mb-4\">
\t\t\t\t\t\t\t\t<div class=\"icon d-flex align-items-center\">
\t\t\t\t\t\t\t\t\t<i class=\"icofont-tooth text-lg\"></i>
\t\t\t\t\t\t\t\t\t<h4 class=\"mt-3 mb-3\">Dental Care</h4>
\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t<div class=\"content\">
\t\t\t\t\t\t\t\t\t<p class=\"mb-4\">Saepe nulla praesentium eaque omnis perferendis a doloremque.</p>
\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t</div>
\t\t\t
\t\t\t
\t\t\t\t\t\t<div class=\"col-lg-4 col-md-6 col-sm-6\">
\t\t\t\t\t\t\t<div class=\"service-item mb-4\">
\t\t\t\t\t\t\t\t<div class=\"icon d-flex align-items-center\">
\t\t\t\t\t\t\t\t\t<i class=\"icofont-crutch text-lg\"></i>
\t\t\t\t\t\t\t\t\t<h4 class=\"mt-3 mb-3\">Body Surgery</h4>
\t\t\t\t\t\t\t\t</div>
\t\t\t
\t\t\t\t\t\t\t\t<div class=\"content\">
\t\t\t\t\t\t\t\t\t<p class=\"mb-4\">Saepe nulla praesentium eaque omnis perferendis a doloremque.</p>
\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t</div>
\t\t\t
\t\t\t\t\t\t<div class=\"col-lg-4 col-md-6 col-sm-6\">
\t\t\t\t\t\t\t<div class=\"service-item mb-4\">
\t\t\t\t\t\t\t\t<div class=\"icon d-flex align-items-center\">
\t\t\t\t\t\t\t\t\t<i class=\"icofont-brain-alt text-lg\"></i>
\t\t\t\t\t\t\t\t\t<h4 class=\"mt-3 mb-3\">Neurology Sargery</h4>
\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t<div class=\"content\">
\t\t\t\t\t\t\t\t\t<p class=\"mb-4\">Saepe nulla praesentium eaque omnis perferendis a doloremque.</p>
\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t</div>
\t\t\t\t\t\t
\t\t\t\t\t\t<div class=\"col-lg-4 col-md-6 col-sm-6\">
\t\t\t\t\t\t\t<div class=\"service-item mb-4\">
\t\t\t\t\t\t\t\t<div class=\"icon d-flex align-items-center\">
\t\t\t\t\t\t\t\t\t<i class=\"icofont-dna-alt-1 text-lg\"></i>
\t\t\t\t\t\t\t\t\t<h4 class=\"mt-3 mb-3\">Gynecology</h4>
\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t<div class=\"content\">
\t\t\t\t\t\t\t\t\t<p class=\"mb-4\">Saepe nulla praesentium eaque omnis perferendis a doloremque.</p>
\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t</div>
\t\t\t\t\t</div>
\t\t\t\t</div>
\t\t\t</section>
\t\t\t<section class=\"section appoinment\">
\t\t\t\t<div class=\"container\">
\t\t\t\t\t<div class=\"row align-items-center\">
\t\t\t\t\t\t<div class=\"col-lg-6 \">
\t\t\t\t\t\t\t<div class=\"appoinment-content\">
\t\t\t\t\t\t\t\t<img src=\"{{ asset('Front/images/about/img-3.jpg') }}\" alt=\"\" class=\"img-fluid\">
\t\t\t\t\t\t\t\t<div class=\"emergency\">
\t\t\t\t\t\t\t\t\t<h2 class=\"text-lg\"><i class=\"icofont-phone-circle text-lg\"></i>+23 345 67980</h2>
\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t</div>
\t\t\t\t\t\t<div class=\"col-lg-6 col-md-10 \">
\t\t\t\t\t\t\t<div class=\"appoinment-wrap mt-5 mt-lg-0\">
\t\t\t\t\t\t\t\t<h2 class=\"mb-2 title-color\">Book appoinment</h2>
\t\t\t\t\t\t\t\t<p class=\"mb-4\">Mollitia dicta commodi est recusandae iste, natus eum asperiores corrupti qui velit . Iste dolorum atque similique praesentium soluta.</p>
\t\t\t\t\t\t\t\t\t <form id=\"#\" class=\"appoinment-form\" method=\"post\" action=\"#\">
\t\t\t\t\t\t\t\t<div class=\"row\">
\t\t\t\t\t\t\t\t\t <div class=\"col-lg-6\">
\t\t\t\t\t\t\t\t\t\t<div class=\"form-group\">
\t\t\t\t\t\t\t\t\t\t\t<select class=\"form-control\" id=\"exampleFormControlSelect1\">
\t\t\t\t\t\t\t\t\t\t\t  <option>Choose Department</option>
\t\t\t\t\t\t\t\t\t\t\t  <option>Software Design</option>
\t\t\t\t\t\t\t\t\t\t\t  <option>Development cycle</option>
\t\t\t\t\t\t\t\t\t\t\t  <option>Software Development</option>
\t\t\t\t\t\t\t\t\t\t\t  <option>Maintenance</option>
\t\t\t\t\t\t\t\t\t\t\t  <option>Process Query</option>
\t\t\t\t\t\t\t\t\t\t\t  <option>Cost and Duration</option>
\t\t\t\t\t\t\t\t\t\t\t  <option>Modal Delivery</option>
\t\t\t\t\t\t\t\t\t\t\t</select>
\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t<div class=\"col-lg-6\">
\t\t\t\t\t\t\t\t\t\t<div class=\"form-group\">
\t\t\t\t\t\t\t\t\t\t\t<select class=\"form-control\" id=\"exampleFormControlSelect2\">
\t\t\t\t\t\t\t\t\t\t\t  <option>Select Doctors</option>
\t\t\t\t\t\t\t\t\t\t\t  <option>Software Design</option>
\t\t\t\t\t\t\t\t\t\t\t  <option>Development cycle</option>
\t\t\t\t\t\t\t\t\t\t\t  <option>Software Development</option>
\t\t\t\t\t\t\t\t\t\t\t  <option>Maintenance</option>
\t\t\t\t\t\t\t\t\t\t\t  <option>Process Query</option>
\t\t\t\t\t\t\t\t\t\t\t  <option>Cost and Duration</option>
\t\t\t\t\t\t\t\t\t\t\t  <option>Modal Delivery</option>
\t\t\t\t\t\t\t\t\t\t\t</select>
\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t</div>
\t\t\t
\t\t\t\t\t\t\t\t\t <div class=\"col-lg-6\">
\t\t\t\t\t\t\t\t\t\t<div class=\"form-group\">
\t\t\t\t\t\t\t\t\t\t\t<input name=\"date\" id=\"date\" type=\"text\" class=\"form-control\" placeholder=\"dd/mm/yyyy\">
\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t</div>
\t\t\t
\t\t\t\t\t\t\t\t\t<div class=\"col-lg-6\">
\t\t\t\t\t\t\t\t\t\t<div class=\"form-group\">
\t\t\t\t\t\t\t\t\t\t\t<input name=\"time\" id=\"time\" type=\"text\" class=\"form-control\" placeholder=\"Time\">
\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t <div class=\"col-lg-6\">
\t\t\t\t\t\t\t\t\t\t<div class=\"form-group\">
\t\t\t\t\t\t\t\t\t\t\t<input name=\"name\" id=\"name\" type=\"text\" class=\"form-control\" placeholder=\"Full Name\">
\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t</div>
\t\t\t
\t\t\t\t\t\t\t\t\t<div class=\"col-lg-6\">
\t\t\t\t\t\t\t\t\t\t<div class=\"form-group\">
\t\t\t\t\t\t\t\t\t\t\t<input name=\"phone\" id=\"phone\" type=\"Number\" class=\"form-control\" placeholder=\"Phone Number\">
\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t<div class=\"form-group-2 mb-4\">
\t\t\t\t\t\t\t\t\t<textarea name=\"message\" id=\"message\" class=\"form-control\" rows=\"6\" placeholder=\"Your Message\"></textarea>
\t\t\t\t\t\t\t\t</div>
\t\t\t
\t\t\t\t\t\t\t\t<a class=\"btn btn-main btn-round-full\" href=\"appoinment.html\" >Make Appoinment <i class=\"icofont-simple-right ml-2  \"></i></a>
\t\t\t\t\t\t\t</form>
\t\t\t\t\t\t</div>
\t\t\t\t\t\t</div>
\t\t\t\t\t</div>
\t\t\t\t</div>
\t\t\t</section>
\t\t\t<section class=\"section testimonial-2 gray-bg\">
\t\t\t\t<div class=\"container\">
\t\t\t\t\t<div class=\"row justify-content-center\">
\t\t\t\t\t\t<div class=\"col-lg-7\">
\t\t\t\t\t\t\t<div class=\"section-title text-center\">
\t\t\t\t\t\t\t\t<h2>We served over 5000+ Patients</h2>
\t\t\t\t\t\t\t\t<div class=\"divider mx-auto my-4\"></div>
\t\t\t\t\t\t\t\t<p>Lets know moreel necessitatibus dolor asperiores illum possimus sint voluptates incidunt molestias nostrum laudantium. Maiores porro cumque quaerat.</p>
\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t</div>
\t\t\t\t\t</div>
\t\t\t\t</div>
\t\t\t
\t\t\t\t<div class=\"container\">
\t\t\t\t\t<div class=\"row align-items-center\">
\t\t\t\t\t\t<div class=\"col-lg-12 testimonial-wrap-2\">
\t\t\t\t\t\t\t<div class=\"testimonial-block style-2  gray-bg\">
\t\t\t\t\t\t\t\t<i class=\"icofont-quote-right\"></i>
\t\t\t
\t\t\t\t\t\t\t\t<div class=\"testimonial-thumb\">*
\t\t\t\t\t\t\t\t\t
\t\t\t\t\t\t\t\t\t<img src=\"{{ asset('Front/images/team/test-thumb1.jpg') }}\" alt=\"\" class=\"img-fluid\">
\t\t\t\t\t\t\t\t</div>
\t\t\t
\t\t\t\t\t\t\t\t<div class=\"client-info \">
\t\t\t\t\t\t\t\t\t<h4>Amazing service!</h4>
\t\t\t\t\t\t\t\t\t<span>John Partho</span>
\t\t\t\t\t\t\t\t\t<p>
\t\t\t\t\t\t\t\t\t\tThey provide great service facilty consectetur adipisicing elit. Itaque rem, praesentium, iure, ipsum magnam deleniti a vel eos adipisci suscipit fugit placeat.
\t\t\t\t\t\t\t\t\t</p>
\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t</div>
\t\t\t
\t\t\t\t\t\t\t<div class=\"testimonial-block style-2  gray-bg\">
\t\t\t\t\t\t\t\t<div class=\"testimonial-thumb\">
\t\t\t\t\t\t\t\t\t<img src=\"{{ asset('Front/images/team/test-thumb2.jpg') }}\" alt=\"\" class=\"img-fluid\">
\t\t\t\t\t\t\t\t</div>
\t\t\t
\t\t\t\t\t\t\t\t<div class=\"client-info\">
\t\t\t\t\t\t\t\t\t<h4>Expert doctors!</h4>
\t\t\t\t\t\t\t\t\t<span>Mullar Sarth</span>
\t\t\t\t\t\t\t\t\t<p>
\t\t\t\t\t\t\t\t\t\tThey provide great service facilty consectetur adipisicing elit. Itaque rem, praesentium, iure, ipsum magnam deleniti a vel eos adipisci suscipit fugit placeat.
\t\t\t\t\t\t\t\t\t</p>
\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t
\t\t\t\t\t\t\t\t<i class=\"icofont-quote-right\"></i>
\t\t\t\t\t\t\t</div>
\t\t\t
\t\t\t\t\t\t\t<div class=\"testimonial-block style-2  gray-bg\">
\t\t\t\t\t\t\t\t<div class=\"testimonial-thumb\">
\t\t\t\t\t\t\t\t\t<img src=\"{{ asset('Front/images/team/test-thumb3.jpg') }}\" alt=\"\" class=\"img-fluid\">
\t\t\t\t\t\t\t\t</div>
\t\t\t
\t\t\t\t\t\t\t\t<div class=\"client-info\">
\t\t\t\t\t\t\t\t\t<h4>Good Support!</h4>
\t\t\t\t\t\t\t\t\t<span>Kolis Mullar</span>
\t\t\t\t\t\t\t\t\t<p>
\t\t\t\t\t\t\t\t\t\tThey provide great service facilty consectetur adipisicing elit. Itaque rem, praesentium, iure, ipsum magnam deleniti a vel eos adipisci suscipit fugit placeat.
\t\t\t\t\t\t\t\t\t</p>
\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t
\t\t\t\t\t\t\t\t<i class=\"icofont-quote-right\"></i>
\t\t\t\t\t\t\t</div>
\t\t\t
\t\t\t\t\t\t\t<div class=\"testimonial-block style-2  gray-bg\">
\t\t\t\t\t\t\t\t<div class=\"testimonial-thumb\">
\t\t\t\t\t\t\t\t\t<img src=\"{{ asset('Front/images/team/test-thumb4.jpg') }}\" alt=\"\" class=\"img-fluid\">
\t\t\t\t\t\t\t\t</div>
\t\t\t
\t\t\t\t\t\t\t\t<div class=\"client-info\">
\t\t\t\t\t\t\t\t\t<h4>Nice Environment!</h4>
\t\t\t\t\t\t\t\t\t<span>Partho Sarothi</span>
\t\t\t\t\t\t\t\t\t<p class=\"mt-4\">
\t\t\t\t\t\t\t\t\t\tThey provide great service facilty consectetur adipisicing elit. Itaque rem, praesentium, iure, ipsum magnam deleniti a vel eos adipisci suscipit fugit placeat.
\t\t\t\t\t\t\t\t\t</p>
\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t<i class=\"icofont-quote-right\"></i>
\t\t\t\t\t\t\t</div>
\t\t\t
\t\t\t\t\t\t\t<div class=\"testimonial-block style-2  gray-bg\">
\t\t\t\t\t\t\t\t<div class=\"testimonial-thumb\">
\t\t\t\t\t\t\t\t\t<img src=\"{{ asset('Front/images/team/test-thumb1.jpg') }}\" alt=\"\" class=\"img-fluid\">
\t\t\t\t\t\t\t\t</div>
\t\t\t
\t\t\t\t\t\t\t\t<div class=\"client-info\">
\t\t\t\t\t\t\t\t\t<h4>Modern Service!</h4>
\t\t\t\t\t\t\t\t\t<span>Kolis Mullar</span>
\t\t\t\t\t\t\t\t\t<p>
\t\t\t\t\t\t\t\t\t\tThey provide great service facilty consectetur adipisicing elit. Itaque rem, praesentium, iure, ipsum magnam deleniti a vel eos adipisci suscipit fugit placeat.
\t\t\t\t\t\t\t\t\t</p>
\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t<i class=\"icofont-quote-right\"></i>
\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t</div>
\t\t\t\t\t</div>
\t\t\t\t</div>
\t\t\t</section>
\t\t\t<section class=\"section clients\">
\t\t\t\t<div class=\"container\">
\t\t\t\t\t<div class=\"row justify-content-center\">
\t\t\t\t\t\t<div class=\"col-lg-7\">
\t\t\t\t\t\t\t<div class=\"section-title text-center\">
\t\t\t\t\t\t\t\t<h2>Partners who support us</h2>
\t\t\t\t\t\t\t\t<div class=\"divider mx-auto my-4\"></div>
\t\t\t\t\t\t\t\t<p>Lets know moreel necessitatibus dolor asperiores illum possimus sint voluptates incidunt molestias nostrum laudantium. Maiores porro cumque quaerat.</p>
\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t</div>
\t\t\t\t\t</div>
\t\t\t\t</div>
\t\t\t
\t\t\t\t<div class=\"container\">
\t\t\t\t\t<div class=\"row clients-logo\">
\t\t\t\t\t\t<div class=\"col-lg-2\">
\t\t\t\t\t\t\t<div class=\"client-thumb\">
\t\t\t\t\t\t\t\t
\t\t\t\t\t\t\t\t<img src=\"{{ asset('Front/images/about/1.png') }}\" alt=\"\" class=\"img-fluid\">
\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t</div>
\t\t\t\t\t\t<div class=\"col-lg-2\">
\t\t\t\t\t\t\t<div class=\"client-thumb\">
\t\t\t\t\t\t\t\t<img src=\"{{ asset('Front/images/about/2.png') }}\" alt=\"\" class=\"img-fluid\">
\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t</div>
\t\t\t\t\t\t<div class=\"col-lg-2\">
\t\t\t\t\t\t\t<div class=\"client-thumb\">
\t\t\t\t\t\t\t\t<img src=\"{{ asset('Front/images/about/3.png') }}\" alt=\"\" class=\"img-fluid\">
\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t</div>
\t\t\t\t\t\t<div class=\"col-lg-2\">
\t\t\t\t\t\t\t<div class=\"client-thumb\">
\t\t\t\t\t\t\t\t<img src=\"{{ asset('Front/images/about/4.png') }}\" alt=\"\" class=\"img-fluid\">
\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t</div>
\t\t\t\t\t\t<div class=\"col-lg-2\">
\t\t\t\t\t\t\t<div class=\"client-thumb\">
\t\t\t\t\t\t\t\t<img src=\"{{ asset('Front/images/about/5.png') }}\" alt=\"\" class=\"img-fluid\">
\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t</div>
\t\t\t\t\t\t<div class=\"col-lg-2\">
\t\t\t\t\t\t\t<div class=\"client-thumb\">
\t\t\t\t\t\t\t\t<img src=\"{{ asset('Front/images/about/6.png') }}\" alt=\"\" class=\"img-fluid\">
\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t</div>
\t\t\t\t\t\t<div class=\"col-lg-2\">
\t\t\t\t\t\t\t<div class=\"client-thumb\">
\t\t\t\t\t\t\t\t<img src=\"{{ asset('Front/images/about/3.png') }}\" class=\"img-fluid\">
\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t</div>
\t\t\t\t\t\t<div class=\"col-lg-2\">
\t\t\t\t\t\t\t<div class=\"client-thumb\">
\t\t\t\t\t\t\t\t<img src=\"{{ asset('Front/images/about/4.png') }}\" alt=\"\" class=\"img-fluid\">
\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t</div>
\t\t\t\t\t\t<div class=\"col-lg-2\">
\t\t\t\t\t\t\t<div class=\"client-thumb\">
\t\t\t\t\t\t\t\t<img src=\"{{ asset('Front/images/about/5.png') }}\" alt=\"\" class=\"img-fluid\">
\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t</div>
\t\t\t\t\t\t<div class=\"col-lg-2\">
\t\t\t\t\t\t\t<div class=\"client-thumb\">
\t\t\t\t\t\t\t\t<img src=\"{{ asset('Front/images/about/1.png') }}\" alt=\"\" class=\"img-fluid\">
\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t</div>
\t\t\t\t\t</div>
\t\t\t\t</div>
\t\t\t</section>
\t\t\t<footer class=\"footer section gray-bg\">
\t\t\t\t<div class=\"container\">
\t\t\t\t\t<div class=\"row\">
\t\t\t\t\t\t<div class=\"col-lg-4 mr-auto col-sm-6\">
\t\t\t\t\t\t\t<div class=\"widget mb-5 mb-lg-0\">
\t\t\t\t\t\t\t\t<div class=\"logo mb-4\">
\t\t\t\t\t\t\t\t\t<img src=\"{{ asset('Front/images/innova.png') }}\" alt=\"\" class=\"img-fluid\">
\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t<p>Tempora dolorem voluptatum nam vero assumenda voluptate, facilis ad eos obcaecati tenetur veritatis eveniet distinctio possimus.</p>
\t\t\t
\t\t\t\t\t\t\t\t<ul class=\"list-inline footer-socials mt-4\">
\t\t\t\t\t\t\t\t\t<li class=\"list-inline-item\">
\t\t\t\t\t\t\t\t\t\t<a href=\"https://www.facebook.com/themefisher\"><i class=\"icofont-facebook\"></i></a>
\t\t\t\t\t\t\t\t\t</li>
\t\t\t\t\t\t\t\t\t<li class=\"list-inline-item\">
\t\t\t\t\t\t\t\t\t\t<a href=\"https://twitter.com/themefisher\"><i class=\"icofont-twitter\"></i></a>
\t\t\t\t\t\t\t\t\t</li>
\t\t\t\t\t\t\t\t\t<li class=\"list-inline-item\">
\t\t\t\t\t\t\t\t\t\t<a href=\"https://www.pinterest.com/themefisher/\"><i class=\"icofont-linkedin\"></i></a>
\t\t\t\t\t\t\t\t\t</li>
\t\t\t\t\t\t\t\t</ul>
\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t</div>
\t\t\t
\t\t\t\t\t\t<div class=\"col-lg-2 col-md-6 col-sm-6\">
\t\t\t\t\t\t\t<div class=\"widget mb-5 mb-lg-0\">
\t\t\t\t\t\t\t\t<h4 class=\"text-capitalize mb-3\">Department</h4>
\t\t\t\t\t\t\t\t<div class=\"divider mb-4\"></div>
\t\t\t
\t\t\t\t\t\t\t\t<ul class=\"list-unstyled footer-menu lh-35\">
\t\t\t\t\t\t\t\t\t<li><a href=\"#!\">Surgery </a></li>
\t\t\t\t\t\t\t\t\t<li><a href=\"#!\">Wome's Health</a></li>
\t\t\t\t\t\t\t\t\t<li><a href=\"#!\">Radiology</a></li>
\t\t\t\t\t\t\t\t\t<li><a href=\"#!\">Cardioc</a></li>
\t\t\t\t\t\t\t\t\t<li><a href=\"#!\">Medicine</a></li>
\t\t\t\t\t\t\t\t</ul>
\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t</div>
\t\t\t
\t\t\t\t\t\t<div class=\"col-lg-2 col-md-6 col-sm-6\">
\t\t\t\t\t\t\t<div class=\"widget mb-5 mb-lg-0\">
\t\t\t\t\t\t\t\t<h4 class=\"text-capitalize mb-3\">Support</h4>
\t\t\t\t\t\t\t\t<div class=\"divider mb-4\"></div>
\t\t\t
\t\t\t\t\t\t\t\t<ul class=\"list-unstyled footer-menu lh-35\">
\t\t\t\t\t\t\t\t\t<li><a href=\"#!\">Terms & Conditions</a></li>
\t\t\t\t\t\t\t\t\t<li><a href=\"#!\">Privacy Policy</a></li>
\t\t\t\t\t\t\t\t\t<li><a href=\"#!\">Company Support </a></li>
\t\t\t\t\t\t\t\t\t<li><a href=\"#!\">FAQuestions</a></li>
\t\t\t\t\t\t\t\t\t<li><a href=\"#!\">Company Licence</a></li>
\t\t\t\t\t\t\t\t</ul>
\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t</div>
\t\t\t
\t\t\t\t\t\t<div class=\"col-lg-3 col-md-6 col-sm-6\">
\t\t\t\t\t\t\t<div class=\"widget widget-contact mb-5 mb-lg-0\">
\t\t\t\t\t\t\t\t<h4 class=\"text-capitalize mb-3\">Get in Touch</h4>
\t\t\t\t\t\t\t\t<div class=\"divider mb-4\"></div>
\t\t\t
\t\t\t\t\t\t\t\t<div class=\"footer-contact-block mb-4\">
\t\t\t\t\t\t\t\t\t<div class=\"icon d-flex align-items-center\">
\t\t\t\t\t\t\t\t\t\t<i class=\"icofont-email mr-3\"></i>
\t\t\t\t\t\t\t\t\t\t<span class=\"h6 mb-0\">Support Available for 24/7</span>
\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t<h4 class=\"mt-2\"><a href=\"mailto:support@email.com\">Support@email.com</a></h4>
\t\t\t\t\t\t\t\t</div>
\t\t\t
\t\t\t\t\t\t\t\t<div class=\"footer-contact-block\">
\t\t\t\t\t\t\t\t\t<div class=\"icon d-flex align-items-center\">
\t\t\t\t\t\t\t\t\t\t<i class=\"icofont-support mr-3\"></i>
\t\t\t\t\t\t\t\t\t\t<span class=\"h6 mb-0\">Mon to Fri : 08:30 - 18:00</span>
\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t<h4 class=\"mt-2\"><a href=\"tel:+23-345-67890\">+23-456-6588</a></h4>
\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t</div>
\t\t\t\t\t</div>
\t\t\t
\t\t\t\t\t<div class=\"footer-btm py-4 mt-5\">
\t\t\t\t\t\t<div class=\"row align-items-center justify-content-between\">
\t\t\t\t\t\t\t<div class=\"col-lg-6\">
\t\t\t\t\t\t\t\t<div class=\"copyright\">
\t\t\t\t\t\t\t\t\tCopyright &copy; 2021, Designed &amp; Developed by <a href=\"https://themefisher.com/\">Themefisher</a>
\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t<div class=\"col-lg-6\">
\t\t\t\t\t\t\t\t<div class=\"subscribe-form text-lg-right mt-5 mt-lg-0\">
\t\t\t\t\t\t\t\t\t<form action=\"#\" class=\"subscribe\">
\t\t\t\t\t\t\t\t\t\t<input type=\"text\" class=\"form-control\" placeholder=\"Your Email address\" required>
\t\t\t\t\t\t\t\t\t\t<button type=\"submit\" class=\"btn btn-main-2 btn-round-full\">Subscribe</button>
\t\t\t\t\t\t\t\t\t</form>
\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t</div>
\t\t\t
\t\t\t\t\t\t<div class=\"row\">
\t\t\t\t\t\t\t<div class=\"col-lg-4\">
\t\t\t\t\t\t\t\t<a class=\"backtop scroll-top-to\" href=\"#top\">
\t\t\t\t\t\t\t\t\t<i class=\"icofont-long-arrow-up\"></i>
\t\t\t\t\t\t\t\t</a>
\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t</div>
\t\t\t\t\t</div>
\t\t\t\t</div>
\t\t\t</footer>

\t<script src=\"{{ asset('Front/js/jquery-3.3.1.min.js') }}\"></script>
\t<script src=\"{{ asset('Front/js/popper.min.js') }}\"></script>
\t<script src=\"{{ asset('Front/js/bootstrap.min.js') }}\"></script>
\t<script src=\"{{ asset('Front/js/owl.carousel.min.js') }}\"></script>
\t<script src=\"{{ asset('Front/js/jquery.magnific-popup.min.js') }}\"></script>
\t<script src=\"{{ asset('Front/js/jquery.easing.1.3.js') }}\"></script>
\t<script src=\"{{ asset('Front/js/isotope.pkgd.min.js') }}\"></script>
\t<script src=\"{{ asset('Front/js/slicknav.min.js') }}\"></script>
\t<script src=\"{{ asset('Front/js/jquery.nicescroll.min.js') }}\"></script>
\t<script src=\"{{ asset('Front/js/main.js') }}\"></script>
\t
</body>
</html>", "Front office/index.html.twig", "C:\\Users\\bilel\\Downloads\\InnovaHealth-newbranch\\InnovaHealth-newbranch\\templates\\Front office\\index.html.twig");
    }
}
